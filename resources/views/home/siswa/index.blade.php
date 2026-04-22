@extends('layouts.main')

@section('content')
<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 style="color: #000000;">Data Siswa</h1>
        <a href="{{ route('siswa.create') }}" class="btn btn-success">Tambah Siswa</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <table class="table table-striped table-bordered table-hover">
        <thead class="table-danger">
            <tr>
                <th>ID</th>
                <th>Nama Siswa</th>
                <th>NIS</th>
                <th>Kelas</th>
                <th>Alamat</th>
                <th style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($siswa as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td>{{ $s->nama_siswa }}</td>
                <td>{{ $s->nis }}</td>
                <td>{{ $s->kelas->nama_kelas ?? '-' }}</td>
                <td>{{ $s->alamat }}</td>
                <td>
                    <a href="{{ route('siswa.edit', $s->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" style="display:inline;">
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
        <small>Total Siswa: <strong>{{ count($siswa) }}</strong></small>
    </div>
</div>
@endsection
