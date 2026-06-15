<?php

namespace App\Exports;

use App\Models\ApplicationFormApply;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ApplicationExport implements FromCollection, WithHeadings, WithMapping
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
        $query = ApplicationFormApply::with(['course']);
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
            "Course",
            "country",
            "Designation",
            "Organization",
            "Experience",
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
            $row->course->name,
            $row->country,
            $row->designation,
            $row->organization,
            $row->work_experience,
            $row->user_time,
            $row->user_timezone,
            $row->status
        ];
    }
}
