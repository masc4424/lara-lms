<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

use App\RoleModel;
use DB;
use Auth;

class courseMasterExport implements FromCollection,WithHeadings,WithEvents
{
    protected  $users;
    protected  $selects;
    protected  $row_count;
    protected  $column_count;

    public function __construct($program_id)
    {
     
        $client_id=Auth::user()->client_id;

        /*Start Create Gender array for drop down */
        $gender_rs = DB::table('adm_mst_gender as t1')
        ->select('t1.name')
        ->where('t1.client_id',$client_id)
        ->get();
             
        if(!empty($gender_rs))
        {
            foreach($gender_rs as $gender)
            { 
               $gender_arr[]=$gender->name;
            }
        }

        /*Acadamic Structure*/

        $academic_struct = DB::table('adm_tran_academic_struct as t1')
        ->select('t1.name')
        ->where('t1.client_id',$client_id)
        ->where('t1.parent_academic_struct_id',0)
        ->where('t1.is_active','y')
        ->get();
             
        if(!empty($academic_struct))
        {
            foreach($academic_struct as $gender)
            { 
               $academic_struct_arr[]=$gender->name;
            }
        }


        /*Level*/

        $academic_label = DB::table('adm_tran_academic_struct as t1')
        ->select('t1.name')
        ->where('t1.client_id',$client_id)
        ->where('t1.parent_academic_struct_id','!=',0)
        ->where('t1.is_active','y')
        ->get();
             
        if(!empty($academic_label))
        {
            foreach($academic_label as $gender)
            { 
               $academic_label_arr[]=$gender->name;
            }
        }

        /*Template*/

        $course_template_rs = DB::table('adm_tran_course_template_header as t1')
        ->select('t1.name')
        ->where('t1.client_id',$client_id)
        ->where('t1.is_active','y')
        ->get();
             
        if(!empty($course_template_rs))
        {
            foreach($course_template_rs as $course_template)
            { 
               $course_template_arr[]=$course_template->name;
            }
        }





        

        $selects=[  //selects should have column_name and options
            ['columns_name'=>'D','options'=>$academic_struct_arr],
            ['columns_name'=>'E','options'=>$academic_label_arr],
            ['columns_name'=>'F','options'=>$course_template_rs]
          
        ];


        $this->selects=$selects;
        $this->row_count=100;//number of rows that will have the dropdown
        $this->column_count=9;//number of columns to be auto sized
    }

    public function collection()
    {
        return collect([]);
    }


    public function headings(): array
    {
        return [
            'Course Title',
            'Course Code',
            'Course Credits',
            'Acadamic Structure',
            'Level',
            'Template'
           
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