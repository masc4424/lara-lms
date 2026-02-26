<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

use App\RoleModel;
use App\CourseTypeModel;
use App\AwardModel;
use App\AcademicStructModel;
use App\CommonModel;
use DB;
use Auth;

class courseMasterExport implements FromCollection,WithHeadings,WithEvents
{
    protected  $users;
    protected  $selects;
    protected  $row_count;
    protected  $column_count;
    protected $department_array;
    protected $academic_structure_arr;
    protected  $course_type_arr;

    public function __construct($program_id)
    {
     
        $client_id=Auth::user()->client_id;

        /*Start Create Gender array for drop down */
        /*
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
    */
  
        $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

        $department = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']);

        if(!empty($childAccount))
        {
        $department = $department->whereIn('academic_struct_id',$childAccount);
        }

        $this->department_array = $department->pluck('name')->toArray();

        $award_arr = array();
        $course_type_arr = array();
        $course_template_arr = array();
        $this->academic_structure_arr = array();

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

        $award = AwardModel::getAwardList($client_id);
        if(!empty($award))
        {
            foreach($award as $value)
            { 
               $award_arr[]=$value->name;
            }
        }

        $course_type_list = CourseTypeModel::where('client_id',$client_id)->where('is_active','y')->get();
        if(!empty($course_type_list))
        {
            foreach($course_type_list as $value)
            { 
               $course_type_arr[]=$value->name;
            }
        }
        $this->course_type_arr = $course_type_arr;
        
        $academic_structure = AcademicStructModel::get_acccount_structure();
        $academic_structure_arr__ = array();
        
        if(!empty($academic_structure))
        {
            foreach($academic_structure as $value)
            { 
               $academic_structure_arr__[]=$value->name;
            }
        }

        $this->academic_structure_arr = $academic_structure_arr__;

        $selects=[  //selects should have column_name and options
         //   ['columns_name'=>'D','options'=>$academic_struct_arr],
         //   ['columns_name'=>'E','options'=>$academic_label_arr],
            ['columns_name'=>'D','options'=>$course_template_arr],
            ['columns_name'=>'E','options'=>$award_arr],
            ['columns_name'=>'F','options'=>'CourseTypeList'],
            ['columns_name'=>'G','options'=>array('Yes','No')],
            ['columns_name'=>'K','options'=>'AccountList'],
            ['columns_name'=>'L','options'=>'DepartmentList'],
          
        ];


        $this->selects=$selects;
        $this->row_count=400;//number of rows that will have the dropdown
        $this->column_count=90;//number of columns to be auto sized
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
            'Template',
            'Level Of Study',
            'Course Type',
            'Is Elective Course',
            // 'Theory Marks',
            // 'Practical Marks',
            // 'Viva Marks',
            // 'Internal Marks',
            'L',
            'T',
            'P',
            'Account',
            'Department',
            'Erp Id', 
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

                // Add department list to a new sheet and create named range
                $this->addNamedRange($event->sheet->getDelegate(), 'AccountList', $this->academic_structure_arr);

                $this->addNamedRange($event->sheet->getDelegate(), 'DepartmentList', $this->department_array);

                $this->addNamedRange($event->sheet->getDelegate(), 'CourseTypeList', $this->course_type_arr);

                foreach ($this->selects as $select){
                    $drop_column = $select['columns_name'];
                    $options = $select['options'];
                    //dd($options);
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
                    if (is_array($options)) {
                        $validation->setFormula1(sprintf('"%s"', implode(',', $options)));
                    } else {
                        $validation->setFormula1(sprintf('=%s', $options)); // Using named range
                    }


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


    private function addNamedRange(Worksheet $worksheet, $name, $data)
    {

        
        $spreadsheet = $worksheet->getParent();
        $newSheet = $spreadsheet->createSheet();
        $newSheet->setTitle('DataLists');

        // Add data to the new sheet
        foreach ($data as $index => $item) {
            $newSheet->setCellValue('A' . ($index + 1), $item);
        }

        // Define the named range
        $spreadsheet->addNamedRange(
            new \PhpOffice\PhpSpreadsheet\NamedRange(
                $name,
                $newSheet,
                '$A$1:$A$' . count($data)
            )
        );
    }

}