<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;



class AttandanceController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function attandance()
    {

      return view(view_student.'.attandance.set_attendence');
    }

}