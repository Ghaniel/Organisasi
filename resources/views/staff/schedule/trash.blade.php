@extends('templates.sidebar')
@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('staff.schedules.index') }}" class="btn btn-success">Kembali</a>
        </div>
        <h5 class="mt-3">Data Event Terhapus</h5>
        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Event</th>
                <th>Hari Penayangan</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
            @foreach ($scheduleTrash as $key => $schedule)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $schedule->ticket ? $schedule->ticket->title : 'Tidak Ada Event' }}</td>
                    <td>{{ $schedule['show_day'] }}</td>
                    <td>{{ $schedule['location'] }}</td>
                    <td class="d-flex justify-content-center">
                        <form action="{{ route('staff.schedules.restore', $schedule->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger mx-2">Kembalikan</button>
                        </form>
                        <form action="{{ route('staff.schedules.delete_permanent', $schedule->id) }}" method="POST">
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
