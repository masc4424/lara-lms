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
use DataTables;

class MarksheetController extends Controller
{
	public function index(Request $request)
	{
		if($request->ajax())
		{
			try
				{
					$data = User::get();
					return DataTables::of($data)
							->addIndexColumn()
							->addColumn('title', function ($row) {
									return 'Semester 1';
							})
							->addColumn('status', function ($row) {
									return 'Generated';
							})
							->addColumn('action', function ($row) {
									$btn = '<a href="'.route('student.marksheet.view').'" class="btn btn-primary">View</a>';
									return $btn;
							})
							->rawColumns(['action'])
							->make(true);
						}
						catch(Exception $e)
						{
							return null;
						} 
		}
		else
		{
			return view(view_student.'.marksheet.index');
		}
	}

	public function view(Request $request)
	{
		if($request->ajax())
		{
			try
				{
					$data = User::get();
					return DataTables::of($data)
							->addIndexColumn()
							->addColumn('course', function($row) {
								$btn = '';
								$btn .= '<div class="d-flex justify-content-start align-items-center customer-name">
													<div class="d-flex flex-column">
															<span class="fw-medium">Media & Communication 2025-2029</span>
														<small class="text-muted text-nowrap">AU92393</small>
													</div>
												</div>';
								return $btn;
							})
							->addColumn('type', function($row) {
								$btn = '';
								$btn .= '<div>Core</div>';
								return $btn;
							})
							->addColumn('credit', function($row) {
								$btn = '';
								$btn .= '<div>6</div>';
								return $btn;
							})
							->addColumn('marks', function($row) {
								$btn = '';
								$btn .= '<div>92</div>';
								return $btn;
							})
							->addColumn('grade', function($row) {
								$btn = '';
								$btn .= '<div>0</div>';
								return $btn;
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
			$this->data['semester'] = ProgramModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
			return view(view_student.'.marksheet.view_marksheet', $this->data);
		}
	}

	public function grade_details(Request $request){
		$formHtml = view(view_student.'.marksheet.grade_details')->render();
		return \Response::json(['html'=>$formHtml]);
	}
}
