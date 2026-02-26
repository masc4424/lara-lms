<?php

namespace App\Exports;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use DB;
use App\UniversityProgramModel;
use App\CommonModel;
use Auth;

class ProgramReportExport implements FromCollection, WithHeadings, WithCustomCsvSettings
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
      'program_id'      => 'Program ID',
      'program_title'   => 'Program Title',
      'level_of_study'  => 'Level of Study',
      'degree_type'     => 'Degree Type',
      'duration'        => 'Duration',
      'department'      => 'Department',
      'department_code' => 'Department Code',
      'school'          => 'School',
      'school_code'     => 'School Code',
      'status'          => 'Status'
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
      "program_id"      => "adm_mst_university_program.code AS program_id",
      "program_title"   => "REPLACE(adm_mst_university_program.name,',',' ') AS program_title",
      "level_of_study"  => "awrd.name AS level_of_study",
      "degree_type"     => "dt.name AS degree_type",
      "duration"        => "adm_mst_university_program.duration AS duration",
      "department"      => "ast.name AS department_name",
      "department_code" => "ast.code AS department_code",
      "school"          => "t1.name as school_name",
      "school_code"     => "t1.code as school_code",
      "status"          => "IF(adm_mst_university_program.is_active='y','Active','Inactive') as status"
    ];
    // Filter the SQL columns based on selected columns
    $queryColumns = array_intersect_key($availableColumns, array_flip($this->columns));

    // Build the SQL query dynamically
    $selectedColumns = implode(", ", $queryColumns);

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    return  UniversityProgramModel::leftJoin('adm_tran_academic_struct as ast', function ($join) {
                                        $join->on('ast.academic_struct_id', '=', 'adm_mst_university_program.academic_struct_id')
                                            ->where('ast.academic_type_id', '=', 2);
                                    })
                                    ->leftJoin(DB::raw("
                                        (WITH RECURSIVE ParentHierarchy AS (
                                            SELECT academic_struct_id, parent_academic_struct_id, academic_struct_id as org_academic_struct_id,
                                                  academic_type_id, name, code
                                            FROM adm_tran_academic_struct
                                            UNION ALL
                                            SELECT t.academic_struct_id, t.parent_academic_struct_id,
                                                  ph.academic_struct_id as org_academic_struct_id,
                                                  t.academic_type_id, t.name, t.code
                                            FROM adm_tran_academic_struct as t
                                            INNER JOIN ParentHierarchy ph ON ph.parent_academic_struct_id = t.academic_struct_id
                                        )
                                        SELECT org_academic_struct_id, academic_struct_id, academic_type_id, name, code
                                        FROM ParentHierarchy WHERE academic_type_id = 1
                                        ) as t1
                                    "), 't1.org_academic_struct_id', '=', 'adm_mst_university_program.academic_struct_id')
                                    ->leftJoin('adm_mst_degree_type as dt', 'dt.degree_type_id', '=', 'adm_mst_university_program.degree_type_id')
                                    ->leftJoin('adm_mst_award as awrd', 'awrd.award_id', '=', 'adm_mst_university_program.award_id')
                                    ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id)
                                    // Apply condition if 'Name' filter is provided
                                    ->when($request->name, function($q) use ($request) {
                                      $q->where('adm_mst_university_program.name','like','%'.$request->name.'%');
                                    })
                                    // Apply condition if 'status' filter is 1/0
                                    ->when($request->status, function($q) use ($request) {
                                      $q->where('adm_mst_university_program.is_active', $request->status);
                                    })
                                    // Apply condition if 'Account' filter is provided
                                    ->when($parentChildAccount, function($q) use ($parentChildAccount) {
                                      $q->whereIn('adm_mst_university_program.academic_struct_id',$parentChildAccount);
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
