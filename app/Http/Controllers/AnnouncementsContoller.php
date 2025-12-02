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
use App\CommonModel;
use App\CourseUser;
use App\UniversityProgramModel;
use App\Models\ActivityLog;

use App\Helpers\ImageHelper;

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
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $pages = AnnouncementModel::leftJoin('users as u','u.id','adm_tran_announcements.created_by')
                      ->leftJoin('adm_mst_section as s','s.section_id','adm_tran_announcements.section_id')
                      ->leftJoin("courses as c",'c.id','adm_tran_announcements.course_id')
                      ->leftJoin("adm_mst_program as p",'p.program_id','adm_tran_announcements.program_id')

                      ->where('adm_tran_announcements.client_id', Auth::User()->client_id);

                      if(!empty($parentChildAccount)){
                        $pages = $pages->where(function($con) use($parentChildAccount){
                            $con->whereIn('adm_tran_announcements.academic_struct_id',$parentChildAccount)->orWhereNull('adm_tran_announcements.academic_struct_id');
                          });
                      }

                      if($request->course_id)
                      {
                        $pages = $pages->where('c.id',$request->course_id)
                        ->WhereNotNull('c.id');
                      }
                      $pages = $pages->orderBy('adm_tran_announcements.announcements_id', 'desc');



                      //->where('ca.course_id', $id)
                    $pages = $pages->select(['announcements_id', 'adm_tran_announcements.course_id', 'adm_tran_announcements.name as title', 'adm_tran_announcements.description','adm_tran_announcements.is_active', 's.name as section_name'])
                      ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by,p.name as program,CONCAT(c.title, ' (', c.course_code, ')') as course"); 
                      
                      if ($request->input('search.value')) {              
                        $pages = $pages->get();
                      }
        if(permissionCheck(['admin_announcement_view'])){ 
          $admin_announcement_view = true;
        } else{
          $admin_announcement_view = false;
        }

        if(permissionCheck(['admin_announcement_inactivate'])){ 
          $admin_announcement_inactivate = true;
        } else{
          $admin_announcement_inactivate = false;
        }

        if(permissionCheck(['announcement_delete'])){ 
          $announcement_delete = true;
        } else{
          $announcement_delete = false;
        }

        if(permissionCheck(['announcement_update'])){ 
          $announcement_update = true;
        } else{
          $announcement_update = false;
        }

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
          ->addColumn('action', function($row) use($admin_announcement_view, $admin_announcement_inactivate, $announcement_delete, $announcement_update){
              $btn = '';
              if ($admin_announcement_view || $admin_announcement_inactivate || $announcement_update || $announcement_delete) {
                $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                      <div class="dropdown-menu dropdown-menu-end m-0">';
                      if($admin_announcement_view){ 
                        $btn.= '<a href="'.route('announcement.view', $row->announcements_id).'" class="dropdown-item">'.__('adminstaticword.View').' '.__('adminstaticword.Announcements').'</a>';
                      }
                  if($admin_announcement_inactivate){ 
                    $btn.= '<div class="dropdown-divider"></div>
                        <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->announcements_id.'" data-action="'.route('announcement.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                  }

                  if($announcement_delete){ 
                    $btn.= '<div class="dropdown-divider"></div>
                          <form class="form-delete" id="form_delete_'.$row->announcements_id.'" data-title="'.$row->title.'" action="'.route("announcement.delete",$row->announcements_id).'" method="post">
                          '.csrf_field().'
                          <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>';
                    }
                    
                    $btn.= '</div>
                      </div>';
                  if($announcement_update){ 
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
      return view(theme_admin.'.announcements.index',$this->data);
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
          $input['university_program_id'] = $request->university_program_id;
          $input['term_id'] = !empty($active_term) ? $active_term->term_id : NULL;
          $input['created_by'] = Auth::User()->id;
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
      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();

      $this->data['terms'] = Terms::getClientTerms();
      $this->data['course_list'] = Course::getClientCourse();
      

      
      $this->data['programs'] = ProgramModel::where('client_id', '=' , Auth::User()->client_id)->orderBy("name")->get();
      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

      $course_sections = CourseUser::join('adm_mst_section as sec','sec.section_id','adm_trn_course_user.section_id')
                        ->join('users','users.id','adm_trn_course_user.user_id')
                        ->where('adm_trn_course_user.client_id',Auth::user()->client_id)
                       // ->where('cu.course_id',$id)
                        ->groupBy('adm_trn_course_user.section_id')
                        ->select(['adm_trn_course_user.course_user_id','adm_trn_course_user.section_id','sec.name']);
      $this->data['course_sections'] = $course_sections->get();
      
      $this->data['title'] = __('adminstaticword.New').' '.__('adminstaticword.Announcement');
      $this->data['parent_title'] = __('adminstaticword.Announcements');
      $this->data['route_list'] = route('announcement.index');
      return view(theme_admin.'.announcements.form',$this->data);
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
          $input['university_program_id'] = $request->university_program_id;
          $input['client_id'] = Auth::User()->client_id;
          $input['updated_by'] = Auth::User()->id;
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
          ActivityLog::create_activity_log('update', 'Announcements', $id);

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

      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();


      $this->data['row'] = AnnouncementModel::findOrFail($id);


      $ChildAccount = CommonModel::parentChildAccountStructure($this->data['row']->academic_group_id);
      
      $university_program = UniversityProgramModel::leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','adm_mst_university_program.academic_struct_id')
      ->leftJoin('adm_mst_award as a', 'a.award_id', 'adm_mst_university_program.award_id')
      ->leftJoin('adm_mst_program as amp', 'amp.program_id', 'adm_mst_university_program.duration')
                              ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id);
        if(!empty($ChildAccount))
        {
          $university_program = $university_program->whereIn('adm_mst_university_program.academic_struct_id',$ChildAccount);
        }
        $this->data['university_program'] = $university_program->select('adm_mst_university_program.name','adm_mst_university_program.code','adm_mst_university_program.university_program_id')->get();


      $university_program_course = UniversityProgramModel::from('adm_mst_university_program_course as upc');
      $university_program_course = $university_program_course->Join('adm_mst_courses as mc', 'mc.mst_courses_id', 'upc.mst_courses_id');
      $university_program_course = $university_program_course->Join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id');
      $university_program_course = $university_program_course->where('upc.university_program_id', $this->data['row']->university_program_id);
      $university_program_course = $university_program_course->where('upc.client_id', Auth::User()->client_id);
      $university_program_course = $university_program_course->select(
          DB::raw("CONCAT(mc.course_name, ' (', c.course_code, ')') as course_name"),
          'c.id as course_id'
      );
      $this->data['university_program_course'] = $university_program_course->get();


      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $course_id = $this->data['row']->course_id;
        $section = CourseUser::from('adm_trn_course_user as cu');
        $section = $section->join('adm_mst_section',function($join) use($parentChildAccount){
            $join->on('cu.section_id','adm_mst_section.section_id');
            if(!empty($parentChildAccount))
            {
                $join->where(function($con) use($parentChildAccount){
                    $con->whereIn('adm_mst_section.academic_struct_id',$parentChildAccount)
                    ->orWhereNull('adm_mst_section.academic_struct_id');
                });
            }  
        });

        $section = $section->where('cu.course_id', $course_id);
        $section = $section->groupBy('adm_mst_section.section_id');
        $this->data['section_bycourse'] = $section->select('adm_mst_section.name','adm_mst_section.section_id')->get();




      $this->data['programs'] = ProgramModel::where('client_id', '=' , Auth::User()->client_id)->orderBy("name")->get();
      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
    //  $this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::user()->client_id,$this->data['row']->academic_group_id);

       $course_sections = CourseUser::join('adm_mst_section as sec','sec.section_id','adm_trn_course_user.section_id')
                        ->join('users','users.id','adm_trn_course_user.user_id')
                        ->where('adm_trn_course_user.client_id',Auth::user()->client_id)
                       // ->where('cu.course_id',$id)
                        ->groupBy('adm_trn_course_user.section_id')
                        ->select(['adm_trn_course_user.course_user_id','adm_trn_course_user.section_id','sec.name']);
      $this->data['course_sections'] = $course_sections->get();

      $this->data['terms'] = Terms::getClientTerms();
      $this->data['course_list'] = Course::getClientCourse();
      //dd($this->data['university_program_course']);

   //   echo "<pre>";print_r($this->data['course_sections']);dd();
      $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.Announcements');
      $this->data['parent_title'] = __('adminstaticword.Announcements');
      $this->data['route_list'] = route('announcement.index');
      return view(theme_admin.'.announcements.form',$this->data);
    }
  }

  public function view(Request $request, $id)
  {
    if(!permissionCheck(['admin_announcement_view','All Permission'])) {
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
    return view(theme_admin.'.announcements.view',$this->data);
  }

  public function download(Request $request, $id)
  {
    if(!permissionCheck(['admin_announcement_download','All Permission'])) {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $row = AnnouncementModel::findOrFail($id);
    if(ImageHelper::file_exists_check('announcements/'.$row->announcement_file)){
      $filepath = url("/lms_media/announcements/".$row->announcement_file);
      $headers = array(
        'Content-Type: image/jpeg',
      );
      return Response::download($filepath, $row->announcement_file, $headers);
    }
  }

  public function delete(Request $request, $id) 
  {
    if(!permissionCheck(['announcement_delete','All Permission'])) {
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
            if(ImageHelper::file_exists_check('announcements/'.$announcement_file)){
                ImageHelper::file_remove('announcements',$announcement_file);
            }
          }
					$old_data = $data;
					$data->delete();
          ActivityLog::create_activity_log('delete', 'Announcements', $id);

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
    if(!permissionCheck(['admin_announcement_inactivate','All Permission'])) {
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

  public function getProgramByAcademicGroup(Request $request)
  {
      $ChildAccount = CommonModel::parentChildAccountStructure($request->academic_group_id_new);
      // dd($parentChildAccount);
      $programs = UniversityProgramModel::leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','adm_mst_university_program.academic_struct_id')
      ->leftJoin('adm_mst_award as a', 'a.award_id', 'adm_mst_university_program.award_id')
      ->leftJoin('adm_mst_program as amp', 'amp.program_id', 'adm_mst_university_program.duration')
                              ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id);
        if(!empty($ChildAccount))
        {
          $programs = $programs->whereIn('adm_mst_university_program.academic_struct_id',$ChildAccount);
        }
        $programs = $programs->select(
                      'adm_mst_university_program.university_program_id',
                      DB::raw("CONCAT(adm_mst_university_program.name, ' (', adm_mst_university_program.code, ')') as program_name")
                    )
                    ->pluck('program_name','university_program_id');//dd($programs);
      //$academic_group_id = $request['academic_group_id'];
      //$course = Course::where('academic_group_id', $academic_group_id);
      //$course = $course->pluck('courses.title','courses.id')->all();
      return response()->json($programs);
  }

  public function getCourseByProgramNew(Request $request)
  {
      $university_program_id = $request['university_program_id'];


      $sql = UniversityProgramModel::from('adm_mst_university_program_course as upc');
      $sql = $sql->Join('adm_mst_courses as mc', 'mc.mst_courses_id', 'upc.mst_courses_id');
      $sql = $sql->Join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id');
      $sql = $sql->where('upc.university_program_id', $university_program_id);
      $sql = $sql->where('upc.client_id', Auth::User()->client_id);
      $sql = $sql->pluck('mc.course_name','c.id as course_id');
      $result = $sql->all();

     return response()->json($result);



      // $course = UniversityProgramModel::getCourseByProgram($university_program_id);
      // $html = '<option value="">Select Course</option>';
      // if($course){
      //     foreach($course as $key => $value){
      //         $html .= '<option value="'.$value->course_id.'">'.$value->course_name.'</option>';  
      //     }
      // }
      
      // return response()->json($html);
  }
}