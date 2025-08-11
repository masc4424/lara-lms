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
use App\AcademicStructModel;
use DB;
use Auth;

class UserExport implements FromCollection,WithHeadings,WithEvents
{
    protected  $users;
    protected  $selects;
    protected  $row_count;
    protected  $column_count;
    protected $academic_structure_arr;

    public function __construct($role)
    {
        $this->academic_structure_arr = array();

        
     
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
     

        /*$selects=[  //selects should have column_name and options
            ['columns_name'=>'D','options'=>$gender_arr],
            ['columns_name'=>'I','options'=>$status],
        ];*/
        //$role=['admin'];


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
            ['columns_name'=>'H','options'=>$role],
            ['columns_name'=>'J','options'=>'DepartmentList'],
        ];

        $this->selects=$selects;
        $this->row_count=100;//number of rows that will have the dropdown
        $this->column_count=8;//number of columns to be auto sized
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
            'Role',
            'Employee id',
            'Account',
            'Erp Id'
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
                $this->addNamedRange($event->sheet->getDelegate(), 'DepartmentList', $this->academic_structure_arr);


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
                    //$validation->setFormula1(sprintf('"%s"',implode(',',$options)));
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

                $dateColumn = 'G'; // Assuming "Date of birth" is in the 7th column
                $event->sheet->getStyle("{$dateColumn}2:{$dateColumn}{$row_count}")->getNumberFormat()->setFormatCode('dd-mm-yyyy');
                $event->sheet->getStyle("{$dateColumn}2:{$dateColumn}{$row_count}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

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