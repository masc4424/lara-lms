<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ExamUploadAnswerLink extends Mailable
{
    use Queueable, SerializesModels;

    public $student_name;
    public $exam_name;
    public $link;
    public $expire_at;

    public function __construct($student_name, $exam_name, $link, $expire_at)
    {
        $this->student_name = $student_name;
        $this->exam_name = $exam_name;
        $this->link = $link;
        $this->expire_at = $expire_at;
    }

    public function build()
    {
        // Get client settings if needed
        $exam_screen_nameSetting = DB::table('adm_client_settings_value')
            ->where('client_id', Auth::user()->client_id ?? 1)
            ->first();

        return $this->markdown('email.exam_link')  // Change from ->view() to ->markdown()
                    ->subject('Exam Upload Link - ' . $this->exam_name)
                    ->with([
                        'student_name' => $this->student_name,
                        'exam_name' => $this->exam_name,
                        'link' => $this->link,
                        'expire_at' => $this->expire_at,
                        'exam_screen_nameSetting' => $exam_screen_nameSetting
                    ]);
    }
}