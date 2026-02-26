<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

use DB;

use Illuminate\Support\Facades\Auth;

class StudentViewSolutionOnboard extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

        $exam_screen_nameSetting = DB::table('adm_client_settings_value')->where('client_id', Auth::user()->client_id)->first();

        if($exam_screen_nameSetting->exam_screen_name == 'vels_exam')
        {
            $subject = 'Welcome to Exam Management System';
        }
        else
        {
            $subject = 'Welcome to Arivoo LMS';
        }

        return $this->markdown($this->user['action']=='bulk' ? 'email.StudentViewSolutionOnboardBulk' : 'email.StudentViewSolutionOnboardSingle')
        ->subject($subject)
        ->with([
                'user',$this->user,
                'exam_screen_nameSetting' => $exam_screen_nameSetting
                ]);
    }
}
