@extends('templates.app')

@section('content')
    <div class="container my-4">

        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-body">

                <h3 class="fw-bold text-center mb-3">Detail Pembelian Tiket</h3>

                {{-- Poster Event --}}
                @if ($schedule->ticket && $schedule->ticket->poster)
                    <img src="{{ asset('storage/' . $schedule->ticket->poster) }}" class="img-fluid rounded mb-3"
                        style="max-height: 250px; object-fit: cover; display: block; margin-left: auto; margin-right: auto;">
                @endif

                {{-- Informasi Event --}}
                <p><strong>Nama Event:</strong> {{ $schedule->ticket->title }}</p>
                <p><strong>Tanggal:</strong> {{ $schedule->show_day }}</p>
                <p><strong>Harga Tiket:</strong> Rp{{ number_format($schedule->ticket->price, 0, ',', '.') }}</p>

                <hr>

                {{-- Form Pembelian --}}
                <form action="{{ route('payments.checkout', $schedule->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                    <label class="fw-bold">Jumlah Tiket</label>
                    <input type="number" id="qty" name="qty" class="form-control" min="1" value="1">
                    <label class="fw-bold mt-3">Total Harga</label>
                    <input type="text" id="total" class="form-control" readonly
                        value="Rp {{ number_format($schedule->ticket->price, 0, ',', '.') }}">
                    <button type="submit" class="btn btn-success w-100 mt-4 py-2 fw-bold">
                        Lanjut Pembayaran
                    </button>
                </form>
                <div class="btn btn-primary w-100 mt-3">
                    <b><a href="{{ route('home') }}" class="text-white text-decoration-none">Kembali ke Halaman
                            Utama</a></b>
                </div>

            </div>
        </div>


    </div>

    <script>
        const price = {{ $schedule->ticket->price }};
        const qtyInput = document.getElementById('qty');
        const totalInput = document.getElementById('total');

        qtyInput.addEventListener('input', function() {
            let qty = parseInt(qtyInput.value);
            if (qty < 1) qty = 1;

            let total = price * qty;

            totalInput.value = "Rp" + total.toLocaleString('id-ID');
        });
    </script>
@endsection
