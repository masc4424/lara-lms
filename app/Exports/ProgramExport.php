<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use App\AwardModel;
use App\DegreeTypeModel;

use App\RoleModel;
use App\AcademicStructModel;
use DB;
use Auth;
use App\CommonModel;

class ProgramExport implements FromCollection,WithHeadings,WithEvents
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


        $award = AwardModel::getAwardList($client_id);

        if(!empty($award))
        {
            foreach($award as $value)
            { 
               $award_arr[]=$value->name;
            }
        }

        $degree_types = DegreeTypeModel::where('client_id',$client_id)->where('is_active','y')->get();

        if(!empty($degree_types))
        {
            foreach($degree_types as $value)
            { 
               $degree_types_arr[]=$value->name;
            }
        }


        /*Get semester*/
        /*Start Create Gender array for drop down */
        $semester_details = DB::table('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',$client_id)
        ->get();

        if(!empty($semester_details))
        {
            foreach($semester_details as $value)
            { 
               $semester_details_arr[]=$value->name;
            }
        }


        /*get Department*/
        $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

         $department = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']); 
         if(!empty($childAccount))
        {
          $department = $department->whereIn('academic_struct_id',$childAccount);
        }        
        $department = $department->get(['academic_type_id','name as department_name', 'code','academic_struct_id as department_id']);
        
         $department_array = array();
         if(!empty($department))
         {
            foreach($department as $value)
            {
                $department_array[]=$value->department_name;
            }
         }
        

        $selects=[ 
            ['columns_name'=>'C','options'=>$award_arr],
            ['columns_name'=>'D','options'=>$degree_types_arr],
            ['columns_name'=>'F','options'=>$semester_details_arr],
            ['columns_name'=>'A','options'=>$department_array]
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

            'Department',

            'Program Name',
            'Level Of Study',
            'Degree Type',
            'Code',
            'Duration',
            'Description',
            
           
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