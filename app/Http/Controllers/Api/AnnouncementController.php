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
			$courseId = $request->has('courseId') ? $request->get('courseId')  : NULL;
			$page = $request->has('pageNo') ? $request->get('pageNo') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 20;
			$results = AnnouncementModel::getAnnouncements(Auth::user()->id, Auth::user()->user_type, $courseId, $page, $limit);
			$this->data = array();
			$this->data['numberOfPages'] =  ceil($results['total_record']/$limit);
			foreach($results['announcements'] as $result)
			{
				$attachment = '';
				$attachmentType = '';
				if($result->announcement_file) {
					$attachment = URL::to('/').AWS_PATH_SHOW.'/announcements/'.$result->announcement_file;
					$attachmentType = pathinfo(basename($result->announcement_file), PATHINFO_EXTENSION);
				}
				$this->data['lists'][] = array(
					"title" => $result->name,
					"content"		=> $result->description,
					'attachment' => $attachment,
					'attachmentType' => $attachmentType
				);
			}
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

}