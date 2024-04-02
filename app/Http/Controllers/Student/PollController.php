<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
Use Auth;
use Redirect;
use DB;
use Validator;
use Session;

use App\Models\PollSettingsModel;
use App\Models\PollContentModel;
use App\Models\PollUserResponseModel;



class PollController extends Controller
{
  /**
   * Submit vote polling
   * @return json response
   */

  public function savePollVote(Request $request)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'pollContentId' => 'required',
        'questionOptionId' => 'required',
        'isChecked' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        $pollContentId = $request->pollContentId;
        $questionOptionId = $request->questionOptionId;
        $isChecked = $request->isChecked;
        $pollContent = PollContentModel::find($pollContentId);
        $pollRefNature = $pollContent->ref_nature;
        $userId = Auth::user()->id;
        $clientId = Auth::user()->client_id;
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
              return \Response::json(['status' => 'true', 'success'=> 'Response updated successfully']);
            } else {
              PollUserResponseModel::insert($insertData);
              return \Response::json(['status' => 'true', 'success'=> 'Response submitted successfully']);
            }

          break;

          case 'msq':

            $pollUserResponse = PollUserResponseModel::where('poll_content_id',$pollContentId)->where('user_id',$userId)->where('question_option_id',$questionOptionId);
            if($pollUserResponse->exists()) {
              if($isChecked=='false') {
                $pollUserResponse->delete();
                return \Response::json(['status' => 'true', 'success'=> 'Response deleted successfully']);
              }
            } else {
              PollUserResponseModel::insert($insertData);
              return \Response::json(['status' => 'true', 'success'=> 'Response submitted successfully']);
            }

          break;

        }
      }
    }
  }

    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function showpoll_1(Request $request)
    {
      //$this->data['row'] = Course::find($id);
      $this->data['title'] = 'Show Poll';
     // $this->data['custom_js'] = 'course_announcements.js';
      //$this->data['tab_content'] = view(view_student.'.course.tabs.announcements', $this->data)->render();
      return view(view_student.'.poll.showpoll', $this->data);
    }
    public function showpoll_2(Request $request)
    {
      //$this->data['row'] = Course::find($id);
      $this->data['title'] = 'Show Poll';
     // $this->data['custom_js'] = 'course_announcements.js';
      //$this->data['tab_content'] = view(view_student.'.course.tabs.announcements', $this->data)->render();
      return view(view_student.'.poll.showpoll2', $this->data);
    }
    
    

}