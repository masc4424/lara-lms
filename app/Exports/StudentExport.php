<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

use App\RoleModel;
use App\ProgramModel;
use App\SectionModel;
use DB;
use Auth;

class StudentExport implements FromCollection,WithHeadings,WithEvents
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
        /*End Create Gender array for drop down */

        /*Select Program*/

         $program_rs = DB::table('adm_mst_university_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',$client_id)
        ->where('t1.university_program_id',$program_id)
        ->get();
             
        if(!empty($program_rs))
        {
            foreach($program_rs as $program)
            { 
               $program_arr[]=$program->name;
            }
        }




        /*Select Tearm*/

         $terms_rs = DB::table('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',$client_id)
        ->get();
             
        if(!empty($terms_rs))
        {
            foreach($terms_rs as $terms)
            { 
               $terms_arr[]=$terms->term_name;
            }
        }
        
        // Semester //
        $semester = [];
        $semester_result = ProgramModel::getClientProgram();

        foreach($semester_result as $key=>$value)
        {
           $semester[]=$value->name; 
        }

        // Section //
        $section = [];
        $section_result = SectionModel::getClientSection();

        //dd($section_result);

        foreach($section_result as $key=>$value)
        {
           $section[]=$value->name; 
        }

        /*$selects=[  //selects should have column_name and options
            ['columns_name'=>'D','options'=>$gender_arr],
            ['columns_name'=>'I','options'=>$status],
        ];*/
        //$role=['admin'];
        $selects=[  //selects should have column_name and options
            ['columns_name'=>'D','options'=>$gender_arr],
            ['columns_name'=>'H','options'=>$program_arr],
            ['columns_name'=>'I','options'=>$terms_arr],
            ['columns_name'=>'J','options'=>$semester],
            ['columns_name'=>'K','options'=>$section]
          
        ];

       

        $this->selects=$selects;
        $this->row_count=100;//number of rows that will have the dropdown
        $this->column_count=11;//number of columns to be auto sized
    }

    public function collection()
    {
        return collect([]);
    }


    public function headings(): array
    {
        return [
            'First name',
            'Middle name',
            'Last name',
            'Gender',
            'Email',
            'Mobile',          
            'Date of birth',
            'Program',
            'Admission Term',
            'Semester',
            'Section',
            'Identification Number'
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

                $dateColumn = 'G'; // Assuming "Date of birth" is in the 7th column
                $event->sheet->getStyle("{$dateColumn}2:{$dateColumn}{$row_count}")->getNumberFormat()->setFormatCode('dd-mm-yyyy');
                $event->sheet->getStyle("{$dateColumn}2:{$dateColumn}{$row_count}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
               

            },
        ];
    }
}