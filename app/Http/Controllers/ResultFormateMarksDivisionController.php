<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use DataTables;
use DB;
use Auth;
use Validator;
use Session;
use App\ResultFormateHeaderModel;
use App\Models\ResultFormateMarksDivision;
use App\Models\ActivityLog;

class ResultFormateMarksDivisionController extends Controller
{
	public function index(Request $request)
	{
		try {
      $mid = $request->mid;
			$hid = $request->hid;
			$results = ResultFormateMarksDivision::join('adm_mst_result_formate_header as rfh','rfh.result_formate_header_id','adm_mst_result_formate_marks_divition.result_formate_header_id')
																					 ->where('adm_mst_result_formate_marks_divition.client_id', '=' , Auth::User()->client_id)
																					 ->where('adm_mst_result_formate_marks_divition.result_formate_header_id', '=' , $hid)
                                           ->whereNull('adm_mst_result_formate_marks_divition.course_id')
																					 ->groupBy('marks_from', 'marks_to', 'name', 'client_id')
                                           ->orderBy('adm_mst_result_formate_marks_divition.marks_to','desc')
																					 ->select('adm_mst_result_formate_marks_divition.*','rfh.name as title')
                                           ->get();
      // Add a static row at the end
      $staticRow = [
        'result_formate_marks_divition_id' => -1,
        'name' => 'Ab',
        'marks_from' => 'Absent',
        'marks_to' => 'Absent',
        'credit'  => 'Absent',
        'description' => 'Absent',
        'title' => '', // You can leave it empty if not needed
      ];
      $staticRowObject = (object) $staticRow;
      $results = $results->push($staticRowObject);
			return DataTables::of($results)
				->addIndexColumn()
				->addColumn('action', function($row) use($mid,$hid){
          return '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("result_formate_marks_division.update",[$mid,$hid,$row->result_formate_marks_divition_id]).'" data-title="'.__('adminstaticword.Edit').' '.$row->title.' '.__('adminstaticword.Grading_Scheme').'"><i class="text-primary ti ti-pencil"></i></a>';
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
   * Term Update
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
   */

	public function update(Request $request, $mid, $hid, $id)
	{
    $grading_scheme = DB::table('adm_mst_result_formate_header')->where('client_id',Auth::User()->client_id)->where('result_formate_header_id',$hid)->first();
		if($request->isMethod('post')) {
			$rule  =  array(
				'name' => 'required',
        'credit' => 'required',
        'description' => 'required'
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return back()->withErrors($validator)->withInput();
			} else {
				DB::beginTransaction();
				try {
					$input = array(
						'name' 				=> $request->name,
						'credit' 			=> $request->credit,
            'description' => $request->description,
						'client_id'		=> Auth::User()->client_id,
						'updated_by'	=> Auth::User()->id,
					);
					ResultFormateMarksDivision::where('result_formate_marks_divition_id',$id)->update($input);
					ActivityLog::create_activity_log('update', 'Result Formate Marks Division', $id);          
					DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Grading_Scheme')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$grading_scheme->name]));
          return redirect()->route('master_setup.details',[$mid, $hid]);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
		} else {
			$this->data['row'] = ResultFormateMarksDivision::findOrFail($id);
			$formHtml = view(view_admin.'.result_formate_marks_division.form', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('result_formate_marks_division.update',[$mid, $hid, $id])]);
		}
	}

  public function update_scale(Request $request, $hid, $id)
  {
    $grading_scheme = DB::table('adm_mst_result_formate_header')->where('client_id',Auth::User()->client_id)->where('result_formate_header_id',$id)->first();
    if($request->isMethod('post')) {
      $rule  =  array(
				'result_formate_marks' => 'required|Array'
			);
			$validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
				return back()->withErrors($validator)->withInput();
			} else {
				DB::beginTransaction();
        foreach($request->result_formate_marks as $result_formate_marks)
        {
          $input = array(
            'marks_from'  => $result_formate_marks['marks_from'],
            'marks_to' 		=> $result_formate_marks['marks_to'],
            'updated_by'	=> Auth::User()->id
          );
          ResultFormateMarksDivision::where('result_formate_marks_divition_id',$result_formate_marks['result_formate_marks_divition_id'])->update($input);
					ActivityLog::create_activity_log('update', 'Result Formate Marks Division', $result_formate_marks['result_formate_marks_divition_id']);          
        }
        DB::commit();
        Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Grading_Scheme')]));
        Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$grading_scheme->name]));
        return redirect()->route('master_setup.details',[$hid, $id]);
      }
    }
  }
}
