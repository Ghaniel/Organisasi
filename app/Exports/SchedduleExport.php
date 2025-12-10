<?php

namespace App\Exports;

use App\Models\Schedule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SchedduleExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Schedule::all();
    }

    public function headings(): array
    {
        return ['No', 'Judul Event', 'Hari Tayang', 'Lokasi'];
    }

    public function map($schedule): array
    {
        return [
            ++$this->key,
            $schedule->ticket ? $schedule->ticket->title : 'Tidak Ada Event',
            $schedule->show_day,
            $schedule->location
        ];
    }
}
