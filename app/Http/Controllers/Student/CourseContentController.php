<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Helpers\CourseStructureHelper;

use DB;
use Auth;

use App\Course;
use App\CourseTemplateModel;
use App\CourseStructureModel;
use App\CourseStructureContentSessionModel;
use App\CourseStudentPerformanceModel;
use App\MediaTypeModel;
use App\CourseStudentModel;
use App\Models\PollSettingsModel;
use App\Models\PollContentModel;


class CourseContentController extends Controller
{

  public function content(Request $request, $id)
  {
    $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
    if ($request->ajax()) {
      $course = Course::find($id);
      $section_id = NULL;
      if($course->contain_seperation == 'n')
      {
        if(DB::table('adm_tran_course_student')->where('course_id', $id)->where('user_id', $userId)->exists())
        {
          $section_id = DB::table('adm_tran_course_student')->where('course_id', $id)->where('user_id', $userId)->first()->section_id;
        }
      }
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
                                                      ->leftJoin('adm_tran_course_student_performance',function($join) use($userId) {
                                                        $join->on('adm_tran_course_student_performance.course_structure_content_session_id','adm_tran_course_structure_content_session.course_structure_content_session_id')
                                                        ->where('student_id', $userId);
                                                      })
                                                      ->where('course_structure_id', '=' ,$course_structure_id)
                                                      ->where('term_id', '=', $course->term_id)
                                                      ->where('adm_tran_course_structure_content_session.is_active', '=', 'y');
        if($contents->count() == 0) {
          $html = '<h6 class="text-center">No data found</h6>';
        } else {
          $html  = '';
          $contents = $contents->get([
            'adm_tran_course_structure_content_session.course_structure_content_session_id',
            'adm_mst_media_type.media_type_id',
            'adm_mst_media_type.code',
            'adm_mst_media_type.icon',
            'adm_tran_course_content.media_title',
            'adm_tran_course_content.media_content',
            'adm_tran_course_student_performance.course_student_performance_id'
          ]);
          foreach ($contents as $key => $content) 
          {
            $media_type = MediaTypeModel::where('media_type_id', '=', $content->media_type_id)->first();
            $target = '';
            if($content->code =='quiz' || $content->code =='assignment')
            {
              //$content_route =route("myexams.preprocessing",["slug" => str_slug($content->media_title),"id" => $content->media_content]);
              $content_route = "#";
            }
            else
            {
              if($content->code =='link') $target = 'target="_blank"';
              $content_route = route('student.course.view_content',[$id,$content->course_structure_content_session_id]);
            }
            $html .= '<div class="card accordion-item border">
                          <h2 class="accordion-header d-flex align-items-center">
                            <i class="ti ti-grip-vertical ti-sm ms-3"></i>
                            <a class="accordion-button px-2 collapsed text-primary" href="'.$content_route.'" '.$target.'>
                            <i class="ti ti-'.$content->icon.' ti-sm me-1"></i>
                            '.$content->media_title.'
                            </a>';


            if($content->code =='quiz' || $content->code =='assignment')
            {

              $exam_status = getexaminationStateForStudent($content->media_content);

          

              //$content_route =route("myexams.preprocessing",["slug" => str_slug($content->media_title),"id" => $content->media_content]);

                if($exam_status->exam_scheduled_status == 'yet_to_start'){
                    $html .= '<div class="text-md-end w-100 pb-1"><form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.preprocessing",["slug" => str_slug($exam_status->name),"id" => $exam_status->examination_id]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary">Start Exam</button></form></div>';
                }
                else if($exam_status->exam_scheduled_status == 'resume_exam'){
                    $html .= '<div class="text-md-end w-100 pb-1"><form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.resume_exam",["slug" => str_slug($exam_status->name),"id" => $exam_status->examination_id]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary">Resume Exam</button></form></div>';
                }
                else if($exam_status->exam_scheduled_status == 'expired'){
                    $html .= '<div class="text-md-end w-100 pb-1"><button type="button" name="processed_examination" class="btn-sm me-1 btn btn-label-danger">Expired</button></div>';
                }
                else if($exam_status->exam_scheduled_status == 'upcoming'){
                    $html .= '<div class="text-md-end w-100 pb-1"><button type="button" name="processed_examination" class="btn-sm me-1 btn btn-label-info">Upcoming</button></div>';
                }
                else if($exam_status->exam_scheduled_status == 'completed'){
                  $html .= '<div class="d-flex">';
                    if($exam_status->result_publish_type == 'i' || $exam_status->result_process_status == 'c'){


                        if($exam_status->exam_review_by_student=='y')
                        {

                        $html .= '
                          <div class="text-md-end w-100 pb-1"><a href="'.route("myexams.view_exam_paper",$exam_status->assign_exam_student_id).'" class="btn btn-sm me-1 btn-label-success" title="View Solution"><i class="fa fa-id-card-o"></i>View Exam Paper</a></div>';

                        }



                        $html .= '
                        <div class="text-md-end w-100 pb-1"><a href="'.route("myexams.result",$exam_status->assign_exam_student_id).'" class="btn btn-sm me-1 btn-label-success" title="Show Result"><i class="fa fa-id-card-o"></i> Show Result</a></div>
                        <div class="text-md-end w-px-250 pb-1"><form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.reattempt_exam",["slug" => str_slug($exam_status->name),"id" => $exam_status->examination_id]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary">Reattempt Exam</button></form></div>';
                    } else {
                        $html .= '
                        <div class="text-md-end w-100 pb-1"><button type="button" class="btn btn-sm me-1 btn-label-warning">Not yet published</button></div>';
                    }
                    $html .= '</div>';
                } else {
                  $html .= '<div class="text-md-end w-100 pb-1"><form class="pre-process-examination" name="pre_process_examination" method="post"" action="'.Route("myexams.preprocessing",["slug" => str_slug($exam_status->name),"id" => $exam_status->examination_id]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary">Start Exam</button></form></div>';
                }



              
              //$html .= '<button type="button" class="btn btn-label-success waves-effect btn-sm me-1 change-status" ><i class="ti ti-check"></i></button>';
            }


            if($content->course_student_performance_id) {
              $html .= '<div class="badge p-1 bg-label-success rounded-circle me-3">
                  <i class="ti ti-check ti-md"></i>
                </div>';
            } else {
              $html .= '<div style="margin-right:3.2rem"></div>';
            }              
              $html .= '</h2>
              </div>';
          }
        }
      }
      else
      {



        $child_template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)
                                             ->where('parent_course_template_id', '=' ,$parent_template->course_template_id)->first();
        $structures = CourseStructureModel::join('adm_tran_course_template', 'adm_tran_course_structure.course_template_id', '=', 'adm_tran_course_template.course_template_id')

        ->where('course_id', '=' ,$course->id)
        ->where('parent_course_structure_id', '=' , $course_structure_id)
        ->where('adm_tran_course_structure.is_active', '=' , 'y');
        if($section_id) {
          $structures = $structures->where('section_id', '=' , $section_id);
        }
        if($structures->count() == 0) {
          $html = '<h6 class="text-center">No data found</h6>';
        } else {
          $html = '';
          $structures = $structures->get();
          foreach ($structures as $key => $structure) 
          {
            $per_formance = DB::select('call test_student_course_performance('.$structure->course_structure_id.','.$userId.')');
            if(!empty($per_formance)) {
              $total_red_performance_percentage = $per_formance[0]->total_red_performance_percentage;
            } else {
              $total_red_performance_percentage = 0;
            }
            // Determine the data-color attribute based on the percentage
            if ($total_red_performance_percentage <= 30) {
              $data_color = 'danger'; // Red
            } elseif ($total_red_performance_percentage <= 75) {
                $data_color = 'warning'; // Yellow
            } else {
                $data_color = 'success'; // Green
            }
            if($total_red_performance_percentage) {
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
              <div class="chart-progress" data-color="'.$data_color.'" data-series="'.round($total_red_performance_percentage).'"></div>
              </div>';      

            } else {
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
    $userId = Auth::user()->id;
    $clientId = Auth::user()->client_id;
    $course_structure_content_session_id = $cid;
    $get_media_title = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                        ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                        ->where('course_structure_content_session_id', '=' ,$course_structure_content_session_id)
                        ->first(['course_structure_content_session_id','course_structure_id','media_title','media_content','media_path','code']);
   
    //Add Performance Data to CourseStudentPerformance Table
    CourseStudentPerformanceModel::addCourseContentPerformanceData($id, $cid);

    if($get_media_title->code == 'link')
    {
      $this->data['row'] = Course::find($id);
      $this->data['id']=$id;
      $this->data['media_content_url'] = $get_media_title->media_content;
      $this->data['title'] = __('adminstaticword.Contents');
      return view(view_student.'.course.form_viewlink', $this->data);
    }
    
    else if($get_media_title->code == 'quiz' || $get_media_title->code == 'assignment'){
      //return redirect()->route('myexams.preprocessing',['exam',$get_media_title->media_path]);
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
      $html = '<div class="card accordion-item border">
                    <h2 class="accordion-header d-flex align-items-center">
                        <i class="ti ti-grip-vertical ti-sm ms-3"></i>
                        <a class="accordion-button px-2 collapsed text-primary" href="' . $get_media_title->media_path . '">
                            <i class="ti ti-' . ($get_media_title->code == 'quiz' ? 'quiz' : 'assignment') . ' ti-sm me-1"></i>
                            ' . $get_media_title->media_title . '
                        </a>';

        // Add buttons for quiz or assignment
        $exam_status = getexaminationStateForStudent($get_media_title->media_content);
        if ($exam_status->exam_scheduled_status == 'yet_to_start') {
            $html .= '<div class="text-md-end w-100 pb-1">
                        <form class="pre-process-examination" name="pre_process_examination" method="post" action="' . Route("myexams.preprocessing", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id]) . '")">
                            ' . csrf_field() . '
                            <button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary">Start Exam</button>
                        </form>
                    </div>';
        } elseif ($exam_status->exam_scheduled_status == 'resume_exam') {
            $html .= '<div class="text-md-end w-100 pb-1">
                        <form class="pre-process-examination" name="pre_process_examination" method="post" action="' . Route("myexams.resume_exam", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id]) . '")">
                            ' . csrf_field() . '
                            <button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary">Resume Exam</button>
                        </form>
                    </div>';
        } elseif ($exam_status->exam_scheduled_status == 'expired') {
            $html .= '<div class="text-md-end w-100 pb-1">
                        <button type="button" name="processed_examination" class="btn-sm me-1 btn btn-label-danger">Expired</button>
                    </div>';
        } elseif ($exam_status->exam_scheduled_status == 'upcoming') {
            $html .= '<div class="text-md-end w-100 pb-1">
                        <button type="button" name="processed_examination" class="btn-sm me-1 btn btn-label-info">Upcoming</button>
                    </div>';
        } elseif ($exam_status->exam_scheduled_status == 'completed') {
            if ($exam_status->result_publish_type == 'i' || $exam_status->result_process_status == 'c') {
                if ($exam_status->exam_review_by_student == 'y') {
                    $html .= '<div class="text-md-end w-100 pb-1">
                                <a href="' . route("myexams.view_exam_paper", $exam_status->assign_exam_student_id) . '" class="btn btn-sm me-1 btn-label-success" title="View Solution">
                                    <i class="fa fa-id-card-o"></i> View Exam Paper
                                </a>
                            </div>';
                }
                $html .= '<div class="text-md-end w-100 pb-1">
                            <a href="' . route("myexams.result", $exam_status->assign_exam_student_id) . '" class="btn btn-sm me-1 btn-label-success" title="Show Result">
                                <i class="fa fa-id-card-o"></i> Show Result
                            </a>
                            <form class="pre-process-examination" name="pre_process_examination" method="post" action="' . Route("myexams.reattempt_exam", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id]) . '")">
                                ' . csrf_field() . '
                                <button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary">Reattempt Exam</button>
                            </form>
                        </div>';
            } else {
                $html .= '<div class="text-md-end w-100 pb-1">
                            <button type="button" class="btn btn-sm me-1 btn-label-warning">Not yet published</button>
                        </div>';
            }
        } else {
            $html .= '<div class="text-md-end w-100 pb-1">
                        <form class="pre-process-examination" name="pre_process_examination" method="post" action="' . Route("myexams.preprocessing", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id]) . '")">
                            ' . csrf_field() . '
                            <button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary">Start Exam</button>
                        </form>
                    </div>';
        }

        $html .= '</h2></div>'; // Close accordion-item and h2 tags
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
    $this->data['structure_hierarchy'] = CourseStructureHelper::get_structure_tree($this->data['row']->course_template_header_id, $structures->toArray(), array(), $contents->toArray(), $structure_hierarchy, $cid, 's');
    if($get_media_title->code == 'poll')
    {
      $this->data['total_students_by_course'] = CourseStudentModel::where('client_id',$clientId)->where('course_id',$id)->count();
      $pollSettings = PollSettingsModel::where('poll_settings_id',$course_structure_content_session->media_content)->first();
      $this->data['pollQuestions'] = PollContentModel::getPollVoting($course_structure_content_session->media_content,$userId);
      //dd($this->data['pollQuestions']);
      $this->data['pollTotalQuestions'] = count($this->data['pollQuestions']);
      $this->data['custom_js'] = 'poll_response.js';
      $this->data['tab_content'] = view(view_student.'.course.tabs.view_poll', $this->data)->render();
    }
    else
    {
      $this->data['custom_js'] = 'course_contents1.js';
      $this->data['tab_content'] = view(view_student.'.course.tabs.view_content', $this->data)->render();
    }
    return view(view_student.'.course.form', $this->data);
  }
}