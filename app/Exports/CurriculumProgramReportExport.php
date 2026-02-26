<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Events\AfterSheet;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use DB;
use Auth;
use App\CommonModel;
use App\Terms;

class CurriculumProgramReportExport implements 
    FromCollection, 
    WithHeadings, 
    WithEvents, 
    WithStyles, 
    ShouldAutoSize, 
    WithCustomCsvSettings,
    WithCustomStartCell
{
    protected $inputs;

    public function __construct($request)
    {
        $this->inputs = $request;
    }

    public function collection()
    {
        $request = $this->inputs;
        $client_id = Auth::User()->client_id;
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $custom_condition = '';
        if (!empty($parentChildAccount)) {
            $parentChildAccount = implode(',', $parentChildAccount);
            $custom_condition .= ' AND up.academic_struct_id IN (' . $parentChildAccount . ')';
        }

        $term_id = $request->input('term_id');
        $department_id = $request->input('department_id');

        if ($request->input('university_program_id')) {
            $custom_condition .= ' AND up.university_program_id = ' . $request->input('university_program_id');
        }

        $sql = "
            SELECT
                COUNT(DISTINCT upcs.program_id) AS number_semester,
                COUNT(DISTINCT upc.mst_courses_id) AS number_course,
                up.name as university_program,
                up.university_program_id,
                aw.name as level_of_study
            FROM
                `courses` AS c
            JOIN adm_mst_university_program_course AS upc
                ON upc.mst_courses_id = c.mst_courses_id
            JOIN adm_mst_university_program AS up
                ON up.university_program_id = upc.university_program_id
            JOIN adm_mst_award as aw 
                ON aw.award_id = up.award_id    
            JOIN adm_mst_university_program_course_semester AS upcs
                ON upcs.university_program_course_id = upc.university_program_course_id
            JOIN adm_mst_program AS p
                ON p.program_id = up.duration
            WHERE c.client_id = ? 
                AND c.term_id = ? 
                AND up.academic_struct_id = ?
                {$custom_condition}
            GROUP BY
                up.university_program_id
        ";

        $rows = DB::select($sql, [$client_id, $term_id, $department_id]);

        $data = collect($rows)->map(function ($row) {
            return [
                'program' => $row->university_program,
                'level_of_study' => $row->level_of_study,
                'semester_count' => $row->number_semester,
                'no_of_courses' => $row->number_course,
            ];
        });

        return $data;
    }

    public function headings(): array
    {
        return [];
    }

    public function startCell(): string
    {
        return 'A3';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:D1');
                $sheet->setCellValue('A1', 'Curriculum Program Report');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->setCellValue('A2', 'Program');
                $sheet->setCellValue('B2', 'Level of Study');
                $sheet->setCellValue('C2', 'Semester Count');
                $sheet->setCellValue('D2', 'No. of Courses');

                $sheet->getStyle('A2:D2')->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'color' => ['rgb' => 'D9E1F2'],
                    ],
                ]);

                $sheet->getColumnDimension('A')->setWidth(35);
                $sheet->getColumnDimension('B')->setWidth(20);
                $sheet->getColumnDimension('C')->setWidth(18);
                $sheet->getColumnDimension('D')->setWidth(18);

                $sheet->getRowDimension(1)->setRowHeight(26);
                $sheet->getRowDimension(2)->setRowHeight(24);

                $highestRow = $sheet->getHighestRow();
                if ($highestRow > 2) {
                    $sheet->getStyle('A3:D' . $highestRow)->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                'color' => ['rgb' => '000000'],
                            ],
                        ],
                        'alignment' => [
                            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        ],
                    ]);

                    $sheet->getStyle('C3:D' . $highestRow)->applyFromArray([
                        'alignment' => [
                            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        ],
                    ]);
                }

                // Freeze panes
                $sheet->freezePane('A3');
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [];
    }

    public function getCsvSettings(): array
    {
        return ['enclosure' => ''];
    }
}