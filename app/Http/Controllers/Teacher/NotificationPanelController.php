<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationPanelController extends Controller
{
    // Method to render the inbox view
    public function inbox()
    {
        return view(view_teacher.'.notification.inbox');
    }

    // Method to render the sent view
    public function sent()
    {
        return view(view_teacher.'.notification.sent');
    }

    public function inbox_view()
    {
        return view(view_teacher.'.notification.inbox_view');
    }

    public function create_notification()
    {
        return view(view_teacher.'.notification.create_notification');
    }


}
