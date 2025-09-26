<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class DepartmentServiceExport implements FromCollection, WithHeadings, WithStyles
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = collect($data);
    }

    public function collection()
    {
        return $this->data->map(function ($item, $index) {
            return [
                $index + 1, // SN
                $item->department_name_en . ' (' . $item->department_name_hi . ')',
                (string) $item->total_service, // cast to string for Excel
            ];
        });
    }

    public function headings(): array
    {
        return ['SN', 'Department Name', 'Total Services'];
    }

    public function styles(Worksheet $sheet)
    {
        foreach ($this->data as $index => $item) {
            $rowIndex = $index + 2; // 1 header row + 1 offset

            // Conditional coloring (Green if >0 else Red)
            $color = $item->total_service > 0 ? '00A000' : 'FF0000';

            $styleArray = [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $color],
                ],
                'font' => [
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ];

            $sheet->getStyle("C{$rowIndex}")->applyFromArray($styleArray);
        }

        return [];
    }
}
