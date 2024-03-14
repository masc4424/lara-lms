<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Course;
use App\QuestionModel;
use App\QuestionOptionModel;
use App\MediaTypeModel;
use App\CourseContentModel;
use App\CourseStructureContentSessionModel;
use App\Models\PollSettingsModel;
use App\Models\PollContentModel;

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
      }
      if(!empty($slug[2]) && !empty($slug[3]))
      {
        $this->addContent($slug[2],$slug[3],$insertPollSettingsData['name'],$poll_settings_id);
        Session::flash('success',trans('flash.Added',['module'=>'Poll']));
        Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$insertPollSettingsData['name']]));
        return redirect()->route('course.content',$slug[2]);
      }
      else
      {
        return redirect()->route('poll.update',$poll_settings_id);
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
    if($request->isMethod('post')) {
      $updatePollSettingsData = [
        'name'                    =>  $request->questions[1]['title'],
        'client_id'               =>  Auth::User()->client_id,
        'updated_by'              =>  Auth::User()->id,
      ];
      PollSettingsModel::where('poll_settings_id',$poll_settings_id)->update($updatePollSettingsData);
      $parent_id = 0;
      $sequence_number = 1;
      foreach($request->questions as $question)
      {
        if(isset($question['content_id']) && $question['content_id'])
        {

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
          PollContentModel::insertGetId($insertPollContentData);
        } 
      }
      if(!empty($slug[2]) && !empty($slug[3]))
      {
        $this->addContent($slug[2],$slug[3],$insertPollSettingsData['name'],$poll_settings_id);
      }
      return redirect()->route('poll.create',[$slug[2],$slug[3]]);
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
    $this->data['pid'] = $slug[2];
    $this->data['cid'] = isset($slug[3]) && !empty($slug[3]) ? $slug[3] : NULL;
    $this->data['lid'] = isset($slug[4]) && !empty($slug[4]) ? $slug[4] : NULL;
    if($this->data['cid']) {
      $this->data['course_title'] = Course::find($this->data['cid'])->title;
    }
    $this->data['title'] = 'Poll Settings';
    return view(view_admin.'.poll.settings', $this->data);
  }

  public function delete_content(Request $request)
  {
    if(!empty($request->id)) {
      $pollContent = PollContentModel::find($request->id);
      if($pollContent->content_ref_id)
      {
        $questionId = $pollContent->content_ref_id;
        QuestionOptionModel::where('question_id',$questionId)->delete();
        QuestionModel::where('question_id',$questionId)->delete();
      }
      $pollContent->delete();
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=> 'Poll Question deleted successfully'])]);
    }
    
  }

  protected function addPollQuestion($question)
  {
    $insertQuestionData = [
      'question_type_id'        =>  11,
      'question_type_label_id'  =>  427,
      'question_txt'            =>  trim($question['title']),
      'client_id'               =>  Auth::User()->client_id,
      'created_by'              =>  Auth::User()->id,
    ];
    $questionId = QuestionModel::insertGetId($insertQuestionData);
    $option_sequence = 1;
    foreach($question['question_options'] as $question_option)
    {
      $insertQuestionOptionData = [
        'question_id'     =>  $questionId,
        'option_sequence' =>  $option_sequence,
        'option_value'    =>  $question_option,
        'is_correct'      =>  'off',
        'created_by'      =>  Auth::User()->id
      ];
      QuestionOptionModel::insert($insertQuestionOptionData);
      $option_sequence++;
    }
    return $questionId;
  }

  protected function addContent($couese_id,$course_structure_id,$media_title,$media_content)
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

    public function pollquestion()
    {
        $this->data['title'] = 'Poll Question';
       // $this->data['custom_js'] = 'course_settings.js';
       // $this->data['tab_content'] = view(view_admin.'.course.tabs.settings', $this->data)->render();
        return view(view_admin.'.poll.pollquestion', $this->data);
    }

    public function pollquestionDetails()
    {
        $this->data['title'] = 'Poll Question';
       // $this->data['custom_js'] = 'course_settings.js';
       // $this->data['tab_content'] = view(view_admin.'.course.tabs.settings', $this->data)->render();
        return view(view_admin.'.poll.pollquestiondetails', $this->data);
    }
}