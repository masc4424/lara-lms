<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;
use Validator;
use App\Models\Api\ReportModel;

use App\Helpers\ImageHelper;

class ReportController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}

	public function getExaminationReport(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
      $user_details = Auth::User();
			$userId = $user_details->id;
      $userType = getUserTypeByAPI($userId);
			
      if($userType == 's') {
        $validator = Validator::make($request->all(), [
          'examId' => 'required',
        ]);
      } else {
        $validator = Validator::make($request->all(), [
          'examId' => 'required',
          'studentId' => 'required'
        ]);
      }
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
        if($userType == 's') {
          $userId = Auth::user()->id;
        } else {
          $userId = $request->studentId;
        }
				$examId = $request->examId;
				$reportData = ReportModel::getExaminationReport($examId,$userId);
				if($reportData && isset($reportData['myRank']))
				{
					$rankLists = [];
					if(!empty($reportData['rankLists']))
					{
						foreach($reportData['rankLists'] as $key => $rankList)
						{
							$user_img = (!empty($rankList->user_img) && ImageHelper::file_exists_check('profile_img/'.$rankList->user_img)) ? ImageHelper::file_get_path('profile_img/'.$rankList->user_img) : NULL;
							$rankLists[] = [
								'rank' => (int)($key+1),
								'studentName' => (string)$rankList->full_name,
								'studentImage' => $user_img,
								'score' => (string)$rankList->get_marks
							];
						}
					}
					$this->data = [
						'resultStatus' => !empty($reportData['myRank']) && ((float) $reportData['myRank']->pass_marks <= (float) $reportData['myRank']->get_marks) ? 'Pass' : 'Fail',
						'totalDuration' => !empty($reportData['examInfo']) ? (string)(int)$reportData['examInfo']->total_duration : "0",
						'myDuration' => !empty($reportData['myRank']) ? (string)(int)$reportData['myRank']->my_duration : "0",
						'myRank' => !empty($reportData['myRank']) ? (int)$reportData['myRank']->student_rank : 0,
						'myScore' => !empty($reportData['myRank']) ? (string) $reportData['myRank']->get_marks : "0.00",
						'highestScore' => !empty($reportData['highestRank']) ? (string) $reportData['highestRank']->get_marks : "0.00",
						'totalScore' => !empty($reportData['myRank']) ? (string)$reportData['myRank']->total_marks : "0.00",
						'maxAttemptQuestions' => !empty($reportData['examInfo']) ? (string)$reportData['examInfo']->max_attempt_question : "0",
						'passMarks' => !empty($reportData['examInfo']) ? (string)$reportData['examInfo']->pass_marks : "0",
						'attempted' => !empty($reportData['myRank']) ? (string)$reportData['myRank']->attempted : "0",
						'correct' => !empty($reportData['myRank']) ? (string)$reportData['myRank']->get_correct : "0",
						'partiallyCorrect' => !empty($reportData['myRank']) ? (string)$reportData['myRank']->get_pertial_correct : "0",
						'incorrect' => !empty($reportData['myRank']) ? (string)$reportData['myRank']->get_incorrect : "0",
						'notAttempted' => (!empty($reportData['examInfo']) && !empty($reportData['myRank'])) ? (string)($reportData['examInfo']->max_attempt_question - $reportData['myRank']->attempted) : "0",
						'correctPercentage' => (!empty($reportData['examInfo']) && !empty($reportData['myRank']) && $reportData['examInfo']->max_attempt_question) ? (string)(round(round(($reportData['myRank']->get_correct*100)/$reportData['examInfo']->max_attempt_question))) : "0",
						'incorrectPercentage' => (!empty($reportData['examInfo']) && !empty($reportData['myRank']) && $reportData['examInfo']->max_attempt_question) ? (string)(round(round(($reportData['myRank']->get_incorrect*100)/$reportData['examInfo']->max_attempt_question))) : "0",
						'attemptedPercentage' => (!empty($reportData['examInfo']) && !empty($reportData['myRank']) && $reportData['examInfo']->max_attempt_question) ? (string)round(($reportData['myRank']->attempted*100)/$reportData['examInfo']->max_attempt_question) : "0",
						'notAttemptedPercentage' => (!empty($reportData['examInfo']) && !empty($reportData['myRank'])) ? (string)(round(round((($reportData['examInfo']->max_attempt_question - $reportData['myRank']->attempted)*100)/$reportData['examInfo']->max_attempt_question))) : "0",
						'accuracyPercentage' => (!empty($reportData['myRank'])  && (int)$reportData['myRank']->attempted>0) ? (string)round(($reportData['myRank']->get_correct*100)/$reportData['myRank']->attempted) : "0",
						'percentile' => (!empty($reportData['myRank']) && (int)$reportData['myRank']->total_marks>0) ? (string)round($reportData['myRank']->get_marks/$reportData['myRank']->total_marks * 100) : "0",
						'rankLists' => $rankLists 
					];
					return $this->sendResponse($this->data,'', 'object');
				}
				else
				{
					return $this->sendError('No data found', 204);
				}
			}
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

	public function getCourseReport(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'programId' => 'required',
				'semesterId' => 'required',
				'termId' => 'required',
				'courseId' => 'required'
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
				$userId = Auth::user()->id;
				$programId = $request->programId;
				$semesterId = $request->semesterId;
				$termId = $request->termId;
				$courseId = $request->courseId;
				$reportData = ReportModel::getCourseReport($userId,$programId,$semesterId,$termId,$courseId);
				if($reportData)
				{
					$attempted = !empty($reportData['overallRecords']) ? $reportData['overallRecords']->total_number_question - $reportData['overallRecords']->not_attem : NULL;
					$this->data = [
						'courseExams' => !empty($reportData['courseExams']) ? $reportData['courseExams'] : NULL,
						'correctPercentage' => !empty($reportData['overallRecords']) ? (string)(round(round(($reportData['overallRecords']->correct_answer*100)/$reportData['overallRecords']->total_number_question))) : "0",
						'incorrectPercentage' => !empty($reportData['overallRecords']) ? (string)(round(round(($reportData['overallRecords']->in_correct_answer*100)/$reportData['overallRecords']->total_number_question))) : "0",
						'notAttemptedPercentage' => !empty($reportData['overallRecords']) ? (string)(round(round(($reportData['overallRecords']->not_attem*100)/$reportData['overallRecords']->total_number_question))) : "0",
						'accuracyPercentage' => !empty($reportData['overallRecords']) && $attempted ? (string)(round(round(($reportData['overallRecords']->correct_answer*100)/$attempted))) : "0",
					];
				}
			} 
			return $this->sendResponse($this->data,'', 'object');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

	public function getExamLeaderboardReport(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'programId' => 'required',
				'semesterId' => 'required',
				'termId' => 'required',
				'courseId' => 'required'
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
				$userId = Auth::user()->id;
				$programId = $request->programId;
				$semesterId = $request->semesterId;
				$termId = $request->termId;
				$courseId = $request->courseId;
				$reportData = ReportModel::getExamLeaderboardReport($userId,$programId,$semesterId,$termId,$courseId);
				if($reportData)
				{
					$examLeaderboardLists = [];
					if(!empty($reportData['examLeaderboardList']))
					{
						foreach($reportData['examLeaderboardList'] as $key => $value)
						{
							$examLeaderboardLists[] = [
								'rank' => ($key+1),
								'studentName' => (string)$value->full_name,
								'score' => $value->weightage
							];
						}
					}
					$this->data = [
						'myRank' =>  !empty($reportData['myExamLeaderboard']) ? (int)$reportData['myExamLeaderboard']->student_rank : NULL,
						'myScore' =>  !empty($reportData['myExamLeaderboard']) ? $reportData['myExamLeaderboard']->weightage : NULL,
						'examLeaderboardList' => $examLeaderboardLists
					];
				}
			} 
			return $this->sendResponse($this->data,'', 'object');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

	public function getTermReport(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'programId' => 'required',
				'semesterId' => 'required',
				'termId' => 'required',
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
				$userId = Auth::user()->id;
				$programId = $request->programId;
				$semesterId = $request->semesterId;
				$termId = $request->termId;
        $default_course_img = default_course_image_api();
        $default_course_img = $default_course_img ? $default_course_img : NULL;
				$reportData = ReportModel::getTermReport($userId,$programId,$semesterId,$termId);
				if($reportData)
				{
					$overAllPercentage = 0;
					$totalReadPercentage = 0;
					$totalPercentage = 0;
					$termReportLists = [];
					if(!empty($reportData['termReportLists']))
					{
						foreach($reportData['termReportLists'] as $key => $value)
						{
              if(is_null($value->preview_image)){
                $preview_image = NULL;
              } else {
                if(ImageHelper::file_exists_check('course/'.$value->preview_image)) {
                  $preview_image = ImageHelper::file_get_path('course/'.$value->preview_image);
                } else {
                  $preview_image = $default_course_img;
                }
              }

							$termReportLists[] = [
								'courseId'	 => (string)$value->course_id,
								'courseName' => (string)$value->title,
								'courseCode' => (string)$value->course_code,
                'courseImage' => $preview_image,
								'courseProgressPercentage' => (string)round($value->total_red_performance_percentage),
								'contentViewed' => (string)$value->contain_read_count,
								'totalContent' => (string)$value->total_content,
								'examGiven' => (string)$value->total_attemp_exam,
								'totalExam' => (string)$value->total_exam,
								'quizGiven' => (string)$value->total_attemp_quize,
								'totalQuiz' => (string)$value->total_quize,
								'assignmentGiven' => (string)$value->total_attemp_asessment,
								'totalAssignment' => (string)$value->total_asessment,
							];
							$totalReadPercentage = $totalReadPercentage + $value->total_red_performance; 
  						$totalPercentage = $totalPercentage + $value->total_percentage; 
						}
					}
					if($totalPercentage>0)
					{
						$overAllPercentage = $totalReadPercentage * 100 / $totalPercentage;
					}
					$this->data = [
						'overAllPercentage' => (string)round($overAllPercentage),
						'termReportLists' => $termReportLists
					];
				}
			} 
			return $this->sendResponse($this->data,'', 'object');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

	public function getAttendanceReport(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'programId' => 'required',
				'semesterId' => 'required',
				'termId' => 'required',
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
				$userId = Auth::user()->id;
				$programId = $request->programId;
				$semesterId = $request->semesterId;
				$termId = $request->termId;
        $default_course_img = default_course_image_api();
        $default_course_img = $default_course_img ? $default_course_img : NULL;
				$reportData = ReportModel::getAttendanceReport($userId,$programId,$semesterId,$termId);
				if($reportData)
				{
					$attendanceLists = [];
					if(isset($reportData['attendanceLists']) && $reportData['attendanceLists'])
					{
						foreach($reportData['attendanceLists'] as $attendance)
						{
              if(is_null($attendance->preview_image)){
                $preview_image = NULL;
              } else {
                if(ImageHelper::file_exists_check('course/'.$attendance->preview_image)) {
                  $preview_image = ImageHelper::file_get_path('course/'.$attendance->preview_image);
                } else {
                  $preview_image = $default_course_img;
                }
              }

							$attendanceLists[] = [
								'courseName' => (string)$attendance->title,
								'courseCode' => (string)$attendance->course_code,
                'courseImage' => $preview_image,
								'myAttendance' => (string)$attendance->prasent,
								'totalClass' => (string)$attendance->total_class,
								'attendancePercentage' => ($attendance->total_class) ? (string)(round($attendance->prasent*100/$attendance->total_class)) : "0",
								'requiredAttendancePercentage' => "75"
							];
						}
					}
					$this->data = [
            'totalClass' => (!empty($reportData['overallAttendance']) && $reportData['overallAttendance']->total_class) ? (string)$reportData['overallAttendance']->total_class : "0",
						'overallAttendancePercentage' => (!empty($reportData['overallAttendance']) && $reportData['overallAttendance']->total_class) ? (string)(round($reportData['overallAttendance']->prasent*100/$reportData['overallAttendance']->total_class)) : "0",
						'requiredAttendancePercentage' => "75",
						'attendanceLists' => $attendanceLists
					];
				}
			} 
			return $this->sendResponse($this->data,'', 'object');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

}