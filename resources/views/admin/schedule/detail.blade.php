@extends('templates.sidebar')
@section('content')
    <div class="container pt-5">
        <div class="w-75 d-block m-auto">
            <div class="d-flex">
                <div style="width: 500px; height: 300px">
                    <img src="{{ asset('storage/' . $ticket->poster) }}" alt="Poster Event" style="height: 300px; object-fit: cover; width: 100%;" />
                </div>
                <div class="ms-5 mt-4">
                    <h5>{{ $ticket->title }}</h5>
                    <table>
                        <tr>
                            <td><b class="text-secondary">Harga</b></td>
                            <td class="px-3">:</td>
                            <td>Rp. {{ number_format($ticket['price'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td><b class="text-secondary">Tanggal</b></td>
                            <td class="px-3">:</td>
                            {{-- <td>{{ $schedule->show_day }}</td> --}}
                        </tr>
                    </table>
                </div>
            </div>
                @php
                    if (request()->get('sortirHarga') == 'ASC') {
                        $sortirHarga = 'DESC';
                    } elseif (request()->get('sortirHarga') == 'DESC') {
                        $sortirHarga = 'ASC';
                    } else {
                        $sortirHarga = 'ASC';
                    }

                    if (request()->get('sortirAlfabet') == 'ASC') {
                        $sortirAlfabet = 'DESC';
                    } elseif (request()->get('sortirAlfabet') == 'DESC') {
                        $sortirAlfabet = 'ASC';
                    } else {
                        $sortirAlfabet = 'ASC';
                    }
                @endphp
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Sortir
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="?sortirHarga={{ $sortirHarga }}">Harga</a></li>
                        <li><a class="dropdown-item" href="?sortirAlfabet={{ $sortirAlfabet }}">Alphabet</a></li>
                    </ul>
                </div>
            </div>
            <div class="mb-5">
                @foreach ($ticket['schedules'] as $schedule)
                    <div class="w-100 my-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <i class="fas solid fa-building"></i><b
                                    class="ms-2"></b>{{ $schedule['location']['title'] }}</b>
                                <br>
                                <small class="ms-3">{{ $schedule['location']['title'] }}</small>
                            </div>
                            <div>
                                <b>Rp. {{ number_format($schedule['price'], 0, ',', '.') }}</b>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-3 my-3">
                            @foreach ($schedule['show_day'] as $index => $show_day)
                                <div class="btn btn-outline-secondary"
                                    onclick="selectedHour('{{ $schedule->id }}', '{{ $index }}')">
                                    {{ $show_day }}</div>
                            @endforeach
                        </div>
                        <hr>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
