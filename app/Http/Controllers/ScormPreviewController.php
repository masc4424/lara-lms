<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Helpers\CourseStructureHelper;
use Validator;
use Auth;
use DB;
use Session;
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
use App\CommonModel;
use App\Models\ActivityLog;
use Carbon\Carbon;
use App\ExaminationModel;
use App\ExaminationConfigurationModel;
use App\Models\ExamLessonPlanSchedule;
use App\Helpers\ImageHelper;
class ScormPreviewController extends Controller
{
//   public function preview(Request $request, $id, $cid)
//   { 
//     if(!(Gate::check('All Permission') || Gate::check('course.structure')))
//     {
//       return redirect()->back()->withErrors(trans('flash.NoPermission'));
//     }
//     $userId = Auth::user()->id;
//     $clientId = Auth::user()->client_id;
//     $this->data['course_structure_content_session_id'] = $cid;
//     $course_structure_content_session_id = $cid;
//     // $course = Course::find($id);
//     $course = Course::where('id', $id)->where('client_id', $clientId)->firstOrFail();    
//     $parentChildAccountwithnull = CommonModel::parentChildAccountStructureWithNull(Auth::User()->last_login_auth_struct);
//     $sections_list = SectionModel::courseSection($id,null,$parentChildAccountwithnull);
//     $parent_id = 0;
//     $section_ids = [];
//     if(count($sections_list)>0 && $course->contain_seperation == 'n') {
//       foreach($sections_list as $each_section) {
//         $section_ids[] = $each_section->section_id;
//       }
//     }
//     $course_structure_content_session = CourseStructureContentSessionModel::getCourseContentBySections('op', $id, $cid, $section_ids);
//     if(!$course_structure_content_session) {
//       return redirect()->route('admin.index')->withErrors(trans('flash.NoPermission'));
//     }
//     $section_id = $course_structure_content_session->section_id;
//     $results = CourseStructureModel::getAllStructuresByLastNode($course_structure_content_session->course_structure_id);
//     $structure_hierarchy = array_map(function ($row) {
//       return $row->course_structure_id;
//     }, $results);    
//     $this->data['row'] = $course;
//     $this->data['title'] = __('adminstaticword.Contents');
//     $this->data['course'] = $course;
//     $this->data['course_structure_content_session'] = $course_structure_content_session;

//     $structures = CourseStructureModel::getCourseStructures('op', $id, $section_id);

//     $navigation_contents = CourseStructureContentSessionModel::getCourseContentsByParentChildStructure('op', $id, $section_id);
//     $contents = array_map(function ($item) {
//       return (array) $item;
//     }, $navigation_contents);
    
//     $this->data['structure_hierarchy'] = CourseStructureHelper::get_structure_tree($id, $structures->toArray(), array(), $contents, $structure_hierarchy, $cid, 'op');    
//     $this->data['content_navigation'] = CourseStructureHelper::get_content_navigation($id, $navigation_contents, $cid, 'op');
//     $scormItem = DB::table('adm_tran_scorm_items')
//         ->whereNotNull('launch_url')
//         ->orderBy('scorm_items_id', 'asc')
//         ->first();


//     $itemId = $scormItem ? ($scormItem->item_id ?: 'item_1') : 'item_1';
    
//     $scormTracking = DB::table('adm_tran_scorm_tracking_data')
//         ->where('course_structure_content_session_id', $cid)
//         ->where('user_id', $userId)
//         ->first();

//     if (!$scormTracking) {
//         $defaultData = json_encode([
//             'cmi.core.lesson_status' => 'not attempted',
//             'cmi.core.lesson_location' => '',
//             'cmi.suspend_data' => '',
//             'cmi.core.score.raw' => '',
//             'cmi.core.score.max' => '100',
//             'cmi.core.score.min' => '0',
//             'cmi.core.exit' => '',
//             'cmi.core.session_time' => '0000:00:00',
//             'cmi.core.total_time' => '0000:00:00'
//         ]);
        
//         DB::table('adm_tran_scorm_tracking_data')->insert([
//             'course_structure_content_session_id' => $cid,
//             'user_id' => $userId,
//             'item_id' => $itemId,
//             'data' => $defaultData,
//             'status' => 'not attempted',
//             'progress' => '0',
//             'suspend_data' => '',
//             'location' => '',
//             'created_by' => $userId,
//             'created_at' => now(),
//             'updated_by' => $userId,
//             'updated_at' => now(),
//             'last_accessed' => now()
//         ]);
        
//         $scormTracking = DB::table('adm_tran_scorm_tracking_data')
//             ->where('course_structure_content_session_id', $cid)
//             ->where('user_id', $userId)
//             ->first();
//     }

//     $this->data['scorm_tracking'] = $scormTracking ? (array) $scormTracking : null;
//     $this->data['scorm_item'] = $scormItem ? (array) $scormItem : null;
//     $this->data['user_id'] = $userId;
//     $this->data['item_id'] = $itemId;
//     $this->data['launch_url'] = $scormItem ? ($scormItem->launch_url ?: 'index_lms.html') : 'index_lms.html';

//     $this->data['custom_js'] = 'scorm_player.js';

//     return view('scorm.scorm_preview', $this->data);

//   }
public function preview(Request $request, $id, $cid)
{ 
    if(!(Gate::check('All Permission') || Gate::check('course.structure')))
    {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }

    $userId = Auth::user()->id;
    $clientId = Auth::user()->client_id;

    $this->data['course_structure_content_session_id'] = $cid;
    $course_structure_content_session_id = $cid;

    $course = Course::where('id', $id)->where('client_id', $clientId)->firstOrFail();    
    $parentChildAccountwithnull = CommonModel::parentChildAccountStructureWithNull(Auth::User()->last_login_auth_struct);
    $sections_list = SectionModel::courseSection($id,null,$parentChildAccountwithnull);

    $section_ids = [];
    if(count($sections_list)>0 && $course->contain_seperation == 'n') {
        foreach($sections_list as $each_section) {
            $section_ids[] = $each_section->section_id;
        }
    }

    $course_structure_content_session = CourseStructureContentSessionModel::getCourseContentBySections('op', $id, $cid, $section_ids);
    if(!$course_structure_content_session) {
        return redirect()->route('admin.index')->withErrors(trans('flash.NoPermission'));
    }

    $section_id = $course_structure_content_session->section_id;
    $results = CourseStructureModel::getAllStructuresByLastNode($course_structure_content_session->course_structure_id);
    $structure_hierarchy = array_map(function ($row) {
        return $row->course_structure_id;
    }, $results);    

    $this->data['row'] = $course;
    $this->data['title'] = __('adminstaticword.Contents');
    $this->data['course'] = $course;
    $this->data['course_structure_content_session'] = $course_structure_content_session;

    $structures = CourseStructureModel::getCourseStructures('op', $id, $section_id);

    $navigation_contents = CourseStructureContentSessionModel::getCourseContentsByParentChildStructure('op', $id, $section_id);
    $contents = array_map(function ($item) {
        return (array) $item;
    }, $navigation_contents);
    
    $this->data['structure_hierarchy'] = CourseStructureHelper::get_structure_tree($id, $structures->toArray(), array(), $contents, $structure_hierarchy, $cid, 'op');    
    $this->data['content_navigation'] = CourseStructureHelper::get_content_navigation($id, $navigation_contents, $cid, 'op');

    $scormContent = DB::table('adm_tran_course_content')
        ->where('course_content_id', $course_structure_content_session->course_content_id)
        ->first();

    $scormVersion = $scormContent ? ($scormContent->scorm_version ?: '1.2') : '1.2';

    $scormItem = DB::table('adm_tran_scorm_items')
        ->whereNotNull('launch_url')
        ->orderBy('scorm_items_id', 'asc')
        ->first();

    $itemId = $scormItem ? ($scormItem->item_id ?: 'item_1') : 'item_1';

    $scormTracking = DB::table('adm_tran_scorm_tracking_data')
        ->where('course_structure_content_session_id', $cid)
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

        DB::table('adm_tran_scorm_tracking_data')->insert([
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

        $scormTracking = DB::table('adm_tran_scorm_tracking_data')
            ->where('course_structure_content_session_id', $cid)
            ->where('user_id', $userId)
            ->first();
    }

    $this->data['scorm_tracking'] = $scormTracking ? (array) $scormTracking : null;
    $this->data['scorm_item'] = $scormItem ? (array) $scormItem : null;
    $this->data['user_id'] = $userId;
    $this->data['item_id'] = $itemId;
    $this->data['launch_url'] = $scormItem ? ($scormItem->launch_url ?: 'index_lms.html') : 'index_lms.html';
    $this->data['scorm_version'] = $scormVersion;  

    $this->data['custom_js'] = 'scorm_player.js';

    return view('scorm.scorm_preview', $this->data);
}

 

  public function getScormProgress(Request $request)
  {
      try {
          $userId = Auth::user()->id;
          $courseStructureContentSessionId = $request->input('course_structure_content_session_id');

          if (!$courseStructureContentSessionId) {
              return response()->json(['success' => false, 'message' => 'Missing course structure content session ID'], 400);
          }

          $tracking = DB::table('adm_tran_scorm_tracking_data')
              ->where('course_structure_content_session_id', $courseStructureContentSessionId)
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

          // Check if tracking record exists
          $exists = DB::table('adm_tran_scorm_tracking_data')
              ->where('course_structure_content_session_id', $courseStructureContentSessionId)
              ->where('user_id', $userId)
              ->exists();

          $now = now();

          if ($exists) {
              // Update existing record
              DB::table('adm_tran_scorm_tracking_data')
                  ->where('course_structure_content_session_id', $courseStructureContentSessionId)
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
              // Create new record
              DB::table('adm_tran_scorm_tracking_data')->insert([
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

}
