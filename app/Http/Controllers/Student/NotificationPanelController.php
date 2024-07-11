<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationPanelController extends Controller
{
    // Method to render the inbox view
    public function inbox()
    {
        return view(view_student.'.notification.inbox');
    }


    public function inbox_view()
    {
        return view(view_student.'.notification.inbox_view');
    }

}
