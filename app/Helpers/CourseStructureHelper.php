<?php
namespace App\Helpers;
use App\CourseTemplateModel;
use Auth;
use DB;
use App\Helpers\ImageHelper;

class CourseStructureHelper
{
  static $html = '';
  static $array = [];
  public static function get_structure_tree_old($templateHeaderId, array $structures, array $branch, array $contents, $structure_hierarchy, $cid, $user_type, $parentId=0, $templateId=0) 
  {
      $route_view_content = 'course.view_content';
      if($user_type == 't') $route_view_content = 'teacher.course.view_content';
      else if($user_type == 's') $route_view_content = 'student.course.view_content';
      else if($user_type == 'sv') $route_view_content = 'teacher_student_view.course.view_content';
      try{
          $template = CourseTemplateModel::where('course_template_header_id', '=' ,$templateHeaderId)
                                      ->where('course_template_id', '=' ,$templateId)->first();
          if (empty($branch)) {
              $branch = array();

              foreach ($structures as $structure) {
                  $branch[$structure["parent_course_structure_id"]][$structure["course_structure_id"]] = $structure;
              }
          }
          if (isset($branch[$parentId])) {
              CourseStructureHelper::$html .= '<ul>';
              foreach ($branch[$parentId] as $keyBranch => $itemBranch) {
                $activeClass = in_array($itemBranch["course_structure_id"],$structure_hierarchy) ? 'class="jstree-open"' : '';
                CourseStructureHelper::$html .= '<li '.$activeClass.' data-jstree=\'{"icon" : "ti ti-folder"}\'>'.$itemBranch['title'];
                if($itemBranch["is_leaf_node"]=='y')
                {
                    CourseStructureHelper::$html .= '<ul>';
                    foreach($contents as $content) {
                      $content_route = ($content['code']=='link' && !in_array($user_type,['s','sv'])) ? $content['media_content'] : route($route_view_content,[$itemBranch["course_id"],$content['course_structure_content_session_id']]);
                      $content_route_target = ($content['code']=='link') ? 'data-href="new_window"' : '';
                      if(in_array($user_type,['s','sv']) && ($content['code'] =='quiz' || $content['code'] == 'assignment') && !getexaminationStateForStudent($content['media_content'])){
                        continue;
                      }
                      if($content['course_structure_id'] == $itemBranch["course_structure_id"])
                      {
                        $activeContent = ($content['course_structure_content_session_id']==$cid) ? 'class="jtree-active"' : '';
                        CourseStructureHelper::$html .= '<li '.$activeContent.' data-jstree=\'{"icon" : "ti ti-'.$content['icon'].'"}\'><a href="'.$content_route.'" '.$content_route_target.'>'.$content['media_title'].'</a></li>';
                      }
                    }
                    CourseStructureHelper::$html .= '</ul>';
                }
                CourseStructureHelper::get_structure_tree_old($templateHeaderId,$structures, $branch, $contents, $structure_hierarchy, $cid, $user_type, $itemBranch["course_structure_id"], $itemBranch['course_template_id']);
                CourseStructureHelper::$html .= '</li>';
              }
              CourseStructureHelper::$html .= '</ul>';
          }
          return CourseStructureHelper::$html;
      }catch(\Exception $e){

      }
  }

  public Static function get_structure_tree($courseId, array $structures, array $branch, array $contents, $structure_hierarchy, $cid, $user_type, $parentId=0, $templateId=0, $is_leaf_node='n')
  {
    $route_view_content = 'course.view_content';
    if($user_type == 't') $route_view_content = 'teacher.course.view_content';
    else if($user_type == 's') $route_view_content = 'student.course.view_content';
    else if($user_type == 'sv') $route_view_content = 'teacher_student_view.course.view_content';
    try{
        if (empty($branch)) {
            $branch = array();
            foreach ($structures as $structure) {
                $branch[$structure["parent_course_structure_id"]][$structure["course_structure_id"]] = $structure;
            }
        }
        if($is_leaf_node=='y')
        {
          foreach($contents as $content) {
            if(in_array($user_type,['s','sv']) && ($content['code'] =='quiz' || $content['code'] == 'assignment') && !getexaminationStateForStudent($content['media_content'],null,$content['course_structure_content_session_id'])){
              continue;
            }
            if($content['course_structure_id'] == $parentId)
            {
              $content_route = route($route_view_content,[$courseId,$content['course_structure_content_session_id']]);
              $activeContent = ($content['course_structure_content_session_id']==$cid) ? 'text-primary' : 'text-black';
              $activebackground = ($content['course_structure_content_session_id']==$cid) ? 'style="background-color:#F8F6FF;"' : '';
              $activebackgroundBorderHeight = !in_array($user_type,['s','sv']) ? '51' : '57';
              $activebackgroundBorderClass = ($content['course_structure_content_session_id']==$cid) ? 'content-navigation-border' : '';
              $activebackgroundBorder = ($content['course_structure_content_session_id']==$cid) ? 'style="height:'.$activebackgroundBorderHeight.'px"' : '';
              CourseStructureHelper::$html .= '<a href="'.$content_route.'">
                                                <div class="position-absolute '.$activebackgroundBorderClass.'" '.$activebackgroundBorder.'></div>
                                                <div class="d-flex align-items-center paddd-left py-3 " '.$activebackground.'>';
                                                  if(in_array($user_type,['s','sv']))
                                                  {
                                                    if($content['course_student_performance_id']) {
                                                      CourseStructureHelper::$html .= '<div class="me-3 border-end">
                                                                                        <div class="badge p-1 bg-label-success rounded-circle me-3">
                                                                                          <i class="ti ti-check ti-xs"></i>
                                                                                        </div>
                                                                                      </div>';
                                                    } else {
                                                      CourseStructureHelper::$html .= '<div class="me-3 border-end">
                                                                                        <div class="badge p-1 bg-label-warning rounded-circle me-3">
                                                                                          <i class="ti ti-exclamation-mark ti-xs"></i>
                                                                                        </div>
                                                                                      </div>';
                                                    }
                                                  }
              CourseStructureHelper::$html .= '   <span class="ti ti-'.$content['icon'].' me-2 '.$activeContent.'"></span>
                                                  <div class="mb-0 h6 '.$activeContent.'" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="'.$content['media_title'].'" style="width: 99%;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;"> '.$content['media_title'].'</div>
                                                </div>
                                              </a>';
            }
          }
        }
        if (isset($branch[$parentId])) {
            CourseStructureHelper::$html .= '<div class="accordion">';
            foreach ($branch[$parentId] as $keyBranch => $itemBranch) {
                $accordion_item_class = $parentId ? 'border-0 ' : '';
                $accordion_body_class = ($itemBranch['is_leaf_node']=='y') ? 'py-0' : 'px-0 py-0';
                $collapsed = in_array($itemBranch["course_structure_id"],$structure_hierarchy) ? '' : 'collapsed';
                $collapsed_show = in_array($itemBranch["course_structure_id"],$structure_hierarchy) ? 'show' : '';
                $accordion_item_class .= in_array($itemBranch["course_structure_id"],$structure_hierarchy) ? 'active' : '';
                $total_red_performance_percentage = 0;
                if(in_array($user_type,['s','sv']))
                {
                  $per_formance = DB::select('call test_student_course_performance('.$itemBranch['course_structure_id'].','.Auth::User()->id.')');
                  if(!empty($per_formance)) {
                    $total_red_performance_percentage = $per_formance[0]->total_red_performance_percentage;
                  }
                }
                CourseStructureHelper::$html .= '<div class="accordion-item mb-0 '.$accordion_item_class.'">
                                                    <div class="accordion-header" id="headingOne">
                                                      <button type="button" class="accordion-button bg-lighter rounded-0 '.$collapsed.'" data-bs-toggle="collapse" data-bs-target="#collapse'.$itemBranch['course_structure_id'].'" aria-expanded="false" aria-controls="#collapse'.$itemBranch['course_structure_id'].'">
                                                        <span class="d-flex flex-column padd-left" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;width: 90%;">
                                                          <span class="h5 mb-1">'.$itemBranch['title'].'</span>';
                                                          if(in_array($user_type,['s','sv']))
                                                          {
                                                            if($total_red_performance_percentage)
                                                            {
                                                              CourseStructureHelper::$html .= '<span class="fw-normal">'.round($total_red_performance_percentage).'% completed</span>';
                                                            }
                                                            else
                                                            {
                                                              CourseStructureHelper::$html .= '<span class="fw-normal">'.round($total_red_performance_percentage).'% completed</span>';
                                                            }
                                                          }
                CourseStructureHelper::$html .= '       </span>
                                                      </button>
                                                    </div>
                                                    <div id="collapse'.$itemBranch['course_structure_id'].'" class="accordion-collapse collapse '.$collapsed_show.'" data-bs-parent="#collapse'.$itemBranch['parent_course_structure_id'].'" style="">
                                                    <div class="accordion-body1 border-top '.$accordion_body_class.'" id="course_structure'.$itemBranch['course_structure_id'].'">';
                CourseStructureHelper::get_structure_tree($courseId,$structures, $branch, $contents, $structure_hierarchy, $cid, $user_type, $itemBranch["course_structure_id"], $itemBranch['course_template_id'], $itemBranch['is_leaf_node']);
                CourseStructureHelper::$html .= '</div></div></div>';
            }
            CourseStructureHelper::$html .= '</div>';  
        }
        return CourseStructureHelper::$html;
    }catch(\Exception $e){

    }
      
      return CourseStructureHelper::$html;
  }

  public static function get_structure_hierarchy($course_id, $templateHeaderId, array $structures, array $branch, array $contents, $user_type, $parentId=0, $templateId=0, $is_leaf_node='n') 
  {
    //dd($contents);
    if($user_type == 't') {
      $me_class = '';
      $route_view_content = 'teacher.course.view_content';
      $route_add_structure = 'teacher.course.content_structure';
      $route_view_structure = 'course.view_structure';
      $route_change_structure_status = 'teacher.course.structure_change_status';
      $route_delete_structure = 'teacher.course.delete_structure';
      $route_add_content = 'teacher.course.content_data';
      $route_change_content_status = 'teacher.course.content_change_status';
      $route_copy_content = 'teacher.course.copy_content';
      $route_exam_edit = 'teacher.course_contain_exam_setup.edit';
      $route_poll_edit = 'teacher.poll.update';
      $route_delete_content = 'course.delete_content';
      $route_check_paper = 'teacher.examination.student_summary';
      $route_view_result = 'teacher.examination.student_summary';
      $re_allocate_student = 'teacher.course_contain_exam_setup.reAllocateStudentExam';
      $route_schedule = 'teacher.course_contain_exam_setup.scheduleQuizAssignment';

    } 
    else if($user_type == 's') {
      $me_class = 'me-2';
      $route_view_content = 'student.course.view_content';
      $route_add_structure = 'teacher.course.content_structure';
      $route_view_structure = '';
      $route_change_structure_status = 'teacher.course.structure_change_status';
      $route_delete_structure = 'teacher.course.delete_structure';
      $route_add_content = 'teacher.course.content_data';
      $route_change_content_status = 'teacher.course.content_change_status';
      $route_copy_content = 'teacher.course.copy_content';
      $route_exam_edit = 'teacher.course_contain_exam_setup.edit';
      $route_poll_edit = 'teacher.poll.update';
      $route_delete_content = 'course.delete_content';
      $route_check_paper = '';
      $route_view_result = '';
    }
    else if($user_type == 'sv') {
      $me_class = 'me-2';
      $route_view_content = 'teacher_student_view.course.view_content';
      $route_add_structure = 'teacher.course.content_structure';
      $route_view_structure = '';
      $route_change_structure_status = 'teacher.course.structure_change_status';
      $route_delete_structure = 'teacher.course.delete_structure';
      $route_add_content = 'teacher.course.content_data';
      $route_change_content_status = 'teacher.course.content_change_status';
      $route_copy_content = 'teacher.course.copy_content';
      $route_exam_edit = 'teacher.course_contain_exam_setup.edit';
      $route_poll_edit = 'teacher.poll.update';
      $route_delete_content = 'course.delete_content';
      $route_check_paper = '';
      $route_view_result = '';
    }
    else {
      $me_class = '';
      $route_view_content = 'course.view_content';
      $route_add_structure = 'course.content_structure';
      $route_view_structure = 'course.view_structure';
      $route_change_structure_status = 'course.structure_change_status';
      $route_delete_structure = 'course.delete_structure';
      $route_add_content = 'course.content_data';
      $route_schedule = 'course_contain_exam_setup.scheduleQuizAssignment';
      $route_change_content_status = 'course.content_change_status';
      $route_copy_content = 'course.copy_content';
      $route_exam_edit = 'course_contain_exam_setup.edit';
      $route_poll_edit = 'poll.update';
      $route_delete_content = 'course.delete_content';
      $route_check_paper = '';
      $route_view_result = 'myexams.adminResult';
      $re_allocate_student = 'course_contain_exam_setup.reAllocateStudentExam';
    }
    try{
        if (empty($branch)) {
            $branch = array();

            foreach ($structures as $structure) {
                $branch[$structure["parent_course_structure_id"]][$structure["course_structure_id"]] = $structure;
            }
        }
        if($is_leaf_node=='y')
        {
            CourseStructureHelper::$html .= '<div class="accordion my-2 accordion-without-arrow">';
            foreach($contents as $content) {
              if(in_array($user_type,['s','sv']) && ($content['code'] =='quiz' || $content['code'] == 'assignment') && !getexaminationStateForStudent($content['media_content'],null, $content['course_structure_content_session_id'])){
                continue;
              }
              if($content['course_structure_id'] == $parentId)
              {
               
                $content_route = route($route_view_content,[$course_id,$content['course_structure_content_session_id']]);
                CourseStructureHelper::$html .= '<div class="card accordion-item border" data-course-id="' . $course_id . '" data-sorting-type="content" data-parent-id="' . $content['course_structure_id'] . '" data-session-id="' . $content['course_structure_content_session_id'] . '">
                                                  <div class="accordion-header d-flex align-items-center justify-content-between text-truncate">
                                                    <div class="d-flex align-items-center">';
                                                      if(!in_array($user_type,['s','sv']))
                                                      {
                                                        CourseStructureHelper::$html .= '<i class="ti ti-grip-vertical ti-sm ms-3 me-1 drag-handle cursor-move"></i>';
                                                        if($content['is_active']=='y') {
                                                          CourseStructureHelper::$html .= '<button type="button" class="btn btn-sm rounded-pill btn-icon btn-label-success waves-effect ms-2 change-status" data-id="'.$content['course_structure_content_session_id'].'" data-action="'.route($route_change_content_status).'" data-inverse-status="n" data-parent-structure="'.$parentId.'" data-parent-template-id="'.$templateId.'"><i class="ti ti-check ti-xs"></i></button>';
                                                        } else {
                                                          CourseStructureHelper::$html .= '<button type="button" class="btn btn-sm rounded-pill btn-icon btn-label-danger waves-effect ms-2 change-status change-status" data-id="'.$content['course_structure_content_session_id'].'" data-action="'.route($route_change_content_status).'" data-inverse-status="y" data-parent-structure="'.$parentId.'" data-parent-template-id="'.$templateId.'"><i class="ti ti-ban ti-xs"></i></button>';
                                                        }
                                                      }
                                                      else
                                                      {
                                                        CourseStructureHelper::$html .= '<div class="me-2 border-end">';
                                                        if($content['course_student_performance_id']) {
                                                          CourseStructureHelper::$html .= '<div class="badge p-1 bg-label-success rounded-circle ms-3 me-3"><i class="ti ti-check"></i></div>';
                                                        } else {
                                                          CourseStructureHelper::$html .= '<div class="badge p-1 bg-label-danger rounded-circle ms-3 me-3"><i class="ti ti-exclamation-mark"></i></div>';
                                                        }
                                                        CourseStructureHelper::$html .= '</div>';
                                                        
                                                      }
                                                      if(!in_array($user_type,['s','sv']))
                                                      {
                                                      CourseStructureHelper::$html .= '<div class="form-check ms-2">
                                                          <input class="form-check-input content-checkbox" type="checkbox" name="multi_content_id[]" value="'.$content['course_structure_content_session_id'].'" id="content_checkbox_'.$content['course_structure_content_session_id'].'">
                                                      </div>';
                                                      }
                                                      if(!in_array($user_type,['s','sv']) && in_array($content['code'],['document','audio','video']) && $content['media_path'] != NULL && !ImageHelper::file_exists_check('course_content/'.$content['media_path']))
                                                      {
                                                        CourseStructureHelper::$html .= '<a class="accordion-button px-0 collapsed text-danger" href="'.$content_route.'">
                                                      <i class="ti ti-'.$content['icon'].' ti-sm me-1"></i>
                                                      '.$content['media_title'].' (File Corrupted)
                                                      </a>';
                                                      }
                                                      else
                                                      {
                                                        CourseStructureHelper::$html .= '<a class="accordion-button px-0 collapsed text-primary" href="'.$content_route.'">
                                                        <i class="ti ti-'.$content['icon'].' ti-sm me-1"></i>
                                                        '.$content['media_title'].'
                                                        </a>';
                                                      }
                                                    CourseStructureHelper::$html .= '</div>
                                                    <div class="d-flex align-items-center '.$me_class.'">';
                                                    if(!in_array($user_type,['s','sv']) && in_array($content['code'],['document','audio','video']) && $content['media_path'] != NULL && !ImageHelper::file_exists_check('course_content/'.$content['media_path']))
                                                    {
                                                      CourseStructureHelper::$html .= '<a href="javascript:void(0);" 
                                                            class="form-open badge bg-label-primary me-3" 
                                                            data-action="'.route($route_add_content,[$course_id,$parentId,$content['course_structure_content_session_id']]).'"
                                                            data-template-id="'.$templateId.'" 
                                                            data-parent-structure="'.$parentId.'" 
                                                            data-parent-template-id="'.$templateId.'"
                                                            data-course-structure="'.$parentId.'"
                                                            data-type="'.$content['code'].'"
                                                            data-title="Reupload '.$content['name'].'">Re-Upload</a>';
                                                    }
                                                    if($content['code'] =='quiz' || $content['code'] == 'assignment') {
                                                      if(in_array($user_type,['s','sv'])) {
                                                        // changes for loading issue
                                                        // $exam_status = getexaminationStateForStudent($content['media_content'], null, $content['course_structure_content_session_id']);
                                                        // // dd($exam_status);
                                                        // if($exam_status && $exam_status->exam_scheduled_status == 'yet_to_start'){
                                                        //   CourseStructureHelper::$html .= '';
                                                        // }
                                                        // else if($exam_status && $exam_status->exam_scheduled_status == 'resume_exam'){
                                                        //   CourseStructureHelper::$html .= '';
                                                        // }
                                                        // else if($exam_status && $exam_status->exam_scheduled_status == 'expired'){
                                                        //   CourseStructureHelper::$html .= '<div class="badge bg-label-danger d-inline-flex me-2">Expired</div>';
                                                        // }
                                                        // else if($exam_status && $exam_status->exam_scheduled_status == 'upcoming'){
                                                        //   CourseStructureHelper::$html .= '<div class="badge bg-label-info d-inline-flex me-2">Upcoming</div>';
                                                        // }
                                                        // else if($exam_status && $exam_status->exam_scheduled_status == 'completed'){
                                                        //   if($exam_status->result_publish_type == 'i' || $exam_status->result_process_status == 'c')
                                                        //   {
                                                        //     if($exam_status->exam_review_by_student=='y') 
                                                        //     {
                                                        //       CourseStructureHelper::$html .= '';
                                                        //     }
                                                        //     CourseStructureHelper::$html .= '';
                                                        //     CourseStructureHelper::$html .= '';
                                                        //   }
                                                        //   else
                                                        //   {
                                                        //     CourseStructureHelper::$html .= '<div class="badge bg-label-warning d-inline-flex me-2">Result not yet published</div>';
                                                        //   }
                                                        // }
                                                      }
                                                    }
                                                    // dd($user_type);
                                                    if(!in_array($user_type,['s','sv']))
                                                    {
                                                      CourseStructureHelper::$html .= '<div class="d-inline-block me-3">
                                                                                        <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots"></i></a>
                                                                                        <div class="dropdown-menu dropdown-menu-end m-0">
                                                                                          <form class="form-copy" id="form_copy_'.$content['course_structure_content_session_id'].'" action="'.route($route_copy_content).'" method="post">
                                                                                          <input type="hidden" name="content_id[]" value="'.$content['course_structure_content_session_id'].'"/>
                                                                                          '.csrf_field().'
                                                                                          <button type="submit" class="dropdown-item">Copy to</button>
                                                                                          </form>
                                                                                          <div class="dropdown-divider"></div>';
                                                      
                                                      

                                                          if($content['code'] =='quiz' || $content['code'] == 'assignment'){

                                                            $scheduleExists = DB::table('adm_tran_examination_lesson_plan_schedule')
                                                                ->where('examination_id', $content['media_content'])
                                                                ->where('course_structure_content_session_id', $content['course_structure_content_session_id'])
                                                                ->where('is_active', 'y')
                                                                ->exists();
                                                            
                                                            if($scheduleExists) {
                                                                CourseStructureHelper::$html .= '<a href="javascript:void(0);" 
                                                                                            class="dropdown-item disabled text-muted" 
                                                                                            title="Schedule">
                                                                                            Schedule
                                                                                          </a>
                                                                                          <div class="dropdown-divider"></div>';
                                                            } else {
                                                                CourseStructureHelper::$html .= '<a href="javascript:void(0);" 
                                                                                        class="form-open text-black ms-4" 
                                                                                        data-action="'.route($route_schedule,[$content['media_content'],$course_id,$content['course_structure_content_session_id']]).'"
                                                                                        data-template-id="'.$templateId.'" 
                                                                                        data-parent-structure="'.$parentId.'" 
                                                                                        data-parent-template-id="'.$templateId.'"
                                                                                        data-course-structure="'.$parentId.'"
                                                                                        data-type="'.$content['code'].'"
                                                                                        data-title="Schedule '.$content['name'].'">Schedule</a>
                                                                                        
                                                                                  <div class="dropdown-divider"></div>';

                                                            }

                                                            $edit_url = route($route_exam_edit,[$content['media_content'], $course_id, $parentId]);
                                                            CourseStructureHelper::$html .=  '<a href="'.$edit_url.'" 
                                                                class="dropdown-item" 
                                                                >
                                                                Edit
                                                            </a>
                                                            <div class="dropdown-divider"></div>';
                                                            // changes for loading issue
                                                            //$general_exam_status = getexaminationState($content['media_content']);
                                                            // $general_exam_status = getexaminationState($content['media_content'], null, $content['course_structure_content_session_id']);
                                                            // $own_exam_status = getexaminationState($content['media_content'],Auth::User()->id, $content['course_structure_content_session_id']);
                                                            // $exam_status = 'start_exam';
                                                            // if($own_exam_status && $own_exam_status->exam_scheduled_status == 'resume_exam') {
                                                            //   $exam_status = 'resume_exam';
                                                            // }
                                                            // if($content['code'] == 'assignment')
                                                            // {
                                                            //   if($user_type == 't') 
                                                            //   {
                                                            //     $teacher_exam_status = getexaminationStateForTeacher($content['media_content'], $content['course_structure_content_session_id']);
                                                            //     if(isset($teacher_exam_status[0])) {
                                                            //       if($teacher_exam_status[0]->is_active == 'c') {
                                                            //         $exam_status = 'view_result';
                                                            //       } else if($teacher_exam_status[0]->is_active == 'p') {
                                                            //         $exam_status = 'check_paper';
                                                            //       } else {
                                                            //         $exam_status = 'publish_result';
                                                            //       }
                                                            //     }
                                                            //   } else {
                                                            //     if($general_exam_status['exam_scheduled_status'] == 'completed')
                                                            //     {
                                                            //       if($general_exam_status['result_process_status'] == 'i')
                                                            //       {
                                                            //         $exam_status = 'publish_result';
                                                            //       }
                                                            //     }
                                                            //   }
                                                            // }
                                                            // dd($exam_status);
                                                            // if($exam_status == 'publish_result') {
                                                            //   CourseStructureHelper::$html .=  '<form class="form-publish-exam submit-no-disable" id="form_publish_result_'.$content['course_structure_content_session_id'].'" data-title="'.$content['media_title'].'" data-ajax-url="'.route('teacher.examination.confirm_paper_checked',$content['media_content']).'"  action="'.route('teacher.examination.result_process',$content['media_content']).'" method="post">'.csrf_field().'<button type="submit" class="dropdown-item">Publish Result</button></form><div class="dropdown-divider"></div>';
                                                            // }
                                                            // if($exam_status == 'view_result') {
                                                            //   CourseStructureHelper::$html .= '<a href="'.route($route_view_result,$content['media_content']).'" class="dropdown-item"><i class="ti ti-eye ti-sm me-1"></i>View Result</a><div class="dropdown-divider"></div>';
                                                            // }
                                                            // else if($exam_status == 'check_paper') {
                                                            //   CourseStructureHelper::$html .= '<a href="'.route($route_check_paper,[$content['media_content'], $course_id]).'" class="dropdown-item"><i class="ti ti-eye ti-sm me-1"></i> Check Paper</a><div class="dropdown-divider"></div>';
                                                            // }
                                                            // else if($exam_status == 'resume_exam') {
                                                            //   CourseStructureHelper::$html .= '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.resume_exam",["slug" => str_slug($content['media_title']),"id" => $content['media_content'],'custom_param' => $content['course_structure_content_session_id']]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="dropdown-item">Resume '.ucfirst($content['code']).'</button></form><div class="dropdown-divider"></div>';
                                                            // }
                                                            // else if($exam_status == 'start_exam') {
                                                            //   CourseStructureHelper::$html .= '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.preprocessing",["slug" => str_slug($content['media_title']),"id" => $content['media_content'],'custom_param' => $content['course_structure_content_session_id'] ]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="dropdown-item">Start '.ucfirst($content['code']).'</button></form><div class="dropdown-divider"></div>';
                                                            // }
                                                          } else if($content['code'] =='poll') {
                                                              $edit_url = route($route_poll_edit,[$content['media_content'], $course_id, $parentId, $content['course_structure_content_session_id']]);
                                                              CourseStructureHelper::$html .=  '<a href="'.$edit_url.'" 
                                                                  class="dropdown-item" 
                                                                  >
                                                                  Edit
                                                              </a>
                                                              <div class="dropdown-divider"></div>';
                                                          } else {
                                                            CourseStructureHelper::$html .= '<a href="javascript:void(0);" 
                                                            class="form-open dropdown-item" 
                                                            data-action="'.route($route_add_content,[$course_id,$parentId,$content['course_structure_content_session_id']]).'"
                                                            data-template-id="'.$templateId.'" 
                                                            data-parent-structure="'.$parentId.'" 
                                                            data-parent-template-id="'.$templateId.'"
                                                            data-course-structure="'.$parentId.'"
                                                            data-type="'.$content['code'].'"
                                                            data-title="'.__('adminstaticword.Edit').' '.$content['name'].'">
                                                            Edit
                                                            </a>
                                                            <div class="dropdown-divider"></div>'; 
                                                          }
                                                        CourseStructureHelper::$html .= '<form class="form-delete submit-no-disable" id="form_delete_'.$content['course_structure_content_session_id'].'" data-title="'.$content['name'].'" data-template-id="'.$templateId.'" data-parent-structure="'.$parentId.'" data-parent-template-id="'.$templateId.'" data-course-structure="'.$parentId.'" data-type="'.$content['code'].'" action="'.route($route_delete_content,[$course_id,$content['course_structure_content_session_id']]).'" method="post">
                                                        '.csrf_field().'
                                                        <button type="submit" class="dropdown-item text-danger">Delete</button>
                                                        </form></div></div>';
                                                    }
                                                    else
                                                    {
                                                      //echo($content['course_structure_content_session_id']);
                                                      CourseStructureHelper::$html .= '<div class="d-inline-block me-3">
                                                                                        <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots"></i></a>
                                                                                        <div class="dropdown-menu dropdown-menu-end m-0">';
                                                                                        CourseStructureHelper::$html .=  '<a href="'.$content_route.'" 
                                                                                            class="dropdown-item" 
                                                                                            >
                                                                                            View
                                                                                        </a>
                                                                                        <div class="dropdown-divider"></div>';
                                                                                        if($content['code'] =='quiz' || $content['code'] == 'assignment') {
                                                                                          //  $exam_status12 = getexaminationStateForStudent(67, null, 57);
                                                                                          //  dd($exam_status12);
                                                                                           $exam_status = getexaminationStateForStudent($content['media_content'], null, $content['course_structure_content_session_id']);
                                                                                          if($exam_status && $exam_status->exam_scheduled_status == 'yet_to_start'){
                                                                                            CourseStructureHelper::$html .= '<form class="pre-process-examination me-1" name="pre_process_examination" method="post" action="'.Route("myexams.preprocessing",["slug" => str_slug($content['media_title']),"id" => $content['media_content'],'custom_param' => $content['course_structure_content_session_id']]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="dropdown-item">Start '.ucfirst($content['code']).'</button></form><div class="dropdown-divider"></div>';
                                                                                          }
                                                                                          else if($exam_status && $exam_status->exam_scheduled_status == 'resume_exam'){
                                                                                            CourseStructureHelper::$html .= '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.resume_exam",["slug" => str_slug($content['media_title']),"id" => $content['media_content'], 'custom_param' => $content['course_structure_content_session_id'] ]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="dropdown-item">Resume '.ucfirst($content['code']).'</button></form><div class="dropdown-divider"></div>';
                                                                                          }
                                                                                          else if($exam_status && $exam_status->exam_scheduled_status == 'expired'){
                                                                                            CourseStructureHelper::$html .= '';
                                                                                          }
                                                                                          else if($exam_status && $exam_status->exam_scheduled_status == 'upcoming'){
                                                                                            CourseStructureHelper::$html .= '';
                                                                                          }
                                                                                          else if($exam_status && $exam_status->exam_scheduled_status == 'completed'){
                                                                                            if($exam_status->result_publish_type == 'i' || $exam_status->result_process_status == 'c')
                                                                                            {
                                                                                              if($exam_status->exam_review_by_student=='y') 
                                                                                              {
                                                                                                CourseStructureHelper::$html .= '<a href="'.route("myexams.view_exam_paper",$exam_status->assign_exam_student_id).'" class="dropdown-item" title="View Solution">View Exam Paper</a><div class="dropdown-divider"></div>';
                                                                                              }
                                                                                              CourseStructureHelper::$html .= '<a href="'.route("myexams.result",$exam_status->assign_exam_student_id).'" class="dropdown-item" title="Show Result">Show Result</a><div class="dropdown-divider"></div>';
                                                                                              CourseStructureHelper::$html .= '<form class="pre-process-examination" name="pre_process_examination me-1" method="post" action="'.Route("myexams.reattempt_exam",["slug" => str_slug($exam_status->name),"id" => $exam_status->examination_id,'custom_param' => $content['course_structure_content_session_id']]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="dropdown-item">Reattempt '.ucfirst($content['code']).'</button></form><div class="dropdown-divider"></div>';
                                                                                            }
                                                                                            else
                                                                                            {
                                                                                              CourseStructureHelper::$html .= '';
                                                                                            }
                                                                                          }
                                                                                        }
                                                                                        CourseStructureHelper::$html .= '</div>
                                                                                      </div>';
                                                    }
                CourseStructureHelper::$html .= '   </div>';
                CourseStructureHelper::$html .= '</div></div>';
              }
            }
            CourseStructureHelper::$html .= '</div>';
        }
        if (isset($branch[$parentId])) {
            CourseStructureHelper::$html .= '<div class="accordion">';
            foreach ($branch[$parentId] as $keyBranch => $itemBranch) {
                CourseStructureHelper::$html .= '<div class="card accordion-item border" data-course-id="'.$itemBranch['course_id'].'" data-sorting-type="structure" data-parent-id="'.$itemBranch['parent_course_structure_id'].'" data-item-id="'.$itemBranch['course_structure_id'].'">
                                                    <div class="accordion-header d-flex align-items-center flex-grow-1 text-truncate">';
                                                        if(!in_array($user_type,['s','sv']))
                                                        {
                                                          CourseStructureHelper::$html .= '<i class="ti ti-grip-vertical ti-sm ms-3 me-1 drag-handle cursor-move"></i>';
                                                          //Active Inactive Structure
                                                          if($itemBranch['is_active']=='y') {
                                                            CourseStructureHelper::$html .= '<button type="button" class="btn btn-sm rounded-pill btn-icon btn-label-success waves-effect ms-2 change-status" data-id="'.$itemBranch['course_structure_id'].'" data-action="'.route($route_change_structure_status).'" data-inverse-status="n" data-parent-structure="'.$itemBranch['parent_course_structure_id'].'" data-parent-template-id="'.$itemBranch['course_template_id'].'"><i class="ti ti-check"></i></button>';
                                                          } else {
                                                            CourseStructureHelper::$html .= '<button type="button" class="btn btn-sm rounded-pill btn-icon btn-label-danger waves-effect ms-2 change-status" data-id="'.$itemBranch['course_structure_id'].'" data-action="'.route($route_change_structure_status).'" data-inverse-status="y" data-parent-structure="'.$itemBranch['parent_course_structure_id'].'" data-parent-template-id="'.$itemBranch['course_template_id'].'"><i class="ti ti-ban"></i></button>';
                                                          }
                                                        } else {
                                                          CourseStructureHelper::$html .= '<div class="ms-2 me-1"></div>';
                                                        }
                                                        CourseStructureHelper::$html .= '<button 
                                                            type="button" 
                                                            class="accordion-button px-2 radio-course-structure collapsed flex-grow-1 text-truncate me-3"
                                                            data-bs-toggle="collapse" 
                                                            data-bs-target="#collapse'.$itemBranch['course_structure_id'].'" aria-expanded="true"
                                                            data-id="courseStructure'.$itemBranch['course_structure_id'].'"
                                                            data-course-id="'.$itemBranch['course_id'].'"
                                                            data-template-id="'.$itemBranch['course_template_id'].'" 
                                                            data-struct-id="'.$itemBranch['course_structure_id'].'" 
                                                            data-structure-name="'.$itemBranch['title'].'">
                                                            '.$itemBranch['title'].'
                                                        </button>';
                                                        if(in_array($user_type,['s','sv']))
                                                        {
                                                          $per_formance = DB::select('call test_student_course_performance('.$itemBranch['course_structure_id'].','.Auth::User()->id.')');
                                                          if(!empty($per_formance)) {
                                                            $total_red_performance_percentage = $per_formance[0]->total_red_performance_percentage;
                                                          } else {
                                                            $total_red_performance_percentage = 0;
                                                          }
                                                          if ($total_red_performance_percentage <= 30) {
                                                            $data_color = 'danger'; // Red
                                                          } elseif ($total_red_performance_percentage <= 75) {
                                                              $data_color = 'warning'; // Yellow
                                                          } else {
                                                              $data_color = 'success'; // Green
                                                          }
                                                          if($total_red_performance_percentage)
                                                          {
                                                            CourseStructureHelper::$html .= '<div class="align-items-center d-flex gap-2 px-3">
                                                            <div class="align-items-center gap-2 user-progress">
                                                              <h6 class="mb-0">'.round($total_red_performance_percentage).'% done</h6>
                                                            </div>
                                                            <div class="chart-progress align-items-center" data-color="'.$data_color.'" data-series="'.round($total_red_performance_percentage).'"></div>
                                                            </div>';
                                                          }
                                                        }
                                                        else
                                                        {
                                                          if(!empty($itemBranch['child_template_id'])) {
                                                            if(permissionCheck(['add_course_content','All Permission'])){
                                                            CourseStructureHelper::$html .= '<button
                                                                type="button"
                                                                class="btn btn-label-primary btn-sm me-1 form-open d-inline-flex px-4"
                                                                data-action="'.route($route_add_structure,$itemBranch['course_id']).'"
                                                                data-template-id="'.$itemBranch['child_template_id'].'" 
                                                                data-parent-structure="'.$itemBranch['course_structure_id'].'" 
                                                                data-parent-template-id="'.$itemBranch['course_template_id'].'"
                                                                data-course-structure=""
                                                                data-type=""
                                                                data-title="'.__('adminstaticword.New').' '.$itemBranch['child_template_name'].'">
                                                                <i class="ti ti-plus me-1"></i>
                                                                '.$itemBranch['child_template_name'].'
                                                              </button>';
                                                            }
                                                          } else {
                                                              if(permissionCheck(['add_course_content','All Permission'])){
                                                              CourseStructureHelper::$html .= '<button type="button"
                                                                  class="btn btn-label-primary btn-sm me-1 form-open d-inline-flex px-4"
                                                                  data-action="'.route($route_add_content,[$itemBranch['course_id'],$itemBranch['course_structure_id']]).'"
                                                                  data-template-id="'.$templateId.'" 
                                                                  data-parent-structure="'.$itemBranch['course_structure_id'].'" 
                                                                  data-parent-template-id="'.$templateId.'"
                                                                  data-course-structure="'.$itemBranch['course_structure_id'].'"
                                                                  data-type="all"
                                                                  data-title="'.__('adminstaticword.New').' '.__('adminstaticword.Content').'">
                                                                  <i class="ti ti-plus me-1"></i>
                                                                  '.__('adminstaticword.Content').'
                                                              </button>';
                                                              }
                                                          }
                                                          CourseStructureHelper::$html .= '<div class="d-inline-block me-3">
                                                            <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots"></i></a>
                                                            <div class="dropdown-menu dropdown-menu-end m-0">';
                                                            if(permissionCheck(['edit_course_content','All Permission'])){
                                                              CourseStructureHelper::$html .= '
                                                                <a href="javascript:void(0);" 
                                                                class="form-open dropdown-item" 
                                                                data-action="'.route($route_add_structure,[$itemBranch['course_id'],$itemBranch['course_structure_id']]).'"
                                                                data-template-id="'.$itemBranch['course_template_id'].'" 
                                                                data-parent-structure="'.$itemBranch['parent_course_structure_id'].'" 
                                                                data-parent-template-id="'.$itemBranch['parent_course_template_id'].'"
                                                                data-course-structure="'.$itemBranch['course_structure_id'].'"
                                                                data-type=""
                                                                data-title="'.__('adminstaticword.Edit').' '.$itemBranch['template_name'].'">
                                                                Edit
                                                                </a>';
                                                              }
                                                            if($itemBranch['parent_course_template_id'] == '0')
                                                            {
                                                              if(permissionCheck(['edit_course_content','All Permission'])){
                                                              CourseStructureHelper::$html .= '
                                                                <div class="dropdown-divider"></div>';
                                                              }
                                                              if(permissionCheck(['view_course_content','All Permission'])){
                                                                CourseStructureHelper::$html .= '
                                                                <a href="javascript:void(0);" 
                                                                class="form-view dropdown-item" 
                                                                data-action="'.route($route_view_structure,[$itemBranch['course_id'],$itemBranch['course_structure_id']]).'"
                                                                data-template-id="'.$itemBranch['course_template_id'].'" 
                                                                data-parent-structure="'.$itemBranch['parent_course_structure_id'].'" 
                                                                data-parent-template-id="'.$itemBranch['parent_course_template_id'].'"
                                                                data-course-structure="'.$itemBranch['course_structure_id'].'"
                                                                data-type=""
                                                                data-title="'.__('adminstaticword.View').' '.$itemBranch['template_name'].'">
                                                                View
                                                                </a>';
                                                              }
                                                            } 
                                                            if(permissionCheck(['view_course_content','All Permission'])){
                                                            CourseStructureHelper::$html .= '
                                                              <div class="dropdown-divider"></div>';
                                                            }
                                                            if(permissionCheck(['delete_course_content','All Permission'])){
                                                            CourseStructureHelper::$html .= '<form class="form-delete submit-no-disable" id="form_delete_'.$itemBranch['course_structure_id'].'" data-title="'.$itemBranch['title'].'" data-template-id="'.$itemBranch['course_template_id'].'" data-parent-structure="'.$itemBranch['parent_course_structure_id'].'" data-parent-template-id="'.$itemBranch['parent_course_template_id'].'" data-course-structure="'.$itemBranch['course_structure_id'].'" action="'.route($route_delete_structure,[$itemBranch['course_id'],$itemBranch['course_structure_id']]).'" method="post">
                                                              '.csrf_field().'
                                                              <button type="submit" class="dropdown-item text-danger">Delete</button>
                                                              </form>';
                                                            }
                                                            CourseStructureHelper::$html .= '</div>
                                                          </div>';
                                                        }
                CourseStructureHelper::$html .= '   </div>
                                                    <div id="collapse'.$itemBranch['course_structure_id'].'" class="accordion-collapse collapse">
                                                    <div class="accordion-body" id="course_structure'.$itemBranch['course_structure_id'].'">';
                CourseStructureHelper::get_structure_hierarchy($course_id, $templateHeaderId, $structures, $branch, $contents, $user_type, $itemBranch["course_structure_id"], $itemBranch['course_template_id'], $itemBranch["is_leaf_node"]);
                CourseStructureHelper::$html .= '</div></div></div>';
            }
            CourseStructureHelper::$html .= '</div>';  
        }
        return CourseStructureHelper::$html;
    }catch(\Exception $e){

    }
  }

  public static function get_structure_hierarchy_copy($templateHeaderId, array $structures, array $branch, array $contents, $user_type, $parentId=0, $templateId=0, $is_leaf_node='n') 
  {
      $route_view_content = 'course.view_content';
      if($user_type == 't') $route_view_content = 'teacher.course.view_content';
      else if($user_type == 's') $route_view_content = 'student.course.view_content';
      try{
          $template = CourseTemplateModel::where('course_template_header_id', '=' ,$templateHeaderId)
                                      ->where('course_template_id', '=' ,$templateId)->first();
          if (empty($branch)) {
              $branch = array();

              foreach ($structures as $structure) {
                  $branch[$structure["parent_course_structure_id"]][$structure["course_structure_id"]] = $structure;
              }
          }
          if (isset($branch[$parentId])) {
              CourseStructureHelper::$html .= '<div class="accordion" id="course_structure'.$parentId.'">';
              foreach ($branch[$parentId] as $keyBranch => $itemBranch) {
                  $accordion_button = ($itemBranch["is_leaf_node"]=='y') ? '' : 'collapsed';
                  $accordion_collapse = ($itemBranch["is_leaf_node"]=='y') ? 'show' : '';
                  CourseStructureHelper::$html .= '<div class="card accordion-item border">
                                                      <div class="accordion-header d-flex align-items-center flex-grow-1 text-truncate">
                                                          <button type="button" class="accordion-button '.$accordion_button.'" data-bs-toggle="collapse" data-bs-target="#collapse'.$itemBranch['course_structure_id'].'" aria-expanded="true">
                                                              '.$itemBranch['title'].'
                                                          </button>';
                                                          if($itemBranch["is_leaf_node"]=='y')
                                                          {
                                                              CourseStructureHelper::$html .= '<button type="button" class="btn btn-label-primary btn-sm me-3 w-20 paste-content" data-course-structure-id="'.$itemBranch["course_structure_id"].'" data-parent-course-structure-id="'.$itemBranch["parent_course_structure_id"].'">
                                                                                                  <i class="ti ti-clipboard-check me-1"></i>
                                                                                                  Paste Here
                                                                                              </button>
                                                                                              <button type="button" class="btn btn-label-primary btn-sm me-3 w-20 undo-content d-none" data-course-structure-id="'.$itemBranch["course_structure_id"].'" data-parent-course-structure-id="'.$itemBranch["parent_course_structure_id"].'">
                                                                                                  <i class="ti ti-arrow-back-up me-1"></i>
                                                                                                  Undo
                                                                                              </button>';
                                                          }
                  CourseStructureHelper::$html .= '   </div>
                                                      <div id="collapse'.$itemBranch['course_structure_id'].'" class="accordion-collapse collapse '.$accordion_collapse.'">
                                                      <div class="accordion-body">';
                  if($itemBranch["is_leaf_node"]=='y')
                  {
                      CourseStructureHelper::$html .= '<div class="accordion mt-3 accordion-without-arrow">';
                      foreach($contents as $content) {
                          if($content['course_structure_id'] == $itemBranch["course_structure_id"])
                          {
                              CourseStructureHelper::$html .= '<div class="card accordion-item border">
                                                                  <div class="accordion-header d-flex align-items-center flex-grow-1 text-truncate me-5">
                                                                  <i class="ti ti-grip-vertical ti-sm ms-3 drag-handle cursor-move"></i>
                                                                  <a class="accordion-button px-2 collapsed text-primary" href="'.route($route_view_content,[$itemBranch["course_id"],$content['course_structure_content_session_id']]).'">
                                                                  <i class="ti ti-'.$content['icon'].' ti-sm me-1"></i>
                                                                  '.$content['media_title'].'
                                                                  </a>';
                                                                  if($content['is_recent']) {
                                                                    CourseStructureHelper::$html .= '<div class="is_recent"></div>';
                                                                  }
                              CourseStructureHelper::$html .= '</div></div>';
                          }
                      }
                      CourseStructureHelper::$html .= '</div>';
                  }
                  CourseStructureHelper::get_structure_hierarchy_copy($templateHeaderId, $structures, $branch, $contents, $user_type, $itemBranch["course_structure_id"], $itemBranch['course_template_id'], $itemBranch["is_leaf_node"]);
                  CourseStructureHelper::$html .= '</div></div></div>';
              }
              CourseStructureHelper::$html .= '</div>';
          }
          return CourseStructureHelper::$html;
      }catch(\Exception $e){

      }
  }

  public static function get_structure_tree_api($templates, $structures, $contents, $user_id, $user_type='s', $structureId=0, $templateId=0) 
  {
    try{
      $data = NULL;
      foreach($templates as $template)
      {
        if($template->parent_course_template_id == $templateId)
        {
          $data['labelName'] = $template->name;
          $data['labelhasContent'] = $template->is_leaf_node;
        }
      }
      $loopStart = 0;
      foreach($structures as $key => $structure)
      {
        if($structure->parent_course_structure_id == $structureId)
        {
          $courseContent = NULL;
          if($structure->is_leaf_node=='y')
          {
            foreach($contents as $content) {
              if($user_type == 's' && ($content->code =='quiz' || $content->code == 'assignment') && !getexaminationStateForStudent($content->media_content,$user_id)){
                continue;
              }
              if($content->course_structure_id == $structure->course_structure_id)
              {
                $courseContent[] = array(
                  'contentId' => (int) $content->course_structure_content_session_id,
                  'contentName' => $content->media_title,
                  'contentType' => $content->code,
                  'contentCompletionStatus' => ($content->performance_percentage=='100.00') ? true : false,
                  'contentRemaining' => (int)$content->remaining_time
                );
              }
            }
          }
          $data['labelList'][] = array(
            'title' => $structure->title,
            'completion_percentage' => $structure->completion_percentage,
            'contents' => $courseContent,
            'labels' => CourseStructureHelper::get_structure_tree_api($templates, $structures, $contents, $user_id, $user_type, $structure->course_structure_id, $structure->course_template_id)
          );
          $loopStart++; 
        }
      }
      if($loopStart == 0 && $data) {
          $data['labelList'] = array();
      }
      return $data;
    }catch(\Exception $e){

    }
  }

  public static function getYoutubeEmbedUrl($url)
  {
    $shortUrlRegex = '/youtu.be\/([a-zA-Z0-9_-]+)\??/i';
    $longUrlRegex = '/youtube.com\/((?:embed)|(?:watch))((?:\?v\=)|(?:\/))([a-zA-Z0-9_-]+)/i';

    if (preg_match($longUrlRegex, $url, $matches)) {
        $youtube_id = $matches[count($matches) - 1];
    }

    if (preg_match($shortUrlRegex, $url, $matches)) {
        $youtube_id = $matches[count($matches) - 1];
    }
    if(!isset($youtube_id)) return '';
    else return 'https://www.youtube.com/embed/' . $youtube_id ;
  }

  public static function view_get_structure_tree($templateHeaderId, array $structures, array $branch, array $contents, $structure_hierarchy, $cid, $user_type, $parentId=0, $templateId=0) 
  {
      $route_view_content = 'course.view_content';
      if($user_type == 't') $route_view_content = 'teacher.course.view_content';
      else if($user_type == 's') $route_view_content = 'teacher_student_view.course.view_content';
      try{
          $template = CourseTemplateModel::where('course_template_header_id', '=' ,$templateHeaderId)
                                      ->where('course_template_id', '=' ,$templateId)->first();
          if (empty($branch)) {
              $branch = array();

              foreach ($structures as $structure) {
                  $branch[$structure["parent_course_structure_id"]][$structure["course_structure_id"]] = $structure;
              }
          }
          if (isset($branch[$parentId])) {
              CourseStructureHelper::$html .= '<ul>';
              foreach ($branch[$parentId] as $keyBranch => $itemBranch) {
              $activeClass = in_array($itemBranch["course_structure_id"],$structure_hierarchy) ? 'class="jstree-open"' : '';
              CourseStructureHelper::$html .= '<li '.$activeClass.' data-jstree=\'{"icon" : "ti ti-folder"}\'>'.$itemBranch['title'];
              if($itemBranch["is_leaf_node"]=='y')
              {
                  CourseStructureHelper::$html .= '<ul>';
                  foreach($contents as $content) {
                      if($content['course_structure_id'] == $itemBranch["course_structure_id"])
                      {
                          $activeContent = ($content['course_structure_content_session_id']==$cid) ? 'class="jtree-active"' : '';
                          CourseStructureHelper::$html .= '<li '.$activeContent.' data-jstree=\'{"icon" : "ti ti-'.$content['icon'].'"}\'><a href="'.route($route_view_content,[$itemBranch["course_id"],$content['course_structure_content_session_id']]).'">'.$content['media_title'].'</a></li>';
                      }
                  }
                  CourseStructureHelper::$html .= '</ul>';
              }
              CourseStructureHelper::view_get_structure_tree($templateHeaderId,$structures, $branch, $contents, $structure_hierarchy, $cid, $user_type, $itemBranch["course_structure_id"], $itemBranch['course_template_id']);
              CourseStructureHelper::$html .= '</li>';
              }
              CourseStructureHelper::$html .= '</ul>';
          }
          return CourseStructureHelper::$html;
      }catch(\Exception $e){

      }
  }

  public static function get_content_navigation($course_id, array $contents, $content_id, $user_type)
  {
    try{
      $html = '';
      $route_view_content = 'course.view_content';
      if($user_type == 't') $route_view_content = 'teacher.course.view_content';
      else if($user_type == 's') $route_view_content = 'student.course.view_content';
      else if($user_type == 'sv') $route_view_content = 'teacher_student_view.course.view_content';
      $prevRoute = $nextRoute = 'javascript:void(0);';
      $prevClass = $nextClass = 'btn-outline-secondary';

      foreach($contents as $key => $content) {
        if(in_array($user_type,['s','sv']) && ($content->code =='quiz' || $content->code == 'assignment') && !getexaminationStateForStudent($content->media_content)){
          continue;
        }
        if($content->course_structure_content_session_id==$content_id)
        {
          // Get previous ID if available
          if ($key > 0) {
            $prevId = $contents[$key - 1]->course_structure_content_session_id;
            $prevRoute = route($route_view_content,[$course_id,$prevId]);
            $prevClass = 'btn-outline-primary';
          }
          // Get next ID if available
          if ($key < count($contents) - 1) {
              $nextId = $contents[$key + 1]->course_structure_content_session_id;
              $nextRoute = route($route_view_content,[$course_id,$nextId]);
              $nextClass = 'btn-outline-primary';
          }
          break;
        }
      }
      $html .= '<a href="'.$prevRoute.'" class="btn rounded-pill btn-icon me-3 '.$prevClass.' d-inline-flex"><span class="ti ti-chevron-left"></span></a>';
      $html .= '<a href="'.$nextRoute.'" class="btn rounded-pill btn-icon '.$nextClass.' d-inline-flex"><span class="ti ti-chevron-right"></span></a>';
      return  $html;
    }
    catch(\Exception $e){

    }
  }

    
}
