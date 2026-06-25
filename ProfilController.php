<?php

namespace App\Http\Controllers;

class ProfilController extends Controller
{
    public function index()
    {
        $nama = "Bayu Ar";
        $kelas = "TI-4A";

        return view('profil', compact('nama', 'kelas'));
    }
}
