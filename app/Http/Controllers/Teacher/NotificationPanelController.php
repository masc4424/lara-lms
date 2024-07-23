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

    public function addCourse(Request $request)
{
    // Get the current counter from the request, or default to 1
    $counter = $request->input('counter', 1);

    // Generate unique IDs using the counter
    $courseTermId = 'course_term_' . $counter;
    $courseSelectId = 'course_select_id_' . $counter;
    $select2CourseId = 'select2Course_' . $counter;

    $addCourse = "
        <li class=\"list-group-item d-flex justify-content-between flex-column border-top-2 mt-2\">
            <div class=\"row\">
                <div class=\"col-md-12 text-end\">
                    <i class=\"ti ti-x me-1 remove-course\" style=\"cursor: pointer;\"></i>
                </div>
                
                <div class=\"col-md-6 mb-2\">
                    <label for=\"dobBackdrop\" class=\"form-label\">Course <span class=\"text-danger\">*</span></label>
                    <div class=\"form-group\">
                        <select id=\"$courseSelectId\" name=\"course_select_id[]\" class=\"form-select select2\" data-allow-clear=\"true\" data-placeholder=\"Select a course\">
                            <option value=\"\">Select a Course</option>
                        </select>
                    </div>
                </div>
                <div class=\"col-md-6 mb-2\">
                    <label for=\"select2course\" class=\"form-label\">Section(s)</label>
                    <div class=\"select2-secondary\">
                        <select id=\"$select2CourseId\" name=\"section[]\" class=\"select2 form-select\" multiple disabled>
                            <option value=\"all\" selected>All</option>
                        </select>
                    </div>
                </div>
            </div>
        </li>";

    return response()->json([
        'html' => $addCourse,
        'counter' => $counter + 1 // Increment the counter
    ]);
}

    // public function addCourse()
    // {
    //     $addCourse = '
    //         <li class="list-group-item d-flex justify-content-between flex-column border-top-2 mt-2">
    //             <div class="row">
    //              <div class="col-md-12 text-end">
    //                 <i class="ti ti-x me-1 remove-course" style="cursor: pointer;"></i>
    //             </div>
    //                 <div class="col-md-4 mb-2">
    //                     <label for="emailBackdrop" class="form-label">Term<span class="text-danger">*</span></label>
    //                     <div class="form-group">
    //                         <select id="course_term" name="course_term" class="form-select select2" data-allow-clear="true" data-placeholder="Select Term">
    //                             <option value="">Select a term</option>
    //                         </select>
    //                     </div>
    //                 </div>
    //                 <div class="col-md-4 mb-2">
    //                     <label for="dobBackdrop" class="form-label">Course <span class="text-danger">*</span></label>
    //                     <div class="form-group">
    //                         <select id="course_select_id" name="course_select_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a level">
    //                             <option value="">Select a Course</option>
    //                         </select>
    //                     </div>
    //                 </div>
    //                 <div class="col-md-4 mb-2">
    //                     <label for="select2course" class="form-label">Section(s)</label>
    //                     <div class="select2-secondary">
    //                         <select id="select2Course" class="select2 form-select" multiple disabled>
    //                             <option value="all" selected>All</option>
    //                         </select>
    //                     </div>
    //                 </div>
    //             </div>
    //         </li>';
 
    //     return response()->json([
    //         'html' => $addCourse
    //     ]);
    // }
    public function inbox_view()
    {
        return view(view_teacher.'.notification.inbox_view');
    }

    public function create_notification()
    {
        return view(view_teacher.'.notification.create_notification');
    }


}
