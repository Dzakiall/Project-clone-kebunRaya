@extends('templates.admin-layouts')

@section('content')
<div class="container mt-4">
    <h2>Edit Tiket</h2>
    <form action="{{ route('admin.tickets.update', $ticket->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Tiket</label>
            <input type="text" name="name" class="form-control" value="{{ $ticket->name }}" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price" class="form-control" value="{{ $ticket->price }}" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="3" required>{{ $ticket->description }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
