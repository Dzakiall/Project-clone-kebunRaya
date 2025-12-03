@extends('templates.admin-layout')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Tiket Terhapus (Recycle Bin)</h2>
        <div>
            <a href="{{ route('admin.tickets.index') }}" class="btn btn-primary">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Manajemen Tiket
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($ticketTrash->count() > 0)
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-danger">
                        <tr>
                            <th>No</th>
                            <th>Nama Tiket</th>
                            <th>Harga</th>
                            <th>Deskripsi</th>
                            <th>Dihapus Pada</th>
                            <th width="200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ticketTrash as $index => $ticket)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $ticket->name }}</td>
                            <td>Rp {{ number_format($ticket->price, 0, ',', '.') }}</td>
                            <td>{{ Str::limit($ticket->description, 50) }}</td>
                            <td>{{ $ticket->deleted_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <!-- Tombol Restore -->
                                <form action="{{ route('admin.tickets.restore', $ticket->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-recycle me-1"></i>Restore
                                    </button>
                                </form>

                                <!-- Tombol Hapus Permanent -->
                                <form action="{{ route('admin.tickets.force-delete', $ticket->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus permanent? Data tidak bisa dikembalikan!')">
                                        <i class="fas fa-trash me-1"></i>Hapus Permanent
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-info text-center">
        <i class="fas fa-trash-alt me-2"></i>Tidak ada tiket yang terhapus
    </div>
    @endif
</div>
@endsection
