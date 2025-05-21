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

class QuestionyExport implements FromCollection,WithHeadings,WithEvents
{
    protected  $users;
    protected  $selects;
    protected  $row_count;
    protected  $column_count;
    protected  $question_type;

    public function __construct($question_type_id)
    {
     
        $client_id=Auth::user()->client_id;

        /*Start Create Gender array for drop down */
        $gender_rs = DB::table('adm_mst_holy_day_type as t1')
        ->select('t1.name')
        ->where('t1.client_id',$client_id)
        ->where('t1.is_active','y')
        ->get();
             
        if(!empty($gender_rs))
        {
            foreach($gender_rs as $gender)
            { 
               $gender_arr[]=$gender->name;
            }
        }

        $term_name = DB::table('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',$client_id)
       
        ->where('t1.is_active','y')
        ->get();
             
        if(!empty($term_name))
        {
            foreach($term_name as $gender)
            { 
               $term_name_arr[]=$gender->term_name;
            }
        }

        $is_multipledays_arra = ['Option 1','Option 2','Option 3','Option 4'];

        $question_type_info_data = DB::table('adm_mst_question_type_label')->where('question_type_label_id',$question_type_id)->first();

        $question_type_id = $question_type_info_data->question_type_id;
        

        $question_type_array[]=$question_type_info_data->name;
        
        if($question_type_id == 1)
        {
           $selects=[  //selects should have column_name and options
         
                ['columns_name'=>'F','options'=>$is_multipledays_arra],
                ['columns_name'=>'G','options'=>$question_type_array],
           
            ];  
        }
        else if($question_type_id == 2)
        {

            $selects=[  //selects should have column_name and options
         
                ['columns_name'=>'F','options'=>$is_multipledays_arra],
                ['columns_name'=>'G','options'=>$is_multipledays_arra],
                ['columns_name'=>'H','options'=>$is_multipledays_arra],
                ['columns_name'=>'I','options'=>$is_multipledays_arra],
                ['columns_name'=>'J','options'=>$question_type_array],
           
            ];

        }

        else if($question_type_id == 5)
        {
           $selects=[  //selects should have column_name and options
         
                
                ['columns_name'=>'F','options'=>$question_type_array],
           
            ];  
        }

        else if($question_type_id == 6)
        {
           $selects=[  //selects should have column_name and options
         
                
                ['columns_name'=>'B','options'=>$question_type_array],
           
            ];  
        }

        else if($question_type_id == 7)
        {
           $selects=[  //selects should have column_name and options
         
                ['columns_name'=>'B','options'=>['T','F']],
                ['columns_name'=>'C','options'=>$question_type_array],
           
            ];  
        }
        else
        {
           $selects=[  //selects should have column_name and options
         
                
                ['columns_name'=>'F','options'=>$question_type_array],
           
            ]; 
        }
       


        $this->selects=$selects;
        $this->row_count=100;//number of rows that will have the dropdown
        $this->column_count=9;//number of columns to be auto sized
        $this->question_type = $question_type_id;
    }

    public function collection()
    {
        return collect([]);
    }


    public function headings(): array
    {

        if($this->question_type == 1)
        {

            return [
                'Question',
                'Option 1',
                'Option 2',
                'Option 3',
                'Option 4',
                'Answer',
                'Question Type',
                'Marks',
                'Erp Id'
            ];


        }

        else if($this->question_type == 2)
        {

            return [
                'Question',
                'Option 1',
                'Option 2',
                'Option 3',
                'Option 4',
                'Answer 1', 
                'Answer 2', 
                'Answer 3', 
                'Answer 4',
                'question Type',
                'Marks',
                'Erp Id'

            ];


        }
        else if($this->question_type == 5)
        {

            return [
                'Question',
               
                'Answer 1', 
                'Answer 2', 
                'Answer 3', 
                'Answer 4',
                'Question Type',
                'Marks',
                'Erp Id'
            ];


        }

        else if($this->question_type == 6)
        {

            return [
                'Question',
                'Question Type',
                'Marks',
                'Erp Id'
            ];


        }

        else if($this->question_type == 7)
        {

            return [
                'Question',
                'Answer',
                'Question Type',
                'Marks',
                'Erp Id'
            ];


        }


        else
        {

            return [
                'Question',
               
                'Answer 1', 
                'Answer 2', 
                'Answer 3', 
                'Answer 4', 
                'Question Type',
                'Marks',
                'Erp Id'
            ];

        }
       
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