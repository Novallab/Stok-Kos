@extends('layouts.app')

@section('title', 'Tambah Barang & Upload Foto - StokKos Laravel')

@section('content')
<div class="max-w-xl mx-auto bg-slate-900/90 p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-6 shadow-xl">

    <div class="border-b border-slate-800 pb-4">
        <h2 class="text-xl font-black text-white">Tambah Barang Baru + Upload Foto</h2>
        <p class="text-xs text-slate-400 mt-1">Mengirim file via <code class="text-teal-400 font-mono">multipart/form-data</code> lalu disimpan ke <code class="text-teal-400 font-mono">storage/app/public/barangs</code></p>
    </div>

    <form action="{{ route('barangs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        @include('barangs._form')

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('barangs.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold transition">
                Batal
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 text-xs font-extrabold transition shadow-md shadow-teal-500/20">
                Upload &amp; Simpan Barang
            </button>
        </div>
    </form>

</div>
@endsection
