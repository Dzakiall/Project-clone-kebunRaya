@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h3 class="fw-bold mb-4">Riwayat Transaksi</h3>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Jika tidak ada transaksi --}}
    @if ($transactions->count() == 0)
        <div class="alert alert-info text-center py-4">
            <i class="fas fa-ticket-alt fa-2x mb-2"></i>
            <h5>Belum ada transaksi.</h5>
            <p>Silakan pesan tiket terlebih dahulu.</p>
        </div>
    @else

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th>#</th>
                        <th>Nama Tiket</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($transactions as $transaction)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>

                        <td>{{ $transaction->ticket->name }}</td>

                        <td class="text-center">{{ $transaction->quantity }}</td>

                        <td>
                            Rp {{ number_format($transaction->total_price,0,',','.') }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($transaction->visit_date)->format('d M Y') }}
                        </td>

                        <td class="text-center">
                            @if ($transaction->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif ($transaction->status == 'waiting_verification')
                                <span class="badge bg-info text-dark">Menunggu Verifikasi</span>
                            @elseif ($transaction->status == 'paid')
                                <span class="badge bg-success">Berhasil</span>
                            @elseif ($transaction->status == 'cancelled')
                                <span class="badge bg-danger">Dibatalkan</span>
                            @endif
                        </td>

                        <td class="text-center">

                            {{-- Tombol Lihat Invoice --}}
                            <a href="{{ route('transactions.invoice', $transaction->id) }}"
                                class="btn btn-primary btn-sm mb-1">
                                <i class="fas fa-file-invoice"></i> Invoice
                            </a>

                            {{-- Jika status pending → bisa upload pembayaran --}}
                            @if ($transaction->status == 'pending')
                                <a href="{{ route('transactions.invoice', $transaction->id) }}"
                                    class="btn btn-success btn-sm mb-1">
                                    <i class="fas fa-upload"></i> Upload Pembayaran
                                </a>

                                {{-- Batalkan --}}
                                <form action="{{ route('transactions.cancel', $transaction->id) }}"
                                    method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin batal?')">
                                        <i class="fas fa-times"></i> Batal
                                    </button>
                                </form>
                            @endif

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $transactions->links() }}
        </div>

    @endif

</div>
@endsection
