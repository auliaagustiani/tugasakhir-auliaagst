@extends('master')

@section('konten_utama')
<div class="container mt-5">
    <h2 class="mb-4">Edit Menu</h2>
    <form action="{{ route('menu.update', $menu->id) }}" method="POST">
    @csrf
    @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama Menu</label>
            <input type="text" name="menu" class="form-control" value="{{ $menu->menu }}">   
        </div>

            <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ $menu->harga }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <input type="text" name="deskripsi" class="form-control" value="{{ $menu->deskripsi }}">
        </div>

        <button type="submit" class="btn btn-warning">Update Menu</button>
    </form>
</div>
@endsection