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

class ScheduleResultTemplateController extends Controller
{
	public function index(Request $request)
	{
		if($request->ajax()) {
			try {
				$results = DB::table('adm_tran_examination_schedule as es')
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
										->join('adm_mst_program as p', 'p.program_id', '=', 'es.program_id')
										->leftJoin('adm_schedule_result_template as srt', function ($join) {
												$join->on('srt.examination_schedule_id', '=', 'es.examination_schedule_id')
														->on('srt.university_program_id', '=', 'up.university_program_id')
														->on('srt.program_id', '=', 'p.program_id');
										})
										->leftJoin('adm_result_template as rt', 'rt.result_template_id', '=', 'srt.result_template_id')
										->groupBy('p.program_id');
				return DataTables::of($results)
					->addIndexColumn()
					->addColumn('action', function($row){
							$btn = '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("result_formate_marks_division.update",$row->examination_schedule_id).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.marks_division').' ('.$row->schedule_title.')"><i class="text-primary ti ti-pencil"></i></a>';
						return $btn;
					})
					->rawColumns(['action'])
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
   * Result Formate Marks Division Create
   * @param  \Illuminate\Http\Request  $request
   * @return json response
  */
	public function create(Request $request, $hid)
	{
		if($request->isMethod('post')) {
			$rule  =  array(
				'marks_from' => 'required',
				'marks_to' => 'required',
				'name' => 'required',
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
				DB::beginTransaction();
				try {
					$input = array(
						'result_formate_header_id'	=> $hid,
						'marks_from'  							=> $request->marks_from,
						'marks_to' 									=> $request->marks_to,
						'name' 											=> $request->name,
						'credit' 										=> $request->credit,
						'updated_by'								=> Auth::User()->id,
						'client_id'									=> Auth::User()->client_id
					);
					$data = ResultFormateMarksDivision::create($input);
					$data->save();
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.marks_division')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>__('adminstaticword.marks_division')])]);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
		} else {
			$this->data = [];
			$formHtml = view(view_admin.'.result_formate_marks_division.form', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('result_formate_marks_division.create',$hid)]);
		}
	}

	/**
   * Term Update
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
   */

	public function update(Request $request, $id)
	{
		if($request->isMethod('post')) {
			$rule  =  array(
				'marks_from' => 'required',
				'marks_to' => 'required',
				'name' => 'required',
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
				DB::beginTransaction();
				try {
					$input = array(
						'marks_from'  => $request->marks_from,
						'marks_to' 		=> $request->marks_to,
						'name' 				=> $request->name,
						'credit' 			=> $request->credit,
						'client_id'		=> Auth::User()->client_id,
						'updated_by'	=> Auth::User()->id,
					);
					ResultFormateMarksDivision::where('result_formate_marks_divition_id',$id)->update($input);
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.marks_division')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.marks_division')])]);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
		} else {
			$this->data['row'] = ResultFormateMarksDivision::findOrFail($id);
			$formHtml = view(view_admin.'.result_formate_marks_division.form', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('result_formate_marks_division.update',$id)]);
		}
	}

	/**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_status(Request $request)
  {
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $data = ResultFormateMarksDivision::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              DB::commit();
							$status_change = ['module'=>__('adminstaticword.marks_division'),'title'=>$data->name];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

	/**
   * Delete
   * @param Request
   * @return JSON [success]
   */
  public function delete(Request $request, $id)
  {
    if($request->ajax()) {
      DB::beginTransaction();
			try {
					$data = ResultFormateMarksDivision::findOrFail($id);
					$data->delete();
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.marks_division')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>'Marks'])]);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
    }
	}
}
