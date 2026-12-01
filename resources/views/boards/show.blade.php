<x-zen-layout :title="$board->nama">
    @php
        $kolom = [
            'todo'  => ['Akan Dikerjakan', 'bg-slate-400'],
            'doing' => ['Sedang Dikerjakan', 'bg-amber-400'],
            'done'  => ['Selesai', 'bg-emerald-500'],
        ];
        $urut = array_keys($kolom);
    @endphp

    <a href="{{ route('boards.index') }}" class="text-sm text-emerald-700 hover:text-emerald-950">← Semua papan</a>
    <div class="flex flex-wrap items-center justify-between gap-4 mt-2 mb-6">
        <h1 class="text-3xl font-extrabold text-emerald-950">{{ $board->nama }}</h1>
        <div class="w-64">
            <div class="flex justify-between text-sm font-semibold mb-1 text-emerald-900"><span>Progres</span><span class="text-emerald-700">{{ $board->progres() }}%</span></div>
            <div class="h-3 rounded-full bg-white/70 overflow-hidden"><div class="h-full rounded-full bar-zen" style="width: {{ $board->progres() }}%"></div></div>
        </div>
    </div>

    <form method="POST" action="{{ route('kartu.store', $board) }}" class="rounded-2xl bg-white p-4 shadow-sm grid md:grid-cols-6 gap-3 mb-6">@csrf
        <input name="judul" required placeholder="Tugas baru..." class="md:col-span-3 rounded-xl border-emerald-200 focus:border-emerald-500 focus:ring-emerald-500">
        <input type="date" name="deadline" class="md:col-span-2 rounded-xl border-emerald-200 focus:border-emerald-500 focus:ring-emerald-500">
        <button class="rounded-xl btn-zen font-semibold py-2">+ Tambah</button>
    </form>

    <div class="grid md:grid-cols-3 gap-5 items-start">
        @foreach($kolom as $s => [$label, $warna])
        <div class="rounded-2xl bg-white/60 backdrop-blur border border-white/60 p-4 space-y-3">
            <div class="flex items-center gap-2 font-bold text-emerald-950">
                <span class="w-3 h-3 rounded-full {{ $warna }}"></span>{{ $label }}
                <span class="ml-auto text-xs bg-white rounded-full px-2 py-0.5 text-emerald-700">{{ $board->kartu->where('status', $s)->count() }}</span>
            </div>
            @foreach($board->kartu->where('status', $s) as $k)
            <div class="rounded-xl bg-white p-4 shadow-sm hover:shadow-md transition">
                <div class="font-medium {{ $s == 'done' ? 'line-through text-emerald-600/70' : '' }}">{{ $k->judul }}</div>
                @if($k->deadline)
                <span class="inline-block mt-2 text-xs font-semibold rounded-full px-2.5 py-1 {{ $k->telat ? 'bg-rose-100 text-rose-700' : ($k->mepet ? 'bg-amber-100 text-amber-700' : 'bg-emerald-50 text-emerald-800') }}">
                    📅 {{ $k->deadline->format('d M Y') }}{{ $k->telat ? ' · terlambat' : ($k->mepet ? ' · segera' : '') }}
                </span>
                @endif
                <div class="flex items-center gap-1.5 mt-3">
                    @php $i = array_search($s, $urut); @endphp
                    @foreach([-1 => '←', 1 => '→'] as $d => $ikon)
                        @if(isset($urut[$i + $d]))
                        <form method="POST" action="{{ route('kartu.update', $k) }}">@csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ $urut[$i + $d] }}">
                            <button class="w-8 h-8 rounded-lg bg-emerald-50 hover:bg-emerald-100 hover:text-emerald-700 font-bold">{{ $ikon }}</button>
                        </form>
                        @endif
                    @endforeach
                    <form method="POST" action="{{ route('kartu.destroy', $k) }}" onsubmit="return confirm('Hapus tugas ini?')" class="ml-auto">@csrf @method('DELETE')
                        <button class="text-xs text-emerald-600/70 hover:text-rose-600">Hapus</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endforeach
    </div>
</x-zen-layout>
