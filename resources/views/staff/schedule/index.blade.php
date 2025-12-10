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
            <a href="{{ route('staff.schedules.trash') }}" class="btn btn-danger">Data Sampah</a>
            <a href="{{ route('staff.schedules.export')}}" class="btn btn-primary me-2">Export (.xlsx)</a>
            <a href="{{ route('staff.schedules.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Schedule</h5>
        <table class="table table-bordered">
            <tr class="text-center">
                <th>No</th>
                <th>Event</th>
                <th>Poster Event</th>
                <th>Hari Penayangan</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>

            @foreach ($schedule as $key => $item)
                <tr class="text-center">
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->ticket ? $item->ticket->title : 'Tidak Ada Event' }}</td>
                    <td><img src="{{ asset('storage/' . $item->ticket->poster) }}" width="100" alt="Gambar"></td>
                    <td>{{ $item->show_day }}</td>
                    <td>{{ $item->location }}</td>

                    <td class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('staff.schedules.edit', $item['id']) }}" class="btn btn-secondary">Edit</a>

                        <form action="{{ route('staff.schedules.delete', $item['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>

    </div>
@endsection
