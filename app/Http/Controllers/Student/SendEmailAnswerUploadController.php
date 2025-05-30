<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\ClientModel;
use App\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\StudentViewSolutionOnboard;
use App\AssignExamStudentModel;


class SendEmailAnswerUploadController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function send_link_to_student(Request $request,$exam_id)
    {
    	//dd(Auth::User()->email);

    	$user_type = 'student';
    	$selectedStudent = array();
    	//$selectedStudent[] = 'sabir.ali@adamastechconsulting.com';
    	$selectedStudent[] = Auth::User()->email;
    	$mail_status = $this->viewSolutionSendSingleOnboardEmail($selectedStudent,$user_type,$exam_id);

    	return response()->json(['success' => 'Mail send successfully.']);
    }

    public function viewSolutionSendSingleOnboardEmail($mail_users, $user_type='Student',$examination_id)
	  {
	      try{

	        $client_details = ClientModel::where('client_id', Auth::User()->client_id)->first();
	        //dd($mail_users[0]);
	        $user = User::where('email', $mail_users[0])->where('is_deleted', 'n')->first();
	        $user_type = 'student';
	        $fname = 'Student';
	        $resetUrl = route('answer_sheet.login',base64_encode($examination_id));
	        $mail_data = [
	          'fname' => $user->fname,
	          'user_type' => $user_type,
	          'client_name'=> $client_details->name,
	          'action' => 'single',
	          'resetUrl' => $resetUrl
	        ];

	        $mail_status = Mail::to($mail_users[0])->send(new StudentViewSolutionOnboard($mail_data));
	        // if(isset($user->id))
	        // {
	        //   AssignExamStudentModel::where('examination_id', '=', $examination_id)
	        // ->where('student_id', '=', $user->id)->update(['is_sent_mail'=>'y']);
	        // }
	       
	        return 1;
	      }
	      catch(\Swift_TransportException $e){
	        return 2;
	      }
	  }

}