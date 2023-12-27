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

use App\Imports\Bulkimport;
use Maatwebsite\Excel\Facades\Excel;
 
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

    /*if($slug == 'staff') 
    {*/
      
      
      $title=__('adminstaticword.ShowFiles'.$slug);

      if($request->ajax()) 
      {
        //dd(11);
        try 
        {
          sleep(1);

         
          $staff_results=$this->get_showfiles_record($slug);
          //dd($staff_results);
          return DataTables::of($staff_results)
                  ->addIndexColumn()

                  ->addColumn('created_at', function($row){
                    return date('d-M-Y',strtotime($row->created_at));
                  })

                  ->addColumn('action', function($row){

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
                  ->rawColumns(['action','created_at'])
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

        $this->data['title'] = $title;
        $this->data['route_list'] = route('bulkimport.showimportfiles',[$slug]);
       // dd($this->data);
        return view(view_admin.'.bulk_import.showFiles',$this->data);
      }
   // }
  }

  public function get_showfiles_record($module_name)
  {
    $rs=array();
    /*if($module_name == 'staff') 
    {*/
      $rs = DB::table('adm_tran_bulk_import_header as t1')
      ->join('users as t2','t1.created_by','=','t2.id')
      ->select('t1.bulk_import_header_id','t1.file_name','t2.full_name as created_by','t1.created_at','t1.status')
      ->where('t1.module_name',$module_name)
      ->get();
    //}

     return $rs;
  }

  public function showimportdata(Request $request,$slug)
  {
    if(!(Gate::check('All Permission') || Gate::check('user.index')))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }

    if($request->ajax()) 
    {
        //dd(11);
        try 
        {
          //sleep(1);
          
          $rs = DB::table('adm_tran_bulk_import_details as t1')
          ->join("adm_tran_bulk_import_header as t2",'t2.bulk_import_header_id','=','t1.bulk_import_header_id')
          ->join("adm_trn_bulk_import_validation_ind_status as t3","t3.bulk_import_details_id","=","t1.bulk_import_details_id")
          ->select('t1.bulk_import_details_id',DB::raw("CONCAT(t1.c1,' ',t1.c2,' ',t1.c3) as userName"),DB::raw(),'t1.c5','t1.c6')
          ->where('t2.module_name',$slug)
          ->get();

          
          return DataTables::of($rs)
                  ->addIndexColumn()
                  ->addColumn('action', function($row){

                      $btn = '<div class="d-inline-block">
                                <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                                <div class="dropdown-menu dropdown-menu-end m-0">
                                  <form class="form-delete" id="form_delete_'.$row->bulk_import_details_id.'" data-title="aa" action="#" method="post">
                                  '.csrf_field().'
                                  <button type="submit" class="dropdown-item text-danger">Delete</button>
                                  </form>
                                </div>
                              </div>';
                    $btn.= '<a href="#" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                      return $btn;
                  })
                  ->rawColumns(['action','created_at'])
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

        $this->data['title'] = "Staff";
        $this->data['route_list'] = route('bulkimport.showimportdata',[$slug]); 
        return view(view_admin.'.bulk_import.showuploadedData',$this->data);
      }


    // Receive header ID //
    
  }

 

  public function blukImporStaff(Request $request) 
  {
    $uploaded_file_name=$request->file('formFile')->getClientOriginalName();
    $module_name="staff";
    $status=3; //it will decide from sp;
    $created_by=Auth::User()->id;
    $updated_by=Auth::User()->id;

    $header_data=array("module_name"=>$module_name,
    "file_name"=>$uploaded_file_name,
    "status"=>$status,
    "created_by"=>$created_by,
    "updated_by"=>$updated_by);

    $header_id=DB::table('adm_tran_bulk_import_header')->insertGetId($header_data);    


    Excel::import(new Bulkimport, request()->file('formFile'));
    return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.BulkActionFilesUploaded')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'Staff Data'])]);    
  }

}