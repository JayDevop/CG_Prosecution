<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class DepartmentWeedingExport implements FromCollection, WithHeadings, WithStyles
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = collect($data);
        // dd($this->data); // Debugging line to check data structure
    }

    public function collection()
    {
        return $this->data->map(function ($item, $index) {
            return [
                $index + 1,
                $item->department_name_en . ' (' . $item->department_name_hi . ')',
                (string) $item->total_weeding // 👈 cast to string
            ];
        });
    }



    public function headings(): array
    {
        return ['SN', 'Department Name', 'Number Of Weeding Out'];
    }

    public function styles(Worksheet $sheet)
    {
        foreach ($this->data as $index => $item) {
            $rowIndex = $index + 2; // 1-based (1 header + 1 offset)

            // Define colors
            $aColor = $item->total_weeding > 0 ? '00A000' : 'FF0000';
            //FF0000
            // Common style array with border + fill + font
            $styleArrayA = [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $aColor],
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

            $sheet->getStyle("C{$rowIndex}")->applyFromArray($styleArrayA);
        }

        return [];
    }
}
