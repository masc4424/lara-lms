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

class MarksheetController extends Controller
{
	public function index(Request $request)
	{
    $userId = auth()->id();

    $marksheets = ProgramStudentModel::from('adm_tran_program_student as ps')
        ->leftJoin('adm_tran_marksheet_course_student as mcs', 'ps.program_student_id', '=', 'mcs.program_student_id')
        ->leftJoin('adm_mst_university_program as up', 'ps.university_program_id', '=', 'up.university_program_id')
        ->leftJoin('adm_mst_program as p', 'ps.program_id', '=', 'p.program_id')
        ->select(
            'ps.program_student_id',
            'ps.program_id',
            'ps.university_program_id',
            'up.name as university_program_name',
            'p.name as program_name',
            DB::raw('COUNT(mcs.marksheet_course_student_id) as marksheet_count')
        )
        ->where('ps.user_id', $userId)
        ->groupBy('ps.program_student_id', 'ps.program_id', 'ps.university_program_id', 'up.name', 'p.name')
        ->get()
        ->map(function ($item) {
            $item->status = $item->marksheet_count > 0 ? 'Generated' : 'Not Generated';
            return $item;
        });

    $groupedMarksheets = $marksheets->groupBy('university_program_id');

    return view(view_student . '.marksheet.index', ['groupedMarksheets' => $groupedMarksheets]);
	}

	public function view(Request $request, $program_student_id)
	{
		$programStudent = ProgramStudentModel::where('program_student_id', $program_student_id)->first();
						
		$marksheets = MarksheetCourseStudent::from('adm_tran_marksheet_course_student as mcs')
			->join('courses as c', 'c.id', '=', 'mcs.course_id')
			->where('mcs.program_student_id', $program_student_id)
			->select([
					'c.title as course_name',
					'c.is_elective_course as type',
					'mcs.actual_get_score as marks',
					'mcs.credit_score as credit',
					'mcs.name as grade',
					'mcs.grade_point'
			])
			->get();

		$this->data['marksheets'] = $marksheets;

		if($request->ajax())
			{
				try
					{	
						return DataTables::of($marksheets)
								->addIndexColumn()
								->addColumn('course', function ($row) {
									return '<div class="d-flex justify-content-start align-items-center customer-name">
															<div class="d-flex flex-column">
																	<span class="fw-medium">' . $row->course_name . '</span>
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
			$programStudent = ProgramStudentModel::where('program_student_id', $program_student_id)->first();
			
			$this->data['program_student_id'] = $program_student_id;
			$this->data['student'] = User::where('id', $programStudent->user_id)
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

			$this->data['term'] = Terms::where('term_id', $programStudent->term_id)->select('term_name')->first();
			$this->data['university_program'] = UniversityProgramModel::where('university_program_id', $programStudent->university_program_id)->select('name')->first();
			$this->data['program'] = ProgramModel::where('program_id', $programStudent->program_id)->select('name')->first();

			return view(view_student.'.marksheet.view_marksheet', $this->data);
		}
	}

	public function marksheet_print(Request $request, $program_student_id)
	{
		$student = ProgramStudentModel::where('program_student_id', $program_student_id)->first();

		$this->data['marksheets'] = MarksheetCourseStudent::from('adm_tran_marksheet_course_student as mcs')
			->join('courses as c', 'c.id', '=', 'mcs.course_id')
			->join('adm_tran_program_student as ps', 'ps.program_student_id', '=', 'mcs.program_student_id')
			->join('users as u', 'u.id', '=', 'ps.user_id')
			->join('adm_trn_term as t', 't.term_id', '=', 'ps.term_id')
			->where('mcs.program_student_id', $program_student_id)
			->select(
					't.term_name as name',
					'u.identification_number as roll_no',
					'u.full_name as user_name',
					'c.course_code as course_code',
					'c.title as course_name',
					'mcs.credit_score as credit',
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
		$formHtml = view(view_student.'.marksheet.grade_details')->render();
		return \Response::json(['html'=>$formHtml]);
	}
}
