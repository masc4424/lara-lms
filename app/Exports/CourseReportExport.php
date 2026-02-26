<?php

namespace App\Exports;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;

use App\Course;
use App\CommonModel;
use Auth;

class CourseReportExport implements FromCollection, WithHeadings, WithCustomCsvSettings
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
      'course_code'                         => 'Course Code',
      'course_title'                        => 'Course Title',
      'course_credits'                      => 'Course Credits',
      'account'                             => 'Account',
      'level_of_study'                      => 'Level of Study',
      'course_type'                         => 'Course Type',
      'template_type'                       => 'Template Type',
      'content_seperation_type'             => 'Content Seperation Type',
      'elective_status'                     => 'Elective(Status)',
      'term'                                => 'Term',
      'program'                             => 'Program',
      'semester'                            => 'Semester',
      'l'                                   => 'L',
      't'                                   => 'T',
      'p'                                   => 'P',
      'content_present'                     => 'Content Present',
      'number_of_section'                   => 'Number of Section',
      'number_of_teacher'                   => 'Number of Teacher',
      'number_of_student'                   => 'Number of Student',
      'number_of_section_without_teachers'  => 'Number of Section without Teachers',
      'number_of_section_without_students'  => 'Number of Section without Students'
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
      "course_code"                         => "courses.course_code",
      "course_title"                        => "REPLACE(courses.title,',',' ') AS course_title",
      "course_credits"                      => "courses.course_credits",
      "account"                             => "ast.name AS account_name",
      "level_of_study"                      => "awrd.name as level_of_study",
      "course_type"                         => "ct.name as course_type",
      "template_type"                       => "cth.name as template_type",
      "content_seperation_type"             => "IF(courses.contain_seperation='y','Common','Unique') as content_seperation_type",
      "elective_status"                     => "IF(courses.is_elective_course='y','Elective','Major/Core') as elective_status",
      "term"                                => "t.term_name",
      "program"                             => "up.name as program_name",
      "semester"                            => "p.name as semester_name",
      "l"                                   => "courses.l",
      "t"                                   => "courses.t",
      "p"                                   => "courses.p",
      "content_present"                     => "CASE WHEN EXISTS (SELECT 1 FROM adm_tran_course_structure_content_session cscs2 JOIN adm_tran_course_structure cs2 ON cs2.course_structure_id = cscs2.course_structure_id WHERE cs2.course_id = courses.id) THEN 'yes' ELSE 'no' END AS content_present",
      "number_of_section"                   => "COUNT(DISTINCT cu.section_id) as number_of_section",
      "number_of_teacher"                   => "COUNT(DISTINCT cu.user_id) as number_of_teacher",
      "number_of_student"                   => "COUNT(DISTINCT cst.user_id) as number_of_student",
      "number_of_section_without_teachers"  => "COUNT(DISTINCT IF(cu.user_id IS NULL,cu.course_user_id,NULL)) number_of_section_without_teachers",
      "number_of_section_without_students"  => "COUNT(DISTINCT IF(cst.course_student_id IS NULL,cu.course_user_id,NULL)) AS number_of_section_without_students"
    ];
    // Filter the SQL columns based on selected columns
    $queryColumns = array_intersect_key($availableColumns, array_flip($this->columns));

    // Build the SQL query dynamically
    $selectedColumns = implode(", ", $queryColumns);

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    return    Course::join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                    ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                    ->join('adm_tran_academic_struct as ast', 'ast.academic_struct_id', '=', 'up.academic_struct_id')
                    ->join('adm_tran_course_template_header as cth', 'cth.course_template_header_id', '=', 'courses.course_template_header_id')
                    ->join('adm_trn_term as t', 't.term_id', '=', 'courses.term_id')
                    ->join('adm_mst_program as p', 'p.program_id', '=', 'courses.program_id')
                    ->leftJoin('adm_mst_award as awrd', 'awrd.award_id', '=', 'courses.award_id')
                    ->leftJoin('adm_mst_course_type as ct', 'ct.course_type_id', '=', 'courses.course_type_id')
                    ->leftJoin('adm_trn_course_user as cu', function ($join) {
                        $join->on('cu.course_id', '=', 'courses.id')
                            ->on('cu.term_id', '=', 'courses.term_id');
                    })
                    ->leftJoin('adm_tran_course_student as cst', function ($join) {
                        $join->on('cst.course_id', '=', 'cu.course_id')
                            ->on('cst.term_id', '=', 'cu.term_id')
                            ->on('cst.section_id', '=', 'cu.section_id');
                    })
                    ->where('courses.client_id', '=' , Auth::User()->client_id)
                    // Apply condition if 'Name' filter is provided
                    ->when($request->name, function($q) use ($request) {
                      $q->where('courses.title','like','%'.$request->name.'%');
                    })
                    // Apply condition if 'Course Code' filter is provided
                    ->when($request->course_code, function($q) use ($request) {
                      $q->where('courses.course_code','like','%'.$request->course_code.'%');
                    })
                    // Apply condition if 'Term' filter is provided
                    ->when($request->term_id, function($q) use ($request) {
                      $q->where('courses.term_id',$request->term_id);
                    })
                    // Apply condition if 'Program' filter is provided
                    ->when($request->university_program_id, function($q) use ($request) {
                      $q->where('up.university_program_id',$request->university_program_id);
                    })
                    // Apply condition if 'Semester' filter is provided
                    ->when($request->program_id, function($q) use ($request) {
                      $q->where('courses.program_id',$request->program_id);
                    })
                    // Apply condition if 'Account' filter is provided
                    ->when($parentChildAccount, function($q) use ($parentChildAccount) {
                      $q->whereIn('up.academic_struct_id',$parentChildAccount);
                    })
                    ->groupBy('courses.id')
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
