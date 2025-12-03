@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="card p-4 shadow">
        <h3 class="text-center mb-4">Invoice Pemesanan Tiket</h3>

        <div class="mb-3">
            <strong>ID Transaksi:</strong> {{ $transaction->id }}
        </div>

        <div class="mb-3">
            <strong>Nama Tiket:</strong> {{ $transaction->ticket->name }}
        </div>

        <div class="mb-3">
            <strong>Tanggal Kunjungan:</strong> {{ $transaction->visit_date }}
        </div>

        <div class="mb-3">
            <strong>Jumlah Tiket:</strong> {{ $transaction->quantity }}
        </div>

        <div class="mb-3">
            <strong>Total Harga:</strong> Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
        </div>

        <div class="mb-3">
            <strong>Status:</strong>
            <span class="badge bg-warning text-dark">{{ $transaction->status }}</span>
        </div>

        <hr>

        <h5>Instruksi Pembayaran:</h5>
        <p>Silakan transfer sesuai total harga kemudian upload bukti pada halaman histori transaksi.</p>

        <a href="{{ route('transactions.history') }}" class="btn btn-primary mt-3">
            Kembali ke Riwayat Transaksi
        </a>
    </div>
</div>
@endsection
