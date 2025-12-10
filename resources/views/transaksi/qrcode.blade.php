@extends('templates.app')

@section('content')
    <div class="container my-4">

        <div class="card shadow-sm mx-auto" style="max-width: 450px;">
            <div class="card-body text-center">

                <h3 class="fw-bold mb-3">Tiket Berhasil Dibuat</h3>

                <hr>

                <h5 class="fw-bold mb-3">QR Code Tiket</h5>

                <div class="d-flex justify-content-center">
                    {!! QrCode::size(230)->generate($qrContent = $schedule->id) !!}
                </div>

                <p class="text-muted mt-3">Tunjukkan QR Code ini saat check-in.</p>

                <hr>
                <a href="{{ route('payments.qrcode.pdf', [
                    'id' => $schedule->id,
                    'qty' => $qty,
                    'total' => $total,
                ]) }}"
                    class="btn btn-danger w-100 mt-3">
                    Download PDF
                </a>
                <a href="{{ route('home') }}" class="btn btn-primary w-100 mt-3">
                    Kembali ke Beranda
                </a>

            </div>
        </div>

    </div>
@endsection
