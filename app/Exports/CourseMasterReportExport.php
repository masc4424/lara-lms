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
      'course_code'     => 'Code',
      'course_title'    => 'Title',
      'course_type'     => 'Course Type',
      'course_credits'  => 'Credits',
      'account'         => 'Account',
      'l'               => 'L',
      't'               => 'T',
      'p'               => 'P',
      'elective'        => 'Elective',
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
      "course_code"     => "adm_mst_courses.course_code",
      "course_title"    => "REPLACE(adm_mst_courses.course_name,',',' ') AS course_title",
      "course_type"     => "ct.name as course_type",
      "course_credits"  => "adm_mst_courses.course_credits",
      "account"         => "ast.name AS account_name",
      "l"               => "adm_mst_courses.l",
      "t"               => "adm_mst_courses.t",
      "p"               => "adm_mst_courses.p",
      "elective"        => "IF(adm_mst_courses.is_elective_course = 'y','Yes','No') AS elective",
      "number_of_co"    => "COUNT(co.co_id) AS number_of_co"
    ];
    // Filter the SQL columns based on selected columns
    $queryColumns = array_intersect_key($availableColumns, array_flip($this->columns));

    // Build the SQL query dynamically
    $selectedColumns = implode(", ", $queryColumns);

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    return  MstCourse::leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','adm_mst_courses.academic_struct_id')
                    ->leftJoin('adm_mst_co as co','co.mst_courses_id','adm_mst_courses.mst_courses_id')
                    ->leftJoin('adm_mst_course_type as ct','ct.course_type_id','adm_mst_courses.course_type_id')
                    ->where('adm_mst_courses.client_id', '=' , Auth::User()->client_id)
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
                    ->groupBy('adm_mst_courses.mst_courses_id')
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
