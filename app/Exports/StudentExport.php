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
use App\ProgramModel;
use App\SectionModel;
use App\AcademicStructModel;
use App\CommonModel;
use DB;
use Auth;

class StudentExport implements FromCollection,WithHeadings,WithEvents
{
    protected  $users;
    protected  $selects;
    protected  $row_count;
    protected  $column_count;
    protected $academic_structure_arr;
    protected $academic_account_array;

    public function __construct($academic_structure_id)
    {

       
     
        $client_id=Auth::user()->client_id;

        /*Start Create Gender array for drop down */
        $gender_arr = DB::table('adm_mst_gender as t1')
        ->select('t1.name')
        ->where('t1.client_id',$client_id)
        ->pluck('name')->toArray();
             
       

        /*Select Program*/

        $this->department_array = DB::table('adm_mst_university_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',$client_id)
        //->where('t1.university_program_id',$program_id)
        ->pluck('name')->toArray();
             
    


        /*Select Tearm*/

        $terms_arr = DB::table('adm_trn_term as t1')
        ->select('t1.term_name as name')
        ->where('t1.client_id',$client_id)
        ->where('t1.is_active','y')
        ->pluck('name')->toArray();


        
   
        
        // Semester //
        $semester = [];
        $semester_result = ProgramModel::getClientProgram();

        foreach($semester_result as $key=>$value)
        {
           $semester[]=$value->name; 
        }

        $this->semester_array = $semester;

        // Section //
        $section = [];
        $section_result = SectionModel::getClientSection();

        //dd($section_result);

        foreach($section_result as $key=>$value)
        {
           $section[]=$value->name; 
        }

        $this->section_array = $section;

        $this->academic_structure_arr = array();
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
            ['columns_name'=>'D','options'=>$gender_arr],
            ['columns_name'=>'H','options'=>'DepartmentList'],
            ['columns_name'=>'I','options'=>$terms_arr],
            ['columns_name'=>'J','options'=>'semester_list'],
            ['columns_name'=>'K','options'=>'SectionList'],
            ['columns_name'=>'M','options'=>'AccountList']
          
        ];

       

        $this->selects=$selects;
        $this->row_count=1000;//number of rows that will have the dropdown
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
            'Date of birth (DD-MM-YYYY)',
            'Program',
            'Admission Term',
            'Semester',
            'Section',
            'Identification Number',
            'Account',
            'Erp Id',
            'Custom Value 1',
            'Custom Value 2'          
        ];
    }


    /**
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $row_count = $this->row_count;
                $column_count = $this->column_count;

                // Add department list to a new sheet and create named range
                $this->addNamedRange($event->sheet->getDelegate(), 'DepartmentList', $this->department_array);

                $this->addNamedRange($event->sheet->getDelegate(), 'semester_list', $this->semester_array);

                $this->addNamedRange($event->sheet->getDelegate(), 'SectionList', $this->section_array);

                $this->addNamedRange($event->sheet->getDelegate(), 'AccountList', $this->academic_structure_arr);

                foreach ($this->selects as $select) {
                    $drop_column = $select['columns_name'];
                    $options = $select['options'];

                    // Set dropdown list for first data row
                    $validation = $event->sheet->getCell("{$drop_column}2")->getDataValidation();
                    $validation->setType(DataValidation::TYPE_LIST);
                    $validation->setErrorStyle(DataValidation::STYLE_INFORMATION);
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

                    // Clone validation to remaining rows
                    for ($i = 3; $i <= $row_count; $i++) {
                        $event->sheet->getCell("{$drop_column}{$i}")->setDataValidation(clone $validation);
                    }
                }

                // Set columns to autosize
                for ($i = 1; $i <= $column_count; $i++) {
                    $column = Coordinate::stringFromColumnIndex($i);
                    $event->sheet->getColumnDimension($column)->setAutoSize(true);
                }

                $dateColumn = 'G'; // Assuming "Date of birth" is in the 7th column
                $event->sheet->getStyle("{$dateColumn}2:{$dateColumn}{$row_count}")->getNumberFormat()->setFormatCode('dd-mm-yyyy');
                $event->sheet->getStyle("{$dateColumn}2:{$dateColumn}{$row_count}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $admissionTermColumn = 'I';
                $event->sheet->getStyle("{$admissionTermColumn}2:{$admissionTermColumn}{$row_count}")->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);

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