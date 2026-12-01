<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        return view('supplier.index', [
            'title' => 'supplier',
            'suppliers' => Supplier::latest()->get(),
            
            ]);
    }

            /**
     * Menampilkan form tambah data supplier.
     */
    public function create()
    {
        return view('supplier.create', [
            'title' => 'Tambah Data Supplier',
        ]);
    }

    /**
     * Menyimpan data supplier.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required',
            'alamat' => 'required',
            'telepon' => 'required|numeric',
            'email' => 'required|email',
        ], [
            'nama_supplier.required' => 'Nama supplier wajib di input',
            'alamat.required' => 'Alamat wajib di input',
            'telepon.numeric' => 'Telepon harus berupa angka',
            'email.required' => 'Email wajib di input',
            'email.email' => 'Format email tidak valid',
        ]);

        Supplier::create($validated);

        return redirect()->route('supplier.index')
            ->with('success', 'Data Supplier berhasil ditambahkan');
    }

        /**
     * Menampilkan form ubah data supplier.
     */
    public function edit(Supplier $supplier)
    {
        return view('supplier.edit', [
            'title' => 'Ubah Data Supplier',
            'supplier' => $supplier,
        ]);
    }

    /**
     * Menyimpan perubahan data supplier.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required',
            'alamat' => 'required',
            'telepon' => 'required|numeric',
            'email' => 'required|email',
        ], [
            'nama_supplier.required' => 'Nama supplier wajib di input',
            'alamat.required' => 'Alamat wajib di input',
            'telepon.required' => 'Telepon wajib di input',
            'telepon.numeric' => 'Telepon harus berupa angka',
            'email.required' => 'Email wajib di input',
            'email.email' => 'Format email tidak valid',
        ]);

        $supplier->update($validated);

        return redirect()->route('supplier.index')
            ->with('success', 'Data Supplier berhasil diubah');
    }

        /**
     * Menampilkan detail data supplier.
     */
    public function show(Supplier $supplier)
    {
        return view('supplier.show', [
            'title' => 'Detail Supplier',
            'supplier' => $supplier,
        ]);
    }

        /**
     * Menghapus data supplier.
     */
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('supplier.index')
            ->with('success', 'Data Supplier berhasil dihapus');
    }

}
 