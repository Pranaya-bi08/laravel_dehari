@extends(layout.main)
@section(content)
<h3>Halaman Edit {{ $jenis->id}}</h3>
<form class="mb-3">
    <label for="nama" class="form-label">Nama Jenis</label>
    <input type="text" class="form-control" id=" " name="nama" value="{{ $jenis->nama }}" aria-activedescendant="helpid" placeholder="">
    <button type="submit" class="btn btn-primary btn-sm">Update</button>
</form>
@endsection
