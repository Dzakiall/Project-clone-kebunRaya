@extends('templates.admin-layout')

@section('content')
<div class= "container mt-4">
    <h2>Tambah Tanaman</h2>
    <form action="{{ route('admin.plants.store')}}" method="POST">
        @csrf
         <div class="mb-3">
            <label>Nama Tanaman</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>area tanaman</label>
            <input type="text" name="id_area" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Asal tanaman</label>
            <input type="text" name="origin" class="">
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="3" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.plants.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
