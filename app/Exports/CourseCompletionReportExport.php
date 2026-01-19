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

class CourseCompletionReportExport implements 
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
        $term_id = $request->input('term_id');
        
        $query = "
            SELECT t4.*, t5.issue_certificate, t6.num_student AS total_routine_student, 
                t6.num_prasent_student,
                IF(t6.num_student, t6.num_prasent_student * 100 / t6.num_student, 0) AS attendence_percentage,
                t7.number_conduct_calss,
                IF(t7.number_conduct_calss, IF(t7.number_conduct_calss < 40, t7.number_conduct_calss * 100 / 40, 100), 0) AS course_completation,
                t8.total_students AS assignment_total_students,
                t8.completed_students AS assignment_completed,
                IF(t8.total_students, t8.completed_students * 100 / t8.total_students, 0) AS assignment_percentage,
                t9.total_students AS quiz_total_students,
                t9.completed_students AS quiz_completed,
                IF(t9.total_students, t9.completed_students * 100 / t9.total_students, 0) AS quiz_percentage,
                t10.total_students AS exam_total_students,
                t10.completed_students AS exam_completed,
                IF(t10.total_students, t10.completed_students * 100 / t10.total_students, 0) AS exam_percentage
            FROM (
                SELECT astr.academic_struct_id, cu.section_id, cu.course_id, cu.term_id,
                    astr.name AS institude_name, astr.code AS institude_code,
                    s.name AS section_name, COUNT(cs.user_id) AS section_student
                FROM adm_trn_course_user AS cu
                JOIN adm_mst_section AS s ON s.section_id = cu.section_id
                JOIN adm_tran_academic_struct AS astr ON astr.academic_struct_id = s.academic_struct_id AND astr.academic_type_id = 1
                LEFT JOIN adm_tran_course_student AS cs ON cs.course_id = cu.course_id AND cs.section_id = cu.section_id
                WHERE cu.term_id = ?
                GROUP BY cu.course_id, cu.section_id
            ) AS t4
            LEFT JOIN (
                SELECT asur.academic_struct_id, cs.section_id, COUNT(DISTINCT cs.user_id) AS issue_certificate
                FROM adm_mst_ind_student_certification
                INNER JOIN adm_tran_course_student AS cs ON cs.course_student_id = adm_mst_ind_student_certification.course_student_id
                INNER JOIN courses AS c ON c.id = cs.course_id
                JOIN adm_trn_academic_structure_user_role AS asur ON asur.user_id = cs.user_id AND cs.course_id = c.id
                WHERE c.term_id = ? AND is_publish = 'y'
                GROUP BY asur.academic_struct_id, cs.section_id
            ) AS t5 ON t5.academic_struct_id = t4.academic_struct_id AND t5.section_id = t4.section_id
            LEFT JOIN (
                SELECT asur.academic_struct_id, cs.section_id, 
                    COUNT(sa.student_attendence_id) AS num_student,
                    COUNT(IF(sa.attendence_type = '1', 1, NULL)) AS num_prasent_student
                FROM adm_trn_student_attendence AS sa
                INNER JOIN adm_tran_routine AS r ON r.routine_id = sa.routine_id
                INNER JOIN courses AS c ON c.id = r.course_id
                JOIN adm_trn_academic_structure_user_role AS asur ON asur.user_id = sa.student_id
                INNER JOIN adm_tran_course_student AS cs ON cs.course_id = c.id AND asur.user_id = cs.user_id
                WHERE c.term_id = ? AND r.date <= CURDATE()
                GROUP BY asur.academic_struct_id, cs.section_id
            ) AS t6 ON t6.academic_struct_id = t4.academic_struct_id AND t6.section_id = t4.section_id
            LEFT JOIN (
                SELECT asur.academic_struct_id, cs.section_id, COUNT(DISTINCT r.routine_id) AS number_conduct_calss
                FROM adm_trn_student_attendence AS sa
                INNER JOIN adm_tran_routine AS r ON r.routine_id = sa.routine_id
                INNER JOIN courses AS c ON c.id = r.course_id
                JOIN adm_trn_academic_structure_user_role AS asur ON asur.user_id = sa.student_id
                INNER JOIN adm_tran_course_student AS cs ON cs.course_id = c.id AND asur.user_id = cs.user_id
                WHERE c.term_id = ? AND r.date <= CURDATE()
                GROUP BY asur.academic_struct_id, cs.section_id
            ) AS t7 ON t7.academic_struct_id = t4.academic_struct_id AND t7.section_id = t4.section_id
                LEFT JOIN (
                SELECT asur.academic_struct_id,
                    cstud.section_id,
                    COUNT(DISTINCT cstud.user_id) AS total_students,
                    COUNT(DISTINCT CASE WHEN aes.start_time IS NOT NULL AND aes.end_at IS NOT NULL 
                        THEN cstud.user_id END) AS completed_students
                FROM adm_tran_course_student AS cstud
                INNER JOIN courses AS c ON c.id = cstud.course_id
                JOIN adm_trn_academic_structure_user_role AS asur ON asur.user_id = cstud.user_id
                LEFT JOIN adm_tran_course_structure AS cstr ON cstr.course_id = c.id
                LEFT JOIN adm_tran_course_structure_content_session AS cscs ON cscs.course_structure_id = cstr.course_structure_id
                    AND cscs.term_id = c.term_id
                    AND (cscs.section_id = cstud.section_id OR cscs.section_id IS NULL)
                LEFT JOIN adm_tran_course_content AS cc ON cc.course_content_id = cscs.course_content_id
                LEFT JOIN adm_tran_examination AS e ON e.examination_id = CAST(cc.media_content AS UNSIGNED)
                    AND e.exam_type = 'a'
                LEFT JOIN adm_tran_assign_exam_student AS aes ON aes.examination_id = e.examination_id 
                    AND aes.student_id = cstud.user_id
                WHERE c.term_id = ?
                GROUP BY asur.academic_struct_id, cstud.section_id
            ) AS t8 ON t8.academic_struct_id = t4.academic_struct_id 
                AND t8.section_id = t4.section_id
            LEFT JOIN (
                SELECT asur.academic_struct_id,
                    cstud.section_id,
                    COUNT(DISTINCT cstud.user_id) AS total_students,
                    COUNT(DISTINCT CASE WHEN aes.start_time IS NOT NULL AND aes.end_at IS NOT NULL 
                        THEN cstud.user_id END) AS completed_students
                FROM adm_tran_course_student AS cstud
                INNER JOIN courses AS c ON c.id = cstud.course_id
                JOIN adm_trn_academic_structure_user_role AS asur ON asur.user_id = cstud.user_id
                LEFT JOIN adm_tran_course_structure AS cstr ON cstr.course_id = c.id
                LEFT JOIN adm_tran_course_structure_content_session AS cscs ON cscs.course_structure_id = cstr.course_structure_id
                    AND cscs.term_id = c.term_id
                    AND (cscs.section_id = cstud.section_id OR cscs.section_id IS NULL)
                LEFT JOIN adm_tran_course_content AS cc ON cc.course_content_id = cscs.course_content_id
                LEFT JOIN adm_tran_examination AS e ON e.examination_id = CAST(cc.media_content AS UNSIGNED)
                    AND e.exam_type = 'q'
                LEFT JOIN adm_tran_assign_exam_student AS aes ON aes.examination_id = e.examination_id 
                    AND aes.student_id = cstud.user_id
                WHERE c.term_id = ?
                GROUP BY asur.academic_struct_id, cstud.section_id
            ) AS t9 ON t9.academic_struct_id = t4.academic_struct_id 
                AND t9.section_id = t4.section_id
            LEFT JOIN (
                SELECT asur.academic_struct_id,
                    cstud.section_id,
                    COUNT(DISTINCT cstud.user_id) AS total_students,
                    COUNT(DISTINCT CASE WHEN aes.start_time IS NOT NULL AND aes.end_at IS NOT NULL 
                        THEN cstud.user_id END) AS completed_students
                FROM adm_tran_course_student AS cstud
                INNER JOIN courses AS c ON c.id = cstud.course_id
                JOIN adm_trn_academic_structure_user_role AS asur ON asur.user_id = cstud.user_id
                LEFT JOIN adm_tran_course_structure AS cstr ON cstr.course_id = c.id
                LEFT JOIN adm_tran_course_structure_content_session AS cscs ON cscs.course_structure_id = cstr.course_structure_id
                    AND cscs.term_id = c.term_id
                    AND (cscs.section_id = cstud.section_id OR cscs.section_id IS NULL)
                LEFT JOIN adm_tran_course_content AS cc ON cc.course_content_id = cscs.course_content_id
                LEFT JOIN adm_tran_examination AS e ON e.examination_id = CAST(cc.media_content AS UNSIGNED)
                    AND e.exam_type = 'e'
                LEFT JOIN adm_tran_assign_exam_student AS aes ON aes.examination_id = e.examination_id 
                    AND aes.student_id = cstud.user_id
                WHERE c.term_id = ?
                GROUP BY asur.academic_struct_id, cstud.section_id
            ) AS t10 ON t10.academic_struct_id = t4.academic_struct_id 
                AND t10.section_id = t4.section_id
            WHERE 1=1
        ";
                
        
        $params = [$term_id, $term_id, $term_id, $term_id, $term_id, $term_id, $term_id];
        
        if ($request->input('rcity_id')) {
            $query .= " AND t4.academic_struct_id IN (
                SELECT academic_struct_id 
                FROM adm_tran_academic_struct 
                WHERE parent_academic_struct_id = ?
            )";
            $params[] = $request->input('rcity_id');
        } elseif ($request->input('rstate_id')) {
            $query .= " AND t4.academic_struct_id IN (
                SELECT child.academic_struct_id 
                FROM adm_tran_academic_struct AS parent
                JOIN adm_tran_academic_struct AS child ON child.parent_academic_struct_id = parent.academic_struct_id
                WHERE parent.parent_academic_struct_id = ?
            )";
            $params[] = $request->input('rstate_id');
        } elseif ($request->input('rcountry_id')) {
            $query .= " AND t4.academic_struct_id IN (
                SELECT level3.academic_struct_id 
                FROM adm_tran_academic_struct AS level1
                JOIN adm_tran_academic_struct AS level2 ON level2.parent_academic_struct_id = level1.academic_struct_id
                JOIN adm_tran_academic_struct AS level3 ON level3.parent_academic_struct_id = level2.academic_struct_id
                WHERE level1.parent_academic_struct_id = ?
            )";
            $params[] = $request->input('rcountry_id');
        }
        if ($request->institute_id) {
            $query .= " AND t4.academic_struct_id = ?";
            $params[] = $request->institute_id;
        }
        
        $rows = DB::select($query, $params);

        $formattedData = collect($rows)->map(function ($row) {
            $completion = intval($row->course_completation ?? 0);
            $attendance = intval($row->attendence_percentage ?? 0);
            $assignment = intval($row->assignment_percentage ?? 0);
            $quiz = intval($row->quiz_percentage ?? 0);
            $exam = intval($row->exam_percentage ?? 0);

            return [
                'institute' => $row->institude_name ?? '0',
                'section' => $row->section_name ?? '0',
                'students' => ($row->section_student === null || $row->section_student === '' || !is_numeric($row->section_student))
                ? "0"
                : strval(intval($row->section_student)),

                'completion' => $completion . '%',
                'attendance' => $attendance . '%',
                'certificate_issued' => ($row->issue_certificate === null || $row->issue_certificate === '')
                ? "0"
                : strval(intval($row->issue_certificate)),
                'assignment' => $assignment . '%',
                'quiz' => $quiz . '%',
                'exam' => $exam . '%'
            ];
        });

        return $formattedData;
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
                
                $sheet->mergeCells('A1:I1');
                $sheet->setCellValue('A1', 'Course Completion Report');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->setCellValue('A3', 'Institute');
                $sheet->setCellValue('B3', 'Section');
                $sheet->setCellValue('C3', 'Students');
                $sheet->setCellValue('D3', 'Course Completion');
                $sheet->setCellValue('E3', 'Attendance');
                $sheet->setCellValue('F3', 'Certificate Issued');
                $sheet->setCellValue('G3', 'Assignment');
                $sheet->setCellValue('H3', 'Quiz');
                $sheet->setCellValue('I3', 'Exam');

                $sheet->getStyle('A3:I3')->applyFromArray([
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

                $sheet->getColumnDimension('A')->setWidth(30);
                $sheet->getColumnDimension('B')->setWidth(20);
                $sheet->getColumnDimension('C')->setWidth(15);
                $sheet->getColumnDimension('D')->setWidth(20);
                $sheet->getColumnDimension('E')->setWidth(15);
                $sheet->getColumnDimension('F')->setWidth(20);
                $sheet->getColumnDimension('G')->setWidth(20);
                $sheet->getColumnDimension('H')->setWidth(20);
                $sheet->getColumnDimension('I')->setWidth(20);

                $sheet->getRowDimension(1)->setRowHeight(26);
                $sheet->getRowDimension(3)->setRowHeight(24);

                $lastRow = $sheet->getHighestRow();
                $sheet->getStyle('A3:F' . $lastRow)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                $sheet->getStyle('C4:F' . $lastRow)->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $sheet->freezePane('A4');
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