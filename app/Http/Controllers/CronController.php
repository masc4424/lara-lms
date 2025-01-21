<?php

namespace App\Http\Controllers;

use App\Quiz;
use Illuminate\Http\Request;
use App\User;
use File;
use Image;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Validator;
use Session;
use DB;

class CronController extends Controller
{
  public function onBoardStudentEmail()
  {   
      $user_type = 'student';
      try{
       $bcc_recipients = DB::table('users')->where('has_onboarding_mail_sent','n')->where('user_type','s')->limit(200)->pluck('email')->toArray();
       //dd($bcc_recipients);

        $mail_status = User::sendBulkOnboardEmailByCron($bcc_recipients,$user_type);
        User::whereIn('email',$bcc_recipients)->update(['has_onboarding_mail_sent' => 'y']);
        return 1;       
      }
      catch(\Swift_TransportException $e){
        return redirect()->back()->withErrors('Email has not sent due to wrong configuration. Please contact to the Administrator');
      }
  }
}
