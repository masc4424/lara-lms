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
use DB;
use Auth;

class CourseStudentExport implements FromCollection,WithHeadings,WithEvents
{
    protected  $users;
    protected  $selects;

    protected $prefield;
    protected  $row_count;
    protected  $column_count;

    protected $courses_id;

    protected $section_name;



    public function __construct($role_id, $course_id, $section_id)
    {
        $client_id=Auth::user()->client_id; 

        $section = SectionModel::where('section_id', $section_id)->first();    

        $course_details= Course::find($course_id);
        $students = User::join('adm_student','adm_student.user_id','users.id')
                      ->join('adm_tran_program_student as ps','ps.user_id','adm_student.user_id')
                      ->join('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
                      ->join('adm_mst_university_program_course as upc','upc.university_program_id','up.university_program_id')
                      ->join('courses as c','c.mst_courses_id','upc.mst_courses_id')
                      ->leftJoin('adm_tran_course_student as cs',function($join) use($course_id){
                        $join->on('adm_student.user_id','cs.user_id')
                        ->where('cs.course_id',$course_id);
                      })
                      ->leftJoin('adm_mst_section as s','s.section_id','ps.section_id')
                      ->whereNull('cs.user_id')
                      ->where('c.id',$course_id)
                      ->where('users.client_id', Auth::User()->client_id)
                      ->where('users.status','1')
                      ->where('users.verified','1')
                    
                      ->where('users.is_deleted','n')
                      ->where(['ps.term_id' => $course_details->term_id]);

                    //   if($request->input('section_id'))
                    //   {
                    //     $students = $students->where('ps.section_id',$request->input('section_id'));
                    //   }

                    //   if($request->input('university_program_id'))
                    //   {
                    //     $students = $students->where('ps.university_program_id',$request->input('university_program_id'));
                    //   }
                      

                    $students = $students->select(['users.id as student_id','email','adm_student.system_generte_id as roll_no','up.name as program_name','s.name as section','c.title as course_title'])
                    ->selectRaw("CONCAT(users.fname, ' ', users.lname) AS student_name");

                    $total_record = $students->count();
                    //dd($total_record);
                    $students = $students->get();

        $full_name = []; $email = []; $roll_no = []; $course = []; $unique_id = [];
        if(!empty($students))
        {
            foreach($students as $data)
            { 
               $full_name[]= $data->student_name;
               $email[] = $data->email;
               $roll_no[] = $data->roll_no;
               $course[] = $data->course_title;
               $unique_id[] = $data->roll_no;
            }
        }

       // dd($full_name);         

       $client_id=Auth::user()->client_id;

        /*End Create Gender array for drop down */
     

       
        $selects=[  //selects should have column_name and options           
            ['columns_name'=>'G','options'=>['y','n']]
            
        ];

         $prefield_val=[  //selects should have column_name and options
            ['columns_name'=>'A','field_value'=>$full_name],
            ['columns_name'=>'B','field_value'=>$email],
            ['columns_name'=>'C','field_value'=>$roll_no],
            ['columns_name'=>'D','field_value'=>$course],
            ['columns_name'=>'F','field_value'=>$unique_id]        

            
        ];

        //dd($prefield_val);

        $this->selects=$selects;
        $this->prefield=$prefield_val;
        $this->section_name = $section->name;
        $this->row_count= $total_record+1;//number of rows that will have the dropdown count($students);
        $this->column_count=7;//number of columns to be auto sized
    }

    public function collection()
    {
        return collect([]);
    }


    public function headings(): array
    {
        return [
            'StudentName',
            'Email',
            'Roll',
            'Course',
            'Section',
            'Unique ID',
            'Is Allocate'     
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



                        $section_cell = $sheet->getCell("{$section_column}$index_val");
                        $section_cell->setValue($this->section_name);

                        $validationSEC = $section_cell->getDataValidation();

                        $validationSEC->setType(DataValidation::TYPE_CUSTOM);
                        $validationSEC->setErrorStyle(DataValidation::STYLE_STOP);
                        $validationSEC->setAllowBlank(true);
                        $validationSEC->setShowInputMessage(true);
                        $validationSEC->setShowErrorMessage(true);
                        $validationSEC->setErrorTitle('Input error');
                        $validationSEC->setError('Value is not in the list.');
                        $validationSEC->setPromptTitle('Allowed input');

                    }                   
                }


                // $dateColumn = 'G'; // Assuming "Date of birth" is in the 7th column
                // $event->sheet->getStyle("{$dateColumn}2:{$dateColumn}{$row_count}")->getNumberFormat()->setFormatCode('dd-mm-yyyy');
                // $event->sheet->getStyle("{$dateColumn}2:{$dateColumn}{$row_count}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            },
        ];
    }
}