@extends('templates.sidebar')
@section('content')
    <div class="container my-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.tickets.trash')}}" class="btn btn-danger">Data Sampah</a>
            <a href="{{ route('admin.tickets.export')}}" class="btn btn-primary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.tickets.create')}}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mb-5">Data Event</h5>
        <table class="table table-bordered">
            <tr class="text-center">
                <th>#</th>
                <th>Poster</th>
                <th>Judul Event</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status Aktif</th>
                <th>Aksi</th>
            </tr>
            @foreach ($ticket as $key => $item)
                <tr class="text-center">
                    <td>{{ $key + 1 }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $item['poster']) }}" width="100" alt="Gambar">
                    </td>
                    <td>{{ $item['title'] }}</td>
                    <td>@if ($item['category'] == 'reguler')
                            Reguler
                        @elseif ($item['category'] == 'vip')
                            VIP
                        @else
                            VVIP
                    @endif</td>
                    <td>Rp. {{ number_format($item['price'], 0, ',', '.') }}</td>
                    <td>
                        @if ($item['actived'] == 1)
                            <span class="badge badge-success bg-success text-white">Aktif</span>
                        @else
                            <span class="badge badge-danger bg-danger text-white">Tidak Aktif</span>
                        @endif
                    </td>
                    <td class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('admin.tickets.edit', $item['id'])}}" class="btn btn-secondary">Edit</a>
                        <form action="{{ route('admin.tickets.delete', $item['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                            @if ($item['actived'] == 1)
                            <form action="{{ route('admin.tickets.nonaktif', $item['id']) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-warning">Non-Aktif Tiket</button>
                            @else
                            <form action="{{ route('admin.tickets.aktif', $item['id']) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success">Aktif Ticket</button>
                            @endif
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
        <!-- Modal -->
        <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalDetailLabel">Detail Event</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modalDetailBody">
                        ...
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
