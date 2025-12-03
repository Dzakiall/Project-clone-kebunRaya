{{-- resources/views/nama-file-anda.blade.php --}}
@extends('templates.admin-layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Grafik Pembelian Tiket</h2>
        <button class="btn btn-primary">
            <i class="fas fa-download me-2"></i>Export EXCEL    
        </button>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">Statistik Pembelian Tiket Bulan Ini</h5>
                </div>
                <div class="card-body">
                    {{-- Tempatkan grafik/chart di sini --}}
                    <canvas id="ticketChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">Summary</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Total Penjualan:</strong>
                        <span class="float-end text-success">1,250 Tiket</span>
                    </div>
                    <div class="mb-3">
                        <strong>Pendapatan:</strong>
                        <span class="float-end text-success">Rp 62.500.000</span>
                    </div>
                    <div class="mb-3">
                        <strong>Tiket Terpopuler:</strong>
                        <span class="float-end">Tiket Reguler</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // JavaScript untuk chart akan ditempatkan di sini
    const ctx = document.getElementById('ticketChart').getContext('2d');
    const ticketChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
            datasets: [{
                label: 'Jumlah Tiket Terjual',
                data: [300, 350, 400, 200],
                backgroundColor: '#003e2f'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            }
        }
    });
</script>
@endsection
