@extends('layouts.app')

@section('title', 'Daftar Barang - StokKos Laravel (Week 12)')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-800">
        <div>
            <h2 class="text-2xl font-black text-white">Inventaris Kos &amp; Galeri Foto (Sprint 10)</h2>
            <p class="text-xs text-slate-400 mt-1">
                Gambar ditampilkan dari symbolic link <code class="text-teal-400 font-mono">asset('storage/' . $barang-&gt;image)</code>
            </p>
        </div>
        <a href="{{ route('barangs.create') }}" class="px-4 py-2.5 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 text-xs font-extrabold transition shadow-md shadow-teal-500/20 flex items-center gap-1.5 w-fit">
            <span>+</span> <span>Tambah &amp; Upload Foto</span>
        </a>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-800 bg-slate-900">
        <table class="w-full text-left text-sm text-slate-300">
            <thead class="bg-slate-950 text-xs uppercase font-mono tracking-wider text-slate-400 border-b border-slate-800">
                <tr>
                    <th class="py-3.5 px-4 text-center w-14">No</th>
                    <th class="py-3.5 px-4 w-28">Foto (Storage)</th>
                    <th class="py-3.5 px-4">Nama Barang &amp; Path DB</th>
                    <th class="py-3.5 px-4">Kategori</th>
                    <th class="py-3.5 px-4 text-center">Stok</th>
                    <th class="py-3.5 px-6">Deskripsi</th>
                    <th class="py-3.5 px-4 text-center w-40">Aksi (CRUD)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/80">
                @forelse($barangs as $index => $b)
                <tr class="hover:bg-slate-800/30 transition">
                    <td class="py-4 px-4 text-center font-mono text-xs text-slate-500">{{ $index + 1 }}</td>
                    <td class="py-4 px-4">
                        @if($b->image)
                            <img src="{{ asset('storage/' . $b->image) }}" alt="{{ $b->nama }}" class="w-16 h-16 object-cover rounded-xl border border-slate-700 bg-slate-950">
                        @else
                            <div class="w-16 h-16 rounded-xl border border-dashed border-slate-700 bg-slate-950 flex items-center justify-center text-xs text-slate-500">
                                No Img
                            </div>
                        @endif
                    </td>
                    <td class="py-4 px-4">
                        <p class="font-bold text-white">{{ $b->nama }}</p>
                        <p class="text-[11px] font-mono text-teal-400 mt-0.5">{{ $b->image ?? 'null' }}</p>
                    </td>
                    <td class="py-4 px-4">
                        <span class="px-2 py-0.5 rounded-lg bg-slate-800 text-slate-300 text-xs border border-slate-700">{{ $b->kategori }}</span>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold font-mono {{ $b->stok == 0 ? 'bg-rose-500/20 text-rose-400 border border-rose-500/30' : 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' }}">
                            {{ $b->stok }} {{ $b->satuan }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-slate-400 text-xs leading-relaxed">{{ $b->deskripsi }}</td>
                    <td class="py-4 px-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('barangs.edit', $b->id) }}" class="px-3 py-1.5 rounded-lg bg-blue-600/20 hover:bg-blue-600 text-blue-300 hover:text-white border border-blue-500/30 text-xs font-semibold transition">
                                Edit
                            </a>
                            <form action="{{ route('barangs.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Hapus barang beserta fotonya dari storage?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-600/20 hover:bg-red-600 text-red-300 hover:text-white border border-red-500/30 text-xs font-semibold transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-8 text-slate-500">
                        Belum ada data barang. Klik <strong>+ Tambah &amp; Upload Foto</strong>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
