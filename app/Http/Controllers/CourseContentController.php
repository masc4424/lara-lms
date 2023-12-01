<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use Validator;
use DB;

use App\Course;
use App\CourseTemplateModel;
use App\CourseStructureContentSessionModel;
use App\CourseContentModel;
use App\MediaTypeModel;
use App\CourseStructureModel;

class CourseContentController extends Controller
{
  public function content(Request $request, $id)
  {
    if ($request->ajax()) {
      $course = Course::find($id);
      $course_template_id = $request->input('template_id');
      $course_structure_id = $request->input('struct_id');

      $template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)
                                     ->where('course_template_id', '=' ,$course_template_id)->first();

      $parent_template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)->where('parent_course_template_id', '=' ,$course_template_id)->first();

      if($template && $template->is_leaf_node == 'y')
      {
        $contents = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                                                      ->where('course_structure_id', '=' ,$course_structure_id)
                                                      ->where('term_id', '=', 1)->get(
                                                        [
                                                          'adm_tran_course_structure_content_session.*',
                                                          'adm_tran_course_content.media_type_id',
                                                          'adm_tran_course_content.media_title',
                                                          'adm_tran_course_content.media_content',
                                                          'adm_tran_course_content.media_path',
                                                          'adm_mst_media_type.code'
                                                        ]);
        $html  = '';
        foreach ($contents as $key => $content) 
        {
          $media_type = MediaTypeModel::where('media_type_id', '=', $content->media_type_id)->first();
          $content_route = (in_array($content->code,['link'])) ? $content->media_content : route('course.view_content',[$id,$content->course_structure_content_session_id]);
          $html .= '<div class="card accordion-item border">
                        <h2 class="accordion-header d-flex align-items-center">
                          <i class="ti ti-grip-vertical ti-sm ms-3"></i>
                          <a class="accordion-button px-2 collapsed text-primary" href="'.$content_route.'" target="_blank">
                          <i class="ti ti-'.$content->icon.' ti-sm me-1"></i>
                          '.$content->media_title.'
                          </a>';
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
                        <div class="dropdown-menu dropdown-menu-end m-0">
                          <a href="javascript:void(0);" 
                            class="form-open dropdown-item" 
                            data-action="'.route('course.content_data',[$id,$course_structure_id,$content->course_structure_content_session_id]).'"
                            data-template-id="'.$template->course_template_id.'" 
                            data-parent-structure="'.$course_structure_id.'" 
                            data-parent-template-id="'.$template->course_template_id.'"
                            data-course-structure="'.$course_structure_id.'"
                            data-type="'.$content->code.'"
                            data-title="'.__('adminstaticword.Edit').' '.$media_type->name.'">
                            Edit
                          </a>
                          <div class="dropdown-divider"></div>
                          <form class="form-delete" id="form_delete_'.$content->course_structure_content_session_id.'" data-title="'.$media_type->name.'" data-template-id="'.$template->course_template_id.'" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'" data-course-structure="'.$course_structure_id.'" data-type="'.$content->code.'" action="'.route("course.delete_content",[$id,$content->course_structure_content_session_id]).'" method="post">
                          '.csrf_field().'
                          <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>
                        </div>
                      </div>';
            $html .= '</h2>
            </div>';
          }
      }
      else
      {
        $child_template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)
                                             ->where('parent_course_template_id', '=' ,$parent_template->course_template_id)->first();
        $html = '';
        $structures = CourseStructureModel::join('adm_tran_course_template', 'adm_tran_course_structure.course_template_id', '=', 'adm_tran_course_template.course_template_id')->where('course_id', '=' ,$course->id)->where('parent_course_structure_id', '=' , $course_structure_id)->get('adm_tran_course_structure.*');
        foreach ($structures as $key => $structure) {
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
                        </button>';
          if(!empty($child_template->course_template_id))
          {
            $html .= '<button
                            type="button"
                            class="btn btn-label-primary btn-sm me-1 form-open w-20"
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
          $html .= '<div class="d-inline-block me-3">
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
      $this->data['tab_content'] = view(view_admin.'.course.tabs.contents', $this->data)->render();
      return view(view_admin.'.course.form', $this->data);
    }
  }

  protected function get_structure_tree($templateHeaderId, array $structures, array $branch, array $contents, $structure_hierarchy, $cid, $parentId=0, $templateId=0) 
  {
    $template = CourseTemplateModel::where('course_template_header_id', '=' ,$templateHeaderId)
                                   ->where('course_template_id', '=' ,$templateId)->first();
    if (empty($branch)) {
        $branch = array();

        foreach ($structures as $structure) {
            $branch[$structure["parent_course_structure_id"]][$structure["course_structure_id"]] = $structure;
        }
    }
    if (isset($branch[$parentId])) {
        $this->html .= '<ul>';
        foreach ($branch[$parentId] as $keyBranch => $itemBranch) {
          $activeClass = in_array($itemBranch["course_structure_id"],$structure_hierarchy) ? 'class="jstree-open"' : '';
          $this->html .= '<li '.$activeClass.' data-jstree=\'{"icon" : "ti ti-folder"}\'>'.$itemBranch['title'];
          if($itemBranch["is_leaf_node"]=='y')
          {
            $this->html .= '<ul>';
            foreach($contents as $content) {
              if($content['course_structure_id'] == $itemBranch["course_structure_id"])
              {
                $activeContent = ($content['course_structure_content_session_id']==$cid) ? 'class="jtree-active"' : '';
                $this->html .= '<li '.$activeContent.' data-jstree=\'{"icon" : "ti ti-'.$content['icon'].'"}\'><a href="'.route('course.view_content',[$itemBranch["course_id"],$content['course_structure_content_session_id']]).'">'.$content['media_title'].'</a></li>';
              }
            }
            $this->html .= '</ul>';
          }
          $this->get_structure_tree($templateHeaderId,$structures, $branch, $contents, $structure_hierarchy, $cid, $itemBranch["course_structure_id"], $itemBranch['course_template_id']);
          $this->html .= '</li>';
        }
        $this->html .= '</ul>';
    }
    return $this->html;
  }

  protected function get_structure_hierarchy($templateheaderId, array $structures, array $branch, $parentId=0, $templateId=0) 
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
          $this->html .= '<div class="card accordion-item border">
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
            $this->html .= '<button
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
            $this->html .= '<button type="button"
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
            $this->html .= '<button type="button" class="btn btn-label-success waves-effect btn-sm me-1 change-status" data-id="'.$itemBranch['course_structure_id'].'" data-action="'.route('course.structure_change_status').'" data-inverse-status="n" data-parent-structure="'.$itemBranch['course_structure_id'].'" data-parent-template-id="'.$parent_template->course_template_id.'"><i class="ti ti-check"></i></button>';
          }
          else
          {
            $this->html .= '<button type="button" class="btn btn-label-danger waves-effect btn-sm me-1 change-status" data-id="'.$itemBranch['course_structure_id'].'" data-action="'.route('course.structure_change_status').'" data-inverse-status="y" data-parent-structure="'.$itemBranch['course_structure_id'].'" data-parent-template-id="'.$parent_template->course_template_id.'"><i class="ti ti-ban"></i></button>';
          }
          $this->html .= '<div class="d-inline-block me-3">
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
          $this->html .= '</h2>
                            <div id="collapse'.$itemBranch['course_structure_id'].'" class="accordion-collapse collapse">
                              <div class="accordion-body">
                                <div class="accordion mt-3 '.(empty($child_template->course_template_id) ? 'accordion-without-arrow' : '') .'" id="courseStructure'.$itemBranch['course_structure_id'].'"></div>';
          $this->get_structure_hierarchy($templateheaderId, $structures, $branch, $itemBranch["course_structure_id"], $itemBranch['course_template_id']);
          $this->html .= '</div>
                        </div>
                      </div>';
        }
    }
    return $this->html;
  }

  public function content_structure(Request $request, $id, $sid=NULL)
  {
    $this->data['id'] = $id;
    if($sid){
      $this->data['row'] = CourseStructureModel::findOrFail($sid);
    }
    $formHtml = view(view_admin.'.course.tabs.form_structure', $this->data)->render();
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
              $data->save();
              $template = CourseTemplateModel::where('course_template_id', '=' ,$data->course_template_id)->first();
              DB::commit();
              $status_change = ['module'=> $template->name,'title'=>$data->title];
              return response()->json(['success' => ($data->status == '1') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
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
    if($request->type=='all') {
      $this->data['media_types'] = MediaTypeModel::where('is_active', '=', 'y')->get();
    } else {


      $this->data['media_types'] = MediaTypeModel::where('code', '=', $request->type)->first();

      
    }
    $formHtml = view(view_admin.'.course.tabs.form_content', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('coursestructure.store_content',$id)]);
  }

  public function view_content(Request $request, $id, $cid)
  {
    if(!(Gate::check('All Permission') || Gate::check('course.structure')))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }

    $course_structure_content_session = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                          ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                          ->where('course_structure_content_session_id', '=' ,$cid)
                          ->first(['course_structure_content_session_id','course_structure_id','media_title','media_content','media_path','code','icon']);
    $structure = CourseStructureModel::find($course_structure_content_session->course_structure_id);
    $parent_course_structure_id = $structure->parent_course_structure_id;
    $structure_hierarchy[] = $structure->course_structure_id;
    while($parent_course_structure_id>0) {
      $temp_structure = CourseStructureModel::find($parent_course_structure_id);
      $parent_course_structure_id = $temp_structure->parent_course_structure_id;
      $structure_hierarchy[] = $temp_structure->course_structure_id;
    }
    //dd(array_reverse($structure_hierarchy));    
    $this->data['row'] = Course::find($id);
    $this->data['title'] = __('adminstaticword.Contents');
    $this->data['course'] = Course::find($structure->course_id);
    //$this->data['breadcrumbs'] = array_reverse($structure_hierarchy);
    $this->data['course_structure_content_session'] = $course_structure_content_session;
    $this->data['custom_js'] = 'course_contents1.js';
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
    $contents = CourseStructureContentSessionModel::join('adm_tran_course_structure', 'adm_tran_course_structure_content_session.course_structure_id', '=', 'adm_tran_course_structure.course_structure_id')
                                                  ->join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                                                  ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                                                  ->where('adm_tran_course_structure.course_id', '=' ,$id)
                                                  ->where('term_id', '=', 1)->get(
                                                    [
                                                      'adm_tran_course_structure_content_session.course_structure_content_session_id',
                                                      'adm_tran_course_structure_content_session.course_structure_id',
                                                      'adm_tran_course_content.media_type_id',
                                                      'adm_tran_course_content.media_title',
                                                      'adm_mst_media_type.icon'
                                                    ]);

      $this->html = '';
      $this->data['structure_hierarchy'] = $this->get_structure_tree($this->data['row']->course_template_header_id, $structures->toArray(), array(), $contents->toArray(), $structure_hierarchy, $cid);
      $this->data['tab_content'] = view(view_admin.'.course.tabs.view_content', $this->data)->render();
    return view(view_admin.'.course.form', $this->data);
  }

  public function delete_content(Request $request, $id, $cid)
  {
    if($request->ajax()) 
    {
      DB::beginTransaction();
			try {
					$data = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                                                    ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                                                    ->where('course_structure_content_session_id', '=' ,$cid)
                                                    ->first(['course_structure_content_session_id','adm_tran_course_content.course_content_id','media_title','media_path']);
          $content_data = DB::table('adm_tran_course_content')->where('course_content_id', $data->course_content_id);
          // Remove if file exist
          $media_path = $data->media_path;
          if(!empty($media_path)){
            if(file_exists(AWS_PATH.'/'.$media_path)){
                unlink(AWS_PATH.'/'.$media_path);
            }
          }
					$old_data = $data;
					$data->delete();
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
          DB::beginTransaction();
          try {
              $data = CourseStructureContentSessionModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              $content = CourseContentModel::where('course_content_id', '=' ,$data->course_content_id)->first();
              DB::commit();
              $status_change = ['module'=> 'Content','title'=> $content->media_title];
              return response()->json(['success' => ($data->status == '1') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }
}
