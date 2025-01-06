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

class ResultFormateMarksDivisionController extends Controller
{
	public function index(Request $request)
	{
		try {
			$hid = $request->hid;
			$results = ResultFormateMarksDivision::join('adm_mst_result_formate_header as rfh','rfh.result_formate_header_id','adm_mst_result_formate_marks_divition.result_formate_header_id')
																					 ->where('adm_mst_result_formate_marks_divition.client_id', '=' , Auth::User()->client_id)
																					 ->where('adm_mst_result_formate_marks_divition.result_formate_header_id', '=' , $hid)
																					 ->select('adm_mst_result_formate_marks_divition.*','rfh.name as title');
			return DataTables::of($results)
				->addIndexColumn()
				->addColumn('action', function($row){
						$btn = '<div class="d-inline-block">
										<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
										<div class="dropdown-menu dropdown-menu-end m-0">';
										$btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->result_formate_marks_divition_id.'" data-action="'.route('result_formate_marks_division.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
										$btn .= '<div class="dropdown-divider"></div>
										<form class="form-delete" id="form_delete_'.$row->result_formate_marks_divition_id.'" data-title="'.__('adminstaticword.marks_division').'" action="'.route("result_formate_marks_division.delete",$row->result_formate_marks_divition_id).'" method="post">
										'.csrf_field().'
										<button type="submit" class="dropdown-item text-danger">Delete</button>
										</form>';
										$btn .= '</div>
										</div>';
						$btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("result_formate_marks_division.update",$row->result_formate_marks_divition_id).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.marks_division').' ('.$row->title.')"><i class="text-primary ti ti-pencil"></i></a>';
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
            'description' 							=> $request->description,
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
