@extends('master')

@section('konten_utama')
<form action="/proses-tambah" method="POST" enctype="multipart/form-data">
<div class="container mt-5">
    <h2 class="mb-4">Tambah Menu</h2>
    @csrf
        <div class="mb-3">
            <label class="form-label">Nama Menu</label>
            <input type="text" name="menu" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <input type="text" name="deskripsi" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Simpan Menu</button>
    </form>
</div>
@endsection