<?php

namespace App\Http\Controllers;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;

use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use App\Setting;
use DataTables;

use App\common\Utils;
use App\RoleModel;
use App\ClientRoleModel;
use App\RoleHasPermissionsModel;
use App\ModuleModel;
use Spatie\Permission\Models\Role;
use App\PermissionsModel;
use App\User;
use App\AcademicStructureUserRoleModel;
use App\Models\ActivityLog;



class RoleController extends Controller
{
  
  /*
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
  */

  public function index(Request $request)
  {
   
    $client_id = Auth::User()->client_id;
    if ($request->ajax()) {
      $programs = RoleModel::leftJoin('adm_trn_client_role as cr','cr.client_role_id','roles.client_role_id')
                          ->leftJoin('roles as r', function($join){
                            $join->on('r.id','roles.dependent_role_id');
                          
                          })
                          ->leftJoin('adm_trn_client_role as cr_','cr_.client_role_id','r.client_role_id')
                          ->where(function($join) use($client_id){
                            $join->where('roles.client_id', '=' , Auth::User()->client_id);
                            
                          })
                          ->where('roles.name','!=',$client_id)
                          ->select('roles.id','roles.is_active','roles.system_create')
                          //->selectRaw("if (roles.system_create = 'y',CONCAT(roles.name),cr.role_name) as role_name,if(roles.student_specific='y','Student',if(roles.is_teacher_spacific='y','Teacher','Administrator')) as auth,cr_.role_name as dependency,if(r.show_partial_data='y','Partial','Full') as access_information")
                          ->selectRaw("if (roles.system_create = 'y',CONCAT(roles.name),cr.role_name) as role_name, if(roles.student_specific='y','Student',if(roles.is_teacher_spacific='y','Teacher','Administrator')) as auth, cr_.role_name as dependency, if(roles.show_partial_data='y','Partial','Full') as access_information")
                          // ->orderBy('roles.system_create','asc')->orderBy('cr.client_role_id','desc');
                          ->orderBy('roles.id', 'desc');

                          if($request->input('search.value')){
                            $programs = $programs->get();
                          }
      
              if(permissionCheck(['role_update','All Permission'])){  
                $role_update = true;  
              } else{
                $role_update = false;
              }  
              
              if(permissionCheck(['role_delete','All Permission'])){   
                $role_delete = true;       
              } else{
                $role_delete = false;
              }

              return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('dependency', function ($row) {
                return !empty($row->dependency) ? $row->dependency : '-';
              })
              ->addColumn('action', function($row) use($role_update, $role_delete){
                $btn = '';
                if($row->system_create=='n' && ($role_update || $role_delete))
                {
                  $btn.= '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';

                        if($role_update){         
                        $btn.= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->id.'" data-action="'.route('role.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                              $btn.= '<div class="dropdown-divider"></div>';
                        }
                        if($role_delete){          
                        $btn.= '<form class="form-delete" id="form_delete_'.$row->id.'" data-title="'.$row->role_name.'" action="'.route("role.delete",$row->id).'" method="post">
                              '.csrf_field().'
                              <button type="submit" class="dropdown-item text-danger">Delete</button>
                              </form>';
                        }
                        $btn.=  '</div>
                      </div>';
                  if($role_update){    
                    $btn.= '<a href="'.route('role.edit',$row->id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';          
                  }
                }       
               
                return $btn;
              })
              ->rawColumns(['action'])
              ->make(true);
    } else {
      if(!permissionCheck(['role_list','All Permission'])) {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      return view(theme_admin.'.role.index');
    }      
  }


  public function getAjax(Request $request)
  {

    if($request->ajax()) {

        $column_list = [
            "1" => 'id',
            
            ];

        $order = (isset($_REQUEST['order']))?$_REQUEST['order'][0]:['column'=>1, 'dir'=>'desc'];
        //if($order['column']==1) $order['column'] = 2; // skip actions column while ordering
        $orderColumn = $column_list[$order['column']];

        $records = array();
        $records["data"] = array();

        /* 
         * Custom Actions
         */
        if ($request->input('customActionType') == "group_action") {
            $records["customActionStatus"] = "OK";
            $records["customActionMessage"] = "Group action has been successfully completed. Well done!";
        }

        $role = new RoleModel;
        $role = $role->join('adm_trn_client_role as cr','cr.client_role_id','roles.client_role_id');

        //$clientList = $client->where('code',)
       
        $preXhrDt = array();


        $role = $role->where('roles.client_id',Auth::User()->client_id);
        $role = $role->where('roles.system_create','n');

         
        $clientInfo = $role->get();


        $iTotalRecords = count($clientInfo);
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

       
        $clientInfoList = $role->orderBy($orderColumn, $order['dir'])->limit($iDisplayLength)->offset($iDisplayStart)->select('roles.*','cr.role_name','cr.is_active')->get();

        //print_r($questions);die;
        $i = $iDisplayStart;
        $status_list = [
          'y' => ['color'=>'green','label'=>'<span class="label label-success">Active</span>'],
          'n' => ['color'=>'red','label'=>'<span class="label label-danger">Inactive</span>'],
        ];

        foreach ($clientInfoList as $key => $listRecode) {

            $actions = "";

            $edit ="";
            $Permission = "";
            $delete = "";
         
            $status = $status_list[$listRecode->is_active];
            
              $edit .= '<a class="btn btn-success" href="'.route('role.edit',$listRecode->id ) .'">
              <i class="fa fa-search"></i></a>';

              $Permission .= '<a class="btn btn-primary" href="'.route('role.permission',$listRecode->id ) .'">
              <i class="fa fa-id-card-o" aria-hidden="true"></i></a>';

              $delete .= '<form method="post" action="'.route('role.delete',$listRecode->id).'" data-parsley-validate class="form-horizontal form-label-left">
               '.csrf_field().' 
              <button  type="submit" name="submit" value="submit" class="btn btn-danger" onclick="return confirm("Delete This Question..?") ><i class="fa fa-trash-o"></i></button>
              </form>';


            

              
            $records["data"][] = [ 
             

              $listRecode->id,
             
              $listRecode->role_name,


             

              $status_list[$listRecode->is_active]['label'],
              
              //Utils::getReadModeStr($question->question_txt),
              //$question->qutype_name,
              //'<span class="bg-'.$status["color"].' bg-font-'.$status["color"].'">'.$status["label"].'</span>',               

             
              $edit.' '.$Permission.' '.$delete
            ];
        }

        $records["draw"] = $sEcho;
        $records["recordsTotal"] = $iTotalRecords;
        $records["recordsFiltered"] = $iTotalRecords;

        //dd($records);

       // echo json_encode($records);

       return response()->json($records);
    }
  }

  public function create(Request $request)
  {
    if(!permissionCheck(['role_create','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'role_name' => ['required',Rule::unique('adm_trn_client_role')->where('client_id',Auth::User()->client_id)],
      ]);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        DB::beginTransaction();
        try {
          $lastInsertId = ClientRoleModel::orderBy('client_role_id','DESC')->count() ? ClientRoleModel::orderBy('client_role_id','DESC')->first()->client_role_id + 1 : 1;
          $spatie_unique_name = trim($request->role_name).''.$lastInsertId;
          $saveData= array(
            'role_name'=>trim($request->role_name),
            'spatie_unique_name'=>$spatie_unique_name,
            'client_id'=>Auth::User()->client_id, 
            'created_by'=>Auth::User()->id
          );
          $data = ClientRoleModel::create($saveData);
          $data->save();
          $insertId = $data->client_role_id;
          if($insertId)
          {
            ActivityLog::create_activity_log('create', 'Client Role', $insertId);          
            $role = RoleModel::create(
            [
              'name' => $spatie_unique_name, 
              'detail' => $request->detail, 
              'dependent_role_id'=>$request->dependency_role,
              'guard_name'=>'web',
              'system_create'=>'n',
              'client_id'=>Auth::User()->client_id,
              'client_role_id'=>$insertId,
              'show_partial_data'=>$request->show_partial_data,
              'student_specific'=>($request->role_specific_user==2) ? 'y' : 'n',
              'is_teacher_spacific'=>($request->role_specific_user==3) ? 'y' : 'n',
            ]);
            $role->save();
            $roleInsertId = $role->id;
            ActivityLog::create_activity_log('create', 'Role', $roleInsertId);          
            DB::commit();
            Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Role')]));
            Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$data->role_name]));
            return redirect(Route('role.edit', $role->id));
          }
          else
          {
            DB::commit();
            Session::flash('error',trans('flash.AddErorr'));
            return redirect(Route('role.index'));
          }
        }
        catch(\Throwable  $e){ 
          
          DB::rollback(); 
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('role.index'));
        }
      }

    } else {
      $client_id = Auth::User()->client_id;
      $this->data['role_list'] = RoleModel::leftJoin('adm_trn_client_role as cr','cr.client_role_id','roles.client_role_id')
                                          ->where(function($join) use($client_id){
                                              $join->where('roles.client_id', '=' , Auth::User()->client_id);
                                          })
                                          ->where('roles.name','!=',$client_id)
                                          ->select('roles.id','roles.is_active','roles.system_create')
                                          ->selectRaw("if (roles.system_create = 'y',CONCAT(roles.name),cr.role_name) as role_name")
                                          ->orderBy('roles.system_create','asc')->orderBy('cr.client_role_id','desc')
                                          ->get();
        $formHtml = view(theme_admin.'.role.form_popup',$this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('role.create')]);
    }
  }

 
  public function edit(Request $request,$role_id)
  {
    if(!permissionCheck(['role_update','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    $this->data['getPerInfo'] = ClientRoleModel::getPerInfo($role_id);
    if($request->isMethod('post')){
      $validator = Validator::make($request->all(), [
        'role_name' => ['required'],
      ]);
      if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
      }    
      DB::beginTransaction();
      try {
        $saveClientRole = ClientRoleModel::where('client_role_id', $this->data['getPerInfo']->client_role_id)->first();
        $saveData=[
          'role_name'=>trim($request->role_name),
          'updated_by'=>Auth::User()->id
        ];
        $saveClientRole->update($saveData);
        ActivityLog::create_activity_log('update', 'Client Role', $this->data['getPerInfo']->client_role_id);          
        $data = RoleModel::where('client_role_id',$this->data['getPerInfo']->client_role_id)->first();
        $is_update = RoleModel::where('id',$data->id)->update(
          [
            'detail' => $request->detail,
            'dependent_role_id'=>$request->dependency_role,
            'show_partial_data'=>$request->show_partial_data,
            'student_specific'=>($request->role_specific_user==2) ? 'y' : 'n',
            'is_teacher_spacific'=>($request->role_specific_user==3) ? 'y' : 'n',
          ]
        );
        ActivityLog::create_activity_log('update', 'Role', $data->id);          
        if($saveClientRole->client_role_id || $is_update)
        {
          DB::commit();

          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Role')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$saveClientRole->role_name]));
          return redirect(Route('role.edit', $data->id));
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('role.index'));
        }
      }
      catch(\Throwable  $e){ 
        
        dd($e);
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('role.index'));
      }
    }
    $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.User').' '.__('adminstaticword.Role');
    $this->data['client_role'] = $UserRole = Auth::User()->role;
    $this->data['package_model'] = ModuleModel::getModel($UserRole);
    //dd($this->data['package_model']);



    $client_id = Auth::User()->client_id;

    $this->data['role_list'] = RoleModel::leftJoin('adm_trn_client_role as cr','cr.client_role_id','roles.client_role_id')
    ->where(function($join) use($client_id){
    $join->where('roles.client_id', '=' , Auth::User()->client_id);

    })
    ->where('roles.name','!=',$client_id)
    ->select('roles.id','roles.is_active','roles.system_create')
    ->selectRaw("if (roles.system_create = 'y',CONCAT(roles.name),cr.role_name) as role_name")
    ->orderBy('roles.system_create','asc')->orderBy('cr.client_role_id','desc')
    ->get();



 
    return view(theme_admin.'.role.form', $this->data);
    //return view('admin.role.edit',$this->data);
  }

  public function delete(Request $request,$role_id)
  {
    if(!permissionCheck(['role_delete','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->ajax()) 
    {
      DB::beginTransaction();
      try {
        $data = Role::findOrFail($request->id);
        $data2 = ClientRoleModel::findOrFail($data->client_role_id);
        $is_delete = RoleModel::deleteRole($role_id);
        if($is_delete)
        {
          ActivityLog::create_activity_log('delete', 'Role', $role_id);          
          DB::commit();
          return response()->json(['success' => trans('flash.Deleted',['module'=>__('adminstaticword.Role')]), 'success_details' => trans('flash.DeletedSuccessfully',['title'=>$data2->role_name])]);
        }
        else
        {
          return response()->json(['error' => trans('flash.DeletedError')]);
        }  
      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        return back();
      }
    }
  }

  /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_status(Request $request)
  {
    if(!permissionCheck(['role_update','All Permission'])) {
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
            $data = Role::findOrFail($request->id);
            $data2 = ClientRoleModel::findOrFail($data->client_role_id);
            $data->is_active = $request->status;
            $data->save();
            ActivityLog::create_activity_log('change status', 'Role', $request->id);          
            DB::commit();
            $status_change = ['module'=>__('adminstaticword.Role'),'title'=>$data2->role_name];
            return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }


  public function permission(Request $request,$role_id)
  {
    if($request->isMethod('post')){
      $validator = Validator::make($request->all(), [
        'role_name' => ['required',Rule::unique('adm_trn_client_role')->where('client_id',Auth::User()->client_id)],
      ]);
      if ($validator->fails()) {

        if($request->ajax())
        {
          return response()->json([

            'error' => $validator->errors()->all()

          ]);
        }
        else
        {



          
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
          
        }
      }

      
      DB::beginTransaction();
      try {


        /*Last id*/
        $lastInsertId = ClientRoleModel::orderBy('client_role_id','DESC')->count() ? ClientRoleModel::orderBy('client_role_id','DESC')->first()->client_role_id + 1 : 1;

        $spatie_unique_name = trim($request->role_name).''.$lastInsertId;

        $saveData=[
          'role_name'=>trim($request->role_name),
          'spatie_unique_name'=>$spatie_unique_name,
          'client_id'=>Auth::User()->client_id, 
          'created_by'=>Auth::User()->id
        ];

        $insertId = ClientRoleModel::insertGetId($saveData);


        //dd($insertId);

       

        if($insertId)
        {

          ActivityLog::create_activity_log('create', 'Create Role', $insertId);          
          $role = Role::create(['name' => $spatie_unique_name,'guard_name'=>'web','system_create'=>'n','client_id'=>Auth::User()->client_id,'client_role_id'=>$insertId]);
          $roleId = $role->id;
          ActivityLog::create_activity_log('create', 'Role', $roleId);          

          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('role.index'));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('role.index'));
        }

      }
      catch(\Throwable  $e){ 
       
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('role.index'));
      }
    }
    if(!permissionCheck(['roles_permission','All Permission'])) {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $this->data['getPerInfo'] = ClientRoleModel::getPerInfo($role_id);
    $this->data['client_role'] = $UserRole = Auth::User()->role;
    $this->data['package_model'] = ModuleModel::getModel($UserRole);
    $this->data['title']="Create new Role";
    return view('admin.role.permission',$this->data);

  }



  public function integratedQuestion(Request $request,$library_id)
  {

    $columnSort = array();
    $columnSort[0] =  [ 'targets' => 0, 'orderable'=> 0 ];
    $columnSort[1] =  [ 'targets' => 1, 'orderable'=> 1 ];
    $columnSort[2] =  [ 'targets' => 2, 'orderable'=> 2 ];
    $columnSort[3] =  [ 'targets' => 3, 'orderable'=> 3 ];

    

    $this->data['datatable_listing'] = 1;
    $this->data['dt_ordering'] = 1;
    $this->data['order'] =  1;
    $this->data['order_type'] = 'asc';
    $this->data['dt_fixed_columns'] = 1;
    $this->data['dt_ajax_url'] = route('library.integrated-question-ajax',$library_id);
    $this->data['columnSort'] =  $columnSort;
    $this->data['course_list'] = Course::getSelectOptionQBank();

    $QuestionCount = QuestionModel::count();

    $this->data['create_assignment_btn'] =  '<div class="create-btn pull-right"><select name="action_type" class="form-control js-example-basic-single"><option value="add">Add</option><option value="delete">Delete</option></select> <button class="btn btn-primary"> '. __('adminstaticword.Bulk').' '. __('adminstaticword.Action').'</button></div>';

    $this->data['create_assignment_btn_new'] = '';



    //dd($this->data['course_list']);

    $this->data['subject_option'] = SubjectModel::getSelectOptionQBank();
    $this->data['module_option'] = ModuleModel::getSelectOptionQBank();
    $this->data['chapter_option'] = ChapterModel::getSelectOptionQBank();
    $this->data['topic_option'] = TopicModel::getSelectOptionQBank();
    $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
    $this->data['question_difficulty_option'] = QuestionDifficultyModel::getSelectOptionQBank();
    $this->data['library_id'] = $library_id;
    return view('admin.library.integrated_question',$this->data);      
  }

  public function integratedQuestionAjax(Request $request,$library_id)
  {

    if($request->ajax()) {

      $column_list = [
          "1" => 'question_id',
          
          ];

      $order = (isset($_REQUEST['order']))?$_REQUEST['order'][0]:['column'=>1, 'dir'=>'desc'];
      //if($order['column']==1) $order['column'] = 2; // skip actions column while ordering
      $orderColumn = $column_list[$order['column']];

      $records = array();
      $records["data"] = array();

      /* 
       * Custom Actions
       */
      if ($request->input('customActionType') == "group_action") {
          $records["customActionStatus"] = "OK";
          $records["customActionMessage"] = "Group action has been successfully completed. Well done!";
      }

      $questions = new QuestionModel;
     
      $questions =$questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id')
          ->Join('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id')
          ->Join('adm_tran_library_course_subject as lcs',function($join) use ($library_id){
            $join->on('lcs.courses_id','tqt.courses_id')
            //->whereRaw("lcs.subject_id = tqt.subject_id OR lcs.subject_id IS NULL")
            ->whereRaw(DB::raw("(lcs.subject_id = tqt.subject_id OR lcs.subject_id IS NULL)"))
        
            ->where('lcs.library_id',$library_id);
          })

          ->leftJoin('adm_trn_library_integrate_question as qpiq',function($join) use ($library_id){
            $join->on('qpiq.question_id','adm_tran_question.question_id')->where('qpiq.library_id',$library_id);
          });

      if($request->input('module_id'))
      {
        $questions = $questions->where('tqt.module_id',$request->input('module_id'));
      }
      if($request->input('chapter_id'))
      {
        $questions = $questions->where('tqt.chapter_id',$request->input('chapter_id'));
      }
      if($request->input('topic_id'))
      {
        $questions = $questions->where('tqt.topic_id',$request->input('topic_id'));
      }


      
      if($request->input('question_difficulty_id'))
      {
        $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
      }

      if($request->input('subject_id'))
      {
        $questions = $questions->where('tqt.subject_id',$request->input('subject_id'));
      }

      if($request->input('course_id'))
      {
        $questions = $questions->where('tqt.courses_id',$request->input('course_id'));
      }


      if($request->input('question_type_id'))
      {
        $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
      }

      if($request->input('is_integrated') == 'Yes')
      {
        $questions =$questions->whereNotNull('qpiq.library_integrate_question_id'); 
      }
      else
      {
        $questions =$questions->whereNull('qpiq.library_integrate_question_id');
      }
     


      $preXhrDt = array();
       
      

      $iTotalRecords = $questions->count();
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

     
      $questions = $questions->orderBy($orderColumn, $order['dir'])->limit($iDisplayLength)->offset($iDisplayStart)->select('adm_tran_question.*','qutype.name as qutype_name')->groupBy('adm_tran_question.question_id')->get();

      //print_r($questions);die;
      $i = $iDisplayStart;
      $status_list = [
      'on' => ['color'=>'green','label'=>'Active'],
      'off' => ['color'=>'red','label'=>'Inactive'],
      ];

      foreach ($questions as $key => $question) {

          $actions = "";
          $view = "";
          $edit ="";
          $delete = "";
          $move = "";
          $status = $status_list[$question->status];
          

            $view .='<a data-toggle="modal" data-target="#myModalJ" class="btn btn-success btn-sm view_qustion" href="#" model-data="'.$question->question_id.'">
             <i class="fa fa-binoculars" aria-hidden="true"></i></a>';

            $edit .= '<a class="btn btn-primary btn-sm" href="'.route('question.edit',$question->question_id) .'">
            <i class="glyphicon glyphicon-pencil"></i></a>';

            $delete .= '<form  method="post" action="'.route('question.delete',$question->question_id).'" data-parsley-validate class="form-horizontal form-label-left">
             '.csrf_field().' 
            <button  type="submit" name="submit" value="submit" class="btn btn-danger" onclick="return confirm("Delete This Question..?") ><i class="fa fa-fw fa-trash-o"></i></button>
            </form>';


            $move .='<a data-toggle="modal" data-target="#myModalJ" class="btn btn-warning btn-sm move" href="#" model-data="'.$question->question_id.'">
             <i class="fa fa-share" aria-hidden="true"></i></a>';

            
          $records["data"][] = [ 
            $key+1,
            '<h5>'.$question->qutype_name.'</h5><br><div class="math-equation">'.Utils::getReadModeStrOnly(strip_tags($question->question_txt)).'</div>',
           
            $view,
    
            '<input type="checkbox" class="checkBox" name="per_option[]" value="'.$question->question_id.'">'
         
          ];
      }

      $records["draw"] = $sEcho;
      $records["recordsTotal"] = $iTotalRecords;
      $records["recordsFiltered"] = $iTotalRecords;

     return response()->json($records);
    }
  }

  public function bulkAddRemove(Request $request,$library_id)
  {

   
    if($request->action_type == 'add')
    {
     
      $validator = Validator::make($request->all(), [
        'per_option' => 'required',
        //'abc'=>'required'
      ]);
      if ($validator->fails()) {
    

        if($request->ajax())
        {
          return response()->json([

            'error' => $validator->errors()->all()

          ]);
        }
        else
        {
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
          
        }
      }


      DB::beginTransaction();
      try {
        

          $question_id_array = $request->input('per_option');
          $saveData = array();
          foreach ($question_id_array as $key => $value) {
            $checkData=[
              'library_id'=>$library_id,
              'question_id'=>$value,
            ];
            $have_data = LibraryIntegrateQuestionModel::where($checkData)->count();

            if($have_data == 0)
            {
              $saveData[]=[
                'library_id'=>$library_id,
                'question_id'=>$value,
                'client_id'=>1, 
                'created_by'=>Auth::User()->id
              ];
            }
           
          }
          $insertId = 0;
          if(!empty($saveData))
          {
            $insertId = LibraryIntegrateQuestionModel::insert($saveData);
          }
         
        


        if($insertId)
        {
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('library.integrated-question',$library_id));
          }
         
        }
        else
        {

          Session::flash('delete',trans('flash.AddErorr'));
          return redirect(Route('library.integrated-question',$library_id));
        }


      }catch(\Throwable  $e){ 
   
        DB::rollback(); 
        return back();
      }
    }

    else if($request->action_type == 'delete')
    {
     
      $validator = Validator::make($request->all(), [
        'per_option' => 'required',
        //'abc'=>'required'
      ]);
      if ($validator->fails()) {
    

        if($request->ajax())
        {
          return response()->json([

            'error' => $validator->errors()->all()

          ]);
        }
        else
        {
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
          
        }
      }


      DB::beginTransaction();
      try {
        

          $question_id_array = $request->input('per_option');
          $saveData = array();
          foreach ($question_id_array as $key => $value) {
            $checkData=[
              'library_id'=>$library_id,
              'question_id'=>$value,
            ];
            $is_delete = LibraryIntegrateQuestionModel::where($checkData)->delete();
          }

         
        


        if($is_delete)
        {
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return redirect(Route('library.integrated-question',$library_id));
          }
         
        }
        else
        {
          
          Session::flash('delete',trans('flash.DeletedError'));
          return redirect(Route('library.integrated-question',$library_id));
        }


      }catch(\Throwable  $e){ 
    
        DB::rollback(); 
        return back();
      }
    }
    else
    {

      Session::flash('delete',trans('flash.AddErorr'));
      return redirect(Route('library.integrated-question',$library_id));

    }
  }

  public function removeIntegratedQuestion(Request $request,$library_integrate_question_id)
  {

    if($request->isMethod('post'))
    {
      $per_info=LibraryIntegrateQuestionModel::find($library_integrate_question_id);
      DB::beginTransaction();
      try {
        $is_delete = LibraryIntegrateQuestionModel::deleteIntegrate($library_integrate_question_id);

        if($is_delete)
        {
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return redirect(Route('library.integrated-question',$per_info->library_id));

          }
        }
        else
        {
          Session::flash('error',trans('flash.DeletedError'));
          return redirect(Route('library.integrated-question',$per_info->library_id));
        }  

      }
      catch(\Throwable  $e){ 
       
        DB::rollback(); 
        return back();
      }
    }
    else
    {
      Session::flash('error',trans('flash.DeletedError'));
      return redirect(Route('library'));
    };

  }

  public function permissionUpdate(Request $request, $role_id)
  {
    //DB::beginTransaction();
    try {
      if(isset($request->permission)) {
        $permissions = json_decode($request->permission, true);
        $permission_add = [];
        $permission_remove = [];
        foreach($permissions as $permission)
        {
          if($permission['checked']) {
            $this->permissionAdd_avik($role_id,$permission['permission_id']);
          } else {
            $this->permissionRemove_avik($role_id,$permission['permission_id']);
          }
        }
        DB::commit();
        return response()->json(['success' => trans('flash.Updated',['module'=>__('adminstaticword.Permission')])]);
      }
    }
    catch(\Throwable  $e){ 
      
      DB::rollback(); 
     return false;
    }
  }

  public function permissionAdd_avik($role_id, $permission_id)
  {
    $input['role_id'] = $role_id;
    $input['permission_id'] = $permission_id;
    $isExist = RoleHasPermissionsModel::where(['permission_id'=>$permission_id,'role_id'=>$role_id])->exists();
    if(!$isExist)
    {
      $insertId = RoleHasPermissionsModel::insertGetId($input);
      $parent_id = PermissionsModel::where('id',$permission_id)->first()->parents_id;
      /*give parent permission on this role*/
      if(!RoleHasPermissionsModel::where(['permission_id'=>$parent_id,'role_id'=>$role_id])->exists())
      {
        $input['permission_id'] = $parent_id;
        $input['role_id'] = $role_id;
        $insertId = RoleHasPermissionsModel::insertGetId($input);
      }
      ActivityLog::create_activity_log('create', 'Role Permissions', $insertId);          
    }
  }


  public function permissionAdd(Request $request)
  {

      

      DB::beginTransaction();
      try {

        $input['permission_id'] = $request->permission_id;
        $input['role_id'] = $request->role_id;


        

        $insertId = RoleHasPermissionsModel::insertGetId($input);
        ActivityLog::create_activity_log('create', 'Role Permissions', $insertId);          

        /*get parent id*/

        $parent_id = PermissionsModel::where('id',$request->permission_id)->first()->parents_id;


        /*check parent have permission on role*/
        $haveParentpermission = RoleHasPermissionsModel::where(['permission_id'=>$parent_id,'role_id'=>$request->role_id])->count();

        /*give parent permission on this role*/
        if($haveParentpermission==0)
        {

          $input['permission_id'] = $parent_id;
          $input['role_id'] = $request->role_id;




          $insertId = RoleHasPermissionsModel::insertGetId($input);

        }


    




        if($insertId)
        {

          ActivityLog::create_activity_log('create', 'Role Permissions', $insertId);          

          DB::commit();


          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('client.accessPermission',$client_id));
          }
        }
        else
        {
          return false;
        }


      }
      catch(\Throwable  $e){ 
     
        DB::rollback(); 
        return false;
      }



  }

  public function permissionRemove_Avik($role_id, $permission_id)
  {
    $input['role_id'] = $role_id;
    $input['permission_id'] = $permission_id;
    $isExist = RoleHasPermissionsModel::where(['permission_id'=>$permission_id,'role_id'=>$role_id])->exists();
    if($isExist)
    {
      $isDelete = RoleHasPermissionsModel::where($input)->delete();
      ActivityLog::create_activity_log('delete', 'Role Has Permissions', '-100');          
    }   
  }

  public function permissionRemove(Request $request)
  {

    DB::beginTransaction();
    try {




      $input['permission_id'] = $request->permission_id;
      $input['role_id'] = $request->role_id;
      

      $isDelete = RoleHasPermissionsModel::where($input)->delete();
 




      if($isDelete)
      {

        ActivityLog::create_activity_log('create', 'Role Has Permissions', '-100');          


        DB::commit();


        if($request->ajax())
        {
          return true;
        }
        else
        {
          Session::flash('success',trans('flash.AddedSuccessfully'));
          return redirect(Route('client.accessPermission',$client_id));
        }
      }
      else
      {
        return false;
      }


    }
    catch(\Throwable  $e){ 
   
      DB::rollback(); 
     return false;
    }
    
  }

  // public function updateUserLastlogin(Request $request,$academic_structure_user_role_id)
  // {

  //  // dd($academic_structure_user_role_id);

  //   $sur_info=DB::table('adm_trn_academic_structure_user_role as sur')->where('sur.academic_structure_user_role_id',$academic_structure_user_role_id)->first();
  //  // dd($sur_info);


  //   $user_id =  Auth::User()->id;

  //   $data = Role::where('id',$sur_info->role_id)->first();
  //   $new_data = ClientRoleModel::where('spatie_unique_name', $data->name)->first();
  //   $user_type = 'op';

  //   if($data->is_teacher_spacific == 'y')
  //   {
  //     $user_type = 't';
  //   }
  //   else if($data->student_specific == 'y')
  //   {
  //     $user_type = 's';
  //   }

    
  //   //$user = User::find($user_id);

  //   //dd(['last_login_role'=>$data->name,'last_login_auth_struct'=>$sur_info->academic_struct_id]);

    
  //   User::where('id',$user_id)->update(['last_login_role'=>$data->name,'last_login_auth_struct'=>$sur_info->academic_struct_id,'user_type'=>$user_type]);

  //   //dd();
  //   Session::flash('success', trans('flash.UpdatedSuccessfully',['title'=>$new_data['role_name']]));
  //   return redirect(Route('admin.index'));
  // }

  public function updateUserLastlogin(Request $request, $academic_structure_user_role_id)
{
    DB::beginTransaction();
    try {
        $user_id = Auth::User()->id;
        $user = User::where('id', $user_id)->first();
        $user_type = Auth::user()->user_type;
        $suppot_user_type = Auth::user()->suppot_user_type;
        
        $sur_info = AcademicStructureUserRoleModel::where('academic_structure_user_role_id', $academic_structure_user_role_id)
            ->first();

        if (!$sur_info) {
            throw new Exception('Academic structure user role not found');
        }

        $role = Role::where('id', $sur_info->role_id)->first();
        $new_data = ClientRoleModel::where('spatie_unique_name', $role->name)->first();

        $input = array(
            'last_login_auth_struct' => $sur_info->academic_struct_id,
            'last_login_role' => $role->name,
        );

        if ($user_type == "c" || $suppot_user_type == "c") {
            $input['suppot_user_type'] = "c";
        }

        // Check role nature
        if (RoleModel::where('id', $sur_info->role_id)->where('student_specific', 'y')->count()) {
            $input['user_type'] = 's';
        } else if (RoleModel::where('id', $sur_info->role_id)->where('is_teacher_spacific', 'y')->count()) {
            $input['user_type'] = 't';
        } else {
            $input['user_type'] = 'op';
        }

        $isUpdate = $user->update($input);

        if ($isUpdate) {
            ActivityLog::create_activity_log('update', 'Users', $user_id);          
            DB::commit();
            
            // Call stored procedure
            DB::select('call parent_to_child_account_structure(' . Auth::User()->id . ')');

            if (Auth::User()) {
                $result = User::select('users.last_login_role', 'cr.role_name', 'ats.name')
                    ->join('roles as r', DB::raw('BINARY r.name'), '=', DB::raw('BINARY users.last_login_role'))
                    ->join('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'r.client_role_id')
                    ->join('adm_tran_academic_struct as ats', 'ats.academic_struct_id', '=', 'users.last_login_auth_struct')
                    ->where('users.id', Auth::User()->id);

                if ($result->count() > 0) {
                    $result = $result->first();
                    Session::put('current_role', $result->role_name);
                    Session::put('current_academic_struct', $result->name);
                } else {
                    session(['current_role' => 'Client']);
                }
            }

            Session::flash('success', trans('flash.UpdatedSuccessfully', ['title' => $new_data['role_name']]));
            return redirect(Route('admin.index'));
        } else {
            throw new Exception('Failed to update user');
        }
    } catch (Exception $e) {
        DB::rollback();
        Session::flash('error', $e->getMessage());
        return back();
    }
}
       
}
