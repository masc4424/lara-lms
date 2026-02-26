<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;

use Auth;
use DB;
use Image;
use DataTables;
use Storage;

use Illuminate\Http\Request;


use App\Course;
use App\AnnouncementModel;
use App\ProgramModel;
use App\Terms;
use App\CommonModel;
use App\CourseStudentModel;

use App\Helpers\ImageHelper;

class AnnouncementsContoller extends Controller
{
    
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */

  public function index(Request $request)
  {

    if ($request->ajax()) {


      $user_id = Auth::user()->id;
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

      $announcements = CourseStudentModel::from('adm_tran_course_student as cu')
      ->join('courses as c', 'cu.course_id', '=', 'c.id')
      ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
      //->join('adm_mst_section as s', 's.section_id','=', 'cu.section_id')
      ->join('adm_tran_announcements as a', function ($join) {
          $join->on('a.client_id', '=', 'cu.client_id');
      })
      
      ->join('users as u', 'u.id', '=', 'a.created_by')
      ->leftjoin('courses as c_', 'c_.id', '=', 'a.course_id')
      ->where('cu.user_id', $user_id)
      ->where('a.is_active', 'y')
      ->where(function ($query) {
          $query->where(function ($subQuery) {
              $subQuery->whereNotNull('a.course_id')
                        ->whereColumn('a.course_id', '=', 'cu.course_id');
          })->orWhereRaw('1 = 1');
      })
      ->where(function ($query) {
          $query->where(function ($subQuery) {
              $subQuery->whereNotNull('a.section_id')
                        ->whereColumn('a.section_id', '=', 'cu.section_id');
          })->orWhereRaw('1 = 1');
      })
      ->where(function ($query) {
          $query->where(function ($subQuery) {
              $subQuery->whereNotNull('a.program_id')
                        ->whereColumn('a.program_id', '=', 'c.program_id');
          })->orWhereRaw('1 = 1');
      })
      ->where(function ($query) {
          $query->where(function ($subQuery) {
              $subQuery->whereNotNull('a.term_id')
                        ->whereColumn('a.term_id', '=', 'cu.term_id');
          })->orWhereRaw('1 = 1');
      })
      ->where(function ($query) {
          $query->where(function ($subQuery) {
              $subQuery->whereNotNull('a.university_program_id')
                        ->whereColumn('a.university_program_id', '=', 'upc.university_program_id');
          })->orWhereRaw('1 = 1');
      })
      ->where(function ($query) use($parentChildAccount){
          $query->where(function ($subQuery) use($parentChildAccount){
              $subQuery->whereNotNull('a.academic_struct_id')
              ->whereIn('a.academic_struct_id', $parentChildAccount);
          })->orWhereRaw('1 = 1');
      });

      if($request->sortby){
        if($request->sortby == 'date_asc') {
          $announcements = $announcements->orderBy('a.publish_on', 'asc');
        } else if($request->sortby == 'date_dsc') {
          $announcements = $announcements->orderBy('a.publish_on', 'desc');
        } else {
          $announcements = $announcements->orderBy('a.publish_on', 'desc');
        }
      }

      if($request->course_id){
        $announcements = $announcements->where('a.course_id', $request->course_id);
      }

      $announcements = $announcements->groupBy('a.announcements_id')
      ->select([
          'a.announcements_id',
          'a.client_id',
          'a.program_id',
          'a.term_id',
          'a.university_program_id',
          'a.academic_group_id',
          'a.academic_struct_id',
          'a.course_id',
          'a.section_id',
          'a.name as title',
          'a.is_active',
          'a.description',
          'a.announcement_file',
          'a.publish_on',
          'a.expires_on',
          //'a.created_by',
          'u.full_name as created_by',
          'cu.course_id as cu_course_id',
          'cu.section_id as cu_section_id',
          'cu.term_id as cu_term_id',
          'cu.user_id as cu_user_id',
          'c.program_id as cu_program_id',
          'c_.title as course_title'
        ])
      ->get();          
          
      return DataTables::of($announcements)
      ->addIndexColumn()
      ->addColumn('publish_on', function($row){
          return date('d-M-Y',strtotime($row->publish_on));
        })
      ->addColumn('expires_on', function($row){
          return date('d-M-Y',strtotime($row->expires_on));
        })
      ->addColumn('action', function($row){
        $btn ='';
        if (permissionCheck(['student_announcement_action_button','All Permission'])) {
          $btn = '<a href="'.route('student.announcement.view', $row->announcements_id).'" class="btn btn-label-primary">'.__('adminstaticword.view_announcement').'</a>
                </div>';
        } 
        return $btn;
      })
      ->rawColumns(['publish_on','expires_on','action'])
      ->make(true);
    } 
    else {
      
      $this->data['title'] = __('adminstaticword.Announcements');

      $this->data['courses'] = Course::courseListForStudent();

      return view(view_student.'.announcements.index',$this->data);
    }

    
  }

  public function view(Request $request, $id)
  {

    $this->data['id'] = $id;
    $this->data['row'] = AnnouncementModel::findOrFail($id);
    $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.Announcements');
    $this->data['parent_title'] = __('adminstaticword.Announcements');
    $this->data['route_list'] = route('student.announcement.index');
    return view(view_student.'.announcements.view',$this->data);
  }

  public function download_file(Request $request, $id)
  {
    $row = AnnouncementModel::findOrFail($id);
    $this->data['row'] = $row;
  
      if(ImageHelper::file_exists_check('announcements/'.$row->announcement_file)){
        $filepath = 'announcements/'.$row->announcement_file;

      // Get the file extension
        $extension = pathinfo($filepath, PATHINFO_EXTENSION);

        // Set the new filename
        $newFileName = 'announcement.' . $extension;

      
        //return \Response::download($filepath,$row->announcement_file,$headers);
        return \Response::download($filepath,$newFileName);
    }
  }

}