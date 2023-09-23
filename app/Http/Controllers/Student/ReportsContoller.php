<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;

class ReportsContoller extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function exam_report()
    {
      return view(view_student.'.reports.exam');
    }

}