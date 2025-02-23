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
	// public function index(Request $request)
	// {
	// 	return view(view_student.'.marksheet.index');
	// }

	public function index(Request $request)
	{
    $userId = auth()->id();

    $marksheets = DB::table('adm_tran_program_student as ps')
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
		if($request->ajax())
			{
				try
					{
						$programStudent = ProgramStudentModel::where('program_student_id', $program_student_id)->first();
						
						$marksheets = MarksheetCourseStudent::where('program_student_id', $program_student_id)
							->join('courses', 'courses.id', '=', 'adm_tran_marksheet_course_student.course_id')
							->select(
									'courses.title as course_name',
									'courses.is_elective_course as type',
									'adm_tran_marksheet_course_student.actual_get_score as marks',
									'adm_tran_marksheet_course_student.credit_score as credit',
									'adm_tran_marksheet_course_student.name as grade'
							)
							->get();

							$this->data['marksheets'] = $marksheets;
						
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
				$this->data['title'] = __('adminstaticword.ApplicationCourseForStudent');
				$this->data['marksheets'] = MarksheetCourseStudent::where('program_student_id', $program_student_id)
							->join('courses', 'courses.id', '=', 'adm_tran_marksheet_course_student.course_id')
							->select(
									'courses.title as course_name',
									'courses.is_elective_course as type',
									'adm_tran_marksheet_course_student.actual_get_score as marks',
									'adm_tran_marksheet_course_student.credit_score as credit',
									'adm_tran_marksheet_course_student.name as grade'
							)
							->get();
				$this->data['terms'] = Terms::getClientTerms();
				$program_id = ProgramModel::getClientProgram();
				$programStudent = ProgramStudentModel::where('program_student_id', $program_student_id)->first();
				$this->data['programStudentId'] = $programStudent->program_student_id;
				$this->data['student'] = User::where('id', $programStudent->user_id)
        ->select(
            'full_name', 
						'identification_number',
            'user_img', 
            DB::raw("CONCAT(fname, ' ', IFNULL(mname, ''), ' ', lname) AS student_name"), 
            DB::raw("CONCAT(SUBSTRING(fname, 1, 1), SUBSTRING(lname, 1, 1)) AS student_short_name")
        )->first();



				$this->data['term'] = Terms::where('term_id', $programStudent->term_id)
							->select('term_name')
							->first();
				$this->data['university_program'] = UniversityProgramModel::where('university_program_id', $programStudent->university_program_id)
							->select('name')
							->first();
				$this->data['program'] = ProgramModel::where('program_id', $programStudent->program_id)
							->select('name')
							->first();
				
				$this->data['program_id'] = $program_id;
				$this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);

			return view(view_student.'.marksheet.view_marksheet', $this->data);
		}
	}

	public function grade_details(Request $request)
	{
		$formHtml = view(view_student.'.marksheet.grade_details')->render();
		return \Response::json(['html'=>$formHtml]);
	}
}
