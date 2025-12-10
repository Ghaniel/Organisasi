@extends('templates.sidebar')
@section('content')
    <div class="container my-5">
        <h5 class="mb-3">Edit Data Schedule</h5>
        <form action="{{ route('staff.schedules.update', $schedule['id'])}}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="ticket_id" class="form-label">Event</label>
                <select id="ticket_id" name="ticket_id" class="form-select @error('ticket_id') is-invalid @enderror">
                    <option selected disabled>Pilih Event</option>
                    @foreach ($titles as $title)
                        <option value="{{ $title->id }}" {{ $schedule->ticket_id == $title->id ? 'selected' : '' }}>
                            {{ $title->title }}
                        </option>
                    @endforeach
                </select>
                @error('ticket_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="show_day" class="form-label">Hari Mulai</label>
                <input type="date" class="form-control @error('show_day') is-invalid @enderror" id="show_day" name="show_day" required value="{{ $schedule['show_day'] }}">
                @error('show_day')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update Data</button>
        </form>
    </div>
@endsection
