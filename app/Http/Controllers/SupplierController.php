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
}
 