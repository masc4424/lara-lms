<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Session;



class AttandanceController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function attandance(Request $request,$course_id)
    {
      if($request->isMethod('post')) {
        Session::flash('success', 'Attendance have been marked');
        return redirect()->route('teacher.attandance');
      }
      return view(view_teacher.'.attandance.set_attendence');
    }

}