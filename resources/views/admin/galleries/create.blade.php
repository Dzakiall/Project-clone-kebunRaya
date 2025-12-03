@extends('templates.admin-layout')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold mb-3">Tambah Galeri</h2>

    <form action="{{ route('admin.galleries.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <!-- Judul -->
        <div class="mb-3">
            <label class="form-label">Judul Galeri</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <!-- Deskripsi -->
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>

        <!-- Upload Gambar -->
        <div class="mb-3">
            <label class="form-label">Gambar</label>
            <input type="file" name="image" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
