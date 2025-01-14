<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GradingSchemeController extends Controller
{
  public function index(Request $request)
  {
    $this->data = [];
    return view(theme_admin.'.grading_scheme.index',$this->data);
  }

  public function edit(Request $request)
  {
    $this->data = [];
    return view(theme_admin.'.grading_scheme.form',$this->data);
  }
}
