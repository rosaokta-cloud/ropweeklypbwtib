@extends('layouts.backend')

@section('content')
    <div class="container text-center mt-4 mb-4">
        <h3> Data Mahasiswa </h3>
    </div>

    <a href="/tambahmahasiswa" type="button" class="btn-solid theme-success">Tambah Data</a>
    @if(session('success'))
        <div class="alert theme-success" role="alert">
         <p>{{ session('success') }}</p>
    </div>
    @endif

    <form action="{{route('mahasiswa')}}" method="GET" class="d-flex mt-3 mb-3">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control me-2" placeholder="Cari NIM/Nama Mahasiswa/Prodi">
        <button type="submit" class="btn-solid theme-primary">Cari</button>
        @if(request('search'))
            <a href="{{ route('mahasiswa') }}" class="btn-solid theme-secondary ms-2">Reset</a>
        @endif
    </form>

    <div class="table-responsive border rounded mt-4">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                <th scope="col">No</th>
                <th scope="col">Nama</th>
                <th scope="col">NIM</th>
                <th scope="col">Prodi</th>
                <th scope="col">Email</th>
                <th scope="col">No. HP</th>
                <th scope="col">Foto</th>
                <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($datas as $data)
                <tr>
                <th scope="row">{{$datas->firstItem() + $loop->index}}</th>
                <td>{{$data->nama}}</td>
                <td>{{$data->nim}}</td>
                <td>{{$data->prodi}}</td>
                <td>{{$data->email}}</td>
                <td>{{$data->nohp}}</td>
                <td><img src="{{ asset('images/' . $data->foto) }}" alt="Foto" class="img-fluid" style="max-height: 100px;"></td>
                <td>
                    <a href="/tampildata/{{$data->id}}" type="button" class="btn-solid theme-primary">Edit</a>
                    <a href="/hapusdata/{{$data->id}}" type="button" class="btn-solid theme-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                </td>
                </tr>
                @endforeach

            </tbody>
        </table>

        <div class="mt-3">
            <p class="text-muted mb-2">
                Menampilkan {{ $datas->firstItem() }}–{{ $datas->lastItem() }}
                dari {{ $datas->total() }} data
                — Halaman {{ $datas->currentPage() }} dari {{ $datas->lastPage() }}
            </p>

            {{ $datas->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection