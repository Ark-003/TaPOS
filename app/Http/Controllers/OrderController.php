<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Customer;
use App\Models\Booking;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Seat;
use App\Models\SeatAllocation;
use App\Models\WifiToken;
use App\Models\WifiSession;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // Validate incoming data
        $data = $request->validate([
        'member_lookup'     => ['nullable', 'string', 'max:255'],
        'service_type'      => ['required', 'in:cafe,workspace'],
        'party_size'        => ['required', 'integer', 'min:1'],
        'duration_minutes'  => ['required', 'integer', 'min:60'],
        'seat_ids'          => ['required', 'string'], // comma-separated from JS
        'items'             => ['required', 'array', 'min:1'],
        'items.*.id'        => ['required', 'exists:menu_items,id'],
        'items.*.qty'       => ['required', 'integer', 'min:1'],
        'payment_type'      => ['required', 'in:cash,card,e-pay,member_balance'],
        ]);

        // Parse seat IDs
        $seatIds = collect(explode(',', $data['seat_ids']))
            ->filter()
            ->map(fn($id) => (int) $id)
            ->values()
            ->all();

        if (count($seatIds) < $data['party_size']) {
            return response()->json([
                'message' => 'Please select at least ' . $data['party_size'] . ' seat(s).',
            ], 422);
        }

        // Enforce Cafe = 1 hour
        if ($data['service_type'] === 'cafe') {
            $data['duration_minutes'] = 60;
        }

        // Member lookup by ID OR alias
        $member = null;
        $customer = null;

        if (!empty($data['member_lookup'])) {
            $lookup = $data['member_lookup'];

            $member = Member::where('member_id', $lookup)
                ->orWhere('alias', 'like', $lookup)
                ->first();

            if ($member) {
                // adapt this if your Member has different relation to Customer
                $customer = Customer::where('member_id', $member->id)->first();
            }
        }

        // Fallback: anonymous customer if none matched
        $customerId = $customer?->id;

        [$order, $wifiToken] = DB::transaction(function () use ($data, $seatIds, $customerId, $member) {

            // 1) Create booking
            $start = Carbon::now();
            $end   = (clone $start)->addMinutes($data['duration_minutes']);

            $booking = Booking::create([
                'customer_id'      => $customerId,
                'service_type'     => $data['service_type'],
                'party_size'       => $data['party_size'],
                'start_time'       => $start,
                'duration_minutes' => $data['duration_minutes'],
                'status'           => 'ongoing',
            ]);

            // 2) Compute subtotal
            $subtotal = 0;
            foreach ($data['items'] as $itemData) {
                $menuItem = MenuItem::findOrFail($itemData['id']);
                $subtotal += $menuItem->price * $itemData['qty'];
            }

            $tax      = 0;
            $discount = 0;
            $total    = $subtotal + $tax - $discount;

            // TODO: member_balance check if you already had that logic

            // 3) Create Order
            $order = Order::create([
                'customer_id'   => $customerId,
                'booking_id'    => $booking->id,
                'order_type'    => $data['service_type'] === 'workspace'
                                    ? 'workspace_booking'
                                    : 'cafe',
                'workspace_duration_minutes' => $data['service_type'] === 'workspace'
                                    ? $data['duration_minutes']
                                    : null,
                'subtotal'      => $subtotal,
                'tax'           => $tax,
                'discount'      => $discount,
                'total'         => $total,
                'payment_type'  => $data['payment_type'],
                'payment_status'=> 'pending',
            ]);

            // 4) Order items + decrease inventory
            foreach ($data['items'] as $itemData) {
                // Lock the row so two cashiers don't oversell at the same time
                $menuItem = MenuItem::lockForUpdate()->findOrFail($itemData['id']);

               // Optional: prevent negative stock
                if (!is_null($menuItem->stock_quantity) && $menuItem->stock_quantity < $itemData['qty']) {
                    throw new \Exception("Not enough stock for {$menuItem->name}");
                }

                // Save the order item
                OrderItem::create([
                    'order_id'     => $order->id,
                    'menu_item_id' => $menuItem->id,
                    'quantity'     => $itemData['qty'],
                    'price'        => $menuItem->price,
                    'total'        => $menuItem->price * $itemData['qty'],
                ]);

                // Decrease inventory
                if (!is_null($menuItem->stock_quantity)) {
                    $menuItem->decrement('stock_quantity', $itemData['qty']);

                    // Optionally update availability
                    $menuItem->refresh();
                    if ($menuItem->stock_quantity <= 0) {
                        $menuItem->availability = 'out_of_stock';
                        $menuItem->save();
                    }
                }
            }

            // 5) Seat allocations linked to booking
            foreach ($seatIds as $seatId) {
                SeatAllocation::create([
                    'seat_id'                => $seatId,
                    'customer_id'            => $customerId,
                    'booking_id'             => $booking->id,
                    'order_id'               => $order->id,
                    'start_time'             => $start,
                    'end_time'               => $end,
                    'time_remaining_minutes' => $data['duration_minutes'],
                    'status'                 => 'active',
                ]);

                // update seat status
                $seat = Seat::find($seatId);
                if ($seat) {
                    $seat->status = 'occupied';
                    $seat->save();
                }
            }

            // 6) Wi-Fi token + session
            $allowedMinutes = $data['duration_minutes']; // same as booking; you can tweak per service_type

            // Generate an 8-character token code (text)
            $tokenCode = Str::upper(Str::random(8));

            // Create WifiToken
            $wifiToken = WifiToken::create([
                'customer_id'            => $customerId,
                'token_code'             => $tokenCode,
                'qr_code'                => null, // we’ll generate QR on the fly in Blade
                'generated_for_date'     => $start->toDateString(),
                'duration_minutes'       => $allowedMinutes,
                'time_remaining_minutes' => $allowedMinutes,
                'status'                 => 'active',
                'activated_at'           => $start,
                'expires_at'             => $end,
            ]);

            // Link the Wi-Fi session to THIS order and (optionally) the first seat allocation
            $firstAllocation = SeatAllocation::where('order_id', $order->id)->first();

            WifiSession::create([
                'customer_id'        => $customerId,
                'wifi_token_id'      => $wifiToken->id,
                'order_id'           => $order->id,
                'seat_allocation_id' => $firstAllocation?->id,
                'usage_type'         => $data['service_type'] === 'workspace'
                                        ? 'workspace_booking'
                                        : 'cafe_order',
                'allowed_minutes'    => $allowedMinutes,
                'used_minutes'       => 0,
                'started_at'         => $start,
                'ended_at'           => null,
                'status'             => 'active',
            ]);

            // Return BOTH order and wifiToken from the transaction
            return [$order, $wifiToken];
        });

        return response()->json([
            'message'         => 'Order created successfully.',
            'order_id'        => $order->id,
            'wifi_token_code' => $wifiToken->token_code,
            'receipt_url'     => route('orders.receipt', $order->id),
        ]);
    }

    public function receipt(Order $order)
    {
        // Load related data
        $order->load([
            'items.menuItem',
            'seatAllocations.seat',
            'wifiSessions.wifiToken',
        ]);

        // Get the latest WifiToken for this order via its sessions
        $wifiToken = optional(
            $order->wifiSessions()->with('wifiToken')->latest()->first()
        )->wifiToken;

        return view('orders.receipt', compact('order', 'wifiToken'));
    }
}
