<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use Auth;
use DB;
use Session;
use DataTables;
use Validator;

use App\CourseTemplateHeaderModel;
use App\CourseTemplateModel;
use App\Models\ActivityLog;
use App\Models\MasterSetupTableCheck;

class CourseTemplateController extends Controller
{
  public function index(Request $request)
  {
    if($request->ajax()) {
      try
      {
        sleep(1);
        $course_template = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id);
        if($request->name) {
          $course_template =$course_template->where('name','like','%'.$request->name.'%');
        }
        if(permissionCheck(['course_template_update','All Permission'])) {
          $course_template_update = true;
        } else {
          $course_template_update = false;
        }
        if(permissionCheck(['course_template_delete','All Permission'])) {
          $course_template_delete = true;
        } else{
          $course_template_delete = false;
        }
        //$course_template = $course_template->get();
        return DataTables::of($course_template)
        ->addIndexColumn()
        ->addColumn('action', function($row) use($course_template_update, $course_template_delete){
          $btn = '';
          if($course_template_update || $course_template_delete) {
            $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                      <div class="dropdown-menu dropdown-menu-end m-0">';
                        if($course_template_update) {
                        $btn.= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->course_template_header_id.'" data-action="'.route('coursetemplate.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                                <div class="dropdown-divider"></div>';
                        }
                        if($course_template_delete) {
                        $btn.= '<form class="form-delete" id="form_delete_'.$row->course_template_header_id.'" data-title="'.$row->name.'" action="'.route("coursetemplate.delete",$row->course_template_header_id).'" method="post">
                        '.csrf_field().'
                        <button type="submit" class="dropdown-item text-danger">Delete</button>
                        </form>';
                        }
              $btn.= '</div>
                    </div>';
            if($course_template_update) {
            $btn.= '<a href="'.route('coursetemplate.edit',$row->course_template_header_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
          }
          return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
      }
      catch(Exception $e)
      {
        return null;
      }  
    } else {
      if(!permissionCheck(['course_template_list','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      return view(theme_admin.'.course_template.index');
    }
  }

  public function createStep1(Request $request)
  {
    if(!permissionCheck(['course_template_create','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->ajax()) 
    {
      $formHtml = view(theme_admin.'.course_template.form_popup')->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('coursetemplate.create_step1')]);
    }
    else
    {
      $data = [
        
        'name' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) { 
        return back()->withErrors($validator)->withInput();
      }
      return redirect()->route('coursetemplate.create', ['name'=>$request->name]);
    }
  }

  public function create(Request $request)
  {

   
    if(!permissionCheck(['course_template_create','All Permission'])) {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    if($request->filled('name'))
    {
      $row = [
        'name' => $request->name
      ];
      $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Template');
      $this->data['route_list'] = route('coursetemplate.index');
      $this->data['row'] = (object)$row;
      $this->data['levels'] = [];
      $this->data['action'] = route('coursetemplate.store');
      return view(theme_admin.'.course_template.form', $this->data);
    }
  }

  public function edit(Request $request, $id)
  {
      if(!permissionCheck(['course_template_update','All Permission'])) {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      if($request->isMethod('post')) {
        $data = [
          'hiearchy.*' => 'required',
          'name' => 'required',
        ];
        $validator = Validator::make($request->all(),$data, []);
        /*Check null value in hiearchy array*/
        foreach($request->hiearchy as $key=>$value)
        {
          if($value['level']==null)
          {
            $validator->after(function ($validator) use ($key){
              $validator->errors()->add('Required level-'.$key, 'Please provide Significant value in levels-'.$key+2);
            });
          }
        }
        if($validator->fails()) { 
          return back()->withErrors($validator)->withInput();
        }
        $input = $request->all();
        $courseTemplateHeaderId = $id;
        CourseTemplateHeaderModel::where('course_template_header_id', '=', $courseTemplateHeaderId)->update(['name' => $request->name]);
        ActivityLog::create_activity_log('update', 'Course Template Header', $courseTemplateHeaderId);
        // if (CourseTemplateModel::where('course_template_header_id', '=', $courseTemplateHeaderId)->exists()) {
          // CourseTemplateModel::where('course_template_header_id', '=', $courseTemplateHeaderId)->delete();
          // ActivityLog::create_activity_log('delete', 'Course Template Header', $courseTemplateHeaderId);
          // ActivityLog::create_activity_log('delete', 'Course Template', $courseTemplateHeaderId);
        // }
        
        // Get existing templates for this header
        $existingTemplates = CourseTemplateModel::where('course_template_header_id', $courseTemplateHeaderId)
                                              ->orderBy('course_template_id')
                                              ->get();

        $countTemplateHeiarchy = isset($request->hiearchy) ? count($request->hiearchy) : 0;
        $courseTemplateId = 0;
        $updatedIds = [];
        
        if($countTemplateHeiarchy > 0) {
          for($i = 0; $i < $countTemplateHeiarchy; $i++) {
            $templateData = [
              'course_template_header_id' => $courseTemplateHeaderId,
              'parent_course_template_id' => $courseTemplateId,
              'name' => $request->hiearchy[$i]['level'],
              'is_leaf_node' => 'y' // Default to leaf node
            ];
            
            if(isset($existingTemplates[$i])) {
              // UPDATE existing record
              $courseTemplateId = $existingTemplates[$i]->course_template_id;
              CourseTemplateModel::where('course_template_id', $courseTemplateId)->update($templateData);
              ActivityLog::create_activity_log('update', 'Course Template', $courseTemplateId);
            } else {
              // INSERT new record (if hierarchy expanded)
              $courseTemplateId = CourseTemplateModel::insertGetId($templateData);
              ActivityLog::create_activity_log('create', 'Course Template', $courseTemplateId);
            }
            $updatedIds[] = $courseTemplateId;
          }
          
          // Delete extra records if hierarchy shrank
          if(count($existingTemplates) > $countTemplateHeiarchy) {
            $extraTemplates = $existingTemplates->slice($countTemplateHeiarchy);
            $extraIds = $extraTemplates->pluck('course_template_id')->toArray();
            CourseTemplateModel::whereIn('course_template_id', $extraIds)->delete();
            foreach($extraIds as $extraId) {
              ActivityLog::create_activity_log('delete', 'Course Template', $extraId);
            }
          }
          
          // Update parent nodes (all except last) to not be leaf nodes
          if(count($updatedIds) > 1) {
            $parentIds = array_slice($updatedIds, 0, -1);
            CourseTemplateModel::whereIn('course_template_id', $parentIds)->update(['is_leaf_node' => 'n']);
          }
        }
        
        Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Template')]));
        Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->name]));
        return redirect()->route('coursetemplate.index');
      } else {
        $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.Template');
        $this->data['row'] = CourseTemplateHeaderModel::where('client_id',Auth::user()->client_id)->where('course_template_header_id',$id)->first();
        $this->data['levels'] = CourseTemplateModel::where('course_template_header_id',$id)->get();
        $this->data['action'] = route('coursetemplate.edit', $id);
        $this->data['route_list'] = route('coursetemplate.index');
        return view(theme_admin.'.course_template.form', $this->data);
      }
  }

  public function store(Request $request)
  {
    if(!permissionCheck(['course_template_create','course_template_update','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $data = [
      'hiearchy.*' => 'required',
      'name' => 'required',
    ];
    $validator = Validator::make($request->all(),$data, []);
    /*Check null value in hiearchy array*/
    foreach($request->hiearchy as $key=>$value)
    {
      if($value['level']==null)
      {
        $validator->after(function ($validator) use ($key){
          $validator->errors()->add('Required level-'.$key, 'Please provide Significant value in levels-'.$key+2);
        });
      }
    }
    if($validator->fails()) { 
      return back()->withErrors($validator)->withInput();
    }
    $input = $request->all();
    $templateHeaderData['name'] = $request->name;
    $templateHeaderData['client_id'] = Auth::User()->client_id;
    $courseTemplateHeaderId = CourseTemplateHeaderModel::insertGetId($templateHeaderData);
    ActivityLog::create_activity_log('create', 'Course Template Header', $courseTemplateHeaderId);

    $countTemplateHeiarchy = isset($request->hiearchy) ? count($request->hiearchy) : 0;
    $courseTemplateId = 0;
    if($countTemplateHeiarchy>0) {
      for($i=0; $i<$countTemplateHeiarchy; $i++)
      {
        $templateData['course_template_header_id'] = $courseTemplateHeaderId;
        $templateData['parent_course_template_id'] = $courseTemplateId;
        $templateData['name'] = $request->hiearchy[$i]['level'];
        if (CourseTemplateModel::where('course_template_id', '=', $courseTemplateId)->exists()) {
          CourseTemplateModel::where('course_template_id', '=', $courseTemplateId)->update(['is_leaf_node' => 'n']);
          ActivityLog::create_activity_log('update', 'Course Template', $courseTemplateId);

        }
        $courseTemplateId = CourseTemplateModel::insertGetId($templateData);
        ActivityLog::create_activity_log('create', 'Course Template', $courseTemplateId);

      }
    }
    Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Template')]));
    Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$request->name]));
    return redirect()->route('coursetemplate.index');
  }

    /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_status(Request $request)
  {
    if(!permissionCheck(['course_template_update','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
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
            $data = CourseTemplateHeaderModel::findOrFail($request->id);
            $data->is_active = $request->status;
            $data->save();
            ActivityLog::create_activity_log('change status', 'Course Template Header', $request->id);

            DB::commit();
            $status_change = ['module'=>__('adminstaticword.Template'),'title'=>$data->name];
            return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  // public function delete(Request $request, $id)
  // {
  //   if(!permissionCheck(['course_template_delete','All Permission'])) {
  //     return response()->json(['error' => trans('flash.NoPermission')]);
  //   }
  //   if($request->ajax()) {
  //     DB::beginTransaction();
  //     try {

  //         $existsInTable1 = DB::table('adm_mst_courses')
  //             ->where('course_template_header_id', $id)
  //             ->exists();

  //         $existsInTable2 = DB::table('courses')
  //             ->where('course_template_header_id', $id)
  //             ->exists();
        
  //       if ($existsInTable1 || $existsInTable2) {
  //           return response()->json(['error' => "Course Template is already used in Courses."]);
  //       } else {    
  //           $courseTemp = CourseTemplateHeaderModel::where('course_template_header_id', $id)->first();        
  //           $value = CourseTemplateHeaderModel::where('course_template_header_id',$id)->delete(); 
  //           ActivityLog::create_activity_log('delete', 'Course Template Header', $id);
  
  //           DB::commit();
  //           return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.CourseTemplate')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$courseTemp->name])]);
  //       }
            
  //     }   
  //     catch(Exception $e) {   
  //         DB::rollback(); 
  //         return back();
  //     }
  //   }
  // }

  public function delete(Request $request, $id)
  {
      if(!permissionCheck(['course_template_delete','All Permission'])) {
          return response()->json(['error' => trans('flash.NoPermission')]);
      }
      
      if($request->ajax()) {
          DB::beginTransaction();
          try {
              // Define possible foreign key columns that might reference this record
              $possibleForeignKeys = [
                  'course_template_header_id',
                  'template_id',
                  'header_id'
              ];
              
              // Use MasterSetupTableCheck to find foreign key references
              $foreignKeyReferences = MasterSetupTableCheck::checkForeignKeysWithDescribe(
                  $possibleForeignKeys, 
                  $id, 
                  'adm_tran_course_template_header' // current table name
              );
              
              // If foreign key references found, return error message
              if (!empty($foreignKeyReferences)) {
                  $tableNames = array_unique(array_column($foreignKeyReferences, 'table'));
                  $tableList = implode(', ', $tableNames);
                  
                  return response()->json([
                      'error' => "Transition data present in following table(s): {$tableList}. Please delete that first.",
                      'details' => $foreignKeyReferences
                  ]);
              }
              
              // If no foreign key references, proceed with deletion
              $courseTemp = CourseTemplateHeaderModel::where('course_template_header_id', $id)->first();
              
              if (!$courseTemp) {
                  return response()->json(['error' => 'Course Template not found.']);
              }
              
              $value = CourseTemplateHeaderModel::where('course_template_header_id', $id)->delete(); 
              ActivityLog::create_activity_log('delete', 'Course Template Header', $id);

              DB::commit();
              return \Response::json([
                  'status' => 'true', 
                  'success' => trans('flash.Deleted', ['module' => __('adminstaticword.CourseTemplate')]), 
                  'success_details' => trans('flash.DeletedSuccessfully', ['title' => $courseTemp->name])
              ]);
              
          } catch(Exception $e) {   
              DB::rollback();
              return response()->json(['error' => 'An error occurred while deleting: ' . $e->getMessage()]);
          }
      }
  }

  public function showHeiarchy($id)
  {
    $key = 0;
    $templateHeiarchyRows = CourseTemplateModel::where('course_template_header_id',$id)->get();
    $html  = '<div class="vertical-tree"><ul><li class="pt-0">';
    $html .= '  <a href="javascript:void(0);">'.__('adminstaticword.Course').'</a>';
    $html .=    $this->showHeiarchyRecursion($templateHeiarchyRows,($key+1),$templateHeiarchyRows[$key]->course_template_id,$rec_html='');
    $html .= '</li></ul></div>';
    echo $html;
  }

  protected function showHeiarchyRecursion($templateHeiarchyRows,$key,$parent_course_template_id,$html)
  {
    if(!isset($templateHeiarchyRows[$key])) {
      return $html.'</li></ul>';
    } else {
      $html .= '<ul><li><a href="javascript:void(0);">'.$templateHeiarchyRows[$key]->name.'</a>';
      return $this->showHeiarchyRecursion($templateHeiarchyRows,($key+1),$templateHeiarchyRows[$key]->course_template_id,$html);
    }
  }

  public function deleteTemplateStructure(Request $request)
  {
      // Add this check if your frontend expects AJAX requests
      if (!$request->ajax()) {
          return response()->json(['error' => 'Invalid request'], 400);
      }

      try {
          $course_template_id = $request->course_template_id;
          
          if (!$course_template_id) {
              return response()->json([
                  'error' => 'Course template ID is required'
              ], 400);
          }

          // Find the template to be deleted
          $template = CourseTemplateModel::find($course_template_id);
          
          if (!$template) {
              return response()->json([
                  'error' => 'Template not found'
              ], 404);
          }

          // Get parent template ID before deletion
          $parent_id = $template->parent_course_template_id;
          
          // Get all child templates (recursive)
          $allTemplateIds = [$course_template_id];
          $templatesToCheck = [$course_template_id];
          
          // Collect all child template IDs recursively
          while (!empty($templatesToCheck)) {
              $children = CourseTemplateModel::whereIn('parent_course_template_id', $templatesToCheck)
                  ->pluck('course_template_id')->toArray();
              
              if (!empty($children)) {
                  $allTemplateIds = array_merge($allTemplateIds, $children);
                  $templatesToCheck = $children;
              } else {
                  break;
              }
          }

          // Check transaction data for all templates (parent and children)
          // EXCLUDE the table we're deleting from (adm_tran_course_template)
          foreach ($allTemplateIds as $templateId) {
              $transactionCheck = MasterSetupTableCheck::checkTransactionData(
                  'course_template_id', 
                  $templateId, 
                  'adm_tran_course_template' // Exclude this table from the check
              );
              
              if ($transactionCheck && count($transactionCheck) > 0) {
                  $tableList = implode(', ', array_keys($transactionCheck));
                  
                  return response()->json([
                      'error' => "Transition data present in following table(s): {$tableList}. Please delete that first.",
                      'details' => $transactionCheck
                  ], 400);
              }
          }

          DB::beginTransaction();
          
          try {
              // Delete all templates (parent and children) in one go
              CourseTemplateModel::whereIn('course_template_id', $allTemplateIds)->delete();

              // Update is_leaf_node for the parent's remaining children if parent exists
              if ($parent_id > 0) {
                  $remainingChildren = CourseTemplateModel::where('parent_course_template_id', $parent_id)->count();
                  
                  if ($remainingChildren == 0) {
                      // No children left, make parent a leaf node
                      CourseTemplateModel::where('course_template_id', $parent_id)
                          ->update(['is_leaf_node' => 'y']);
                  } else {
                      // Has children, ensure parent is not a leaf node and update all children leaf status
                      CourseTemplateModel::where('course_template_id', $parent_id)
                          ->update(['is_leaf_node' => 'n']);
                          
                      // Update leaf status for all remaining children
                      $children = CourseTemplateModel::where('parent_course_template_id', $parent_id)->get();
                      
                      foreach ($children as $child) {
                          $childHasChildren = CourseTemplateModel::where('parent_course_template_id', $child->course_template_id)->count();
                          
                          CourseTemplateModel::where('course_template_id', $child->course_template_id)
                              ->update(['is_leaf_node' => $childHasChildren > 0 ? 'n' : 'y']);
                      }
                  }
              }

              DB::commit();
              
              // Return success response in the same format as your working delete function
              return response()->json([
                  'status' => 'true',
                  'success' => 'Template structure deleted successfully',
                  'success_details' => 'Template and all its child levels have been removed'
              ], 200);
              
          } catch (Exception $e) {
              DB::rollback();
              throw $e;
          }

      } catch (Exception $e) {
          return response()->json([
              'error' => 'An error occurred while deleting: ' . $e->getMessage()
          ], 500);
      }
  }

}
