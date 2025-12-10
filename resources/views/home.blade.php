@extends('templates.app')

@section('content')
    @if (Session::get('success'))
        <div class="alert alert-success w-100">{{ Session::get('success') }} <b>Selamat datang, {{ Auth::user()->name }}</b>
        </div>
    @endif
    @if (Session::get('logout'))
        <div class="alert alert-warning w-100">{{ Session::get('logout') }}</div>
    @endif

    <!-- Carousel wrapper -->
    <div id="carouselBasicExample" class="carousel slide carousel-fade" data-mdb-ride="carousel" data-mdb-carousel-init>
        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide-to="2"
                aria-label="Slide 3"></button>
        </div>

        <!-- Inner -->
        <div class="carousel-inner">
            <!-- Single item -->
            <div class="carousel-item active">
                <img src="{{ asset('images/banner1.png') }}" class="d-block w-100" alt="Kemerdekaan Indonesia" />
                <div class="carousel-caption d-none d-md-block">
                </div>
            </div>

            <!-- Single item -->
            <div class="carousel-item">
                <img src="{{ asset('images/banner2.png') }}" class="d-block w-100" alt="Pentas Seni" />
                <div class="carousel-caption d-none d-md-block">
                </div>
            </div>

            <!-- Single item -->
            <div class="carousel-item">
                <img src="{{ asset('images/banner3.png') }}" class="d-block w-100" alt="Cliff Above a Stormy Sea" />
                <div class="carousel-caption d-none d-md-block">
                </div>
            </div>
        </div>
        <!-- Inner -->

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <!-- Carousel wrapper -->


    <!-- Recommended -->
    <div class="d-flex justify-content-center my-3">
        <h3>Recommended</h3>
    </div>
    @if (isset($schedules) && $schedules->count() > 0)
        <div class="d-flex my-3 justify-content-center">

            @foreach ($schedules as $schedule)
                <div class="col">
                    <div class="card shadow-sm border-0 h-100 mx-auto" style="max-width: 500px;">

                        <!-- Gambar Poster -->
                        @if ($schedule->ticket && $schedule->ticket->poster)
                            <img src="{{ asset('storage/' . $schedule->ticket->poster) }}" class="card-img-top"
                                alt="{{ $schedule->ticket->name ?? 'Event poster' }}"
                                style="height: 300px; object-fit: cover; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                        @else
                            <div class="d-flex justify-content-center align-items-center bg-light"
                                style="height: 250px; border-radius: 10px;">
                                <span class="text-muted">Tidak ada gambar</span>
                            </div>
                        @endif

                        <!-- Bagian Bawah Card -->
                        <div class="card-body text-center">
                            <h5 class="fw-bold">{{ $schedule->ticket->title }}</h5>

                            <!-- Tombol Beli Tiket -->
                            <a href="{{ route('transaksi.create', $schedule->id) }}" class="btn btn-primary px-4 mt-2" style="border-radius: 20px;">
                                Beli Tiket
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach

        </div>
    @else
        <div class="alert alert-info text-center">
            <p class="mb-0">Tidak ada event dengan tiket tersedia saat ini.</p>
        </div>
    @endif

@endsection
