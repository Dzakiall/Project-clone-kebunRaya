
@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-success">Beli Tiket Kebun Raya</h1>
        <p class="lead text-dark">Pilih lokasi dan jenis tiket yang sesuai dengan kebutuhan Anda</p>
    </div>

    <!-- Filter Lokasi -->
    <div class="mb-4">
        <h4 class="text-dark mb-3">Pilih Lokasi:</h4>
        <div class="d-flex flex-wrap gap-2">
            @if(isset($groupedTickets) && count($groupedTickets) > 0)
                @foreach($groupedTickets->keys() as $location)
                <a href="#{{ strtolower($location) }}" class="btn btn-outline-success">
                    {{ $location }}
                </a>
                @endforeach
            @else
                <!-- Default jika tidak ada data -->
                <span class="text-muted">Belum ada data lokasi</span>
            @endif
        </div>
    </div>

    @if(isset($groupedTickets) && count($groupedTickets) > 0)
        @foreach($groupedTickets as $location => $tickets)
        <div id="{{ strtolower($location) }}" class="mb-5">
            <h2 class="text-success mb-4">
                <i class="fas fa-map-marker-alt"></i> {{ $location }}
            </h2>

            <div class="row g-4">
                @foreach($tickets as $ticket)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">{{ $ticket->name }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                @if(isset($ticket->type))
                                <span class="badge bg-primary">{{ ucfirst($ticket->type) }}</span>
                                @endif
                                <h4 class="text-success fw-bold">
                                    @if(method_exists($ticket, 'getFormattedPriceAttribute'))
                                        {{ $ticket->formatted_price }}
                                    @else
                                        Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                    @endif
                                </h4>
                            </div>

                            <p class="text-muted">{{ $ticket->description ?? 'Tidak ada deskripsi' }}</p>

                            @if(isset($ticket->quota) && $ticket->quota)
                            <div class="mb-3">
                                <small class="text-muted">Kuota harian: {{ $ticket->quota }} orang</small>
                                <div class="progress" style="height: 5px;">
                                    @php
                                        // Cek jika relasi transactions ada
                                        if (method_exists($ticket, 'transactions')) {
                                            $sold = $ticket->transactions()
                                                ->whereDate('visit_date', now()->toDateString())
                                                ->whereIn('status', ['paid', 'confirmed'])
                                                ->sum('quantity');
                                            $percentage = min(100, ($sold / $ticket->quota) * 100);
                                        } else {
                                            $percentage = 0;
                                        }
                                    @endphp
                                    <div class="progress-bar bg-warning" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                            @endif
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-success w-100">
                                <i class="fas fa-shopping-cart"></i> Beli Sekarang
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    @else
    <!-- Tampilkan jika tidak ada data -->
    <div class="text-center py-5">
        <div class="alert alert-warning">
            <h4 class="alert-heading">
                <i class="fas fa-exclamation-triangle me-2"></i> Tidak Ada Tiket Tersedia
            </h4>
            <p>Belum ada tiket yang aktif atau data tiket kosong.</p>

            @if(Auth::check() && Auth::user()->role === 'admin')
            <a href="{{ route('admin.tickets.index') }}" class="btn btn-success mt-2">
                <i class="fas fa-plus me-2"></i> Tambah Tiket
            </a>
            @endif
        </div>

        <!-- Debug Info -->
        <div class="mt-4 text-start">
            <h5>Debug Information:</h5>
            <ul>
                <li>Route: {{ Route::currentRouteName() }}</li>
                <li>Controller: {{ Route::current()->getActionName() }}</li>
                <li>Grouped Tickets Data: {{ isset($groupedTickets) ? $groupedTickets->count() : 'NULL' }}</li>
                <li>Total Tickets in DB: {{ \App\Models\Ticket::count() }}</li>
                <li>Active Tickets: {{ \App\Models\Ticket::where('is_active', true)->count() }}</li>
            </ul>
        </div>
    </div>
    @endif
</div>

<script>
// Smooth scroll untuk filter lokasi
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const targetId = this.getAttribute('href');
        if (targetId !== '#') {
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 100,
                    behavior: 'smooth'
                });
            }
        }
    });
});

// Tambah class active pada filter yang diklik
document.querySelectorAll('.btn-outline-success').forEach(button => {
    button.addEventListener('click', function() {
        document.querySelectorAll('.btn-outline-success').forEach(btn => {
            btn.classList.remove('active');
        });
        this.classList.add('active');
    });
});
</script>

<style>
.card {
    border-radius: 15px;
    transition: transform 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

.btn-outline-success.active {
    background-color: #198754;
    color: white;
}
</style>
@endsection
