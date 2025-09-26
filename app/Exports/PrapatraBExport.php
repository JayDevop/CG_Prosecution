<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PrapatraBExport implements FromArray, WithHeadings, WithStyles
{
    protected $actionEntryList;
    protected $activities;

    public function __construct($actionEntryList, $activities)
    {
        $this->actionEntryList = $actionEntryList;
        $this->activities = $activities;
    }

  public function array(): array
{
    $exportData = [];

    foreach ($this->actionEntryList as $index => $entry) {
        $acts = $this->activities[$entry->challenge_ltr_b_id] ?? [];
        $countActs = count($acts);

        $nestedActivitiesText = "";

        if ($countActs === 0) {
            $nestedActivitiesText .= "No linked activities\n";
        } else {
            foreach ($acts as $i => $act) {
                $nestedActivitiesText .= ($i + 1) . ". " .
                    $act->pahal_hetu_prakriya . " , " .
                    $act->prakriya_hetu_time_limit . " , " .
                    $act->officer_name . " ( " .
                    $act->officer_designation . " , " .
                    $act->officer_mobile . " )\n\n ";
            }
        }

        $exportData[] = [
            $index + 1,
            $entry->challenge_ltr_b_code,
            $entry->department_name_en ?? 'N/A',
            $entry->prathmik_pahal,
            $entry->udeshya,
            $entry->remark,
            $nestedActivitiesText,
            \Carbon\Carbon::parse($entry->created_datetime)->format('d-m-Y H:i'),
            '',
        ];
    }

    return $exportData;
}


    public function headings(): array
    {
      return [
        'स.क्र.',
        'सिस्टम कोड',
        'विभाग का नाम',
        'प्राथमिक पहल',
        'उद्देश्य',
        'रिमार्क',
        "विस्तृत विवरण\n(पहल हेतु प्रक्रिया , समय-सीमा , अधिकारी का नाम ( पद , मोबाईल ))",
        'दर्ज दिनांक',
        'सुधार',
    ];
    }

public function styles(Worksheet $sheet)
{
    $sheet->getStyle('G')->getAlignment()->setWrapText(true);
    $sheet->getStyle('G')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);

    // Optionally set a wider column width
    $sheet->getColumnDimension('G')->setWidth(50);

    return [];
}
}
