@extends('templates.sidebar')
@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.tickets.index') }}" class="btn btn-success">Kembali</a>
        </div>
        <h5 class="mt-3">Data Ticket Terhapus</h5>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Event</th>
                <th>Poster</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
            @foreach ($ticketTrash as $key => $tickets)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $tickets['title'] }}</td>
                    <td><img src="{{ asset('storage/' . $tickets['poster']) }}" width="100" alt="Gambar"></td>
                    <td>{{ $tickets['category'] }}</td>
                    <td>Rp. {{ number_format($tickets['price'], 0, ',', '.') }}</td>
                    <td class="d-flex justify-content-center">
                        <form action="{{ route('admin.tickets.restore', $tickets->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger mx-2">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.tickets.delete_permanent', $tickets->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger mx-2">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
