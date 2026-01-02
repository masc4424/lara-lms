<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use App\Helpers\CourseStructureHelper;
use Validator;
use Auth;
use DB;
use App\Course;
use App\CourseTemplateModel;
use App\CourseStructureContentSessionModel;
use App\CourseContentModel;
use App\MediaTypeModel;
use App\CourseStructureModel;
use App\CourseStudentModel;
use App\Models\PollSettingsModel;
use App\Models\PollContentModel;
use App\SectionModel;
use App\ExaminationModel;
use App\ExaminationConfigurationModel;
use App\Models\ActivityLog;
use App\Models\TempCopyContent;
use App\Models\ScormItems;
use App\Models\ScormTrackingData;
use App\Models\ExaminationLessonPlanSchedule;


use Carbon\Carbon;

use App\Helpers\ImageHelper;
use App\Models\ExamLessonPlanSchedule;

class CourseContentController extends Controller
{
  /**
   * Show the form for editing the specified resource.
   * @param  $id
   * @return \Illuminate\Http\Response
  */

  public function content(Request $request, $id)
  {
    $userId = Auth::User()->id;
    $course = Course::find($id);
    if ($request->ajax()) {
      $course_template_id = $request->input('template_id');
      $course_structure_id = $request->input('struct_id');
      $section_id = $request->input('section_id');
      $structure_details = CourseStructureModel::join('adm_tran_course_template as ct', 'adm_tran_course_structure.course_template_id', 'ct.course_template_id')
                                               ->where('adm_tran_course_structure.course_structure_id',$course_structure_id);
      $is_leaf_node = 'n';
      if($structure_details->exists()) {
        $is_leaf_node = $structure_details->first(['ct.is_leaf_node'])->is_leaf_node;
      }

      //Get All Course Structure By Course ID and Section ID (When course.contain_seperation = 'n')
      $structures = CourseStructureModel::getCourseStructures('t', $id, $section_id);

      //Get All Course Content By Course ID and Section ID (When course.contain_seperation = 'n')
      $contents = CourseStructureContentSessionModel::getCourseContents('t', $id, $section_id);

      //Get Structure Hierarchy
      $structure_hierarchy = CourseStructureHelper::get_structure_hierarchy($id, $course->course_template_header_id, $structures->toArray(), array(), $contents->toArray(), 't', $course_structure_id, $course_template_id, $is_leaf_node);
      return \Response::json(['html'=>$structure_hierarchy]);
    } else {
      $sections_list = SectionModel::courseSection($id,Auth::user()->id);
      $parent_id = 0;
      $section_id = 0;
      if(count($sections_list)>0 && $course->contain_seperation == 'n') {
        $section_id = $sections_list[0]->section_id;
      }
      $this->data['row'] = $course;
      $this->data['sections_list'] = $sections_list;
      $this->data['title'] = __('adminstaticword.Contents');

      //Get All Course Structure By Course ID and Section ID (When course.contain_seperation = 'n')
      $structures = CourseStructureModel::getCourseStructures('t', $id, $section_id);

      //Get All Course Content By Course ID and Section ID (When course.contain_seperation = 'n')
      $contents = CourseStructureContentSessionModel::getCourseContents('t', $id, $section_id);
      
      //Get Structure Hierarchy
      $this->data['structure_hierarchy'] = CourseStructureHelper::get_structure_hierarchy($id, $course->course_template_header_id, $structures->toArray(), array(), $contents->toArray(), 't', $parent_id);
      //dd($this->data['structure_hierarchy']);
      $templates = CourseTemplateModel::where('course_template_header_id',$this->data['row']->course_template_header_id)->orderBy("parent_course_template_id");
      $this->data['template_names'] = '';
      if($templates->count()>0) { 
        $template_names = $templates->pluck('name')->toArray();
        $this->data['template_names'] = implode(', ',$template_names);
      }
      $this->data['templates'] = $templates->get();
      $this->data['custom_js'] = 'course_contents.js';
      $this->data['tab_content'] = view(view_teacher.'.course.tabs.contents', $this->data)->render();
      return view(view_teacher.'.course.form', $this->data);
    }
  }

  public function content_structure(Request $request, $id, $sid=NULL)
  {
    $this->data['id'] = $id;
    if($sid){
      $this->data['row'] = CourseStructureModel::findOrFail($sid);
    }
    $formHtml = view(view_teacher.'.course.tabs.form_structure', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('coursestructure.store')]);
  }

  public function content_data(Request $request, $id, $sid, $cid=NULL)
  {
    $this->data['id'] = $id;
    $this->data['type'] = $request->type;
    if($cid){
      $this->data['row'] = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                                                            ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                                                            ->where('course_structure_content_session_id', '=' ,$cid)
                                                            ->first(['course_structure_content_session_id','course_structure_id','media_title','media_content','media_path','code']);
      $this->data['type'] = $this->data['row']->code;
    }
    $structure = CourseStructureModel::find($sid);
    $parent_course_structure_id = $structure->parent_course_structure_id;
    $structure_hierarchy[] = $structure->title;
    while($parent_course_structure_id>0) {
      $temp_structure = CourseStructureModel::find($parent_course_structure_id);
      $parent_course_structure_id = $temp_structure->parent_course_structure_id;
      $structure_hierarchy[] = $temp_structure->title;
    }
    $structure_hierarchy = array_reverse($structure_hierarchy);
    $this->data['breadcrumb'] = implode(' > ',$structure_hierarchy);
    $this->data['course'] = Course::find($id);
    $this->data['structure'] = $structure;
    //dd($structure->toArray());
    // if($request->type=='all') {
    //   $this->data['media_types'] = MediaTypeModel::where('is_active', '=', 'y')->orderBy('ordering','asc')->get();
    // } else {
    //   $this->data['media_types'] = MediaTypeModel::where('code', '=', $request->type)->first();
    // }
    if($request->type=='all') {
      $mediaTypes = MediaTypeModel::where('is_active', '=', 'y')->orderBy('ordering','asc')->get();
 
      $filteredMediaTypes = $mediaTypes->filter(function ($mediaType) {
          return permissionCheck('media_type_' . $mediaType->code);
      });
      $this->data['media_types'] = $filteredMediaTypes;
    } else {
      $this->data['media_types'] = MediaTypeModel::where('code', '=', $request->type)->first();
    }
    $formHtml = view(view_teacher.'.course.tabs.form_content', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('coursestructure.store_content',$id)]);
  }

  public function view_content(Request $request, $id, $cid)
  {
    $userId = Auth::user()->id;
    $clientId = Auth::user()->client_id;
    $this->data['course_structure_content_session_id'] = $cid;
    $course_structure_content_session_id = $cid;
    $course = Course::find($id);
    $sections_list = SectionModel::courseSection($id,Auth::user()->id);
    $section_ids = [];
    if(count($sections_list)>0 && $course->contain_seperation == 'n') {
      foreach($sections_list as $each_section) {
        $section_ids[] = $each_section->section_id;
      }
    }
    $course_structure_content_session = CourseStructureContentSessionModel::getCourseContentBySections('t', $id, $cid, $section_ids);
    if(!$course_structure_content_session) {
      return redirect()->route('admin.index')->withErrors(trans('flash.NoPermission'));
    }
    $section_id = $course_structure_content_session->section_id;
    $structure = CourseStructureModel::find($course_structure_content_session->course_structure_id);
    $parent_course_structure_id = $structure->parent_course_structure_id;
    $structure_hierarchy[] = $structure->course_structure_id;
    while($parent_course_structure_id>0) {
      $temp_structure = CourseStructureModel::find($parent_course_structure_id);
      $parent_course_structure_id = $temp_structure->parent_course_structure_id;
      $structure_hierarchy[] = $temp_structure->course_structure_id;
    }   
    $this->data['row'] = $course;
    $this->data['title'] = __('adminstaticword.Contents');
    $this->data['breadcrumbs'] = array_reverse($structure_hierarchy);
    $this->data['course_structure_content_session'] = $course_structure_content_session;
    $this->data['custom_js'] = 'course_contents1.js';
    $this->data['course'] = $course;
    $this->data['course_id'] = $id;
    
    //Get All Course Structure By Course ID and Section ID (When course.contain_seperation = 'n')
    $structures = CourseStructureModel::getCourseStructures('t', $id, $section_id);

    //Get All Course Content By Course ID and Section ID (When course.contain_seperation = 'n')
    $contents = CourseStructureContentSessionModel::getCourseContents('t', $id, $section_id);

    $this->data['structure_hierarchy'] = CourseStructureHelper::get_structure_tree($id, $structures->toArray(), array(), $contents->toArray(), $structure_hierarchy, $cid, 't');
    $navigation_contents = CourseStructureContentSessionModel::getCourseContentsByParentChildStructure('t', $id, $section_id);
    $this->data['content_navigation'] = CourseStructureHelper::get_content_navigation($id, $navigation_contents, $cid, 't');
    $scormContent = CourseContentModel::where('course_content_id', $course_structure_content_session->course_content_id)
              ->first();

    $scormVersion = $scormContent ? ($scormContent->scorm_version ?: '1.2') : '1.2';
    $this->data['scorm_version'] = $scormVersion; 
    if($course_structure_content_session->code == 'scorm') {
        $scormItem = ScormItems::where('course_content_id', $course_structure_content_session->course_content_id) // Make sure this matches your database structure
            ->whereNotNull('launch_url')
            ->orderBy('scorm_items_id', 'asc')
            ->first();

        $itemId = $scormItem ? ($scormItem->item_id ?: 'item_1') : 'item_1';
        
        $scormTracking = ScormTrackingData::where('course_structure_content_session_id', $cid)
            ->where('user_id', $userId)
            ->first();

        if (!$scormTracking) {
            $defaultData = json_encode([
                'cmi.core.lesson_status' => 'not attempted',
                'cmi.core.lesson_location' => '',
                'cmi.suspend_data' => '',
                'cmi.core.score.raw' => '',
                'cmi.core.score.max' => '100',
                'cmi.core.score.min' => '0',
                'cmi.core.exit' => '',
                'cmi.core.session_time' => '0000:00:00',
                'cmi.core.total_time' => '0000:00:00'
            ]);
            
            ScormTrackingData::create([
                'course_structure_content_session_id' => $cid,
                'user_id' => $userId,
                'item_id' => $itemId,
                'data' => $defaultData,
                'status' => 'not attempted',
                'progress' => '0',
                'suspend_data' => '',
                'location' => '',
                'created_by' => $userId,
                'created_at' => now(),
                'updated_by' => $userId,
                'updated_at' => now(),
                'last_accessed' => now()
            ]);
            
            $scormTracking = ScormTrackingData::where('course_structure_content_session_id', $cid)
                ->where('user_id', $userId)
                ->first();
        }

        $this->data['scorm_tracking'] = $scormTracking ? (array) $scormTracking : null;
        $this->data['scorm_item'] = $scormItem ? (array) $scormItem : null;
        $this->data['user_id'] = $userId;
        $this->data['item_id'] = $itemId;
        //$this->data['launch_url'] = $scormItem ? ($scormItem->launch_url ?: 'index_lms.html') : 'index_lms.html';
        $folder = $course_structure_content_session->media_path;  
        $launch_url = $scormItem ? ($scormItem->launch_url ? $scormItem->launch_url : 'index_lms.html') : 'index_lms.html';

        $filepath = 'scorm_packages/' . $folder . '/' . $launch_url;
        //dd($filepath);
        $client_id = Auth::user()->client_id;

        $scormUrl = ImageHelper::file_get_path($filepath);
        $this->data['launch_url'] = $launch_url; 
        $this->data['scorm_file_url'] = $scormUrl;
        $this->data['encrypted_url'] = Crypt::encryptString($id.'/'.$cid.'/'.$userId);

        
       
        
        return view(view_teacher.'.course.view_scorm', $this->data);
    }
    else if($course_structure_content_session->code == 'poll')
    {
      $this->data['total_students_by_course'] = CourseStudentModel::where('client_id',$clientId)->where('course_id',$id)->count();
      $pollSettings = PollSettingsModel::where('poll_settings_id',$course_structure_content_session->media_content)->first();
      $this->data['pollQuestions'] = PollContentModel::getPollVoting($course_structure_content_session->media_content,$userId);
      //dd($this->data['pollQuestions']);
      $this->data['pollTotalQuestions'] = count($this->data['pollQuestions']);
      $this->data['custom_js'] = 'poll_response.js';

      $expirationDate = Carbon::parse($pollSettings->expires_at);
      $isPollExpired = Carbon::parse($pollSettings->expires_at)->lessThanOrEqualTo(Carbon::now());
      $this->data['isPollExpired'] = $isPollExpired;

      if (!$isPollExpired) {
        $remainingTime = $expirationDate->diff(Carbon::now());
    
        if ($remainingTime->y > 0) {
            $this->data['pollExpirationMessage'] = "Expiring for students in " . $remainingTime->y . " year(s)";
        } elseif ($remainingTime->m > 0) {
            $this->data['pollExpirationMessage'] = "Expiring for students in " . $remainingTime->m . " month(s)";
        } elseif ($remainingTime->d > 0) {
            $this->data['pollExpirationMessage'] = "Expiring for students in " . $remainingTime->d . " day(s)";
        } elseif ($remainingTime->h > 0) {
            $this->data['pollExpirationMessage'] = "Expiring for students in " . $remainingTime->h . " hour(s)";
        } elseif ($remainingTime->i > 0) {
            $this->data['pollExpirationMessage'] = "Expiring for students in " . $remainingTime->i . " minute(s)";
        } else {
            $this->data['pollExpirationMessage'] = "Expiring soon!";
        }
      } else {
        $this->data['pollExpirationMessage'] = "Expired for students";
      }

      return view(view_teacher.'.course.view_poll', $this->data);
    }
    else if($course_structure_content_session->code == 'quiz' || $course_structure_content_session->code == 'assignment')
    {
      $examination_id = (int) $course_structure_content_session->media_content;
      $exam_config_id = ExaminationModel::where('examination_id', $examination_id)
                                  ->value('exam_configuration_id'); 

      //dd($exam_config_id);

      $this->data['exam_config'] = ExaminationConfigurationModel::where('examination_configuration_id',$exam_config_id)->first();
      // $expirationDate = Carbon::parse($this->data['exam_config']->end_date);

      // if(!ExamLessonPlanSchedule::where(['course_structure_content_session_id' => $course_structure_content_session_id, 'client_id' => Auth::user()->client_id])->exists())
      // {
      //   return redirect()->route('teacher.course.content',$id)->withErrors('No Schedule Time created for this '.ucfirst($course_structure_content_session->code));
      // }

      // $content_exam_details = ExamLessonPlanSchedule::where(['course_structure_content_session_id' => $course_structure_content_session_id, 'client_id' => Auth::user()->client_id])->first();
      //  $expirationDate = Carbon::parse($content_exam_details->end_time);

      // $isExpired = Carbon::parse($content_exam_details->end_time)->lessThanOrEqualTo(Carbon::now());

      // $this->data['isExpired'] = $isExpired;

      // if (!$isExpired) {
      //   $remainingTime = $expirationDate->diff(Carbon::now());
    
      //   if ($remainingTime->y > 0) {
      //       $this->data['expirationMessage'] = "Expiring for students in " . $remainingTime->y . " year(s)";
      //   } elseif ($remainingTime->m > 0) {
      //       $this->data['expirationMessage'] = "Expiring for students in " . $remainingTime->m . " month(s)";
      //   } elseif ($remainingTime->d > 0) {
      //       $this->data['expirationMessage'] = "Expiring for students in " . $remainingTime->d . " day(s)";
      //   } elseif ($remainingTime->h > 0) {
      //       $this->data['expirationMessage'] = "Expiring for students in " . $remainingTime->h . " hour(s)";
      //   } elseif ($remainingTime->i > 0) {
      //       $this->data['expirationMessage'] = "Expiring for students in " . $remainingTime->i . " minute(s)";
      //   } else {
      //       $this->data['expirationMessage'] = "Expiring soon!";
      //   }
      // } else {
      //   $this->data['expirationMessage'] = "Expired for students";
      // }

      return view(view_teacher.'.course.view_content', $this->data);
    }
    else
    {
      return view(view_teacher.'.course.view_content', $this->data);
    }
  }

    public function getScormProgress(Request $request)
  {
      try {
          $userId = Auth::user()->id;
          $courseStructureContentSessionId = $request->input('course_structure_content_session_id');

          if (!$courseStructureContentSessionId) {
              return response()->json(['success' => false, 'message' => 'Missing course structure content session ID'], 400);
          }

          $tracking = ScormTrackingData::where('course_structure_content_session_id', $courseStructureContentSessionId)
              ->where('user_id', $userId)
              ->first();
          

          return response()->json($tracking ?: []);
      } catch (\Exception $e) {
          \Log::error('SCORM Progress Retrieve Error:', [
              'error' => $e->getMessage(),
              'trace' => $e->getTraceAsString()
          ]);
          
          return response()->json([
              'success' => false, 
              'message' => 'Failed to retrieve progress: ' . $e->getMessage()
          ], 500);
      }
  }
  

  public function saveScormProgress(Request $request)
  {
      try {
          $userId = Auth::user()->id;
          $courseStructureContentSessionId = $request->input('course_structure_content_session_id');
          $itemId = $request->input('item_id');
          $data = $request->input('data', '{}');
          $status = $request->input('status', 'incomplete');
          $score = $request->input('score');
          $progress = $request->input('progress', '0');
          $suspendData = $request->input('suspend_data', '');
          $location = $request->input('location', '');

          $exists = ScormTrackingData::where('course_structure_content_session_id', $courseStructureContentSessionId)
              ->where('user_id', $userId)
              ->exists();

          $now = now();

          if ($exists) {
              ScormTrackingData::where('course_structure_content_session_id', $courseStructureContentSessionId)
                  ->where('user_id', $userId)
                  ->update([
                      'data' => $data,
                      'status' => $status,
                      'score' => $score,
                      'progress' => $progress,
                      'suspend_data' => $suspendData,
                      'location' => $location,
                      'updated_by' => $userId,
                      'updated_at' => $now,
                      'last_accessed' => $now
                  ]);
          } else {
              ScormTrackingData::create([
                  'course_structure_content_session_id' => $courseStructureContentSessionId,
                  'user_id' => $userId,
                  'item_id' => $itemId,
                  'data' => $data,
                  'status' => $status,
                  'score' => $score,
                  'progress' => $progress,
                  'suspend_data' => $suspendData,
                  'location' => $location,
                  'created_by' => $userId,
                  'created_at' => $now,
                  'updated_by' => $userId,
                  'updated_at' => $now,
                  'last_accessed' => $now
              ]);
              
          }

          return response()->json([
              'success' => true,
              'message' => 'Progress saved successfully'
          ]);
      } catch (\Exception $e) {
          \Log::error('SCORM Save Progress Error:', [
              'error' => $e->getMessage(),
              'trace' => $e->getTraceAsString()
          ]);

          return response()->json([
              'success' => false,
              'message' => 'Failed to save progress: ' . $e->getMessage()
          ], 500);
      }
  }

  public function delete_structure(Request $request, $id, $sid)
  {
    $structure = CourseStructureModel::find($sid);
    $template = CourseTemplateModel::where('course_template_id', '=' ,$structure->course_template_id)->first();
    if($template->is_leaf_node=='y')
    {
      $countContent = CourseStructureContentSessionModel::where('course_structure_id', '=' ,$sid)->count();
      if($countContent>0) {
        return \Response::json(['error'=> 'Remove all content first']);
      } else {
        $old_data = $structure;
        $structure->delete();
        ActivityLog::create_activity_log('delete', 'Course Structure', $sid);
        return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=> $template->name]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=> $old_data->title])]);
      }
    }
    else
    {
      $old_data = $structure;
      $countChildStructure = CourseStructureModel::where('parent_course_structure_id', '=' ,$sid)->count();
      if($countChildStructure>0) {
        return \Response::json(['error'=> 'Remove all items from '.$old_data->title.' first']);
      } else {
        $structure->delete();
        ActivityLog::create_activity_log('delete', 'Course Structure', $sid);
        return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=> $template->name]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=> $old_data->title])]);
      }
    }

    
    return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=> 'Content']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=> 'Chapter'])]);
  }

  public function delete_content(Request $request, $id, $cid)
  {
    if($request->ajax()) 
    {
      DB::beginTransaction();
			try {
					$data = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                                                    ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                                                    ->where('course_structure_content_session_id', '=' ,$cid)
                                                    ->first(['course_structure_content_session_id','adm_tran_course_content.course_content_id','media_title','media_path']);
          $content_data = CourseContentModel::where('course_content_id', $data->course_content_id);
          // Remove if file exist
          $media_path = $data->media_path;
          if(!empty($media_path)){
            if(ImageHelper::file_exists_check($media_path)){
              ImageHelper::file_remove('course_content',$media_path);
            }
          }
					$old_data = $data;
					$data->delete();
          ActivityLog::create_activity_log('delete', 'Course Structure Content Session', $cid);
          $content_data->delete();
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=> 'Content']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=> $old_data->media_title])]);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
    }
  }

  public function get_course_structure(Request $request)
  {
    $id = $request->id;
    $course_structure_id = !empty($request->course_structure_id) ? $request->course_structure_id : 0;
    $section_id = !empty($request->section_id) ? $request->section_id : NULL;
    $course = Course::find($id);
    if(!$section_id && $course->contain_seperation == 'n')
    {
      $section_lists = SectionModel::courseSection($id,Auth::user()->id);
      if(count($section_lists)>0)
      {
        $optionHtml = '<option value="">'.__('adminstaticword.Select').' '.__('adminstaticword.Section').'</option>';
        foreach($section_lists as $section)
        {
          $optionHtml .= '<option value="'.$section->section_id.'">'.$section->name.'</option>';
        }
        return \Response::json(['html'=>$optionHtml,'structure_hierarchy'=>false]);
      }
    }
    //Get All Course Structure By Course ID and Section ID (When course.contain_seperation = 'n')
    $structures = CourseStructureModel::getCourseStructures('t', $id, $section_id);

    //Get All Course Content By Course ID and Section ID (When course.contain_seperation = 'n')
    $contents = CourseStructureContentSessionModel::getCourseContents('t', $id, $section_id);
    
    $structure_hierarchy = CourseStructureHelper::get_structure_hierarchy_copy($course->course_template_header_id, $structures->toArray(), array(), $contents->toArray(), 'op', $course_structure_id);

    return \Response::json(['html'=>$structure_hierarchy,'structure_hierarchy'=>true]);
  }

  public function copy_content(Request $request)
  {
    if($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'content_id' => 'required|array|min:1',
      ]);
      if($validator->fails()) {
        if($request->ajax()) {
          return \Response::json(['errors'=>$validator->errors()]);
        } else {
          return back()->withErrors($validator)->withInput();
        }
      }
      DB::beginTransaction();
      try {
        CourseStructureContentSessionModel::where('created_by', Auth::User()->id)->where('is_recent','1')->update(['is_recent' => NULL]);
        $temp_copy_content = TempCopyContent::where('user_id',Auth::User()->id);
        if($temp_copy_content->exists()) {
          TempCopyContent::where('user_id',Auth::User()->id)->delete();
        }
        $input_data = [];
        foreach($request->content_id as $content_id)
        {
          $input_data[] = [
            'course_structure_content_session_id' => $content_id,
            'user_id' => Auth::User()->id,
            'action'  => 'c',
            'created_by' => Auth::User()->id
          ];
        }
        TempCopyContent::insert($input_data);
        DB::commit();
        if($request->ajax()) {
          return \Response::json(['success'=> true, 'redirect_url' => route('teacher.course.copy_content')]);
        } else {
          return redirect()->route('teacher.course.copy_content');
        }
      } catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
    } else {
      $this->data['contents'] = CourseStructureContentSessionModel::from('adm_tran_course_structure_content_session as cscs')
                                  ->join('adm_trn_temp_copy_content as cpy_con','cpy_con.course_structure_content_session_id','cscs.course_structure_content_session_id')
                                  ->join('adm_tran_course_content as cc', 'cscs.course_content_id', '=', 'cc.course_content_id')
                                  ->where('cpy_con.user_id',Auth::User()->id)
                                  ->selectRaw("GROUP_CONCAT(cc.media_title SEPARATOR  ',') as media_title")
                                  ->first();
      $this->data['terms'] = Course::join('adm_trn_course_user as cu', 'cu.course_id', 'courses.id')
                                   ->join('adm_trn_term as t', 't.term_id', 'courses.term_id')
                                   ->where('t.is_active', 'y')
                                   ->where('cu.user_id', Auth::User()->id)
                                   ->where('courses.client_id', Auth::User()->client_id)
                                   ->groupBy('courses.term_id')
                                   ->select(['t.term_id', 't.term_name','t.is_admission'])
                                  ->get();
      $this->data['title'] = 'Copy Content';
      $this->data['action'] = 'copy';
      return view(view_teacher.'.course.copy_move_content', $this->data);
    }
  }

  public function move_content(Request $request)
  {
    if($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'content_id' => 'required|array|min:1',
      ]);
      if($validator->fails()) {
        if($request->ajax()) {
          return \Response::json(['errors'=>$validator->errors()]);
        } else {
          return back()->withErrors($validator)->withInput();
        }
      }
      DB::beginTransaction();
      try {
        CourseStructureContentSessionModel::where('created_by', Auth::User()->id)->where('is_recent','1')->update(['is_recent' => NULL]);
        $temp_course_structure_content_session_id = CourseStructureContentSessionModel::from('adm_tran_course_structure_content_session AS cscs')
                                                            ->join('adm_trn_temp_copy_content as temp_cc', 'temp_cc.course_structure_content_session_id', '=', 'cscs.course_structure_content_session_id')
                                                            ->where('temp_cc.user_id', Auth::user()->id)
                                                            ->where('temp_cc.action', 'm')
                                                            ->pluck('cscs.course_structure_content_session_id');
        if(!empty($temp_course_structure_content_session_id)) {
          CourseStructureContentSessionModel::whereIn('course_structure_content_session_id', $temp_course_structure_content_session_id)->delete();
        }
        $temp_copy_content = TempCopyContent::where('user_id',Auth::User()->id);
        if($temp_copy_content->exists()) {
          TempCopyContent::where('user_id',Auth::User()->id)->delete();
        }
        $input_data = [];
        foreach($request->content_id as $content_id)
        {
          $input_data[] = [
            'course_structure_content_session_id' => $content_id,
            'user_id' => Auth::User()->id,
            'action'  => 'm',
            'created_by' => Auth::User()->id
          ];
        }
        TempCopyContent::insert($input_data);
        DB::commit();
        if($request->ajax()) {
          return \Response::json(['success'=> true, 'redirect_url' => route('teacher.course.move_content')]);
        } else {
          return redirect()->route('teacher.course.move_content');
        }
      } catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
    } else {
      $this->data['contents'] = CourseStructureContentSessionModel::from('adm_tran_course_structure_content_session as cscs')
                                  ->join('adm_trn_temp_copy_content as cpy_con','cpy_con.course_structure_content_session_id','cscs.course_structure_content_session_id')
                                  ->join('adm_tran_course_content as cc', 'cscs.course_content_id', '=', 'cc.course_content_id')
                                  ->where('cpy_con.user_id',Auth::User()->id)
                                  ->selectRaw("GROUP_CONCAT(cc.media_title SEPARATOR  ',') as media_title")
                                  ->first();
      $this->data['courses'] =  Course::join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
                        ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                        ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                        ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                        ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
                        ->leftJoin('users as u','cu.user_id','u.id')
                        ->where('courses.client_id', '=' , Auth::User()->client_id)
                        ->where('adm_trn_term.is_active','y')
                        ->select(['courses.id', 'course_code', 'title'])
                        ->groupBy('courses.id')
                        ->get();
      $this->data['title'] = 'Move Content';
      $this->data['action'] = 'move';
      return view(view_teacher.'.course.copy_move_content', $this->data);
    }
  }

  public function paste_content(Request $request)
  {
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
        'action' => 'required',
        'course_structure_id' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
            $course_structure_id = $request->course_structure_id;
            $course = CourseStructureModel::from('adm_tran_course_structure as cs')->join('courses as c','c.id','cs.course_id')->where('cs.course_structure_id',$course_structure_id)->first('c.*');
            $contents = CourseStructureContentSessionModel::from('adm_tran_course_structure_content_session as cscs')
                                ->join('adm_trn_temp_copy_content as cpy_con','cpy_con.course_structure_content_session_id','cscs.course_structure_content_session_id')
                                ->join('adm_tran_course_content as cc', 'cscs.course_content_id', '=', 'cc.course_content_id')
                                ->selectRaw("GROUP_CONCAT(cc.media_title SEPARATOR  ',') as media_title")
                                ->first();
            DB::statement("INSERT INTO adm_tran_course_structure_content_session(
                            course_structure_id,
                            course_content_id,
                            term_id,
                            is_active,
                            is_recent,
                            created_by
                          )
                          SELECT
                            ".$course_structure_id." AS course_structure_id,
                            cscs.course_content_id,
                            ".$course->term_id.",
                            'n' as is_active,
                            '1' as is_recent,
                            ".Auth::user()->id." AS created_by
                          FROM
                            adm_tran_course_structure_content_session AS cscs
                          JOIN adm_trn_temp_copy_content AS temp_cc ON temp_cc.course_structure_content_session_id = cscs.course_structure_content_session_id
                          WHERE temp_cc.user_id = ".Auth::user()->id);
            DB::commit();
            if($request->action=='move') {
              return \Response::json(['status' => 'true', 'success'=> trans('flash.Moved',['module'=>__('adminstaticword.Content')]), 'success_details'=> trans('flash.MovedSuccessfully',['title'=>$contents->media_title])]);
            } else {
              return \Response::json(['status' => 'true', 'success'=> trans('flash.Copied',['module'=>__('adminstaticword.Content')]), 'success_details'=> trans('flash.CopiedSuccessfully',['title'=>$contents->media_title])]);
            }
        }   
        catch(Exception $e) {   
            DB::rollback(); 
            return back();
        }
      }
    }
  }

  public function undo_content(Request $request)
  {
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
        'action' => 'required',
        'course_structure_id' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
            $course_structure_id = $request->course_structure_id;
            $contents = CourseStructureContentSessionModel::from('adm_tran_course_structure_content_session as cscs')
                                ->join('adm_trn_temp_copy_content as cpy_con','cpy_con.course_structure_content_session_id','cscs.course_structure_content_session_id')
                                ->join('adm_tran_course_content as cc', 'cscs.course_content_id', '=', 'cc.course_content_id')
                                ->selectRaw("GROUP_CONCAT(cc.media_title SEPARATOR  ',') as media_title")
                                ->first();
            CourseStructureContentSessionModel::where('created_by', Auth::User()->id)->where('course_structure_id', $course_structure_id)->where('is_recent','1')->delete();
            DB::commit();
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Content')]), 'success_details'=> trans('flash.Deleted',['title'=>$contents->media_title])]);
        }   
        catch(Exception $e) {   
            DB::rollback(); 
            return back();
        }
      }
    }
  }

  public function change_content_status(Request $request)
  {
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {

          $contentSession = CourseStructureContentSessionModel::findOrFail($request->id);

          $mediaCode = CourseContentModel::join('adm_mst_media_type as mt', 'mt.media_type_id', '=', 'adm_tran_course_content.media_type_id')
              ->where('adm_tran_course_content.course_content_id', $contentSession->course_content_id)
              ->value('mt.code');


          if (in_array($mediaCode, ['quiz', 'assignment'])) {

              $isScheduled = ExaminationLessonPlanSchedule::where(
                  'course_structure_content_session_id',
                  $request->id
              )->exists();

              if (!$isScheduled) {
                  return response()->json([
                      'error' => 'You need to first schedule this content before publishing.'
                  ]);
              }
          }
          DB::beginTransaction();
          try {
              $data = CourseStructureContentSessionModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change content status', 'Course Content', $request->id);


              if(isset($request->exid) && ($request->exid != ""))
              {
                ExaminationModel::where('examination_id', $request->exid)->update(['is_active' => $request->status]);
                ActivityLog::create_activity_log('change status', 'Exam', $request->exid);
              }
               if ($request->status == 'y') {

                  $courseStructure = CourseStructureModel::find($data->course_structure_id);
                   $examination = ExaminationLessonPlanSchedule::where('course_structure_content_session_id', $request->id)
                      ->first();

                  // dd($examination);
                  $var_examination_id = $request->exid ?? ($examination->examination_id ?? null);
                  
                  
                  $var_course_id = $courseStructure->course_id;
                  $var_lib_id = $courseStructure->course_structure_id;
                  $var_created_by = auth()->id();
                  $var_cscs_id = $request->id;

                 
                  DB::statement("CALL cour_exam_examascontain_part2(?, ?, ?, ?)", [
                      $var_examination_id,
                      $var_course_id,
                      $var_lib_id,
                      $var_created_by
                  ]);


                  DB::statement("CALL exam_paper_alocation_exam_id(?)", [
                      $var_examination_id
                  ]);
              }
              
              $content = CourseContentModel::where('course_content_id', '=' ,$data->course_content_id)->first();
              DB::commit();
              $status_change = ['module'=> 'Content','title'=> $content->media_title];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusPublished', $status_change) : trans('flash.StatusUnpublished', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function change_structure_status(Request $request)
  {
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $data = CourseStructureModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $return_saved = $data->save();
              ActivityLog::create_activity_log('change structure status', 'Course Structure', $request->id);
              $template = CourseTemplateModel::where('course_template_id', '=' ,$data->course_template_id)->first();
              DB::commit();
              $status_change = ['module'=> $template->name,'title'=>$data->title];
              //return response()->json(['success' => ($data->status == '1') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
              if($data->is_active == 'y')
              {
                return response()->json(['success' => trans('flash.StatusPublished', $status_change)]);
              }
              else
              {
                return response()->json(['success' => trans('flash.StatusUnpublished', $status_change)]);
              }
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }
       
}
