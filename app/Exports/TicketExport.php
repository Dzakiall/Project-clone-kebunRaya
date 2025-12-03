<?php

namespace App\Exports;

use App\Models\Ticket;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TicketExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Ticket::select('name', 'price', 'description')->get();
    }

    /**
     * Map data untuk setiap row
     */
    public function map($ticket): array
    {
        return [
            $ticket->name,
            'Rp ' . number_format($ticket->price, 0, ',', '.'),
            $ticket->description
        ];
    }

    /**
     * Header untuk Excel
     */
    public function headings(): array
    {
        return [
            'NAMA TIKET',
            'HARGA',
            'DESKRIPSI'
        ];
    }
}