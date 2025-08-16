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


class StudentBulkDataModifyExport implements FromCollection,WithHeadings,WithEvents
{
    protected  $users;
    protected  $selects;

    protected $prefield;
    protected  $row_count;
    protected  $column_count;

    protected $courses_id;

    protected $section_name;



    public function __construct($slug,$term_id = null,$university_program_id,$program_id)
    {
        //dd($academic_struct_id);
        $client_id=Auth::user()->client_id; 

        $users = User::join('model_has_roles as mhr','mhr.model_id','users.id')
                     ->join('roles as r','r.id','mhr.role_id')
                     ->join('adm_tran_program_student as ps',function($join) {
                        $join->on('ps.user_id','users.id')
                             ->where('ps.is_active','y');
                      })
                      ->join('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
                      ->leftJoin('adm_mst_program as p','ps.program_id','p.program_id')
                      ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','ps.academic_struct_id')
                      ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                      ->where('users.is_deleted','n')
                      ->where('users.client_id',Auth::User()->client_id);
                      if($term_id)
                      {
                        $users = $users->where('ps.term_id',$term_id);
                      }

                      if($program_id)
                      {
                        $users = $users->where('ps.program_id',$program_id);
                      }
                      
                      if($university_program_id)
                      {
                        $users = $users->where('up.university_program_id',$university_program_id);
                      }
                      


                      
        $users = $users->select('users.*')
                       ->selectRaw("GROUP_CONCAT(DISTINCT up.name SEPARATOR ',') as account_name")
                       ->selectRaw("GROUP_CONCAT(if(r.system_create='y',r.name,cr.role_name) SEPARATOR ',') as role_name")
                       ->groupBy('users.id')->get();
                

        $this->users=$users;

        $selects=[  //selects should have column_name and options
         
         ['columns_name'=>'K','options'=>array('Yes')],
          
        ];

        $this->selects=$selects;

        //$this->row_count=100;//number of rows that will have the dropdown
        //$this->column_count=8;//number of columns to be auto sized
    }

    public function collection()
    {
        
        $formatted = [];
        foreach ($this->users as $row){
            $formatted[] = [
                $row->id ?? '',
                $row->fname ?? '',
                $row->mname ?? '',
                $row->lname ?? '',
                $row->gender ?? '',
                $row->email ?? '',
                $row->mobile ?? '',
                $row->dob ? date('d-m-Y', strtotime($row->dob)) : '',
                $row->identification_number ?? '',
                $row->erp_id ?? '',
            ];
        }

        return collect($formatted);
    }

    public function headings(): array
    {
        return [
            'User id',
            'First name',
            'Middle name',
            'Last name',
            'Gender',
            'Email',
            'Mobile',
            'Date of birth (DD-MM-YYYY)',
            // 'Program',
            // 'Admission Term',
            // 'Semester',
            // 'Section',
            'Identification Number',
            'Erp Id',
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

                // Format DOB column
                $dateColumn = 'G'; // 7th column
                $event->sheet->getStyle("{$dateColumn}2")
                    ->getNumberFormat()->setFormatCode('dd-mm-yyyy');
                $event->sheet->getStyle("{$dateColumn}2")
                    ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                // ================================
                // Add dropdown to "Delete" column
                // ================================
                $deleteColumn = 'K'; // 11 column
                $startRow = 2;
                $endRow = count($this->users) + 1; // +1 for header row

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