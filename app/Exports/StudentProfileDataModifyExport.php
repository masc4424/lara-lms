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
use App\Models\StudentProfileModel;

use App\ProgramModel;


class StudentProfileDataModifyExport implements FromCollection,WithHeadings,WithEvents
{
    protected  $users;
    protected  $selects;

    protected $prefield;
    protected  $row_count;
    protected  $column_count;

    protected $courses_id;

    protected $section_name;



    public function __construct()
    {
        
        $client_id=Auth::user()->client_id; 

        $user_profile_data = StudentProfileModel::select('adm_sync_student_profile_data.*')->get();
            //    dd($user_profile_data);

        $this->user_profile_data=$user_profile_data;

        $selects=[  //selects should have column_name and options
         
         ['columns_name'=>'BT','options'=>array('Yes')],
          
        ];

        $this->selects=$selects;

        //$this->row_count=100;//number of rows that will have the dropdown
        //$this->column_count=8;//number of columns to be auto sized
    }

    public function collection()
    {
        
        $formatted = [];
        foreach ($this->user_profile_data as $row){
            $formatted[] = [
                $row->class_roll_no ?? '',
                $row->name ?? '',
                $row->enrollment_no ?? '',
                $row->rank ?? '',
                $row->entrance_exam ?? '',
                $row->registration_no ?? '',
                $row->university_roll ?? '',
                $row->lateral_entry ?? '',
                $row->caste_name ?? '',
                $row->pwd ?? '',
                $row->course_name ?? '',
                $row->core_subject_name ?? '',
                $row->semester ?? '',
                $row->mobile ?? '',
                $row->email ?? '',
                $row->class_roll_year ?? '',
                $row->dob ? date('d-m-Y', strtotime($row->dob)) : '',
                $row->fathers_name ?? '',
                $row->fathers_occupation ?? '',
                $row->mothers_name ?? '',
                $row->mothers_occupation ?? '',
                $row->parents_name ?? '',
                $row->parents_mobile ?? '',
                $row->parents_email ?? '',
                $row->family_income ?? '',
                $row->gender ?? '',
                $row->gender_name ?? '',
                $row->nationality_name ?? '',
                $row->aadhar_card_no ?? '',
                $row->religion_name ?? '',
                $row->blood_group ?? '',
                $row->domicle_state_name ?? '',
                $row->perm_address ?? '',
                $row->perm_country_name ?? '',
                $row->perm_state ?? '',
                $row->perm_district ?? '',
                $row->perm_ps ?? '',
                $row->perm_po ?? '',
                $row->perm_pincode ?? '',
                $row->mail_as_permanent ?? '',
                $row->mail_address ?? '',
                $row->mail_country_name ?? '',
                $row->mail_state ?? '',
                $row->mail_district ?? '',
                $row->mail_po ?? '',
                $row->mail_ps ?? '',
                $row->mail_pincode ?? '',
                $row->breakIn_studies ?? '',
                $row->breakIn_studies_reason ?? '',
                $row->makaut_registered ?? '',
                $row->other_university_name ?? '',
                $row->course_type ?? '',
                $row->allotted_branch ?? '',
                $row->allotted_category ?? '',
                $row->is_approved ?? '',
                $row->is_form_submitted ?? '',
                $row->hs_regn_no ?? '',
                $row->application_id_1 ?? '',
                $row->total_marks_ug ?? '',
                $row->total_marks_class_10 ?? '',
                $row->total_marks_class_12 ?? '',
                $row->total_marks_diploma ?? '',
                $row->marks_obtained_ug ?? '',
                $row->marks_obtained_class_10 ?? '',
                $row->marks_obtained_class_12 ?? '',
                $row->marks_obtained_diploma ?? '',
                $row->percentage_ug ?? '',
                $row->percentage_class_10 ?? '',
                $row->percentage_class_12 ?? '',
                $row->percentage_diploma ?? '',
                $row->student_profile_data_id ?? '',                

            ];
        }

        return collect($formatted);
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
            'Percentage Diploma',
            'Student Profile Data Id',
            'Delete',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                // Auto-size columns
                $column_count = 10;
                for ($i = 1; $i <= $column_count; $i++) {
                    $column = Coordinate::stringFromColumnIndex($i);
                    $event->sheet->getColumnDimension($column)->setAutoSize(true);
                }

                // Format DOB column (if needed)
                $dateColumn = 'Q'; // Adjusted: DOB is column 17, which is 'Q'
                $sheet->getStyle("{$dateColumn}2:{$dateColumn}1000")
                ->getNumberFormat()->setFormatCode('dd-mm-yyyy');
                $sheet->getStyle("{$dateColumn}2:{$dateColumn}1000")
                ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                // ================================
                // Add dropdown to "Delete" column
                // ================================
                $deleteColumn = 'BT'; // 72nd column
                $startRow = 2;
                $endRow = count($this->user_profile_data) + 1; // +1 for header row

                for ($row = $startRow; $row <= $endRow; $row++) {
                    $validation = $sheet->getCell("{$deleteColumn}{$row}")->getDataValidation();
                    $validation->setType(DataValidation::TYPE_LIST);
                    $validation->setErrorStyle(DataValidation::STYLE_STOP);
                    $validation->setAllowBlank(true);
                    $validation->setShowInputMessage(true);
                    $validation->setShowErrorMessage(true);
                    $validation->setShowDropDown(true);
                    $validation->setFormula1('"Yes"');
                }
            },
        ];
    }

    
}