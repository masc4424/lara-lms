<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

use App\RoleModel;
use App\Course;
use App\User;
use App\SectionModel;
use App\Terms;
use DB;
use Auth;

use App\ProgramModel;


class StudentRegisterExport implements FromCollection,WithHeadings,WithEvents
{
    protected  $users;
    protected  $selects;

    protected $prefield;
    protected  $row_count;
    protected  $column_count;

    protected $courses_id;

    protected $section_name;



    public function __construct($role_id, $program_id)
    {
        
        $client_id=Auth::user()->client_id; 

        //$semester = DB::table('adm_mst_program')->where('is_active','y')->where('client_id',$client_id)->pluck('name')->toArray();

        

        $semester =array();

            $result = DB::table('adm_mst_university_program as up')
          ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', '=', 'up.university_program_id')
          ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
          ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
          ->join('adm_trn_term as t', 't.semester_type_id', '=', 'p.semester_type_id')
          ->where('up.university_program_id', $program_id)
          ->where('t.is_admission','y')
          ->select('up.university_program_id', 'up.name', DB::raw('MAX(t.term_id) as max_term_id'));

          $lest_term_id = $result->first()->max_term_id ? $result->first()->max_term_id : -1;   
   

        $semester_result = ProgramModel::getClientProgramWithTermProgram($lest_term_id,'reg');

        foreach($semester_result as $key=>$value)
        {
           $semester[]=$value->name; 
        }


    

        $lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id;    

        $subQuery = DB::table('adm_tran_program_student as ps1')
        ->select('user_id', DB::raw('MAX(term_id) as term_id'))
        ->groupBy('user_id');

        $students = DB::table('adm_tran_program_student as ps')
                        ->joinSub($subQuery, 'ps_', function($join) {
                        $join->on('ps_.user_id', '=', 'ps.user_id')
                        ->on('ps_.term_id', '=', 'ps.term_id');
                        })
                        ->join('users as u', 'u.id', '=', 'ps.user_id')
                        ->join('adm_trn_term as t', 't.term_id', '=', 'ps.term_id')
                        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
                        ->leftJoin('adm_mst_program as p', 'p.program_id', '=', 'ps.program_id');

                        $students = $students->where('ps.university_program_id', '=', $program_id);

                        
                        
                        $students = $students->groupBy('ps.user_id')
                        ->select('ps.user_id','u.full_name', 'up.name as program_name', 'p.name as semester_name', 'u.email', 'ps.program_student_id as ps_program_student_id',DB::raw($lest_term_id.' as lest_term_id'),'ps.term_id'); 

        
                    $students = $students->get();
                    $total_record = count($students);

        $full_name = []; $email = []; $promote_to = [];  $status = []; $program_name = []; $promote_from = [];
        if(!empty($students))
        {
            foreach($students as $data)
            { 
                if($data->term_id != $lest_term_id){
                    $full_name[]= $data->full_name;
                    $email[] = $data->email;
                    $program_name[] = $data->program_name;
                    $promote_from[] = $data->semester_name;
                }
                    
            }
        }

       // dd($full_name);         

       $client_id=Auth::user()->client_id;

        /*End Create Gender array for drop down */
     

       
        $selects=[  //selects should have column_name and options           
            ['columns_name'=>'E','options'=>$semester]
            
        ];

         $prefield_val=[  //selects should have column_name and options
            ['columns_name'=>'A','field_value'=>$full_name],
            ['columns_name'=>'B','field_value'=>$email],
            ['columns_name'=>'C','field_value'=>$program_name],
            ['columns_name'=>'D','field_value'=>$promote_from],  

            
        ];

        //dd($prefield_val);

        $this->selects=$selects;
        $this->prefield=$prefield_val;
        $this->row_count= $total_record+1;//number of rows that will have the dropdown count($students);
        $this->column_count=4;//number of columns to be auto sized
    }

    public function collection()
    {
        return collect([]);
    }


    public function headings(): array
    {
        return [
            'Student Name',
            'Email',
            'Program',
            'Promote From',
            'Promote To'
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

                // set dropdown list for first data row //

                $sheet = $event->sheet->getDelegate();

                foreach ($this->prefield as $select){
                    $drop_column = $select['columns_name'];
                    $options = $select['field_value'];

                    $section_column = "E";
                  
                    foreach($options as $key => $value)
                    {

                        
                        $index_val = $key + 2;
                        $cell = $sheet->getCell("{$drop_column}$index_val");
                        $cell->setValue($value);

                        $validation = $cell->getDataValidation();

                        $validation->setType(DataValidation::TYPE_CUSTOM);
                        $validation->setErrorStyle(DataValidation::STYLE_STOP);
                        $validation->setAllowBlank(true);
                        $validation->setShowInputMessage(true);
                        $validation->setShowErrorMessage(true);
                        $validation->setErrorTitle('Input error');
                        $validation->setError('Value is not in the list.');
                        $validation->setPromptTitle('Allowed input');
                        $validation->setPrompt('Please select a value from the list.');

                    }                   
                }


                // $dateColumn = 'G'; // Assuming "Date of birth" is in the 7th column
                // $event->sheet->getStyle("{$dateColumn}2:{$dateColumn}{$row_count}")->getNumberFormat()->setFormatCode('dd-mm-yyyy');
                // $event->sheet->getStyle("{$dateColumn}2:{$dateColumn}{$row_count}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            },
        ];
    }
}