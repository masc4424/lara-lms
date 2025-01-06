<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Auth;
use Validator;
use Session;

use App\Models\ResultFormateMarksDivision;

class GradingSchemeController extends Controller
{
  public function index(Request $request)
  {
    $this->data['grading_schemes'] =  DB::table('adm_mst_result_formate_header as rfh')
                                        ->join('adm_mst_result_formate_marks_divition as rfmd','rfh.result_formate_header_id','rfmd.result_formate_header_id')
                                        ->where('rfh.client_id',Auth::User()->client_id)
                                        ->groupBy('rfh.result_formate_header_id')
                                        ->get(['rfh.*']);
    return view(theme_admin.'.grading_scheme.index',$this->data);
  }

  public function edit(Request $request, $id)
  {
    $this->data['grading_scheme'] = DB::table('adm_mst_result_formate_header')
                                      ->where('client_id',Auth::User()->client_id)
                                      ->where('result_formate_header_id',$id)
                                      ->first();
    if($request->isMethod('post')) {
      $rule  =  array(
				'result_formate_marks' => 'required|Array'
			);
			$validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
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
        }
        DB::commit();
        Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Grading_Scheme')]));
        Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$this->data['grading_scheme']->name]));
        return redirect()->route('grading-certificate.grading-scheme.view',$id);
      }
    } else {
      $this->data['marks_divisions'] =DB::table('adm_mst_result_formate_marks_divition')
                                        ->where('client_id',Auth::User()->client_id)
                                        ->where('result_formate_header_id',$id)
                                        ->orderBy('marks_to','asc')
                                        ->get();
      return view(theme_admin.'.grading_scheme.form',$this->data);
    }
    
  }

  public function view(Request $request, $id)
  {
    $this->data['grading_scheme'] = DB::table('adm_mst_result_formate_header')
                                      ->where('client_id',Auth::User()->client_id)
                                      ->where('result_formate_header_id',$id)
                                      ->first();
    $this->data['marks_divisions'] =DB::table('adm_mst_result_formate_marks_divition')
                                      ->where('client_id',Auth::User()->client_id)
                                      ->where('result_formate_header_id',$id)
                                      ->orderBy('marks_to','desc')
                                      ->get();
    return view(theme_admin.'.grading_scheme.view',$this->data);
  }
}
