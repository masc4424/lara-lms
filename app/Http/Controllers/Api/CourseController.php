<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;
use App\Models\Api\CourseModel;
use App\Helpers\CourseStructureHelper;

class CourseController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}

	public function getCourseContentDetails(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$courseId = $request->courseId;
			$templates = CourseModel::getCourseTemplates($courseId);
			$structures = CourseModel::getCourseStructures($courseId);
			$contents = CourseModel::getCourseContents($courseId);
			$this->data['labels'] = CourseStructureHelper::get_structure_tree_api($templates, $structures, $contents);
			// $this->data = [
			// 	"labels" => [
			// 		"labelName" => "Module",
			// 		"labelhasContent" => false,
			// 		"labelList" => [ 
			// 			[
			// 				"title" => "Module 1",
			// 				"Completion_percentage" => "87",
			// 				"labels" => [
			// 					"labelName" => "Chapter",
			// 					"labelhasContent" => true,
			// 					"labelList" => [ 
			// 						[
			// 							"title" => "Chapter 1",
			// 							"Completion_percentage" => "87",
			// 							"contents" => [
			// 								[
			// 									"contentId" => "1",
			// 									"contentName" => "Introduction of Basic Math",
			// 									"contentType" => "url",
			// 								],
			// 								[
			// 									"contentId" => "2",
			// 									"contentName" => "Complex Numbers",
			// 									"contentType" => "video",
			// 								]
			// 							]
			// 						],
			// 						[
			// 							"title" => "Chapter 2",
			// 							"Completion_percentage" => "87",
			// 							"contents" => [
			// 								[
			// 									"contentId" => "3",
			// 									"contentName" => "Introduction of Basic Math",
			// 									"contentType" => "url",
			// 								],
			// 								[
			// 									"contentId" => "4",
			// 									"contentName" => "Complex Numbers",
			// 									"contentType" => "video",
			// 								]
			// 							]
			// 						],
			// 					]
			// 				]
			// 			],
			// 		]
			// 	]
			// ];
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

}