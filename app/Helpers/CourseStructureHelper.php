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
                                                        <div class="accordion-header d-flex align-items-center flex-grow-1 text-truncate me-5">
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
