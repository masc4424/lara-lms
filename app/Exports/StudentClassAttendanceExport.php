<?php

namespace App\Exports;

use App\Models\User;
use App\RoutineModel;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use DB;

class StudentClassAttendanceExport implements FromArray, WithHeadings, WithEvents
{
    protected $users;
    protected $dates;


    public function __construct($slug, $term_id, $university_program_id, $program_id, $course_id, $section_d, $group_id = null, $dates = null, $routine_id = null)
    {
        // Convert dates string to array if needed
        if (is_string($dates)) {
            $dates = explode(',', $dates);
        }

        $this->dates = $dates ?? [];

        $student_list = RoutineModel::from('adm_tran_routine as r')
                            ->join('adm_tran_routine_header as routine_head','r.routine_header_id','routine_head.routine_header_id')
                            ->join('adm_tran_routine_header_section as rhs','rhs.routine_header_id','routine_head.routine_header_id')
                            
                            ->Join('courses','r.course_id','courses.id')
                            ->Join('adm_mst_section as section','rhs.section_id','section.section_id')
                            ->leftjoin('adm_tran_routine_header_group as rhg','rhg.routine_header_id','routine_head.routine_header_id')
                            ->join('adm_tran_course_student', function($join) use ($routine_id) {
                                  $join->on('r.course_id', '=', 'adm_tran_course_student.course_id')
                                      ->on('rhs.section_id', '=', 'adm_tran_course_student.section_id')
                                      ->whereIn('r.routine_id', $routine_id)

                                      ->where(function($q) {
                                          $q->whereColumn('rhs.university_program_id', 'adm_tran_course_student.university_program_id')
                                            ->orWhereNull('rhs.university_program_id')
                                            ->orWhereNull('adm_tran_course_student.university_program_id');
                                      })
                                      
                                      ->whereRaw('(rhg.group_id IS NULL OR adm_tran_course_student.group_id = rhg.group_id)');
                              })
                            ->join('users as u','u.id','adm_tran_course_student.user_id')

        
        ->leftJoin('adm_trn_student_attendence as sa',function($join) use($routine_id){
          $join->on('sa.student_id','adm_tran_course_student.user_id')
          ->whereIn('sa.routine_id',$routine_id);
        })
      
        
        ->leftJoin('adm_tran_program_student as ps',function($join){
        $join->on('ps.user_id','adm_tran_course_student.user_id')
        ->on('ps.term_id','courses.term_id');
        })
        ->groupBy('adm_tran_course_student.user_id')
        ->selectRaw('u.email,u.full_name,sa.attendence_type')->get(); // 0 => Absent, 1=> Present

        //dd($student_list);


        
       $this->users = $student_list;
       //dd($this->users);
    }

   

    public function headings(): array
    {
        $headings = ['Name', 'Email'];

        for ($i = 1; $i <= 40; $i++) {
            $headings[] = "R$i";
        }

        return $headings;
    }

    public function array(): array
    {
        $data = [];
        //  Row 2 — only date/time values in R columns
        $row2 = ['', '']; // empty Name & Email
        for ($i = 0; $i < 40; $i++) {
            $row2[] = $this->dates[$i] ?? '';
        }
        $data[] = $row2;

        // Student rows (no date, only dropdown blanks)
        foreach ($this->users as $user) {
            $full_name = trim($user->full_name);           
            $row = [
                $full_name,
                $user->email,
            ];
            // empty 40 R columns
            for ($i = 1; $i <= 40; $i++) {
                $row[] = '';
            }

            $data[] = $row;
        }

        return $data;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $startRow = 3;  // dropdown starts from student rows
                $endRow = $startRow + count($this->users) - 1;

                // Apply dropdown "Present / Absent" only on student rows
                for ($col = 3; $col <= 42; $col++) {
                    $columnLetter = Coordinate::stringFromColumnIndex($col);

                    for ($row = $startRow; $row <= $endRow; $row++) {
                        $validation = $sheet->getCell("$columnLetter$row")->getDataValidation();
                        $validation->setType(DataValidation::TYPE_LIST);
                        $validation->setAllowBlank(true);
                        $validation->setShowDropDown(true);
                        $validation->setErrorStyle(DataValidation::STYLE_STOP);
                        $validation->setShowInputMessage(true);
                        $validation->setShowErrorMessage(true);
                        $validation->setFormula1('"Present,Absent"');
                    }
                }

                // Auto size columns
                for ($i = 1; $i <= 42; $i++) {
                    $event->sheet->getColumnDimension(
                        Coordinate::stringFromColumnIndex($i)
                    )->setAutoSize(true);
                }
            },
        ];
    }
}
