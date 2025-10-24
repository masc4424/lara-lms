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
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use DB;
use Auth;
use App\CommonModel;
use App\Terms;

class SemesterAttendanceReportExport implements 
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

    /**
     * ✅ Data for the report
     */
    public function collection()
    {
        $request = $this->inputs;
        $client_id = Auth::User()->client_id;
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $custom_condition = '';

        if ($request->input('term_id')) {
            $custom_condition .= ' AND c.term_id = ' . $request->input('term_id');
        } else {
            $term_id = Terms::where('term_type', 'a')->where('is_active', 'y')->count()
                ? Terms::where('term_type', 'a')->where('is_active', 'y')->orderBy('term_id', 'DESC')->first()->term_id
                : 0;
            $custom_condition .= ' AND c.term_id = ' . $term_id;
        }

        if ($request->input('university_program_id')) {
            $custom_condition .= ' AND ps.university_program_id = ' . $request->input('university_program_id');
        }

        if ($request->input('program_id')) {
            $custom_condition .= ' AND ps.program_id = ' . $request->input('program_id');
        }

        $query = "
            SELECT
                u.full_name,
                u.identification_number,
                GROUP_CONCAT(DISTINCT c.title SEPARATOR ', ') AS course_name,
                COUNT(sa.student_attendence_id) as total_class,
                COUNT(IF(sa.attendence_type = '1', 1, NULL)) AS total_present
            FROM adm_trn_student_attendence AS sa
            JOIN adm_tran_routine AS r ON r.routine_id = sa.routine_id
            JOIN users AS u ON u.id = sa.student_id
            JOIN adm_tran_program_student AS ps ON ps.user_id = u.id
            JOIN courses AS c ON c.id = r.course_id
            WHERE r.client_id = $client_id
            $custom_condition
            GROUP BY u.id, c.term_id
        ";

        $result = DB::select($query);

        $data = collect($result)->map(function ($row) {
            $taken = $row->total_present;
            $total = $row->total_class;
            $attendance = $total > 0 ? round(($taken / $total) * 100, 2) . '%' : '0%';

            return [
                'student_name' => $row->full_name,
                'identification_number' => $row->identification_number,
                'courses' => $row->course_name,
                'classes_attended' => "{$taken}/{$total}",
                'attendance' => $attendance,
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
        return 'A4';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:E1');
                $sheet->setCellValue('A1', 'Semester Attendance Report');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->mergeCells('A2:B2');
                $sheet->setCellValue('A2', 'Student Information');

                $sheet->mergeCells('C2:C3');
                $sheet->setCellValue('C2', 'Courses');

                $sheet->mergeCells('D2:E2');
                $sheet->setCellValue('D2', 'Attendance Info');

                $sheet->setCellValue('A3', 'Student Name');
                $sheet->setCellValue('B3', 'Identification No.');
                $sheet->setCellValue('D3', 'Classes Attended');
                $sheet->setCellValue('E3', 'Attendance %');

                $sheet->getStyle('A1:E3')->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => ['rgb' => 'D9E1F2'],
                    ],
                ]);

              $sheet->getColumnDimension('A')->setWidth(25);
              $sheet->getColumnDimension('B')->setWidth(25);
              $sheet->getColumnDimension('C')->setWidth(40); 
              $sheet->getColumnDimension('D')->setWidth(20);
              $sheet->getColumnDimension('E')->setWidth(20);

                $sheet->freezePane('A4');

                $sheet->getRowDimension(1)->setRowHeight(25);
                $sheet->getRowDimension(2)->setRowHeight(20);
                $sheet->getRowDimension(3)->setRowHeight(20);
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