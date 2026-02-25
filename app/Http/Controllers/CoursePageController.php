<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;

use DataTables;
use Validator;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;

use App\CoursePageModel;
use App\Course;
use App\Terms;
use App\Models\ActivityLog;
use Carbon\Carbon;


class CoursePageController extends Controller
{
  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */

  public function index(Request $request, $id)
  {
    if ($request->ajax()) {
      $pages = CoursePageModel::from('adm_trn_course_page as cp')
                      ->join('users as u','u.id','cp.created_by')
                      ->where('cp.client_id', Auth::User()->client_id)
                      ->where('cp.course_id', $id)
                      ->select(['course_page_id', 'course_id', 'title', 'content', 'is_active','publish_on'])
                      ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by");
      if($request->sortby){
        if($request->sortby == 'id_desc') {
          $pages = $pages->orderBy('cp.course_page_id', 'desc');
        } else if($request->sortby == 'date_asc') {
          $pages = $pages->orderBy('cp.publish_on', 'asc');
        } else {
          $pages = $pages->orderBy('cp.publish_on', 'desc');
        }
      }

      if($request->input('search.value')){
        $pages = $pages->get();
      }
      //$pages = $pages->get();
      if(permissionCheck(['course_page_delete','All Permission'])) {
        $course_page_delete = true;
      } else{
        $course_page_delete = false;
      }
      if(permissionCheck(['course_page_edit','All Permission'])) {
        $course_page_edit = true;
      } else{
        $course_page_edit = false;
      }
      return DataTables::of($pages)
            ->addIndexColumn()
            ->addColumn('publish_on', function($row){
              return date('d-M-Y',strtotime($row->publish_on));
            })
            ->addColumn('action', function($row) use($course_page_delete, $course_page_edit){
              $btn='';
              if($course_page_delete) {
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->course_page_id.'" data-action="'.route('course.page_change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                            <div class="dropdown-divider"></div>
                            <a href="'.route('pages.viewpage', ['id' => $row->course_page_id, 'course_id' => $row->course_id]).'" class="dropdown-item">View Page </a>
                            <div class="dropdown-divider"></div>
                            <form class="form-delete" id="form_delete_'.$row->course_page_id.'" data-title="'.$row->title.'" action="'.route("course.delete_page",$row->course_page_id).'" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                            </form>
                        </div>
                        </div>';
              }
              if($course_page_edit) {
                $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('course.update_page', [$row->course_id,$row->course_page_id]).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Page').'"><i class="text-primary ti ti-pencil"></i></a>';
                
              }
              return $btn;
            })
            ->rawColumns(['publish_on','action'])
            ->make(true);
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['row']->title = $this->data['row']->title . ' (' . $this->data['row']->course_code . ')';

      $this->data['title'] = __('adminstaticword.Pages');
      $this->data['custom_js'] = 'course_pages.js';
      $this->data['tab_content'] = view(theme_admin.'.course.tabs.pages', $this->data)->render();
      return view(theme_admin.'.course.form', $this->data);
    }
  }

  public function viewpage(Request $request, $id)
  {
    $this->data['id'] = $id;
    $this->data['row'] = CoursePageModel::findOrFail($id);
    $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.Pages');
    $this->data['parent_title'] = __('adminstaticword.Pages');
    $this->data['route_list'] = route('course.page',$request->course_id);
    return view(theme_admin.'.course.viewpage', $this->data);
  }
  
  public function create(Request $request, $id)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'title' => 'required',
        'publish_on' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        $course = Course::findOrFail($id);
        try {
          $input = $request->all();
          $input['client_id'] = Auth::User()->client_id;
          $input['term_id'] = $course->term_id;
          $input['created_by'] = Auth::User()->id;
          $input['course_id'] = $id;
          $input['is_active'] = 'y';
          $input['publish_on'] = Carbon::createFromFormat('d-m-Y',$request->publish_on)->format('Y-m-d');
          $data = CoursePageModel::create($input);
          $data->save();
          $insertId = $data->course_page_id;
          ActivityLog::create_activity_log('create', 'Course Page', $insertId);

          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Course')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->title])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['id'] = $id;
      $formHtml = view(theme_admin.'.course.tabs.form_page', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('course.create_page', $id)]);
    }
    
  }

  public function update(Request $request, $id, $pid)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'title' => 'required',
        'publish_on' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        $course = Course::findOrFail($id);
        try {
          $data = CoursePageModel::findOrFail($pid);
          $input = $request->all();
          $input['client_id'] = Auth::User()->client_id;
          $input['term_id'] = $course->term_id;
          $input['updated_by'] = Auth::User()->id;
          $input['course_id'] = $id;
          $input['publish_on'] = Carbon::createFromFormat('d-m-Y',$request->publish_on)->format('Y-m-d');
          $data->update($input);
          ActivityLog::create_activity_log('update', 'Course Page', $pid);

          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Page')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->title])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['id'] = $id;
      $this->data['row'] = CoursePageModel::findOrFail($pid);
      $formHtml = view(theme_admin.'.course.tabs.form_page', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('course.update_page', [$id, $pid])]);
    }
  }

  /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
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
              $data = CoursePageModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'Course Page', $request->id);

              DB::commit();
							$status_change = ['module'=>__('adminstaticword.Page'),'title'=>$data->title];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function delete(Request $request,$pid) 
  {
    if($request->ajax()) 
    {
      DB::beginTransaction();
      try {
          $data = CoursePageModel::findOrFail($pid);
          
          $old_data = $data;
          $data->delete();
          ActivityLog::create_activity_log('delete', 'Course Page', $pid);

          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Page')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }
  }    
}
