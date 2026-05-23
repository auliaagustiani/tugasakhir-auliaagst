@extends('master')

@section('konten_utama')
<div class="container mt-5">
    <div class="d-flex justify-content-between mb-4">
        <h2>Menu Restaurant</h2>
        <a href="/tambah-menu" class="btn btn-primary">Tambah Menu</a>
    </div>

    <div class="row">
@foreach ($menus as $menu)
        <div class="col-md-4 mb-4">
        <div class="card h-100">
        @if($menu->image)
        <img src="{{ asset('menuresto/' . $menu->image) }}" class="card-img-top" height="250px" alt="menu image">
        @else
        <img src="{{ asset('menuresto/delafut.jpeg') }}" class="card-img-top" height="250px" alt="menu image">
        @endif
        <div class="card-body">
            <h3>{{ $menu->menu }}</h3>
            <p>Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
            <p>{{ $menu->deskripsi }}</p>
            <button class="btn btn-success mb-100" onclick="if (confirm('Yakin ingin membeli {{ $menu->menu }}?')) { alert('Berhasil! Menu {{ $menu->menu }} ditambahkan ke pesanan.'); }">Beli</button>
            <a href="{{ route('menu.edit', $menu->id) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
            </form>
        </div>
        </div>
    </div>
@endforeach
</div>
@endsection