<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Controller Web Barang (Week 9 - Week 12: File Storage & File Upload)
 * Task 02: Build File Upload ($request->file('image')->store('barangs', 'public'))
 * Task 03: Add File Validation (required|image|max:2048)
 */
class BarangController extends Controller
{
    /**
     * READ: Menampilkan semua data barang beserta gambar dari storage.
     */
    public function index()
    {
        $barangs = Barang::latest()->get();

        return view('barangs.index', compact('barangs'));
    }

    /**
     * CREATE: Menampilkan form tambah barang (enctype="multipart/form-data").
     */
    public function create()
    {
        return view('barangs.create');
    }

    /**
     * CREATE (Store): Validasi input + file gambar, simpan file ke disk public, simpan path ke DB.
     */
    public function store(Request $request)
    {
        // Task 03: Validasi field dan file upload ('image' => 'required|image|max:2048')
        $validated = $request->validate(
            Barang::rules(false),
            Barang::messages()
        );

        // Task 02: Ambil file dari request dan simpan ke storage/app/public/barangs/
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('barangs', 'public');
            $validated['image'] = $path;
        }

        Barang::create($validated);

        return redirect()
            ->route('barangs.index')
            ->with('success', 'Barang baru dan gambar berhasil disimpan ke database & storage!');
    }

    /**
     * UPDATE (Edit): Menampilkan form edit barang.
     */
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);

        return view('barangs.edit', compact('barang'));
    }

    /**
     * UPDATE: Validasi data, ganti gambar di storage jika user mengunggah gambar baru.
     */
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $validated = $request->validate(
            Barang::rules(true),
            Barang::messages()
        );

        // Jika ada gambar baru, hapus gambar lama dari storage lalu simpan gambar baru
        if ($request->hasFile('image')) {
            if ($barang->image && Storage::disk('public')->exists($barang->image)) {
                Storage::disk('public')->delete($barang->image);
            }
            $validated['image'] = $request->file('image')->store('barangs', 'public');
        } else {
            unset($validated['image']);
        }

        $barang->update($validated);

        return redirect()
            ->route('barangs.index')
            ->with('success', 'Data barang berhasil diperbarui!');
    }

    /**
     * DELETE: Hapus file fisik dari storage (jika ada) dan hapus record dari database.
     */
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->image && Storage::disk('public')->exists($barang->image)) {
            Storage::disk('public')->delete($barang->image);
        }

        $barang->delete();

        return redirect()
            ->route('barangs.index')
            ->with('success', 'Barang dan file gambarnya berhasil dihapus!');
    }
}
