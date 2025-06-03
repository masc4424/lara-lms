<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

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
        return $this->markdown($this->user['action']=='bulk' ? 'email.StudentViewSolutionOnboardBulk' : 'email.StudentViewSolutionOnboardSingle')
        ->subject('Welcome to Exam Management System')
        ->with('user',$this->user);
    }
}
