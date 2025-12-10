<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register Akun Organisasi</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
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
            /* Memastikan elemen utama mengisi tinggi penuh */
            min-height: 100vh !important;
        }
    </style>
</head>

<body>
    <div class="container-fluid min-vh-100 p-0">
        <div class="row g-0 min-vh-100">

            <div class="col-lg-5 col-md-12 d-flex align-items-center justify-content-center p-5">
                <div class="p-4" style="max-width: 450px; width: 100%;">

                    <div>
                        <img src="{{asset('images/wikrama-logo.png')}}" alt="Logo Sekolah" class="rounded-circle img-fluid w-25 align-center d-block mx-auto mb-4 mt-n5">
                    </div>

                    <h2 class="text-center mb-5 fw-bold text-dark">Register Your Account</h2>

                    <form class="w-100 d-block mx-auto my-5" method="POST" action="{{ route('register.signup') }}">
                        @csrf
                        <div class="row mb-4">
                            <div class="col">
                                <div data-mdb-input-init class="form-outline">
                                    <input type="text" id="form3Example1"
                                        class="form-control @error('first_name') is-invalid @enderror" name="first_name"
                                        value="{{ old('first_name') }}" />
                                    <label class="form-label" for="form3Example1">First name</label>
                                </div>
                                @error('first_name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col">
                                <div data-mdb-input-init class="form-outline">
                                    <input type="text" id="form3Example2"
                                        class="form-control @error('last_name') is-invalid @enderror" name="last_name"
                                        value="{{ old('last_name') }}" />
                                    <label class="form-label" for="form3Example2">Last name</label>
                                </div>
                                @error('last_name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <!-- Email input -->
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <div data-mdb-input-init class="form-outline mb-4">
                            <input type="email" id="form3Example3"
                                class="form-control @error('email') is-invalid @enderror" name="email"
                                value="{{ old('email') }}" />
                            <label class="form-label" for="form3Example3">Email address</label>
                        </div>

                        <!-- Password input -->
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <div data-mdb-input-init class="form-outline mb-4">
                            <input type="password" id="form3Example4"
                                class="form-control @error('password') is-invalid @enderror" name="password"
                                value="{{ old('password') }}" />
                            <label class="form-label" for="form3Example4">Password</label>
                        </div>

                        <!-- Submit Button -->
                        <button data-mdb-input-init type="submit" class="btn btn-primary btn-block">Register</button>
                        <div class="text-center mt-3">
                            <a href="{{ route('home') }}">Kembali</a>
                        </div>
                    </form>

                    <p class="text-center mt-4 text-muted">
                        Already have an account? <a href="{{ route('login') }}"
                            class="text-decoration-none fw-bold">Login</a>
                    </p>

                </div>
            </div>
            <div class="col-lg-7 d-none d-md-block"
                style="
                        background-image: url('https://jurnalku.smkwikrama.sch.id/assets/img/cover/Banner-Web.jpg');
                        background-size: cover;
                        background-position: right;
                        min-height: 100vh;">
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
    <script src="https://kit.fontawesome.com/XXXXXXXXXX.js" crossorigin="anonymous"></script>
</body>

</html>
