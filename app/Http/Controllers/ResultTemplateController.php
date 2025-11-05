<?php

namespace App\Http\Controllers;

use App\User;
use App\AcademicGroupModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use App\Mail\WelcomeUser;
use App\Setting;
use Hash;
use Session;
use Image;
use Auth;
use DB;
use Validator;
use App\State;
use App\City;
use App\Country;
use App\RoleModel;
use App\ModelHasRolesModel;
use App\EmployeeDetailsModel;
use App\ProgramModel;
use App\ProgramStudentModel;
use App\AcademicStructureUserRoleModel;
use App\AcademicStructModel;
use App\ResultTemplateModel;
use App\ResultFormateModel;
use Carbon\Carbon;
use DataTables;

class ResultTemplateController extends Controller
{

    public function __construct()
    {
      return $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {
    
      if ($request->ajax()) {
        try {
          sleep(1);
          $result = ResultTemplateModel::join('adm_mst_result_formate_header as rfh','rfh.result_formate_header_id', 'adm_result_template.result_formate_header_id');
          $result = $result->select(
            'rfh.name as formate',
            'adm_result_template.name as template_name',
            'adm_result_template.result_template_id as id',
            'adm_result_template.is_active as status'
          );

          if ($request->input('search.value')) {
            $result = $result->get();
          }

          if(permissionCheck(['admin_result_template_status_button', 'All Permission'])){
            $admin_result_template_status_button = true;
          } else{
            $admin_result_template_status_button = false;
          }
          if(permissionCheck(['admin_result_template_delete_button', 'All Permission'])){
            $admin_result_template_delete_button = true;
          } else{
            $admin_result_template_delete_button = false;
          }
          if(permissionCheck(['admin_result_template_sample_print_button', 'All Permission'])){
            $admin_result_template_sample_print_button = true;
          } else{
            $admin_result_template_sample_print_button = false;
          }
          if(permissionCheck(['admin_result_template_update_button', 'All Permission'])){
            $admin_result_template_update_button = true;
          } else{
            $admin_result_template_update_button = false;
          }
          return DataTables::of($result)
            ->addIndexColumn()
            ->addColumn('action', function($row) use($admin_result_template_status_button, $admin_result_template_delete_button, $admin_result_template_sample_print_button, $admin_result_template_update_button){
                $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                          <div class="dropdown-menu dropdown-menu-end m-0 position-fixed">';
                          if($admin_result_template_status_button){
                            $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->id.'" data-inverse-status="'.($row->status=='y' ? "n" : "y").'">'.($row->status=='y' ? "Inactivate" : "Activate").'</a>
                            <div class="dropdown-divider"></div>';
                          }
                          if($admin_result_template_delete_button){
                            $btn .='<form class="form-delete" id="form_delete_'.$row->id.'" data-title="'.$row->name.'" action="'.route("user.delete",$row->id).'" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                            </form>
                            <div class="dropdown-divider"></div>
                            ';
                          }
                          if($admin_result_template_sample_print_button){
                            $btn .= '<a href="'.route("student_marksheet_print.sample_print",1).'" class="dropdown-item" target="_blank">View Sample</a>';
                          }
                          $btn .= '</div>
                        </div>';

                        if($admin_result_template_update_button){
                          $btn.= '<a href="'.route('result_template.edit',$row->id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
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
        $this->data['route_change_status'] = route('result_template.change_status');
        $this->data['title'] = __('adminstaticword.Result') . __('adminstaticword.Template');
        $this->data['route_list'] = route('result_template');
        
        return view(view_admin.'.result_template.index',$this->data);
      }
      //$users = User::getUser(Auth::User()->client_id);
      //return view('admin.user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create(Request $request)
    {
      if($request->isMethod('post')) {
        $data = [
          'name' => 'required'
        ];
        $validator = Validator::make($request->all(),$data, []);
        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();
          $input['client_id'] = Auth::user()->client_id;
          unset($input['_token']);
          $data = ResultTemplateModel::insertGetId($input);
          if($data)
          {
            ActivityLog::create_activity_log('create', 'Result Template', $data);          
            DB::commit();
            Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Template')]));
            Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$input['name']]));
            return redirect()->route('result_template');
          }
          else
          {
            Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
            DB::rollback();
            return back()->withInput();
          }
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      } else {
        $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Template');
        $this->data['parent_title'] = __('adminstaticword.Template');
        $this->data['route_list'] = route('result_template');
        $this->data['template_header'] = ResultFormateModel::where(['client_id' => Auth::user()->client_id, 'is_active' => 'y'])->get();        
        return view(view_admin.'.result_template.form',$this->data);
      }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
      if($request->isMethod('post')) {
        $data = [
          'name' => 'required'
        ];
        $validator = Validator::make($request->all(),$data, []);
        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();
          unset($input['_token']);
          $data = ResultTemplateModel::insertGetId($input);
          if($data)
          {
            ActivityLog::create_activity_log('create', 'Result Template', $data);          
            DB::commit();
            Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Template')]));
            Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$input['name']]));
            return redirect()->route('result_template');
          }
          else
          {
            Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
            DB::rollback();
            return back()->withInput();
          }
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      } else {
        $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.Template');
        $this->data['parent_title'] = __('adminstaticword.Template');
        $this->data['route_list'] = route('result_template');
        $this->data['template_header'] = ResultFormateModel::where(['client_id' => Auth::user()->client_id, 'is_active' => 'y'])->get();        
        return view(view_admin.'.result_template.edit_form',$this->data);
      }
    }



}
