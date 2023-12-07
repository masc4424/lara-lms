<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use DB;
use Auth;
use Session;
use Validator;
use DataTables;
use App\RoleModel;

class BulkImportContoller extends Controller
{
  public function index(Request $request) {
    return view(view_admin.'.bulk_import.index');
  }

  public function blukImportForm(Request $request, $slug) {
    if($slug == 'staff') {
      $this->data['required_role'] = true;
      $this->data['roles'] = RoleModel::getClientRole(Auth::User()->client_id);
			$formHtml = view(view_admin.'.bulk_import.import-form', $this->data)->render();
			return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff')]);
    }
  }

  public function showimportfiles(Request $request, $slug)
  {
    if(!(Gate::check('All Permission') || Gate::check('user.index')))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }

    if($slug == 'staff') 
    {
      if($request->ajax()) 
      {
        //dd(11);
        try 
        {
          sleep(1);

          $staff_results = DB::table('adm_tran_bulk_import_header')->get();//dd($staff_results);
          return DataTables::of($staff_results)
                  ->addIndexColumn()
                  
                  ->addColumn('action', function($row){
                    
                      if($row->status==1)
                      {
                        $status='Pending';
                      }
                      else if($row->status==2)
                      {
                        $status='Partially Uploaded';
                      }
                      else if($row->status==3)
                      {
                        $status='Uploaded';
                      }

                      $btn = '<div class="d-inline-block">
                                <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                                <div class="dropdown-menu dropdown-menu-end m-0">
                                  <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->bulk_import_header_id.'">View logs</a>
                                  <div class="dropdown-divider"></div>
                                  <form class="form-delete" id="form_delete_'.$row->bulk_import_header_id.'" data-title="aa" action="#" method="post">
                                  '.csrf_field().'
                                  <button type="submit" class="dropdown-item text-danger">Delete</button>
                                  </form>
                                </div>
                              </div>';
                              
                      return $btn;
                  })
                  ->rawColumns(['action'])
                  ->make(true);          
        }
        catch(Exception $e)
        {
          return null;
        }   
      }
      else
      { 
        if(!(Gate::check('All Permission') || Gate::check('user.index')))
        {
          return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }
        $this->data['title'] = __('adminstaticword.ShowFilesStaff');
        $this->data['route_list'] = route('bulkimport.showimportfiles',['staff']);
       
        return view(view_admin.'.bulk_import.showFiles',$this->data);
      }
    }
  }


  public function blukImporStaff(Request $request) {
    dd($request->all());
  }

}