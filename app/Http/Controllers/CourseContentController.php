<?php

namespace App\Http\Controllers;
use App;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Helpers\CourseStructureHelper;
use Illuminate\Support\Facades\Crypt;
use Validator;
use Auth;
use DB;
use Session;
use App\Course;
use App\CourseTemplateModel;
use App\CourseStructureContentSessionModel;
use App\CourseContentModel;
use App\MediaTypeModel;
use App\CourseStructureModel;
use App\CourseStudentModel;
use App\Models\PollSettingsModel;
use App\Models\PollContentModel;
use App\SectionModel;
use App\CommonModel;
use App\CoModel;
use App\Models\ActivityLog;
use App\Models\CourseStructureCoMapping;
use App\Models\ScormItems;
use App\Models\ScormTrackingData;
use App\Models\CourseSurveyHeaderModel;
use App\Models\TempCopyContent;

use Carbon\Carbon;

use App\ExaminationModel;
use App\ExaminationConfigurationModel;
use App\Models\ExaminationLessonPlanSchedule;
use App\Models\CourseContentImageModel;
use App\Helpers\ImageHelper;
class CourseContentController extends Controller
{

  public function content(Request $request, $id)
  {
    
    $this->data['id'] = $id;

    $userId = Auth::User()->id;
    if ($request->ajax()) {
      $course = Course::find($id);
      $course_template_id = $request->input('template_id');
      $course_structure_id = $request->input('struct_id');
      $section_id = $request->input('section_id');
      $structure_details = CourseStructureModel::join('adm_tran_course_template as ct', 'adm_tran_course_structure.course_template_id', 'ct.course_template_id')
                                               ->where('adm_tran_course_structure.course_structure_id',$course_structure_id);
      $is_leaf_node = 'n';
      if($structure_details->exists())
      {
        $is_leaf_node = $structure_details->first(['ct.is_leaf_node'])->is_leaf_node;
      }

      //Get All Course Structure By Course ID and Section ID (When course.contain_seperation = 'n')
      $structures = CourseStructureModel::getCourseStructures('op', $id, $section_id);

      //Get All Course Content By Course ID and Section ID (When course.contain_seperation = 'n')
      $contents = CourseStructureContentSessionModel::getCourseContents('op', $id, $section_id);
      
      $structure_hierarchy = CourseStructureHelper::get_structure_hierarchy($id, $course->course_template_header_id, $structures->toArray(), array(), $contents->toArray(), 'op', $course_structure_id, $course_template_id, $is_leaf_node);
      return \Response::json(['html'=>$structure_hierarchy]);
    } else {
      $course = Course::find($id);
      $course->title = $course->title . ' (' . $course->course_code . ')';


      $parentChildAccountwithnull = CommonModel::parentChildAccountStructureWithNull(Auth::User()->last_login_auth_struct);


      $sections_list = SectionModel::courseSection($id,null,$parentChildAccountwithnull);

      //dd($sections_list);

      $parent_id = 0;
      $section_id = NULL;
      if(count($sections_list)>0 && $course->contain_seperation == 'n') {
        $section_id = $sections_list[0]->section_id;
      }
      $this->data['row'] = $course;
      $this->data['sections_list'] = $sections_list;
      $this->data['title'] = __('adminstaticword.Contents');
      
      //Get All Course Structure By Course ID and Section ID (When course.contain_seperation = 'n')
      $structures = CourseStructureModel::getCourseStructures('op', $id, $section_id);

      //Get All Course Content By Course ID and Section ID (When course.contain_seperation = 'n')
      $contents = CourseStructureContentSessionModel::getCourseContents('op', $id, $section_id);

      $this->data['structure_hierarchy'] = CourseStructureHelper::get_structure_hierarchy($id, $course->course_template_header_id, $structures->toArray(), array(), $contents->toArray(), 'op', $parent_id);
      //dd($this->data['structure_hierarchy']);
      $templates = CourseTemplateModel::where('course_template_header_id',$this->data['row']->course_template_header_id)->orderBy("parent_course_template_id");
      $this->data['template_names'] = '';
      if($templates->count()>0)
      { 
        $template_names = $templates->pluck('name')->toArray();
        $this->data['template_names'] = implode(', ',$template_names);
      }
      $this->data['templates'] = $templates->get();
      $this->data['custom_js'] = 'course_contents.js';
      $this->data['tab_content'] = view(theme_admin.'.course.tabs.contents', $this->data)->render();
      return view(theme_admin.'.course.form', $this->data);
    }
  }

  public function content_bkp(Request $request, $id)
  {


    if ($request->ajax()) {


      $course = Course::find($id);
      $course_template_id = $request->input('template_id');
      $course_structure_id = $request->input('struct_id');
      $section_id = $request->input('section_id');

     

      $template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)
      ->where('course_template_id', '=' ,$course_template_id)->orderBy('course_template_id','ASC')->first();

      $parent_template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)->where('parent_course_template_id', '=' ,$course_template_id)->first();
      


      if($template && $template->is_leaf_node == 'y')
      {
        $contents = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')

        ->where('course_structure_id', '=' ,$course_structure_id)
        ->where('term_id', '=', $course->term_id)->get(
          [
            'adm_tran_course_structure_content_session.*',
            'adm_tran_course_content.media_type_id',
            'adm_tran_course_content.media_title',
            'adm_tran_course_content.media_content',
            'adm_tran_course_content.media_path',
            'adm_mst_media_type.code',
            'adm_mst_media_type.icon','adm_mst_media_type.name as media_type_name'
          ]);
        $html  = '';

        
        
        foreach ($contents as $key => $content) 
        {
          $target = '';
         
          if($content->code =='quiz' || $content->code =='assignment')
          {
            $content_route = "#";
          }
          else
          {
            $content_route = (in_array($content->code,['link'])) ? $content->media_content : route('course.view_content',[$id,$content->course_structure_content_session_id]);
            if($content->code =='link') $target = 'target="_blank"';
          }
          
          $html .= '<div class="card accordion-item border">
                        <div class="accordion-header d-flex align-items-center">
                          <i class="ti ti-grip-vertical ti-sm ms-2"></i>
                          <div class="form-check ms-2">
                            <input class="form-check-input content-checkbox" type="checkbox" name="multi_content_id[]" value="'.$content->course_structure_content_session_id.'" id="content_checkbox_'.$content->course_structure_content_session_id.'">
                          </div>
                          <a class="accordion-button px-2 collapsed text-primary" href="'.$content_route.'" '.$target.'>
                          <i class="ti ti-'.$content->icon.' ti-sm me-1"></i>
                          '.substr($content->media_title, 0, 70) . (strlen($content->media_title) > 70 ? '...' : '').'
                          </a>';

            if($content->code =='quiz' || $content->code =='assignment')
            {

              $exam_status = getexaminationState($content->media_content);
              //dd($exam_status);
              if($exam_status)
              {

              

              //$content_route =route("myexams.preprocessing",["slug" => str_slug($content->media_title),"id" => $content->media_content]);

                if($exam_status->exam_scheduled_status == 'yet_to_start'){

                    // $html .= '<div class="d-flex w-100">';
                    // $html .= '  <div><form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("course_contain_exam_setup.assignStudentQuizAssignment",[$exam_status->examination_id, $content->course_structure_content_session_id]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary"><i class="ti ti-link ti-sm me-1"></i> Assign Student</button></form></div>';
                    $html .= '  <div class="text-md-end w-100 pb-1"><form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.preprocessing",["slug" => str_slug($exam_status->name),"id" => $exam_status->examination_id]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary"><i class="ti ti-corner-down-right ti-sm me-1"></i> Start Exam</button></form></div>';
                    // $html .= '</div>';
                }
                else if($exam_status->exam_scheduled_status == 'resume_exam'){
                    $html .= '<div class="text-md-end w-100 pb-1"><form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.resume_exam",["slug" => str_slug($exam_status->name),"id" => $exam_status->examination_id]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary">Resume Exam</button></form></div>';
                }
                else if($exam_status->exam_scheduled_status == 'expired'){
                    $html .= '<div class="text-md-end w-100 pb-1"><form class="pre-process-examination" name="pre_process_examination" method="post" action="#")">'.csrf_field().'<button type="button" name="processed_examination" class="btn-sm me-1 btn btn-label-danger">Expired</button></form></div>';
                }
                else if($exam_status->exam_scheduled_status == 'upcoming'){
                    $html .= '<div class="text-md-end w-100 pb-1"><form class="pre-process-examination" name="pre_process_examination" method="post" action="#")">'.csrf_field().'<button type="button" name="processed_examination" class="btn-sm me-1 btn btn-label-info">Upcoming</button></form></div>';
                }
                else if($exam_status->exam_scheduled_status == 'completed'){
                  if($exam_status->result_publish_type == 'i' || $exam_status->result_process_status == 'c'){
                      $html .= '
                      <div class="text-md-end w-100 pb-1"><a href="'.route("myexams.adminResult",$exam_status->examination_id).'" class="btn btn-sm me-1 btn-label-success" title="Show Result"><i class="fa fa-id-card-o"></i> Show Result</a></div>';
                  } else {
                      $html .= '
                      <div class="text-md-end w-100 pb-1"><button type="button" class="btn btn-sm me-1 btn-label-warning">Not yet published</button></div>';
                  }
                } else {

                      // $html .= '<div class="text-md-end w-10 pb-1"><form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("course_contain_exam_setup.assignStudentQuizAssignment",[$exam_status->examination_id, $content->course_structure_content_session_id]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary">Assign Student</button></form></div>';
                
                      $html .= '<form class="pre-process-examination" name="pre_process_examination" method="post"" action="'.Route("myexams.preprocessing",["slug" => str_slug($exam_status->name),"id" => $exam_status->examination_id]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary">Start Exam</button></form>';
                  }

                }


              
              //$html .= '<button type="button" class="btn btn-label-success waves-effect btn-sm me-1 change-status" ><i class="ti ti-check"></i></button>';
            }

            if($content->is_active=='y')
            {
              $html .= '<button type="button" class="btn btn-label-success waves-effect btn-sm me-1 change-status" data-id="'.$content->course_structure_content_session_id.'" data-action="'.route('course.content_change_status').'" data-inverse-status="n" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'"><i class="ti ti-check"></i></button>';
            }
            else
            {
              $html .= '<button type="button" class="btn btn-label-danger waves-effect btn-sm me-1 change-status" data-id="'.$content->course_structure_content_session_id.'" data-action="'.route('course.content_change_status').'" data-inverse-status="y" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'"><i class="ti ti-ban"></i></button>';
            }
            $html .= '<div class="d-inline-block me-3">
                        <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';
                        
                        if($content->code =='quiz' || $content->code =='assignment'){
                          // $edit_url = route("course_contain_exam_setup.edit",[$content->media_content, $id, $course_structure_id]);
                        
                          // $html .=  '<a href="'.$edit_url.'" 
                          //   class="dropdown-item" 
                          //   >
                          //   Edit
                          // </a>
                          // <div class="dropdown-divider"></div>
                          // <form class="form-delete" id="form_delete_'.$content->course_structure_content_session_id.'" data-title="'.$media_type->name.'" data-template-id="'.$template->course_template_id.'" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'" data-course-structure="'.$course_structure_id.'" data-type="'.$content->code.'" action="'.route("course.delete_content",[$id,$content->course_structure_content_session_id]).'" method="post">
                          // '.csrf_field().'
                          // <button type="submit" class="dropdown-item text-danger">Delete</button>
                          // </form>';
                          if($exam_status->exam_scheduled_status != 'expired')
                            {
                                $edit_url = route("course_contain_exam_setup.edit",[$content->media_content, $id, $course_structure_id]);
                                $html .=  '<a href="'.$edit_url.'" class="dropdown-item">Edit</a>';
                                $html .=  '<div class="dropdown-divider"></div>';
                                $html .=  '<form class="form-delete" id="form_delete_'.$content->course_structure_content_session_id.'" data-title="'.$content->media_type_name.'" data-template-id="'.$template->course_template_id.'" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'" data-course-structure="'.$course_structure_id.'" data-type="'.$content->code.'" action="'.route("course.delete_content",[$id,$content->course_structure_content_session_id]).'" method="post">
                                            '.csrf_field().'
                                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                                          </form>';
                            }
                           else {
                                // $html .=  '<a href="javascript:void(0);" class="form-open dropdown-item" data-action="'.route('course.content_data',[$id,$course_structure_id,$content->course_structure_content_session_id]).'" data-template-id="'.$template->course_template_id.'" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'" data-course-structure="'.$course_structure_id.'" data-type="'.$content->code.'">Edit</a>';
                                // $html .=  '<div class="dropdown-divider"></div>';
                                $html .=  '<form class="form-delete" id="form_delete_'.$content->course_structure_content_session_id.'" data-title="'.$content->media_type_name.'" data-template-id="'.$template->course_template_id.'" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'" data-course-structure="'.$course_structure_id.'" data-type="'.$content->code.'" action="'.route("course.delete_content",[$id,$content->course_structure_content_session_id]).'" method="post">
                                            '.csrf_field().'
                                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                                          </form>';
                            }

                            $html .= '</div>';
                            $html .= '</div>';
                        } 
                        else if($content->code =='poll'){
                          $edit_url = route("poll.update",[$content->media_content, $id, $course_structure_id,$content->course_structure_content_session_id]);
                          $html .=  '<a href="'.$edit_url.'" 
                            class="dropdown-item" 
                            >
                            Edit
                          </a>
                          <div class="dropdown-divider"></div>
                          <form class="form-delete" id="form_delete_'.$content->course_structure_content_session_id.'" data-title="'.$content->media_type_name.'" data-template-id="'.$template->course_template_id.'" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'" data-course-structure="'.$course_structure_id.'" data-type="'.$content->code.'" action="'.route("course.delete_content",[$id,$content->course_structure_content_session_id]).'" method="post">
                          '.csrf_field().'
                          <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>';
                        }
                        else 
                        {
                          $html .=  '<a href="javascript:void(0);" 
                          class="form-open dropdown-item" 
                          data-action="'.route('course.content_data',[$id,$course_structure_id,$content->course_structure_content_session_id]).'"
                          data-template-id="'.$template->course_template_id.'" 
                          data-parent-structure="'.$course_structure_id.'" 
                          data-parent-template-id="'.$template->course_template_id.'"
                          data-course-structure="'.$course_structure_id.'"
                          data-type="'.$content->code.'"
                          data-title="'.__('adminstaticword.Edit').' '.$content->media_type_name.'">
                          Edit
                          </a>
                          <div class="dropdown-divider"></div>
                          <form class="form-delete" id="form_delete_'.$content->course_structure_content_session_id.'" data-title="'.$content->media_type_name.'" data-template-id="'.$template->course_template_id.'" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'" data-course-structure="'.$course_structure_id.'" data-type="'.$content->code.'" action="'.route("course.delete_content",[$id,$content->course_structure_content_session_id]).'" method="post">
                          '.csrf_field().'
                          <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>';
                        }




                      $html .=  '</div>
                      </div>';
            $html .= '</div>
            </div>';
          }
      }






      else
      {


      $child_template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)
      ->where('parent_course_template_id', '=' ,$parent_template->course_template_id)->first();

        $html = '';
        $structures = CourseStructureModel::join('adm_tran_course_template', 'adm_tran_course_structure.course_template_id', '=', 'adm_tran_course_template.course_template_id')->where('course_id', '=' ,$course->id)->where('parent_course_structure_id', '=' , $course_structure_id);
        if($section_id)
        {
          $structures = $structures->where('section_id',$section_id);
        }
        $structures = $structures->get('adm_tran_course_structure.*');
       
        foreach ($structures as $key => $structure) {
          $html .= '<div class="card accordion-item border">
                      <div class="accordion-header align-items-center d-flex justify-content-between">
                        <div class="d-flex">
                          <div class="align-content-center mb-1"><i class="ti ti-grip-vertical ti-sm ms-3"></i></div>
                          <button
                            type="button"
                            class="accordion-button fw-medium px-2 radio-course-structure collapsed"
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
                          </div>
                          <div class="d-flex">';
                        if(!empty($child_template->course_template_id))
                        {
                          $html .= '<button
                                          type="button"
                                          class="btn btn-label-primary btn-sm me-1 form-open"
                                          data-action="'.route('course.content_structure',$id).'"
                                          data-template-id="'.$child_template->course_template_id.'" 
                                          data-parent-structure="'.$structure->course_structure_id.'" 
                                          data-parent-template-id="'.$parent_template->course_template_id.'"
                                          data-course-structure=""
                                          data-type=""
                                          data-title="'.__('adminstaticword.New').' '.$child_template->name.'">
                                          <i class="ti ti-plus me-1"></i>
                                          '.$child_template->name.'
                                        </button>';
                        }
                        else
                        {
                          $html .= '<button type="button"
                                      class="btn btn-label-primary btn-sm me-1 form-open"
                                      data-action="'.route('course.content_data',[$id,$structure->course_structure_id]).'"
                                      data-template-id="'.$parent_template->course_template_id.'" 
                                      data-parent-structure="'.$structure->course_structure_id.'" 
                                      data-parent-template-id="'.$parent_template->course_template_id.'"
                                      data-course-structure="'.$structure->course_structure_id.'"
                                      data-type="all"
                                      data-title="'.__('adminstaticword.New').' '.__('adminstaticword.Content').'">
                                      <i class="ti ti-plus me-1"></i>
                                      '.__('adminstaticword.Content').'
                                    </button>';
                        }
                        if($structure->is_active=='y')
                        {
                          $html .= '<button type="button" class="btn btn-label-success waves-effect btn-sm me-1 change-status" data-id="'.$structure->course_structure_id.'" data-action="'.route('course.structure_change_status').'" data-inverse-status="n" data-parent-structure="'.$structure->course_structure_id.'" data-parent-template-id="'.$parent_template->course_template_id.'"><i class="ti ti-check"></i></button>';
                        }
                        else
                        {
                          $html .= '<button type="button" class="btn btn-label-danger waves-effect btn-sm me-1 change-status" data-id="'.$structure->course_structure_id.'" data-action="'.route('course.structure_change_status').'" data-inverse-status="y" data-parent-structure="'.$structure->course_structure_id.'" data-parent-template-id="'.$parent_template->course_template_id.'"><i class="ti ti-ban"></i></button>';
                        }
          $html .= '<div class="d-inline-block align-content-center me-3">
                      <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots"></i></a>
                      <div class="dropdown-menu dropdown-menu-end m-0">
                        <a href="javascript:void(0);" 
                          class="form-open dropdown-item" 
                          data-action="'.route('course.content_structure',[$id,$structure->course_structure_id]).'"
                          data-template-id="'.$parent_template->course_template_id.'" 
                          data-parent-structure="'.$course_structure_id.'" 
                          data-parent-template-id="'.$course_template_id.'"
                          data-course-structure="'.$structure->course_structure_id.'"
                          data-type=""
                          data-title="'.__('adminstaticword.Edit').' '.$parent_template->name.'">
                          Edit
                        </a>
                        <div class="dropdown-divider"></div>
                        <form class="form-delete" id="form_delete_'.$structure->course_structure_id.'" data-title="'.$structure->title.'" data-template-id="'.$parent_template->course_template_id.'" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$course_template_id.'" data-course-structure="'.$structure->course_structure_id.'" action="'.route("course.delete_structure",[$id,$structure->course_structure_id]).'" method="post">
                          '.csrf_field().'
                          <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>
                      </div>
                    </div>';
          
          $html .= '</div></div>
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


      $this->data['sections_list'] = SectionModel::courseSection($id);

     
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
      //dd($this->data);
      $this->data['tab_content'] = view(theme_admin.'.course.tabs.contents', $this->data)->render();
      return view(theme_admin.'.course.form', $this->data);
    }
  }

  public function content_structure(Request $request, $id, $sid=NULL)
  {
    $this->data['id'] = $id;
    $course = Course::find($id);
    $this->data['co_mapped'] = [];
    if($sid){
      $this->data['row'] = CourseStructureModel::findOrFail($sid);
      $this->data['co_mapped'] =CourseStructureCoMapping::where('client_id',Auth::User()->client_id)
                                    ->where('course_structure_id',$sid)
                                    ->pluck('co_id')
                                    ->toArray();
    }
    $this->data['co_lists'] = CoModel::where('client_id', Auth::User()->client_id)
                          ->where('mst_courses_id',$course->mst_courses_id)
                          ->get();
    $this->data['parent_template'] = isset($request->parent_template) ? $request->parent_template : 0;
    //dd($this->data['co_mapped']);
    $formHtml = view(theme_admin.'.course.tabs.form_structure', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('coursestructure.store')]);
  }

  public function view_structure(Request $request, $id, $sid=NULL)
  {
    $this->data['id'] = $id;
    $course = Course::find($id);
    $this->data['co_mapped'] = [];
    if($sid){
      $this->data['row'] = CourseStructureModel::findOrFail($sid);
      $this->data['co_mapped'] = CourseStructureCoMapping::where('client_id',Auth::User()->client_id)
                                    ->where('course_structure_id',$sid)
                                    ->pluck('co_id')
                                    ->toArray();
    }
    $this->data['co_lists'] = CoModel::where('client_id', Auth::User()->client_id)
                          ->where('mst_courses_id',$course->mst_courses_id)
                          ->get();
    $this->data['parent_template'] = isset($request->parent_template) ? $request->parent_template : 0;
    //dd($this->data['co_mapped']);
    $formHtml = view(theme_admin.'.course.tabs.view_structure', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('coursestructure.store')]);
  }

  public function change_structure_status(Request $request)
  {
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
              $data = CourseStructureModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $return_saved = $data->save();
              ActivityLog::create_activity_log('change structure status', 'Course Structure', $request->id);

              $template = CourseTemplateModel::where('course_template_id', '=' ,$data->course_template_id)->first();
              DB::commit();
              $status_change = ['module'=> $template->name,'title'=>$data->title];
              //return response()->json(['success' => ($data->status == '1') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
              if($data->is_active == 'y') {
                return response()->json(['success' => trans('flash.StatusPublished', $status_change)]);
              } else {
                return response()->json(['success' => trans('flash.StatusUnpublished', $status_change)]);
              }
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function delete_structure(Request $request, $id, $sid)
  {
    $structure = CourseStructureModel::find($sid);
    $template = CourseTemplateModel::where('course_template_id', '=' ,$structure->course_template_id)->first();
    if($template->is_leaf_node=='y')
    {
      $countContent = CourseStructureContentSessionModel::where('course_structure_id', '=' ,$sid)->count();
      if($countContent>0) {
        return \Response::json(['error'=> 'Remove all content first']);
      } else {
        $old_data = $structure;
        $structure->delete();
        ActivityLog::create_activity_log('delete', 'Course Structure', $sid);

        return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=> $template->name]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=> $old_data->title])]);
      }
    }
    else
    {
      $old_data = $structure;
      $countChildStructure = CourseStructureModel::where('parent_course_structure_id', '=' ,$sid)->count();
      if($countChildStructure>0) {
        return \Response::json(['error'=> 'Remove all items from '.$old_data->title.' first']);
      } else {
        $structure->delete();
        ActivityLog::create_activity_log('delete', 'Course Structure', $sid);
        return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=> $template->name]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=> $old_data->title])]);
      }
    }
    return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=> 'Content']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=> 'Chapter'])]);
  }

  public function content_data(Request $request, $id, $sid, $cid=NULL)
  {
    $this->data['id'] = $id;
    $this->data['type'] = $request->type;
    if($cid){
      $this->data['row'] = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                                                            ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                                                            ->where('course_structure_content_session_id', '=' ,$cid)
                                                            ->first(['course_structure_content_session_id','course_structure_id','media_title','media_content','media_path','code']);
      $this->data['type'] = $this->data['row']->code;
    }
    $structure = CourseStructureModel::find($sid);
    $parent_course_structure_id = $structure->parent_course_structure_id;
    $structure_hierarchy[] = $structure->title;
    while($parent_course_structure_id>0) {
      $temp_structure = CourseStructureModel::find($parent_course_structure_id);
      $parent_course_structure_id = $temp_structure->parent_course_structure_id;
      $structure_hierarchy[] = $temp_structure->title;
    }
    $structure_hierarchy = array_reverse($structure_hierarchy);
    $this->data['breadcrumb'] = implode(' > ',$structure_hierarchy);
    $this->data['course'] = Course::find($id);
    $this->data['structure'] = $structure;
    //dd($structure->toArray());
    // if($request->type=='all') {
    //   $this->data['media_types'] = MediaTypeModel::where('is_active', '=', 'y')->orderBy('ordering','asc')->get();
    // } else {
    //   $this->data['media_types'] = MediaTypeModel::where('code', '=', $request->type)->first();
    // }
    if($request->type=='all') {
      $mediaTypes = MediaTypeModel::where('is_active', '=', 'y')->orderBy('ordering','asc')->get();
 
      $filteredMediaTypes = $mediaTypes->filter(function ($mediaType) {
          return permissionCheck('media_type_' . $mediaType->code);
      });
      $this->data['media_types'] = $filteredMediaTypes;
    } else {
      $this->data['media_types'] = MediaTypeModel::where('code', '=', $request->type)->first();
    }
    $formHtml = view(theme_admin.'.course.tabs.form_content', $this->data)->render();
    return \Response::json(['type'=>$request->type,'html'=>$formHtml, 'action'=>route('coursestructure.store_content',$id)]);
  }

  public function view_content(Request $request, $id, $cid)
  {
    if(!(Gate::check('All Permission') || Gate::check('course.structure')))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $userId = Auth::user()->id;
    $clientId = Auth::user()->client_id;
    $this->data['course_structure_content_session_id'] = $cid;
    $course_structure_content_session_id = $cid;
    // $course = Course::find($id);
    $course = Course::where('id', $id)->where('client_id', $clientId)->firstOrFail();    
    $parentChildAccountwithnull = CommonModel::parentChildAccountStructureWithNull(Auth::User()->last_login_auth_struct);
    $sections_list = SectionModel::courseSection($id,null,$parentChildAccountwithnull);
    $parent_id = 0;
    $section_ids = [];
    if(count($sections_list)>0 && $course->contain_seperation == 'n') {
      foreach($sections_list as $each_section) {
        $section_ids[] = $each_section->section_id;
      }
    }
    $course_structure_content_session = CourseStructureContentSessionModel::getCourseContentBySections('op', $id, $cid, $section_ids);
    if(!$course_structure_content_session) {
      return redirect()->route('admin.index')->withErrors(trans('flash.NoPermission'));
    }
    $section_id = $course_structure_content_session->section_id;
    $results = CourseStructureModel::getAllStructuresByLastNode($course_structure_content_session->course_structure_id);
    $structure_hierarchy = array_map(function ($row) {
      return $row->course_structure_id;
    }, $results);    
    $this->data['row'] = $course;
    $this->data['title'] = __('adminstaticword.Contents');
    $this->data['course'] = $course;
    $this->data['course_structure_content_session'] = $course_structure_content_session;

    $structures = CourseStructureModel::getCourseStructures('op', $id, $section_id);

    $navigation_contents = CourseStructureContentSessionModel::getCourseContentsByParentChildStructure('op', $id, $section_id);
    $contents = array_map(function ($item) {
      return (array) $item;
    }, $navigation_contents);
    
    $this->data['structure_hierarchy'] = CourseStructureHelper::get_structure_tree($id, $structures->toArray(), array(), $contents, $structure_hierarchy, $cid, 'op');    
    $this->data['content_navigation'] = CourseStructureHelper::get_content_navigation($id, $navigation_contents, $cid, 'op');
    $scormContent = CourseContentModel::where('course_content_id', $course_structure_content_session->course_content_id)
              ->first();

    $scormVersion = $scormContent ? ($scormContent->scorm_version ?: '1.2') : '1.2';
    $this->data['scorm_version'] = $scormVersion; 
    // Add this for ALL content types that reach view_content
    if($course_structure_content_session->code == 'image') {
        $this->data['content_images'] = CourseContentImageModel::where('course_content_id', $course_structure_content_session->course_content_id)
            ->where('is_active', 'y')
            ->orderBy('ordering', 'asc')
            ->get();
        return view(theme_admin.'.course.view_content', $this->data);
    }
    if($course_structure_content_session->code == 'scorm') {
        $scormItem = ScormItems::where('course_content_id', $course_structure_content_session->course_content_id)
            ->whereNotNull('launch_url')
            ->orderBy('scorm_items_id', 'asc')
            ->first();

        $itemId = $scormItem ? ($scormItem->item_id ?: 'item_1') : 'item_1';
        
        $scormTracking = ScormTrackingData::where('course_structure_content_session_id', $cid)
            ->where('user_id', $userId)
            ->first();

        if (!$scormTracking) {
            $defaultData = json_encode([
                'cmi.core.lesson_status' => 'not attempted',
                'cmi.core.lesson_location' => '',
                'cmi.suspend_data' => '',
                'cmi.core.score.raw' => '',
                'cmi.core.score.max' => '100',
                'cmi.core.score.min' => '0',
                'cmi.core.exit' => '',
                'cmi.core.session_time' => '0000:00:00',
                'cmi.core.total_time' => '0000:00:00'
            ]);
      
            ScormTrackingData::create([
              'course_structure_content_session_id' => $cid,
              'user_id' => $userId,
              'item_id' => $itemId,
              'data' => $defaultData,
              'status' => 'not attempted',
              'progress' => '0',
              'suspend_data' => '',
              'location' => '',
              'created_by' => $userId,
              'updated_by' => $userId,
              'last_accessed' => now(),
              'created_at' => now(),
              'updated_at' => now(),
          ]);


            
            $scormTracking = ScormTrackingData::where('course_structure_content_session_id', $cid)
                ->where('user_id', $userId)
                ->first();
        }
        //dd($scormItem);
        $this->data['scorm_tracking'] = $scormTracking ? (array) $scormTracking : null;
        $this->data['scorm_item'] = $scormItem ? (array) $scormItem : null;
        $this->data['user_id'] = $userId;
        $this->data['item_id'] = $itemId;
        //$this->data['launch_url'] = $scormItem ? ($scormItem->launch_url ? $scormItem->launch_url : 'index_lms.html') : 'index_lms.html';
        $folder = $course_structure_content_session->media_path;  
        $launch_url = $scormItem ? ($scormItem->launch_url ? $scormItem->launch_url : 'index_lms.html') : 'index_lms.html';
        //$scormItem && $scormItem->launch_url ? $scormItem->launch_url : 'index_lms.html';

        $filepath = 'scorm_packages/' . $folder . '/' . $launch_url;
        //dd($filepath);
        $client_id = Auth::user()->client_id;

        $scormUrl = ImageHelper::file_get_path($filepath);
        //dd($scormUrl);
        $this->data['launch_url'] = $launch_url; 
        $this->data['scorm_file_url'] = $scormUrl;  
        // dd($scormUrl);
        $this->data['encrypted_url'] = Crypt::encryptString($id.'/'.$cid.'/'.$userId);
        
       
        
        // return view(theme_admin.'.course.view_scorm', $this->data);
        return response()
          ->view(theme_admin.'.course.view_scorm', $this->data)
          ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
          ->header('Pragma', 'no-cache');
          }
    else if($course_structure_content_session->code == 'poll')
    {
      $this->data['total_students_by_course'] = CourseStudentModel::where('client_id',$clientId)->where('course_id',$id)->count();
      $pollSettings = PollSettingsModel::where('poll_settings_id',$course_structure_content_session->media_content)->first();
      $this->data['pollQuestions'] = PollContentModel::getPollVoting($course_structure_content_session->media_content,$userId);
      //dd($this->data['pollQuestions']);
      $this->data['pollTotalQuestions'] = count($this->data['pollQuestions']);
      $this->data['custom_js'] = 'poll_response.js';

      $expirationDate = Carbon::parse($pollSettings->expires_at);
      $isPollExpired = Carbon::parse($pollSettings->expires_at)->lessThanOrEqualTo(Carbon::now());
      $this->data['isPollExpired'] = $isPollExpired;

      if (!$isPollExpired) {
        $remainingTime = $expirationDate->diff(Carbon::now());
    
        if ($remainingTime->y > 0) {
            $this->data['pollExpirationMessage'] = "Expiring for students in " . $remainingTime->y . " year(s)";
        } elseif ($remainingTime->m > 0) {
            $this->data['pollExpirationMessage'] = "Expiring for students in " . $remainingTime->m . " month(s)";
        } elseif ($remainingTime->d > 0) {
            $this->data['pollExpirationMessage'] = "Expiring for students in " . $remainingTime->d . " day(s)";
        } elseif ($remainingTime->h > 0) {
            $this->data['pollExpirationMessage'] = "Expiring for students in " . $remainingTime->h . " hour(s)";
        } elseif ($remainingTime->i > 0) {
            $this->data['pollExpirationMessage'] = "Expiring for students in " . $remainingTime->i . " minute(s)";
        } else {
            $this->data['pollExpirationMessage'] = "Expiring soon!";
        }
      } else {
        $this->data['pollExpirationMessage'] = "Expired for students";
      }

      return view(theme_admin.'.course.view_poll', $this->data);
    }
    else if($course_structure_content_session->code == 'quiz' || $course_structure_content_session->code == 'assignment')
    {
      $examination_id = (int) $course_structure_content_session->media_content;
      $exam_config_id = ExaminationModel::where('examination_id', $examination_id)
                                  ->value('exam_configuration_id'); 

      //dd($exam_config_id);

      $this->data['exam_config'] = ExaminationConfigurationModel::where('examination_configuration_id',$exam_config_id)->first();
      //$expirationDate = Carbon::parse($this->data['exam_config']->end_date);

      // if(!ExamLessonPlanSchedule::where(['course_structure_content_session_id' => $course_structure_content_session_id, 'client_id' => Auth::user()->client_id])->exists())
      // {
      //   return redirect()->route('course.content',$id)->withErrors('No Schedule Time created for this '.ucfirst($course_structure_content_session->code));
      // }

      // $content_exam_details = ExamLessonPlanSchedule::where(['course_structure_content_session_id' => $course_structure_content_session_id, 'client_id' => Auth::user()->client_id])->first();
      // $expirationDate = Carbon::parse($content_exam_details->end_time);


      // $isExpired = Carbon::parse($content_exam_details->end_time)->lessThanOrEqualTo(Carbon::now());
      // $this->data['isExpired'] = $isExpired;

      // if (!$isExpired) {
      //   $remainingTime = $expirationDate->diff(Carbon::now());
    
      //   if ($remainingTime->y > 0) {
      //       $this->data['expirationMessage'] = "Expiring for students in " . $remainingTime->y . " year(s)";
      //   } elseif ($remainingTime->m > 0) {
      //       $this->data['expirationMessage'] = "Expiring for students in " . $remainingTime->m . " month(s)";
      //   } elseif ($remainingTime->d > 0) {
      //       $this->data['expirationMessage'] = "Expiring for students in " . $remainingTime->d . " day(s)";
      //   } elseif ($remainingTime->h > 0) {
      //       $this->data['expirationMessage'] = "Expiring for students in " . $remainingTime->h . " hour(s)";
      //   } elseif ($remainingTime->i > 0) {
      //       $this->data['expirationMessage'] = "Expiring for students in " . $remainingTime->i . " minute(s)";
      //   } else {
      //       $this->data['expirationMessage'] = "Expiring soon!";
      //   }
      // } else {
      //   $this->data['expirationMessage'] = "Expired for students";
      // }

      return view(theme_admin.'.course.view_content', $this->data);
    }
    else
    {
      return view(theme_admin.'.course.view_content', $this->data);
    }
  }

  public function getScormProgress(Request $request)
  {
      try {
          $userId = Auth::user()->id;
          $courseStructureContentSessionId = $request->input('course_structure_content_session_id');

          if (!$courseStructureContentSessionId) {
              return response()->json(['success' => false, 'message' => 'Missing course structure content session ID'], 400);
          }

          $tracking =ScormTrackingData::where('course_structure_content_session_id', $courseStructureContentSessionId)
              ->where('user_id', $userId)
              ->first();
          

          return response()->json($tracking ?: []);
      } catch (\Exception $e) {
          \Log::error('SCORM Progress Retrieve Error:', [
              'error' => $e->getMessage(),
              'trace' => $e->getTraceAsString()
          ]);
          
          return response()->json([
              'success' => false, 
              'message' => 'Failed to retrieve progress: ' . $e->getMessage()
          ], 500);
      }
  }
  

  public function saveScormProgress(Request $request)
  {
      try {
          $userId = Auth::user()->id;
          $courseStructureContentSessionId = $request->input('course_structure_content_session_id');
          $itemId = $request->input('item_id');
          $data = $request->input('data', '{}');
          $status = $request->input('status', 'incomplete');
          $score = $request->input('score');
          $progress = $request->input('progress', '0');
          $suspendData = $request->input('suspend_data', '');
          $location = $request->input('location', '');

          // Check if tracking record exists
          $exists = ScormTrackingData::where('course_structure_content_session_id', $courseStructureContentSessionId)
              ->where('user_id', $userId)
              ->exists();

          $now = now();

          if ($exists) {
              // Update existing record
              ScormTrackingData::where('course_structure_content_session_id', $courseStructureContentSessionId)
                  ->where('user_id', $userId)
                  ->update([
                      'data' => $data,
                      'status' => $status,
                      'score' => $score,
                      'progress' => $progress,
                      'suspend_data' => $suspendData,
                      'location' => $location,
                      'updated_by' => $userId,
                      'updated_at' => $now,
                      'last_accessed' => $now
                  ]);
          } else {
              ScormTrackingData::create([
                  'course_structure_content_session_id' => $courseStructureContentSessionId,
                  'user_id' => $userId,
                  'item_id' => $itemId,
                  'data' => $data,
                  'status' => $status,
                  'score' => $score,
                  'progress' => $progress,
                  'suspend_data' => $suspendData,
                  'location' => $location,
                  'created_by' => $userId,
                  'updated_by' => $userId,
                  'last_accessed' => $now,
                  'created_at' => $now,
                  'updated_at' => $now,
              ]);

          }

          return response()->json([
              'success' => true,
              'message' => 'Progress saved successfully'
          ]);
      } catch (\Exception $e) {
          \Log::error('SCORM Save Progress Error:', [
              'error' => $e->getMessage(),
              'trace' => $e->getTraceAsString()
          ]);

          return response()->json([
              'success' => false,
              'message' => 'Failed to save progress: ' . $e->getMessage()
          ], 500);
      }
  }

  // public function delete_content(Request $request, $id, $cid)
  // {
  //   if($request->ajax()) 
  //   {
  //     DB::beginTransaction();
	// 		try {
	// 				$data = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
  //                                                   ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
  //                                                   ->where('course_structure_content_session_id', '=' ,$cid)
  //                                                   ->first(['course_structure_content_session_id','adm_tran_course_content.course_content_id','media_title','media_path']);
  //         $content_data = DB::table('adm_tran_course_content')->where('course_content_id', $data->course_content_id);
         
	// 				$old_data = $data;
	// 				$data->delete();
  //         //$content_data->delete();
  //         ActivityLog::create_activity_log('delete', 'Course Structure Content Session', $cid);

	// 				DB::commit();
	// 				return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=> 'Content']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=> $old_data->media_title])]);
	// 		}   
	// 		catch(Exception $e) {   
	// 				DB::rollback(); 
	// 				return back();
	// 		}
  //   }
  // }
  public function delete_content(Request $request, $id, $cid)
    {
        if($request->ajax()) 
        {
            DB::beginTransaction();
            try {
                $data = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                                                          ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                                                          ->where('course_structure_content_session_id', '=' ,$cid)
                                                          ->first(['course_structure_content_session_id','adm_tran_course_content.course_content_id','media_title','media_path','adm_mst_media_type.code','adm_tran_course_content.media_content']);
                
                $content_data = CourseContentModel::where('course_content_id', $data->course_content_id);
            
              if($data->code === 'survey' && !empty($data->media_content)) {
                // Delete from course_survey_header table where course_survey_header_id matches media_content
                $deleted_rows = CourseSurveyHeaderModel::where('course_survey_header_id', $data->media_content)
                  ->delete();
                  
               
              }
              if(($data->code === 'quiz' || $data->code === 'assignment') && !empty($data->media_content)) {
                $deleted_rows = ExaminationModel::deleteExamination($data->media_content);
                
                  
               
             }
                
                // Remove if file exist
                $media_path = $data->media_path;
                if(!empty($media_path)){
                    if(ImageHelper::file_exists_check($media_path)){
                        ImageHelper::file_remove('course_content',$media_path);
                    }
                }
                
                $old_data = $data;
                $data->delete();
                ActivityLog::create_activity_log('delete', 'Course Structure Content Session', $cid);
                $content_data->delete();
                
                DB::commit();
                return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=> 'Content']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=> $old_data->media_title])]);
            }   
            catch(Exception $e) {   
                DB::rollback(); 
                return back();
            }
        }
    }

  public function get_course_structure(Request $request)
  {
    $id = $request->id;
    $course_structure_id = !empty($request->course_structure_id) ? $request->course_structure_id : 0;
    $section_id = !empty($request->section_id) ? $request->section_id : NULL;
    $course = Course::find($id);
    if(!$section_id && $course->contain_seperation == 'n')
    {
      $section_lists = SectionModel::courseSection($id,Auth::user()->id);
      if(count($section_lists)>0)
      {
        $optionHtml = '<option value="">'.__('adminstaticword.Select').' '.__('adminstaticword.Section').'</option>';
        foreach($section_lists as $section)
        {
          $optionHtml .= '<option value="'.$section->section_id.'">'.$section->name.'</option>';
        }
        return \Response::json(['html'=>$optionHtml,'structure_hierarchy'=>false]);
      }
    }
    $structures = CourseStructureModel::join('adm_tran_course_template', 'adm_tran_course_structure.course_template_id', '=', 'adm_tran_course_template.course_template_id')
                                        ->where('course_id', '=' ,$id);
                                        if($section_id) {
                                          $structures = $structures->where('adm_tran_course_structure.section_id',$section_id);
                                        }
                                        $structures = $structures->get(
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
    $contents = CourseStructureContentSessionModel::join('adm_tran_course_structure', 'adm_tran_course_structure_content_session.course_structure_id', '=', 'adm_tran_course_structure.course_structure_id')
                                                  ->join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                                                  ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                                                  ->where('adm_tran_course_structure.course_id', '=' ,$id)
                                                  ->where('term_id', '=', $course->term_id)->get(
                                                    [
                                                      'adm_tran_course_structure_content_session.course_structure_content_session_id',
                                                      'adm_tran_course_structure_content_session.course_structure_id',
                                                      'adm_tran_course_structure_content_session.is_recent',
                                                      'adm_tran_course_content.media_type_id',
                                                      'adm_tran_course_content.media_title',
                                                      'adm_mst_media_type.icon'
                                                    ]);

    $structure_hierarchy = CourseStructureHelper::get_structure_hierarchy_copy($course->course_template_header_id, $structures->toArray(), array(), $contents->toArray(), 'op', $course_structure_id);

    return \Response::json(['html'=>$structure_hierarchy,'structure_hierarchy'=>true]);
  }

  public function copy_content(Request $request)
  {
    if($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'content_id' => 'required|array|min:1',
      ]);
      if($validator->fails()) {
        if($request->ajax()) {
          return \Response::json(['errors'=>$validator->errors()]);
        } else {
          return back()->withErrors($validator)->withInput();
        }
      }
      DB::beginTransaction();
      try {
        CourseStructureContentSessionModel::where('created_by', Auth::User()->id)->where('is_recent','1')->update(['is_recent' => NULL]);
        // $temp_course_structure_content_session_id = DB::table('adm_tran_course_structure_content_session AS cscs')
        //                                                     ->join('adm_trn_temp_copy_content as temp_cc', 'temp_cc.course_structure_content_session_id', '=', 'cscs.course_structure_content_session_id')
        //                                                     ->where('temp_cc.user_id', Auth::user()->id)
        //                                                     ->where('temp_cc.action', 'm')
        //                                                     ->pluck('cscs.course_structure_content_session_id');
        // if(!empty($temp_course_structure_content_session_id)) {
        //   CourseStructureContentSessionModel::whereIn('course_structure_content_session_id', $temp_course_structure_content_session_id)->delete();
        // }
        $temp_copy_content = TempCopyContent::where('user_id',Auth::User()->id);
        if($temp_copy_content->exists()) {
          TempCopyContent::where('user_id',Auth::User()->id)->delete();
        }
        $input_data = [];
        foreach($request->content_id as $content_id)
        {
          $input_data[] = [
            'course_structure_content_session_id' => $content_id,
            'user_id' => Auth::User()->id,
            'action'  => 'c',
            'created_by' => Auth::User()->id
          ];
        }
        TempCopyContent::insert($input_data);
        
        ActivityLog::create_activity_log('create', 'Copy Content', '-100');         
        DB::commit();
        if($request->ajax()) {
          return \Response::json(['success'=> true, 'redirect_url' => route('course.copy_content')]);
        } else {
          return redirect()->route('course.copy_content');
        }
      } catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
    } else {
      if (url()->previous() !== url()->current()) {
          session(['back_url' => url()->previous()]);
      }
      $this->data['contents'] = CourseStructureContentSessionModel::from('adm_tran_course_structure_content_session as cscs')
                                  ->join('adm_trn_temp_copy_content as cpy_con','cpy_con.course_structure_content_session_id','cscs.course_structure_content_session_id')
                                  ->join('adm_tran_course_content as cc', 'cscs.course_content_id', '=', 'cc.course_content_id')
                                  ->where('cpy_con.user_id',Auth::User()->id)
                                  ->selectRaw("GROUP_CONCAT(cc.media_title SEPARATOR  ',') as media_title")
                                  ->first();
      $this->data['terms'] = Course::join('adm_trn_course_user as cu', 'cu.course_id', 'courses.id')
                      ->join('adm_trn_term as t', 't.term_id', 'courses.term_id')
                      ->where('t.is_active', 'y')
                      ->where('cu.user_id', Auth::User()->id)
                      ->where('courses.client_id', Auth::User()->client_id)
                      ->groupBy('courses.term_id')
                      ->select(['t.term_id', 't.term_name','t.is_admission'])
                      ->get();
      $this->data['courses'] =  Course::join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
                        ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                        ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                        ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                        ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
                        ->leftJoin('users as u','cu.user_id','u.id')
                        ->where('courses.client_id', '=' , Auth::User()->client_id)
                        ->where('adm_trn_term.is_active','y')
                        ->select(['courses.id', 'course_code', 'title'])
                        ->groupBy('courses.id')
                        ->get();
      $this->data['title'] = 'Copy Content';
      $this->data['action'] = 'copy';
      return view(theme_admin.'.course.copy_move_content', $this->data);
    }
  }

  public function move_content(Request $request)
  {
    if($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'content_id' => 'required|array|min:1',
      ]);
      if($validator->fails()) {
        if($request->ajax()) {
          return \Response::json(['errors'=>$validator->errors()]);
        } else {
          return back()->withErrors($validator)->withInput();
        }
      }
      DB::beginTransaction();
      try {
        CourseStructureContentSessionModel::where('created_by', Auth::User()->id)->where('is_recent','1')->update(['is_recent' => NULL]);
        $temp_course_structure_content_session_id = CourseStructureContentSessionModel::from('adm_tran_course_structure_content_session AS cscs')
                                                            ->join('adm_trn_temp_copy_content as temp_cc', 'temp_cc.course_structure_content_session_id', '=', 'cscs.course_structure_content_session_id')
                                                            ->where('temp_cc.user_id', Auth::user()->id)
                                                            ->where('temp_cc.action', 'm')
                                                            ->pluck('cscs.course_structure_content_session_id');
        if(!empty($temp_course_structure_content_session_id)) {
          CourseStructureContentSessionModel::whereIn('course_structure_content_session_id', $temp_course_structure_content_session_id)->delete();
        }
        $temp_copy_content = TempCopyContent::where('user_id',Auth::User()->id);
        if($temp_copy_content->exists()) {
         TempCopyContent::where('user_id',Auth::User()->id)->delete();
          ActivityLog::create_activity_log('delete', 'Copy Content', '-100');         
        }
        $input_data = [];
        foreach($request->content_id as $content_id)
        {
          $input_data[] = [
            'course_structure_content_session_id' => $content_id,
            'user_id' => Auth::User()->id,
            'action'  => 'm',
            'created_by' => Auth::User()->id
          ];
        }
        TempCopyContent::insert($input_data);
        ActivityLog::create_activity_log('create', 'Copy Content', '-100');         
        DB::commit();
        if($request->ajax()) {
          return \Response::json(['success'=> true, 'redirect_url' => route('course.move_content')]);
        } else {
          return redirect()->route('course.move_content');
        }
      } catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
    } else {
      $this->data['contents'] = CourseStructureContentSessionModel::from('adm_tran_course_structure_content_session as cscs')
                                  ->join('adm_trn_temp_copy_content as cpy_con','cpy_con.course_structure_content_session_id','cscs.course_structure_content_session_id')
                                  ->join('adm_tran_course_content as cc', 'cscs.course_content_id', '=', 'cc.course_content_id')
                                  ->selectRaw("GROUP_CONCAT(cc.media_title SEPARATOR  ',') as media_title")
                                  ->first();
      $this->data['courses'] =  Course::join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
                        ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                        ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                        ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                        ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
                        ->leftJoin('users as u','cu.user_id','u.id')
                        ->where('courses.client_id', '=' , Auth::User()->client_id)
                        ->where('adm_trn_term.is_active','y')
                        ->select(['courses.id', 'course_code', 'title'])
                        ->groupBy('courses.id')
                        ->get();
      $this->data['title'] = 'Move Content';
      $this->data['action'] = 'move';
      return view(theme_admin.'.course.copy_move_content', $this->data);
    }
  }

  public function paste_content(Request $request)
  {
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
        'action' => 'required',
        'course_structure_id' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
            $course_structure_id = $request->course_structure_id;
            $contents = CourseStructureContentSessionModel::from('adm_tran_course_structure_content_session as cscs')
                                ->join('adm_trn_temp_copy_content as cpy_con','cpy_con.course_structure_content_session_id','cscs.course_structure_content_session_id')
                                ->join('adm_tran_course_content as cc', 'cscs.course_content_id', '=', 'cc.course_content_id')
                                ->selectRaw("GROUP_CONCAT(cc.media_title SEPARATOR  ',') as media_title")
                                ->first();
            DB::statement("INSERT INTO adm_tran_course_structure_content_session(
                            course_structure_id,
                            course_content_id,
                            term_id,
                            is_active,
                            is_recent,
                            created_by
                          )
                          SELECT
                            ".$course_structure_id." AS course_structure_id,
                            cscs.course_content_id,
                            cscs.term_id,
                            'n' as is_active,
                            '1' as is_recent,
                            ".Auth::user()->id." AS created_by
                          FROM
                            adm_tran_course_structure_content_session AS cscs
                          JOIN adm_trn_temp_copy_content AS temp_cc ON temp_cc.course_structure_content_session_id = cscs.course_structure_content_session_id
                          WHERE temp_cc.user_id = ".Auth::user()->id);
                          ActivityLog::create_activity_log('create', 'Course Structure Content Session', '-100');         
            DB::commit();
            if($request->action=='move') {
              return \Response::json(['status' => 'true', 'success'=> trans('flash.Moved',['module'=>__('adminstaticword.Content')]), 'success_details'=> trans('flash.MovedSuccessfully',['title'=>$contents->media_title])]);
            } else {
              return \Response::json(['status' => 'true', 'success'=> trans('flash.Copied',['module'=>__('adminstaticword.Content')]), 'success_details'=> trans('flash.CopiedSuccessfully',['title'=>$contents->media_title])]);
            }
        }   
        catch(Exception $e) {   
            DB::rollback(); 
            return back();
        }
      }
    }
  }

  public function undo_content(Request $request)
  {
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
        'action' => 'required',
        'course_structure_id' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
            $course_structure_id = $request->course_structure_id;
            $contents = CourseStructureContentSessionModel::from('adm_tran_course_structure_content_session as cscs')
                                ->join('adm_trn_temp_copy_content as cpy_con','cpy_con.course_structure_content_session_id','cscs.course_structure_content_session_id')
                                ->join('adm_tran_course_content as cc', 'cscs.course_content_id', '=', 'cc.course_content_id')
                                ->selectRaw("GROUP_CONCAT(cc.media_title SEPARATOR  ',') as media_title")
                                ->first();
            CourseStructureContentSessionModel::where('created_by', Auth::User()->id)->where('course_structure_id', $course_structure_id)->where('is_recent','1')->delete();
            ActivityLog::create_activity_log('create', 'Course Structure Content Session', '-100');         
            DB::commit();
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Content')]), 'success_details'=> trans('flash.Deleted',['title'=>$contents->media_title])]);
        }   
        catch(Exception $e) {   
            DB::rollback(); 
            return back();
        }
      }
    }
  }

  public function change_content_status(Request $request)
  {
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          $contentSession = CourseStructureContentSessionModel::findOrFail($request->id);

          $mediaCode = CourseContentModel::join('adm_mst_media_type as mt', 'mt.media_type_id', '=', 'adm_tran_course_content.media_type_id')
              ->where('adm_tran_course_content.course_content_id', $contentSession->course_content_id)
              ->value('mt.code');


          if (in_array($mediaCode, ['quiz', 'assignment'])) {

              $isScheduled = ExaminationLessonPlanSchedule::where(
                  'course_structure_content_session_id',
                  $request->id
              )->exists();

              if (!$isScheduled) {
                  return response()->json([
                      'error' => 'You need to first schedule this content before publishing.'
                  ]);
              }
          }

          DB::beginTransaction();
          try {
              $data = CourseStructureContentSessionModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change content status', 'Course Content', $request->id);

              if(isset($request->exid) && ($request->exid != ""))
              {
                ExaminationModel::where('examination_id', $request->exid)->update(['is_active' => $request->status]);
                ActivityLog::create_activity_log('change status', 'Exam', $request->exid);
              }
              if ($request->status == 'y') {

                  $courseStructure = CourseStructureModel::find($data->course_structure_id);
                   $examination = ExaminationLessonPlanSchedule::where('course_structure_content_session_id', $request->id)
                      ->first();

                  // dd($examination);
                  $var_examination_id = $request->exid ?? ($examination->examination_id ?? null);
                  
                  
                  $var_course_id = $courseStructure->course_id;
                  $var_lib_id = $courseStructure->course_structure_id;
                  $var_created_by = auth()->id();
                  $var_cscs_id = $request->id;

                 
                  DB::statement("CALL cour_exam_examascontain_part2(?, ?, ?, ?)", [
                      $var_examination_id,
                      $var_course_id,
                      $var_lib_id,
                      $var_created_by
                  ]);


                  DB::statement("CALL exam_paper_alocation_exam_id(?)", [
                      $var_examination_id
                  ]);
              }


              

              $content = CourseContentModel::where('course_content_id', '=' ,$data->course_content_id)->first();
              DB::commit();
              $status_change = ['module'=> 'Content','title'=> $content->media_title];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusPublished', $status_change) : trans('flash.StatusUnpublished', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }
}
