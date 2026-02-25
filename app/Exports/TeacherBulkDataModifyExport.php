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


class TeacherBulkDataModifyExport implements FromCollection,WithHeadings,WithEvents
{
    protected  $users;
    protected  $selects;

    protected $prefield;
    protected  $row_count;
    protected  $column_count;

    protected $courses_id;

    protected $section_name;



    public function __construct($academic_struct_id)
    {
        //dd($academic_struct_id);
        $client_id=Auth::user()->client_id; 

        $users = User::join('model_has_roles as mhr','mhr.model_id','users.id')
                ->join('roles as r',function($join){
                $join->on('r.id','mhr.role_id')
                ->where('is_teacher_spacific','y');
                })
                ->join('adm_trn_academic_structure_user_role as asur',function($join){
                $join->on('asur.user_id','users.id')
                ->on('r.id','asur.role_id');
                })
                ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                ->leftJoin('adm_mst_gender as g','g.gender_id','users.gender_id')
                ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
                ->where('users.client_id',Auth::User()->client_id)
                ->where('users.is_deleted','n')
                ->where('users.client_id',Auth::User()->client_id)
                ->where('users.user_type','!=','c')
                ->where(function($con){
                  $con->where('users.suppot_user_type','<>','c')
                  ->orWhereNull('users.suppot_user_type');
                });
                $users = $users->where('asur.academic_struct_id',$academic_struct_id);
                $users =$users->orderBy('users.fname');
                $users =$users->groupBy('users.id')
                ->select('users.*')
                ->selectRaw("ast.name as account_name")
                ->selectRaw("g.name as gender_name")
                ->selectRaw("GROUP_CONCAT(cr.role_name SEPARATOR ', ') as role_name")->get();
                

        $this->users=$users;

        $selects=[  //selects should have column_name and options
         
            ['columns_name'=>'M','options'=>array('Yes')],
          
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
                $row->gender_name ?? '',
                $row->email ?? '',
                $row->mobile ?? '',
                $row->dob ? date('d-m-Y', strtotime($row->dob)) : '',
                $row->role_name ?? '',
                $row->employee_id ?? '',
                $row->account_name ?? '',
                $row->erp_id ?? '',
            ];
        }

        return collect($formatted);
    }

    public function headings(): array
    {
        return [
            'User Id',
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
                $deleteColumn = 'M'; // 13 column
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