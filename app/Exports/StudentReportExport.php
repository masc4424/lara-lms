<?php

namespace App\Exports;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

use App\User;
use Auth;

class StudentReportExport implements FromCollection, WithHeadings
{
  protected $columns;

  public function __construct($columns)
  {
    $this->columns = $columns;
  }
  /**
  * @return \Illuminate\Support\Collection
  */
  public function collection()
  {
    $client_id = Auth::User()->client_id;
    return  User::join('model_has_roles as mhr','mhr.model_id','users.id')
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
                ->where('users.client_id',$client_id)
                ->groupBy('users.id')
                ->get(['users.full_name','users.identification_number']);
  }

  public function headings(): array
  {
      return [
          "Name",
          "Student ID",
      ];
  }
}
