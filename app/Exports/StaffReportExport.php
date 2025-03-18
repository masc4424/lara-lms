<?php

namespace App\Exports;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;

use App\User;
use App\CommonModel;
use Auth;

class StaffReportExport implements FromCollection, WithHeadings, WithCustomCsvSettings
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
      "user_name"             => "Name",
      "identification_number" => "Employee ID",
      "email"                 => "Email",
      "dob"                   => "Date of Birth (DD-MM-YYYY)",
      "mobile"                => "Mobile Number",
      "account"               => "Account",
      "roles"                 => "Roles",
      "verification_status"   => "Verification Status",
      "profile_status"        => "Profile Status"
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
      "account" => "GROUP_CONCAT(DISTINCT REPLACE(ast.name,',',' ') SEPARATOR '|') AS account_name",
      "roles" => "GROUP_CONCAT(if(r.system_create='y',r.name,cr.role_name) SEPARATOR ',') as role_name",
      "verification_status" => "IF(users.verified = 1,'Verified','Unverified') AS verification_status",
      "profile_status" => "IF(users.status = 1, 'Active', 'Inactive') AS profile_status"
    ];
    // Filter the SQL columns based on selected columns
    $queryColumns = array_intersect_key($availableColumns, array_flip($this->columns));

    // Build the SQL query dynamically
    $selectedColumns = implode(", ", $queryColumns);

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    return  User::join('model_has_roles as mhr','mhr.model_id','users.id')
                ->join('roles as r',function($join){
                  $join->on('r.id','mhr.role_id')
                      ->where('is_teacher_spacific','!=','y')
                      ->where('student_specific','!=','y');
                })
                ->join('adm_trn_academic_structure_user_role as asur',function($join){
                  $join->on('asur.user_id','users.id')
                      ->on('r.id','asur.role_id');
                })
                ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','asur.academic_struct_id')
                ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                ->where('users.user_type','!=','c')
                ->where('users.client_id',Auth::User()->client_id)
                ->where('users.is_deleted','n')
                ->where(function($con){
                  $con->where('users.suppot_user_type','<>','c')
                  ->orWhereNull('users.suppot_user_type');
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
                  $q->whereIn('asur.academic_struct_id',$parentChildAccount);
                })
                ->orderBy('users.fname')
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
