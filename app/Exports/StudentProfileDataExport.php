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
use DB;
use Auth;

class StudentProfileDataExport implements FromCollection,WithHeadings,WithEvents
{
    protected  $users;
    protected  $selects;
    protected  $row_count;
    protected  $column_count;

    public function __construct($program_id)
    {
        $client_id=Auth::user()->client_id;

        
        // $selects=[  //selects should have column_name and options
        //     ['columns_name'=>'D','options'=>$gender_arr],
        //     ['columns_name'=>'H','options'=>'DepartmentList'],
        //     ['columns_name'=>'I','options'=>$terms_arr],
        //     ['columns_name'=>'J','options'=>'semester_list'],

        //     ['columns_name'=>'K','options'=>'SectionList']
        //     //['columns_name'=>'K','options'=>$section]
          
        // ];

        $selects=[  //selects should have column_name and options
         
         
          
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
            'ClassRollNo',
            'Name',
            'EnrollmentNo',
            'Rank',
            'EntranceExam',
            'Registration No',          
            'University Roll',
            'LateralEntry',
            'CasteName',
            'PWD',
            'CourseName',
            'CoreSubjectName',
            'Semester',
            'Mobile',
            'Email',
            'ClassRollYear',
            'DOB',
            'FathersName',
            'FathersOccupation',
            'MothersName',
            'MothersOccupation',
            'ParentsName',
            'ParentsMobile',
            'ParentsEmail',
            'FamilyIncome',
            'Gender',
            'GenderName',
            'NationalityName',
            'AadharCardNo',
            'ReligionName',
            'BloodGroup',
            'DomicleStateName',
            'PermAddress',
            'PermCountryName',
            'PermState',
            'PermDistrict',
            'PermPS',
            'PermPO',
            'PermPincode',
            'MailAsPermanent',
            'MailAddress',
            'MailCountryName',
            'MailState',
            'MailDistrict',
            'MailPO',
            'MailPS',
            'MailPincode',
            'BreakInStudies',
            'BreakInStudiesReason',
            'MakautRegistered',
            'RegistratioNo',
            'OtherUniversityName',
            'CourseType',
            'AllottedBranch',
            'AllottedCategory',
            'IsApproved',
            'IsFormSubmitted',
            'HSRegnNo',
            'ApplicationID1',
            'Total Marks UG',
            'Total Marks Class 10',
            'Total Marks Class 12',
            'Total Marks Diploma',
            'Marks Obtained UG',
            'Marks Obtained Class 10',
            'Marks Obtained Class 12',
            'Marks Obtained Diploma',
            'Percentage UG',
            'Percentage Class 10',
            'Percentage Class 12',
            'Percentage Diploma'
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