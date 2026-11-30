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
}
