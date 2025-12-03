@extends('templates.admin-layout')

@section('content')
<div class="container mt-4">
    <h2>Tambah Tiket</h2>
    <form action="{{ route('tickets.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Tiket</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="3" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
