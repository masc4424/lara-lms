<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;
use Validator;
use App\Models\Api\AnnouncementModel;
use App\Models\Api\AnnouncementUserModel;
use App\Models\ActivityLog;
use App\Helpers\ImageHelper;

class AnnouncementController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}

	public function getAnnouncements(Request $request)
	{
		try {
      $user_details = Auth::User();
			$userId = $user_details->id;
      $userType = getUserTypeByAPI($userId);
			$clientId = $user_details->client_id;

			$courseId = $request->has('courseId') ? $request->get('courseId')  : NULL;
			$page = $request->has('pageNo') ? $request->get('pageNo') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 20;
			$results = AnnouncementModel::getAnnouncements($userId, $userType, $courseId, $page, $limit);
			$this->data = array();
			$this->data['numberOfPages'] =  ceil($results['total_record']/$limit);
			foreach($results['announcements'] as $result)
			{
				$attachment = '';
				$attachmentType = '';
				if($result->announcement_file) {
					$attachment = ImageHelper::file_get_path('announcements/'.$result->announcement_file);
					$attachmentType = pathinfo(basename($result->announcement_file), PATHINFO_EXTENSION);
				}
				$this->data['lists'][] = array(
					"announcements_id" => (int)$result->announcements_id,
					"course_name" => $result->course_name,
					"title" => $result->name,
					"content"		=> $result->description,
					'attachment' => $attachment,
					'attachmentType' => $attachmentType,
					'is_read' => $result->is_seen == null ? 'n' : 'y',
					'expires_on' => date('d-m-Y', strtotime($result->expires_on)),
					'publish_on' => date('d-m-Y', strtotime($result->publish_on))
				);
			}
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

	public function changeAnnouncementStatus(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'announcements_id' => 'required'
    ]);
    if($validator->fails()) {
        return $this->sendError('Invalid Input', 403);
    } else {
				$user_id = Auth::user()->id;
        DB::beginTransaction();
        try {
            $count = AnnouncementUserModel::where(["announcements_id" => $request->announcements_id, 'user_id' => $user_id])->count();
						if($count < 1){
							AnnouncementUserModel::insert(["announcements_id" => $request->announcements_id, 'user_id' => $user_id]);
						}
            
            DB::commit();
					/*Activity Log Start*/
					$logInfo['referral_id'] = Auth::user()->id;
					$logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
					$logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
					ActivityLog::create_activity_logAPI('Announcement Status update', 'Announcement', $logInfo);
					/*Activity Log End*/
          return $this->sendResponse('','', 'array');
        }   
        catch(Exception $e) {   
            DB::rollback(); 
            return $this->sendError('Something went wrong!', 403);
        }
    }
  }


}