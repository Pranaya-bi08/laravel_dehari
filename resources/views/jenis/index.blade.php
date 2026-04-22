@section('content')
<div
    class="container">
    <h1>HALAMAN JENIS
        <a class="btn btn-primary" href="{{route('barang.create')}}">Tambah Jenis</a>
    </h1>
    <table border= "1" cellpadding="0" style="width: 100%;">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nama Jenis</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($jenis as $b)
            <tr>
                <td scope="row">{{ $j->id}}</td>
                <td>{{ $j->nama}}</td>
                <td><a class="btn btn-warning btn-sm" href="{{ route('jenis.edit, $j->id')}}">Edit</a></td>
            </tr>
        </tbody>
    </table>
</div>

