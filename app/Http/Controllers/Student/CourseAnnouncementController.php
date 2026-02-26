<?php

namespace App\Http\Controllers\Student;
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
use App\Course;
use App\Terms;
use App\CommonModel;
use App\CourseStudentModel;
use App\Models\StudentCertification;


class CourseAnnouncementController extends Controller
{
  public function index(Request $request, $id)
  {
    if ($request->ajax()) {

      $user_id = Auth::user()->id;
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      // Subquery for section
      $sectionSubquery = AnnouncementModel::from('adm_tran_announcements as a')
          ->leftJoin('adm_tran_course_student as cu', function($join) use($user_id) {
              $join->on('cu.course_id', '=', 'a.course_id')
                  ->on('cu.section_id', '=', 'a.section_id')
                  ->where('cu.user_id', '=', $user_id);
          })
          ->where('a.section_id', '>', 0)
          ->whereNull('cu.course_student_id')
          ->select('a.announcements_id');

      // Subquery for course
      $courseSubquery = AnnouncementModel::from('adm_tran_announcements as a')
          ->leftJoin('adm_tran_course_student as cu', function($join) use($user_id) {
              $join->on('cu.course_id', '=', 'a.course_id')
                  ->on('cu.section_id', '=', 'a.section_id')
                  ->where('cu.user_id', '=', $user_id);
          })
          ->where('a.section_id', '>', 0)
          ->whereNull('cu.course_student_id')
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
        ->leftJoin('adm_tran_course_student as cu', function($join) use($user_id) {
            $join->on('cu.course_id', '=', 'c.id')
                ->where('cu.user_id', '=', $user_id);
        })
        ->whereNull('cu.course_student_id')
        ->select('a.announcements_id');

      // Main query
      $results = AnnouncementModel::from('adm_tran_announcements as a')
        ->join('users as u', 'u.id', '=', 'a.created_by')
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
          }
        }

        $results = $results->select(['a.announcements_id', 'a.course_id', 'a.name as title', 'a.description', 'a.is_active', 's.name as section_name','a.publish_on','a.expires_on','c.title as course_title','u.full_name as created_by'])                  
        ->get();



      /*$announcements =  DB::table('adm_tran_announcements as ca') 
                  ->join('users as u','u.id','ca.created_by')
                  ->leftJoin('adm_mst_section as s','s.section_id','ca.section_id')
                  ->where('ca.client_id', Auth::User()->client_id)
                  ->where('ca.course_id', $id)
                  ->where('ca.is_active', 'y')
                  ->whereRaw('CURDATE() BETWEEN ca.publish_on AND ca.expires_on')
                  

                  ->select(['announcements_id', 'ca.name as title']);
      if(isset($request->sortby) && $request->sortby) {
        if($request->sortby == 'id_desc') {
          $announcements = $announcements->orderBy('cp.course_page_id', 'desc');
        } else if($request->sortby == 'date_asc') {
          $announcements = $announcements->orderBy('cp.publish_on', 'asc');
        } else {
          $announcements = $announcements->orderBy('cp.publish_on', 'desc');
        }
      }
      $announcements = $announcements->get();*/


      return DataTables::of($results)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<a href="'.route('student.announcement.view',$row->announcements_id).'" class="btn btn-label-primary">'.__('adminstaticword.view_announcement').'</a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    } else {
      $courseStudent = CourseStudentModel::where('course_id', $id)->where('user_id', Auth::User()->id)->first();
      $this->data['certificate'] = null;

      if ($courseStudent) {
        $certificate = StudentCertification::where('course_student_id', $courseStudent->course_student_id)->where('is_publish', 'y')->first();
        if ($certificate) {
          $this->data['certificate'] = $certificate;
        }
      }
      $this->data['row'] = Course::find($id);
      $this->data['title'] = __('adminstaticword.Announcements');
      $this->data['custom_js'] = 'course_announcements.js';
      $this->data['tab_content'] = view(view_student.'.course.tabs.announcements', $this->data)->render();
      return view(view_student.'.course.form', $this->data);
    }
  }     
}
