<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use DataTables;
use DB;
use Auth;
use Validator;
use App\ResultFormateHeaderModel;
use App\Models\ResultFormateMarksDivision;
use App\Models\ActivityLog;
use App\Models\ScheduleResultTemplate;
use App\ResultTemplateModel;

class ScheduleResultTemplateController extends Controller
{
	public function index(Request $request)
	{
		if($request->ajax()) {
			try {
				$results = ExamScheduleModel::from('adm_tran_examination_schedule as es')
										->select(
												'es.examination_schedule_id',
												'es.schedule_title',
												'up.university_program_id',
												'up.name as university_program_name',
												'p.program_id',
												'p.name as program_name',
												'srt.result_template_id',
												'rt.name as result_template_name'
										)
										->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_id', '=', 'es.examination_schedule_id')
										->join('courses as c', 'esd.courses_id', '=', 'c.id')
										->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
										->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'mc.mst_courses_id')
										->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
										->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
										->leftJoin('adm_schedule_result_template as srt', function ($join) {
												$join->on('srt.examination_schedule_id', '=', 'es.examination_schedule_id')
														->on('srt.university_program_id', '=', 'up.university_program_id')
														->on('srt.program_id', '=', 'p.program_id');
										})
										->leftJoin('adm_result_template as rt', 'rt.result_template_id', '=', 'srt.result_template_id')
										->groupBy('up.university_program_id');

										if ($request->input('search.value')) {              
											$results = $results->get();
										}
				if(permissionCheck(['admin_schedule_result_template_button', 'All Permission'])){
					$admin_schedule_result_template_button = true;
				} else{
					$admin_schedule_result_template_button = false;
				}
				return DataTables::of($results)
					->addIndexColumn()
					->addColumn('result_template_name', function($row){
						return '<a href="'.route("student_marksheet_print.sample_print",1).'" class="">'.$row->result_template_name.'</a>';
					})
					->addColumn('action', function($row) use($admin_schedule_result_template_button){
						$btn ='';
						if($admin_schedule_result_template_button){
							$btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("schedule_result_template.update",[$row->examination_schedule_id,$row->university_program_id,$row->program_id]).'" data-title="'.__('adminstaticword.Result').' '.__('adminstaticword.Template').'"><i class="text-primary ti ti-link"></i></a>';
						}
						return $btn;
					})
					->rawColumns(['result_template_name','action'])
					->make(true);
			}
			//catch exception
			catch(Exception $e) {
				return null;
				//echo 'Message: ' .$e->getMessage();
			} 
		} else {
			$this->data = [];
			return view(view_admin.'.schedule_result_template.index', $this->data);
		}   
	}

	/**
   * Term Update
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
   */

	public function update(Request $request, $esid, $upid, $pid)
	{
		if($request->isMethod('post')) {
			$rule  =  array(
				'result_template_id' => 'required'
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
				DB::beginTransaction();
				try {
					$schedule_result_template_object = ScheduleResultTemplate::where('examination_schedule_id', $esid)
																				->where('university_program_id', $upid)
																				->where('program_id',$pid);
					$unpdate_inputs = [
						'result_template_id' => $request->result_template_id,
						'updated_by' => Auth::User()->id
					];
					$insert_inputs = array(
						'examination_schedule_id'  => $esid,
						'university_program_id' 		=> $upid,
						'program_id' 				=> $pid,
						'result_template_id' => $request->result_template_id,
						'client_id'		=> Auth::User()->client_id,
						'created_by'	=> Auth::User()->id,
					);
					if($schedule_result_template_object->exists())
					{
						$schedule_result_template_object->update($unpdate_inputs);
						ActivityLog::create_activity_log('update', 'Schedule Result Template', '-100');          
					}
					else
					{
						$insertId = ScheduleResultTemplate::create($insert_inputs)->schedule_result_template_id;
    				ActivityLog::create_activity_log('create', 'Schedule Result Template', $insertId);
					}
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=> 'Schedule Result Template']), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=> 'Template'])]);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
		} else {
			$schedule_result_template = ScheduleResultTemplate::where('examination_schedule_id', $esid)
																		->where('university_program_id', $upid)
																		->where('program_id',$pid)
																		->first();
			$this->data['row'] = $schedule_result_template;
			$this->data['result_templates'] = ResultTemplateModel::where('client_id', Auth::User()->client_id)
			->get(['result_template_id','name']);
			$formHtml = view(view_admin.'.schedule_result_template.form', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('schedule_result_template.update',[$esid, $upid, $pid])]);
		}
	}
}
