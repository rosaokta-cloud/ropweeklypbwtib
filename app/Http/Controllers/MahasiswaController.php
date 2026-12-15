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

    public function getMahasiswa($id)
    {
        $data = Mahasiswa::findOrFail($id);
        return view('tampildata', compact('data'));
    }

    public function editdata(Request $request, $id)
    {
        $data = Mahasiswa::findOrFail($id);
        $data->update($request->all());
        return redirect()->route('mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function hapusdata($id)
    {
        $data = Mahasiswa::findOrFail($id);
        $data->delete();
        return redirect()->route('mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
