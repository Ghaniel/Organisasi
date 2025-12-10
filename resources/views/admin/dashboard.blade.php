@extends('templates.sidebar')

@section('content')
    <div class="container">
        <h5 class="my-3">Grafik pembelian tiket</h5>
        @if (Session::get('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }} <b>Selamat datang, {{ Auth::user()->name }}</b>
            </div>
        @endif
    </div>
@endsection
