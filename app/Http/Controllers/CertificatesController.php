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
}
