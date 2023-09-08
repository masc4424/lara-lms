<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;



class HolidayContoller extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {

      return view(view_teacher.'.announcements.index');
    }

}