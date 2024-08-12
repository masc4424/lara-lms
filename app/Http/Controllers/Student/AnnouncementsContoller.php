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



    $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
    $currentDate = now();
    $clientId = Auth::User()->client_id;



    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);


        $query = DB::table('adm_tran_announcements AS a')
          

          ->select(['a.announcements_id', 'a.course_id', 'a.name as title', 'a.description', 'a.is_active', 's.name as section_name','a.publish_on','a.expires_on','c.title as course_title','u.full_name as created_by'])
    
        ->join('users as u','u.id','a.created_by')
          
          ->leftJoin('adm_tran_course_student AS cu', function ($join) {
              $join->on('cu.course_id', '=', 'a.course_id')
                  ->orWhereNull('a.course_id');
              $join->on('cu.section_id', '=', 'a.section_id')
                  ->orWhereNull('a.section_id');
          })
          ->leftJoin('courses AS c', 'c.id', '=', 'cu.course_id')
          ->leftJoin('adm_mst_university_program_course AS upc', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
          ->leftJoin('adm_mst_university_program_course_semester AS upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
          ->leftJoin('adm_mst_section AS s', 's.section_id', '=', 'cu.section_id')
          ->leftJoin('adm_mst_program AS p', 'p.program_id', '=', 'upcs.program_id')
          ->where(function ($query) use ($parentChildAccount) {
              $query->where(function ($subQuery) use ($parentChildAccount) {
                  $subQuery->whereNotNull('a.academic_struct_id');
                        if(!empty($parentChildAccount)) {
                          $subQuery->whereNotIn('a.academic_struct_id', $parentChildAccount);
                        }
              })
              ->orWhereNull('a.academic_struct_id');
          })
          ->where(function ($query) {
              $query->where(function ($subQuery) {
                  $subQuery->whereNotNull('a.program_id')
                          ->whereNotNull('p.program_id');
              })
              ->orWhereNull('a.program_id');
          })
          ->where(function ($query) {
              $query->where(function ($subQuery) {
                  $subQuery->whereNotNull('a.course_id')
                          ->whereNotNull('cu.course_id');
              })
              ->orWhereNull('a.course_id');
          })
          ->where(function ($query) {
              $query->where(function ($subQuery) {
                  $subQuery->whereNotNull('a.section_id')
                          ->whereNotNull('cu.section_id');
              })
              ->orWhereNull('a.section_id');
          })
          ->where('a.client_id', Auth::user()->client_id)
          ->where('cu.user_id', $userId); // Add user_id check here
          //$query = $query->get();

          //dd($query);



      if($request->sortby){
        if($request->sortby == 'date_asc') {
          $query = $query->orderBy('a.publish_on', 'asc');
        } else if($request->sortby == 'date_dsc') {
          $query = $query->orderBy('a.publish_on', 'desc');
        } else {
          $query = $query->orderBy('a.publish_on', 'desc');
        }
      }
      
      if($request->section_id)
      {

        if($request->section_id == 'wos')
        {

          $query = $query->whereNull('a.section_id');
        }
        
        else
        {
          $query = $query->where('a.section_id',$request->section_id);
        }

      }
    $query = $query->groupBy('a.announcements_id')->get();




    

    return DataTables::of($query)
          ->addIndexColumn()
          ->addColumn('publish_on', function($row){
              return date('d-M-Y',strtotime($row->publish_on));
            })
          ->addColumn('expires_on', function($row){
              return date('d-M-Y',strtotime($row->expires_on));
            })
          ->addColumn('action', function($row){
              $btn = '<a href="'.route('student.announcement.view', $row->announcements_id).'" class="btn btn-label-primary">'.__('adminstaticword.view_announcement').'</a>
                    </div>';
                   
              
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
  
    if(file_exists(AWS_PATH.'/announcements/'.$row->announcement_file)){
      $filepath = AWS_PATH.'/announcements/'.$row->announcement_file;

      // Get the file extension
      $extension = pathinfo($filepath, PATHINFO_EXTENSION);

      // Set the new filename
      $newFileName = 'announcement.' . $extension;

    
      //return \Response::download($filepath,$row->announcement_file,$headers);
      return \Response::download($filepath,$newFileName);
    }
  }

}