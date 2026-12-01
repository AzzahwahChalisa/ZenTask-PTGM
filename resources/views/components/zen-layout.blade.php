<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Papan' }} · ZenTask</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 50%, #a7f3d0 100%); background-attachment: fixed; }
        .btn-zen { background: linear-gradient(135deg, #10b981, #059669 60%, #047857); color: #fff; }
        .btn-zen:hover { filter: brightness(1.1); }
        .bar-zen { background: linear-gradient(90deg, #6ee7b7, #10b981, #047857); }
        .logo-zen { background: linear-gradient(135deg, #34d399, #047857); }
    </style>
</head>
<body class="min-h-screen text-emerald-950 antialiased">
    <nav class="bg-white/80 backdrop-blur border-b border-emerald-100 sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ route('boards.index') }}" class="flex items-center gap-2 text-xl font-extrabold text-emerald-900">
                <span class="w-9 h-9 rounded-xl logo-zen text-white grid place-items-center">✓</span>ZenTask
            </a>
            <div class="flex items-center gap-4 text-sm">
                <span class="hidden sm:block text-emerald-700">Halo, <b class="text-emerald-950">{{ auth()->user()->name }}</b></span>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-900 font-medium">Keluar</button>
                </form>
            </div>
        </div>
    </nav>
    <main class="max-w-6xl mx-auto px-6 py-8">
        @if(session('success'))
            <div class="mb-4 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 px-4 py-3 text-sm">{{ $errors->first() }}</div>
        @endif
        {{ $slot }}
    </main>
</body>
</html>
