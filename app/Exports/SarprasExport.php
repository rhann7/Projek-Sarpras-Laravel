<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class SarprasExport implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $model;
    protected $headings;
    protected $mappings;
    protected $title;

    public function __construct($model, $headings, $mappings, $title = 'Sheet1')
    {
        $this->model = $model;
        $this->headings = $headings;
        $this->mappings = $mappings;
        $this->title = $title;
    }

    public function collection()
    {
        return $this->model::all();
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function map($row): array
    {
        $mapped = [];
        foreach ($this->mappings as $mapping) {
            if (is_callable($mapping)) {
                $mapped[] = $mapping($row);
            } else {
                $mapped[] = data_get($row, $mapping);
            }
        }
        return $mapped;
    }

    public function title(): string
    {
        return $this->title;
    }
}