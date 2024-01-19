<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Helpers\CourseStructureHelper;

use DB;
use DataTables;
use Auth;

use App\Course;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\CourseTemplateHeaderModel;
use App\CourseTemplateModel;
use App\CourseStructureModel;
use App\CourseContentModel;
use App\CourseStructureContentSessionModel;
use App\CourseStudentPerformanceModel;
use App\SectionModel;
use App\CourseUser;
use App\CoursePageModel;
use App\MediaTypeModel;




class CourseController extends Controller
{
    
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
  */

  public function index(Request $request)
  {
    

    //dd(Auth::User()->id);


    if ($request->ajax()) {     
      //dd($request->course_code);
     /* $courses = Course::join('adm_tran_course_student as cs','cs.course_id','courses.id')
                  ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                  ->leftJoin('users as u','cu.user_id','u.id')
                  ->select(['courses.id', 'course_code', 'title', 'courses.is_active'])
                  ->groupBy('courses.id');
                  $courses->where('courses.client_id', '=' , Auth::User()->client_id);
                  $courses->where('cs.user_id', '=' , Auth::User()->id);

                  if(isset($request->course_code) && !empty($request->course_code)) {
                    $courses->where('courses.course_code', '=', $request->course_code);
                  } 
                  if(isset($request->course_name) && !empty($request->course_name)) {
                    $courses->where('courses.title', 'like', $request->course_name.'%');
                  }
                  
                  $courses->get();*/




$userId = Auth::User()->id;

$courses = DB::table('adm_tran_course_student as course_students')->select(
        
        'courses.*',
      
        \DB::raw('COUNT(course_contents.course_content_id) AS total_content'),
        \DB::raw('COUNT(course_contents.course_content_id) * 100 AS total_percentage'),
        \DB::raw('COUNT(course_student_performances.course_student_performance_id) AS contain_read_count'),
        \DB::raw('SUM(course_student_performances.performance_percentage) AS total_red_performance'),
        \DB::raw('(SUM(course_student_performances.performance_percentage) / COUNT(course_contents.course_content_id)) AS total_red_performance_percentage'),
        \DB::raw('group_concat(DISTINCT u.user_img) as instructor_images')
    )
    ->join('users','course_students.user_id','users.id')
    ->join('courses', 'course_students.course_id', '=', 'courses.id')
    ->join('adm_tran_course_structure as course_structures', 'course_structures.course_id', '=', 'courses.id')
    ->leftJoin('adm_tran_course_structure_content_session as course_structure_content_sessions', function ($join) {
        $join->on('course_structure_content_sessions.course_structure_id', '=', 'course_structures.course_structure_id')
            ->whereNotNull('course_structure_content_sessions.course_content_id');
    })
    ->leftJoin('adm_tran_course_content as course_contents', 'course_contents.course_content_id', '=', 'course_structure_content_sessions.course_content_id')
    ->leftJoin('adm_tran_course_student_performance as course_student_performances', function ($join) use ($userId) {
        $join->on('course_student_performances.course_structure_content_session_id', '=', 'course_structure_content_sessions.course_structure_content_session_id')
            ->where('course_students.user_id', '=', $userId)
            ->on('course_student_performances.student_id', '=', 'course_students.user_id');
    })
    // -----For instructor----- // 
    ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
    ->leftJoin('users as u','cu.user_id','u.id')
    // -----For instructor----- // 

    ->whereNotNull('course_contents.course_content_id')


    ->where('courses.is_active', '=', 'y')
    ->where('course_students.user_id', '=', $userId);


       $courses->where('courses.client_id', '=' , Auth::User()->client_id);
                 
                  if(isset($request->course_code) && !empty($request->course_code)) {
                    $courses->where('courses.course_code', '=', $request->course_code);
                  } 
                  if(isset($request->course_name) && !empty($request->course_name)) {
                    $courses->where('courses.title', 'like', $request->course_name.'%');
                  }
                  
              
    $courses = $courses->groupBy('course_students.course_student_id')
    ->get();
    
    //dd($courses);


      return DataTables::of($courses)
            ->addIndexColumn()
            ->addColumn('instructors', function($row) {
              if($row->instructor_images) {
                  $instructor_images = explode(',',$row->instructor_images);
                  $btn = '<div class="d-flex align-items-center avatar-group gap-1">';
                  foreach($instructor_images as $instructor_image)
                  {
                    $btn .= '<div class="avatar avatar-sm"><img src="'.AWS_PATH_SHOW.'/profile_img/'.$instructor_image.'" alt="Avatar" class="rounded-circle pull-up"></div>';
                  }
                  $btn .= '</div>';
                } else {
                  $btn = '';
                }
                return $btn;
            })
            ->addColumn('progress',function($row){

               return '<div class="progress">
                <div class="progress-bar '.$row->id.'" role="progressbar" style="width: '.$row->total_red_performance_percentage.'%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                '.round($row->total_red_performance_percentage).'%
                </div>';



            })
            ->addColumn('action', function($row){
                $btn = '<a href="'.route("student.course.content",$row->id).'" class="btn btn-sm btn-primary btn-icon item-edit"><i class="ti ti-chevron-right"></i></a>';
                return $btn;
            })
            ->rawColumns(['instructors','action','progress'])
            ->make(true);
    } else {
  return view(view_student.'.course.index');
    }
  }

  public function content(Request $request, $id)
  {
    
    if ($request->ajax()) {
      $course = Course::find($id);
      $course_template_id = $request->input('template_id');
      $course_structure_id = $request->input('struct_id');

      $template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)
                                     ->where('course_template_id', '=' ,$course_template_id)->first();

      $parent_template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)
                                            ->where('parent_course_template_id', '=' ,$course_template_id)->first();

      if($template && $template->is_leaf_node == 'y')
      {
        $contents = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                                                      ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                                                      ->leftJoin('adm_tran_course_student_performance',function($join) {
                                                        $join->on('adm_tran_course_student_performance.course_structure_content_session_id','adm_tran_course_structure_content_session.course_structure_content_session_id')
                                                        ->where('student_id', Auth::User()->id);
                                                      })
                                                      ->where('course_structure_id', '=' ,$course_structure_id)
                                                      ->where('term_id', '=', $course->term_id)->get([
                                                        'adm_tran_course_structure_content_session.course_structure_content_session_id',
                                                        'adm_mst_media_type.media_type_id',
                                                        'adm_mst_media_type.code',
                                                        'adm_mst_media_type.icon',
                                                        'adm_tran_course_content.media_title',
                                                        'adm_tran_course_content.media_content',
                                                        'adm_tran_course_student_performance.course_student_performance_id'
                                                      ]);
        $html  = '';
        foreach ($contents as $key => $content) 
        {
          $media_type = MediaTypeModel::where('media_type_id', '=', $content->media_type_id)->first();


         // $content_route = (in_array($content->code,['link'])) ? $content->media_content : route('student.course.view_content',[$id,$content->course_structure_content_session_id]);

           $content_route = route('student.course.view_content',[$id,$content->course_structure_content_session_id]);

          $html .= '<div class="card accordion-item border">
                        <h2 class="accordion-header d-flex align-items-center">
                          <i class="ti ti-grip-vertical ti-sm ms-3"></i>
                          <a class="accordion-button px-2 collapsed text-primary" href="'.$content_route.'" target="_blank">
                          <i class="ti ti-'.$content->icon.' ti-sm me-1"></i>
                          '.$content->media_title.'
                          </a>';
          if($content->course_student_performance_id) {
            $html .= '<div class="badge p-1 bg-label-success rounded-circle me-3">
                <i class="ti ti-check ti-md"></i>
              </div>';
          }               
            $html .= '</h2>
            </div>';
          }
      }
      else
      {



        $child_template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)
                                             ->where('parent_course_template_id', '=' ,$parent_template->course_template_id)->first();
        $html = '';
        $structures = CourseStructureModel::join('adm_tran_course_template', 'adm_tran_course_structure.course_template_id', '=', 'adm_tran_course_template.course_template_id')->where('course_id', '=' ,$course->id)->where('parent_course_structure_id', '=' , $course_structure_id)->get();

        //dd($structures);
        foreach ($structures as $key => $structure) {


          /*$per_formance = DB::select("


            DROP TEMPORARY TABLE IF EXISTS temp_child_relation;
            CREATE TEMPORARY TABLE temp_child_relation

            WITH RECURSIVE ParentHierarchy AS (
            SELECT course_structure_id, parent_course_structure_id,course_id
            FROM adm_tran_course_structure
            WHERE course_structure_id = 109 -- Starting point
            UNION ALL
            SELECT t.course_structure_id, t.parent_course_structure_id,t.course_id
            FROM adm_tran_course_structure t
            INNER JOIN ParentHierarchy ph ON t.parent_course_structure_id = ph.course_structure_id
            )
            SELECT * FROM ParentHierarchy
            WHERE course_structure_id != 109;


            select cr.*,
            scs.course_structure_content_session_id,
            sp.course_student_performance_id,
            sp.student_id,
            COUNT(scs.course_structure_content_session_id) AS total_conten,
            COUNT(scs.course_structure_content_session_id) * 100 AS total_percentage,
            COUNT(sp.course_student_performance_id) AS contain_read_count,
            SUM(sp.performance_percentage) AS total_red_performance,
            SUM(sp.performance_percentage) / COUNT(scs.course_structure_content_session_id) AS total_red_performance_percentage


            from temp_child_relation as cr 
            JOIN courses as c on c.id = cr.course_id
            JOIN adm_tran_course_structure_content_session as scs on scs.course_structure_id = cr.course_structure_id 
            left JOIN adm_tran_course_student_performance as sp on sp.course_structure_content_session_id = scs.course_structure_content_session_id
            and c.id= sp.course_id and sp.student_id = 188
            ;




            ");
          dd($per_formance);*/



          $per_formance = DB::select('call test_student_course_performance('.$structure->course_structure_id.','.Auth::User()->id.')');


          if(!empty($per_formance))
          {
            $total_red_performance_percentage = $per_formance[0]->total_red_performance_percentage;
          }
          else
          {
            $total_red_performance_percentage = 0;
          }

          


          if($total_red_performance_percentage)
          {


            $html .= '<div class="card accordion-item border">
            <h2 class="accordion-header d-flex align-items-center">
            <i class="ti ti-grip-vertical ti-sm ms-3"></i>
            <button
              type="button"
              class="accordion-button px-2 radio-course-structure collapsed"
              data-bs-toggle="collapse"
              data-bs-target="#collapse'.$structure->course_structure_id.'"
              aria-expanded="true" 
              data-id="courseStructure'.$structure->course_structure_id.'"
              data-course-id="'.$id.'"
              data-template-id="'.$structure->course_template_id.'" 
              data-struct-id="'.$structure->course_structure_id.'" 
              data-structure-name="'.$structure->title.'">
              '.$structure->title.'
            </button>
            <div class="align-items-center d-flex gap-2 px-3">
            <div class="align-items-center gap-2 user-progress w-px-100">
              <h6 class="mb-0">'.round($total_red_performance_percentage).'% done</h6>
            </div>
            <div class="chart-progress" data-color="secondary" data-series="'.round($total_red_performance_percentage).'"></div>
            </div>';      

          }
          else
          {


          $html .= '<div class="card accordion-item border">
                      <h2 class="accordion-header d-flex align-items-center">
                        <i class="ti ti-grip-vertical ti-sm ms-3"></i>
                        <button
                          type="button"
                          class="accordion-button px-2 radio-course-structure collapsed"
                          data-bs-toggle="collapse"
                          data-bs-target="#collapse'.$structure->course_structure_id.'"
                          aria-expanded="true" 
                          data-id="courseStructure'.$structure->course_structure_id.'"
                          data-course-id="'.$id.'"
                          data-template-id="'.$structure->course_template_id.'" 
                          data-struct-id="'.$structure->course_structure_id.'" 
                          data-structure-name="'.$structure->title.'">
                          '.$structure->title.'
                        </button>
                        <div class="align-items-center d-flex gap-2 px-3">
                        
                      </div>';
          }
          $html .= '</h2>
            <div id="collapse'.$structure->course_structure_id.'" class="accordion-collapse collapse">
              <div class="accordion-body">
                <div class="accordion mt-3 '.(empty($child_template->course_template_id) ? 'accordion-without-arrow' : '') .'" id="courseStructure'.$structure->course_structure_id.'"></div>
              </div>
            </div>
          </div>';
        }
      }
      return \Response::json(['html'=>$html]);
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['title'] = __('adminstaticword.Contents');
      $templates = CourseTemplateModel::where('course_template_header_id',$this->data['row']->course_template_header_id)->orderBy("parent_course_template_id");
      $this->data['template_names'] = '';
      if($templates->count()>0)
      {
        $template_names = $templates->pluck('name')->toArray();
        $this->data['template_names'] = implode(', ',$template_names);
      }
      $this->data['templates'] = $templates->get();
      $this->data['custom_js'] = 'course_contents.js';
      $this->data['tab_content'] = view(view_student.'.course.tabs.contents', $this->data)->render();
      return view(view_student.'.course.form', $this->data);
    }
  }

  public function view_content(Request $request, $id, $cid)
  {
      $course_structure_content_session_id = $cid;

      $get_media_title = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                          ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                          ->where('course_structure_content_session_id', '=' ,$course_structure_content_session_id)
                          ->first(['course_structure_content_session_id','course_structure_id','media_title','media_content','media_path','code']);

                          // echo "<pre>";
                          // print_r($get_media_title);
                          // echo "</pre>";

                          //dd($get_media_title);

    

    
    
    //dd('123');
    //Add Performance Data to CourseStudentPerformance Table
    CourseStudentPerformanceModel::addCourseContentPerformanceData($id, $cid);
    

      //dd($id, $cid);

      if($get_media_title->code == 'link')
      {
        $this->data['row'] = Course::find($id);
        $this->data['id']=$id;
        $this->data['media_content_url'] = $get_media_title->media_content;
        $this->data['title'] = __('adminstaticword.Contents');
    
        return view(view_student.'.course.form_viewlink', $this->data);
      }
      else if($get_media_title->code == 'Quiz' || $get_media_title->code == 'Assignment'){
        
        return redirect()->route('myexams.preprocessing',['exam',$get_media_title->media_path]);

      }
      else
      {
        //View Content
        $course_structure_content_session = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
        ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
        ->where('course_structure_content_session_id', '=' ,$cid)
        ->first(['course_structure_content_session_id','course_structure_id','media_title','media_content','media_path','code']);

        $structure = CourseStructureModel::find($course_structure_content_session->course_structure_id);
        $contents = CourseStructureContentSessionModel::join('adm_tran_course_structure', 'adm_tran_course_structure_content_session.course_structure_id', '=', 'adm_tran_course_structure.course_structure_id')
        ->join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
        ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
        ->where('adm_tran_course_structure.course_id', '=' ,$id)
        ->get(
          [
            'adm_tran_course_structure_content_session.course_structure_content_session_id',
            'adm_tran_course_structure_content_session.course_structure_id',
            'adm_tran_course_content.media_type_id',
            'adm_tran_course_content.media_title',
            'adm_mst_media_type.icon'
          ]);
        $parent_course_structure_id = $structure->parent_course_structure_id;
        $structure_hierarchy[] = $structure->course_structure_id;
        while($parent_course_structure_id>0) {
          $temp_structure = CourseStructureModel::find($parent_course_structure_id);
          $parent_course_structure_id = $temp_structure->parent_course_structure_id;
          $structure_hierarchy[] = $temp_structure->course_structure_id;
        }
        $structures = CourseStructureModel::join('adm_tran_course_template', 'adm_tran_course_structure.course_template_id', '=', 'adm_tran_course_template.course_template_id')
        ->where('course_id', '=' ,$id)
        ->get(
              [
                'adm_tran_course_structure.course_structure_id',
                'adm_tran_course_structure.course_template_id',
                'adm_tran_course_template.parent_course_template_id',
                'adm_tran_course_structure.course_id',
                'adm_tran_course_structure.parent_course_structure_id',
                'adm_tran_course_structure.title',
                'adm_tran_course_structure.is_active',
                'adm_tran_course_template.is_leaf_node',
              ]
            );
    }    
    $this->data['row'] = Course::find($id);
    $this->data['title'] = __('adminstaticword.Contents');
    $this->data['course'] = Course::find($structure->course_id);
    $this->data['course_structure_content_session'] = $course_structure_content_session;
    $this->data['custom_js'] = 'course_contents1.js';
    $this->data['structure_hierarchy'] = CourseStructureHelper::get_structure_tree($this->data['row']->course_template_header_id, $structures->toArray(), array(), $contents->toArray(), $structure_hierarchy, $cid, 's');
    $this->data['tab_content'] = view(view_student.'.course.tabs.view_content', $this->data)->render();
    return view(view_student.'.course.form', $this->data);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */

  public function page(Request $request, $id)
  {
    if ($request->ajax()) {
      $pages = DB::table('adm_trn_course_page as cp')
                      ->join('users as u','u.id','cp.created_by')
                      ->where('cp.client_id', Auth::User()->client_id)
                      ->where('cp.course_id', $id)
                      ->where('cp.is_active', 'y')
                      ->select(['course_page_id', 'course_id', 'title', 'content', 'is_active','publish_on'])
                      ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by");
      if(isset($request->sortby) && $request->sortby) {
        if($request->sortby == 'id_desc') {
          $pages = $pages->orderBy('cp.course_page_id', 'desc');
        } else if($request->sortby == 'date_asc') {
          $pages = $pages->orderBy('cp.publish_on', 'asc');
        } else {
          $pages = $pages->orderBy('cp.publish_on', 'desc');
        }
      }
      $pages = $pages->get();
      return DataTables::of($pages)
            ->addIndexColumn()
            ->addColumn('publish_on', function($row){
              return date('d-M-Y',strtotime($row->publish_on));
            })
            ->addColumn('action', function($row){
              //  $btn = '<div class="d-inline-block"><a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a><div class="dropdown-menu dropdown-menu-end m-0">';

                            //$btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->course_page_id.'" data-action="'.route('course.page_change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a><div class="dropdown-divider"></div>';

                            
                            
                       //     $btn .= '<form class="form-delete" id="form_delete_'.$row->course_page_id.'" data-title="'.$row->title.'" action="'.route("course.destroy",$row->course_page_id).'" method="post">'.csrf_field().'<button type="submit" class="dropdown-item text-danger">Delete</button></form>';
               // $btn .= '</div></div>';

                $btn = '<a href="'.route('student.pages.viewpage', ['id' => $row->course_page_id, 'course_id' => $row->course_id]).'" class="btn btn-label-primary">'.__('adminstaticword.view_full_page').' </a>';

              //  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('course.update_page', [$row->course_id,$row->course_page_id]).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Page').'"><i class="text-primary ti ti-pencil"></i></a>';
                return $btn;
            })
            ->rawColumns(['publish_on','action'])
            ->make(true);
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['title'] = __('adminstaticword.Pages');
      $this->data['custom_js'] = 'course_pages.js';
      $this->data['tab_content'] = view(view_student.'.course.tabs.pages', $this->data)->render();
      return view(view_student.'.course.form', $this->data);
    }
  }

  public function viewpage(Request $request, $id)
  {
    $this->data['id'] = $id;
    $this->data['row'] = CoursePageModel::findOrFail($id);
    $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.Pages');
    $this->data['parent_title'] = __('adminstaticword.Pages');
    $this->data['route_list'] = route('student.course.page',$request->course_id);
    return view(view_student.'.course.viewpage', $this->data);
  }

}