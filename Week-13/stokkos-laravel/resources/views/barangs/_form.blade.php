@php
    $isEdit = isset($barang);
@endphp

<div>
    <label class="block text-xs font-mono font-bold text-slate-400 uppercase mb-1">Nama Barang</label>
    <input type="text" name="nama" value="{{ old('nama', $barang->nama ?? '') }}" placeholder="Contoh: Indomie Goreng / Sabun Mandi"
        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border @error('nama') border-rose-500 @else border-slate-800 @enderror text-sm text-white focus:outline-none focus:border-teal-500">
    @error('nama')
        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="grid grid-cols-2 gap-3">
    <div>
        <label class="block text-xs font-mono font-bold text-slate-400 uppercase mb-1">Kategori</label>
        <select name="kategori" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border @error('kategori') border-rose-500 @else border-slate-800 @enderror text-sm text-white focus:outline-none focus:border-teal-500">
            @foreach(['Makanan', 'Mandi', 'Kebersihan', 'P3K'] as $kat)
                <option value="{{ $kat }}" {{ old('kategori', $barang->kategori ?? 'Makanan') === $kat ? 'selected' : '' }}>
                    {{ $kat }}
                </option>
            @endforeach
        </select>
        @error('kategori')
            <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="block text-xs font-mono font-bold text-slate-400 uppercase mb-1">Stok &amp; Satuan</label>
        <div class="flex gap-2">
            <input type="number" name="stok" min="0" value="{{ old('stok', $barang->stok ?? 1) }}"
                class="w-1/2 px-3 py-2.5 rounded-xl bg-slate-900 border @error('stok') border-rose-500 @else border-slate-800 @enderror text-sm text-white focus:outline-none focus:border-teal-500">
            <input type="text" name="satuan" value="{{ old('satuan', $barang->satuan ?? 'Pcs') }}"
                class="w-1/2 px-3 py-2.5 rounded-xl bg-slate-900 border @error('satuan') border-rose-500 @else border-slate-800 @enderror text-sm text-white focus:outline-none focus:border-teal-500">
        </div>
        @error('stok')
            <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
        @enderror
        @error('satuan')
            <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div>
    <label class="block text-xs font-mono font-bold text-slate-400 uppercase mb-1">Deskripsi Kebutuhan</label>
    <textarea name="deskripsi" rows="3" placeholder="Jelaskan kebutuhan barang ini..."
        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border @error('deskripsi') border-rose-500 @else border-slate-800 @enderror text-sm text-white focus:outline-none focus:border-teal-500">{{ old('deskripsi', $barang->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
    @enderror
</div>

{{-- Task 02 & Task 03: Input File Upload + Validasi Gambar (max:2048 KB) --}}
<div>
    <label class="block text-xs font-mono font-bold text-slate-400 uppercase mb-1">
        Foto Barang {{ $isEdit ? '(Opsional saat edit)' : '(Wajib, max 2MB)' }}
    </label>

    @if($isEdit && $barang->image)
        <div class="mb-3 flex items-center gap-3 p-3 rounded-xl bg-slate-900 border border-slate-800">
            <img src="{{ asset('storage/' . $barang->image) }}" alt="{{ $barang->nama }}" class="w-16 h-16 object-cover rounded-lg border border-slate-700">
            <div class="text-xs">
                <p class="text-slate-300 font-semibold">Gambar saat ini:</p>
                <p class="font-mono text-teal-400 break-all">{{ $barang->image }}</p>
            </div>
        </div>
    @endif

    <input type="file" name="image" accept="image/*"
        class="w-full text-xs text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-500 file:text-slate-950 hover:file:bg-teal-400 bg-slate-900 border @error('image') border-rose-500 @else border-slate-800 @enderror rounded-xl p-2 cursor-pointer">
    <p class="text-[11px] text-slate-500 mt-1">Aturan validasi: <code class="text-teal-400">{{ $isEdit ? 'nullable|image|max:2048' : 'required|image|max:2048' }}</code></p>
    @error('image')
        <p class="text-xs text-rose-400 mt-1 font-semibold">{{ $message }}</p>
    @enderror
</div>
