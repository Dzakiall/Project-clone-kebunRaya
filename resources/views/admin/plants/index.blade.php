@extends('templates.admin-layout')

@section('content')
<div class="container mt-5">
    <h2 class="fw-bold mb-4">Daftar Tanaman</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Tombol Tambah -->
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <a href="" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPlantModal">
            + Tambah Tanaman
        </a>
    </div>

    <!-- Tabel -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-success">
                <tr>
                    <th>No</th>
                    <th>Nama Tanaman</th>
                    <th>Area</th>
                    <th>Asal</th>
                    <th>Deskripsi</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($plants as $index => $plant)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $plant->name }}</td>
                    <td>{{ $plant->id_area }}</td>
                    <td>{{ $plant->origin }}</td>
                    <td>{{ Str::limit($plant->description, 50) }}</td>
                    <td>
                        <img src="{{ asset('plants/' . $plant->image) }}" width="80" class="rounded">
                    </td>
                    <td>
                        <button class="btn btn-warning btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#editPlantModal{{ $plant->id }}">
                            Edit
                        </button>

                        <form action="{{ route('admin.plants.delete', $plant->id) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin hapus tanaman ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@foreach($plants as $plant)
<div class="modal fade" id="editPlantModal{{ $plant->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.plants.update', $plant->id) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Edit Tanaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama Tanaman</label>
                        <input type="text" name="name"
                               class="form-control"
                               value="{{ $plant->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Area Tanaman</label>
                        <input type="text" name="id_area"
                               class="form-control"
                               value="{{ $plant->id_area }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Asal Tanaman</label>
                        <input type="text" name="origin"
                               class="form-control"
                               value="{{ $plant->origin }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description"
                                  class="form-control" rows="3" required>{{ $plant->description }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar Baru (Opsional)</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach


<div class="modal fade" id="addPlantModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.plants.store') }}"
                  method="POST" enctype="multipart/form-data">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Tanaman Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama Tanaman</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Area Tanaman</label>
                        <input type="text" name="id_area" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Asal Tanaman</label>
                        <input type="text" name="origin" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        <input type="file" name="image" class="form-control" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
