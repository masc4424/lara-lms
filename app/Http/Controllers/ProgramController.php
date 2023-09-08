<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;

use Auth;
use Session;
use DB;
use DataTables;

use App\ProgramModel;
use App\Course;
use App\ProgramCourseModel;
use App\Terms;

class ProgramController extends Controller
{
  /**
   * Program Listing 
   * @param Request
   * return array
   */
  public function index(Request $request)
  {
    if ($request->ajax()) {
      $programs = ProgramModel::where('client_id', '=' , Auth::User()->client_id)
                              ->selectRaw("program_id, name, is_active, 'Semister II +5 more' AS terms")
                              ->get();
      return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('action', function($row){
                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">
                              <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->program_id.'" data-action="'.route('courseprogram.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>
                              <div class="dropdown-divider"></div>
                              <form class="form-delete" id="form_delete_'.$row->program_id.'" data-title="'.$row->name.'" action="'.route("courseprogram.delete",$row->program_id).'" method="post">
                              '.csrf_field().'
                              <button type="submit" class="dropdown-item text-danger">Delete</button>
                              </form>
                            </div>
                          </div>';
                  $btn.= '<a href="'.route('courseprogram.update',$row->program_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                  return $btn;
              })
              ->rawColumns(['action'])
              ->make(true);
    } else {
      if(!(Gate::check('All Permission') || Gate::check('course.program.index')))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      $this->data['courses'] = Course::all();
      return view(view_admin.'.course_program.index', $this->data);
    }
  }

  /**
   * Program Create
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
   */

  public function create(Request $request)
  {
    if(!(Gate::check('All Permission') || Gate::check('course.program.create')))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        DB::beginTransaction();
        try {
          $input = array(
            'name'        => $request->name,
            'description' => ($request->description ? $request->description : NULL),
            'client_id'   => Auth::User()->client_id,
            'is_active'   => 'y',
            'created_by'  => Auth::User()->id
          );
          $data = ProgramModel::create($input);
          $data->save();
          // if(isset($request->course_id) && $request->course_id)
          // {
          //   foreach($request->course_id as $key => $course_id)
          //   {
          //     $subinput = array(
          //       'program_id'  => $program_id,
          //       'course_id'   => $course_id,
          //       'client_id'   => Auth::User()->client_id,
          //       'is_mandatory'=> isset($request->is_mandatory[$key]) ? $request->is_mandatory[$key] : 'n', 
          //       'is_active'   => isset($request->is_active) ? 'y' : 'n',
          //       'created_by'  => Auth::User()->id
          //     );
          //     ProgramCourseModel::insert($subinput);
          //   }
          // }
          DB::commit();
          Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Program')]));
          Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$data->name]));
          return redirect()->route('courseprogram.index');
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Program');
      $this->data['row'] = array();
      $this->data['terms'] = Terms::all();
      return view(view_admin.'.course_program.form', $this->data);
    }
  }

  /**
   * Program Update
   *
   * @param  \Illuminate\Http\Request  $request
   * @return json response
  */

  public function update(Request $request, $id) {
    if(!(Gate::check('All Permission') || Gate::check('course.program.update')))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return response()->json(['status'=>0, 'message'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $data = ProgramModel::where('program_id',$id)->first();
          $input = array(
            'name'        => $request->name,
            'description' => ($request->description ? $request->description : NULL),
            'client_id'   => Auth::User()->client_id,
            'is_active'   => 'y',
            'updated_by'  => Auth::User()->id
          );
          $data->update($input);
          // if (ProgramCourseModel::where('program_id', '=', $program_id)->exists()) {
          //   ProgramCourseModel::where('program_id', '=', $program_id)->delete();
          // }
          // if(isset($request->course_id) && $request->course_id)
          // {
          //   foreach($request->course_id as $key => $course_id)
          //   {
          //     $subinput = array(
          //       'program_id'  => $program_id,
          //       'course_id'   => $course_id,
          //       'client_id'   => Auth::User()->client_id,
          //       'is_mandatory'=> isset($request->is_mandatory[$key]) ? $request->is_mandatory[$key] : 'n',
          //       'is_active'   => isset($request->is_active) ? 'y' : 'n',
          //       'created_by'  => Auth::User()->id
          //     );
          //     ProgramCourseModel::insert($subinput);
          //   }
          // }
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Program')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$data->name]));
          return redirect()->route('courseprogram.index');
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['title'] = __('adminstaticword.Update').' '.__('adminstaticword.Program');
      $this->data['row'] = ProgramModel::where('client_id',Auth::user()->client_id)->where('program_id',$id)->first();
      $this->data['terms'] = Terms::all();
      return view(view_admin.'.course_program.form', $this->data);
    }
  }



  /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_status(Request $request)
  {
    if(!(Gate::check('All Permission') || Gate::check('course.program.update')))
		{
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
              $data = ProgramModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Program'),'title'=>$data->name];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  /**
   * Delete
   * @param Request
   * @return JSON [success]
   */
  public function delete(Request $request, $id)
  {
		if(!(Gate::check('All Permission') || Gate::check('course.program.delete')))
		{
			return response()->json(['error' => trans('flash.NoPermission')]);
		}
    if($request->ajax()) {
      DB::beginTransaction();
			try {
					$data = ProgramModel::findOrFail($id);
					$old_data = $data;
					$data->delete();
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Program')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
    }
  }
}
