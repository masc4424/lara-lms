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

    /*$today = date('Y-m-d');
    $pages = DB::table('adm_tran_announcements as ca')
                    ->leftJoin('users as u','u.id','ca.created_by')
                    ->leftJoin('adm_mst_section as s','s.section_id','ca.section_id')
                    ->where('ca.client_id', Auth::User()->client_id)
                    //->where('ca.course_id', $id)
                    ->where('ca.is_active', 'y')
                    ->whereDate('ca.publish_on','<=', $today)
                    ->whereDate('ca.expires_on','>=', $today)

                    ->select(['announcements_id', 'ca.course_id', 'ca.name as title', 'ca.description', 'ca.is_active', 's.name as section_name','ca.publish_on','ca.expires_on'])
                    ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by");

    if(isset($request->announcement_name) && !empty($request->announcement_name)) {
      $pages->where('ca.name', 'like', $request->announcement_name.'%');
    }

    if(isset($request->sortby) && $request->sortby) {
      if($request->sortby == 'id_desc') {
        $pages = $pages->orderBy('cp.course_page_id', 'desc');
      } else if($request->sortby == 'date_asc') {
        $pages = $pages->orderBy('cp.publish_on', 'asc');
      } else {
        $pages = $pages->orderBy('cp.publish_on', 'desc');
      }
    }
    $pages = $pages->get();*/


    $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
    $currentDate = now();
    $clientId = Auth::User()->client_id;

    // Retrieve course_id and section_id based on user_id
    $courseIds = DB::table('adm_tran_course_student')
        ->where('user_id', $userId)
        ->where('is_active', 'y')
        ->pluck('course_id')
        ->toArray();

    $sectionIds = DB::table('adm_tran_course_student')
        ->where('user_id', $userId)
        ->where('is_active', 'y')
        ->pluck('section_id')
        ->toArray();

    // Correct way to use dd
    // dd(['course_id' => $courseIds, 'section_id' => $sectionIds]);

    $pages = AnnouncementModel::leftJoin('adm_mst_section as s','s.section_id','adm_tran_announcements.section_id')
    ->leftJoin('users as u','u.id','adm_tran_announcements.created_by')
    ->leftJoin(DB::raw('(SELECT cs.course_id, c.term_id, c.program_id, cs.section_id
                FROM adm_tran_course_student AS cs
                JOIN courses AS c ON cs.course_id = c.id
                WHERE cs.user_id = '.$userId.' AND cs.is_active = "y") AS t1'), 'adm_tran_announcements.term_id', '=', 't1.term_id')
    ->leftJoin(DB::raw('(SELECT cs.course_id, c.term_id, c.program_id, cs.section_id
                FROM adm_tran_course_student AS cs
                JOIN courses AS c ON cs.course_id = c.id
                WHERE cs.user_id = '.$userId.' AND cs.is_active = "y") AS t2'), function ($join) {
    $join->on('adm_tran_announcements.term_id', '=', 't2.term_id')
       ->on('adm_tran_announcements.program_id', '=', 't2.program_id');
    })
    ->leftJoin(DB::raw('(SELECT cs.course_id, c.term_id, c.program_id, cs.section_id
                FROM adm_tran_course_student AS cs
                JOIN courses AS c ON cs.course_id = c.id
                WHERE cs.user_id = '.$userId.' AND cs.is_active = "y") AS t3'), function ($join) {
    $join->on('adm_tran_announcements.term_id', '=', 't3.term_id')
       ->on('adm_tran_announcements.program_id', '=', 't3.program_id')
       ->on('adm_tran_announcements.course_id', '=', 't3.course_id');
    })
    ->leftJoin(DB::raw('(SELECT cs.course_id, c.term_id, c.program_id, cs.section_id
                FROM adm_tran_course_student AS cs
                JOIN courses AS c ON cs.course_id = c.id
                WHERE cs.user_id = '.$userId.' AND cs.is_active = "y") AS t4'), function ($join) {
    $join->on('adm_tran_announcements.term_id', '=', 't4.term_id')
       ->on('adm_tran_announcements.program_id', '=', 't4.program_id')
       ->on('adm_tran_announcements.course_id', '=', 't4.course_id')
       ->on('adm_tran_announcements.section_id', '=', 't4.section_id');
    })

    ->leftJoin('courses as cour','cour.id','adm_tran_announcements.course_id')

    ->where('adm_tran_announcements.is_active', '=', 'y')
    ->where('adm_tran_announcements.client_id', '=', $clientId)
    ->whereIn('adm_tran_announcements.course_id', $courseIds)
    ->whereIn('adm_tran_announcements.section_id', $sectionIds)
   ->where(DB::raw('CURDATE() BETWEEN adm_tran_announcements.publish_on and adm_tran_announcements.expires_on or adm_tran_announcements.expires_on is null'))
   
    ->whereNotNull('t1.term_id')
    ->where(function ($query) {
    $query->whereNull('adm_tran_announcements.program_id')
        ->orWhereNotNull('t2.program_id');
    })
    ->where(function ($query) {
    $query->whereNull('adm_tran_announcements.course_id')
        ->orWhereNotNull('t3.course_id');
    })
    ->where(function ($query) use ($request) {
        if ($request->course_id) {
            $query->where('adm_tran_announcements.course_id', $request->course_id);
        }
        $query->whereNull('adm_tran_announcements.section_id')
              ->orWhereNotNull('t4.section_id');
    })
    ->groupBy('adm_tran_announcements.announcements_id')
    ->select(['adm_tran_announcements.announcements_id', 'adm_tran_announcements.course_id', 'adm_tran_announcements.name as title', 'adm_tran_announcements.description', 'adm_tran_announcements.is_active', 's.name as section_name','adm_tran_announcements.publish_on','adm_tran_announcements.expires_on','cour.title as course_title'])
    ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by")

    ->get();

   // ->toSql();


   // dd($pages);
    return DataTables::of($pages)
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

      $this->data['courses'] = Course::getClientCourse();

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