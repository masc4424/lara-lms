<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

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
    $this->data['marks_divisions'] =DB::table('adm_mst_result_formate_marks_divition')
                                      ->where('client_id',Auth::User()->client_id)
                                      ->where('result_formate_header_id',$id)
                                      ->orderBy('marks_to','asc')
                                      ->get();
    return view(theme_admin.'.grading_scheme.form',$this->data);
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
