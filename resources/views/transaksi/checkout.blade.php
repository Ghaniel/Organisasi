@extends('templates.app')

@section('content')
    <div class="container my-4">

        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-body">

                <h3 class="fw-bold text-center mb-3">Pembayaran Tiket</h3>
                <img src="{{ asset('images/qris.jpg') }}" class="img-fluid rounded mb-3" alt="">
                <p><strong>Event:</strong> {{ $schedule->ticket->title }}</p>
                <p><strong>Tanggal Event:</strong> {{ $schedule->show_day }}</p>
                <p><strong>Jumlah Tiket:</strong> {{ $qty }}</p>
                <p><strong>Total Pembayaran:</strong>
                    Rp {{ number_format($total, 0, ',', '.') }}
                </p>
                <hr>
                <form action="{{ route('payments.process', $schedule->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="qty" value="{{ $qty }}">
                    <button type="submit" class="btn btn-success w-100 mt-3">Sudah Bayar</button>
                </form>

                <a href="{{ route('home') }}" class="btn btn-primary w-100 mt-3">Kembali ke Beranda</a>
            </div>
        </div>

    </div>
@endsection
