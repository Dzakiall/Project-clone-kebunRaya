@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Form Pembelian Tiket</h4>
                </div>

                <div class="card-body">
                    @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                    @endif

                    <!-- Ticket Info -->
                    <div class="alert alert-info">
                        <h5>{{ $ticket->name }}</h5>
                        <p class="mb-1"><strong>Lokasi:</strong> Kebun Raya {{ $ticket->location }}</p>
                        <p class="mb-1"><strong>Jenis:</strong> {{ ucfirst($ticket->type) }}</p>
                        <h4 class="text-success mt-2">Harga: {{ $ticket->formatted_price }}/orang</h4>
                    </div>

                    <!-- Purchase Form -->
                    <form action="{{ route('transactions.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">

                        <div class="mb-3">
                            <label for="quantity" class="form-label">Jumlah Tiket</label>
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary" onclick="decreaseQuantity()">-</button>
                                <input type="number"
                                       class="form-control text-center"
                                       id="quantity"
                                       name="quantity"
                                       value="1"
                                       min="1"
                                       max="10"
                                       onchange="updateTotal()">
                                <button type="button" class="btn btn-outline-secondary" onclick="increaseQuantity()">+</button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="visit_date" class="form-label">Tanggal Kunjungan</label>
                            <input type="date"
                                   class="form-control"
                                   id="visit_date"
                                   name="visit_date"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   required>
                            <small class="text-muted">Pilih tanggal mulai besok</small>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan (Opsional)</label>
                            <textarea class="form-control"
                                      id="notes"
                                      name="notes"
                                      rows="3"
                                      placeholder="Contoh: Tiket untuk anak-anak, ada kebutuhan khusus, dll."></textarea>
                        </div>

                        <!-- Price Summary -->
                        <div class="alert alert-light border">
                            <div class="d-flex justify-content-between">
                                <span>Subtotal (1 x {{ $ticket->formatted_price }})</span>
                                <span id="subtotal">{{ $ticket->formatted_price }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total Pembayaran</span>
                                <span class="text-success" id="total">{{ $ticket->formatted_price }}</span>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-check-circle"></i> Konfirmasi Pembelian
                            </button>
                            <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const ticketPrice = {{ $ticket->price }};

    function updateTotal() {
        const quantity = parseInt(document.getElementById('quantity').value);
        const subtotal = ticketPrice * quantity;

        document.getElementById('subtotal').textContent = formatRupiah(subtotal);
        document.getElementById('total').textContent = formatRupiah(subtotal);
    }

    function increaseQuantity() {
        const input = document.getElementById('quantity');
        if (parseInt(input.value) < 10) {
            input.value = parseInt(input.value) + 1;
            updateTotal();
        }
    }

    function decreaseQuantity() {
        const input = document.getElementById('quantity');
        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
            updateTotal();
        }
    }

    function formatRupiah(amount) {
        return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Initialize
    updateTotal();
</script>
@endsection
