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
use App\ExaminationModel;
use App\SectionModel;
use App\CommonModel;


class CourseAssignmentController extends Controller
{
  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */

   public function index(Request $request, $id)
  {
    $user_id = Auth::id();
    if ($request->ajax()) {
       $currentTime = \Carbon\Carbon::now()->toDateTimeString();
       $query = ExaminationModel::from('adm_tran_examination as e')
        ->leftjoin('adm_tran_assign_exam_student as asgn_exm', 'asgn_exm.examination_id', '=', 'e.examination_id')
        ->join('adm_tran_course_content as cc', 'e.examination_id', '=', 'cc.media_content')
        ->join('adm_tran_course_structure_content_session as cscs', 'cc.course_content_id', '=', 'cscs.course_content_id')
        ->join('adm_tran_course_structure as cs', function($join) use($id) {
            $join->on('cs.course_structure_id', '=', 'cscs.course_structure_id')
                ->where('cs.course_id', '=', $id);
        })
        ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function($join) {
            $join->on(function($on) {
            $on->whereRaw('elps.routine_lesson_plan_session_id = asgn_exm.routine_lesson_plan_session_id')
            ->orWhereRaw('elps.course_structure_content_session_id = asgn_exm.course_structure_content_session_id')
            ->orWhereRaw('elps.examination_id = e.examination_id');
            });								
        
        })
        ->where('e.exam_type', '=', 'a');

        $section_id = $request->section_id;

        if (!empty($section_id)) {
            $query->where(function($q) use ($section_id) {
                $q->where('cs.section_id', $section_id); 
            });
        }

      //   ->where(function ($query) use ($user_id) {
      //     // Apply the condition based on `created_by`
      //     $query->where('cscs.created_by', $user_id)
      //           ->orWhere(function ($query) use ($user_id) {
      //               $query->where('cscs.created_by', '!=', $user_id)
      //                     ->where('cscs.is_active', 'y');
      //           });
      // })
        $query->select(
            'e.exam_type',
            'e.examination_id',
            'elps.start_time',
            'elps.end_time as end_at',
            'e.name as exam_name',
            'cs.course_id',
            'cs.course_structure_id',
            'e.duration',
            'cscs.course_structure_content_session_id',
            'cc.media_title',
            'cc.media_content',

          DB::raw("
              CASE 
                  WHEN (elps.start_time IS NULL AND elps.end_time IS NULL) 
                      THEN 'not_scheduled'
                  WHEN (asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND e.grace_time IS NULL AND '$currentTime' BETWEEN elps.start_time AND elps.end_time) 
                      THEN 'yet_to_start'
                  WHEN (asgn_exm.start_time IS NOT NULL AND asgn_exm.end_at IS NULL AND e.grace_time IS NULL AND '$currentTime' BETWEEN elps.start_time AND elps.end_time) 
                      THEN 'resume_exam'
                  WHEN (asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND e.grace_time IS NOT NULL AND '$currentTime' BETWEEN elps.start_time AND DATE_ADD(elps.start_time, INTERVAL e.grace_time MINUTE)) 
                      THEN 'yet_to_start'
                  WHEN (elps.start_time > '$currentTime') 
                      THEN 'upcoming'
                  WHEN (elps.start_time < '$currentTime') 
                      THEN 'completed'
                  WHEN (asgn_exm.start_time IS NULL AND e.grace_time IS NULL AND elps.end_time < '$currentTime') 
                      THEN 'expired'
                  WHEN (asgn_exm.start_time IS NULL AND e.grace_time IS NOT NULL AND DATE_ADD(elps.start_time, INTERVAL e.grace_time MINUTE) < '$currentTime') 
                      THEN 'expired'
              END as exam_scheduled_status
          ")
      )
    ->groupBy('e.examination_id')
    ->get(); 
      return DataTables::of($query)
        ->addIndexColumn()
        ->addColumn('action', function($row){
            $btn = '<div class="d-inline-block">
                    <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                    <div class="dropdown-menu dropdown-menu-end m-0">';
                      
                        $btn .= '<a href="'.Route("myexams.preprocessing",["slug" => str_slug($row->media_title),"id" => $row->media_content,'custom_param' => $row->course_structure_content_session_id]).'" class="dropdown-item">View Assignment</a>
                        <div class="dropdown-divider"></div>
                        ';
                        if (permissionCheck(['under_development', 'All Permission'])) {
                            $btn .= '<a href="'.route('admin.checkIndividualPaper', ['a', $row->media_content]).'" 
                                class="dropdown-item">
                                View Submissions
                                </a>
                                <div class="dropdown-divider"></div>';
                        }
                      $btn .= '<form class="form-delete" id="form_delete_'.$row->examination_id.'" data-title="'.$row->exam_name.'" action="'.route("course.delete_content",[$row->course_id, $row->course_structure_content_session_id]).'" method="post">
                      '.csrf_field().'
                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                      </form>


                    </div>
                    </div>';
                 
            $btn.= '<a href="'.route('course_contain_exam_setup.edit', [$row->examination_id,$row->course_id,$row->course_structure_id]).'" class="btn btn-sm btn-icon item-edit" ><i class="text-primary ti ti-pencil"></i></a>';

            return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
    } else {
        $course = Course::find($id);
        $course->title = $course->title . ' (' . $course->course_code . ')';

        $parentChildAccountwithnull = CommonModel::parentChildAccountStructureWithNull(Auth::User()->last_login_auth_struct);

        $sections_list = SectionModel::courseSection($id, null, $parentChildAccountwithnull);

        $section_id = null;
        if(count($sections_list) > 0 && $course->contain_seperation == 'n') {
            $section_id = $sections_list[0]->section_id;
        }

        $this->data['row'] = $course;
        $this->data['sections_list'] = $sections_list; 
        $this->data['section_id'] = $section_id; 

       $this->data['row']->title = $this->data['row']->title . ' (' . $this->data['row']->course_code . ')';

      $this->data['title'] = __('adminstaticword.Assignment');
      $this->data['custom_js'] = 'course_assignment.js';
      $this->data['tab_content'] = view(theme_admin.'.course.tabs.assignment', $this->data)->render();
      return view(theme_admin.'.course.form', $this->data);
    }
  }

  
       
}
