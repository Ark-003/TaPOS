@extends('layouts.app')

@section('title', 'PoS')

@section('content')

<div class="flex h-screen bg-[#FFFDF7]">

    {{-- LEFT VERTICAL NAV --}}
    <aside class="w-28 bg-white border-r border-[#FFE44D] flex flex-col items-center py-8 space-y-10">
        <div class="flex flex-col items-center space-y-6 mt-6">
            {{-- Home --}}
            <button class="flex flex-col items-center text-xs text-[#333333]">
                <div class="w-12 h-12 rounded-full border border-[#FFE44D] flex items-center justify-center bg-[#FFF7CF]">
                    <span class="text-xl">🏠</span>
                </div>
                <span class="mt-1">Home</span>
            </button>

            {{-- Reservations --}}
            <button class="flex flex-col items-center text-xs text-[#999999]">
                <div class="w-12 h-12 rounded-full border border-[#FFE44D] flex items-center justify-center bg-white">
                    <span class="text-xl">📅</span>
                </div>
                <span class="mt-1">Reservations</span>
            </button>

            {{-- Members --}}
            <button class="flex flex-col items-center text-xs text-[#999999]">
                <div class="w-12 h-12 rounded-full border border-[#FFE44D] flex items-center justify-center bg-white">
                    <span class="text-xl">👥</span>
                </div>
                <span class="mt-1">Members</span>
            </button>

            {{-- Settings --}}
            <button class="flex flex-col items-center text-xs text-[#999999]">
                <div class="w-12 h-12 rounded-full border border-[#FFE44D] flex items-center justify-center bg-white">
                    <span class="text-xl">⚙️</span>
                </div>
                <span class="mt-1">Settings</span>
            </button>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="flex-1 px-4 py-6">
        <div class="w-full h-[calc(100vh-5rem)] bg-white border border-[#FFE44D] rounded-[32px] shadow-sm flex overflow-hidden">

            {{-- CENTER PANEL --}}
            <section class="flex-[2] flex flex-col border-r border-[#FFE44D] bg-[#FFFCF0] px-6 py-5">

                {{-- Customer Category & Service Type --}}
                <div class="flex justify-between mb-4">
                    <div class="space-y-2">
                        <div class="text-sm font-semibold text-[#333333]">Customer Category</div>
                        <div class="flex space-x-3">
                            <button class="px-5 py-2 rounded-full border border-[#FFE44D] bg-[#FFF7CF] text-xs font-semibold">
                                Members
                            </button>
                            <button class="px-5 py-2 rounded-full border border-[#FFE44D] bg-white text-xs font-semibold">
                                Walk In
                            </button>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="text-sm font-semibold text-[#333333]">Service Type</div>
                        <div class="flex space-x-3">
                            <button class="px-6 py-2 rounded-full border border-[#FFE44D] bg-[#FFF7CF] text-xs font-semibold">
                                Cafe
                            </button>
                            <button class="px-6 py-2 rounded-full border border-[#FFE44D] bg-white text-xs font-semibold">
                                Workspace
                            </button>
                        </div>
                    </div>
                </div>

                {{-- TABS --}}
                <div class="flex mt-2 mb-4">
                    <button
                        class="flex-1 text-center py-2 text-sm font-semibold rounded-t-2xl bg-[#FFFCF0] border border-b-0 border-[#FFE44D]">
                        Menu
                    </button>
                    <button
                        class="flex-1 text-center py-2 text-sm font-semibold rounded-t-2xl bg-[#E4E4E4] border border-b-0 border-l-0 border-[#FFE44D] text-[#444444]">
                        Seat and Time Allocation
                    </button>
                </div>

                {{-- MENU PANEL --}}
                <div class="flex-1 border border-[#FFE44D] rounded-b-3xl rounded-tr-3xl bg-white px-5 py-4 flex flex-col">
                    <div class="text-lg font-semibold text-[#333333] mb-3">Menu</div>

                    {{-- SEARCH --}}
                    <div class="flex items-center mb-3">
                        <div class="relative w-64">
                            <input
                                id="menu-search"
                                type="text"
                                placeholder="Search"
                                class="w-full pl-4 pr-8 py-2 rounded-full border border-[#E2E2E2] text-xs focus:outline-none focus:ring-1 focus:ring-[#FFE44D] bg-[#F7F7F7]"
                            >
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-500">🔍</span>
                        </div>
                    </div>

                    {{-- CATEGORY PILLS (All + dynamic from $categories) --}}
                    <div class="flex space-x-3 mb-4">
                        {{-- All --}}
                        <button type="button"
                                class="category-pill px-4 py-1 rounded-full text-xs font-semibold bg-[#FFDC3C] border border-transparent text-[#333333]"
                                data-category-filter="all">
                            All
                        </button>

                        {{-- Dynamic categories --}}
                        @foreach($categories as $cat)
                            <button type="button"
                                    class="category-pill px-4 py-1 rounded-full text-xs font-semibold bg-white border border-[#FFE44D] text-[#333333]"
                                    data-category-filter="{{ $cat['id'] }}">
                                {{ $cat['name'] }}
                            </button>
                        @endforeach
                    </div>

                    {{-- MENU GRID --}}
                    <div id="menu-grid" class="grid grid-cols-4 gap-4 flex-1 overflow-y-auto pr-1">
                        @forelse($menuItems as $item)
                            <button
                                class="menu-card flex flex-col justify-between bg-[#FFFCF0] border border-[#F2E2A3] rounded-2xl shadow-sm px-3 py-2 text-left hover:shadow-md transition"
                                data-name="{{ $item['name'] }}"
                                data-price="{{ $item['price'] }}"
                                data-category="{{ $item['category'] }}"
                            >
                                <div class="h-16 rounded-xl bg-[#F3E5B5] mb-2"></div>

                                <div>
                                    <div class="text-xs font-semibold text-[#333333] leading-tight">
                                        {{ $item['name'] }}
                                    </div>
                                    <div class="text-[11px] text-[#666666]">
                                        ₱{{ number_format($item['price'], 2) }}
                                    </div>
                                </div>
                            </button>
                        @empty
                            @for ($i = 0; $i < 12; $i++)
                                <div class="bg-[#FFFCF0] border border-[#F2E2A3] rounded-2xl shadow-sm"></div>
                            @endfor
                        @endforelse
                    </div>

                    {{-- NEXT BUTTON (for moving to Seat/Time later) --}}
                    <div class="flex justify-end mt-4">
                        <button
                            class="flex items-center space-x-2 px-5 py-2 rounded-full border border-[#333333] bg-white text-xs font-semibold">
                            <span>Next</span>
                            <span class="text-lg">➜</span>
                        </button>
                    </div>
                </div>
            </section>

            {{-- RIGHT PANEL: ORDERS --}}
            <section class="flex-1 flex flex-col bg-white px-6 py-5">
                <div class="flex-1 border border-[#FFE44D] rounded-[32px] bg-[#FFFCF0] flex flex-col px-5 py-4">
                    <div class="text-lg font-semibold text-[#333333] mb-3">
                        Orders
                    </div>

                    {{-- ORDER LIST --}}
                    <div id="order-list"
                        class="flex-1 bg-white rounded-2xl border border-[#F2E2A3] mb-3 p-3 overflow-y-auto">
                        <table class="w-full text-xs" id="order-table" style="min-width: 100%;">
                            <thead class="border-b border-gray-200 text-[11px] text-gray-500">
                            <tr>
                                <th class="text-left pb-1">Item</th>
                                <th class="text-center pb-1 w-16">Qty</th>
                                <th class="text-right pb-1 w-16">Price</th>
                                <th class="text-right pb-1 w-20">Total</th>
                                <th class="w-6"></th>
                            </tr>
                            </thead>
                            <tbody id="order-items-body"></tbody>
                        </table>

                        <p id="order-empty-state" class="text-center text-gray-400 mt-4 text-xs">
                            No items yet. Tap a menu item to add.
                        </p>
                    </div>

                    {{-- Add / Discount / Coupon / Note bar --}}
                    <div class="flex items-center justify-between bg-white rounded-2xl border border-[#F2E2A3] px-4 py-2 mb-3 text-[11px]">
                        <span class="font-semibold text-[#333333]">Add</span>
                        <div class="space-x-4 text-[#F09A4A]">
                            <button type="button">Discount</button>
                            <button type="button">Coupon Code</button>
                            <button type="button">Note</button>
                        </div>
                    </div>

                    {{-- Totals --}}
                    <div class="space-y-1 text-xs text-[#333333] mb-4">
                        <div class="flex justify-between">
                            <span>Subtotal</span><span id="subtotal-amount">₱0.00</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Tax (12%)</span><span id="tax-amount">₱0.00</span>
                        </div>
                        <div class="flex justify-between font-semibold mt-1">
                            <span>Payable Amount</span><span id="payable-amount">₱0.00</span>
                        </div>
                    </div>

                    {{-- Payment buttons + Print --}}
                    <div class="mt-auto">
                        <div class="flex space-x-3 mb-3">
                            <button
                                id="pay-cash"
                                class="flex-1 py-2 rounded-2xl bg-[#47B971] text-white text-xs font-semibold">
                                Cash
                            </button>
                            <button
                                id="pay-card"
                                class="flex-1 py-2 rounded-2xl bg-[#2E8CCF] text-white text-xs font-semibold">
                                Card
                            </button>
                            <button
                                id="pay-epay"
                                class="flex-1 py-2 rounded-2xl bg-[#F3A536] text-white text-xs font-semibold">
                                E-pay
                            </button>
                        </div>
                        <button
                            id="print-order"
                            class="w-full py-3 rounded-2xl bg-[#7EDC68] text-white text-lg font-semibold">
                            Print
                        </button>
                    </div>
                </div>
            </section>

        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {
            /* ---------- MENU SEARCH + CATEGORY FILTER ---------- */
            const searchInput = document.getElementById('menu-search');
            const menuCards = Array.from(document.querySelectorAll('.menu-card'));
            const categoryPills = Array.from(document.querySelectorAll('.category-pill'));

            let activeCategory = 'all';

            function applyFilters() {
                const term = (searchInput?.value || '').toLowerCase();

                menuCards.forEach(card => {
                    const name = (card.dataset.name || '').toLowerCase();
                    const cat  = card.dataset.category || 'all';

                    const matchText = name.includes(term);
                    const matchCat  = (activeCategory === 'all') || (cat === activeCategory);

                    card.style.display = (matchText && matchCat) ? 'flex' : 'none';
                });
            }

            if (searchInput) {
                searchInput.addEventListener('input', applyFilters);
            }

            categoryPills.forEach(pill => {
                pill.addEventListener('click', () => {
                    activeCategory = pill.dataset.categoryFilter || 'all';

                    // visual active state
                    categoryPills.forEach(p => {
                        p.classList.remove('bg-[#FFDC3C]', 'border-transparent');
                        p.classList.add('bg-white', 'border-[#FFE44D]');
                    });

                    pill.classList.remove('bg-white', 'border-[#FFE44D]');
                    pill.classList.add('bg-[#FFDC3C]', 'border-transparent');

                    applyFilters();
                });
            });

            /* ---------- SIMPLE ORDER STATE (FRONT-END ONLY) ---------- */
            const order = []; // { name, price, qty }

            const orderBody  = document.getElementById('order-items-body');
            const emptyState = document.getElementById('order-empty-state');
            const subtotalEl = document.getElementById('subtotal-amount');
            const taxEl      = document.getElementById('tax-amount');
            const payableEl  = document.getElementById('payable-amount');

            function formatCurrency(value) {
                return '₱' + value.toFixed(2);
            }

            function recalcTotals() {
                let subtotal = 0;
                order.forEach(item => {
                    subtotal += item.price * item.qty;
                });
                const tax = subtotal * 0.12;
                const payable = subtotal + tax;

                subtotalEl.textContent = formatCurrency(subtotal);
                taxEl.textContent      = formatCurrency(tax);
                payableEl.textContent  = formatCurrency(payable);
            }

            function renderOrder() {
                orderBody.innerHTML = '';

                if (order.length === 0) {
                    emptyState.style.display = 'block';
                    recalcTotals();
                    return;
                }

                emptyState.style.display = 'none';

                order.forEach((item, index) => {
                    const tr = document.createElement('tr');
                    tr.className = 'border-b border-gray-100 last:border-0';

                    tr.innerHTML = `
                        <td class="py-1 pr-2 text-[11px]">${item.name}</td>
                        <td class="py-1 text-center">
                            <div class="inline-flex items-center border rounded-full overflow-hidden">
                                <button type="button" class="px-2 text-[11px]" data-action="dec" data-index="${index}">-</button>
                                <span class="px-2 text-[11px]">${item.qty}</span>
                                <button type="button" class="px-2 text-[11px]" data-action="inc" data-index="${index}">+</button>
                            </div>
                        </td>
                        <td class="py-1 text-right text-[11px]">${formatCurrency(item.price)}</td>
                        <td class="py-1 text-right text-[11px]">${formatCurrency(item.price * item.qty)}</td>
                        <td class="py-1 text-right">
                            <button type="button" class="text-red-500 text-xs" data-action="remove" data-index="${index}">✕</button>
                        </td>
                    `;
                    orderBody.appendChild(tr);
                });

                recalcTotals();
            }

            function addItemToOrder(name, price) {
                price = parseFloat(price);
                const existing = order.find(item => item.name === name && item.price === price);
                if (existing) {
                    existing.qty += 1;
                } else {
                    order.push({ name, price, qty: 1 });
                }
                renderOrder();
            }

            // click on menu card -> add to order (state stays even if category changes)
            menuCards.forEach(card => {
                card.addEventListener('click', () => {
                    const name  = card.dataset.name;
                    const price = card.dataset.price;
                    if (!name || !price) return;

                    addItemToOrder(name, price);
                });
            });

            // handle +/-/remove
            orderBody.addEventListener('click', (e) => {
                const btn = e.target.closest('button');
                if (!btn) return;

                const index  = parseInt(btn.dataset.index, 10);
                const action = btn.dataset.action;

                if (Number.isNaN(index) || !order[index]) return;

                if (action === 'inc') {
                    order[index].qty += 1;
                } else if (action === 'dec') {
                    order[index].qty -= 1;
                    if (order[index].qty <= 0) {
                        order.splice(index, 1);
                    }
                } else if (action === 'remove') {
                    order.splice(index, 1);
                }

                renderOrder();
            });

            /* ---------- PAYMENT BUTTON FEEDBACK (TEMP) ---------- */
            function getOrderSummaryText() {
                if (order.length === 0) return 'No items in order.';
                let lines = order.map(item => `${item.qty} x ${item.name}`);
                lines.push(`\nSubtotal: ${subtotalEl.textContent}`);
                lines.push(`Payable: ${payableEl.textContent}`);
                return lines.join('\n');
            }

            const payCashBtn = document.getElementById('pay-cash');
            const payCardBtn = document.getElementById('pay-card');
            const payEpayBtn = document.getElementById('pay-epay');
            const printBtn   = document.getElementById('print-order');

            payCashBtn?.addEventListener('click', () =>
                alert('Payment Method: Cash\n\n' + getOrderSummaryText())
            );
            payCardBtn?.addEventListener('click', () =>
                alert('Payment Method: Card\n\n' + getOrderSummaryText())
            );
            payEpayBtn?.addEventListener('click', () =>
                alert('Payment Method: E-pay\n\n' + getOrderSummaryText())
            );
            printBtn?.addEventListener('click', () =>
                alert('Print / QR generation placeholder\n\n' + getOrderSummaryText())
            );

            // initial render
            renderOrder();
            applyFilters();
        });
</script>
@endsection
