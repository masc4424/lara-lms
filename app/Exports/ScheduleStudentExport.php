<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

use App\Exports\DataForExport;

use App\RoleModel;
use DB;
use Auth;

class ScheduleStudentExport implements FromCollection,WithHeadings,WithEvents
{
    protected  $users;
    protected  $selects;
    protected  $row_count;
    protected  $column_count;

    public function __construct($schedule_id)
    {
     
        $client_id=Auth::user()->client_id;

        $semester_details = DB::table('adm_tran_examination_schedule_details as esd')
        ->select('p.program_id', 'p.name as semester')
        ->join('courses as c', 'c.id', '=', 'esd.courses_id')
        ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
        ->where('esd.examination_schedule_id', $schedule_id)
        ->groupBy('p.program_id')
        ->get();

        if(!empty($semester_details))
        {
            foreach($semester_details as $semester_details_val)
            { 
               $semester_arr[]=$semester_details_val->semester;
            }
        }

        $program_details = DB::table('adm_tran_examination_schedule_details as esd')
        ->select('up.university_program_id', 'up.name as program')
        ->join('courses as c', 'c.id', '=', 'esd.courses_id')
        ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
        ->where('esd.examination_schedule_id', $schedule_id)
        ->groupBy('up.university_program_id')
        ->get();

        if(!empty($program_details))
        {
            foreach($program_details as $program_details_val)
            { 
               $program_arr[]=$program_details_val->program;
            }
        }


        $selects=[  //selects should have column_name and options
            ['columns_name'=>'J','options'=>$semester_arr],
            ['columns_name'=>'K','options'=>$program_arr]          
        ];



        $this->selects=$selects;
    }

    public function collection()
    {
        return collect([]);
    }


    public function headings(): array
    {
        return [
            'Registration No',
            'Full Name',
            'Father Name',
            'Mother Name',
            'Phone No',
            'Pin',
            'State',
            'District',
            'City',
            'Semester',
            'Program',
            'sub_1',
            'sub_2',
            'sub_3',
            'sub_4',
            'sub_5',
            'sub_6',
            'sub_7',
        ];
    }


    /**
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            // handle by a closure.
            AfterSheet::class => function(AfterSheet $event) {
                $row_count = $this->row_count;
                $column_count = $this->column_count;
                foreach ($this->selects as $select){
                    $drop_column = $select['columns_name'];
                    $options = $select['options'];
                    // set dropdown list for first data row
                    $validation = $event->sheet->getCell("{$drop_column}2")->getDataValidation();
                    $validation->setType(DataValidation::TYPE_LIST );
                    $validation->setErrorStyle(DataValidation::STYLE_INFORMATION );
                    $validation->setAllowBlank(false);
                    $validation->setShowInputMessage(true);
                    $validation->setShowErrorMessage(true);
                    $validation->setShowDropDown(true);
                    $validation->setErrorTitle('Input error');
                    $validation->setError('Value is not in list.');
                    $validation->setPromptTitle('Pick from list');
                    $validation->setPrompt('Please pick a value from the drop-down list.');
                    $validation->setFormula1(sprintf('"%s"',implode(',',$options)));


                    // clone validation to remaining rows
                    for ($i = 3; $i <= $row_count; $i++) {
                        $event->sheet->getCell("{$drop_column}{$i}")->setDataValidation(clone $validation);
                    }
                    // set columns to autosize
                    for ($i = 1; $i <= $column_count; $i++) {
                        $column = Coordinate::stringFromColumnIndex($i);
                        $event->sheet->getColumnDimension($column)->setAutoSize(true);
                    }

                   
                }

            },
        ];
    }
}