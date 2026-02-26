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

class CurriculumSemesterReportExport implements 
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

        $term_id = $request->input('term_id');
        $department_id = $request->input('department_id');
        $university_program_id = $request->input('university_program_id');
        $program_id = $request->input('program_id');

        $custom_condition = '';
        if (!empty($parentChildAccount)) {
            $parentChildAccount = implode(',', $parentChildAccount);
            $custom_condition .= ' AND up.academic_struct_id IN (' . $parentChildAccount . ')';
        }

        if ($university_program_id) {
            $custom_condition .= ' AND up.university_program_id = ' . $university_program_id;
        }

        $sql = "
            SELECT
                c.id,
                p.name as semester_name,
                c.title,
                c.course_code,
                up.name as university_program,
                COUNT(DISTINCT cu.`section_id`, IF(cu.`university_program_id`, cu.`university_program_id`, 1)) as num_section,
                COUNT(DISTINCT cs.user_id) as num_user
            FROM
                `courses` AS c
            JOIN adm_mst_university_program_course AS upc
                ON upc.mst_courses_id = c.mst_courses_id
            JOIN adm_mst_university_program_course_semester AS upcs
                ON upcs.university_program_course_id = upc.university_program_course_id
            JOIN adm_mst_program as p 
                ON p.program_id = upcs.program_id    
            JOIN adm_mst_university_program AS up
                ON up.university_program_id = upc.university_program_id
            LEFT JOIN adm_trn_course_user as cu 
                ON cu.course_id = c.id    
            LEFT JOIN adm_tran_program_student as ps 
                ON ps.university_program_id = up.university_program_id
                AND ps.term_id = c.term_id 
                AND upcs.program_id = ps.program_id 
                AND ps.is_active = 'y' 
                AND ps.is_delete = 'n'
            LEFT JOIN adm_tran_course_student as cs 
                ON cs.course_id = c.id 
                AND cs.user_id = ps.user_id 
            LEFT JOIN users as u 
                ON u.id = cs.user_id 
                AND u.status = 1 
                AND u.is_deleted = 'n'
            WHERE 
                c.client_id = ? 
                AND c.term_id = ? 
                AND up.academic_struct_id = ? 
                AND up.university_program_id = ?
                {$custom_condition}
            GROUP BY
                up.university_program_id, upcs.program_id, c.id
        ";

        $rows = DB::select($sql, [$client_id, $term_id, $department_id, $university_program_id]);

        $data = collect($rows)->map(function ($row) {
            return [
                'semester' => $row->semester_name,
                'course' => $row->title . ' (' . $row->course_code . ')',
                'section_count' => $row->num_section,
                'no_of_students' => $row->num_user,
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
                $sheet->setCellValue('A1', 'Curriculum Semester Report');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->setCellValue('A2', 'Semester');
                $sheet->setCellValue('B2', 'Course');
                $sheet->setCellValue('C2', 'Section Count');
                $sheet->setCellValue('D2', 'No. of Students');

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

                $sheet->getColumnDimension('A')->setWidth(25);
                $sheet->getColumnDimension('B')->setWidth(40);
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

                    $sheet->getStyle('B3:B' . $highestRow)->applyFromArray([
                        'alignment' => [
                            'wrapText' => true,
                        ],
                    ]);
                }

                $sheet->freezePane('A3');
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
        ];
    }

    public function getCsvSettings(): array
    {
        return ['enclosure' => ''];
    }
}