<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;



class ExaminationContoller extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {

      return view(view_student.'.examination.index');
    }

}