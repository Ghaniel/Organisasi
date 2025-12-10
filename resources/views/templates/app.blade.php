<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OSIS-MPK SMK WIKRAMA</title>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    <!-- Bootstrap CSS -->
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

</head>

<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('images/Logosis.jpg') }}" alt="Logo Osis MPR SMK WIKRAMA" height="50"
                    class="me-2 rounded-circle">
                <div class="fw-bold lh-sm text-white">
                    OSIS MPR <br> SMK WIKRAMA
                </div>
            </a>

            <!-- Toggler -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                <ul class="navbar-nav ms-3">
                        <div class="d-flex gap-2 mt-2 mt-md-0">
                            <button class="btn btn-secondary rounded-pill px-4 fw-bold">Home</button>
                            <button class="btn btn-warning rounded-pill px-4 fw-bold">Book Tickets</button>
                        </div>
                </ul>

                <div class="d-flex">
                    @if (Auth::check())
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('logout') }}" class="btn btn-danger"><b>Log out</b></a>
                            <a href="#"><img
                                    src="https://i.pinimg.com/1200x/af/4b/75/af4b75d9f4232fe371ac330be1972a73.jpg"
                                    alt="Profile Picture" class="rounded-circle" width="40" height="40"></a>
                        </div>
                    @else
                        <div class="d-flex gap-2 mt-2 mt-md-0">
                            <button class="btn btn-secondary rounded-pill px-4 fw-bold"><a
                                    href="{{ route('register') }}"
                                    class="text-decoration-none text-primary">Register</a></button>
                            <button class="btn btn-primary rounded-pill px-4 fw-bold"><a href="{{ route('login') }}"
                                    class="text-decoration-none text-white">Login</a></button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-3 mt-auto">
        <div class="container d-flex justify-content-between align-items-center flex-wrap">
            <div class="d-flex">
                <img src="https://smkwikrama.sch.id/assets2/wikrama-logo.png" height="50" alt="Logo Wikrama"
                    class="me-2 rounded">
                <img src="{{ asset('images/Logosis.jpg') }}" alt="Logo Osis MPR SMK WIKRAMA" height="50"
                    class="me-2 rounded-circle">
            </div>
            <div class="small fw-bold">
                <p class="mb-0">Alamat : Jl. Raya Wangun Kelurahan Sindangsari Bogor Timur 16720</p>

            </div>
            <div class="d-flex gap-2 mt-2 mt-md-0">
                <button class="btn btn-info rounded-pill px-4 fw-bold">Contact Us?</button>
                <button class="btn btn-warning rounded-pill px-4 fw-bold">Book Tickets</button>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous">
    </script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>

</html>
