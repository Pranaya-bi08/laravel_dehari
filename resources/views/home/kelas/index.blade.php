@extends('layouts.main')

@section('content')
<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 style="color: #000000;">Data Kelas</h1>
        <a href="{{ route('kelas.create') }}" class="btn btn-success">Tambah Kelas</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <table class="table table-striped table-bordered table-hover">
        <thead class="table-danger">
            <tr>
                <th>ID</th>
                <th>Nama Kelas</th>
                <th>Jumlah Siswa</th>
                <th style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kelas as $k)
            <tr>
                <td>{{ $k->id }}</td>
                <td>{{ $k->nama_kelas }}</td>
                <td>{{ $k->siswas->count() }}</td>
                <td>
                    <a href="{{ route('kelas.edit', $k->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('kelas.destroy', $k->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="text-muted mt-3">
        <small>Total Kelas: <strong>{{ count($kelas) }}</strong></small>
    </div>
</div>
@endsection
