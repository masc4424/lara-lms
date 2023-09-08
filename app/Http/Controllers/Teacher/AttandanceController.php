<?php

namespace App\Http\Controllers\Teacher;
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

      return view(view_teacher.'.attandance.set_attendence');
    }

}