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
use App\CourseUser;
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
          //dd($parentChildAccount);
  /*
  Row Code : 
      $raw = "SELECT
      `a`.`announcements_id`,
      `a`.`client_id`,
      `a`.`program_id`,
      `a`.`term_id`,
      `a`.`university_program_id`,
      `a`.`academic_group_id`,
      `a`.`academic_struct_id`,
      `a`.`course_id`,
      `a`.`section_id`,
      `a`.`name`,
      `a`.`description`,
      `a`.`announcement_file`,
      `a`.`publish_on`,
      `a`.`expires_on`,
      `cu`.`course_user_id`,
      `cu`.`course_id` AS `cu_course_id`,
      `cu`.`section_id` AS `cu_section_id`,
      `cu`.`term_id` AS `cu_term_id`,
      `cu`.`user_id` AS `cu_user_id`,
      `c`.`program_id` AS `cu_program_id`
      FROM
          `adm_trn_course_user12` AS `cu`
      INNER JOIN `courses` AS `c`
      ON
          `cu`.`course_id` = `c`.`id`
      INNER JOIN `adm_mst_university_program_course` AS `upc`
      ON
          `upc`.`mst_courses_id` = `c`.`mst_courses_id`
      INNER JOIN `adm_tran_announcements` AS `a`
      ON
          `a`.`client_id` = `cu`.`client_id`
      WHERE
          `cu`.`user_id` = 5185 AND `a`.`is_active` = Y 
          AND(
              (
                  `a`.`course_id` IS NOT NULL AND `a`.`course_id` = `cu`.`course_id`
              ) OR 1 = 1
          ) AND(
              (
                  `a`.`section_id` IS NOT NULL AND `a`.`section_id` = `cu`.`section_id`
              ) OR 1 = 1
          ) AND(
              (
                  `a`.`program_id` IS NOT NULL AND `a`.`program_id` = `c`.`program_id`
              ) OR 1 = 1
          ) AND(
              (
                  `a`.`term_id` IS NOT NULL AND `a`.`term_id` = `cu`.`term_id`
              ) OR 1 = 1
          ) AND(
              (
                  `a`.`university_program_id` IS NOT NULL AND `a`.`university_program_id` = `upc`.`university_program_id`
              ) OR 1 = 1
          ) AND(
              (
                  `a`.`academic_struct_id` IS NOT NULL AND `a`.`academic_struct_id` IN(12, 2)
              ) OR 1 = 1
          ) 
          
      AND `a`.`course_id` = 51
      GROUP BY
      `a`.`announcements_id`";

  */      

      $announcements = CourseUser::from('adm_trn_course_user as cu')
      ->join('courses as c', 'cu.course_id', '=', 'c.id')
      ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
      //->join('adm_mst_section as s', 's.section_id','=', 'cu.section_id')
      ->join('adm_tran_announcements as a', function ($join) {
          $join->on('a.client_id', '=', 'cu.client_id');
      })
      ->where('cu.user_id', $user_id)
      ->where(function($con) use($user_id){
          $con->where('a.is_active', 'y')
          ->orWhere('a.created_by', $user_id);
      })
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
      //->where('a.course_id', 51)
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
          'a.created_by',
          'cu.course_user_id',
          'cu.course_id as cu_course_id',
          'cu.section_id as cu_section_id',
          'cu.term_id as cu_term_id',
          'cu.user_id as cu_user_id',
          'c.program_id as cu_program_id',
          //'s.name as section_name'
        ])
      ->get();

          return DataTables::of($announcements)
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
                              <form class="form-delete" id="form_delete_' . $row->announcements_id . '" data-title="' . $row->title . '" action="' . route("teacher.course.delete_announcement", ['id' => $row->announcements_id, 'pid' => $row->announcements_id]) . '" method="post">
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

        $filepath = url("/lms_media/announcements/".$row->announcement_file);
        $headers = array(
          'Content-Type: image/jpeg',
        );
        return Response::download($filepath, $row->announcement_file, $headers);
      }
    }

}