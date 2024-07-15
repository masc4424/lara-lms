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
