<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            ['nama' => 'Andi Prasetyo',   'jurusan' => 'Teknik Informatika'],
            ['nama' => 'Siti Rahayu',     'jurusan' => 'Sistem Informasi'],
            ['nama' => 'Rizky Firmansyah','jurusan' => 'Manajemen Informatika'],
        ];

        return view('mahasiswa', compact('mahasiswa'));
    }
}
