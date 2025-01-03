<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use Session;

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
      $preview = str_replace("STUDENT-NAME","Kaustav Chowdhury Bhattacharya",$request->preview);
      $preview = str_replace("PROGRAM-TITLE","B.Tech in Electronics & Communication",$preview);
      $preview = str_replace("PROGRAM-DURATION","2021-2024",$preview);
      $preview = str_replace("ISSUE-DATE","01.01.2025",$preview);
      $preview = str_replace("CERTIFICATE-ID","1001-9001",$preview);
      $preview = str_replace("VERIFICATION-URL","http://arivoo.in",$preview);
      Session::put('certificate_preview', $preview);
      return redirect()->route('grading-certificate.certificates.preview',1);
    }
    return view(theme_admin.'.certificates.set_parameters',$this->data);
  }

  public function preview(Request $request, $template_id)
  {
    $this->data = [];
    if($request->isMethod('post')) {
      $preview = str_replace("STUDENT-NAME","Kaustav Chowdhury Bhattacharya",$request->preview);
      $preview = str_replace("PROGRAM-TITLE","B.Tech in Electronics & Communication",$preview);
      $preview = str_replace("PROGRAM-DURATION","2021-2024",$preview);
      $preview = str_replace("ISSUE-DATE","01.01.2025",$preview);
      $preview = str_replace("CERTIFICATE-ID","1001-9001",$preview);
      $preview = str_replace("VERIFICATION-URL","http://arivoo.in",$preview);
      Session::put('certificate_preview', $preview);
      return redirect()->route('grading-certificate.certificates.preview',1);
    }
    $certificate_preview = Session::get('certificate_preview');
    $this->data['preview'] = $certificate_preview;
    return view(theme_admin.'.certificates.preview',$this->data);
  }
}
