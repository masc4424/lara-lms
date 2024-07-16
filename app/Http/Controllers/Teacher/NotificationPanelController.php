<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationPanelController extends Controller
{
    // Method to render the inbox view
    // public function inbox()
    // {
    //     return view(view_teacher.'.notification.inbox');
    // }
    public function inbox()
    {
        $inbox_list = 0; // Set the value of inbox_list as required
        return view(view_teacher.'.notification.inbox', compact('inbox_list'));
    }
    public function sent()
    {
        $send_list = 0;
        return view(view_teacher.'.notification.sent', compact('send_list'));
    }
    // Method to render the sent view
    

    public function inbox_view()
    {
        return view(view_teacher.'.notification.inbox_view');
    }

    public function create_notification()
    {
        return view(view_teacher.'.notification.create_notification');
    }


}
