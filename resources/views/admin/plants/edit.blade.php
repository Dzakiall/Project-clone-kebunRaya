@extends('templetes.admin-layout')

@section('content')
<div class="container mt-4">
    <h2>Edit Tanaman</h2>
    <form action="{{ route('admin.plants.update', $plant->id )}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
         <div class="mb-3">
                        <label class="form-label">Nama Tanaman</label>
                        <input type="text" name="name" value="{{$plant->name}}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Area Tanaman</label>
                        <input type="text" name="id_area" value="{{$plant->id_area}}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Asal Tanaman</label>
                        <input type="text" name="origin" value="{{$plant->origin}}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" value="description" class="form-control" rows="3" required>{{ $plant->description}}</textarea>
                    </div>

                     <div class="mb-3">
                        <label class="form-label">Gambar (opsional)</label>
                        <input type="file" name="image" class="form-control">
                        <br>
                        <img src="{{ asset('plants/' . $plant->image) }}" width="200">
                     </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Update</button>
                    <a href="{{ route('admin.plants.index')}}" class="btn btn-secondary">Kembali</a>

    </form>
</div>
@endsection
