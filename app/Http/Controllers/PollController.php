<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Session;

use App\Course;
use App\QuestionModel;
use App\QuestionOptionModel;
use App\MediaTypeModel;
use App\CourseContentModel;
use App\CourseStructureContentSessionModel;
use App\Models\PollSettingsModel;
use App\Models\PollContentModel;
use App\Models\ActivityLog;
class PollController extends Controller
{
  public function create(Request $request)
  {
    $slug = $request->segments();
    $this->data['cid'] = isset($slug[2]) && !empty($slug[2]) ? $slug[2] : NULL;
    $this->data['sid'] = isset($slug[3]) && !empty($slug[3]) ? $slug[3] : NULL;
    if($request->isMethod('post')) {
      $insertPollSettingsData = [
        'name'                    =>  $request->questions[1]['title'],
        'client_id'               =>  Auth::User()->client_id,
        'created_by'              =>  Auth::User()->id,
      ];
      $poll_settings_id = PollSettingsModel::insertGetId($insertPollSettingsData);
      ActivityLog::create_activity_log('create', 'Poll Settings', $poll_settings_id);         
      $parent_id = 0;
      $sequence_number = 1;
      foreach($request->questions as $question)
      {
        $question_id = $this->addPollQuestion($question);
        $insertPollContentData = [
          'content_ref'             =>  'q',
          'content_ref_id'          =>  $question_id,
          'ref_nature'              =>  (isset($question['allow_multiple_answers']) ? 'msq' : 'mcq'),
          'parent_id'               =>  $parent_id,
          'sequence_number'         =>  $sequence_number,
          'poll_settings_id'        =>  $poll_settings_id,
          'created_by'              =>  Auth::User()->id,
          'client_id'               =>  Auth::User()->client_id
        ];
        $sequence_number++;
        $parent_id = PollContentModel::insertGetId($insertPollContentData);
        ActivityLog::create_activity_log('create', 'Poll Content', $parent_id);         
      }
      if(!empty($slug[2]) && !empty($slug[3]))
      {
        $this->addCourseContent($slug[2],$slug[3],$insertPollSettingsData['name'],$poll_settings_id);
        Session::flash('success',trans('flash.Added',['module'=>'Poll']));
        Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$insertPollSettingsData['name']]));
        return redirect()->route('poll.settings',[$poll_settings_id,$slug[2],$slug[3]]);
      }
      else
      {
        Session::flash('success',trans('flash.Added',['module'=>'Poll']));
        Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$insertPollSettingsData['name']]));
        return redirect()->route('poll.settings',[$poll_settings_id]);
      }
    }
    else
    {
      if($this->data['cid']) {
        $this->data['course_title'] = Course::find($this->data['cid'])->title;
      }
      $this->data['title'] = 'Poll';
      return view(view_admin.'.poll.create', $this->data);
    }
  }

  public function update(Request $request)
  {
    $slug = $request->segments();
    $this->data['pid'] = $poll_settings_id = $slug[2];
    $this->data['cid'] = isset($slug[3]) && !empty($slug[3]) ? $slug[3] : NULL;
    $this->data['sid'] = isset($slug[4]) && !empty($slug[4]) ? $slug[4] : NULL;
    $this->data['ccid'] = isset($slug[5]) && !empty($slug[5]) ? $slug[5] : NULL;
    if($request->isMethod('post')) {
      $updatePollSettingsData = [
        'name'                    =>  $request->questions[1]['title'],
        'client_id'               =>  Auth::User()->client_id,
        'updated_by'              =>  Auth::User()->id,
      ];
      PollSettingsModel::where('poll_settings_id',$poll_settings_id)->update($updatePollSettingsData);
      ActivityLog::create_activity_log('update', 'Poll Settings', $poll_settings_id);         
      $parent_id = 0;
      $sequence_number = 1;
      foreach($request->questions as $question)
      {
        if(!empty($question['content_id']) && !empty($question['question_id']))
        {
          $question_id = $this->updatePollQuestion($question, $question['question_id']);
          $updatePollContentData = [
            'content_ref'             =>  'q',
            'content_ref_id'          =>  $question_id,
            'ref_nature'              =>  (isset($question['allow_multiple_answers']) ? 'msq' : 'mcq'),
            'parent_id'               =>  $parent_id,
            'sequence_number'         =>  $sequence_number,
            'poll_settings_id'        =>  $poll_settings_id,
            'created_by'              =>  Auth::User()->id,
            'client_id'               =>  Auth::User()->client_id
          ];
          $sequence_number++;
          PollContentModel::where('poll_content_id',$question['content_id'])->update($updatePollContentData);
          ActivityLog::create_activity_log('update', 'Poll Content', $question['content_id']);         
        }
        else
        {
          $question_id = $this->addPollQuestion($question);
          $insertPollContentData = [
            'content_ref'             =>  'q',
            'content_ref_id'          =>  $question_id,
            'ref_nature'              =>  (isset($question['allow_multiple_answers']) ? 'msq' : 'mcq'),
            'parent_id'               =>  $parent_id,
            'sequence_number'         =>  $sequence_number,
            'poll_settings_id'        =>  $poll_settings_id,
            'created_by'              =>  Auth::User()->id,
            'client_id'               =>  Auth::User()->client_id
          ];
          $sequence_number++;
          $insertPollId = PollContentModel::insertGetId($insertPollContentData);
          ActivityLog::create_activity_log('create', 'Poll Content', $insertPollId);         
        } 
      }
      if(!empty($slug[3]) && !empty($slug[4]))
      {
        $this->updateCourseContent($slug[3],$slug[4],$updatePollSettingsData['name'],$poll_settings_id);
        Session::flash('success',trans('flash.Updated',['module'=>'Poll']));
        Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$updatePollSettingsData['name']]));
        return redirect()->route('poll.settings',[$poll_settings_id,$slug[3],$slug[4]]);
      }
    }
    else
    {
      $pollSettings = PollSettingsModel::where('poll_settings_id',$this->data['pid'])->first();
      $this->data['pollQuestions'] = PollContentModel::getPollQuestions($this->data['pid']);
      $this->data['pollTotalQuestions'] = count($this->data['pollQuestions']);
      if($this->data['cid']) {
        $this->data['course_title'] = Course::find($this->data['cid'])->title;
      }
      $this->data['title'] = $pollSettings->name;
      return view(view_admin.'.poll.update', $this->data);
    }
  }

  public function settings(Request $request)
  {
    $slug = $request->segments();
    $this->data['pid'] = $poll_settings_id = $slug[2];
    $this->data['cid'] = isset($slug[3]) && !empty($slug[3]) ? $slug[3] : NULL;
    $this->data['sid'] = isset($slug[4]) && !empty($slug[4]) ? $slug[4] : NULL;
    $this->data['ccid'] = isset($slug[5]) && !empty($slug[5]) ? $slug[5] : NULL;
    $pollSettingsData = PollSettingsModel::where('poll_settings_id',$poll_settings_id)->first();
    if($request->isMethod('post')) {    
      $publish_on = date('Y-m-d H:i:s', strtotime($request->publish_on));
      $expires_at = date('Y-m-d H:i:s', strtotime($request->expires_at));

      // Check if the end_date is before the publish_date
      if ($expires_at < $publish_on) {
          return redirect()->back()
              ->withInput()
              ->withErrors(['expires_at' => 'The expiration date must be after the publish date.']);
      }

      // Check if the time parts are the same (same date but different time allowed)
      $publish_date = date('Y-m-d', strtotime($publish_on));
      $expires_date = date('Y-m-d', strtotime($expires_at));
      if ($publish_date == $expires_date && strtotime($publish_on) == strtotime($expires_at)) {
          return redirect()->back()
              ->withInput()
              ->withErrors(['expires_at' => 'The expiration date and time cannot be exactly the same as the publish date and time.']);
      }
      $input_data = [
        'publish_on'              =>  date('Y-m-d H:i:s',strtotime($request->publish_on)),
        'expires_at'              =>  date('Y-m-d H:i:s',strtotime($request->expires_at)),
        'peer_response'           =>  isset($request->peer_response) ? 'y' : 'n',
        'client_id'               =>  Auth::User()->client_id,
        'updated_by'              =>  Auth::User()->id,
      ];
      PollSettingsModel::where('poll_settings_id',$poll_settings_id)->update($input_data);
      ActivityLog::create_activity_log('update', 'Poll Settings', $poll_settings_id);         
      if(!empty($slug[3]) && !empty($slug[4]))
      {
        Session::flash('success',trans('flash.Updated',['module'=>'Poll Settings']));
        Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$pollSettingsData->name]));
        return redirect()->route('course.content',$slug[3]);
      }
    } else {
      if($this->data['cid']) {
        $this->data['course_title'] = Course::find($this->data['cid'])->title;
      }
      $this->data['pollSettingsData'] = $pollSettingsData;
      $this->data['title'] = 'Poll Settings';
      return view(view_admin.'.poll.settings', $this->data);
    }
  }

  public function delete_question(Request $request)
  {
    if(!empty($request->id)) {
      $pollContent = PollContentModel::find($request->id);
      if($pollContent->content_ref_id)
      {
        $questionId = $pollContent->content_ref_id;
        QuestionOptionModel::where('question_id',$questionId)->delete();
        ActivityLog::create_activity_log('delete', 'Question Option', '-100');         

        QuestionModel::where('question_id',$questionId)->delete();
        ActivityLog::create_activity_log('delete', 'Question', $questionId);         
      }
      ActivityLog::create_activity_log('delete', 'Poll Content', $request->id);         
      $pollContent->delete();
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=> 'Poll Question'])]);
    }
  }

  public function delete_question_option(Request $request)
  {
    if(!empty($request->id)) {
      QuestionOptionModel::where('question_option_id',$request->id)->delete();
      ActivityLog::create_activity_log('delete', 'Question Option', $request->id);         
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=> 'Poll Question Option'])]);
    }
  }

  protected function addPollQuestion($question)
  {
    $insertQuestiondata = [
      'question_type_id'        =>  11,
      'question_type_label_id'  =>  427,
      'question_txt'            =>  trim($question['title']),
      'client_id'               =>  Auth::User()->client_id,
      'created_by'              =>  Auth::User()->id,
    ];
    $questionId = QuestionModel::insertGetId($insertQuestiondata);
    $option_sequence = 1;
    foreach($question['question_options'] as $key => $question_option)
    {
      $this->addPollQuestionOption($questionId, $question_option, $option_sequence);
      $option_sequence++;
    }
    return $questionId;
  }

  protected function updatePollQuestion($question, $questionId)
  {
    $updateQuestiondata = [
      'question_type_id'        =>  11,
      'question_type_label_id'  =>  427,
      'question_txt'            =>  trim($question['title']),
      'client_id'               =>  Auth::User()->client_id,
      'updated_by'              =>  Auth::User()->id,
    ];
    QuestionModel::where('question_id',$questionId)->update($updateQuestiondata);
    ActivityLog::create_activity_log('update', 'Question', $questionId);         

    $option_sequence = 1;
    foreach($question['question_options'] as $key => $question_option)
    {
      if(isset($question['question_options_id'][$key]) && $question['question_options_id'][$key]) {
        $this->updatePollQuestionOption($questionId, $question_option, $option_sequence, $question['question_options_id'][$key]);
        ActivityLog::create_activity_log('update', 'Question Option', $question['question_options_id'][$key]);         
      } else {
        $this->addPollQuestionOption($questionId, $question_option, $option_sequence);
        ActivityLog::create_activity_log('create', 'Question Option', '-100');         
      }
      $option_sequence++;
    }
    return $questionId;
  }

  protected function addPollQuestionOption($questionId, $question_option, $option_sequence)
  {
    $insertQuestionOptionData = [
      'question_id'     =>  $questionId,
      'option_sequence' =>  $option_sequence,
      'option_value'    =>  $question_option,
      'is_correct'      =>  'off',
      'created_by'      =>  Auth::User()->id
    ];
    QuestionOptionModel::insert($insertQuestionOptionData);
  }

  protected function updatePollQuestionOption($questionId, $question_option, $option_sequence, $question_option_id)
  {
    $updateQuestionOptionData = [
      'question_id'     =>  $questionId,
      'option_sequence' =>  $option_sequence,
      'option_value'    =>  $question_option,
      'is_correct'      =>  'off',
      'update_by'      =>  Auth::User()->id
    ];
    QuestionOptionModel::where('question_option_id',$question_option_id)->update($updateQuestionOptionData);
    return true;
  }

  protected function addCourseContent($couese_id,$course_structure_id,$media_title,$media_content)
  {
    $media_type = MediaTypeModel::whereCode('poll')->first();
    $course = Course::find($couese_id);
    $input_content = [
      'media_type_id' => $media_type->media_type_id,
      'media_title' => $media_title,
      'media_content' => $media_content,
      'created_by' => Auth::user()->id
    ];
    $course_content_id = CourseContentModel::insertGetId($input_content);
    $input_content_session = [
      'course_structure_id' => $course_structure_id,
      'course_content_id' => $course_content_id,
      'term_id' => $course->term_id,
      'created_by' => Auth::user()->id
    ];
    CourseStructureContentSessionModel::insertGetId($input_content_session);
  }

  protected function updateCourseContent($couese_id,$course_structure_id,$media_title,$media_content)
  {
    $media_type = MediaTypeModel::whereCode('poll')->first();
    $course = Course::find($couese_id);
    $course_content = CourseContentModel::where('media_type_id',$media_type->media_type_id)->where('media_content',$media_content)->first();
    if(isset($course_content->course_content_id))
    {
      $input_content = [
        'media_title' => $media_title,
        'created_by' => Auth::user()->id
      ];
      $course_content->update($input_content);
    }
  }
}