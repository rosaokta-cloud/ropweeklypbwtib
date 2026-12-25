@extends('layouts.backend')

@section('content')
    <div class="container text-center mt-4 mb-4">
        <h3> Tambah Data Mahasiswa </h3>
    </div>

    <div class="card mb-4 mx-auto" style="max-width: 520px">
        <div class="card-body">
            <div class="row justify-content-center">
                    <form method="POST" action="/insertmahasiswa" enctype="multipart/form-data"> 
                        @csrf
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" aria-describedby="nama">
                        </div>
                        <div class="mb-3">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" class="form-control" id="nim" name="nim" aria-describedby="nim">
                        </div>
                        <div class="mb-3">
                            <label for="prodi" class="form-label">Program Studi</label>
                            <input type="text" class="form-control" id="prodi" name="prodi" aria-describedby="prodi">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" aria-describedby="email">
                        </div>
                        <div class="mb-3">
                            <label for="nohp" class="form-label">No. HP</label>
                            <input type="number" class="form-control" id="nohp" name="nohp" aria-describedby="nohp">
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto</label>
                            <input type="file" accept="image/*" class="form-control" id="foto" name="foto" aria-describedby="foto">
                        </div>
                        <button type="submit" class="btn-solid theme-primary">Submit</button>
                        </form>
            </div>
        </div>
    </div>
@endsection