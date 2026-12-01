<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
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
}
