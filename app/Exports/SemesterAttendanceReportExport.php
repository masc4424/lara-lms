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
    protected $courses = [];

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

      if ($request->input('term_id')) {
        $custom_condition .= ' AND c.term_id = ' . $request->input('term_id');
      } else {
        $term_id = Terms::where('term_type', 'a')->where('is_active', 'y')
                    ->orderBy('term_id', 'DESC')->value('term_id') ?? 0;
        $custom_condition .= ' AND c.term_id = ' . $term_id;
      }

      if ($request->input('university_program_id')) {
        $custom_condition .= ' AND ps.university_program_id = ' . $request->input('university_program_id');
      }
      if ($request->input('program_id')) {
        $custom_condition .= ' AND ps.program_id = ' . $request->input('program_id');
      }

      $sql = "
        SELECT
          u.id AS student_id,
          u.full_name,
          u.identification_number,
          ps.program_id,
          ps.university_program_id,
          c.term_id,
          c.id AS course_id,
          c.title AS course_name,
          COUNT(sa.student_attendence_id) AS total_class,
          COUNT(IF(sa.attendence_type = '1', 1, NULL)) AS total_present
        FROM adm_trn_student_attendence AS sa
        JOIN adm_tran_routine AS r ON r.routine_id = sa.routine_id
        JOIN users AS u ON u.id = sa.student_id
        JOIN adm_tran_program_student AS ps ON ps.user_id = u.id
        JOIN adm_mst_university_program AS up ON up.university_program_id = ps.university_program_id
        JOIN courses AS c ON c.id = r.course_id
        WHERE r.client_id = ?
        {$custom_condition}
        GROUP BY u.id, c.id
        ORDER BY u.full_name, c.title
      ";

      $rows = DB::select($sql, [$client_id]);

      $courseTitles = collect($rows)->pluck('course_name')->unique()->values()->all();
      $this->courses = $courseTitles;

      $grouped = collect($rows)->groupBy('student_id');

      $students = $grouped->map(function ($courseRows) use ($courseTitles) {
        $first = $courseRows->first();
        $student = [
          'student_name' => $first->full_name,
          'identification_number' => $first->identification_number,
        ];

        $totalPresent = 0;
        $totalClass = 0;

        foreach ($courseTitles as $courseTitle) {
          $found = $courseRows->firstWhere('course_name', $courseTitle);
          if ($found) {
            $att = (int) ($found->total_present ?? 0);
            $tot = (int) ($found->total_class ?? 0);
            $pct = $tot > 0 ? round(($att / $tot) * 100, 2) . '%' : '0%';
        
            $student[$courseTitle . '_attended'] = $att === 0 ? '0' : (string)$att;
            $student[$courseTitle . '_conducted'] = $tot === 0 ? '0' : (string)$tot;
            $student[$courseTitle . '_percent'] = $pct;
        
            $totalPresent += $att;
            $totalClass += $tot;
          } else {
              $student[$courseTitle . '_attended'] = '-';
              $student[$courseTitle . '_conducted'] = '-';
              $student[$courseTitle . '_percent'] = '-';
          }
        }

        $student['total_attended'] = $totalPresent;
        $student['total_conducted'] = $totalClass;
        $student['total_percent'] = $totalClass > 0 ? round(($totalPresent / $totalClass) * 100, 2) . '%' : '0%';

        return $student;
      });
      return $students->values();
    }

    public function headings(): array
    {
      return [];
    }

    public function startCell(): string
    {
      return 'A5';
    }

    public function registerEvents(): array
    {
      return [
        AfterSheet::class => function (AfterSheet $event) {
          $sheet = $event->sheet->getDelegate();
          $courses = $this->courses ?? [];
          $courseCount = count($courses);
          $totalCourseCols = $courseCount * 3; 

          $startCourseCol = 3; 
          $endCourseColIndex = $startCourseCol + $totalCourseCols - 1;
          $endCourseColLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($endCourseColIndex);

          $overallStartIndex = $endCourseColIndex + 1;
          $overallEndIndex = $overallStartIndex + 3; 
          $overallStartLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($overallStartIndex);
          $overallEndLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($overallEndIndex);

          $sheet->mergeCells("A1:{$overallEndLetter}1");
          $sheet->setCellValue('A1', 'Semester Attendance Report');
          $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14],
            'alignment' => [
              'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
              'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
          ]);

          $sheet->mergeCells('A2:A4');
          $sheet->mergeCells('B2:B4');
          $sheet->setCellValue('A2', 'Student Name');
          $sheet->setCellValue('B2', 'Identification No.');

          if ($courseCount > 0) {
            $sheet->mergeCells("C2:{$endCourseColLetter}2");
            $sheet->setCellValue('C2', 'Courses');

            $colIndex = $startCourseCol;
            foreach ($courses as $course) {
              $attCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
              $conCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1);
              $perCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 2);

              $sheet->mergeCells("{$attCol}3:{$perCol}3");
              $sheet->setCellValue("{$attCol}3", $course);

              $sheet->getStyle("{$attCol}3:{$perCol}3")->getAlignment()
                  ->setWrapText(true)
                  ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
                  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

              $sheet->setCellValue("{$attCol}4", 'CA');
              $sheet->setCellValue("{$conCol}4", 'CC');
              $sheet->setCellValue("{$perCol}4", '%');

              $colIndex += 3;
            }
          }

          $totalStartLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($overallStartIndex);
          $totalEndLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($overallStartIndex + 2);

          $sheet->mergeCells("{$totalStartLetter}2:{$totalEndLetter}3");
          $sheet->setCellValue("{$totalStartLetter}2", 'Total');
          $sheet->setCellValue("{$totalStartLetter}4", 'TCA');
          $sheet->setCellValue(
              \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($overallStartIndex + 1) . '4',
              'TCC'
          );
          $sheet->setCellValue(
              \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($overallStartIndex + 2) . '4',
              '%'
          );

          $signatureCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($overallEndIndex);
          $sheet->mergeCells("{$signatureCol}2:{$signatureCol}4");
          $sheet->setCellValue("{$signatureCol}2", 'Signature');

          $sheet->getStyle("A1:{$overallEndLetter}4")->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'wrapText' => true,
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
          $sheet->getColumnDimension('B')->setWidth(18);
          for ($i = $startCourseCol; $i <= $overallEndIndex; $i++) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);
            $sheet->getColumnDimension($colLetter)->setWidth(12);
          }

          $sheet->getRowDimension(1)->setRowHeight(26);
          $sheet->getRowDimension(2)->setRowHeight(24);
          $sheet->getRowDimension(3)->setRowHeight(45);
          $sheet->getRowDimension(4)->setRowHeight(24);

          $sheet->freezePane('A5');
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