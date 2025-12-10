<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login Akun Organisasi</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        .min-vh-100 {
            min-height: 100vh !important;
        }

        .form-control-lg.bg-light.border-1.rounded-3 {
            border: 1px solid #dee2e6 !important;
        }
    </style>
</head>

<body>

    <div class="container-fluid min-vh-100 p-0">
        <div class="row g-0 min-vh-100">

            <div class="col-lg-7 d-none d-md-block"
                style="
                background-image: url('https://spmb.smkwikrama.sch.id/assets/landing%20page/images/Web.jpg');
                background-size: cover;
                background-position: center;
                min-height: 100vh;
            ">
            </div>

            <div class="col-lg-5 col-md-12 d-flex align-items-center justify-content-center bg-white p-5">
                <div class="p-4" style="max-width: 500px; width: 100%;">
                    <div>
                        @if (Session::has('success'))
                            <div class="alert alert-success">{{ Session::get('success') }}</div>
                        @endif
                        @if (Session::has('error'))
                            <div class="alert alert-danger">{{ Session::get('error') }}</div>
                        @endif
                    </div>
                    <div>
                        <img src="{{ asset('images/wikrama-logo.png') }}" alt="Logo Sekolah"
                            class="rounded-circle img-fluid w-25 align-center d-block mx-auto mb-4 mt-2">
                    </div>

                    <h2 class="text-center mb-5 fw-bold text-dark">Welcome Back!</h2>

                    <form class="w-100 d-block mx-auto my-5" method="POST" action="{{ route('login.auth') }}">
                        @csrf
                        <!-- Email input -->
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <div data-mdb-input-init class="form-outline mb-4">
                            <input type="email" id="emailInput"
                                class="form-control @error('email') is-invalid @enderror" name="email" />
                            <label for="emailInput" class="form-label">Email</label>
                        </div>

                        <!-- Password input -->
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <div data-mdb-input-init class="form-outline mb-4">
                            <input type="password" id="passwordInput"
                                class="form-control @error('password') is-invalid @enderror" name="password" />
                            <label for="passwordInput" class="form-label">Password</label>
                        </div>

                        <!-- Submit Button -->
                        <button data-mdb-input-init type="submit" class="btn btn-primary btn-block">Login</button>
                        <div class="text-center mt-3">
                            <a href="{{ route('home') }}">Kembali</a>
                        </div>
                    </form>

                    <p class="text-center mt-4 text-muted">
                        Don't have an account? <a href="{{ route('register') }}"
                            class="text-decoration-none fw-bold">Register</a>
                    </p>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
        integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous">
    </script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
</body>

</html>
