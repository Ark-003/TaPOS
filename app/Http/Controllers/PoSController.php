<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Member;
use App\Models\WorkspaceType;
use App\Models\Seat;
use App\Models\SeatAllocation;
use App\Models\RatePlan;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\WifiToken;
use App\Models\WifiVoucher;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PosController extends Controller
{
    /* ------------------------------------------------------------
     *  MAIN SCREEN
     * ------------------------------------------------------------ */
    public function index(Request $request)
    {
        // TEMP categories (you can later load these from DB)
        $categories = collect([
            ['id' => 'pastries',   'name' => 'Pastries'],
            ['id' => 'snacks',     'name' => 'Snacks'],
            ['id' => 'hot-drink',  'name' => 'Hot Drink'],
            ['id' => 'cold-drink', 'name' => 'Cold Drink'],
        ]);

        // TEMP menu items (all of them; we will filter in JS)
        $menuItems = collect([
            ['name' => 'Chocolate Croissant', 'price' => 80,  'category' => 'pastries'],
            ['name' => 'Blueberry Muffin',    'price' => 75,  'category' => 'pastries'],
            ['name' => 'Potato Fries',        'price' => 95,  'category' => 'snacks'],
            ['name' => 'Café Latte',          'price' => 120, 'category' => 'hot-drink'],
            ['name' => 'Hot Chocolate',       'price' => 115, 'category' => 'hot-drink'],
            ['name' => 'Iced Americano',      'price' => 110, 'category' => 'cold-drink'],
        ]);

        return view('pos.index', [
            'categories' => $categories,
            'menuItems'  => $menuItems,
        ]);
    }

    /* ------------------------------------------------------------
     *  CUSTOMER SESSION
     * ------------------------------------------------------------ */

    public function startSession(Request $request)
    {
        $data = $request->validate([
            'category'        => 'required|in:walk-in,member',
            'member_search'   => 'nullable|string|max:255',
            'name'            => 'nullable|string|max:255',
            'service_type'    => 'required|in:cafe,workspace,both',
            'party_size'      => 'required|integer|min:1',
            'person_category' => 'required|in:student,non-student,unknown',
        ]);

        $member = null;
        if ($data['category'] === 'member') {
            $member = Member::query()
                ->when($data['member_search'], function ($q, $search) {
                    $q->where('membership_number', 'like', "%{$search}%")
                        ->orWhere('nickname', 'like', "%{$search}%")
                        ->orWhere('full_name', 'like', "%{$search}%");
                })
                ->first();

            if (! $member) {
                return back()->withErrors(['member_search' => 'Member not found.']);
            }
        }

        $customer = Customer::create([
            'category'        => $data['category'],
            'member_id'       => $member?->id,
            'name'            => $data['name'] ?? $member?->nickname ?? $member?->full_name ?? 'Walk-in Customer',
            'service_type'    => $data['service_type'],
            'visit_type'      => 'walk-in',
            'party_size'      => $data['party_size'],
            'person_category' => $data['person_category'],
        ]);

        $request->session()->put('pos_customer_id', $customer->id);
        $request->session()->put('pos_cart', []); // reset cart

        return redirect()->route('pos.index');
    }

    public function endSession(Request $request)
    {
        $request->session()->forget(['pos_customer_id', 'pos_cart']);
        return redirect()->route('pos.index');
    }

    public function searchMember(Request $request)
    {
        $query = $request->get('query', '');

        $members = Member::query()
            ->when($query, function ($q) use ($query) {
                $q->where('membership_number', 'like', "%{$query}%")
                    ->orWhere('nickname', 'like', "%{$query}%")
                    ->orWhere('full_name', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get(['id', 'membership_number', 'nickname', 'full_name', 'is_student']);

        return response()->json($members);
    }

    /* ------------------------------------------------------------
     *  SEAT & TIME ALLOCATION (same idea as before)
     * ------------------------------------------------------------ */

    public function seatMap(Request $request)
    {
        $request->validate([
            'workspace_type_id' => 'required|exists:workspace_types,id',
        ]);

        $seats = Seat::whereHas('workspace', function ($q) use ($request) {
                $q->where('workspace_type_id', $request->workspace_type_id);
            })
            ->with('workspace:id,code,name')
            ->orderBy('code')
            ->get();

        $statusColors = [
            'available'   => 'green',
            'occupied'    => 'red',
            'reserved'    => 'orange',
            'maintenance' => 'transparent',
        ];

        return response()->json([
            'seats' => $seats->map(function (Seat $seat) use ($statusColors) {
                return [
                    'id'          => $seat->id,
                    'code'        => $seat->code,
                    'status'      => $seat->status,
                    'statusColor' => $statusColors[$seat->status] ?? 'transparent',
                    'capacity'    => $seat->capacity,
                ];
            }),
        ]);
    }

    public function timeOptions(Request $request)
    {
        $data = $request->validate([
            'workspace_type_id' => 'required|exists:workspace_types,id',
            'category'          => 'required|in:walk-in,member',
            'person_category'   => 'required|in:student,non-student,unknown',
        ]);

        $plans = RatePlan::where('workspace_type_id', $data['workspace_type_id'])
            ->where('billing_type', 'hourly')
            ->where('is_active', true)
            ->where(function ($q) use ($data) {
                $q->where('customer_category', $data['category'])
                  ->orWhere('customer_category', 'any');
            })
            ->where(function ($q) use ($data) {
                $q->where('person_category', $data['person_category'])
                  ->orWhere('person_category', 'any');
            })
            ->orderBy('base_hours')
            ->get();

        return response()->json([
            'options' => $plans->map(fn($p) => [
                'id'         => $p->id,
                'label'      => "{$p->base_hours} hr" . ($p->base_hours > 1 ? 's' : ''),
                'base_hours' => $p->base_hours,
                'price'      => $p->base_price,
            ]),
        ]);
    }

    public function allocateSeats(Request $request)
    {
        $data = $request->validate([
            'workspace_type_id'    => 'required|exists:workspace_types,id',
            'seat_ids'             => 'required|array|min:1',
            'seat_ids.*'           => 'integer|exists:seats,id',
            'rate_plan_id'         => 'required|exists:rate_plans,id',
            'booked_minutes'       => 'required|integer|min:30',
            'start_time'           => 'nullable|date',
        ]);

        $customerId = $request->session()->get('pos_customer_id');
        if (! $customerId) {
            return response()->json(['message' => 'No active POS customer'], 422);
        }
        $customer = Customer::findOrFail($customerId);

        $start = $data['start_time'] ? Carbon::parse($data['start_time']) : now();
        $end   = (clone $start)->addMinutes($data['booked_minutes']);

        $allocations = [];
        foreach ($data['seat_ids'] as $seatId) {
            $allocations[] = SeatAllocation::create([
                'seat_id'                => $seatId,
                'customer_id'            => $customer->id,
                'member_id'              => $customer->member_id,
                'workspace_type_id'      => $data['workspace_type_id'],
                'start_time'             => $start,
                'end_time'               => $end,
                'booked_duration_minutes'=> $data['booked_minutes'],
                'time_remaining_minutes' => $data['booked_minutes'],
                'status'                 => 'pending', // becomes active after payment
            ]);
        }

        return response()->json([
            'message'     => 'Seats allocated (pending payment)',
            'allocations' => $allocations,
        ]);
    }

    /* ------------------------------------------------------------
     *  MENU (categories + items)
     * ------------------------------------------------------------ */

    // For AJAX: load categories + items
    public function menu()
    {
        $categories = MenuCategory::with(['items' => function ($q) {
            $q->where('is_active', true)->orderBy('name');
        }])
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();

        return response()->json($categories);
    }

    /* ------------------------------------------------------------
     *  CART (stored in session)
     * ------------------------------------------------------------ */

    protected function getCart(Request $request): array
    {
        return $request->session()->get('pos_cart', []);
    }

    protected function saveCart(Request $request, array $cart): void
    {
        $request->session()->put('pos_cart', $cart);
    }

    public function cartAdd(Request $request)
    {
        $data = $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'quantity'     => 'required|integer|min:1',
        ]);

        $item  = MenuItem::findOrFail($data['menu_item_id']);
        $cart  = $this->getCart($request);

        if (isset($cart[$item->id])) {
            $cart[$item->id]['qty'] += $data['quantity'];
        } else {
            $cart[$item->id] = [
                'id'    => $item->id,
                'name'  => $item->name,
                'price' => $item->price,
                'qty'   => $data['quantity'],
            ];
        }

        $this->saveCart($request, $cart);

        return response()->json(['cart' => $cart]);
    }

    public function cartUpdate(Request $request)
    {
        $data = $request->validate([
            'menu_item_id' => 'required|integer',
            'quantity'     => 'required|integer|min:0',
        ]);

        $cart = $this->getCart($request);

        if (isset($cart[$data['menu_item_id']])) {
            if ($data['quantity'] === 0) {
                unset($cart[$data['menu_item_id']]);
            } else {
                $cart[$data['menu_item_id']]['qty'] = $data['quantity'];
            }
        }

        $this->saveCart($request, $cart);

        return response()->json(['cart' => $cart]);
    }

    public function cartRemove(Request $request)
    {
        $data = $request->validate([
            'menu_item_id' => 'required|integer',
        ]);

        $cart = $this->getCart($request);
        unset($cart[$data['menu_item_id']]);
        $this->saveCart($request, $cart);

        return response()->json(['cart' => $cart]);
    }

    public function cartClear(Request $request)
    {
        $this->saveCart($request, []);
        return response()->json(['cart' => []]);
    }

    /* ------------------------------------------------------------
     *  CHECKOUT (create Order, handle payment, membership, wifi)
     * ------------------------------------------------------------ */

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'payment_method' => 'required|in:cash,card,e-pay,member-balance',
            'discount'       => 'nullable|numeric|min:0',
            'coupon_code'    => 'nullable|string|max:50',
        ]);

        $customerId = $request->session()->get('pos_customer_id');
        $cart       = $this->getCart($request);

        if (! $customerId || empty($cart)) {
            return response()->json(['message' => 'No active customer or empty cart'], 422);
        }

        $customer = Customer::with('member')->findOrFail($customerId);

        // simple total computation
        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);
        $discount = $data['discount'] ?? 0;
        $tax      = round($subtotal * 0.12, 2); // example VAT
        $total    = max(0, $subtotal + $tax - $discount);

        // membership balance check (if needed)
        if ($data['payment_method'] === 'member-balance') {
            if (! $customer->member || $customer->member->wallet_balance < $total) {
                return response()->json(['message' => 'Insufficient membership balance'], 422);
            }
        }

        DB::beginTransaction();
        try {
            $order = Order::create([
                'customer_id'     => $customer->id,
                'member_id'       => $customer->member_id,
                'subtotal'        => $subtotal,
                'tax'             => $tax,
                'discount'        => $discount,
                'total'           => $total,
                'payment_method'  => $data['payment_method'],
                'status'          => 'paid', // for now, treat as paid after this call
            ]);

            foreach ($cart as $row) {
                OrderItem::create([
                    'order_id'    => $order->id,
                    'menu_item_id'=> $row['id'],
                    'name'        => $row['name'],
                    'unit_price'  => $row['price'],
                    'quantity'    => $row['qty'],
                    'line_total'  => $row['price'] * $row['qty'],
                ]);
            }

            // deduct member balance if applicable
            if ($data['payment_method'] === 'member-balance' && $customer->member) {
                $customer->member->decrement('wallet_balance', $total);
            }

            DB::commit();

            // clear cart; wifi issuance will usually be called right after
            $this->cartClear($request);
            $request->session()->put('pos_last_order_id', $order->id);

            return response()->json([
                'message' => 'Order paid',
                'order_id'=> $order->id,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => 'Checkout failed', 'error' => $e->getMessage()], 500);
        }
    }

    /* ------------------------------------------------------------
     *  WIFI VOUCHER + QR
     * ------------------------------------------------------------ */

    public function issueWifi(Request $request)
    {
        $data = $request->validate([
            'minutes' => 'required|integer|min:30|max:480',
        ]);

        $orderId   = $request->session()->get('pos_last_order_id');
        $customerId= $request->session()->get('pos_customer_id');

        if (! $orderId || ! $customerId) {
            return response()->json(['message' => 'No order to attach voucher to'], 422);
        }

        $token   = Str::upper(Str::random(8));      // token code
        $qrToken = Str::uuid()->toString();         // more complex for QR

        $voucher = WifiToken::create([
            'order_id'        => $orderId,
            'customer_id'     => $customerId,
            'token_code'      => $token,
            'qr_token'        => $qrToken,
            'minutes'         => $data['minutes'],
            'status'          => 'unused',
            'expires_at'      => now()->addDays(1), // claim validity, not wifi time
        ]);

        // Example QR payload: your wifi login URL with token
        $qrUrl = route('pos.wifi.login', ['token' => $qrToken]);

        return response()->json([
            'voucher_id' => $voucher->id,
            'token_code' => $token,
            'qr_url'     => $qrUrl,
        ]);
    }

    // Captive login page (customer connects to wifi, gets redirected here)
    public function wifiLoginPage(Request $request)
    {
        $qrToken = $request->get('token');

        $voucher = WifiToken::where('qr_token', $qrToken)
            ->where('status', 'unused')
            ->first();

        return view('wifi.login', [
            'voucher' => $voucher,
        ]);
    }

    // Customer submits token or automatically from QR
    public function wifiAuthorize(Request $request)
    {
        $data = $request->validate([
            'token_code' => 'required_without:qr_token|string',
            'qr_token'   => 'nullable|string',
        ]);

        $voucher = WifiToken::query()
            ->when($data['token_code'] ?? null, fn($q, $code) => $q->where('token_code', $code))
            ->when($data['qr_token'] ?? null, fn($q, $qr) => $q->where('qr_token', $qr))
            ->where('status', 'unused')
            ->where('expires_at', '>', now())
            ->first();

        if (! $voucher) {
            return back()->withErrors(['token_code' => 'Invalid or used wifi token.']);
        }

        // At this point you would call the router/captive-portal API
        // to actually grant internet access to the client’s MAC/IP.
        // Here we just mark as active.
        $voucher->update([
            'status'        => 'active',
            'activated_at'  => now(),
            'expires_at'    => now()->addMinutes($voucher->minutes),
        ]);

        return view('wifi.connected', [
            'voucher' => $voucher,
        ]);
    }
}
