<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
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

use App\ProgramModel;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\AnnouncementModel;
use App\Course;
use App\Terms;


class AnnouncementsContoller extends Controller
{
  public function __construct()
  {
   
  }
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
  */
  public function index(Request $request)
  {
    if ($request->ajax()) {

      try
      {
        sleep(1);

        $pages = DB::table('adm_tran_announcements as ca')
                        ->leftJoin('users as u','u.id','ca.created_by')
                        ->leftJoin('adm_mst_section as s','s.section_id','ca.section_id')
                        ->leftJoin("courses as c",'c.id','ca.course_id')
                        ->leftJoin("adm_mst_program as p",'p.program_id','ca.program_id')

                        ->where('ca.client_id', Auth::User()->client_id);

                        if($request->course_id)
                        {

                          $pages = $pages->where('c.id',$request->course_id)
                        ->WhereNotNull('c.id');
                        }


                        //->where('ca.course_id', $id)
                      $pages = $pages->select(['announcements_id', 'ca.course_id', 'ca.name as title', 'ca.description','ca.is_active', 's.name as section_name'])
                        ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by,p.name as program,c.title as course");  
        $pages = $pages->get();
        return DataTables::of($pages)
          ->addIndexColumn()
          ->addColumn('title', function($row){
            return '<a href="'.route('announcement.view',$row->announcements_id).'">'.$row->title.'</a>';
          })
          ->addColumn('program', function ($row) {
            return !empty($row->program) ? $row->program : '-';
          })
          ->addColumn('course', function ($row) {
              return !empty($row->course) ? $row->course : '-';
          })
          ->addColumn('action', function($row){
              $btn = '';
              if(permissionCheck(['announcement_update','announcement_delete','All Permission'])) {
                $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                      <div class="dropdown-menu dropdown-menu-end m-0 position-fixed">';
                  $btn.= '<a href="'.route('announcement.view', $row->announcements_id).'" class="dropdown-item">'.__('adminstaticword.View').' '.__('adminstaticword.Announcements').'</a>';

                  if(permissionCheck(['announcement_update'])){ 
                    $btn.= '<div class="dropdown-divider"></div>
                        <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->announcements_id.'" data-action="'.route('announcement.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>';
                  }

                  if(permissionCheck(['announcement_delete'])){ 
                    $btn.= '<div class="dropdown-divider"></div>
                          <form class="form-delete" id="form_delete_'.$row->announcements_id.'" data-title="'.$row->title.'" action="'.route("announcement.delete",$row->announcements_id).'" method="post">
                          '.csrf_field().'
                          <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>';
                    }
                    
                    $btn.= '</div>
                      </div>';
                  if(permissionCheck(['announcement_update'])){ 
                      $btn.= '<a href="'.route('announcement.update', $row->announcements_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                  }
              }
              return $btn;
          })
          ->rawColumns(['title','action'])
          ->make(true);
      }
      catch(Exception $e)
      {
        return null;
      }    
    } 
    else {
      if(!permissionCheck(['announcement_list','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }
      $this->data['title'] = __('adminstaticword.Announcements');
      $this->data['courses'] = Course::getClientCourse();
      return view(view_admin.'.announcements.index',$this->data);
    } 
  }

  public function create(Request $request)
  {
    if(!permissionCheck(['announcement_create','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required',
        'publish_on' => 'required',
        'expires_on' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        DB::beginTransaction();
        try {
          $active_term = Terms::where('is_active','y')
                            ->where('client_id',Auth::User()->client_id)
                            ->where('term_type','a')->orderBy('term_id','DESC')->first();
          $input = $request->all();
          $input['publish_on'] = Carbon::createFromFormat('d-m-Y',$request->publish_on)->format('Y-m-d');
          $input['expires_on'] = Carbon::createFromFormat('d-m-Y',$request->expires_on)->format('Y-m-d');
          $input['client_id'] = Auth::User()->client_id;
          $input['term_id'] = !empty($active_term) ? $active_term->term_id : NULL;
          $input['created_by'] = Auth::User()->id;
          $data = AnnouncementModel::create($input);
          $data->save();
          if($request->file('announcement_file')) {
            $file = $request->file('announcement_file');
            // Get original file name without extension
            $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            // File extension
            $extension = $file->getClientOriginalExtension();
            // File Name
            $filename = $originalFilename . '_' . time() . '.' . $extension;
            // File upload location
            $location = AWS_PATH.'/announcements/';
            // Upload file
            $file->move($location,$filename);
            // Remove if file exist
            if(!empty($data->announcement_file)){
              if(file_exists(AWS_PATH.'/announcements/'.$data->announcement_file)){
                  unlink(AWS_PATH.'/announcements/'.$data->announcement_file);
              }
            }
            //Update DB Data
            $update_data = array(
              'announcement_file' => $filename,
              'updated_by' => Auth::user()->id
            );
            //Update Query
            $data->update($update_data);
          }
          DB::commit();
          Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Announcement')]));
          Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$data->name]));
          return redirect()->route('announcement.index');
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['programs'] = ProgramModel::where('client_id', '=' , Auth::User()->client_id)->orderBy("name")->get();
      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

      $course_sections = DB::table('adm_trn_course_user as cu')
                        ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                        ->join('users','users.id','cu.user_id')
                        ->where('cu.client_id',Auth::user()->client_id)
                       // ->where('cu.course_id',$id)
                        ->groupBy('cu.section_id')
                        ->select(['cu.course_user_id','cu.section_id','sec.name']);
      $this->data['course_sections'] = $course_sections->get();
      
      $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Announcements');
      $this->data['parent_title'] = __('adminstaticword.Announcements');
      $this->data['route_list'] = route('announcement.index');
      return view(view_admin.'.announcements.form',$this->data);
    }
  }

  public function update(Request $request, $id)
  {
    if(!permissionCheck(['announcement_update','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required',
        'publish_on' => 'required',
        'expires_on' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        DB::beginTransaction();
        try {
          $data = AnnouncementModel::findOrFail($id);
          $announcement_file = $data->announcement_file;
          $input = $request->all();
          $input['publish_on'] = Carbon::createFromFormat('d-m-Y',$request->publish_on)->format('Y-m-d');
          $input['expires_on'] = Carbon::createFromFormat('d-m-Y',$request->expires_on)->format('Y-m-d');
          $input['client_id'] = Auth::User()->client_id;
          $input['updated_by'] = Auth::User()->id;
          $data->update($input);
          if($request->file('announcement_file')) {
            $file = $request->file('announcement_file');
            // File extension
            $extension = $file->getClientOriginalExtension();
            // File Name
            $filename = time().'.'.$extension;
            // File upload location
            $location = AWS_PATH.'/announcements/';
            // Upload file
            $file->move($location,$filename);
            // Remove if file exist
            if(!empty($announcement_file)){
              if(file_exists(AWS_PATH.'/announcements/'.$announcement_file)){
                  unlink(AWS_PATH.'/announcements/'.$announcement_file);
              }
            }
            //Update DB Data
            $update_data = array(
              'announcement_file' => $filename,
            );
            //Update Query
            $data->update($update_data);
          }
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Announcement')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$data->name]));
          return redirect()->route('announcement.index');
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['id'] = $id;
      $this->data['row'] = AnnouncementModel::findOrFail($id);
      $this->data['programs'] = ProgramModel::where('client_id', '=' , Auth::User()->client_id)->orderBy("name")->get();
      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::user()->client_id,$this->data['row']->academic_group_id);

       $course_sections = DB::table('adm_trn_course_user as cu')
                        ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                        ->join('users','users.id','cu.user_id')
                        ->where('cu.client_id',Auth::user()->client_id)
                       // ->where('cu.course_id',$id)
                        ->groupBy('cu.section_id')
                        ->select(['cu.course_user_id','cu.section_id','sec.name']);
      $this->data['course_sections'] = $course_sections->get();

   //   echo "<pre>";print_r($this->data['course_sections']);dd();
      $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.Announcements');
      $this->data['parent_title'] = __('adminstaticword.Announcements');
      $this->data['route_list'] = route('announcement.index');
      return view(view_admin.'.announcements.form',$this->data);
    }
  }

  public function view(Request $request, $id)
  {
    if(!permissionCheck(['announcement_list','All Permission'])) {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $this->data['id'] = $id;
    $this->data['row'] = AnnouncementModel::findOrFail($id);
    $this->data['programs'] = ProgramModel::where('client_id', '=' , Auth::User()->client_id)->orderBy("name")->get();
    $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
    $this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::user()->client_id,$this->data['row']->academic_group_id);
    $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.Announcements');
    $this->data['parent_title'] = __('adminstaticword.Announcements');
    $this->data['route_list'] = route('announcement.index');
    return view(view_admin.'.announcements.view',$this->data);
  }

  public function download(Request $request, $id)
  {
    if(!permissionCheck(['announcement_list','All Permission'])) {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $row = AnnouncementModel::findOrFail($id);
    if(file_exists(AWS_PATH.'/announcements/'.$row->announcement_file)){
      $filepath = url("/lms_media/announcements/".$row->announcement_file);
      $headers = array(
        'Content-Type: image/jpeg',
      );
      return Response::download($filepath, $row->announcement_file, $headers);
    }
  }

  public function delete(Request $request, $id) 
  {
    if(!permissionCheck(['announcement_create','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->ajax()) 
    {
      DB::beginTransaction();
			try {
					$data = AnnouncementModel::findOrFail($id);
          // Remove if file exist
          $announcement_file = $data->announcement_file;
          if(!empty($announcement_file)){
            if(file_exists(AWS_PATH.'/announcements/'.$announcement_file)){
                unlink(AWS_PATH.'/announcements/'.$announcement_file);
            }
          }
					$old_data = $data;
					$data->delete();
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
    if(!permissionCheck(['announcement_update','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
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