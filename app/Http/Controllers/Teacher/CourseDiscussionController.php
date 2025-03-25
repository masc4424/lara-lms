<?php
namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Validator;
use Auth;
use DB;
use Carbon\Carbon;
use App\User;
use App\Course;
use App\common\Utils;
use DateTime;
use DataTables;


class CourseDiscussionController extends Controller
{
    public function discussions(Request $request, $id)
    {
        $userId = Auth::User()->id;
        $course = Course::find($id);

     
        // $this->data['custom_js'] = 'view_details.js';
        $this->data['row'] = $course;
        $this->data['title'] = __('adminstaticword.Discussions');
    
        if ($request->ajax()) {
         
            return \Response::json(['html' => 'Your HTML content here']);
        } else {
        
            $this->data['tab_content'] = view(view_teacher.'.course.tabs.discussion', $this->data)->render();
            return view(view_teacher.'.course.form', $this->data);
        }
    }

}

  