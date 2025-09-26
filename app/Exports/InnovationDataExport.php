<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InnovationDataExport implements FromArray, WithHeadings, WithStyles
{
    protected $innovationList;
    //protected $activities;

    public function __construct($innovationList)
    {
        $this->innovationList = $innovationList;
        //$this->activities = $activities;
    }

    public function array(): array
    {
        $exportData = [];

        foreach ($this->innovationList as $index => $entry) {
            // $acts = $this->activities[$entry->challenge_ltr_b_id] ?? [];
            // $countActs = count($acts);

            // $nestedActivitiesText = "";

            // if ($countActs === 0) {
            //     $nestedActivitiesText .= "No linked activities\n";
            // } else {
            //     foreach ($acts as $i => $act) {
            //         $nestedActivitiesText .= ($i + 1) . ". " .
            //             $act->pahal_hetu_prakriya . " , " .
            //             $act->prakriya_hetu_time_limit . " , " .
            //             $act->officer_name . " ( " .
            //             $act->officer_designation . " , " .
            //             $act->officer_mobile . " )\n\n ";
            //     }
            // }

            if($entry->innovation_status == 'C')
            {
                $innovation_status = 'Complete';
            }
            if($entry->innovation_status == 'I')
            {
                $innovation_status = 'Incomplete';
            }
            if($entry->innovation_status == 'O')
            {
                $innovation_status = 'Ongoing';
            }
            $exportData[] = [
                $index + 1,
                $entry->innovation_code,
                $entry->innovation_title_en,
                $entry->innovation_title_hi,
                $entry->innovation_start_date,
                $entry->innovation_end_date,
                $innovation_status,
                $entry->nodal_officer_name,
                $entry->nodal_officer_contact,
                $entry->nodal_officer_designation,
                $entry->district_name_en,
                $entry->circle_name_en,
                $entry->department_name_en,
                $entry->problem_addressed,
                $entry->existing_situation,
                $entry->innovation_details,
                $entry->legal_changes,
                $entry->legal_changes_details,
                $entry->outcomes,
                $entry->citizen_centricity,
                $entry->financial_outlay,
                $entry->cost_saving,
                $entry->lesson_learnt,
                $entry->is_replicable,
                $entry->replicable_details,
                $entry->replication_strategy,
                $entry->other_info_details,
                $entry->key_achievements,
                $entry->individual_case_study,
                $entry->video,
                $entry->presentation,
                $entry->other_documents


                // \Carbon\Carbon::parse($entry->created_datetime)->format('d-m-Y H:i'),

            ];
        }

        return $exportData;
    }


    public function headings(): array
    {
        return [
            'No.',
            'Innovation Code',
            'Innovation Title (in English)',
            'Innovation Title (in Hindi)',
            'Innovation Start Date',
            'Innovation End Date',
            "Innovation Status",
            'Nodal Officer for Innovation',
            'Nodal Officer Contact',
            'Nodal Officer Designation',
            'District',
            'Circle',
            'Nodal Dept of Innovation',
            'Problem Addressed',
            'Existing situation before the innovation',
            'Innovation Detail',
            'Business Process Re-engineering or Legal Changes involved',
            'Details',
            'Outcomes',
            'Citizen Centricity',
            'Financial outlay (in lakh)',
            'Cost Saving from the project (in lakh)',
            'Lesson Learnt',
            'Replicable',
            'Replicable Details (if yes)',
            'Replication Strategy for state',
            'Any other information relevant to the innovation',
            'Key achievements impact',
            'Individual case study',
            'Videos',
            'Presentation (file name)',
            'Other Documents (file name)'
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
