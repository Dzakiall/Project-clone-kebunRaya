@extends('templates.admin-layout')

@section('content')
<div class="container mt-5">
    <h2 class="fw-bold mb-4">Manajemen Tiket</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Tombol Tambah Tiket -->
   <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <a href="" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addTicketModal">
        + Tambah Tiket
    </a>
    <a href="{{ route('admin.tickets.export') }}" class="btn btn-secondary">
        Export (.xlsx)
    </a>
    <a href="{{ route('admin.tickets.trash') }}" class="btn btn-warning">
        <i class="fas fa-trash-alt me-2"></i>
        Recycle Bin ({{ \App\Models\Ticket::onlyTrashed()->count() }})
    </a>
</div>


    <!-- Tabel Tiket -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-success">
                <tr>
                    <th>No</th>
                    <th>Nama Tiket</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tickets as $index => $ticket)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $ticket->name }}</td>
                    <td>Rp {{ number_format($ticket->price, 0, ',', '.') }}</td>
                    <td>{{ Str::limit($ticket->description, 50) }}</td>
                    <td>

                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                            data-bs-target="#editTicketModal{{ $ticket->id }}">Edit</button>


                        <form action="{{ route('admin.tickets.delete', $ticket->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin hapus tiket ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Edit Tiket -->
                <div class="modal fade" id="editTicketModal{{ $ticket->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('admin.tickets.update', $ticket->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Tiket</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Tiket</label>
                                        <input type="text" name="name" class="form-control"
                                               value="{{ $ticket->name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Harga</label>
                                        <input type="number" name="price" class="form-control"
                                               value="{{ $ticket->price }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <textarea name="description" class="form-control" rows="3" required>{{ $ticket->description }}</textarea>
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
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Tiket -->
<div class="modal fade" id="addTicketModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.tickets.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Tiket Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Tiket</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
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

<!-- Pastikan Bootstrap JS dimuat -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection
