<?php

namespace App\Exports;

use App\Models\RegistryFormData;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RegistryFormDataExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $from;
    protected $to;

    public function __construct($from, $to)
    {
        $this->from = $from;
        $this->to = $to;
    }

    public function collection()
    {
        $query = RegistryFormData::with(['course']);
        if($this->from && $this->to){
            $query = $query->whereBetween('user_time', [
                $this->from,
                $this->to
            ]);
        }
        return $query->latest()->get();
    }

    public function headings(): array
    {
        return[
            "Serial Number",
            "ID",
            "Name",
            "Email",
            "subject",
            "message",
            "User Time",
            "User Timezone",
            "Status"
        ];
    }

    

    public function map($row): array
    {
        static $i = 1;

        return[
            $i++,
            $row->id,
            $row->name,
            $row->email,
            $row->subject,
            $row->message,
            $row->user_time,
            $row->user_timezone,
            $row->status
        ];
    }
}
