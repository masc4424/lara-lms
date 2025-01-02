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
    return view(theme_admin.'.certificates.set_parameters',$this->data);
  }
}
