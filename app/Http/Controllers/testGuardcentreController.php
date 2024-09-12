<?php

namespace App\Http\Controllers;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use DataTables;
use App\CommonModel;




class testGuardcentreController extends Controller
{
  
	/*
	* Display a listing of the resource.
	*
	* @return \Illuminate\Http\Response
	*/

	public function index(Request $request)
  {
      if ($request->ajax()) {
          try {
              return DataTables::of(collect([1]))
                  ->addIndexColumn()
                  ->addColumn('sr_no', function($row) {
                      return 1;
                  })
                  ->addColumn('name', function($row) {
                      return 'Barasat';
                  })
                  ->addColumn('slot', function($row) {
                      return 'Slot 1 (24/05/2024, 9AM-12PM)';
                  })
                  ->addColumn('action', function($row) {
                    $deleteUrl = route('testGuard.tabs.centre.delete', ['id' => $row]);
                    $formId = 'form_delete_' . $row;

                    $btn = '<form id="' . $formId . '" class="form-delete" action="' . $deleteUrl . '" method="post" style="display:inline;">';
                    $btn .= csrf_field();
                    $btn .= '<input type="hidden" name="_method" value="DELETE">';
                    $btn .= '<button type="submit" class="btn btn-sm btn-icon item-trash" data-title="Delete"><i class="text-primary ti ti-trash"></i></button>';
                    $btn .= '</form>';

                    $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.slots').'"><i class="text-primary ti ti-pencil"></i></a>';

                    return $btn;
                  })
                  ->rawColumns(['action'])
                  ->make(true);
          } catch (Exception $e) {
              return null;
          }
      } else {
          return view(view_admin.'.testGuard.tabs.centre_index');
      }
  }

  public function create(Request $request)
  {
      
      if ($request->isMethod('post')) {
          $rules = [
              
          ];

          $validator = Validator::make($request->all(), $rules);
          if ($validator->fails()) {
              return response()->json(['errors' => $validator->errors()]);
          } else {
              DB::beginTransaction();
              try {
                  
                  
                  DB::commit();

                  return response()->json([
                      'status' => 'true',
                      'success' => trans('flash.Added', ['module' => __('adminstaticword.centres')]),
                      'success_details' => trans('flash.AddedSuccessfully'),
                  ]);

              } catch (Exception $e) {
                  dd($e);
                  DB::rollback();
                  \Log::error('Creation error: ' . $e->getMessage());
                  return response()->json(['error' => $e->getMessage()], 500);
              }
          }
      } else {
          $formHtml = view(view_admin.'.testGuard.tabs.centre_form')->render();
          return response()->json(['html' => $formHtml, 'action' => route('testGuard.tabs.centre.create')]);
      }
  }

  public function update(Request $request, $id)
  {
    if (!permissionCheck(['centre_update', 'All Permission'])) {
        return response()->json(['error' => trans('flash.NoPermission')]);
    }

    if ($request->isMethod('post')) {
        $rules = [
            
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        } else {
            DB::beginTransaction();
            try {

                

                DB::commit();

                return response()->json([
                    'status' => 'true',
                    'success' => trans('flash.Updated', ['module' => __('adminstaticword.centres')]),
                    'success_details' => trans('flash.UpdatedSuccessfully'),
                ]);

            } catch (\Exception $e) {
                DB::rollback();
                \Log::error('Update error: ' . $e->getMessage());
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
    } else {
        $formHtml = view(view_admin.'.testGuard.tabs.centre_form')->render();
        return response()->json(['html' => $formHtml, 'action' => route('testGuard.tabs.centre.update')]);
      }
  }

  public function delete(Request $request, $id)
  {
		if(!permissionCheck(['slot_delete','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->ajax()) {
      DB::beginTransaction();
			try {
					// $data = Terms::findOrFail($id);
					$old_data = $data;
					$data->delete();
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.centres')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
    }
  }
}