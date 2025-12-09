<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;
use Validator;
use App\Models\Api\PollModel;
use App\Models\PollUserResponseModel;
use App\CourseStudentModel;

use App\Helpers\ImageHelper;
use App\Models\ActivityLog;

class PollController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}

  public function getPoll(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
      $user_details = Auth::User();
			$userId = $user_details->id;
      $userType = getUserTypeByAPI($userId);
			$clientId = $user_details->client_id;

      $validator = Validator::make($request->all(), [
        'course_id' => 'required',
				'poll_id' => 'required',
			]);
      if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
      else
			{
        $poll_id = $request->poll_id;
        $course_id = $request->course_id;
        $total_students = CourseStudentModel::where('client_id',$clientId)->where('course_id',$course_id)->count();
        $poll_details = DB::table('adm_mst_poll_settings')->where('poll_settings_id', $poll_id)->first();
        $poll_questions = PollModel::getPollVoting($poll_id,$userId);
        $polls = [];
        foreach($poll_questions as $key => $poll_question)
        {
          $options = [];
          for($i=1; $i<=$poll_question->maxoption; $i++)
          {
            $option_id = 'option_id_'.$i; 
            $option_value = 'option_'.$i;
            $option_checked_id = 'option_checked_'.$i;
            $option_total_voting = 'option_total_'.$i;
            $option_users = 'option_user_'.$i;
            $option_users_arr = explode(',',$poll_question->$option_users);
            $voting_users = [];
            if($poll_question->$option_users>0)
            {
              foreach($option_users_arr as $option_user)
              {
                $vote_user = explode('|',$option_user);
                $image_path = NULL;
                if(!empty($vote_user[1]) && ImageHelper::file_exists_check('profile_img/'.$vote_user[1])) {
                  $image_path = ImageHelper::file_get_path('profile_img/'.$vote_user[1]);
                }
                $voting_users[] = array(
                  'name'  => $vote_user[0],
                  'profile_image' => $image_path,
                  'vote_date' => $vote_user[2]
                );
              }
            }
            

            $options[] = array(
              'option_id' => $poll_question->$option_id,
              'option_value' => $poll_question->$option_value,
              'is_checked' => ($poll_question->$option_id==$poll_question->$option_checked_id) ? 'y' : 'n',
              'total_vote' => $poll_question->$option_total_voting,
              'voting_users' => $voting_users
            );
          }

          $polls[] = array(
            'poll_content_id' => $poll_question->poll_content_id,
            'question_type' => $poll_question->question_type,
            'question_txt' => $poll_question->question_txt,
            'total_options' => $poll_question->maxoption,
            'options' => $options
          );
        }
        $this->data = array(
          'total_students' => $total_students,
          'publish_on' => $poll_details->publish_on,
          'expires_at' => $poll_details->expires_at,
          'peer_response' => $poll_details->peer_response,
          'polls' => $polls
        );
        return $this->sendResponse($this->data, '', 'array');
      }
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

  public function savePollVote(Request $request)
  {
    if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'pollContentId' => 'required',
        'questionOptionId' => 'required',
        'isChecked' => 'required',
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{       
				$pollContentId = $request->pollContentId;
        $questionOptionId = $request->questionOptionId;
        $isChecked = $request->isChecked;
        $pollContent = PollModel::find($pollContentId);
        $pollRefNature = $pollContent->ref_nature;
        $userId = Auth::User()->id;
        $clientId = Auth::User()->client_id;
        $insertData = [
          'poll_content_id' => $pollContentId,
          'user_id' => $userId,
          'question_option_id' => $questionOptionId,
          'created_by' => $userId,
          'client_id' => $clientId
        ];

        $updateData = [
          'question_option_id' => $questionOptionId,
          'updated_by' => $userId
        ];

        switch($pollRefNature)
        {
          case 'mcq':

            $pollUserResponse = PollUserResponseModel::where('poll_content_id',$pollContentId)->where('user_id',$userId);
            if($pollUserResponse->exists()) {
              $pollUserResponse->update($updateData);
              /*Activity Log Start*/
              $logInfo['referral_id'] = Auth::user()->id;
              $logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
              $logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
              ActivityLog::create_activity_logAPI('poll response update', 'Poll', $logInfo);
              /*Activity Log End*/
            } else {
              PollUserResponseModel::insert($insertData);
              /*Activity Log Start*/
              $logInfo['referral_id'] = Auth::user()->id;
              $logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
              $logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
              ActivityLog::create_activity_logAPI('poll response create', 'Poll', $logInfo);
              /*Activity Log End*/
            }

          break;

          case 'msq':

            $pollUserResponse = PollUserResponseModel::where('poll_content_id',$pollContentId)->where('user_id',$userId)->where('question_option_id',$questionOptionId);
            if($pollUserResponse->exists()) {
              if($isChecked=='false') {
                $pollUserResponse->delete();
                /*Activity Log Start*/
                $logInfo['referral_id'] = Auth::user()->id;
                $logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
                $logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
                ActivityLog::create_activity_logAPI('poll response update', 'Poll', $logInfo);
                /*Activity Log End*/
              }
            } else {
              PollUserResponseModel::insert($insertData);
              /*Activity Log Start*/
              $logInfo['referral_id'] = Auth::user()->id;
              $logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
              $logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
              ActivityLog::create_activity_logAPI('poll response create', 'Poll', $logInfo);
              /*Activity Log End*/
            }

          break;

        }

        return $this->sendResponse('','', 'array');
			}
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 
  }

}