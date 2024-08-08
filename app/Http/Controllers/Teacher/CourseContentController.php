<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Helpers\CourseStructureHelper;
use Validator;
use Auth;
use DB;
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


class CourseContentController extends Controller
{
  /**
   * Show the form for editing the specified resource.
   * @param  $id
   * @return \Illuminate\Http\Response
  */

  public function content(Request $request, $id)
  {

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
      $structures = CourseStructureModel::join('courses as c', 'c.id', '=', 'adm_tran_course_structure.course_id')
                                        ->join('adm_tran_course_template as ct1', 'adm_tran_course_structure.course_template_id', 'ct1.course_template_id')
                                        ->leftJoin('adm_tran_course_template as ct2','ct2.parent_course_template_id','ct1.course_template_id')
                                        ->leftJoin('users', 'adm_tran_course_structure.created_by', '=', 'users.id') // Assuming you have a users table
                                        ->where('course_id', $course->id)
                                        ->where(function($query) use ($userId) {
                                          $query->where('c.contain_seperation', 'y')
                                                ->orWhere(function($query) use ($userId) {
                                                    $query->where('adm_tran_course_structure.created_by', $userId)
                                                          ->orWhere(function($query) use ($userId) {
                                                              $query->where('adm_tran_course_structure.created_by', '!=', $userId)
                                                                    ->where('users.user_type', 'op');
                                                          });
                                                });
                                        }); // Assuming you have a users table
      if($section_id) {
        $structures = $structures->where('adm_tran_course_structure.section_id',$section_id);
      }
      $structures = $structures->get([
        'adm_tran_course_structure.course_structure_id',
        'adm_tran_course_structure.course_template_id',
        'ct1.parent_course_template_id',
        'ct1.name as template_name',
        'adm_tran_course_structure.course_id',
        'adm_tran_course_structure.parent_course_structure_id',
        'adm_tran_course_structure.title',
        'adm_tran_course_structure.is_active',
        'ct1.is_leaf_node',
        'ct2.course_template_id as child_template_id',
        'ct2.name as child_template_name'
      ]);
      $contents = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
          ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
          ->leftJoin('users', 'adm_tran_course_content.created_by', '=', 'users.id') // Join with users table
          // ->where(function ($query) {
          //     $query->where('adm_tran_course_content.created_by', Auth::user()->id)
          //           ->orWhere(function ($subQuery) {
          //               $subQuery->where('adm_tran_course_content.created_by', '!=', Auth::user()->id)
          //                       ->where('users.user_type', 'op');
          //           });
          // })
          ->get([
              'adm_tran_course_structure_content_session.*',
              'adm_tran_course_content.media_type_id',
              'adm_tran_course_content.media_title',
              'adm_tran_course_content.media_content',
              'adm_tran_course_content.media_path',
              'adm_mst_media_type.name',
              'adm_mst_media_type.code',
              'adm_mst_media_type.icon'
          ]);
      $structure_hierarchy = CourseStructureHelper::get_structure_hierarchy($id, $course->course_template_header_id, $structures->toArray(), array(), $contents->toArray(), 't', $course_structure_id, $course_template_id, $is_leaf_node);
      return \Response::json(['html'=>$structure_hierarchy]);
    } else {
      $course = Course::find($id);
      $sections_list = SectionModel::courseSection($id,Auth::user()->id);
      $parent_id = 0;
      $section_id = NULL;
      if(count($sections_list)>0 && $course->contain_seperation == 'n') {
        $section_id = $sections_list[0]->section_id;
      }
      $this->data['row'] = $course;
      $this->data['sections_list'] = $sections_list;
      $this->data['title'] = __('adminstaticword.Contents');
      $structures = CourseStructureModel::join('courses as c', 'c.id', '=', 'adm_tran_course_structure.course_id')
                                        ->join('adm_tran_course_template as ct1', 'adm_tran_course_structure.course_template_id', 'ct1.course_template_id')
                                        ->leftJoin('adm_tran_course_template as ct2','ct2.parent_course_template_id','ct1.course_template_id')
                                        ->leftJoin('users', 'adm_tran_course_structure.created_by', '=', 'users.id') // Assuming you have a users table
                                        ->where('course_id', $course->id)
                                        ->where(function($query) use ($userId) {
                                          $query->where('c.contain_seperation', 'y')
                                                ->orWhere(function($query) use ($userId) {
                                                    $query->where('adm_tran_course_structure.created_by', $userId)
                                                          ->orWhere(function($query) use ($userId) {
                                                              $query->where('adm_tran_course_structure.created_by', '!=', $userId)
                                                                    ->where('users.user_type', 'op');
                                                          });
                                                });
                                        });
                                        
      if($section_id) {
        $structures = $structures->where('adm_tran_course_structure.section_id',$section_id);
      }
      $structures = $structures->get([
        'adm_tran_course_structure.course_structure_id',
        'adm_tran_course_structure.course_template_id',
        'ct1.parent_course_template_id',
        'ct1.name as template_name',
        'adm_tran_course_structure.course_id',
        'adm_tran_course_structure.parent_course_structure_id',
        'adm_tran_course_structure.title',
        'adm_tran_course_structure.is_active',
        'ct1.is_leaf_node',
        'ct2.course_template_id as child_template_id',
        'ct2.name as child_template_name',
      ]);
      $contents = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
          ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
          ->leftJoin('users', 'adm_tran_course_content.created_by', '=', 'users.id') // Join with users table
          // ->where(function ($query) {
          //     $query->where('adm_tran_course_content.created_by', Auth::user()->id)
          //           ->orWhere(function ($subQuery) {
          //               $subQuery->where('adm_tran_course_content.created_by', '!=', Auth::user()->id)
          //                       ->where('users.user_type', 'op');
          //           });
          // })
          ->get([
              'adm_tran_course_structure_content_session.*',
              'adm_tran_course_content.media_type_id',
              'adm_tran_course_content.media_title',
              'adm_tran_course_content.media_content',
              'adm_tran_course_content.media_path',
              'adm_mst_media_type.name',
              'adm_mst_media_type.code',
              'adm_mst_media_type.icon'
          ]);
      //dd($structures->toArray());
      $this->data['structure_hierarchy'] = CourseStructureHelper::get_structure_hierarchy($id, $course->course_template_header_id, $structures->toArray(), array(), $contents->toArray(), 't', $parent_id);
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
      $this->data['tab_content'] = view(view_teacher.'.course.tabs.contents', $this->data)->render();
      return view(view_teacher.'.course.form', $this->data);
    }
  }

  public function content_structure(Request $request, $id, $sid=NULL)
  {
    $this->data['id'] = $id;
    if($sid){
      $this->data['row'] = CourseStructureModel::findOrFail($sid);
    }
    $formHtml = view(view_teacher.'.course.tabs.form_structure', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('coursestructure.store')]);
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
      $this->data['media_types'] = MediaTypeModel::where('is_active', '=', 'y')->orderBy('ordering','asc')->get();
    } else {
      $this->data['media_types'] = MediaTypeModel::where('code', '=', $request->type)->first();
    }
    $formHtml = view(view_teacher.'.course.tabs.form_content', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('coursestructure.store_content',$id)]);
  }

  public function view_content(Request $request, $id, $cid)
  {
    $userId = Auth::user()->id;
    $clientId = Auth::user()->client_id;
    $course = Course::find($id);
    $sections_list = SectionModel::courseSection($id,Auth::user()->id);
    $section_ids = [];
    if(count($sections_list)>0 && $course->contain_seperation == 'n') {
      foreach($sections_list as $each_section) {
        $section_ids[] = $each_section->section_id;
      }
    }
    $course_structure_content_session = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                          ->join('adm_tran_course_structure','adm_tran_course_structure.course_structure_id', '=','adm_tran_course_structure_content_session.course_structure_id')
                          ->join('courses','courses.id', '=','adm_tran_course_structure.course_id')
                          ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                          ->leftJoin('users', 'adm_tran_course_structure.created_by', '=', 'users.id')
                          ->where('courses.client_id', $clientId)
                          ->where('adm_tran_course_structure.course_id', $id)
                          ->where('course_structure_content_session_id', '=' ,$cid)
                          ->where(function($query) use ($userId) {
                            $query->where('courses.contain_seperation', 'y')
                                  ->orWhere(function($query) use ($userId) {
                                      $query->where('adm_tran_course_structure.created_by', $userId)
                                            ->orWhere(function($query) use ($userId) {
                                                $query->where('adm_tran_course_structure.created_by', '!=', $userId)
                                                      ->where('users.user_type', 'op');
                                            });
                                  });
                          })
                          ->first([
                            'adm_tran_course_structure_content_session.course_structure_content_session_id',
                            'adm_tran_course_structure_content_session.course_structure_id',
                            'media_title',
                            'media_content',
                            'media_path',
                            'adm_mst_media_type.code',
                            'courses.contain_seperation',
                            'adm_tran_course_structure.section_id'
                          ]);
    if(!$course_structure_content_session || ($course_structure_content_session->contain_seperation=='n' && !in_array($course_structure_content_session->section_id, $section_ids)))
    {
      return redirect()->route('admin.index')->withErrors(trans('flash.NoPermission'));
    }
    $structure = CourseStructureModel::find($course_structure_content_session->course_structure_id);
    $parent_course_structure_id = $structure->parent_course_structure_id;
    $structure_hierarchy[] = $structure->course_structure_id;
    while($parent_course_structure_id>0) {
      $temp_structure = CourseStructureModel::find($parent_course_structure_id);
      $parent_course_structure_id = $temp_structure->parent_course_structure_id;
      $structure_hierarchy[] = $temp_structure->course_structure_id;
    }   
    $this->data['row'] = $course;
    $this->data['title'] = __('adminstaticword.Contents');
    $this->data['breadcrumbs'] = array_reverse($structure_hierarchy);
    $this->data['course_structure_content_session'] = $course_structure_content_session;
    $this->data['custom_js'] = 'course_contents1.js';
    $structures = CourseStructureModel::join('courses as c', 'c.id', '=', 'adm_tran_course_structure.course_id')
                                        ->join('adm_tran_course_template', 'adm_tran_course_structure.course_template_id', 'adm_tran_course_template.course_template_id')
                                        ->leftJoin('users', 'adm_tran_course_structure.created_by', '=', 'users.id') // Assuming you have a users table
                                        ->where('course_id', $id)
                                        ->where(function($query) use ($userId) {
                                          $query->where('c.contain_seperation', 'y')
                                                ->orWhere(function($query) use ($userId) {
                                                    $query->where('adm_tran_course_structure.created_by', $userId)
                                                          ->orWhere(function($query) use ($userId) {
                                                              $query->where('adm_tran_course_structure.created_by', '!=', $userId)
                                                                    ->where('users.user_type', 'op');
                                                          });
                                                });
                                        });
                                        
    if($course_structure_content_session->contain_seperation=='n' && $course_structure_content_session->section_id) {
      $structures = $structures->where('adm_tran_course_structure.section_id',$course_structure_content_session->section_id);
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
              ->where('term_id', '=', $this->data['row']->term_id)->get(
                [
                  'adm_tran_course_structure_content_session.course_structure_content_session_id',
                  'adm_tran_course_structure_content_session.course_structure_id',
                  'adm_tran_course_content.media_type_id',
                  'adm_tran_course_content.media_title',
                  'adm_mst_media_type.icon'
                ]);
    $this->data['structure_hierarchy'] = CourseStructureHelper::get_structure_tree($this->data['row']->course_template_header_id, $structures->toArray(), array(), $contents->toArray(), $structure_hierarchy, $cid, 't');
    if($course_structure_content_session->code == 'poll')
    {
      $this->data['total_students_by_course'] = CourseStudentModel::where('client_id',$clientId)->where('course_id',$id)->count();
      $pollSettings = PollSettingsModel::where('poll_settings_id',$course_structure_content_session->media_content)->first();
      $this->data['pollQuestions'] = PollContentModel::getPollVoting($course_structure_content_session->media_content,$userId);
      //dd($this->data['pollQuestions']);
      $this->data['pollTotalQuestions'] = count($this->data['pollQuestions']);
      $this->data['custom_js'] = 'poll_response.js';
      $this->data['tab_content'] = view(view_teacher.'.course.tabs.view_poll', $this->data)->render();
    }
    else
    {
      $this->data['custom_js'] = 'course_contents1.js';
      $this->data['tab_content'] = view(view_teacher.'.course.tabs.view_content', $this->data)->render();
    }
    return view(view_teacher.'.course.form', $this->data);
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
                                      ->leftJoin('users', 'adm_tran_course_structure.created_by', '=', 'users.id')
                                      ->where('course_id', '=' ,$id)
                                      ->where(function ($query) {
                                        $query->where('adm_tran_course_structure.created_by', Auth::user()->id)
                                              ->orWhere(function ($subQuery) {
                                                  $subQuery->where('adm_tran_course_structure.created_by', '!=', Auth::user()->id)
                                                          ->where('users.user_type', 'op');
                                              });
                                        });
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
        $temp_copy_content = DB::table('adm_trn_temp_copy_content')->where('user_id',Auth::User()->id);
        if($temp_copy_content->exists()) {
          DB::table('adm_trn_temp_copy_content')->where('user_id',Auth::User()->id)->delete();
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
        DB::table('adm_trn_temp_copy_content')->insert($input_data);
        DB::commit();
        if($request->ajax()) {
          return \Response::json(['success'=> true, 'redirect_url' => route('teacher.course.copy_content')]);
        } else {
          return redirect()->route('teacher.course.copy_content');
        }
      } catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
    } else {
      $this->data['contents'] = DB::table('adm_tran_course_structure_content_session as cscs')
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
      $this->data['title'] = 'Copy Content';
      $this->data['action'] = 'copy';
      return view(view_teacher.'.course.copy_move_content', $this->data);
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
        $temp_course_structure_content_session_id = DB::table('adm_tran_course_structure_content_session AS cscs')
                                                            ->join('adm_trn_temp_copy_content as temp_cc', 'temp_cc.course_structure_content_session_id', '=', 'cscs.course_structure_content_session_id')
                                                            ->where('temp_cc.user_id', Auth::user()->id)
                                                            ->where('temp_cc.action', 'm')
                                                            ->pluck('cscs.course_structure_content_session_id');
        if(!empty($temp_course_structure_content_session_id)) {
          CourseStructureContentSessionModel::whereIn('course_structure_content_session_id', $temp_course_structure_content_session_id)->delete();
        }
        $temp_copy_content = DB::table('adm_trn_temp_copy_content')->where('user_id',Auth::User()->id);
        if($temp_copy_content->exists()) {
          DB::table('adm_trn_temp_copy_content')->where('user_id',Auth::User()->id)->delete();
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
        DB::table('adm_trn_temp_copy_content')->insert($input_data);
        DB::commit();
        if($request->ajax()) {
          return \Response::json(['success'=> true, 'redirect_url' => route('teacher.course.move_content')]);
        } else {
          return redirect()->route('teacher.course.move_content');
        }
      } catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
    } else {
      $this->data['contents'] = DB::table('adm_tran_course_structure_content_session as cscs')
                                  ->join('adm_trn_temp_copy_content as cpy_con','cpy_con.course_structure_content_session_id','cscs.course_structure_content_session_id')
                                  ->join('adm_tran_course_content as cc', 'cscs.course_content_id', '=', 'cc.course_content_id')
                                  ->where('cpy_con.user_id',Auth::User()->id)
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
      return view(view_teacher.'.course.copy_move_content', $this->data);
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
            $course = DB::table('adm_tran_course_structure as cs')->join('courses as c','c.id','cs.course_id')->where('cs.course_structure_id',$course_structure_id)->first('c.*');
            $contents = DB::table('adm_tran_course_structure_content_session as cscs')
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
                            ".$course->term_id.",
                            'n' as is_active,
                            '1' as is_recent,
                            ".Auth::user()->id." AS created_by
                          FROM
                            adm_tran_course_structure_content_session AS cscs
                          JOIN adm_trn_temp_copy_content AS temp_cc ON temp_cc.course_structure_content_session_id = cscs.course_structure_content_session_id
                          WHERE temp_cc.user_id = ".Auth::user()->id);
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
            $contents = DB::table('adm_tran_course_structure_content_session as cscs')
                                ->join('adm_trn_temp_copy_content as cpy_con','cpy_con.course_structure_content_session_id','cscs.course_structure_content_session_id')
                                ->join('adm_tran_course_content as cc', 'cscs.course_content_id', '=', 'cc.course_content_id')
                                ->selectRaw("GROUP_CONCAT(cc.media_title SEPARATOR  ',') as media_title")
                                ->first();
            CourseStructureContentSessionModel::where('created_by', Auth::User()->id)->where('course_structure_id', $course_structure_id)->where('is_recent','1')->delete();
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
          DB::beginTransaction();
          try {
              $data = CourseStructureContentSessionModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              $content = CourseContentModel::where('course_content_id', '=' ,$data->course_content_id)->first();
              DB::commit();
              $status_change = ['module'=> 'Content','title'=> $content->media_title];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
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
              $template = CourseTemplateModel::where('course_template_id', '=' ,$data->course_template_id)->first();
              DB::commit();
              $status_change = ['module'=> $template->name,'title'=>$data->title];
              //return response()->json(['success' => ($data->status == '1') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
              if($data->is_active == 'y')
              {
                return response()->json(['success' => trans('flash.StatusActive', $status_change)]);
              }
              else
              {
                return response()->json(['success' => trans('flash.StatusInactive', $status_change)]);
              }
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }
       
}
