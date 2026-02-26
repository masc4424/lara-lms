<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Illuminate\Support\Facades\File;

use DataTables;
use Validator;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Carbon\Carbon;

use App\AnnouncementModel;
use App\SectionModel;
use App\Course;
use App\Terms;
use App\CommonModel;
use App\Models\ActivityLog;

use App\Helpers\ImageHelper;

class CourseAnnouncementController extends Controller
{
  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */
  // public function __construct()
  // {
  //   if(!file_exists(AWS_PATH.'/announcements')){
  //     File::makeDirectory(AWS_PATH.'/announcements');
  //   }
  // }

  public function index(Request $request, $id)
  {
    if ($request->ajax()) {

          $user_id = Auth::user()->id;
          $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
          // Subquery for section
          $sectionSubquery = AnnouncementModel::from('adm_tran_announcements as a')
              ->leftJoin('adm_trn_course_user as cu', function($join) use($user_id) {
                  $join->on('cu.course_id', '=', 'a.course_id')
                      ->on('cu.section_id', '=', 'a.section_id')
                      ->where('cu.user_id', '=', $user_id);
              })
              ->whereNotNull('a.section_id')
              ->whereNull('cu.course_user_id')
              ->select('a.announcements_id');

          // Subquery for course
          $courseSubquery = AnnouncementModel::from('adm_tran_announcements as a')
              ->leftJoin('adm_trn_course_user as cu', function($join) use($user_id) {
                  $join->on('cu.course_id', '=', 'a.course_id')
                      ->on('cu.section_id', '=', 'a.section_id')
                      ->where('cu.user_id', '=', $user_id);
              })
              ->whereNotNull('a.section_id')
              ->whereNull('cu.course_user_id')
              ->select('a.announcements_id');

          // Subquery for program
          $programSubquery = AnnouncementModel::from('adm_tran_announcements as a')
              ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'a.university_program_id')
              ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', '=', 'up.university_program_id')
              ->join('courses as c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')
              ->join('adm_trn_term as t', function($join) {
                  $join->on('t.term_id', '=', 'c.term_id')
                      ->where('t.is_active', '=', 'y');
              })
              ->leftJoin('adm_trn_course_user as cu', function($join) use($user_id) {
                  $join->on('cu.course_id', '=', 'c.id')
                      ->where('cu.user_id', '=', $user_id);
              })
              ->whereNull('cu.course_user_id')
              ->select('a.announcements_id');

          // Main query
          $results = AnnouncementModel::from('adm_tran_announcements as a')
              ->leftJoinSub($sectionSubquery, 'section', function($join) {
                  $join->on('section.announcements_id', '=', 'a.announcements_id');
              })
              ->leftJoinSub($courseSubquery, 'course_', function($join) {
                  $join->on('course_.announcements_id', '=', 'a.announcements_id');
              })
              ->leftJoinSub($programSubquery, 'program_', function($join) {
                  $join->on('program_.announcements_id', '=', 'a.announcements_id');
              })
              ->leftJoin('users as u', 'u.id', '=', 'a.created_by')
              ->leftJoin('courses AS c', 'c.id', '=', 'a.course_id')
              ->leftJoin('adm_mst_section AS s', 's.section_id', '=', 'a.section_id')
              ->leftJoin('adm_mst_program AS p', 'p.program_id', '=', 'a.program_id')
              ->leftJoin('adm_mst_university_program AS up', 'up.university_program_id', '=', 'a.university_program_id')
              ->whereNull('section.announcements_id')
              ->whereNull('course_.announcements_id')
              ->whereNull('program_.announcements_id')
              ->where('a.client_id', AUth::user()->client_id)
              ->where('a.course_id', $id);

              if(!empty($parentChildAccount)){
                $results = $results->where(function($con) use($parentChildAccount){
                    $con->whereIn('a.academic_struct_id',$parentChildAccount)->orWhereNull('a.academic_struct_id');
                  });
              }

              if($request->sortby){
                if($request->sortby == 'date_asc') {
                  $results = $results->orderBy('a.publish_on', 'asc');
                } else if($request->sortby == 'date_dsc') {
                  $results = $results->orderBy('a.publish_on', 'desc');
                } else {
                  $results = $results->orderBy('a.publish_on', 'desc');
                }
              }

              if($request->section_id)
              {
                if($request->section_id == 'wos')
                {
                  $results = $results->whereNull('a.section_id');
                }
                else
                {
                  $results = $results->where('a.section_id',$request->section_id);
                  if($request->university_program_id) {
                    $results = $results->where('a.university_program_id', $request->university_program_id);
                  }
                }
              }

              $results = $results->select('cu.course_user_id', 'a.*')
                          ->select(['a.announcements_id', 'a.course_id', 'a.name as title', 'a.description', 'a.is_active', 's.name as section_name','u.full_name as created_by',DB::raw("CONCAT_WS(': ', up.name, s.name) AS section")]);

              if ($request->input('search.value')) {                
                $results = $results->get();
              }
      

      /*$pages = DB::table('adm_tran_announcements as ca')
              ->join('users as u', 'u.id', '=', 'ca.created_by')
              ->leftJoin('adm_mst_section as s', 's.section_id', '=', 'ca.section_id')
              ->where('ca.client_id', Auth::user()->client_id)
              ->where('ca.course_id', $id)
              ->where(function ($query) {
                  $query->where('ca.created_by', Auth::user()->id)
                        ->orWhere(function ($subQuery) {
                            $subQuery->where('ca.created_by', '!=', Auth::user()->id)
                                    ->where('u.user_type', 'op');
                        });
              })
              ->select([
                  'ca.announcements_id',
                  'ca.course_id',
                  'ca.name as title',
                  'ca.description',
                  'ca.is_active',
                  's.name as section_name'
              ])
              ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by");

        if($request->sortby){
          if($request->sortby == 'date_asc') {
            $pages = $pages->orderBy('ca.publish_on', 'asc');
          } else if($request->sortby == 'date_dsc') {
            $pages = $pages->orderBy('ca.publish_on', 'desc');
          } else {
            $pages = $pages->orderBy('ca.publish_on', 'desc');
          }
        }
      
      if($request->section_id)
      {

        if($request->section_id == 'wos')
        {

          $pages = $pages->whereNull('ca.section_id');
        }
        else if($request->section_id == 'All')
        {
          $pages = $pages->where('ca.course_id', $id);
        }
        else
        {
          $pages = $pages->where('ca.section_id',$request->section_id);
        }

      }      
      $pages = $pages->get();*/


      return DataTables::of($results)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->announcements_id.'" data-action="'.route('course.announcement_change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                            <div class="dropdown-divider"></div>
                            <form class="form-delete" id="form_delete_'.$row->announcements_id.'" data-title="'.$row->title.'" action="'.route("teacher.course.delete_announcement",[$row->course_id,$row->announcements_id]).'" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                            </form>
                        </div>
                        </div>';
                $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('course.update_announcement', [$row->course_id,$row->announcements_id]).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Announcement').'"><i class="text-primary ti ti-pencil"></i></a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    } else {
      $this->data['row'] = Course::find($id);

      // $course_sections = DB::table('adm_trn_course_user as cu')
      //                   ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
      //                   ->join('users','users.id','cu.user_id')
      //                   ->where('cu.client_id',Auth::user()->client_id)
      //                   ->where('cu.course_id',$id)
      //                   ->groupBy('cu.section_id')
      //                   ->select(['cu.course_user_id','cu.section_id','sec.name']);
      // $this->data['course_sections'] = $course_sections->get();
      // $this->data['course_sections'] = SectionModel::getSectionListByCourse($id);
      $this->data['course_sections'] = SectionModel::programSection();


      $this->data['title'] = __('adminstaticword.Announcements');
      $this->data['custom_js'] = 'course_announcements.js';
      $this->data['tab_content'] = view(view_teacher.'.course.tabs.announcements', $this->data)->render();
      return view(view_teacher.'.course.form', $this->data);
    }
  }

  public function create(Request $request, $id)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required',
        'section_id' => 'required',
        'publish_on' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $active_term = Terms::where('is_active','y')
                            ->where('client_id',Auth::User()->client_id)
                            ->where('term_type','a')->first();
          // $input = $request->all();
          $sectionData = explode(',', $request->section_id);
          $section_id = $sectionData[0];
          $university_program_id = $sectionData[1] ?? null;

          $input = $request->except('section_id');
          $input['section_id'] = $section_id;
          $input['university_program_id'] = $university_program_id;
          $input['publish_on'] = Carbon::createFromFormat('d-m-Y',$request->publish_on)->format('Y-m-d');
          $input['client_id'] = Auth::User()->client_id;
          $input['term_id'] = !empty($active_term) ? $active_term->term_id : NULL;
          $input['created_by'] = Auth::User()->id;
          $input['course_id'] = $id;
          $data = AnnouncementModel::create($input);
          $data->save();
          $inputId = $data->announcements_id;
          if($request->file('announcement_file')) {
            $file = $request->file('announcement_file');

            $filename = ImageHelper::file_upload($file,'announcements');

            //Update DB Data
            $update_data = array(
              'announcement_file' => $filename,
              'updated_by' => Auth::user()->id
            );
            //Update Query
            $data->update($update_data);
          }
          ActivityLog::create_activity_log('create', 'Announcement', $inputId);
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Announcements')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['id'] = $id;     

      //  $this->data['course_sections'] = SectionModel::getSectionListByCourse($id);
      $this->data['course_sections'] = SectionModel::programSection();

      $formHtml = view(view_teacher.'.course.tabs.form_announcement', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('course.create_announcement', $id)]);
    }
  }

  public function update(Request $request, $id, $pid)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required',
        'section_id' => 'required',
        'publish_on' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $data = AnnouncementModel::findOrFail($pid);
          $announcement_file = $data->announcement_file;
          // $input = $request->all();
          $sectionData = explode(',', $request->section_id);
          $section_id = $sectionData[0];
          $university_program_id = $sectionData[1] ?? null;

          $input = $request->except('section_id');
          $input['section_id'] = $section_id;
          $input['university_program_id'] = $university_program_id;
          $input['publish_on'] = Carbon::createFromFormat('d-m-Y',$request->publish_on)->format('Y-m-d');
          $input['client_id'] = Auth::User()->client_id;
          $input['updated_by'] = Auth::User()->id;
          $input['course_id'] = $id;
          $data->update($input);
          $inputId = $data->announcements_id;
          if($request->file('announcement_file')) {
            $file = $request->file('announcement_file');

            $filename = ImageHelper::file_upload($file,'announcements',$announcement_file);

            //Update DB Data
            $update_data = array(
              'announcement_file' => $filename,
            );
            //Update Query
            $data->update($update_data);
          }
          ActivityLog::create_activity_log('update', 'Announcement', $inputId);
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Announcements')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['id'] = $id;
      // $course_sections = DB::table('adm_trn_course_user as cu')
      //                               ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
      //                               ->join('users','users.id','cu.user_id')
      //                               ->where('cu.client_id',Auth::user()->client_id)
      //                               ->where('cu.course_id',$id)
      //                               ->groupBy('cu.section_id')
      //                               ->select(['cu.course_user_id','cu.section_id','sec.name']);
      // $this->data['course_sections'] = $course_sections->get();
      $this->data['course_sections'] = SectionModel::programSection();
      $this->data['row'] = AnnouncementModel::findOrFail($pid);
      $formHtml = view(view_teacher.'.course.tabs.form_announcement', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('course.update_announcement', [$id, $pid])]);
    }
  }

  public function delete(Request $request, $id, $pid) 
  {
      if ($request->ajax()) {
          DB::beginTransaction();
          try {
              $data = AnnouncementModel::findOrFail($pid);
  
              // Check if the authenticated user is the creator of the announcement
              if ($data->created_by != Auth::user()->id) {
                  return \Response::json(['status' => 'false', 'error' => trans('flash.NoPermission')]);
              }
  
              // Remove the file if it exists
              $announcement_file = $data->announcement_file;
              if (!empty($announcement_file)) {
                if(ImageHelper::file_exists_check('announcements/'.$announcement_file)){
                  ImageHelper::file_remove('announcements',$announcement_file);
                }
              }
  
              $old_data = $data;
              $data->delete();
              ActivityLog::create_activity_log('delete', 'Announcement', $pid);

              DB::commit();
              return \Response::json(['status' => 'true', 'success' => trans('flash.Deleted', ['module' => __('adminstaticword.Announcements')]), 'success_details' => trans('flash.DeletedSuccessfully', ['title' => $old_data->name])]);
          } catch (Exception $e) {
              DB::rollback();
              return \Response::json(['status' => 'false', 'error' => trans('flash.ErrorOccurred')]);
          }
      }
  }
  

  /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_status_active(Request $request)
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
              $data = AnnouncementModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              $inputId = $data->announcements_id;
              ActivityLog::create_activity_log('change status active', 'Announcement', $inputId);
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Announcements'),'title'=>$data->name];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function change_status(Request $request)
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
              $data = AnnouncementModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              $inputId = $data->announcements_id;
              ActivityLog::create_activity_log('change status', 'Announcement', $inputId);
              DB::commit();
							$status_change = ['module'=>__('adminstaticword.Announcements'),'title'=>$data->name];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }     
}
