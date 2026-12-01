<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Supplier;
use Illuminate\Http\Request;

class PembelianController extends Controller
{
    /**
     * Menampilkan daftar data pembelian.
     */
    public function index()
    {
        return view('pembelian.index', [
            'title' => 'Data Pembelian',
            'pembelians' => Pembelian::with('supplier')->latest()->get(),
        ]);
    }

    /**
     * Menampilkan form tambah data pembelian.
     */
    public function create()
    {
        return view('pembelian.create', [
            'title' => 'Tambah Data Pembelian',
            'suppliers' => Supplier::all(),
        ]);
    }

        /**
     * Menyimpan data pembelian.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'nomor_faktur' => 'required',
            'tanggal_pembelian' => 'required|date',
            'nama_obat' => 'required',
            'jumlah' => 'required|integer|min:1',
            'harga_beli' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
        ], [
            'supplier_id.required' => 'Supplier wajib di input',
            'supplier_id.exists' => 'Supplier tidak valid',
            'nomor_faktur.required' => 'Nomor faktur wajib di input',
            'tanggal_pembelian.required' => 'Tanggal pembelian wajib di input',
            'tanggal_pembelian.date' => 'Format tanggal tidak valid',
            'nama_obat.required' => 'Nama obat wajib di input',
            'jumlah.required' => 'Jumlah wajib di input',
            'jumlah.integer' => 'Jumlah harus berupa angka bulat',
            'jumlah.min' => 'Jumlah minimal 1',
            'harga_beli.required' => 'Harga beli wajib di input',
            'harga_beli.numeric' => 'Harga beli harus berupa angka',
            'total.required' => 'Total wajib di input',
            'total.numeric' => 'Total harus berupa angka',
        ]);

        Pembelian::create($validatedData);

        return redirect()->route('pembelian.index')
            ->with('success', 'Data Pembelian berhasil ditambahkan');
    }

        /**
     * Menampilkan form edit data pembelian.
     */
    public function edit(Pembelian $pembelian)
    {
        return view('pembelian.edit', [
            'title' => 'Edit Data Pembelian',
            'pembelian' => $pembelian,
            'suppliers' => Supplier::all(),
        ]);
    }

        /**
     * Memperbarui data pembelian.
     */
    public function update(Request $request, Pembelian $pembelian)
    {
        $validatedData = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'nomor_faktur' => 'required',
            'tanggal_pembelian' => 'required|date',
            'nama_obat' => 'required',
            'jumlah' => 'required|integer|min:1',
            'harga_beli' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
        ], [
            'supplier_id.required' => 'Supplier wajib di input',
            'supplier_id.exists' => 'Supplier tidak valid',
            'nomor_faktur.required' => 'Nomor faktur wajib di input',
            'tanggal_pembelian.required' => 'Tanggal pembelian wajib di input',
            'tanggal_pembelian.date' => 'Format tanggal tidak valid',
            'nama_obat.required' => 'Nama obat wajib di input',
            'jumlah.required' => 'Jumlah wajib di input',
            'jumlah.integer' => 'Jumlah harus berupa angka bulat',
            'jumlah.min' => 'Jumlah minimal 1',
            'harga_beli.required' => 'Harga beli wajib di input',
            'harga_beli.numeric' => 'Harga beli harus berupa angka',
            'total.required' => 'Total wajib di input',
            'total.numeric' => 'Total harus berupa angka',
        ]);

        $pembelian->update($validatedData);

        return redirect()->route('pembelian.index')
            ->with('success', 'Data Pembelian berhasil diubah');
    }

        /**
     * Menghapus data pembelian.
     */
    public function destroy(Pembelian $pembelian)
    {
        $pembelian->delete();

        return redirect()->route('pembelian.index')
            ->with('success', 'Data Pembelian berhasil dihapus');
    }

        /**
     * Menampilkan detail data pembelian.
     */
    public function show(Pembelian $pembelian)
    {
        return view('pembelian.show', [
            'title' => 'Detail Pembelian',
            'pembelian' => $pembelian,
        ]);
    }
}
