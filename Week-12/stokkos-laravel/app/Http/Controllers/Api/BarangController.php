<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

/**
 * RESTful API BarangController (Week 10 - Week 12)
 * Mendukung upload file gambar (FormData / multipart) dan validasi JSON (422).
 */
class BarangController extends Controller
{
    // GET /api/barangs -> 200
    public function index()
    {
        $barangs = Barang::latest()->get()->map(function ($item) {
            return $this->formatBarang($item);
        });

        return response()->json(['data' => $barangs], 200);
    }

    // POST /api/barangs -> 201 | 422
    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            Barang::rules(false),
            Barang::messages()
        );

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data tidak valid.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('barangs', 'public');
        }

        $barang = Barang::create($data);

        return response()->json([
            'message' => 'Barang berhasil ditambahkan.',
            'data'    => $this->formatBarang($barang),
        ], 201);
    }

    // GET /api/barangs/{id} -> 200 | 404
    public function show($id)
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return $this->notFound();
        }

        return response()->json(['data' => $this->formatBarang($barang)], 200);
    }

    // PUT|PATCH /api/barangs/{id} (atau POST dengan _method=PUT untuk FormData) -> 200 | 404 | 422
    public function update(Request $request, $id)
    {
        $barang = Barang::find($id);
        if (!$barang) {
            return $this->notFound();
        }

        $validator = Validator::make(
            $request->all(),
            Barang::rules(true),
            Barang::messages()
        );

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data tidak valid.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        if ($request->hasFile('image')) {
            if ($barang->image && Storage::disk('public')->exists($barang->image)) {
                Storage::disk('public')->delete($barang->image);
            }
            $data['image'] = $request->file('image')->store('barangs', 'public');
        } else {
            unset($data['image']);
        }

        $barang->update($data);

        return response()->json([
            'message' => 'Barang berhasil diperbarui.',
            'data'    => $this->formatBarang($barang),
        ], 200);
    }

    // DELETE /api/barangs/{id} -> 200 | 404
    public function destroy($id)
    {
        $barang = Barang::find($id);
        if (!$barang) {
            return $this->notFound();
        }

        if ($barang->image && Storage::disk('public')->exists($barang->image)) {
            Storage::disk('public')->delete($barang->image);
        }

        $barang->delete();

        return response()->json(['message' => 'Barang berhasil dihapus.'], 200);
    }

    protected function formatBarang(Barang $barang): array
    {
        return [
            'id'         => $barang->id,
            'nama'       => $barang->nama,
            'kategori'   => $barang->kategori,
            'stok'       => $barang->stok,
            'satuan'     => $barang->satuan,
            'deskripsi'  => $barang->deskripsi,
            'image'      => $barang->image,
            'image_url'  => $barang->image ? asset('storage/' . $barang->image) : null,
            'created_at' => $barang->created_at,
            'updated_at' => $barang->updated_at,
        ];
    }

    protected function notFound()
    {
        return response()->json(['message' => 'Barang tidak ditemukan.'], 404);
    }
}
