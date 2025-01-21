<?php

namespace App\Exports;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;

use App\MstCourse;
use App\CommonModel;
use Auth;

class CourseMasterReportExport implements FromCollection, WithHeadings, WithCustomCsvSettings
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
      'course_title'    => 'Course Title',
      'course_code'     => 'Course Code',
      'course_credits'  => 'Course Credits',
      'account'         => 'Account',
      'l'               => 'L',
      't'               => 'T',
      'p'               => 'P',
      'is_elective'     => 'Elective',
      'number_of_co'    => 'Number of COs'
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
      "identification_number" => "users.employee_id",
      "email" => "users.email",
      "dob" => "DATE_FORMAT(users.dob, '%d-%m-%Y') as dob",
      "mobile" => "users.mobile",
      "account" => "GROUP_CONCAT(DISTINCT ast.name SEPARATOR '|') AS account_name",
      "roles" => "GROUP_CONCAT(if(r.system_create='y',r.name,cr.role_name) SEPARATOR ',') as role_name",
      "verification_status" => "IF(users.verified = 1,'Verified','Unverified') AS verification_status",
      "profile_status" => "IF(users.status = 1, 'Active', 'Inactive') AS profile_status"
    ];
    // Filter the SQL columns based on selected columns
    $queryColumns = array_intersect_key($availableColumns, array_flip($this->columns));

    // Build the SQL query dynamically
    $selectedColumns = implode(", ", $queryColumns);

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    return  MstCourse::where('adm_mst_courses.client_id', '=' , Auth::User()->client_id)
                    ->where('adm_mst_courses.is_deleted', '!=', 'y')
                    // Apply condition if 'Name' filter is provided
                    ->when($request->name, function($q) use ($request) {
                      $q->where('adm_mst_courses.title','like','%'.$request->name.'%');
                    })
                    // Apply condition if 'Course Code' filter is provided
                    ->when($request->course_code, function($q) use ($request) {
                      $q->where('adm_mst_courses.course_code','like','%'.$request->course_code.'%');
                    })
                    // Apply condition if 'Course Type' filter is provided
                    ->when($request->course_type, function($q) use ($request) {
                      $q->where('adm_mst_courses.is_elective_course','like','%'.$request->course_type.'%');
                    })
                    // Apply condition if 'Account' filter is provided
                    ->when($parentChildAccount, function($q) use ($parentChildAccount) {
                      $q->whereIn('adm_mst_courses.academic_struct_id',$parentChildAccount);
                    })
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
