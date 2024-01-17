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

class CourseTemplateController extends Controller
{
    public function index(Request $request)
    {


      if($request->ajax()) {


        try
        {
          sleep(1);
        
          $course_template = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id);

          if($request->name)
          {
          $course_template =$course_template->where('name','like','%'.$request->name.'%');
          }

          $course_template = $course_template->get();
          return DataTables::of($course_template)
          ->addIndexColumn()
          ->addColumn('action', function($row){
            $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                      <div class="dropdown-menu dropdown-menu-end m-0">
                        <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->course_template_header_id.'" data-action="'.route('coursetemplate.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>
                        <div class="dropdown-divider"></div>
                        <form class="form-delete" id="form_delete_'.$row->course_template_header_id.'" data-title="'.$row->name.'" action="'.route("coursetemplate.delete",$row->course_template_header_id).'" method="post">
                        '.csrf_field().'
                        <button type="submit" class="dropdown-item text-danger">Delete</button>
                        </form>
                      </div>
                    </div>';
            //$btn.= '<a href="'.route('coursetemplate.edit',$row->course_template_header_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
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
        // if(!(Gate::check('All Permission') || Gate::check('course.templates.index')))
        // {
        //   return redirect()->back()->withErrors(trans('flash.NoPermission'));
        // }
        return view(view_admin.'.course_template.index');
        // $rows = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();
        // return view('admin.course_template.index',compact('rows'));
      }
    }


    public function createStep1(Request $request)
    {


      if($request->ajax()) 
      {
        if(!(Gate::check('All Permission') || Gate::check('course.templates.create')))
        {
          return response()->json(['error' => trans('flash.NoPermission')]);
        }
        $formHtml = view(view_admin.'.course_template.form_popup')->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('coursetemplate.create_step1')]);
      }
      else
      {


        if(!(Gate::check('All Permission') || Gate::check('course.templates.create')))
        {
          return response()->json(['error' => trans('flash.NoPermission')]);
        }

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

   

        if(!(Gate::check('All Permission') || Gate::check('course.templates.create')))
        {
          return response()->json(['error' => trans('flash.NoPermission')]);
        }
        if(isset($request->name) && $request->name)
        {
          $row = [
            'name' => $request->name
          ];
          $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Template');
          $this->data['row'] = (object)$row;
          $this->data['levels'] = [];
          $this->data['action'] = route('coursetemplate.store');
          return view(view_admin.'.course_template.form', $this->data);
        }
     
    }

    public function edit(Request $request, $id)
    {
      if(!(Gate::check('All Permission') || Gate::check('course.templates.edit')))
      {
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
        if (CourseTemplateModel::where('course_template_header_id', '=', $courseTemplateHeaderId)->exists()) {
          CourseTemplateModel::where('course_template_header_id', '=', $courseTemplateHeaderId)->delete();
        }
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
            }
            $courseTemplateId = CourseTemplateModel::insertGetId($templateData);
          }
        }
        Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Template')]));
        Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->name]));
        return redirect()->route('coursetemplate.index');
      } else {
        $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.Template');
        $this->data['row'] = CourseTemplateHeaderModel::where('client_id',Auth::user()->client_id)->where('course_template_header_id',$id)->first();
        $this->data['levels'] = CourseTemplateModel::where('course_template_header_id',$id)->get();
        //dd($this->data['levels']->toArray());
        $this->data['action'] = route('coursetemplate.edit', $id);
        return view(view_admin.'.course_template.form', $this->data);
        //return view('admin.course_template.edit',compact('row','templateHeiarchyRows'));
      }
    }

    public function store(Request $request)
    {
      if(!(Gate::check('All Permission') || Gate::check('course.templates.create')))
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
          }
          $courseTemplateId = CourseTemplateModel::insertGetId($templateData);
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

  public function delete(Request $request, $id)
  {
    if(!(Gate::check('All Permission') || Gate::check('course.templates.delete')))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }


    if($request->ajax()) {
      DB::beginTransaction();
      try {

          $existsInTable1 = DB::table('adm_mst_courses')
              ->where('course_template_header_id', $id)
              ->exists();

          $existsInTable2 = DB::table('courses')
              ->where('course_template_header_id', $id)
              ->exists();
        
        if ($existsInTable1 || $existsInTable2) {
            return response()->json(['error' => "Course Template is already used in Courses."]);
        } else {    
            $courseTemp = CourseTemplateHeaderModel::where('course_template_header_id', $id)->first();        
            $value = CourseTemplateHeaderModel::where('course_template_header_id',$id)->delete();   
            DB::commit();
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.CourseTemplate')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$courseTemp->name])]);
        }
            
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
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

}
