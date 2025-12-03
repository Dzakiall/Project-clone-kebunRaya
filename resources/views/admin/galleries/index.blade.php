@extends('templates.admin-layout')

@section('content')
<div class="container mt-5">
    <h2 class="fw-bold mb-4">Manajemen Galeri</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addGallerieModal">
            + Tambah Gallerie
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-success">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Gambar</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($galleries as $index => $gallerie)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $gallerie->title }}</td>

                    <td>
                        @if($gallerie->image)
                            <img src="{{ asset('galleries/' . $gallerie->image) }}" width="80" class="rounded">
                        @else
                            <span class="text-muted">Tidak ada gambar</span>
                        @endif
                    </td>

                    <td>{{ Str::limit($gallerie->description, 50) }}</td>

                    <td>

                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                            data-bs-target="#editGallerieModal{{ $gallerie->id }}">Edit</button>


                        <form action="{{ route('admin.galleries.delete', $gallerie->id) }}"
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin hapus galeri ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>


                <div class="modal fade" id="editGallerieModal{{ $gallerie->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('admin.galleries.update', $gallerie->id) }}"
                                  method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Galeri</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">

                                    <div class="mb-3">
                                        <label class="form-label">Judul Galeri</label>
                                        <input type="text" name="title" class="form-control"
                                               value="{{ $gallerie->title }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <textarea name="description" class="form-control" rows="3" required>{{ $gallerie->description }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Gambar Baru</label>
                                        <input type="file" name="image" class="form-control">
                                    </div>

                                    @if($gallerie->image)
                                        <img src="{{ asset('galleries/' . $gallerie->image) }}"
                                             width="120" class="img-thumbnail">
                                    @endif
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
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="addGallerieModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <form action="{{ route('admin.galleries.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Galeri</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">Judul</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gambar</label>
                            <input type="file" name="image" class="form-control">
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

</div>
@endsection
