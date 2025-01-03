<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class CertificatesController extends Controller
{
  public function index(Request $request)
  {
    $this->data = [];
    return view(theme_admin.'.certificates.index',$this->data);
  }

  public function settings(Request $request, $template_id)
  {
    $this->data = [];
    return view(theme_admin.'.certificates.index',$this->data);
  }

  public function set_parameters(Request $request, $template_id)
  {
    $this->data = [];
    if($request->isMethod('post')) {
      $preview = str_replace("STUDENT-NAME","Kaustav Sengupta Chowdhury Bhattacharya",$request->preview);
      $preview = str_replace("ISSUE-DATE","01.01.2025",$preview);
      $this->data['preview'] = $preview;
    }
    return view(theme_admin.'.certificates.set_parameters',$this->data);
  }
}
