<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

use Auth;
use Session;
use DB;

use App\Course;
use App\CourseTemplateHeaderModel;
use App\CourseTemplateModel;
use App\CourseStructureModel;
use App\CourseContentModel;
use App\SessionModel;
use App\CourseStructureContentSessionModel;
use App\MediaTypeModel;
use App\Models\ActivityLog;
use App\Models\CourseStructureCoMapping;
use App\Models\CourseContentImageModel;
use App\Helpers\ImageHelper;

class CourseStructureController extends Controller
{
  public function view($type,$id)
  {

    if(!(Gate::check('All Permission') || Gate::check('course.structure')))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }

    $course = Course::find($id);
    $templates = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)->orderBy("parent_course_template_id")->get();

    $media_types = MediaTypeModel::where('is_active', '=', 'y')->get();
    $current_session = 1; //Session::get('current_session');
    $sessions = SessionModel::where('start_from', '<', today()->format('Y-m-d'))->where('end_at', '>', today()->format('Y-m-d'))->where('is_active', '=', 'y')->get(['session_id','name']);    
    return view('admin.course_structure.'.$type.'.index',compact('course','templates', 'media_types','sessions','current_session'));
  }

  public function show(Request $request)
  {
    $course_id = $request->input('id');
    $parent_course_structure_id = $request->input('struct_id');
    $column_list = ["1" => 'title'];
    $order = ['column'=>1, 'dir'=>'asc'];
    $orderColumn = $column_list[$order['column']];
    $records = array();
    $records["data"] = array();
    $structures = CourseStructureModel::join('adm_tran_course_template', 'adm_tran_course_structure.course_template_id', '=', 'adm_tran_course_template.course_template_id')->where('course_id', '=' ,$course_id)->where('parent_course_structure_id', '=' , $parent_course_structure_id);



    $searchvalue = $request->search['value'];
    if($searchvalue) {
      $structures = $structures->where('title', 'like', '%'.$searchvalue.'%');
    }
    // Custom Actions
    $preXhrDt = array();
    $iTotalRecords = $structures->count();
    $iDisplayLength = intval($request->input('length'));
    $iDisplayLength = $iDisplayLength < 0 ? $iTotalRecords : $iDisplayLength; 
    $iDisplayStart = intval($request->input('start'));
    $sEcho = intval($request->input('draw'));

    $end = $iDisplayStart + $iDisplayLength;
    $end = $end > $iTotalRecords ? $iTotalRecords : $end; 

    $preXhrDt['order'] = $request->order[0]['column'];
    $preXhrDt['order_type'] = $request->order[0]['dir'];
    $preXhrDt['start'] = $request->start;
    $preXhrDt['length'] = $request->length;

    $queryString = http_build_query($preXhrDt);
    $structures = $structures
      ->orderBy($orderColumn, $order['dir'])
      ->limit($iDisplayLength)
      ->offset($iDisplayStart)
      ->get();
    $i = $iDisplayStart;
        
    foreach ($structures as $key => $structure) { 
      if($structure->is_leaf_node == 'y') {
        $row = '<label>'.$structure->title.'</label>';
      } else {
        $row = '<label><input type="radio" class="radio-course-structure" name="course_structure'.$parent_course_structure_id.'" id="course_structure'.$structure->course_structure_id.'" data-course-template="'.$structure->course_template_id.'" value="'.$structure->course_structure_id.'"> '.$structure->title.'</label>';
      }
      $edit ='<a class="edit-structure" href="javascript:void(0);" data-structure-id="'.$structure->course_structure_id.'" data-structure-name="'.$structure->title.'" data-parent-structure="'.$structure->parent_course_structure_id.'" data-template-id="'.$structure->course_template_id.'" data-template-name="'.$structure->name.'" data-parent-template-id="'.$structure->parent_course_template_id.'" title="'.__('adminstaticword.Edit').' '.$structure->name.'"><i class="glyphicon glyphicon-pencil"></i></a>';
      $delete ='<a class="delete-structure ml-5" href="javascript:void(0);" data-structure-id="'.$structure->course_structure_id.'" title="'.__('adminstaticword.Delete').' '.$structure->name.'"><i class="glyphicon glyphicon-trash text-red"></i></a>';
                
                
      $records["data"][] = [
        '<div class="form-group d-grid"><div class="radio">'.$row.'<div class="pull-right">'.$edit.$delete.'</div></div></div>',
      ];
    }
    $records["draw"] = $sEcho;
    $records["recordsTotal"] = $iTotalRecords;
    $records["recordsFiltered"] = $iTotalRecords;
    return response()->json($records);
  }

  public function show_grid(Request $request)
  {
    $id = $request->input('id');
    $current_session = 1; //$request->input('current_session');
    Session::put('current_session', $current_session);
    $course = Course::find($id);
    $parent_course_template_id = $request->input('template_id');
    $parent_course_structure_id = $request->input('struct_id');
    $template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)->where('course_template_id', '=' ,$parent_course_template_id)->first();
    $parent_template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)->where('parent_course_template_id', '=' ,$parent_course_template_id)->first();
    if($template && $template->is_leaf_node == 'y')
    {
      $html  = '<div class="row">';
      $html .= '  <div class="col-md-6"><h4><i class="fa fa-hand-o-right" aria-hidden="true"></i> '.__('adminstaticword.Content').'</h4></div>';
      $html .= '  <div class="col-md-6"><button class="btn btn-primary btn-xs pull-right mt-10 add-content" data-template-id="'.$template->course_template_id.'" data-template-name="'.$template->name.'" data-parent-structure="'.$parent_course_structure_id.'" data-parent-template-id="'.$parent_course_template_id.'"><i class="fa fa-plus" aria-hidden="true"></i> Add '.__('adminstaticword.Content').'</button></div>';
      $html .= '</div>';
      $contents = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')->where('course_structure_id', '=' ,$parent_course_structure_id)->where('session_id', '=', $current_session)->get();
      $html .= '<ul class="connected-sortable droppable-area1">';
      foreach ($contents as $key => $content) {
        $content_route = (in_array($content->code,['link','video'])) ? $content->media_content : route('coursestructure.view_content',$content->course_structure_content_session_id);
        $html .= '<li class="draggable-item">
                    <a href="'.$content_route.'" target="_blank"><i class="fa '.$content->icon.'"></i><span class="ml-10">'.$content->media_title.'</span></a>
                    <a href="javascript:void(0);" class="text-red pull-right delete-content" data-id="'.$content->course_structure_content_session_id.'"><i class="fa fa-trash"></i></a>
                    <a href="javascript:void(0);" class="text-blue pull-right mr-10 edit-content" data-id="'.$content->course_structure_content_session_id.'"><i class="fa fa-pencil"></i></a>
                  </li>';
      }
      $html .= '</ul>';
    }
    else
    {
      $html  = '<div class="row">';
      $html .= '  <div class="col-md-6"><h4><i class="fa fa-hand-o-right" aria-hidden="true"></i> '.$parent_template->name.'</h4></div>';
      $html .= '  <div class="col-md-6"><button class="btn btn-primary btn-xs pull-right mt-10 add-structure" data-template-id="'.$parent_template->course_template_id.'" data-template-name="'.$parent_template->name.'" data-parent-structure="'.$parent_course_structure_id.'" data-parent-template-id="'.$parent_course_template_id.'"><i class="fa fa-plus" aria-hidden="true"></i> Add '.$parent_template->name.'</button></div>';
      $html .= '</div>';
      $structures = CourseStructureModel::join('adm_tran_course_template', 'adm_tran_course_structure.course_template_id', '=', 'adm_tran_course_template.course_template_id')->where('course_id', '=' ,$course->id)->where('parent_course_structure_id', '=' , $parent_course_structure_id)->get();
      foreach ($structures as $key => $structure) {
        $html .= '<div class="panel box box-custom">
                    <div class="box-header">
                      <h4 class="box-title"><a data-toggle="collapse" data-parent="#accordion" href="#collapse'.$structure->course_structure_id.'" class="radio-course-structure" data-id="courseStructure'.$structure->course_structure_id.'" data-template="'.$structure->course_template_id.'" data-value="'.$structure->course_structure_id.'" data-structure-name="'.$structure->title.'"><i class="fa fa-folder" aria-hidden="true"></i> '.$structure->title.'</a></h4>
                      <div class="pull-right box-tools t-9">
                        <div class="btn-group">
                          <a href="javascript:void(0);" class="dropdown-toggle color-999" data-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-ellipsis-v fs-19" aria-hidden="true"></i>
                          </a>
                          <ul class="dropdown-menu" role="menu">
                            <li><a href="javascript:void(0);" class="edit-structure" data-template-id="'.$parent_template->course_template_id.'" data-template-name="'.$parent_template->name.'" data-structure-id="'.$structure->course_structure_id.'" data-structure-name="'.$structure->title.'" data-parent-structure="'.$parent_course_structure_id.'" data-parent-template-id="'.$parent_course_template_id.'"><i class="fa fa-pencil text-blue" aria-hidden="true"></i><span class="text-blue">Edit '.$structure->name.'</span></a></li>
                            <li><a href="javascript:void(0);"><i class="fa fa-trash text-red" aria-hidden="true"></i><span class="text-red">Delete '.$structure->name.'</span></a></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div id="collapse'.$structure->course_structure_id.'" class="panel-collapse collapse">
                      <div class="box-body">
                        <div class="course-structure" id="courseStructure'.$structure->course_structure_id.'"></div>
                      </div>
                    </div>
                  </div>';
      }
    }
    
    echo $html;
  }

  public function store(Request $request)
  {
    // if(!(Gate::check('All Permission') || Gate::check('course.structure.create') || Gate::check('course.structure.update')))
    // {
    //   return response()->json(['status'=>0, 'message'=>trans('flash.NoPermission')]);
    // }
    $rule  =  array(
      'title' => 'required',
    );
    $validator = Validator::make($request->all(),$rule);
    if($validator->fails()) {
      return \Response::json(['errors'=>$validator->errors()]);
    } else {
      DB::beginTransaction();
      try {
        $input = $request->all();
        $template = CourseTemplateModel::where('course_template_id', '=' ,$request->course_template_id)->first();
        $course_template_name = $template->name;
        if($input['course_structure_id']) {
          $input['updated_by'] = Auth::user()->id;
          $course_structure_id = $input['course_structure_id'];
          $course_structure = CourseStructureModel::findOrFail($course_structure_id);
          $course_structure->update($input);
          if(isset($input['co_id']) && count($input['co_id'])>0) {
            $this->course_structure_co_mapping($input['co_id'],$course_structure_id);
          }
          ActivityLog::create_activity_log('update', 'Course Structure', $course_structure_id);

          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>$course_template_name]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$request->title])]);
        } else {
          unset($input['course_structure_id']);
          $input['section_id'] = (isset($input['section_id']) && $input['section_id']) ? $input['section_id'] : NULL;
          $input['created_by'] = Auth::user()->id;
          $data = CourseStructureModel::create($input);
          $data->save();
          $insertId = $data->course_structure_id;
          if(isset($input['co_id']) && count($input['co_id'])>0) {
            $this->course_structure_co_mapping($input['co_id'],$insertId);
          }
          ActivityLog::create_activity_log('create', 'Course Structure', $insertId);

          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>$course_template_name]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->title])]);
        }
      }
      catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
    }
  }

  protected function course_structure_co_mapping($co_inputs,$course_structure_id)
  {
    if(CourseStructureCoMapping::where('client_id',Auth::User()->client_id)->where('course_structure_id',$course_structure_id)->exists())
    {
      CourseStructureCoMapping::where('client_id',Auth::User()->client_id)->where('course_structure_id',$course_structure_id)->delete();
    }
    $inputs = [];
    foreach($co_inputs as $co) {
      if($co)
      {
        $inputs[] = [
          'course_structure_id' => $course_structure_id,
          'co_id'               => $co,
          'client_id'           => Auth::User()->client_id,
          'created_by'          => Auth::User()->id
        ];
      }
      
    }
    if($inputs) CourseStructureCoMapping::insert($inputs);
  }

  public function delete(Request $request)
  {
    // if(!(Gate::check('All Permission') || Gate::check('course.templates.delete')))
    // {
    //   return redirect()->back()->withErrors(trans('flash.NoPermission'));
    // }
    Session::flash('success',trans('flash.DeletedSuccessfully'));
    return redirect()->route('coursetemplate.index');
  }

  public function add_content($type, $struct_id)
  {
    $structure = CourseStructureModel::find($struct_id);
    $parent_course_structure_id = $structure->parent_course_structure_id;
    $structure_hierarchy[] = $structure->title;
    while($parent_course_structure_id>0) {
      $temp_structure = CourseStructureModel::find($parent_course_structure_id);
      $parent_course_structure_id = $temp_structure->parent_course_structure_id;
      $structure_hierarchy[] = $temp_structure->title;
    }
    $structure_hierarchy = array_reverse($structure_hierarchy);
    $breadcrumb = implode(' > ',$structure_hierarchy);
    $course = Course::find($structure->course_id);
    if($type=='all')
    {
      $media_types = MediaTypeModel::where('is_active', '=', 'y')->get();
    }
    else
    {
      $media_types = MediaTypeModel::where('code', '=', $type)->first();
    }
    return view('admin.course_structure.cms_content_upsert',compact('type','breadcrumb','structure','course','media_types'));
  }

  public function edit_content($content_session_id)
  {
    $course_structure_content_session = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                          ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                          ->where('course_structure_content_session_id', '=' ,$content_session_id)
                          ->first(['course_structure_content_session_id','course_structure_id','media_title','media_content','media_path','code']);
    $type = $course_structure_content_session->code;
   // dd($course_structure_content_session->toArray());

    $structure = CourseStructureModel::find($course_structure_content_session->course_structure_id);
    $struct_id = $course_structure_content_session->course_structure_id;
    $parent_course_structure_id = $structure->parent_course_structure_id;
    $structure_hierarchy[] = $structure->title;
    while($parent_course_structure_id>0) {
      $temp_structure = CourseStructureModel::find($parent_course_structure_id);
      $parent_course_structure_id = $temp_structure->parent_course_structure_id;
      $structure_hierarchy[] = $temp_structure->title;
    }
    $structure_hierarchy = array_reverse($structure_hierarchy);
    $breadcrumb = implode(' > ',$structure_hierarchy);
    $course = Course::find($structure->course_id);
    $media_types = MediaTypeModel::where('code', '=', $type)->first();
    return view('admin.course_structure.cms_content_upsert',compact('type','breadcrumb','structure','course','media_types','course_structure_content_session'));
  }

  public function view_content($content_session_id)
  {
    // if(!(Gate::check('All Permission') || Gate::check('course.structure')))
    // {
    //   return redirect()->back()->withErrors(trans('flash.NoPermission'));
    // }

    $course_structure_content_session = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                          ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                          ->where('course_structure_content_session_id', '=' ,$content_session_id)
                          ->first(['course_structure_content_session_id','course_structure_id','media_title','media_content','media_path','code']);

    $structure = CourseStructureModel::find($course_structure_content_session->course_structure_id);
    $parent_course_structure_id = $structure->parent_course_structure_id;
    $structure_hierarchy[] = $structure->title;
    while($parent_course_structure_id>0) {
      $temp_structure = CourseStructureModel::find($parent_course_structure_id);
      $parent_course_structure_id = $temp_structure->parent_course_structure_id;
      $structure_hierarchy[] = $temp_structure->title;
    }
    $structure_hierarchy = array_reverse($structure_hierarchy);
    $breadcrumb = implode(' > ',$structure_hierarchy);
    $course = Course::find($structure->course_id);
    return view('admin.course_structure.cms_content_view',compact('course','breadcrumb','course_structure_content_session'));
  }

  // public function store_content(Request $request, $id)
  // {
  //   $course = Course::find($id);
    
  //   $media_type = MediaTypeModel::where('media_type_id', '=', $request->media_type_id)->first();
  //   $media_content = $request->media_content ?? $request->media_content_url ?? null;

  //   if (isset($request->course_structure_content_session_id)) {
  //       $course_structure_content_session = CourseStructureContentSessionModel::findOrFail($request->course_structure_content_session_id);
  //       $course_content = CourseContentModel::findOrFail($course_structure_content_session->course_content_id);
  //       $media_file = $course_content->media_path;

  //       $input_content = [
  //           'media_title' => $request->media_title,
  //           // 'media_content' => $media_content,
  //           'updated_by' => Auth::user()->id
  //       ];
  //       $course_content->update($input_content);

  //       if ($request->file('media_path')) {
  //           $file = $request->file('media_path');
  //           $old_filename = basename($media_file);

  //           if ($media_type->code == 'scorm') {
  //               $subfolder_name = 'SCORM'.rand();
  //               $filename = ImageHelper::extractCourseContent($file, $subfolder_name, $media_file);
                
  //               $scormImporter = new \App\Services\SCORM\CourseContentScormImporter();
  //               $scormData = $scormImporter->import($subfolder_name, $course_structure_content_session->course_content_id);
  //               $input_content['scorm_version'] = $scormData['scormVersion'];
  //               $input_content['organization_id'] = $scormData['organizationId'];
  //               $input_content['launch_url'] = $scormData['launchUrl'];
  //           } else {
  //               $filename = ImageHelper::file_upload($file, 'course_content', $old_filename);
  //           }

  //           $input_content['media_path'] = $filename;

  //           // $update_data = [
  //           //     'media_path' => $filename,
  //           //     'updated_by' => Auth::user()->id
  //           // ];
  //           // CourseContentModel::where('course_content_id', $course_structure_content_session->course_content_id)->update($update_data);
  //       }

  //       $course_content->update($input_content);
  //       CourseStructureContentSessionModel::updateFirstContent($request->course_structure_content_session_id);
  //       ActivityLog::create_activity_log('update', 'Course Content', $course_structure_content_session->course_content_id);

  //       if($course_content->course_content_id){
  //         return response()->json([
  //           'status' => 'true',
  //           'success' => trans('flash.Updated', ['module' => $media_type->name]),
  //           'success_details' => trans('flash.UpdatedSuccessfully', ['title' => $request->media_title])
  //         ]);
  //       }
  //   } else {
  //       $input_content = [
  //           'media_type_id' => $request->media_type_id,
  //           'media_title' => $request->media_title,
  //           'media_content' => $media_content,
  //           'created_by' => Auth::user()->id
  //       ];
  //       $course_content_id = CourseContentModel::insertGetId($input_content);

  //       if ($request->file('media_path')) {
  //           $file = $request->file('media_path');

  //           if ($media_type->code == 'scorm') {
  //               $subfolder_name = 'SCORM'.rand();
  //               $filename = ImageHelper::extractCourseContent($file, $subfolder_name);

  //               // Import SCORM data
  //               $scormImporter = new \App\Services\SCORM\CourseContentScormImporter();
  //               $scormData = $scormImporter->import($subfolder_name, $course_content_id);
  //               // Update course content with SCORM data
  //               $update_data = [
  //                   'media_path' => $filename,
  //                   'scorm_version' => $scormData['scormVersion'],
  //                   'organization_id' => $scormData['organizationId'],
  //                   'launch_url' => $scormData['launchUrl'],
  //                   'updated_by' => Auth::user()->id
  //               ];
  //           } else {
  //               $filename = ImageHelper::file_upload($file, 'course_content');
  //               $update_data = [
  //               'media_path' => $filename,
  //               'updated_by' => Auth::user()->id
  //             ];
  //           }
           
  //           CourseContentModel::where('course_content_id', '=', $course_content_id)->update($update_data);
  //       }

  //       ActivityLog::create_activity_log('create', 'Course Content', $course_content_id);

  //       $input_content_session = [
  //           'course_structure_id' => $request->course_structure_id,
  //           'course_content_id' => $course_content_id,
  //           'term_id' => $course->term_id,
  //           'created_by' => Auth::user()->id
  //       ];
  //       $course_structure_content_session_id = CourseStructureContentSessionModel::insertGetId($input_content_session);
  //       CourseStructureContentSessionModel::updateFirstContent($course_structure_content_session_id);
  //       ActivityLog::create_activity_log('create', 'Course Structure Content Session', $course_structure_content_session_id);

  //       return response()->json([
  //           'status' => 'true',
  //           'success' => trans('flash.Added', ['module' => $media_type->name]),
  //           'success_details' => trans('flash.AddedSuccessfully', ['title' => $request->media_title])
  //       ]);
  //   }
  // }

  public function store_content(Request $request, $id)
  {
      $course = Course::find($id);

      $media_type = MediaTypeModel::where('media_type_id', '=', $request->media_type_id)->first();
      $media_content = $request->media_content ?? $request->media_content_url ?? null;

      if (isset($request->course_structure_content_session_id)) {
          // ============================================================
          // UPDATE BRANCH
          // ============================================================
          $course_structure_content_session = CourseStructureContentSessionModel::findOrFail($request->course_structure_content_session_id);
          $course_content = CourseContentModel::findOrFail($course_structure_content_session->course_content_id);
          $media_file = $course_content->media_path;

          $input_content = [
              'media_title' => $request->media_title,
              'updated_by'  => Auth::user()->id
          ];

          // Only update media_content for Page type
          if ($media_type->code == 'page') {
              $input_content['media_content'] = $media_content;
          }

          $course_content->update($input_content);

          if ($request->file('media_path')) {
              $file = $request->file('media_path');
              $old_filename = basename($media_file);

              if ($media_type->code == 'scorm') {
                  $subfolder_name = 'SCORM' . rand();
                  $filename = ImageHelper::extractCourseContent($file, $subfolder_name, $media_file);

                  $scormImporter = new \App\Services\SCORM\CourseContentScormImporter();
                  $scormData = $scormImporter->import($subfolder_name, $course_structure_content_session->course_content_id);
                  $input_content['scorm_version']   = $scormData['scormVersion'];
                  $input_content['organization_id'] = $scormData['organizationId'];
                  $input_content['launch_url']      = $scormData['launchUrl'];
              } else {
                  $tempConvertedPath = null;
                  $extension = strtolower($file->getClientOriginalExtension());

                  if ($extension === 'ppt') {
                      $tempConvertedPath = $this->convertPptToPptx($file);

                      if (!$tempConvertedPath || !file_exists($tempConvertedPath)) {
                          return response()->json([
                              'status' => 'false',
                              'error'  => 'PPT to PPTX conversion failed.'
                          ], 422);
                      }

                      $file = new \Illuminate\Http\UploadedFile(
                          $tempConvertedPath,
                          pathinfo($tempConvertedPath, PATHINFO_BASENAME),
                          'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                          null,
                          true
                      );
                  }

                  $filename = ImageHelper::file_upload($file, 'course_content', $old_filename);

                  if ($tempConvertedPath && file_exists($tempConvertedPath)) {
                      @unlink($tempConvertedPath);
                  }
              }

              $input_content['media_path'] = $filename;
          }

          $course_content->update($input_content);

          // Handle image slide upload (UPDATE)
          if ($media_type->code == 'image' && $request->hasFile('image_files')) {
              $files = $request->file('image_files');
              $folder_name = Str::slug($request->media_title) . '_' . $course_content->course_content_id;
              $folder_path = 'course_content/' . $folder_name;
              $location = public_path('lms_media') . '/' . $folder_path . '/';

              if (!\File::exists($location)) {
                  \File::makeDirectory($location, 0777, true, true);
              }

              $max_order = CourseContentImageModel::where('course_content_id', $course_content->course_content_id)->max('ordering') ?? 0;

              $order_input = $request->input('image_files_order', '');
              $order_names = $order_input ? explode('||', $order_input) : [];

              $ordered_files = [];
              if (!empty($order_names)) {
                  $files_by_name = [];
                  foreach ($files as $file) {
                      $files_by_name[$file->getClientOriginalName()] = $file;
                  }
                  foreach ($order_names as $name) {
                      if (isset($files_by_name[$name])) {
                          $ordered_files[] = $files_by_name[$name];
                      }
                  }
              }

              if (empty($ordered_files)) {
                  $ordered_files = $files;
              }

              foreach ($ordered_files as $index => $file) {
                  $ext = $file->getClientOriginalExtension();
                  $unique_filename = time() . '_' . ($max_order + $index + 1) . '_' . uniqid() . '.' . $ext;
                  $file->move($location, $unique_filename);

                  CourseContentImageModel::create([
                      'course_content_id' => $course_content->course_content_id,
                      'image_path'        => $folder_path . '/' . $unique_filename,
                      'ordering'          => $max_order + $index + 1,
                      'created_by'        => Auth::user()->id,
                      'updated_by'        => Auth::user()->id,
                  ]);
              }
          }

          CourseStructureContentSessionModel::updateFirstContent($request->course_structure_content_session_id);
          ActivityLog::create_activity_log('update', 'Course Content', $course_structure_content_session->course_content_id);

          if ($course_content->course_content_id) {
              return response()->json([
                  'status'          => 'true',
                  'success'         => trans('flash.Updated', ['module' => $media_type->name]),
                  'success_details' => trans('flash.UpdatedSuccessfully', ['title' => $request->media_title])
              ]);
          }

      } else {
          // ============================================================
          // CREATE BRANCH
          // ============================================================
          $input_content = [
              'media_type_id' => $request->media_type_id,
              'media_title'   => $request->media_title,
              'media_content' => $media_content,
              'created_by'    => Auth::user()->id
          ];
          $course_content_id = CourseContentModel::insertGetId($input_content);

          if ($request->file('media_path')) {
              $file = $request->file('media_path');

              if ($media_type->code == 'scorm') {
                  $subfolder_name = 'SCORM' . rand();
                  $filename = ImageHelper::extractCourseContent($file, $subfolder_name);

                  $scormImporter = new \App\Services\SCORM\CourseContentScormImporter();
                  $scormData = $scormImporter->import($subfolder_name, $course_content_id);
                  $update_data = [
                      'media_path'      => $filename,
                      'scorm_version'   => $scormData['scormVersion'],
                      'organization_id' => $scormData['organizationId'],
                      'launch_url'      => $scormData['launchUrl'],
                      'updated_by'      => Auth::user()->id
                  ];
              } else {
                  $tempConvertedPath = null;
                  $extension = strtolower($file->getClientOriginalExtension());

                  if ($extension === 'ppt') {
                      $tempConvertedPath = $this->convertPptToPptx($file);

                      if (!$tempConvertedPath || !file_exists($tempConvertedPath)) {
                          return response()->json([
                              'status' => 'false',
                              'error'  => 'PPT to PPTX conversion failed.'
                          ], 422);
                      }

                      $file = new \Illuminate\Http\UploadedFile(
                          $tempConvertedPath,
                          pathinfo($tempConvertedPath, PATHINFO_BASENAME),
                          'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                          null,
                          true
                      );
                  }

                  $filename = ImageHelper::file_upload($file, 'course_content');

                  if ($tempConvertedPath && file_exists($tempConvertedPath)) {
                      @unlink($tempConvertedPath);
                  }

                  $update_data = [
                      'media_path' => $filename,
                      'updated_by' => Auth::user()->id
                  ];
              }

              CourseContentModel::where('course_content_id', '=', $course_content_id)->update($update_data);
          }

          // Handle image slide upload (CREATE)
          if ($media_type->code == 'image' && $request->hasFile('image_files')) {
              $files = $request->file('image_files');
              $folder_name = Str::slug($request->media_title) . '_' . $course_content_id;
              $folder_path = 'course_content/' . $folder_name;
              $location = public_path('lms_media') . '/' . $folder_path . '/';

              if (!\File::exists($location)) {
                  \File::makeDirectory($location, 0777, true, true);
              }

              $order_input = $request->input('image_files_order', '');
              $order_names = $order_input ? explode('||', $order_input) : [];

              $ordered_files = [];
              if (!empty($order_names)) {
                  $files_by_name = [];
                  foreach ($files as $file) {
                      $files_by_name[$file->getClientOriginalName()] = $file;
                  }
                  foreach ($order_names as $name) {
                      if (isset($files_by_name[$name])) {
                          $ordered_files[] = $files_by_name[$name];
                      }
                  }
              }

              if (empty($ordered_files)) {
                  $ordered_files = $files;
              }

              foreach ($ordered_files as $ordering => $file) {
                  $ext = $file->getClientOriginalExtension();
                  $unique_filename = time() . '_' . ($ordering + 1) . '_' . uniqid() . '.' . $ext;
                  $file->move($location, $unique_filename);

                  CourseContentImageModel::create([
                      'course_content_id' => $course_content_id,
                      'image_path'        => $folder_path . '/' . $unique_filename,
                      'ordering'          => $ordering + 1,
                      'created_by'        => Auth::user()->id,
                  ]);
              }
          }

          ActivityLog::create_activity_log('create', 'Course Content', $course_content_id);

          $input_content_session = [
              'course_structure_id' => $request->course_structure_id,
              'course_content_id'   => $course_content_id,
              'term_id'             => $course->term_id,
              'created_by'          => Auth::user()->id
          ];
          $course_structure_content_session_id = CourseStructureContentSessionModel::insertGetId($input_content_session);
          CourseStructureContentSessionModel::updateFirstContent($course_structure_content_session_id);
          ActivityLog::create_activity_log('create', 'Course Structure Content Session', $course_structure_content_session_id);

          return response()->json([
              'status'          => 'true',
              'success'         => trans('flash.Added', ['module' => $media_type->name]),
              'success_details' => trans('flash.AddedSuccessfully', ['title' => $request->media_title])
          ]);
      }
  }


  private function convertPptToPptx($file)
  {
      $tempDir = storage_path('app/temp_ppt_conversion');

      if (!file_exists($tempDir)) {
          mkdir($tempDir, 0777, true);
      }

      $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
      $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $originalName);
      $uniqueName = $safeName . '_' . time();
      $inputPath = $tempDir . '/' . $uniqueName . '.ppt';

      copy($file->getRealPath(), $inputPath);

      $libreOfficeBinary = '/usr/bin/libreoffice';

      // Use a unique profile dir to avoid lock conflicts
      $profileDir = $tempDir . '/lo_profile_' . uniqid();
      @mkdir($profileDir, 0777, true);

      $command = $libreOfficeBinary
          . ' --headless'
          . ' -env:UserInstallation=file://' . escapeshellarg($profileDir)
          . ' --convert-to pptx'
          . ' --outdir ' . escapeshellarg($tempDir)
          . ' ' . escapeshellarg($inputPath)
          . ' 2>&1';

      $output = [];
      $returnCode = null;
      exec($command, $output, $returnCode);

      \Log::info('PPT conversion', compact('command', 'output', 'returnCode'));

      // ✅ Search for the actual output file instead of assuming the name
      $convertedFiles = glob($tempDir . '/' . $safeName . '*.pptx');
      $convertedPath = !empty($convertedFiles) ? $convertedFiles[0] : null;

      // Cleanup input and profile dir
      if (file_exists($inputPath)) @unlink($inputPath);
      if (is_dir($profileDir)) exec('rm -rf ' . escapeshellarg($profileDir));

      if (!$convertedPath || !file_exists($convertedPath)) {
          \Log::error('PPT to PPTX conversion failed', [
              'inputPath' => $inputPath,
              'output' => $output,
              'returnCode' => $returnCode,
              'globPattern' => $tempDir . '/' . $safeName . '*.pptx',
          ]);
          return null;
      }

      return $convertedPath;
  }

//   public function store_content(Request $request, $id)
// {
//     $course = Course::find($id);
//     $current_session = 1;
//     $media_type = MediaTypeModel::where('media_type_id', '=', $request->media_type_id)->first();
//     $media_content = NULL;
//     if(isset($request->media_content)) {
//         $media_content = $request->media_content;
//     } else if(isset($request->media_content_url)) {
//         $media_content = $request->media_content_url;
//     }
//     if(isset($request->course_structure_content_session_id)) {
//         // UPDATE EXISTING CONTENT
//         $course_structure_content_session = CourseStructureContentSessionModel::findOrFail($request->course_structure_content_session_id);
//         $course_content = CourseContentModel::findOrFail($course_structure_content_session->course_content_id);
//         $media_file = $course_content->media_path;
//         $input_content = [
//             'media_title' => $request->media_title,
//             'media_content' => $media_content,
//             'updated_by' => Auth::user()->id
//         ];
//         if($request->file('media_path')) {
//             $file = $request->file('media_path');
//             $old_filename = basename($media_file);
//             if($media_type->code == 'scorm') {
//               // For SCORM files, we need to extract them first
//               $subfolder_name = 'SCORM'.rand();
//               $filename = ImageHelper::extractCourseContent($file, 'course_content', $subfolder_name, $old_filename);
//               // Import SCORM data - pass the correct parameters
//               $scormImporter = new \App\Services\SCORM\CourseContentScormImporter();
//               $scormData = $scormImporter->import($file, $subfolder_name, $course_structure_content_session->course_content_id);
//               // Update course content with SCORM data
//               $input_content['media_path'] = $filename;
//               $input_content['scorm_version'] = $scormData['scormVersion'];
//               $input_content['organization_id'] = $scormData['organizationId'];
//               $input_content['launch_url'] = $scormData['launchUrl'];
//           } else {
//                 $filename = ImageHelper::file_upload($file, 'course_content', $old_filename);
//                 $input_content['media_path'] = $filename;
//             }
//         }
//         $course_content->update($input_content);
//         ActivityLog::create_activity_log('update', 'Course Content', $course_structure_content_session->course_content_id);
//         if($course_content->course_content_id) {
//             return \Response::json([
//                 'status' => 'true',
//                 'success' => trans('flash.Updated', ['module' => $media_type->name]),
//                 'success_details' => trans('flash.UpdatedSuccessfully', ['title' => $request->media_title])
//             ]);
//         }
//     } else {
//         // CREATE NEW CONTENT
//         $input_content = [
//             'media_type_id' => $request->media_type_id,
//             'media_title' => $request->media_title,
//             'media_content' => $media_content,
//             'created_by' => Auth::user()->id
//         ];
//         $course_content_id = CourseContentModel::insertGetId($input_content);
//         if($request->file('media_path')) {
//             $file = $request->file('media_path');
//             if($media_type->code == 'scorm') {
//                 $subfolder_name = 'SCORM'.rand();
//                 $filename = ImageHelper::extractCourseContent($file, 'course_content', $subfolder_name);
//                 // Import SCORM data
//                 $scormImporter = new \App\Services\SCORM\CourseContentScormImporter();
//                 $scormData = $scormImporter->import($file, $subfolder_name, $course_content_id);
//                 // Update course content with SCORM data
//                 $update_data = [
//                     'media_path' => $filename,
//                     'scorm_version' => $scormData['scormVersion'],
//                     'organization_id' => $scormData['organizationId'],
//                     'launch_url' => $scormData['launchUrl'],
//                     'updated_by' => Auth::user()->id
//                 ];
//             } else {
//                 $filename = ImageHelper::file_upload($file, 'course_content');
//                 $update_data = [
//                     'media_path' => $filename,
//                     'updated_by' => Auth::user()->id
//                 ];
//             }
//             CourseContentModel::where('course_content_id', '=', $course_content_id)->update($update_data);
//         }
//         ActivityLog::create_activity_log('create', 'Course Content', $course_content_id);
//         $input_content_session = [
//             'course_structure_id' => $request->course_structure_id,
//             'course_content_id' => $course_content_id,
//             'term_id' => $course->term_id,
//             'created_by' => Auth::user()->id
//         ];
//         $course_structure_content_session_id = CourseStructureContentSessionModel::insertGetId($input_content_session);
//         ActivityLog::create_activity_log('create', 'Course Structure Content Session', $course_structure_content_session_id);
//         return \Response::json([
//             'status' => 'true',
//             'success' => trans('flash.Added', ['module' => $media_type->name]),
//             'success_details' => trans('flash.AddedSuccessfully', ['title' => $request->media_title])
//         ]);
//     }
// }


}