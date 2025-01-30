<?php

namespace App\Exports;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;

use App\User;
use App\CommonModel;
use Auth;

class StudentReportExport implements FromCollection, WithHeadings, WithCustomCsvSettings
{
  protected $inputs;
  protected $columns;
  protected $mapping;

  public function __construct($request)
  {
    $this->columns = $request->columns;
    $this->inputs = $request;
    // Define the mapping of column names to display names
    $this->mapping = [
      "user_name" => "Name",
      "identification_number" => "Student ID",
      "email" => "Email",
      "dob" => "Date of Birth (DD-MM-YYYY)",
      "mobile" => "Mobile Number",
      "department" => "Department",
      "program" => "Program",
      "term" => "Term",
      "semester" => "Semester",
      "verification_status" => "Verification Status",
      "profile_status" => "Profile Status"
    ];
  }
  /**
  * @return \Illuminate\Support\Collection
  */
  public function collection()
  {
    $request = $this->inputs;
    $client_id = Auth::User()->client_id;
    // Define the SQL for each column
    $availableColumns = [
      "user_name" => "CONCAT(users.fname, ' ', COALESCE(users.mname, ''), ' ', users.lname) AS user_name",
      "identification_number" => "users.identification_number",
      "email" => "users.email",
      "dob" => "DATE_FORMAT(users.dob, '%d-%m-%Y') as dob",
      "mobile" => "users.mobile",
      "department" => "GROUP_CONCAT(DISTINCT REPLACE(ast.name,',',' ') SEPARATOR '|') AS department_name",
      "program" => "GROUP_CONCAT(DISTINCT REPLACE(up.name,',',' ') SEPARATOR '|') AS program_name",
      "term" => "t.term_name",
      "semester" => "GROUP_CONCAT(DISTINCT REPLACE(p.name,',',' ') SEPARATOR '|') AS semester_name",
      "verification_status" => "IF(users.verified = 1,'Verified','Unverified') AS verification_status",
      "profile_status" => "IF(users.status = 1, 'Active', 'Inactive') AS profile_status"
    ];
    // Filter the SQL columns based on selected columns
    $queryColumns = array_intersect_key($availableColumns, array_flip($this->columns));

    // Build the SQL query dynamically
    $selectedColumns = implode(", ", $queryColumns);

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    return  User::join('model_has_roles as mhr','mhr.model_id','users.id')
                ->join('roles as r','r.id','mhr.role_id')
                ->join('adm_tran_program_student as ps',function($join) {
                  $join->on('ps.user_id','users.id')
                        ->where('ps.is_active','y');
                })
                ->join('adm_trn_term as t','t.term_id','ps.term_id')
                ->join('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
                ->leftJoin('adm_mst_program as p','ps.program_id','p.program_id')
                ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','ps.academic_struct_id')
                ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                ->where('users.is_deleted','n')
                ->where('users.client_id',$client_id)
                // Apply condition if 'Term' filter is provided
                ->when($request->term_id, function($q) use ($request) {
                  $q->where('ps.term_id', $request->term_id);
                })
                // Apply condition if 'Program' filter is provided
                ->when($request->university_program_id, function($q) use ($request) {
                  $q->where('up.university_program_id', $request->university_program_id);
                })
                // Apply condition if 'Semester' filter is provided
                ->when($request->program_id, function($q) use ($request) {
                  $q->where('ps.program_id', $request->program_id);
                })
                // Apply condition if 'Email' filter is provided
                ->when($request->email, function($q) use ($request) {
                  $q->where('users.email','like','%'.$request->email.'%');
                })
                // Apply condition if 'Mobile' filter is provided
                ->when($request->mobile_no, function($q) use ($request) {
                  $q->where('users.mobile','like','%'.$request->mobile_no.'%');
                })
                // Apply condition if 'Role' filter is provided
                ->when($request->role, function($q) use ($request) {
                  $q->where('r.id',$request->role);
                })
                // Apply condition if 'verified' filter is 1/0
                ->when($request->filled('verified') && in_array($request->verified, [0, 1]), function ($q) use ($request) {
                  $q->where('users.verified', $request->verified);
                })
                // Apply condition if 'status' filter is 1/0
                ->when($request->filled('status') && in_array($request->status, [0, 1]), function ($q) use ($request) {
                  $q->where('users.status', $request->status);
                })
                // Apply condition if 'Account' filter is provided
                ->when($parentChildAccount, function($q) use ($parentChildAccount) {
                  $q->whereIn('up.academic_struct_id',$parentChildAccount);
                })
                ->groupBy('users.id')
                ->selectRaw($selectedColumns)
                ->get();
  }

  public function headings(): array
  {
    // Map the column keys to their display names
    return array_values(array_intersect_key($this->mapping, array_flip($this->columns)));
  }

  public function getCsvSettings(): array
  {
    return [
        'enclosure' => '', // No quotes
    ];
  }
}
