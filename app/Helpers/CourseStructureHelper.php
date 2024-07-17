<?php

namespace App\Helpers;

use App\CourseTemplateModel;


class CourseStructureHelper
{
    static $html = '';
    static $array = [];
    public static function get_structure_tree($templateHeaderId, array $structures, array $branch, array $contents, $structure_hierarchy, $cid, $user_type, $parentId=0, $templateId=0) 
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
                CourseStructureHelper::get_structure_tree($templateHeaderId,$structures, $branch, $contents, $structure_hierarchy, $cid, $user_type, $itemBranch["course_structure_id"], $itemBranch['course_template_id']);
                CourseStructureHelper::$html .= '</li>';
                }
                CourseStructureHelper::$html .= '</ul>';
            }
            return CourseStructureHelper::$html;
        }catch(\Exception $e){

        }
    }

    public static function get_structure_hierarchy($course_id, $templateHeaderId, array $structures, array $branch, array $contents, $user_type, $parentId=0, $templateId=0, $is_leaf_node='n') 
    {
        if($user_type == 't') {
            $route_view_content = 'teacher.course.view_content';
            $route_add_structure = 'teacher.course.content_structure';
            $route_change_structure_status = 'teacher.course.structure_change_status';
            $route_delete_structure = 'teacher.course.delete_structure';
            $route_add_content = 'teacher.course.content_data';
            $route_change_content_status = 'teacher.course.content_change_status';
            $route_copy_content = 'teacher.course.copy_content';
            $route_exam_edit = 'teacher.course_contain_exam_setup.edit';
            $route_poll_edit = 'teacher.poll.update';
            $route_delete_content = 'course.delete_content';
        } 
        else if($user_type == 's') {
            $route_view_content = 'student.course.view_content';
        }
        else {
            $route_view_content = 'course.view_content';
            $route_add_structure = 'course.content_structure';
            $route_change_structure_status = 'course.structure_change_status';
            $route_delete_structure = 'course.delete_structure';
            $route_add_content = 'course.content_data';
            $route_change_content_status = 'course.content_change_status';
            $route_copy_content = 'course.copy_content';
            $route_exam_edit = 'course_contain_exam_setup.edit';
            $route_poll_edit = 'poll.update';
            $route_delete_content = 'course.delete_content';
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
                    if($content['course_structure_id'] == $parentId)
                    {
                        if($content['code'] =='quiz' || $content['code'] == 'assignment') {
                            $content_route = "#";
                        } else {
                            $content_route = ($content['code']=='link') ? $content['media_content'] : route($route_view_content,[$course_id,$content['course_structure_content_session_id']]);
                        }
                        CourseStructureHelper::$html .= '<div class="card accordion-item border">
                                                            <div class="accordion-header d-flex align-items-center text-truncate">
                                                                <i class="ti ti-grip-vertical ti-sm ms-3"></i>
                                                                <div class="form-check ms-2">
                                                                    <input class="form-check-input content-checkbox" type="checkbox" name="multi_content_id[]" value="'.$content['course_structure_content_session_id'].'" id="content_checkbox_'.$content['course_structure_content_session_id'].'">
                                                                </div>
                                                                <a class="accordion-button px-2 collapsed text-primary" href="'.$content_route.'">
                                                                <i class="ti ti-'.$content['icon'].' ti-sm me-1"></i>
                                                                '.$content['media_title'].'
                                                                </a>';
                                                                if($content['code'] =='quiz' || $content['code'] == 'assignment') {
                                                                    $exam_status = getexaminationStateForTeacher($content['media_content']);
                                                                    if($exam_status && !empty($exam_status)){
                                                                    if($exam_status[0]->is_active == 'n'){
                                                                        CourseStructureHelper::$html .= ' <a href="'.route("teacher.examination.student_summary",$exam_status[0]->examination_id).'">
                                                                        <button type="button" class="btn-sm me-1 btn btn-warning waves-effect waves-light">Resume</button></a>';
                                                                    }
                                                                    else if($exam_status[0]->is_active == 'p'){
                                                                        CourseStructureHelper::$html .= ' <a href="'.route("teacher.examination.student_summary",$exam_status[0]->examination_id).'"><button type="button" class="btn-sm me-1 btn btn-primary  waves-effect waves-light">Check Now</button></a>';
                                                                    }
                                                                    else{ 
                                                                        CourseStructureHelper::$html .= ' <a href="'.route("teacher.examination.student_summary",$exam_status[0]->examination_id).'">
                                                                        <button type="button" class="btn-sm me-1 btn btn-info waves-effect waves-light">View Result</button></a>';
                                                                    }
                                                                    }
                                                                }
                                                                if($content['is_active']=='y') {
                                                                    CourseStructureHelper::$html .= '<button type="button" class="btn btn-label-success waves-effect btn-sm me-1 change-status" data-id="'.$content['course_structure_content_session_id'].'" data-action="'.route('teacher.course.content_change_status').'" data-inverse-status="n" data-parent-structure="'.$parentId.'" data-parent-template-id="'.$templateId.'"><i class="ti ti-check"></i></button>';
                                                                } else {
                                                                    CourseStructureHelper::$html .= '<button type="button" class="btn btn-label-danger waves-effect btn-sm me-1 change-status" data-id="'.$content['course_structure_content_session_id'].'" data-action="'.route('teacher.course.content_change_status').'" data-inverse-status="y" data-parent-structure="'.$parentId.'" data-parent-template-id="'.$templateId.'"><i class="ti ti-ban"></i></button>';
                                                                }
                                                                CourseStructureHelper::$html .= '<div class="d-inline-block me-3">
                                                                        <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots"></i></a>
                                                                        <div class="dropdown-menu dropdown-menu-end m-0">';
                                                                        CourseStructureHelper::$html .=  '<form class="form-copy" id="form_copy_'.$content['course_structure_content_session_id'].'" action="'.route($route_copy_content).'" method="post">
                                                                        <input type="hidden" name="content_id[]" value="'.$content['course_structure_content_session_id'].'"/>
                                                                        '.csrf_field().'
                                                                        <button type="submit" class="dropdown-item">Copy to</button>
                                                                        </form>
                                                                        <div class="dropdown-divider"></div>';
                                                                        if($content['code'] =='quiz' || $content['code'] == 'assignment'){
                                                                            $edit_url = route($route_exam_edit,[$content['media_content'], $course_id, $parentId]);
                                                                            CourseStructureHelper::$html .=  '<a href="'.$edit_url.'" 
                                                                                class="dropdown-item" 
                                                                                >
                                                                                Edit
                                                                            </a>
                                                                            <div class="dropdown-divider"></div>';
                                                                            // if($exam_status->exam_scheduled_status != 'expired')
                                                                            //   {
                                                                            //       $edit_url = route("course_contain_exam_setup.edit",[$content->media_content, $id, $course_structure_id]);
                                                                            //       $html .=  '<a href="'.$edit_url.'" class="dropdown-item">Edit</a>';
                                                                            //       $html .=  '<div class="dropdown-divider"></div>';
                                                                            //       $html .=  '<form class="form-delete" id="form_delete_'.$content->course_structure_content_session_id.'" data-title="'.$media_type->name.'" data-template-id="'.$template->course_template_id.'" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'" data-course-structure="'.$course_structure_id.'" data-type="'.$content->code.'" action="'.route("course.delete_content",[$id,$content->course_structure_content_session_id]).'" method="post">
                                                                            //                   '.csrf_field().'
                                                                            //                   <button type="submit" class="dropdown-item text-danger">Delete</button>
                                                                            //                 </form>';
                                                                            //   }
                                                                            //  else {
                                                                            //       // $html .=  '<a href="javascript:void(0);" class="form-open dropdown-item" data-action="'.route('course.content_data',[$id,$course_structure_id,$content->course_structure_content_session_id]).'" data-template-id="'.$template->course_template_id.'" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'" data-course-structure="'.$course_structure_id.'" data-type="'.$content->code.'">Edit</a>';
                                                                            //       // $html .=  '<div class="dropdown-divider"></div>';
                                                                            //       $html .=  '<form class="form-delete" id="form_delete_'.$content->course_structure_content_session_id.'" data-title="'.$media_type->name.'" data-template-id="'.$template->course_template_id.'" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'" data-course-structure="'.$course_structure_id.'" data-type="'.$content->code.'" action="'.route("course.delete_content",[$id,$content->course_structure_content_session_id]).'" method="post">
                                                                            //                   '.csrf_field().'
                                                                            //                   <button type="submit" class="dropdown-item text-danger">Delete</button>
                                                                            //                 </form>';
                                                                            //   }
                                                    
                                                                            //   $html .= '</div>';
                                                                            //   $html .= '</div>';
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
                                                                        </form>';
                                                            CourseStructureHelper::$html .= '</div></div>';
                        CourseStructureHelper::$html .= '</div></div>';
                    }
                }
                CourseStructureHelper::$html .= '</div>';
            }
            if (isset($branch[$parentId])) {
                CourseStructureHelper::$html .= '<div class="accordion">';
                foreach ($branch[$parentId] as $keyBranch => $itemBranch) {
                    CourseStructureHelper::$html .= '<div class="card accordion-item border">
                                                        <div class="accordion-header d-flex align-items-center flex-grow-1 text-truncate">
                                                            <i class="ti ti-grip-vertical ti-sm ms-3"></i>
                                                            <button 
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
                                                            if(!empty($itemBranch['child_template_id'])) {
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
                                                            } else {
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
                                                            if($itemBranch['is_active']=='y')
                                                            {
                                                                CourseStructureHelper::$html .= '<button type="button" class="btn btn-label-success waves-effect btn-sm me-1 change-status" data-id="'.$itemBranch['course_structure_id'].'" data-action="'.route($route_change_structure_status).'" data-inverse-status="n" data-parent-structure="'.$itemBranch['parent_course_structure_id'].'" data-parent-template-id="'.$itemBranch['course_template_id'].'"><i class="ti ti-check"></i></button>';
                                                            }
                                                            else
                                                            {
                                                                CourseStructureHelper::$html .= '<button type="button" class="btn btn-label-danger waves-effect btn-sm me-1 change-status" data-id="'.$itemBranch['course_structure_id'].'" data-action="'.route($route_change_structure_status).'" data-inverse-status="y" data-parent-structure="'.$itemBranch['parent_course_structure_id'].'" data-parent-template-id="'.$itemBranch['course_template_id'].'"><i class="ti ti-ban"></i></button>';
                                                            }
                                                            CourseStructureHelper::$html .= '<div class="d-inline-block me-3">
                                                            <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots"></i></a>
                                                            <div class="dropdown-menu dropdown-menu-end m-0">
                                                                <a href="javascript:void(0);" 
                                                                class="form-open dropdown-item" 
                                                                data-action="'.route('teacher.course.content_structure',[$itemBranch['course_id'],$itemBranch['course_structure_id']]).'"
                                                                data-template-id="'.$itemBranch['course_template_id'].'" 
                                                                data-parent-structure="'.$itemBranch['parent_course_structure_id'].'" 
                                                                data-parent-template-id="'.$itemBranch['parent_course_template_id'].'"
                                                                data-course-structure="'.$itemBranch['course_structure_id'].'"
                                                                data-type=""
                                                                data-title="'.__('adminstaticword.Edit').' '.$itemBranch['template_name'].'">
                                                                Edit
                                                                </a>
                                                                <div class="dropdown-divider"></div>
                                                                <form class="form-delete submit-no-disable" id="form_delete_'.$itemBranch['course_structure_id'].'" data-title="'.$itemBranch['title'].'" data-template-id="'.$itemBranch['course_template_id'].'" data-parent-structure="'.$itemBranch['parent_course_structure_id'].'" data-parent-template-id="'.$itemBranch['parent_course_template_id'].'" data-course-structure="'.$itemBranch['course_structure_id'].'" action="'.route("teacher.course.delete_structure",[$itemBranch['course_id'],$itemBranch['course_structure_id']]).'" method="post">
                                                                '.csrf_field().'
                                                                <button type="submit" class="dropdown-item text-danger">Delete</button>
                                                            </form>
                                                            </div>
                                                            </div>';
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
                                                                    <i class="ti ti-grip-vertical ti-sm ms-3"></i>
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

    public static function get_structure_tree_api($templates, $structures, $contents, $structureId=0, $templateId=0) 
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
                            if($content->course_structure_id == $structure->course_structure_id)
                            {
                                $courseContent[] = array(
                                    'contentId' => $content->course_structure_content_session_id,
                                    'contentName' => $content->media_title,
									"contentType" => $content->code,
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
                        'labels' => CourseStructureHelper::get_structure_tree_api($templates, $structures, $contents, $structure->course_structure_id, $structure->course_template_id)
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
        return 'https://www.youtube.com/embed/' . $youtube_id ;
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

    
}
