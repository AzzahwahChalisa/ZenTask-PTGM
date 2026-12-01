<x-zen-layout title="Papan Saya">
    @php $semua = $boards->flatMap->kartu; @endphp

    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-extrabold text-emerald-950">Papan Saya</h1>
            <p class="text-emerald-700">Kelola kerjaan dan pantau progresmu.</p>
        </div>
        <form method="POST" action="{{ route('boards.store') }}" class="flex gap-2">@csrf
            <input name="nama" required placeholder="Nama papan baru..." class="rounded-xl border-emerald-200 px-4 py-2 w-64 focus:border-emerald-500 focus:ring-emerald-500">
            <button class="rounded-xl btn-zen font-semibold px-5">+ Papan</button>
        </form>
    </div>

    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="rounded-2xl bg-white p-5 shadow-sm"><div class="text-sm text-emerald-700">Total tugas</div><div class="text-3xl font-extrabold">{{ $semua->count() }}</div></div>
        <div class="rounded-2xl bg-white p-5 shadow-sm"><div class="text-sm text-emerald-700">Selesai</div><div class="text-3xl font-extrabold text-emerald-600">{{ $semua->where('status', 'done')->count() }}</div></div>
        <div class="rounded-2xl bg-white p-5 shadow-sm"><div class="text-sm text-emerald-700">Terlambat</div><div class="text-3xl font-extrabold text-rose-600">{{ $semua->filter->telat->count() }}</div></div>
    </div>

    @if($mepet->count())
    <div class="rounded-2xl bg-amber-50 border border-amber-200 p-5 mb-6">
        <div class="font-bold text-amber-800 mb-2">⏰ Pengingat deadline</div>
        <ul class="space-y-1 text-sm">
            @foreach($mepet as $k)
            <li class="flex justify-between gap-3">
                <span>{{ $k->judul }} <span class="text-emerald-700">· {{ $k->board->nama }}</span></span>
                <span class="{{ $k->telat ? 'text-rose-600 font-semibold' : 'text-amber-700' }}">{{ $k->deadline->format('d M Y') }}{{ $k->telat ? ' · terlambat' : '' }}</span>
            </li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($boards as $b)
        <div class="rounded-2xl bg-white p-5 shadow-sm hover:shadow-lg transition">
            <a href="{{ route('boards.show', $b) }}" class="block">
                <div class="text-lg font-bold">{{ $b->nama }}</div>
                <div class="text-sm text-emerald-700 mb-3">{{ $b->kartu->count() }} tugas</div>
                <div class="h-2.5 rounded-full bg-emerald-100 overflow-hidden"><div class="h-full rounded-full bar-zen" style="width: {{ $b->progres() }}%"></div></div>
                <div class="mt-1 text-xs font-semibold text-emerald-600">{{ $b->progres() }}% selesai</div>
            </a>
            <form method="POST" action="{{ route('boards.destroy', $b) }}" onsubmit="return confirm('Hapus papan ini beserta semua tugasnya?')" class="mt-3 text-right">@csrf @method('DELETE')
                <button class="text-xs text-emerald-600/70 hover:text-rose-600">Hapus</button>
            </form>
        </div>
        @empty
        <div class="sm:col-span-2 lg:col-span-3 rounded-2xl border-2 border-dashed border-emerald-300 p-12 text-center text-emerald-700">Belum ada papan. Buat yang pertama di atas 👆</div>
        @endforelse
    </div>
</x-zen-layout>
