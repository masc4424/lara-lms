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
use App\UniversityProgramModel;
use App\MstCourse;


class CourseMasterBulkDataModifyExport implements FromCollection,WithHeadings,WithEvents
{
    protected  $users;
    protected  $selects;

    protected $prefield;
    protected  $row_count;
    protected  $column_count;

    protected $courses_id;

    protected $section_name;



    public function __construct($slug)
    {
        //dd($academic_struct_id);
        $client_id=Auth::user()->client_id; 

        $courses = MstCourse::join('adm_tran_academic_struct as atas','atas.academic_struct_id','adm_mst_courses.academic_struct_id')->where('adm_mst_courses.client_id', '=' , Auth::User()->client_id)
            ->leftJoin('adm_mst_award as ama', 'ama.award_id', 'adm_mst_courses.award_id')
            ->leftJoin('adm_mst_course_type as ct', 'ct.course_type_id', 'adm_mst_courses.course_type_id')
            ->leftJoin('adm_tran_academic_struct as atas_','atas_.academic_struct_id','adm_mst_courses.department_id')->where('adm_mst_courses.client_id', '=' , Auth::User()->client_id)

            ->leftJoin('adm_tran_course_template_header as cth', 'cth.course_template_header_id', 'adm_mst_courses.course_template_header_id')
            ->where('adm_mst_courses.is_deleted', '!=', 'y');

        $courses = $courses->select(['adm_mst_courses.*','atas.name as account_name', 'ama.name as level_of_study', 'ct.name as course_type_name', 'cth.name as course_temp_name','atas_.name as department_name']);

        $courses = $courses->get();
        $this->courses=$courses;


        $selects=[  //selects should have column_name and options
         
         ['columns_name'=>'O','options'=>array('Yes')],
          
        ];

        $this->selects=$selects;

        // dd($courses);

        $this->row_count = $courses->count() + 1;//number of rows that will have the dropdown
        //$this->column_count=8;//number of columns to be auto sized
    }

    public function collection()
    {
        
        $formatted = [];
        foreach ($this->courses as $row){
            $formatted[] = [                
                $row->title ?? '',
                $row->course_code ?? '',
                $row->course_credits ?? '',
                $row->course_temp_name ?? '',
                $row->level_of_study ?? '',
                $row->course_type_name ?? '',
                $row->is_elective_course ?? '',
                $row->l ?? '',
                $row->p ?? '',
                $row->t ?? '',
                $row->account_name ?? '',
                $row->department_name ?? '',
                $row->erp_id ?? '',
                $row->mst_courses_id ?? '',
            ];
        }

        return collect($formatted);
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
            'L',
            'T',
            'P',
            'Account',
            'Department',
            'erp_id',
            'Course Master Id',
            'Delete',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $row_count = $this->row_count;
                //$column_count = 15; // total columns A to O

                $sheet = $event->sheet->getDelegate();

                // Auto-size columns
                $column_count = 15;
                for ($i = 1; $i <= $column_count; $i++) {
                    $column = Coordinate::stringFromColumnIndex($i);
                    $event->sheet->getColumnDimension($column)->setAutoSize(true);
                }

                // Format DOB column
                $dateColumn = 'G'; // 7th column
                $event->sheet->getStyle("{$dateColumn}2")
                    ->getNumberFormat()->setFormatCode('dd-mm-yyyy');
                $event->sheet->getStyle("{$dateColumn}2")
                    ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);



                // Start field protection //
        /*        $event->sheet->getStyle("A2:O{$row_count}")
                ->getProtection()
                ->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);


                $event->sheet->getStyle("D2:D{$row_count}")
                ->getProtection()
                ->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_PROTECTED);

                // Add color fill
                $event->sheet->getStyle("D2:D{$row_count}")
                    ->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setRGB('D9D9D9'); // Light Gray

                $event->sheet->getStyle("E2:E{$row_count}")
                ->getProtection()
                ->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_PROTECTED);

                // Add color fill
                $event->sheet->getStyle("E2:E{$row_count}")
                    ->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setRGB('D9D9D9'); // Light Gray

                $sheet->getProtection()->setSheet(true);*/
                // End field protection //



                // ================================
                // Add dropdown to "Delete" column
                // ================================
                $deleteColumn = 'O'; // 15 column
                $startRow = 2;
                $endRow = count($this->courses) + 1; // +1 for header row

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