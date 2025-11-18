{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'PoS')</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased bg-[#F2F2F2] text-gray-900">

    {{-- TOP BAR (logo + user / date / time) --}}
    <header class="w-full bg-white shadow-sm border-b border-[#FFE44D]">
        <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">

            {{-- Left: Logo --}}
            <div class="flex items-center space-x-3">
                {{-- If you have a logo file, replace this text with an <img> --}}
                {{-- <img src="{{ asset('images/logo.png') }}" alt="19hundred workspace" class="h-8"> --}}
                <div class="h-8 w-8 rounded-full bg-[#FFDC3C] flex items-center justify-center text-xs font-bold">
                    19
                </div>
                <div class="flex flex-col leading-tight">
                    <span class="text-sm font-semibold">19hundred</span>
                    <span class="text-[11px] text-gray-500 -mt-1">work.space</span>
                </div>
            </div>

            {{-- Right: User - Date - Time (static for now) --}}
            <div class="text-xs text-gray-700">
                <span class="font-semibold">User</span>
                <span class="mx-2">-</span>
                <span id="header-date">Date</span>
                <span class="mx-2">-</span>
                <span id="header-time">Time</span>
            </div>
        </div>
    </header>

    {{-- MAIN CONTENT AREA (what your POS view will fill) --}}
    <main class="max-w-7xl mx-auto px-4 py-4">
        @yield('content')
    </main>

    {{-- Optional small script to show live Date / Time --}}
    <script>
        function updateHeaderDateTime() {
            const now = new Date();

            const dateOptions = { year: 'numeric', month: 'short', day: 'numeric' };
            const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit' };

            document.getElementById('header-date').textContent =
                now.toLocaleDateString(undefined, dateOptions);

            document.getElementById('header-time').textContent =
                now.toLocaleTimeString(undefined, timeOptions);
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateHeaderDateTime();
            setInterval(updateHeaderDateTime, 1000);
        });
    </script>

    @stack('scripts')
</body>
</html>
