<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Auth;
use DB;
use Image;
use DataTables;

use App\AnnouncementModel;
use App\ProgramModel;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\Course;
use App\CommonModel;
use App\SectionModel;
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

      if(!permissionCheck(['announcement_list','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }
      if ($request->ajax()) {
          $user_id = Auth::user()->id;
          $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
          // Subquery for section
          $sectionSubquery = DB::table('adm_tran_announcements as a')
              ->leftJoin('adm_trn_course_user as cu', function($join) use($user_id) {
                  $join->on('cu.course_id', '=', 'a.course_id')
                      ->on('cu.section_id', '=', 'a.section_id')
                      ->where('cu.user_id', '=', $user_id);
              })
              ->whereNotNull('a.section_id')
              ->whereNull('cu.course_user_id')
              ->select('a.announcements_id');

          // Subquery for course
          $courseSubquery = DB::table('adm_tran_announcements as a')
              ->leftJoin('adm_trn_course_user as cu', function($join) use($user_id) {
                  $join->on('cu.course_id', '=', 'a.course_id')
                      ->on('cu.section_id', '=', 'a.section_id')
                      ->where('cu.user_id', '=', $user_id);
              })
              ->whereNotNull('a.section_id')
              ->whereNull('cu.course_user_id')
              ->select('a.announcements_id');

          // Subquery for program
          $programSubquery = DB::table('adm_tran_announcements as a')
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
          $results = DB::table('adm_tran_announcements as a')
              ->leftJoinSub($sectionSubquery, 'section', function($join) {
                  $join->on('section.announcements_id', '=', 'a.announcements_id');
              })
              ->leftJoinSub($courseSubquery, 'course_', function($join) {
                  $join->on('course_.announcements_id', '=', 'a.announcements_id');
              })
              ->leftJoinSub($programSubquery, 'program_', function($join) {
                  $join->on('program_.announcements_id', '=', 'a.announcements_id');
              })
              ->leftJoin('courses AS c', 'c.id', '=', 'a.course_id')
              ->leftJoin('adm_mst_section AS s', 's.section_id', '=', 'a.section_id')
              ->leftJoin('adm_mst_program AS p', 'p.program_id', '=', 'a.program_id')
              ->leftJoin('adm_mst_university_program AS up', 'up.university_program_id', '=', 'a.university_program_id')
              ->whereNull('section.announcements_id')
              ->whereNull('course_.announcements_id')
              ->whereNull('program_.announcements_id')
              ->where('a.client_id', AUth::user()->client_id);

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
                }
              }

              $results = $results->select('cu.course_user_id', 'a.*')
                        ->select(['a.announcements_id', 'a.course_id', 'a.name as title', 'a.description', 'a.is_active', 's.name as section_name','a.created_by'])
              ->get();

        //dd($results);


        
        /*$query = DB::table('adm_tran_announcements AS a')
          ->select('cu.course_user_id', 'a.*')
          ->select(['a.announcements_id', 'a.course_id', 'a.name as title', 'a.description', 'a.is_active', 's.name as section_name','a.created_by'])
          ->leftJoin('adm_trn_course_user AS cu', function ($join) {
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
          ->where('cu.user_id', Auth::id()); // Add user_id check here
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
          $query = $query->groupBy('a.announcements_id');
          if($request->sortby){
            if($request->sortby == 'date_asc') {
              $query = $query->orderBy('a.publish_on', 'asc');
            } else if($request->sortby == 'date_dsc') {
              $query = $query->orderBy('a.publish_on', 'desc');
            } else {
              $query = $query->orderBy('a.publish_on', 'desc');
            }
          }*/
          return DataTables::of($results)
            ->addIndexColumn()
            ->addColumn('title', function($row){
              return '<a href="'.route('teacher.announcement.view',$row->announcements_id).'">'.$row->title.'</a>';
            })
            ->addColumn('action', function($row){
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';
                          if (permissionCheck(['teacher_announcement_view_button','All Permission'])) {
                            $btn .= '<a href="'.route('teacher.announcement.view', $row->announcements_id).'" class="dropdown-item">'.__('adminstaticword.View').' '.__('adminstaticword.Announcements').'</a>';
                          }
                          $btn .= '<div class="dropdown-divider"></div>';
                          if (permissionCheck(['teacher_announcement_status_button','All Permission'])) {
                            $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->announcements_id.'" data-action="'.route('teacher.course.change_status_active').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                            ';
                          }

                          if($row->created_by == Auth::user()->id){
                            if (permissionCheck(['teacher_announcement_delete_button','All Permission'])) {
                              $btn .='<div class="dropdown-divider"></div>
                              <form class="form-delete" id="form_delete_' . $row->announcements_id . '" data-title="' . $row->title . '" action="' . route("teacher.course.delete", ['id' => $row->announcements_id, 'pid' => $row->announcements_id]) . '" method="post">
                                ' . csrf_field() . '
                                <button type="submit" class="dropdown-item text-danger">Delete</button>
                              </form>';
                            }
                          }
                            

                        $btn .='</div>
                        </div>';
               
                return $btn;
            })
            ->rawColumns(['title','action'])
            ->make(true);
      } 
      else {
        $this->data['sections_list'] = SectionModel::courseSection(NULL,Auth::user()->id);
        $this->data['title'] = __('adminstaticword.Announcements');
        return view(view_teacher.'.announcements.index', $this->data);
      }

    }

    public function view(Request $request, $id)
    {
      $this->data['id'] = $id;
      $this->data['row'] = AnnouncementModel::findOrFail($id);
      $this->data['programs'] = ProgramModel::where('client_id', '=' , Auth::User()->client_id)->orderBy("name")->get();
      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::user()->client_id,$this->data['row']->academic_group_id);
      $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.Announcements');
      $this->data['parent_title'] = __('adminstaticword.Announcements');
      $this->data['route_list'] = route('teacher.announcement.index');
      return view(view_teacher.'.announcements.view',$this->data);
    }
    public function download(Request $request, $id)
    {
      $row = AnnouncementModel::findOrFail($id);
      if(ImageHelper::file_exists_check('announcements/'.$row->announcement_file)){

      // if(file_exists(AWS_PATH.'/announcements/'.$row->announcement_file)){
        $filepath = url("/lms_media/announcements/".$row->announcement_file);
        $headers = array(
          'Content-Type: image/jpeg',
        );
        return Response::download($filepath, $row->announcement_file, $headers);
      }
    }

}