<?php

namespace App\Http\Controllers;

use App\User;
use App\Allstate;
use App\Allcity;
use App\Allcountry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
use Hash;
use Session;
use Image;
use Auth;


use Cookie;
use Validator;
use App\Setting;

use App\common\Utils;

use DB;

use App\ClientModel;
use App\PackageModel;
use App\ClientPackageModel;
use App\PermissionsModel;
use App\ModuleModel;
use Carbon\Carbon;
use App\RoleModel;
use App\AcademicGroupModel;
use App\ClientSettingsValueModel;
use App\Models\ActivityLog;
use DataTables;

use GuzzleHttp;
use Laravel\Passport\Client;
use App\Helpers\ImageHelper;


class ClientController extends Controller
{

  public function __construct()
  {
    return $this->middleware('auth');
  }
  



  public function index(Request $request)
  {
    // if(!(Gate::check('All Permission') || Gate::check('client.index')))
    // {

    //   return redirect()->back()->withErrors(trans('flash.NoPermission'));
      
    // }
    if ($request->ajax()) {
      try
      {
        $clients = ClientModel::where('parent_client_id',Auth::User()->client_id);
        if($request->name)
        {
          $clients =$clients->where('name','like','%'.$request->name.'%');
        }
        //$clients = $clients->selectRaw("client_id, name,code,active_from,active_to, is_active");
        return DataTables::of($clients)
              ->addIndexColumn()
              // ->addColumn('name', function($row){
              //   $name = '<a href="'.route('courseprogram.assign_course_list',$row->program_id).'" class=""  data-title="'. __("adminstaticword.View") .' '. __('adminstaticword.Details').'">'.$row->name.'</a>';
              //   return $name;
              // })
              ->addColumn('action', function($row){
                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">
                              <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->client_id.'" data-action="'.route('client.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                              <div class="dropdown-divider"></div>';

                              // $btn.= '<a href="'.route('client.assignStudent',$row->client_id).'" class="dropdown-item change-status"  data-action="'.route('client.assignStudent',$row->client_id).'" data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.Semester').'">Assign Student</a>
                              // <div class="dropdown-divider"></div>';
                              
                              $btn.= '<form class="form-delete" id="form_delete_'.$row->client_id.'" data-title="'.$row->name.'" action="'.route("client.delete",$row->client_id).'" method="post">
                              '.csrf_field().'
                              <button type="submit" class="dropdown-item text-danger">Delete</button>
                              </form>
                            </div>
                          </div>';
                //if(permissionCheck(['course.program.update','All Permission'])){
                  $btn.= '<a href="'.route('client.edit',$row->client_id).'" class="btn btn-sm btn-icon item-edit form-open" data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.Client').'"><i class="text-primary ti ti-pencil"></i></a>';
                  if($row->completed_step==3){
                    $btn.= '<a href="'.route('client.view',$row->client_id).'" class="btn btn-sm btn-icon item-edit form-open" data-title="'. __("adminstaticword.view") .' '. __('adminstaticword.Client').'"><i class="text-primary ti ti-eye"></i></a>';
                  }
                //}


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

      // if(!(Gate::check('All Permission') || Gate::check('course.program.index')))
      // {
      //   return redirect()->back()->withErrors(trans('flash.NoPermission'));
      // }
      return view('admin_new.client.index');
    }

    // $columnSort = array();
    // $columnSort[0] =  [ 'targets' => 0, 'orderable'=> 0 ];
    // $columnSort[1] =  [ 'targets' => 1, 'orderable'=> 1 ];
    // $columnSort[2] =  [ 'targets' => 2, 'orderable'=> 2 ];
    // $columnSort[3] =  [ 'targets' => 3, 'orderable'=> 3 ];
    // $columnSort[4] =  [ 'targets' => 4, 'orderable'=> 4 ];
    // $columnSort[5] =  [ 'targets' => 5, 'orderable'=> 5 ];
    

    // $this->data['datatable_listing'] = 1;
    // $this->data['dt_ordering'] = 1;
    // $this->data['order'] =  1;
    // $this->data['order_type'] = 'asc';
    // $this->data['dt_fixed_columns'] = 1;
    // $this->data['dt_ajax_url'] = route('client.getAjax');
    // $this->data['columnSort'] =  $columnSort;

    // $clientCount = ClientModel::where('parent_client_id',Auth::User()->client_id)->count();
    // $this->data['create_btn'] = $clientCount ? '<div class="create-btn pull-right"><a href="'.route('client.create').'" class="btn btn-primary"><i class="fa fa-user-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Client').'</a></div>' : '';
    // return view('admin.client.index',$this->data);      
  }


  public function getAjax(Request $request)
  {

    if($request->ajax()) {
          $column_list = [
              "1" => 'client_id',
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
  
          $client = new ClientModel;

          //$clientList = $client->where('code',)
         
          $preXhrDt = array();


          $client = $client->where('parent_client_id',Auth::User()->client_id);
           
          $clientInfo = $client->get();

  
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
  
         
          $clientInfoList = $client->orderBy($orderColumn, $order['dir'])->limit($iDisplayLength)->offset($iDisplayStart)->get();

          //print_r($questions);die;
          $i = $iDisplayStart;
          $status_list = [
            'y' => ['color'=>'green','label'=>'<span class="label label-success">Active</span>'],
            'n' => ['color'=>'red','label'=>'<span class="label label-danger">Inactive</span>'],
          ];


          foreach ($clientInfoList as $key => $listRecode) {

              $actions = "";

              $edit ="";
              $delete = "";
           
              $status = $status_list[$listRecode->is_active];
              
                $edit .= '<a class="btn btn-primary" href="'.route('client.edit',$listRecode->client_id ) .'">
                <i class="glyphicon glyphicon-pencil"></i></a>';

                $delete .= '<form  method="post" action="'.route('client.delete',$listRecode->question_id).'" data-parsley-validate class="form-horizontal form-label-left">
                 '.csrf_field().' 
                <button  type="submit" name="submit" value="submit" class="btn btn-danger" onclick="return confirm("Delete This Question..?") ><i class="fa fa-trash-o"></i></button>
                </form>';


              

                
              $records["data"][] = [ 
               

                $listRecode->client_id,
               
                $listRecode->name,

                $listRecode->code,


                $listRecode->active_from ? Carbon::createFromFormat('Y-m-d H:i:s',$listRecode->active_from)->format('d-m-Y H:i:s') : null,

                $listRecode->active_to ? Carbon::createFromFormat('Y-m-d H:i:s',$listRecode->active_to)->format('d-m-Y H:i:s') : null,

                $status_list[$listRecode->is_active]['label'],
                
                //Utils::getReadModeStr($question->question_txt),
                //$question->qutype_name,
                //'<span class="bg-'.$status["color"].' bg-font-'.$status["color"].'">'.$status["label"].'</span>',               

               
                $edit.' '.$delete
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
      if ($request->isMethod('post')) {
          $rules = [
              'name' => 'required|max:30',
              'active_from' => 'required',
              'active_to' => 'required',
              // 'primary_color' => 'max:25',
              // 'secondary_color' => 'max:25'   
          ];
 
          // Define image validation rules
          $imageRules = [
              'image' => 'image|mimes:jpeg,jpg,png,gif|max:2000'
          ];
 
          // Check each file upload and merge validation rules
          if ($request->file('logomark')) {
              $rules = array_merge($rules, ['logomark' => $imageRules['image']]);
          }
 
          if ($request->file('logo_2')) {
              $rules = array_merge($rules, ['logo_2' => $imageRules['image']]);
          }
 
          if ($request->file('full_logo')) {
              $rules = array_merge($rules, ['full_logo' => $imageRules['image']]);
          }
 
          if ($request->file('fav_icon')) {
              $rules = array_merge($rules, ['fav_icon' => $imageRules['image']]);
          }
          if ($request->file('mobile_logo')) {
              $rules = array_merge($rules, ['mobile_logo' => $imageRules['image']]);
          }

          $validator = Validator::make($request->all(), $rules);
 
          if ($validator->fails()) {
              if ($request->ajax()) {
                  return response()->json([
                      'error' => $validator->errors()->all()
                  ]);
              } else {
                  return redirect()->back()->withErrors($validator)->withInput();
              }
          }
 
          DB::beginTransaction();
      try {
 
        // dd($request->input());
 
 
        $getCode = $this->getCode(Auth::User()->client_id);

        // Default file path
        $defaultFile = public_path('images/logo/Frame_15.png');

        
    
        $saveData = [
          'parent_client_id'=>Auth::User()->client_id,
          'code'=>$getCode,
          'name'=>$request->input('name'),
 
          'is_active'=>$request->input('status') == 1 ? 'y' : 'n',
 
          'active_from'=>$request->active_from ? Carbon::createFromFormat('d-m-Y H:i',$request->active_from)->format('Y-m-d H:i:0') : null,
 
          'active_to'=>$request->active_to ? Carbon::createFromFormat('d-m-Y H:i',$request->active_to)->format('Y-m-d H:i:0') : null,
 
          'details'=>$request->input('detail'),
 
          // 'primary_color'=>$request->input('primary_color'),
          // 'secondary_color'=>$request->input('secondary_color'),
          // 'logomark'=>$filename1,
          // 'logo_2'=>$filename2,
          // 'full_logo'=>$filename3,
          // 'fav_icon'=>$filename4,
          
          'copyright'=>$request->input('copyright'),
          'parent_domain' => $request->input('parent_domain'),
          'completed_step' =>1,
          'help_email' => $request->input('help_email'),
          'created_by'=>Auth::User()->id
        ];
        if(permissionCheck(['sub_domain','All Permission']))
        {
          $saveData['domain'] = $request->input('domain');
        }
        //Insert exam configuration data and return insert id
        $insertId = ClientModel::insertGetId($saveData);
 
        if($insertId)
        {
          //Create Account Structure Group by Client ID
          $input = [
            'client_id'   =>  $insertId,
            'name'        =>  $request->input('name'),
            'description' =>  $request->input('name'),
            'created_by'  =>  Auth::User()->id,
          ];
          $insertAcademicId = AcademicGroupModel::insertGetId($input);
          ActivityLog::create_activity_log('create', 'Academic Group', $insertAcademicId);

          $settinginput = [
            'client_id'   =>  $insertId,
            'created_by'  =>  Auth::User()->id,
          ];

          $insertClientSettingsId = ClientSettingsValueModel::insertGetId($settinginput);
          ActivityLog::create_activity_log('create', 'Client Settings Value', $insertClientSettingsId);
 
          DB::commit();

          // Process logomark
          $filename1 = $request->file('logomark')
          ? ImageHelper::file_upload_with_prefix($request->file('logomark'), 'client_logo', 'l1')
          : ImageHelper::copyDefaultFile($defaultFile, 'client_logo','l1');

          // Process logo_2
          $filename2 = $request->file('logo_2')
              ? ImageHelper::file_upload_with_prefix($request->file('logo_2'), 'client_logo', 'l2')
              : ImageHelper::copyDefaultFile($defaultFile, 'client_logo','l2');

          // Process full_logo
          $filename3 = $request->file('full_logo')
              ? ImageHelper::file_upload_with_prefix($request->file('full_logo'), 'client_logo', 'l3')
              : ImageHelper::copyDefaultFile($defaultFile, 'client_logo','l3');

          // Process fav_icon
          $filename4 = $request->file('fav_icon')
            ? ImageHelper::file_upload_with_prefix($request->file('fav_icon'), 'client_logo', 'l4')
            : ImageHelper::copyDefaultFile($defaultFile, 'client_logo','l4');

          $filename5 = $request->file('mobile_logo')
              ? ImageHelper::file_upload_with_prefix($request->file('mobile_logo'), 'client_logo', 'l5')
              : ImageHelper::copyDefaultFile($defaultFile, 'client_logo','l5');

            $saveInput =[
          'logomark' => $filename1,
          'logo_2' => $filename2,
          'full_logo'=>$filename3,
          'fav_icon'=>$filename4,
          'mobile_logo' => $filename5,
        ];

        $insertclientlogo = ClientModel::where('client_id',$insertId)->update($saveInput);
        ActivityLog::create_activity_log('create', 'Clients', $insertId);

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Client')]));
            Session::flash('success_details', trans('flash.AddedSuccessfully', ['title' => $saveData['name']]));
            if(Auth::User()->client_id ==1)
            {
              //return redirect(Route('client.package',$insertId));
              return redirect(Route('client.user',$insertId));
            }
            else
            {
              return redirect(Route('client.user',$insertId));
            }
            
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('client.created'));
        }
      }
      catch(\Throwable  $e){
        dd($e);
        DB::rollback();
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('client.index'));
      }
    }
    $settings = Setting::first();

    $client_dimensions = [
        'mobile_logo' => $settings->client_mobile_logo_dimension ?? '',
        'logomark'    => $settings->client_logomark_dimension ?? '',
        'logo_2'      => $settings->client_logo_2_dimension ?? '',
        'full_logo'   => $settings->client_full_logo_dimension ?? '',
        'fav_icon'    => $settings->client_fav_icon_dimension ?? '',
    ];


    $this->data['client_dimensions'] = $client_dimensions;
 
      return view('admin_new.client.add', $this->data);
  } 

  public function edit(Request $request, $client_id)
  {
        $this->data['cities'] = Allcity::all();
        $this->data['states'] = Allstate::all();
        $this->data['countries'] = Allcountry::all();

        $this->data['client_per_info'] = ClientModel::find($client_id);
        $this->data['active_tab'] = 1;
        $clientdata = ClientModel::find($client_id);

        if ($request->isMethod('post')) {
          $rules = [
              'name' => 'required|max:30',
              'active_from' => 'required',
              // 'primary_color' => 'max:25',
              // 'secondary_color' => 'max:25'
              'code' => 'required'  
          ];

          // Define image validation rules
          $imageRules = [
              'image' => 'image|mimes:jpeg,jpg,png,gif|max:2000'
          ];

          // Check each file upload and merge validation rules
          if ($request->file('logomark')) {
              $rules = array_merge($rules, ['logomark' => $imageRules['image']]);
          }

          if ($request->file('logo_2')) {
              $rules = array_merge($rules, ['logo_2' => $imageRules['image']]);
          }

          if ($request->file('full_logo')) {
              $rules = array_merge($rules, ['full_logo' => $imageRules['image']]);
          }

          if ($request->file('fav_icon')) {
              $rules = array_merge($rules, ['fav_icon' => $imageRules['image']]);
          }

          if ($request->file('mobile_logo')) {
              $rules = array_merge($rules, ['mobile_logo' => $imageRules['image']]);
          }


          $validator = Validator::make($request->all(), $rules);

          if ($validator->fails()) {
              if ($request->ajax()) {
                  return response()->json([
                      'error' => $validator->errors()->all()
                  ]);
              } else {
                  return redirect()->back()->withErrors($validator)->withInput();
              }
          }

                DB::beginTransaction();
      try {

        //dd($request->input());

        $getCode = $this->getCode(Auth::User()->client_id);

        $filename1 = $filename2 = $filename3 = $filename4 = $filename5 = '';
        if($request->file('logomark')){
            $file = $request->file('logomark');
            $filename1 = ImageHelper::file_upload_with_prefix($file,'client_logo','l1',$clientdata->logomark);

        }

        if($request->file('logo_2')){
          $file = $request->file('logo_2');
          $filename2 = ImageHelper::file_upload_with_prefix($file,'client_logo','l2',$clientdata->logo_2);

        }

        if($request->file('full_logo')){
          $file = $request->file('full_logo');
          // Convert file to base64
          $base64File = base64_encode(file_get_contents($file->getPathname()));
          $filename3 = ImageHelper::file_upload_with_prefix($file,'client_logo','l3',$clientdata->full_logo);
          // try {
          //   $client = new GuzzleHttp\Client();
          //   $auth_client = Client::find(2);
          //   $response = $client->post(CENTRAL_DOMAIN . '/api/arivoo/uploadClientLogo', [
          //     'headers' => [
          //         'Accept' => 'application/json',
          //         'Content-Type' => 'application/json',
          //     ],
          //     'json' => [
          //         'client_id' => $auth_client->id,
          //         'client_secret' => $auth_client->secret,
          //         'lmsClientId' => $clientdata->code,
          //         'filename' => $filename3,
          //         'clientLogo' => $base64File, // Send base64 string
          //     ],
          //   ]);  
          // } catch (\GuzzleHttp\Exception\RequestException $e) {
          //     dd(
          //         'Error Message: ' . $e->getMessage(),
          //         'Response: ' . ($e->getResponse() ? $e->getResponse()->getBody()->getContents() : 'No response')
          //     );
          // }
        }

        if($request->file('fav_icon')){
          $file = $request->file('fav_icon');
          $filename4 = ImageHelper::file_upload_with_prefix($file,'client_logo','l4',$clientdata->fav_icon);

        }

        if($request->file('mobile_logo')){
            $file = $request->file('mobile_logo');
            $filename5 = ImageHelper::file_upload_with_prefix($file, 'client_logo', 'l5', $clientdata->mobile_logo);
        }


        $saveData = [
          'parent_client_id'=>Auth::User()->client_id,
          'code' => $request->input('code'),
          //'code'=>$getCode,
          'name'=>$request->input('name'),

          'is_active'=>$request->input('status') == 1 ? 'y' : 'n',

          'active_from'=>$request->active_from ? Carbon::createFromFormat('d-m-Y H:i',$request->active_from)->format('Y-m-d H:i:0') : null,

          'active_to'=>$request->active_to ? Carbon::createFromFormat('d-m-Y H:i',$request->active_to)->format('Y-m-d H:i:0') : null,

          'details'=>$request->input('detail'),
          'completed_step' =>1,
          'created_by'=>Auth::User()->id,
          'copyright'=>$request->input('copyright'),
          'parent_domain' => $request->input('parent_domain'),
          'help_email' => $request->input('help_email'),

          'width_demo_data'=>$request->input('width_demo_data') == 1 ? 'y' : 'n',

          'release_status'=>$request->input('release_status') == 1 ? 'y' : 'n',

          // 'primary_color'=>$request->input('primary_color'),
          // 'secondary_color'=>$request->input('secondary_color'),
          
        ];

        if(permissionCheck(['sub_domain','All Permission']))
        {
          $saveData['domain'] = $request->input('domain');
        }

        if($filename1!=''){
          $saveData['logomark']=$filename1;
        }

        if($filename2!=''){
          $saveData['logo_2']=$filename2;
        }

        if($filename3!=''){
          $saveData['full_logo']=$filename3;
        }

        if($filename4!=''){
          $saveData['fav_icon']=$filename4;
        }

        if($filename5!=''){
          $saveData['mobile_logo']=$filename5;
        }
        

        //Insert exam configuration data and return insert id
        $insertId = ClientModel::where('client_id',$client_id)->update($saveData);

        ActivityLog::create_activity_log('update', 'Clients', $client_id);
       
       
        if($insertId)
        {
          //Create Account Structure Group by Client ID
          $update = [
            'client_id'   =>  $client_id,
            'name'        =>  $request->input('name'),
            'description' =>  $request->input('name'),  
            'updated_by'  =>  Auth::User()->id
          ];
          AcademicGroupModel::where('client_id',$client_id)->update($update);
          $insertAcademicId = AcademicGroupModel::where('client_id',$client_id)->pluck('academic_group_id')->first();
          ActivityLog::create_activity_log('update', 'Academic Group', $insertAcademicId);

          DB::commit();
          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Client')]));
            Session::flash('success_details', trans('flash.UpdatedSuccessfullyClientInfo', ['title' => $saveData['name']]));
            if(Auth::User()->role ==1)
            {
              return redirect(Route('client.package',$client_id));
            }
            else
            {
              return redirect(Route('client.user',$client_id));
            }
            
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('client.created'));
        }
      }
      catch(\Throwable  $e){ //dd($e->getMessage());

       
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('client.index'));
      }
    }
    $settings = Setting::first();

    $client_dimensions = [
        'mobile_logo' => $settings->client_mobile_logo_dimension ?? '',
        'logomark'    => $settings->client_logomark_dimension ?? '',
        'logo_2'      => $settings->client_logo_2_dimension ?? '',
        'full_logo'   => $settings->client_full_logo_dimension ?? '',
        'fav_icon'    => $settings->client_fav_icon_dimension ?? '',
    ];




    $this->data['client_dimensions'] = $client_dimensions;
    
    
      return view('admin_new.client.edit', $this->data);
  }

  public function user(Request $request,$client_id)
  {
    // $this->data['cities'] = Allcity::all();
    // $this->data['states'] = Allstate::all();
    $this->data['countries'] = Allcountry::all();
    $this->data['client_per_info'] = ClientModel::find($client_id);

    $this->data['user_info'] = User::getClientUser($client_id);
 
    if($this->data['user_info']){
      $country_id = $this->data['user_info']->country_id;
      $this->data['states'] = Allstate::where('country_id',$country_id)->get();

      $state_id = $this->data['user_info']->state_id;
      $this->data['cities'] = Allcity::where('state_id',$state_id)->get();
    }else{
      $this->data['states'] =[];
      $this->data['cities'] = [];
    }


    
    $this->data['active_tab'] = 2;




    if($request->isMethod('post')) {

      $rules = [
        'fname' => 'required|min:2|max:20',
        'lname' => 'required|min:2|max:20',
        'mobile' => 'required|regex:/[0-9]{9}/',
        //'email' => 'required|unique:users,email',
        //'password' => 'required|min:6|max:20',
        //'username' => 'required|max:10|min:3',
        'country_id' => 'required',
        'state_id' => 'required',
        'city_id' => 'required',
        'pin_code' => 'required',
        'address' => 'max:120'
        
      ];

      if($this->data['user_info']){
        $rules += [
          'username' => 'required|min:3|unique:users,username,'.$this->data['user_info']->id,
          'email' => 'required|unique:users,email,'.$this->data['user_info']->id,
        ];

      }else{
        $rules += [
          'username' => 'required|min:3|unique:users,username',
          'email' => 'required|unique:users,email',
          'password' => 'required|min:8|max:20'
        ];
      }

      $validator = Validator::make($request->all(), $rules);
      if ($validator->fails()) {
        if($request->ajax())
        {
          return response()->json([
            'error' => $validator->errors()->all()
          ]);
        }
        else
        {
          return redirect()->back()->withErrors($validator)->withInput();
        }
      }
      DB::beginTransaction();
      try {



        $insertId= 0;

        if($this->data['user_info'])
        {

          $input['fname']=$request->input('fname');
          $input['lname']=$request->input('lname');
          $input['full_name']=$input['fname'].' '.$request->input('lname');
          $input['email']=$request->input('email');
          $input['mobile']=$request->input('mobile');
          //$input['username']=$request->input('username');
          $input['address']=$request->input('address');
          $input['country_id']=$request->input('country_id');
          $input['state_id']=$request->input('state_id');
          $input['city_id']=$request->input('city_id');
          $input['pin_code']=$request->input('pin_code');
          $input['detail']=$request->input('detail');

          if(Str::length($request->password) >=8){
            $input['password'] = Hash::make($request->password);
          }

          $data = User::where('id',$this->data['user_info']->id)->update($input);

          ClientModel::where('client_id',$client_id)->update(['completed_step'=>2]);
          ActivityLog::create_activity_log('update', 'Clients', $client_id);

          /*Update user */
          if($data)
          {

            ActivityLog::create_activity_log('update', 'Users', $this->data['user_info']->id);
            DB::commit();


            if($request->ajax())
            {
              return true;
            }
            else
            {
              Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Client')]));
              Session::flash('success_details',trans('flash.UpdatedSuccessfullyAccessCred',['title'=>$this->data['client_per_info']->name]));
              
              return redirect(Route('client.package',$client_id));
            }
          }
          else
          {
            Session::flash('error',trans('flash.AddErorr'));
            return redirect(Route('client.user',$client_id));
          }

          /*End*/

          
        }
        else
        {

          $input = $request->all();

          $input['fname']=$request->input('fname');
          $input['lname']=$request->input('lname');
          $input['full_name']=$input['fname'].' '.$request->input('lname');
          $input['email']=$request->input('email');
          $input['mobile']=$request->input('mobile');
          $input['username']=$request->input('username');
          $input['address']=$request->input('address');
          $input['country_id']=$request->input('country_id');
          $input['state_id']=$request->input('state_id');
          $input['city_id']=$request->input('city_id');
          $input['pin_code']=$request->input('pin_code');
          $input['detail']=$request->input('detail');
          $input['password'] = Hash::make($request->password);

          $input['client_id'] = $client_id;
          $input['user_type'] = 'c';
          $input['verified'] = 1; // when adding the client the value for verified will be dafault (arkya)
          $input['email_verified_at'] = \Carbon\Carbon::now()->toDateTimeString();


          $data = User::create($input);

          ClientModel::where('client_id',$client_id)->update(['completed_step'=>2]);
          ActivityLog::create_activity_log('update', 'Clients', $client_id);

          $insertId = $data->save();
          $insertId = $data->id;

          /*New user create*/
          if($insertId)
          {

            

            $role = RoleModel::create(['name' => $client_id,'guard_name'=>'web','system_create'=>'y','client_id'=>$client_id]);
            $roleId = $role->id;
            ActivityLog::create_activity_log('create', 'Role', $roleId);


            $getPermissions = PermissionsModel::setClientPermission($client_id,$role->id,$insertId);

            User::where('id',$insertId)->update(['role'=>$role->id]);
            ActivityLog::create_activity_log('create', 'Users', $insertId);

            DB::select("update `users` JOIN roles on users.role = roles.id set users.last_login_role = roles.name where users.id = $data->id");

            DB::commit();


            if($request->ajax())
            {
              return true;
            }
            else
            {
              Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Client')]));
              Session::flash('success_details',trans('flash.UpdatedSuccessfullyAccessCred',['title'=>$this->data['client_per_info']->name]));
              return redirect(Route('client.package',$client_id));
            }
          }
          else
          {
            Session::flash('error',trans('flash.AddErorr'));
            return redirect(Route('client.user',$client_id));
          }

          /*End*/

        }
        
      }
      catch(\Throwable  $e){ //dd($e->getMessage());
       
        DB::rollback();
     
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('client.index'));
      }
    }



    return view('admin_new.client.user')->with($this->data);
     
  }

  public function package(Request $request,$client_id)
  {

    $this->data['client_per_info'] = ClientModel::find($client_id);

    $this->data['user_info'] = \App\User::Where('client_id',$this->data['client_per_info']->client_id)->first();//dd($this->data['user_info']);
    
    $this->data['active_package'] = ClientPackageModel::where('client_id',$client_id)->first();//dd($this->data['active_package']);
    
    if($this->data['client_per_info']['completed_step']<2){
      return redirect(Route('client.user',$client_id));
    }

    $this->data['PackageList'] = PackageModel::clientList($client_id);

    $this->data['active_tab'] = 3;

    if($request->isMethod('post')) {

      $validator = Validator::make($request->all(), [
        'package_option' => 'required',
        
      ],[
        'package_option.required'=>'Please select any package'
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
          return redirect()->back()->withErrors($validator)->withInput();
        }
      }

      DB::beginTransaction();
      try {

        /*delete All client data package*/
        $deleteId = ClientPackageModel::where('client_id',$client_id)->pluck('client_package_id')->first();
        $isDelete =ClientPackageModel::where('client_id',$client_id)->delete();      
        ActivityLog::create_activity_log('delete', 'Client Package', $deleteId);  


        //$package_option_array =$request->package_option;

        //foreach ($package_option_array as $key => $value) {
          
       
          $saveData[] = [
           
            'client_id'=>$client_id,

            'package_id'=>$request->package_option,

            'created_by'=>Auth::User()->id
          ];

        //}
        //Insert exam configuration data and return insert id
        $insertId = ClientPackageModel::insert($saveData);

        ClientModel::where('client_id',$client_id)->update(['completed_step'=>3]);
        ActivityLog::create_activity_log('update', 'Clients', $client_id);

    
        if($insertId)
        {
          ActivityLog::create_activity_log('create', 'Client Package', $insertId);

          DB::commit();
          if($request->ajax())
          {
            return true;
          }
          else
          {
            if($request->package_option ==3){
              Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Client')]));
              Session::flash('success_details',trans('flash.UpdatedSuccessfullyPackage',['title'=>$this->data['client_per_info']->name]));
              return redirect(Route('client.accessPermission',$client_id));
            }else{
              
              Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Client')]));
              Session::flash('success_details',trans('flash.UpdatedSuccessfullyPackage',['title'=>$this->data['client_per_info']->name]));
              return redirect(Route('client.settings_variable',$client_id));
            }
            
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('client.package',$client_id));
        }
      }
      catch(\Throwable  $e){ 

        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('client.index'));
      }
    }


    return view('admin_new.client.package')->with($this->data);

  }

  public function getCode($client_id)
  {
    $resultCode = ClientModel::selectRaw("concat('L',lpad(max(cast(RIGHT(`code`,5) as unsigned))+1,5,0)) as code")->get()->first()->code;

    return $resultCode;
  }

  public function accessPermission(Request $request,$client_id)
  {


      //dd($request->all(),$client_id);

    $this->data['client_per_info'] = ClientModel::find($client_id);

    if($this->data['client_per_info']['completed_step']<2){
      return redirect(Route('client.user',$client_id));
    }

    $this->data['getUperInfo'] = User::where('client_id',$client_id)->first();

    if(Auth::User()->client_id == 1)
    {
      $this->data['package_model'] = ModuleModel::getModel(1);
    }
    else
    {
      $this->data['package_model'] = ModuleModel::getModel(Auth::User()->role);
    }

    

    $this->data['active_tab'] = 3;
    

    if($request->isMethod('post')) {

      $validator = Validator::make($request->all(), [
        'permission' => 'required|array|min:1',
    ], [
        'permission.required' => 'Please select at least one permission.',
        'permission.min' => 'Please select at least one permission.',
    ]);

    if ($validator->fails()) {
        if ($request->ajax()) {
            return response()->json([
                'error' => $validator->errors()->all()
            ]);
        } else {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    }

      // $validator = Validator::make($request->all(), [
      //   'fname' => 'required|max:20|min:2',
      //   'lname' => 'required|max:20|min:2',
      //   'mobile' => 'required|regex:/[0-9]{9}/',
      //   'email' => 'required|unique:users,email',
      //   'password' => 'required|min:6|max:20',
      //   'username' => 'required|max:10|min:3',
      //   'country_id' => 'required',
      //   'upload_id' => 'required',
      //   'grand' => 'required',
      //   'pin_code' => 'required',
      //   'address' => 'max:120'
      // ]);
      // if ($validator->fails()) {
      //   if($request->ajax())
      //   {
      //     return response()->json([
      //       'error' => $validator->errors()->all()
      //     ]);
      //   }
      //   else
      //   {
      //     return redirect()->back()->withErrors($validator)->withInput();
      //   }
      // }

      DB::beginTransaction();
      try {


        



        $input = $request->all();

        $input['password'] = Hash::make($request->password);
        $input['detail'] = $request->detail;
        $input['role']=$client_id;
        $input['email_verified_at'] = \Carbon\Carbon::now()->toDateTimeString();


        // $data = User::create($input);
        // $insertId = $data->save();

        $getUser = User::where('client_id',$client_id)->first(); 

        if($getUser)
        {

          $getRole = Role::where('name',$client_id)->first();
          if($getRole){
            $role = $getRole;
          }else{
            $role = Role::create(['name' => $client_id,'guard_name'=>'web','system_create'=>'y']);
            $roleId = $role->id; 
            ActivityLog::create_activity_log('create', 'Role', $roleId);

          }
          
          $getPermissions = PermissionsModel::setClientPermission($client_id,$role->id,$getUser->id,$request->permission);

          ClientModel::where('client_id',$client_id)->update(['completed_step'=>3]);
          ActivityLog::create_activity_log('update', 'Clients', $client_id);

          DB::commit();


          /*Set default client value*/
        

          $per_formance = DB::select('call sp_DefaultDataSetClient('.$getUser->client_id.')');

          DB::statement("
            delete p.* from
 
            role_has_permissions as p
            join roles as r on p.role_id = r.id and r.client_id=".$client_id ."
            left join(
            
            
            SELECT
            p.role_id as role_id_,p.permission_id as permission_id_
            FROM
                `roles` as r
                JOIN role_has_permissions as p on p.role_id =r.id
            WHERE
                r.name = '".$client_id."') as t1 on t1.permission_id_=p.permission_id 
                where t1.permission_id_ is null;
          ");

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Client')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfullyAccessPermission',['title'=>$this->data['client_per_info']->name]));
            return redirect(Route('client.settings_variable',$client_id));
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('client.user',$client_id));
        }


      }
      catch(\Throwable  $e){dd($e->getmessage());
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('client.index'));
      }
    }


    return view('admin_new.client.permission')->with($this->data);

    //return view('admin_new.client.details')->with($this->data);
    
  }

  public function change_status(Request $request)
  {//dd($request->all);
		// if(!(Gate::check('All Permission') || Gate::check('term.update')))
		// {
		// 	return response()->json(['error' => trans('flash.NoPermission')]);
		// }
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          //'id' => 'required',
          'status' => 'required',
          'client_id' => 'required'
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $client_id = $request->client_id;
              // $master_setup = DB::table('adm_mst_client')->where('client_id',$client_id)->first();
              // $model_name = $master_setup->model_name;
              $data = ClientModel::findOrFail($request->client_id);
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'Clients', $client_id);

              $user = User::where('client_id',$request->client_id)->first();
              if($user){
                $user->status = ($request->status=='y')?1:0;
                $user->save();
                $userId = $user->id;
                ActivityLog::create_activity_log('change status', 'Users', $userId);
              }
              DB::commit();
							$status_change = ['module'=>'Client Setting','title'=>$data->name];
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
		// if(!(Gate::check('All Permission') || Gate::check('term.delete')))
		// {
		// 	return response()->json(['error' => trans('flash.NoPermission')]);
		// }
    if($request->ajax()) {
      DB::beginTransaction();
			try {
        // $header_code = $request->header_code;
        // $master_setup = DB::table('adm_mst_client')->where('code',$header_code)->first();
        //$model_name = $master_setup->model_name;
        $data = ClientModel::findOrFail($request->id);
        $old_data = $data;

        

        $data->delete();
        ActivityLog::create_activity_log('delete', 'Clients', $old_data->client_id);

        DB::commit();
        return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>$data->name]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
    }
  }     

  public function view($client_id){

    $this->data['client_per_info'] = ClientModel::find($client_id);

    //dd($this->data['client_per_info']);

    if($this->data['client_per_info']['completed_step']<3){
      return redirect(Route('client.package',$client_id));
    }

    $this->data['user_info'] = \App\User::Where('client_id',$this->data['client_per_info']->client_id)->first();//dd($this->data['user_info']);
    if(is_null($this->data['user_info'])){
      return redirect(Route('client.user',$id));
    }

    $this->data['cities'] = Allcity::all();
    $this->data['states'] = Allstate::all();
    $this->data['countries'] = Allcountry::all();
    $this->data['active_tab'] = 4;

    $this->data['country']  = \App\Allcountry::where('id',$this->data['user_info']->country_id)->first();
    $this->data['state']   = \App\Allstate::where('id',$this->data['user_info']->state_id)->first();
    $this->data['city']   = \App\Allcity::where('id',$this->data['user_info']->city_id)->first();
    $this->data['package'] = ClientPackageModel::leftJoin('adm_mst_package','adm_mst_package.package_id','=','adm_trn_client_package.package_id')
                                                ->where('adm_trn_client_package.client_id',$this->data['client_per_info']->client_id)
                                                ->first();


    return view('admin_new.client.details',$this->data);
  }


  public function settings_variable(Request $request, $client_id)
  {
      $this->data['client_per_info'] = ClientModel::find($client_id);

      if (!$this->data['client_per_info']) {
          Session::flash('error', trans('flash.DataNotFound'));
          return redirect(Route('client.index'));
      }

      $this->data['user_info'] = \App\User::where('client_id', $this->data['client_per_info']->client_id)->first();

      if (is_null($this->data['user_info'])) {
          return redirect(Route('client.user', $client_id));
      }

      $settings = ClientSettingsValueModel::where('client_id', $this->data['client_per_info']->client_id)->first();

      if ($request->isMethod('post')) {

          $rules = [
              'course_default_image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2000',
              'user_profile_default_image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2000',
              'routine_end_time' => 'required_with:routine_start_time',
              'admin_layout' => 'nullable|in:vertical,horizontal',
              'teacher_layout' => 'nullable|in:vertical,horizontal',
              'student_layout' => 'nullable|in:vertical,horizontal',
              'student_course_card_layout' => 'nullable|in:list,grid-3,grid-4,grid-5,grid-6',
              'student_course_show_image' => 'nullable|in:y,n',
              'student_course_filter_enable' => 'nullable|in:y,n',
              'student_course_display_border' => 'nullable|in:y,n',
              'student_course_border_color_logic' => 'nullable|in:due_date,progress',
              'student_course_arrangement_logic' => 'nullable|in:display_order,due_date,no_order',
              'student_course_button_color_enable' => 'nullable|in:y,n',
              'student_course_button_color_logic' => 'nullable|in:due_date,progress,no_color',
              'student_card_display_upto_month' => 'nullable|integer|min:1|max:120',
          ];

          $messages = [
              'routine_end_time.required_with' => 'Routine end time is required when routine start time is filled.',
              'student_course_card_layout.in' => 'Invalid student course card layout selected.',
              'admin_layout.in' => 'Invalid admin layout selected.',
              'teacher_layout.in' => 'Invalid teacher layout selected.',
              'student_layout.in' => 'Invalid student layout selected.',
          ];

          $validator = Validator::make($request->all(), $rules, $messages);

          if ($validator->fails()) {
              return back()->withErrors($validator)->withInput();
          }

          DB::beginTransaction();

          try {
              $filename1 = '';
              $filename2 = '';

              if ($request->file('course_default_image')) {
                  $file1 = $request->file('course_default_image');
                  $oldCourseImage = $settings ? $settings->course_default_image : null;
                  $filename1 = ImageHelper::file_upload($file1, 'course_default_image', $oldCourseImage);
              }

              if ($request->file('user_profile_default_image')) {
                  $file2 = $request->file('user_profile_default_image');
                  $oldUserImage = $settings ? $settings->user_profile_default_image : null;
                  $filename2 = ImageHelper::file_upload($file2, 'user_profile_default_image', $oldUserImage);
              }

              $saveData = [
                  'single_user_onboarding_mail' => isset($request->single_user_onboarding_mail) ? 'y' : 'n',
                  'bulk_user_onboarding_mail' => isset($request->bulk_user_onboarding_mail) ? 'y' : 'n',
                  'course_activation_mail' => isset($request->course_activation_mail) ? 'y' : 'n',
                  'notification_mail' => isset($request->notification_mail) ? 'y' : 'n',
                  'user_img_sync_with_ai' => isset($request->user_img_sync_with_ai) ? 'y' : 'n',
                  'user_attendance_with_ai' => isset($request->user_attendance_with_ai) ? 'y' : 'n',
                  'ai_image_proctoring' => isset($request->ai_image_proctoring) ? 'y' : 'n',
                  'ckeditor_image_upload_as_base64' => isset($request->ckeditor_image_upload_as_base64) ? 'y' : 'n',
                  'enable_s3_configuration' => isset($request->enable_s3_configuration) ? 'y' : 'n',
                  'activity_log_enable' => isset($request->activity_log_enable) ? 'y' : 'n',
                  'activity_log_enable_with_third_party_api_enable' => isset($request->activity_log_enable_with_third_party_api_enable) ? 'y' : 'n',
                  'lesson_plan_assesment_quiz_assign_student_manually' => isset($request->lesson_plan_assesment_quiz_assign_student_manually) ? 'y' : 'n',
                  'is_slot_specific_schedule' => isset($request->is_slot_specific_schedule) ? 'y' : 'n',
                  'is_exam_schedule_date_remove' => isset($request->is_exam_schedule_date_remove) ? 'y' : 'n',
                  'enable_gps_for_attendance' => isset($request->enable_gps_for_attendance) ? 'y' : 'n',
                  'examination_max_time' => $request->examination_max_time,
                  'at_a_time_no_of_whatsapp_msg' => $request->at_a_time_no_of_whatsapp_msg,
                  'remainder_notification_max_user' => $request->remainder_notification_max_user,
                  'max_no_of_routine_notification' => $request->max_no_of_routine_notification,
                  'enable_survey_feedback' => isset($request->enable_survey_feedback) ? 'y' : 'n',
                  'minimise_exam_implementation' => isset($request->minimise_exam_implementation) ? 'y' : 'n',
                  'is_marking_scheme_publish_by_teacher' => isset($request->is_marking_scheme_publish_by_teacher) ? 'y' : 'n',
                  'exam_screen_name' => $request->exam_screen_name,
                  'section_create_method' => $request->section_create_method,
                  'is_section_order' => $request->is_section_order,
                  'student_assign_course_section' => $request->student_assign_course_section,
                  'password_format' => $request->password_format,
                  'is_program_tagging' => isset($request->is_program_tagging) ? 'y' : 'n',
                  'has_course_mentor' => isset($request->has_course_mentor) ? 'y' : 'n',
                  'sync_central_domain_enable' => isset($request->sync_central_domain_enable) ? 'y' : 'n',
                  'back_log_routine_enabled' => isset($request->back_log_routine_enabled) ? 'y' : 'n',
                  'is_copy_prev_yr_course_structure' => isset($request->is_copy_prev_yr_course_structure) ? 'y' : 'n',
                  'is_blooms_required' => isset($request->is_blooms_required) ? 'y' : 'n',
                  'pre_exam_automation' => isset($request->pre_exam_automation) ? 'y' : 'n',
                  'due_date_enable_for_quiz' => isset($request->due_date_enable_for_quiz) ? 'y' : 'n',
                  'due_date_enable_for_assignment' => isset($request->due_date_enable_for_assignment) ? 'y' : 'n',
                  'is_required_exam_manual_submit' => isset($request->is_required_exam_manual_submit) ? 'y' : 'n',
                  'is_custom_marks_schedule_exam' => isset($request->is_custom_marks_schedule_exam) ? 'y' : 'n',
                  'marking_scheme_value' => $request->marking_scheme_value,
                  'attendance_grace_period_for_teacher' => $request->attendance_grace_period_for_teacher,
                  'exam_paper_format' => $request->exam_paper_format,
                  'exam_enrolment_student_method' => $request->exam_enrolment_student_method,
                  'over_all_result_process_method' => $request->over_all_result_process_method,
                  'student_academic_structure_method' => $request->student_academic_structure_method,
                  'course_certificate_publish_for' => $request->course_certificate_publish_for,
                  'admit_card_number_generate_methode' => $request->admit_card_number_generate_methode,
                  'organization_code' => $request->organization_code,
                  'calendar_display_type' => $request->calendar_display_type,
                  'routine_start_time' => $request->filled('routine_start_time')
                      ? date("H:i:s", strtotime($request->input('routine_start_time')))
                      : null,
                  'routine_end_time' => $request->filled('routine_end_time')
                      ? date("H:i:s", strtotime($request->input('routine_end_time')))
                      : null,
                  'is_active' => 'y',
                  'admin_layout' => $request->filled('admin_layout') ? $request->admin_layout : 'vertical',
                  'teacher_layout' => $request->filled('teacher_layout') ? $request->teacher_layout : 'vertical',
                  'student_layout' => $request->filled('student_layout') ? $request->student_layout : 'vertical',
                  'student_course_card_layout' => $request->filled('student_course_card_layout')
                      ? $request->student_course_card_layout
                      : 'list',
                  'student_course_show_image' => isset($request->student_course_show_image) ? 'y' : 'n',
                  'student_course_filter_enable' => isset($request->student_course_filter_enable) ? 'y' : 'n',
                  'student_course_display_border' => isset($request->student_course_display_border) ? 'y' : 'n',
                  'student_course_border_color_logic' => $request->filled('student_course_border_color_logic')
                      ? $request->student_course_border_color_logic
                      : 'progress',
                  'student_course_arrangement_logic' => $request->filled('student_course_arrangement_logic')
                      ? $request->student_course_arrangement_logic
                      : 'no_order',
                  'student_course_button_color_enable' => isset($request->student_course_button_color_enable) ? 'y' : 'n',
                  'student_course_button_color_logic' => $request->filled('student_course_button_color_logic')
                      ? $request->student_course_button_color_logic
                      : 'no_color',
                  'student_card_display_upto_month' => $request->filled('student_card_display_upto_month')
                      ? $request->student_card_display_upto_month
                      : null,
              ];

              if ($filename1 != '') {
                  $saveData['course_default_image'] = $filename1;
              }

              if ($filename2 != '') {
                  $saveData['user_profile_default_image'] = $filename2;
              }

              $checkolddata = ClientSettingsValueModel::where('client_id', $client_id)->count();

              if (isset($checkolddata) && $checkolddata > 0) {
                  $saveData['updated_by'] = Auth::user()->id;

                  $insertId = ClientSettingsValueModel::where('client_id', $client_id)->update($saveData);

                  $updateId = ClientSettingsValueModel::where('client_id', $client_id)->pluck('settings_value_id')->first();
                  ActivityLog::create_activity_log('update', 'Client Settings Value', $updateId);
              } else {
                  $saveData['created_by'] = Auth::user()->id;
                  $saveData['client_id'] = $client_id;

                  $insertId = ClientSettingsValueModel::insertGetId($saveData);
                  ActivityLog::create_activity_log('create', 'Client Settings Value', $insertId);
              }

              if ($insertId) {
                  DB::commit();

                  if ($request->ajax()) {
                      return true;
                  } else {
                      Session::flash('success', trans('flash.Updated', ['module' => __('adminstaticword.Settings')]));
                      Session::flash('success_details', trans('flash.UpdatedSuccessfully', ['title' => __('adminstaticword.Settings') . ' ' . __('adminstaticword.Variable')]));
                      return redirect(Route('client.view', $client_id));
                  }
              } else {
                  DB::rollBack();
                  Session::flash('error', trans('flash.AddError'));
                  return redirect(Route('client.settings_variable', $client_id));
              }

          } catch (\Throwable $e) {
              DB::rollBack();
              \Log::error('Client settings update failed', [
                  'client_id' => $client_id,
                  'message' => $e->getMessage(),
                  'line' => $e->getLine(),
                  'file' => $e->getFile(),
              ]);

              Session::flash('error', trans('flash.AddError'));
              return redirect()->back()->withInput();
          }
      } else {
          $id = Auth::user()->id;
          $this->data['row'] = User::findOrFail($id);
          $this->data['settings'] = ClientSettingsValueModel::where('client_id', $this->data['client_per_info']->client_id)->first();
          $this->data['route_list'] = route('client.index');
          $this->data['title'] = __('adminstaticword.Settings');
          $this->data['active_tab'] = 5;

          return view('admin_new.client.settings_variable', $this->data);
      }
  }
    
}
