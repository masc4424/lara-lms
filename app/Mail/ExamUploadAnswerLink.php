<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Auth;

class ExamUploadAnswerLink extends Mailable
{
    use Queueable, SerializesModels;

    public $student_name;
    public $exam_name;
    public $link;
    public $expire_at;
    public $logo_url;
    public $help_email;

    public function __construct($student_name, $exam_name, $link, $expire_at, $logo_url = null, $help_email = null)
    {
        $this->student_name = $student_name;
        $this->exam_name = $exam_name;
        $this->link = $link;
        $this->expire_at = $expire_at;
        $this->logo_url = $logo_url ?? 'default-logo.png';
        $this->help_email = $help_email ?? '';
    }

    public function build()
    {
        return $this->view('email.exam_link')  // Use view() not markdown()
                    ->subject('Exam Answer Sheet Upload Link - ' . $this->exam_name)
                    ->with([
                        'student_name' => $this->student_name,
                        'exam_name' => $this->exam_name,
                        'link' => $this->link,
                        'expire_at' => $this->expire_at,
                        'logo_url' => $this->logo_url,
                        'help_email' => $this->help_email
                    ]);
    }
}