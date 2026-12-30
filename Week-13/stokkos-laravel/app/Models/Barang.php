<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Barang (Week 9 - Week 12)
 * Task 01: Menambahkan 'image' ke $fillable untuk menyimpan path file di storage.
 */
class Barang extends Model
{
    protected $table = 'barangs';

    protected $fillable = [
        'nama',
        'kategori',
        'stok',
        'satuan',
        'deskripsi',
        'image',
    ];

    public $timestamps = true;

    /**
     * Aturan validasi terpusat (Week 10 + Week 12 File Validation)
     * Create: image wajib (required|image|max:2048)
     * Update: image opsional agar CRUD edit tetap berjalan tanpa wajib upload ulang
     */
    public static function rules(bool $isUpdate = false): array
    {
        return [
            'nama'      => 'required|string|max:100',
            'kategori'  => 'required|in:Makanan,Mandi,Kebersihan,P3K',
            'stok'      => 'required|integer|min:0',
            'satuan'    => 'required|string|max:20',
            'deskripsi' => 'required|string',
            'image'     => $isUpdate ? 'nullable|image|max:2048' : 'required|image|max:2048',
        ];
    }

    public static function messages(): array
    {
        return [
            'nama.required'      => 'Nama barang wajib diisi.',
            'nama.max'           => 'Nama barang maksimal 100 karakter.',
            'kategori.required'  => 'Kategori wajib dipilih.',
            'kategori.in'        => 'Kategori harus Makanan, Mandi, Kebersihan, atau P3K.',
            'stok.required'      => 'Jumlah stok wajib diisi.',
            'stok.integer'       => 'Stok harus berupa angka bulat.',
            'stok.min'           => 'Stok tidak boleh kurang dari 0.',
            'satuan.required'    => 'Satuan barang wajib diisi.',
            'deskripsi.required' => 'Deskripsi barang wajib diisi.',
            'image.required'     => 'Gambar barang wajib diunggah.',
            'image.image'        => 'File yang diunggah harus berupa gambar (JPG, PNG, WEBP).',
            'image.max'          => 'Ukuran gambar maksimal 2048 KB (2 MB).',
        ];
    }
}
