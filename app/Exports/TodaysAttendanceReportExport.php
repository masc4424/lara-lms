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

class TodaysAttendanceReportExport implements FromCollection, 
  WithHeadings, 
  WithEvents, 
  WithStyles, 
  ShouldAutoSize, 
  WithCustomCsvSettings,
  WithCustomStartCell
{
    protected $inputs;
    protected $type;

    public function __construct($request)
    {
        $this->inputs = $request;
        $this->type = $request->input('attendance_type') === '1' ? 'on' : 'off'; 
    }

    public function collection()
    {
        $request = $this->inputs;
        $client_id = Auth::user()->client_id;
        $custom_condition = '';

        if($request->input('program_id')){
            $custom_condition .= ' AND c.program_id = ' . $request->input('program_id');
        }
        if($request->input('course_id')){
            $custom_condition .= ' AND c.id = ' . $request->input('course_id');
        }
        if($request->input('term_id')){
            $custom_condition .= ' AND c.term_id = ' . $request->input('term_id');
        }
        if($request->input('date')){
            $date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->input('date'))->format('Y-m-d');
            $custom_condition .= " AND r.date = '" . $date . "'";
        } else {
            $custom_condition .= " AND r.date = CURDATE()";
        }

        $query = "SELECT 
            c.title as course_name,
            GROUP_CONCAT(DISTINCT s.name SEPARATOR ', ') as section_name,
            GROUP_CONCAT(DISTINCT g.name SEPARATOR ', ') as group_name,
            r.start_time,
            r.end_time,
            rh.duration,
            u.full_name as teacher_name,
            rh.location,
            " . ($this->type == 'off' ? "v.name AS location_name" : "'-' AS location_name") . ",
            COUNT(DISTINCT sa.student_attendence_id) AS number_student,
            COUNT(DISTINCT CASE WHEN sa.attendence_type = '1' THEN sa.student_attendence_id END) AS num_present_student
        FROM adm_tran_routine AS r
        JOIN adm_tran_routine_header AS rh ON rh.routine_header_id = r.routine_header_id
        JOIN users AS u ON u.id = r.user_id
        JOIN courses AS c ON c.id = r.course_id
        LEFT JOIN adm_tran_routine_header_section AS rhs ON rhs.routine_header_id = rh.routine_header_id
        LEFT JOIN adm_mst_section AS s ON s.section_id = rhs.section_id
        LEFT JOIN adm_tran_routine_header_group AS rhg ON rhg.routine_header_id = rh.routine_header_id
        LEFT JOIN adm_mst_groups AS g ON g.group_id = rhg.group_id
        LEFT JOIN adm_trn_student_attendence AS sa ON sa.routine_id = r.routine_id
        " . ($this->type == 'off' ? "JOIN adm_tran_venue AS v ON v.venue_id = rh.location" : "")
        . "
        WHERE r.routine_type = '".$this->type."' 
        AND r.client_id = $client_id
        AND rh.is_deleted = 'n'
        $custom_condition
        GROUP BY r.routine_id";

        $result = DB::select($query);

        $data = collect($result)->map(function($row) {
          return [
              'course_name' => $row->course_name,
              'section' => $row->section_name,
              'group' => $row->group_name,
              'start_time' => date('g:i A', strtotime($row->start_time)),
              'duration' => $row->duration ? $row->duration.' mins' : '-',
              'teacher' => $row->teacher_name,
              'location' => $this->type == 'off' ? $row->location_name : '-', 
              'student_attendance' => $row->number_student > 0 
                  ? $row->num_present_student.'/'.$row->number_student 
                  : 'Not Taken',
          ];
      });

      return $data;
    }

    public function startCell(): string
    {
        return 'A3'; 
    }

    public function headings(): array
    {
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:H1');
                
                $sheet->setCellValue('A1', 'Todays Classes Report');

                $sheet->setCellValue('A2', 'Course Name');
                $sheet->setCellValue('B2', 'Section');
                $sheet->setCellValue('C2', 'Group');
                $sheet->setCellValue('D2', 'Start Time');
                $sheet->setCellValue('E2', 'Duration');
                $sheet->setCellValue('F2', 'Teacher');
                $sheet->setCellValue('G2', 'Location');
                $sheet->setCellValue('H2', 'Student Attendance');

                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);
                $sheet->getStyle('A1:H2')->applyFromArray([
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

                // Column widths
                $sheet->getColumnDimension('A')->setWidth(25);
                $sheet->getColumnDimension('B')->setWidth(25);
                $sheet->getColumnDimension('C')->setWidth(40); 
                $sheet->getColumnDimension('D')->setWidth(20);
                $sheet->getColumnDimension('E')->setWidth(20);
                $sheet->getColumnDimension('F')->setWidth(20);
                $sheet->getColumnDimension(column: 'G')->setWidth(20);
                $sheet->getColumnDimension(column: 'H')->setWidth(20);


                $sheet->freezePane('A3');

                // Set row heights
                $sheet->getRowDimension(1)->setRowHeight(25);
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
