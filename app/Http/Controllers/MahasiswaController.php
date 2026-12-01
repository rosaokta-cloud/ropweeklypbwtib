<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public static function index()
    {
        //mengambil eloquent model Mahasiswa untuk menampilkan data mahasiswa
        $datas = Mahasiswa::all();    
        return view('datamahasiswa', compact('datas')); //compact = function untuk mengirim data ke view
    }
    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(Request $request)
    {
        Mahasiswa::create($request->all());
        return redirect()->route('mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }
}
