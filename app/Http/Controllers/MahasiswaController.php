<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // /mengambil eloquent model Mahasiswa untuk menampilkan data mahasiswa
        $datas = Mahasiswa::when($search, function ($query, $search) { // /closure atau anonymous function untuk menambahkan kondisi pencarian jika ada input pencarian
            return $query->where('nim', 'like', "%{$search}%") // /like akan menjalankan pencarian dengan kata kunci yang mirip dengan input pencarian, % digunakan untuk menandai bahwa kata kunci bisa berada di awal, tengah, atau akhir dari string
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('prodi', 'like', "%{$search}%");
        })->latest()->paginate(3)->withQueryString(); // /latest() = untuk menampilkan data terbaru, paginate(5) = untuk menampilkan 5 data per halaman

        return view('datamahasiswa', compact('datas', 'search')); // /compact = function untuk mengirim data ke view
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(Request $request)
    {
        $input = $request->except('foto'); // Mengambil semua input kecuali 'foto'
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namafile = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('images'), $namafile);
            $input['foto'] = $namafile;
        }
        Mahasiswa::create($input);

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
        $input = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'integer', Rule::unique('mahasiswas', 'nim')->ignore($data)],
            'prodi' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('mahasiswas', 'email')->ignore($data)],
            'nohp' => ['required', 'integer'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        unset($input['foto']);

        $oldFoto = $data->foto;
        $newFoto = null;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $newFoto = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('images'), $newFoto);
            $input['foto'] = $newFoto;
        }

        $data->update($input);

        if ($newFoto && $oldFoto !== $newFoto && file_exists(public_path('images/'.$oldFoto))) {
            File::delete(public_path('images/'.$oldFoto));
        }

        return redirect()->route('mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function hapusdata($id)
    {
        $data = Mahasiswa::findOrFail($id);
        $data->delete();

        return redirect()->route('mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
