<?php


namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\UniversityProgramModel;
use App\CommonModel;
use Auth;
use App\ProgramModel;
use App\Terms;
use App\User;
use App\ProgramStudentModel;
use App\Models\MarksheetCourseStudent;
use DataTables;
use DB;
use App\Helpers\ImageHelper;
use App\Models\MarksheetHeader;
use App\Models\MarksheetStudent;
use App\Models\ActiveCourseStudentGrade;
use App\Models\ResultFormateMarksDivision;

class MarksheetController extends Controller
{
	public function index(Request $request)
	{
		$userId = auth()->id();

		$marksheets = MarksheetCourseStudent::from('adm_tran_marksheet_course_student as mcs')
			->join('adm_tran_course_student_grade as acsg', 'acsg.student_id', '=', 'mcs.student_id')
			->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'acsg.university_program_id')
			->join('adm_trn_term as t', 't.term_id', '=', 'acsg.term_id')
			->join('adm_mst_program as p', 'p.program_id', '=', 'acsg.program_id')
			->select(
					'mcs.student_id',
					'acsg.term_id',
					'mcs.university_program_id',
					'mcs.program_id',
					DB::raw("CONCAT(up.name, ' (', up.code, ')') AS university_program_name"),
					't.term_name',
					'p.name as program_name',
					DB::raw('COUNT(mcs.marksheet_course_student_id) as marksheet_count')
			)
			->where('mcs.student_id', $userId)
			->where('mcs.marksheet_type', 'f')
			->groupBy(
					'mcs.student_id',
					'acsg.term_id',
					'mcs.university_program_id',
					'mcs.program_id',
					'up.name',
					'up.code',
					't.term_name',
					'p.name'
			)
			->get()
			->map(function ($item) {
					$item->status = $item->marksheet_count > 0 ? 'Generated' : 'Not Generated';
					return $item;
			});

		$this->data['marksheets'] = $marksheets;

		$this->data['groupedMarksheets'] = $marksheets->groupBy('university_program_id');

		return view(view_student . '.marksheet.index', $this->data);
	}

	public function view(Request $request, $student_id)
	{
		$marksheets = MarksheetCourseStudent::join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'adm_tran_marksheet_course_student.mst_course_id')
			->join('adm_tran_course_student_grade as csg', function($join) {
            $join->on('adm_tran_marksheet_course_student.university_program_id', '=', 'csg.university_program_id')
                 ->on('adm_tran_marksheet_course_student.program_id', '=', 'csg.program_id')
                 ->on('adm_tran_marksheet_course_student.mst_course_id', '=', 'csg.mst_course_id')
								 ->on('adm_tran_marksheet_course_student.student_id', '=', 'csg.student_id')
								 ->where('csg.is_publish', 'y')
        					->where('csg.process_status', 'f');
      })
			->where('csg.student_id', $student_id)
			->select(
					'mc.name as course_name',
					'mc.course_code as course_code',
					'mc.is_elective_course as type',
					'adm_tran_marksheet_course_student.actual_get_score as marks',
					'adm_tran_marksheet_course_student.course_credits as credit',
					'adm_tran_marksheet_course_student.name as grade',
					'adm_tran_marksheet_course_student.grade_point'
			)
			->get();
		$this->data['marksheets'] = $marksheets;

		if($request->ajax()){
			try{	
				return DataTables::of($marksheets)
					->addIndexColumn()
					->addColumn('course', function ($row) {
						return '<div class="d-flex justify-content-start align-items-center customer-name">
											<div class="d-flex flex-column">
												<span class="fw-medium">' . $row->course_name . ' (' . $row->course_code . ')</span>
											</div>
										</div>';
					})
					->addColumn('type', function($row) {
						return '<div>' . ($row->type == 'n' ? 'Core' : 'Elective') . '</div>';
					})
					->addColumn('credit', function($row) {
						return '<div>' . $row->credit . '</div>';
					})
					->addColumn('marks', function ($row) {
						return '<div>' . $row->marks . '</div>';
					})
					->addColumn('grade', function ($row) {
							return '<div>' . $row->grade . '</div>';
					})
					->rawColumns(['course','type','credit','marks','grade'])
					->make(true);
				}
			catch(Exception $e)
			{
				return null;
			} 
		}
		else
		{
			$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
			$course_student_grade = ActiveCourseStudentGrade::where('student_id', $student_id)->first();
			
			$this->data['student_id'] = $student_id;
			$this->data['student'] = User::where('id', $course_student_grade->student_id)
				->select(
					'full_name', 
					'identification_number',
					'user_img', 
					DB::raw("CONCAT(fname, ' ', IFNULL(mname, ''), ' ', lname) AS student_name"), 
					DB::raw("CONCAT(SUBSTRING(fname, 1, 1), SUBSTRING(lname, 1, 1)) AS student_short_name")
				)->first();

			$total_credits = $marksheets->sum('credit');
			$sgp = $marksheets->sum(function ($mark) {
				return $mark->credit * $mark->grade_point;
			});
			$sgpa = ($total_credits > 0) ? ($sgp / $total_credits) : 0;
	
			$this->data['gradecardprint'] = [
				'total_credits' => $total_credits,
				'sgp' => number_format($sgp, 2),
				'sgpa' => number_format($sgpa, 2),
				'cgpa' => 'N/A'
			];

			$this->data['term'] = Terms::where('term_id', $course_student_grade->term_id)->select('term_name')->first();
			$this->data['university_program'] = UniversityProgramModel::where('university_program_id', $course_student_grade->university_program_id)->select('name','code')->first();
			$this->data['program'] = ProgramModel::where('program_id', $course_student_grade->program_id)->select('name')->first();
			$this->data['semester'] = ProgramModel::where('client_id', Auth::User()->client_id)->where('is_active', 'y')->get();

			return view(view_student.'.marksheet.view_marksheet', $this->data);
		}
	}

	public function marksheet_print(Request $request, $student_id)
	{
		$student = MarksheetCourseStudent::where('student_id', $student_id)->first();

		$this->data['marksheets'] = MarksheetCourseStudent::from('adm_tran_marksheet_course_student as mcs')
			->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'mcs.mst_course_id')
			->join('adm_tran_course_student_grade as csg', function($join) {
					$join->on('mcs.university_program_id', '=', 'csg.university_program_id')
								->on('mcs.program_id', '=', 'csg.program_id')
								->on('mcs.mst_course_id', '=', 'csg.mst_course_id')
								->on('mcs.student_id', '=', 'csg.student_id')
								->where('csg.is_publish', 'y')
								->where('csg.process_status', 'f');
      })
			->join('users as u', 'u.id', '=', 'csg.student_id')
			->join('adm_trn_term as t', 't.term_id', '=', 'csg.term_id')
			->where('mcs.student_id', $student_id)
			->select(
					't.term_name as name',
					'u.identification_number as roll_no',
					'u.full_name as user_name',
					'mc.course_code as course_code',
					'mc.name as course_name',
					'mcs.course_credits as credit',
					'mcs.grade_point as grade_point',
					'mcs.name as grade'
				)
			->get();

			// Calculate Total Credits, SGP, and SGPA
			$total_credits = $this->data['marksheets']->sum('credit');
			$sgp = $this->data['marksheets']->sum(function ($mark) {
					return $mark->credit * $mark->grade_point;
			});
			$sgpa = ($total_credits > 0) ? ($sgp / $total_credits) : 0;
	
			$this->data['gradecardprint'] = [
        'total_credits' => $total_credits,
        'sgp' => number_format($sgp, 2),
        'sgpa' => number_format($sgpa, 2),
        'cgpa' => 'N/A'
    	];

			$this->data['semester'] = ProgramModel::where('program_id', $student->program_id)->first();
			$this->data['program'] = UniversityProgramModel::where('university_program_id', $student->university_program_id)->first();

			return view(theme_admin . '.marksheet.marksheet_print', $this->data);
	}

	public function grade_details(Request $request)
	{
		$this->data['grade_divisions'] = ResultFormateMarksDivision::join('adm_mst_result_formate_header as h', 'h.result_formate_header_id', '=', 'adm_mst_result_formate_marks_divition.result_formate_header_id')
			->where('adm_mst_result_formate_marks_divition.client_id', Auth::User()->client_id)
			->where('adm_mst_result_formate_marks_divition.is_active', 'y')
			->select(
					'adm_mst_result_formate_marks_divition.name',
					'adm_mst_result_formate_marks_divition.marks_from',
					'adm_mst_result_formate_marks_divition.marks_to',
					'adm_mst_result_formate_marks_divition.credit',
					'adm_mst_result_formate_marks_divition.description',
					'h.name as header_name'
			)
			->orderBy('adm_mst_result_formate_marks_divition.marks_from', 'desc')
			->get();
		$formHtml = view(view_student . '.marksheet.grade_details', $this->data)->render();
		return \Response::json(['html' => $formHtml]);
	}

}
