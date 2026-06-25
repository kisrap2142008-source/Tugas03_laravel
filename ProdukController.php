<?php

namespace App\Http\Controllers;

class ProdukController extends Controller
{
    public function index()
    {
        $namaProduk = "Laptop Asus Vivobook";
        $harga = 7500000;

        return view('produk', compact('namaProduk', 'harga'));
    }
}
