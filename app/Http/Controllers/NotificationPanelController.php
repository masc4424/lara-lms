<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationPanelController extends Controller
{
    public function inbox()
    {
        $inbox_list = 0; // Set the value of inbox_list as required
        return view(view_admin.'.notification.inbox', compact('inbox_list'));
    }

    public function inbox_view()
    {
        return view(view_admin.'.notification.inbox_view');
    }

    public function create_notification()
    {
        return view(view_admin.'.notification.create_notification');
    }

    public function getCourseForm(Request $request)
    {
        // Get the current counter from the request, or default to 1
        $counter = $request->input('counter', 1);
    
        // Generate unique IDs using the counter
        $courseTermId = 'course_term_' . $counter;
        $courseSelectId = 'course_select_id_' . $counter;
        $select2CourseId = 'select2Course_' . $counter;
    
        $addCourse = "
            <li class=\"list-group-item d-flex justify-content-between flex-column border-top mt-2\">
                <div class=\"row\">
                    <div class=\"col-md-12 text-end\">
                        <i class=\"ti ti-x me-1 remove-course\" style=\"cursor: pointer;\"></i>
                    </div>
                    <div class=\"col-md-4 mb-2\">
                        <label for=\"emailBackdrop\" class=\"form-label\">Term<span class=\"text-danger\">*</span></label>
                        <div class=\"form-group\">
                            <select id=\"$courseTermId\" name=\"course_term[]\" class=\"form-select select2\" data-allow-clear=\"true\" data-placeholder=\"Select Term\">
                                <option value=\"\">Select a term</option>
                            </select>
                        </div>
                    </div>
                    <div class=\"col-md-4 mb-2\">
                        <label for=\"dobBackdrop\" class=\"form-label\">Course <span class=\"text-danger\">*</span></label>
                        <div class=\"form-group\">
                            <select id=\"$courseSelectId\" name=\"course_select_id[]\" class=\"form-select select2\" data-allow-clear=\"true\" data-placeholder=\"Select a course\">
                                <option value=\"\">Select a Course</option>
                            </select>
                        </div>
                    </div>
                    <div class=\"col-md-4 mb-2\">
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

    public function getProgramForm(Request $request)
    {
        // Get the current counter from the request, or default to 1
        $counter = $request->input('counter', 1);
        
        // Generate unique IDs using the counter
        $programTermId = 'program_term_id_' . $counter;
        $programSelectId = 'program_select_id_' . $counter;
        $select2ProgramId = 'select2Program_' . $counter;
        
        $addProgram = "
            <li class=\"list-group-item d-flex justify-content-between flex-column border-top mt-2\">
                <div class=\"row\">
                    <div class=\"col-md-12 text-end\">
                        <i class=\"ti ti-x me-1 remove-course\" style=\"cursor: pointer;\"></i>
                    </div>
                    <div class=\"col-md-4 mb-2\">
                        <label for=\"$programTermId\" class=\"form-label\">Term<span class=\"text-danger\">*</span></label>
                        <div class=\"form-group\">
                            <select id=\"$programTermId\" name=\"program_term_id[]\" class=\"form-select select2\" data-allow-clear=\"true\" data-placeholder=\"Select Term\">
                                <option value=\"\">Select a term</option>
                            </select>
                        </div>
                    </div>
                    <div class=\"col-md-4 mb-2\">
                        <label for=\"$programSelectId\" class=\"form-label\">Program <span class=\"text-danger\">*</span></label>
                        <div class=\"form-group\">
                            <select id=\"$programSelectId\" name=\"program_select_id[]\" class=\"form-select select2\" data-allow-clear=\"true\" data-placeholder=\"Select a Program\">
                                <option value=\"\">Select a Program</option>
                            </select>
                        </div>
                    </div>
                    <div class=\"col-md-4 mb-2\">
                        <label for=\"$select2ProgramId\" class=\"form-label\">Semester(s)</label>
                        <div class=\"select2-secondary\">
                            <select id=\"$select2ProgramId\" name=\"select2Program[]\" class=\"select2 form-select\" multiple disabled>
                                <option value=\"all\" selected>All</option>
                            </select>
                        </div>
                    </div>
                </div>
            </li>";
        
        return response()->json([
            'html' => $addProgram,
            'counter' => $counter + 1 // Increment the counter
        ]);
    }

    public function getAccountForm(Request $request)
    {
        // Get the current counter from the request, or default to 1
        $counter = $request->input('counter', 1);
    
        // Generate unique IDs using the counter
        $accountId = 'account_select_id_' . $counter;
        $chkAccStaffId = 'chk_acc_staff_' . $counter;
        $chkAccTeacherId = 'chk_acc_teacher_' . $counter;
        $chkAccStudentId = 'chk_acc_student_' . $counter;
    
        $addAccount = "
            <li class=\"list-group-item d-flex justify-content-between flex-column border-top mt-2\">
                <div class=\"row\">
                    <div class=\"col-md-12 text-end\">
                        <i class=\"ti ti-x me-1 remove-course\" style=\"cursor: pointer;\"></i>
                    </div>
                    <div class=\"col-md-12 mb-2\">
                        <label for=\"$accountId\" class=\"form-label\">Account<span class=\"text-danger\">*</span></label>
                        <div class=\"form-group\">
                            <select id=\"$accountId\" name=\"account_select_id[]\" class=\"form-select select2\" data-allow-clear=\"true\" data-placeholder=\"Select Account\">
                                <option value=\"\">Select an account</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class=\"d-flex align-items-center gap-3\">
                    <div class=\"form-check\">
                        <input class=\"form-check-input\" type=\"checkbox\" value=\"\" id=\"$chkAccStaffId\" checked>
                        <label class=\"form-check-label\" for=\"$chkAccStaffId\"> Staff </label>
                    </div>
                    <div class=\"form-check\">
                        <input class=\"form-check-input\" type=\"checkbox\" value=\"\" id=\"$chkAccTeacherId\" checked>
                        <label class=\"form-check-label\" for=\"$chkAccTeacherId\"> Teacher </label>
                    </div>
                    <div class=\"form-check\">
                        <input class=\"form-check-input\" type=\"checkbox\" value=\"\" id=\"$chkAccStudentId\" checked>
                        <label class=\"form-check-label\" for=\"$chkAccStudentId\"> Student </label>
                    </div>
                </div>
            </li>";
    
        return response()->json([
            'html' => $addAccount,
            'counter' => $counter + 1 // Increment the counter
        ]);
    }    
    

    public function sent()
    {
        $send_list = 0;
        return view(view_admin.'.notification.sent', compact('send_list'));
    }

    public function default()
    {
        return view(view_admin.'.notification.default');
    }

    public function sendNotification(Request $request)
    {
        $validatedData = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
            'subject.required' => 'The subject field is required.',
            'message.required' => 'The message field is required.',
        ]);
    
        $filePath = null;
        // Handle file upload if a file is attached
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('uploads', 'public');
            // Save the file path or process it as needed
        }
    
        // Process the rest of the form data
        $subject = $validatedData['subject'];
        $message = $validatedData['message'];
    
        // Store the notification data in the database or perform other actions
    
        // Return a JSON response with the subject, message, and uploaded file path
        return response()->json([
            'success' => true,
            'message' => 'Notification sent successfully!',
            'data' => [
                'subject' => $subject,
                'message' => $message,
                'file_path' => $filePath
            ]
        ]);
    }    
    
}
