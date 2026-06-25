<?php

namespace App\Http\Controllers;

class MahasiswaController extends Controller
{
    public function index()
    {
        $nama = "Bayu Ar";
        $jurusan = "Teknik Informatika";

        return view('mahasiswa', compact('nama', 'jurusan'));
    }
}
