<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Travel Buddy</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="w-64 bg-white border-r border-slate-200 flex flex-col">
            <div class="px-6 py-5 text-xl font-bold text-indigo-600">
                Travel Buddy
            </div>
            <nav class="flex-1 px-3 space-y-1">
                @php
                    $items = [
                        ['label' => 'Home',    'route' => 'home'],
                        ['label' => 'Trips',   'route' => 'trips.index'],
                        ['label' => 'Wallet',  'route' => 'wallet'],
                        ['label' => 'Alerts',  'route' => 'alerts'],
                        ['label' => 'Profile', 'route' => 'profile'],
                    ];
                @endphp
                @foreach ($items as $item)
                    <a href="{{ route($item['route']) }}"
                       class="block px-3 py-2 rounded-lg text-sm font-medium
                              {{ request()->routeIs($item['route'])
                                 ? 'bg-indigo-50 text-indigo-700'
                                 : 'text-slate-600 hover:bg-slate-100' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </aside>

        {{-- Main content --}}
        <main class="flex-1 p-8">
            @yield('content')
        </main>
    </div>
</body>
</html>