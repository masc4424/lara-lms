<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationPanelController extends Controller
{
    public function inbox()
    {
        $inbox_list = 0; // Set the value of inbox_list as required
        return view(view_student.'.notification.inbox', compact('inbox_list'));
    }
  
    public function inbox_view()
    {
        return view(view_student.'.notification.inbox_view');
    }

}
