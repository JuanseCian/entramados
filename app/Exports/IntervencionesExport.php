<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class IntervencionesExport implements FromCollection, WithHeadings
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'ID Intervención',
            'ID Legajo',
            'Nombre',
            'Apellido',
            'DNI',
            'Fecha',
            'Derivación',
            'Problemática',
            'Sub-problemática',
            'Tipo de intervención',
        ];
    }
}
