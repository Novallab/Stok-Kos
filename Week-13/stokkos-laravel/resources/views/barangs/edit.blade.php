@extends('layouts.app')

@section('title', 'Edit Barang & Foto - StokKos Laravel')

@section('content')
<div class="max-w-xl mx-auto bg-slate-900/90 p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-6 shadow-xl">

    <div class="border-b border-slate-800 pb-4">
        <h2 class="text-xl font-black text-white">Edit Data &amp; Foto Barang</h2>
        <p class="text-xs text-slate-400 mt-1">Jika foto baru dipilih, file lama di storage akan diganti otomatis.</p>
    </div>

    <form action="{{ route('barangs.update', $barang->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        @include('barangs._form', ['barang' => $barang])

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('barangs.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold transition">
                Batal
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-extrabold transition shadow-md shadow-blue-600/30">
                Perbarui Barang
            </button>
        </div>
    </form>

</div>
@endsection
