<?php

namespace App\Http\Controllers;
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
use App\SectionModel;

use App\AnnouncementModel;
use App\Course;
use App\Terms;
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
  public function __construct()
  {
   
  }

  public function index(Request $request, $id)
  {

    if ($request->ajax()) {
      $pages = AnnouncementModel::from('adm_tran_announcements as ca')
                      ->join('users as u','u.id','ca.created_by')
                      ->leftJoin('adm_mst_section as s','s.section_id','ca.section_id')
                      ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'ca.university_program_id')
                      ->where('ca.client_id', Auth::User()->client_id)
                      ->where('ca.course_id', $id)
                      ->select(['announcements_id', 'ca.course_id', 'ca.name as title', 'ca.description', 'ca.is_active', 'ca.expires_on', DB::raw("CASE WHEN ca.section_id = 0 THEN 'All' ELSE s.name END as section_name"),'ca.publish_on as publish_date'])
                      ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by")
                      ->selectRaw("CONCAT_WS(': ', up.name, CASE WHEN ca.section_id = 0 THEN 'All' ELSE s.name END) AS section");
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
          if($request->university_program_id) {
            $pages = $pages->where('ca.university_program_id', $request->university_program_id);
          }
        }

      }

      if($request->input('search.value')){
        $pages = $pages->get();
      }

      //$pages = $pages->get();
      if(permissionCheck(['admin_announcement_view'])){ 
        $admin_announcement_view = true;
      } else{
        $admin_announcement_view = false;
      }
      if(permissionCheck(['admin_announcement_inactivate','All Permission'])) {
        $admin_announcement_inactivate = true;
      } else{
        $admin_announcement_inactivate = false;
      }
      if(permissionCheck(['announcement_delete','All Permission'])) {
        $announcement_delete = true;
      } else{
        $announcement_delete = false;
      }
      if(permissionCheck(['announcement_update','All Permission'])) {
        $announcement_update = true;
      } else{
        $announcement_update = false;
      }
      return DataTables::of($pages)
            ->addIndexColumn()
            ->addColumn('publish_date', function($row){
              return date('d-M-Y',strtotime($row->publish_date));
            })
            ->addColumn('action', function($row) use($admin_announcement_view, $admin_announcement_inactivate, $announcement_delete, $announcement_update){
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';
                        if($admin_announcement_view){ 

                          $btn.= '<a href="'.route('announcement.view', $row->announcements_id).'" class="dropdown-item">'.__('adminstaticword.View').' </a>';
                        }
                        if($admin_announcement_inactivate) {
                             $btn.= '<div class="dropdown-divider"></div>

                          <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->announcements_id.'" data-action="'.route('course.announcement_change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                        }

                        if($announcement_delete) {
                          $btn.= '<div class="dropdown-divider"></div>
                                <form class="form-delete" id="form_delete_'.$row->announcements_id.'" data-title="'.$row->title.'" action="'.route("course.delete_announcement",[$row->course_id,$row->announcements_id]).'" method="post">
                                '.csrf_field().'
                                <button type="submit" class="dropdown-item text-danger">Delete</button>
                                </form>';
                          $btn.= '</div>
                            </div>';
                        }

                if($announcement_update) {
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('course.update_announcement', [$row->course_id,$row->announcements_id]).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Announcement').'"><i class="text-primary ti ti-pencil"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['publish_date','action'])
            ->make(true);
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['title'] = __('adminstaticword.Announcements');
      $this->data['row']->title = $this->data['row']->title . ' (' . $this->data['row']->course_code . ')';


      // $course_sections = DB::table('adm_trn_course_user as cu')
      //                   ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
      //                   ->join('users','users.id','cu.user_id')
      //                   ->where('cu.client_id',Auth::user()->client_id)
      //                   ->where('cu.course_id',$id)
      //                   ->groupBy('cu.section_id')
      //                   ->select(['cu.course_user_id','cu.section_id','sec.name']);

                        
      // $this->data['course_sections'] = $course_sections->get();

      $this->data['course_sections'] = SectionModel::programSection();
      //dd($this->data['course_sections']);
      // dd($this->data['course_sections']);


      $this->data['custom_js'] = 'course_announcements.js';
      $this->data['tab_content'] = view(theme_admin.'.course.tabs.announcements', $this->data)->render();
      return view(theme_admin.'.course.form', $this->data);
    }
  }

  public function create(Request $request, $id)
  {
    $coursr_info = Course::find($id);
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required',
        //'section_id' => 'required',
        'publish_on' => 'required',
        'expires_on' => 'required',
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
          $input['expires_on'] = Carbon::createFromFormat('d-m-Y',$request->expires_on)->format('Y-m-d');
          $input['client_id'] = Auth::User()->client_id;
          $input['term_id'] = $coursr_info->term_id;
          $input['program_id'] = $coursr_info->program_id;
          $input['created_by'] = Auth::User()->id;
          $input['course_id'] = $id;
          $data = AnnouncementModel::create($input);
          $data->save();
          $insertId = $data->announcements_id;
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
          ActivityLog::create_activity_log('create', 'Announcements', $insertId);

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
      // $course_sections = DB::table('adm_trn_course_user as cu')
      //                               ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
      //                               ->join('users','users.id','cu.user_id')
      //                               ->where('cu.client_id',Auth::user()->client_id)
      //                               ->where('cu.course_id',$id)
      //                               ->groupBy('cu.section_id')
      //                               ->select(['cu.course_user_id','cu.section_id','sec.name']);
      // $this->data['course_sections'] = $course_sections->get();
      $this->data['course_sections'] = SectionModel::programSection();
      $formHtml = view(theme_admin.'.course.tabs.form_announcement', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('course.create_announcement', $id)]);
    }
  }

  public function update(Request $request, $id, $pid)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required',
       // 'section_id' => 'required',
        'publish_on' => 'required',
        'expires_on' => 'required',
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
          $input['expires_on'] = Carbon::createFromFormat('d-m-Y',$request->expires_on)->format('Y-m-d');
          $input['client_id'] = Auth::User()->client_id;
          $input['updated_by'] = Auth::User()->id;
          $input['course_id'] = $id;
          $data->update($input);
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
          ActivityLog::create_activity_log('update', 'Announcements', $pid);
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
      $formHtml = view(theme_admin.'.course.tabs.form_announcement', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('course.update_announcement', [$id, $pid])]);
    }
  }

  public function delete(Request $request, $id, $pid) 
  {
    if($request->ajax()) 
    {
      DB::beginTransaction();
			try {
					$data = AnnouncementModel::findOrFail($pid);
          // Remove if file exist
          $announcement_file = $data->announcement_file;
          if(!empty($announcement_file)){
            if(ImageHelper::file_exists_check('announcements/'.$announcement_file)){
              ImageHelper::file_remove('announcements',$announcement_file);            }
          }
					$old_data = $data;
					$data->delete();
          ActivityLog::create_activity_log('delete', 'Announcements', $pid);

					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Announcements')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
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
              $data = AnnouncementModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'Announcements', $request->id);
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
  public function download_file(Request $request, $id)
  {
    $row = AnnouncementModel::findOrFail($id);
    $this->data['row'] = $row;

    if(ImageHelper::file_exists_check('announcements/'.$row->announcement_file)){
      $filepath = 'announcements/'.$row->announcement_file;

    
      //return \Response::download($filepath,$row->announcement_file,$headers);
      return \Response::download($filepath,$row->announcement_file);
    }
  }    

}
