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

    public static function get_structure_hierarchy($templateheaderId, array $structures, array $branch, $parentId=0, $templateId=0) 
    {
        $parent_template = CourseTemplateModel::where('course_template_header_id', '=' ,$templateheaderId)
                                            ->where('parent_course_template_id', '=' ,$templateId)->first();
        if($parent_template) {
        $child_template = CourseTemplateModel::where('course_template_header_id', '=' ,$templateheaderId)
                                            ->where('parent_course_template_id', '=' ,$parent_template->course_template_id)->first();
        }
        if (empty($branch)) {
            $branch = array();

            foreach ($structures as $structure) {
                $branch[$structure["parent_course_structure_id"]][$structure["course_structure_id"]] = $structure;
            }
        }

        if (isset($branch[$parentId])) {
            foreach ($branch[$parentId] as $keyBranch => $itemBranch) {
            CourseStructureHelper::$html .= '<div class="card accordion-item border">
                        <h2 class="accordion-header d-flex align-items-center">
                            <i class="ti ti-grip-vertical ti-sm ms-3"></i>
                            <button
                            type="button"
                            class="accordion-button px-2 radio-course-structure collapsed"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapse'.$itemBranch['course_structure_id'].'"
                            aria-expanded="true" 
                            data-id="courseStructure'.$itemBranch['course_structure_id'].'"
                            data-course-id="'.$itemBranch['course_id'].'"
                            data-template-id="'.$itemBranch['course_template_id'].'" 
                            data-struct-id="'.$itemBranch['course_structure_id'].'" 
                            data-structure-name="'.$itemBranch['title'].'">
                            '.$itemBranch['title'].'
                            </button>';
            if(!empty($child_template->course_template_id))
            {
                CourseStructureHelper::$html .= '<button
                            type="button"
                            class="btn btn-label-primary btn-sm me-1 form-open w-20"
                            data-action="'.route('course.content_structure',$itemBranch['course_id']).'"
                            data-template-id="'.$child_template->course_template_id.'" 
                            data-parent-structure="'.$itemBranch['course_structure_id'].'" 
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
                CourseStructureHelper::$html .= '<button type="button"
                            class="btn btn-label-primary btn-sm me-1 form-open"
                            data-action="'.route('course.content_data',[$itemBranch['course_id'],$itemBranch['course_structure_id']]).'"
                            data-template-id="'.$parent_template->course_template_id.'" 
                            data-parent-structure="'.$itemBranch['course_structure_id'].'" 
                            data-parent-template-id="'.$parent_template->course_template_id.'"
                            data-course-structure="'.$itemBranch['course_structure_id'].'"
                            data-type="all"
                            data-title="'.__('adminstaticword.New').' '.__('adminstaticword.Content').'">
                            <i class="ti ti-plus me-1"></i>
                            '.__('adminstaticword.Content').'
                        </button>';
            }
            if($itemBranch['is_active']=='y')
            {
                CourseStructureHelper::$html .= '<button type="button" class="btn btn-label-success waves-effect btn-sm me-1 change-status" data-id="'.$itemBranch['course_structure_id'].'" data-action="'.route('course.structure_change_status').'" data-inverse-status="n" data-parent-structure="'.$itemBranch['course_structure_id'].'" data-parent-template-id="'.$parent_template->course_template_id.'"><i class="ti ti-check"></i></button>';
            }
            else
            {
                CourseStructureHelper::$html .= '<button type="button" class="btn btn-label-danger waves-effect btn-sm me-1 change-status" data-id="'.$itemBranch['course_structure_id'].'" data-action="'.route('course.structure_change_status').'" data-inverse-status="y" data-parent-structure="'.$itemBranch['course_structure_id'].'" data-parent-template-id="'.$parent_template->course_template_id.'"><i class="ti ti-ban"></i></button>';
            }
            CourseStructureHelper::$html .= '<div class="d-inline-block me-3">
                        <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="javascript:void(0);" 
                            class="form-open dropdown-item" 
                            data-action="'.route('course.content_structure',[$itemBranch['course_id'],$itemBranch['course_structure_id']]).'"
                            data-template-id="'.$parent_template->course_template_id.'" 
                            data-parent-structure="'.$itemBranch['parent_course_structure_id'].'" 
                            data-parent-template-id="'.$itemBranch['parent_course_template_id'].'"
                            data-course-structure="'.$itemBranch['course_structure_id'].'"
                            data-type=""
                            data-title="'.__('adminstaticword.Edit').' '.$parent_template->name.'">
                            Edit
                            </a>
                            <div class="dropdown-divider"></div>
                            <form class="form-delete" id="form_delete_'.$itemBranch['course_structure_id'].'" data-title="'.$itemBranch['title'].'" data-template-id="'.$parent_template->course_template_id.'" data-parent-structure="'.$itemBranch['parent_course_structure_id'].'" data-parent-template-id="'.$itemBranch['parent_course_template_id'].'" data-course-structure="'.$itemBranch['course_structure_id'].'" action="'.route("course.delete_structure",[$itemBranch['course_id'],$itemBranch['course_structure_id']]).'" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                            </form>
                        </div>
                        </div>';
            CourseStructureHelper::$html .= '</h2>
                                <div id="collapse'.$itemBranch['course_structure_id'].'" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    <div class="accordion mt-3 '.(empty($child_template->course_template_id) ? 'accordion-without-arrow' : '') .'" id="courseStructure'.$itemBranch['course_structure_id'].'"></div>';
                                    CourseStructureHelper::get_structure_hierarchy($templateheaderId, $structures, $branch, $itemBranch["course_structure_id"], $itemBranch['course_template_id']);
            CourseStructureHelper::$html .= '</div>
                            </div>
                        </div>';
            }
        }
        return CourseStructureHelper::$html;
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
