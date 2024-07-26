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
use DataTables;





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
                              <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->client_id.'" data-action="'.route('client.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>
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


  // public function create(Request $request)
  // {



  //   if($request->isMethod('post')) {


  //     $rules = [
  //       'name' => 'required|max:30',
  //       'active_from' => 'required',    
  //       'active_to' => 'required',  
  //       // 'primary_color' => 'max:25',
  //       // 'secondary_color' => 'max:25'   
  //     ];

  //     if($request->file('logomark')){
  //       $rules = [
  //         'logomark' => 'image|mimes:jpeg,jpg,png,gif|max:2000'     
  //       ];
  //     }

  //     if($request->file('logo_2')){
  //       $rules = [
  //         'logo_2' => 'image|mimes:jpeg,jpg,png,gif|max:2000'     
  //       ];
  //     }

  //     if($request->file('full_logo')){
  //       $rules = [
  //         'full_logo' => 'image|mimes:jpeg,jpg,png,gif|max:2000'     
  //       ];
  //     }

  //     if($request->file('fav_icon')){
  //       $rules = [
  //         'fav_icon' => 'image|mimes:jpeg,jpg,png,gif|max:2000'     
  //       ];
  //     }

  //     $validator = Validator::make($request->all(), $rules);
  //     if ($validator->fails()) {
  //       if($request->ajax())
  //       {
  //         return response()->json([
  //           'error' => $validator->errors()->all()
  //         ]);
  //       }
  //       else
  //       {
  //         return redirect()->back()->withErrors($validator)->withInput();
  //       }
  //     }
  //     DB::beginTransaction();
  //     try {

  //       // dd($request->input());

  //       if(!File::exists(AWS_PATH.'/client_logo/')){
  //         File::makeDirectory(AWS_PATH.'/client_logo/', 0777, true, true);
  //       }

  //       $getCode = $this->getCode(Auth::User()->client_id);

  //       $filename1 = $filename2 = $filename3 = $filename4 = '';
  //       if($request->file('logomark')){
  //           $file = $request->file('logomark');
  //           // File extension
  //           $extension = $file->getClientOriginalExtension();
  //           // File Name
  //           $filename1 = time().'l1'.rand(1,99).'.'.$extension;
  //           // File upload location
  //           $location = AWS_PATH.'/client_logo/';
  //           // Upload file
  //           $file->move($location,$filename1);
  //       }

  //       if($request->file('logo_2')){
  //         $file = $request->file('logo_2');
  //         // File extension
  //         $extension = $file->getClientOriginalExtension();
  //         // File Name
  //         $filename2 = time().'l2'.rand(1,99).'.'.$extension;
  //         // File upload location
  //         $location = AWS_PATH.'/client_logo/';
  //         // Upload file
  //         $file->move($location,$filename2);
  //       }

  //       if($request->file('full_logo')){
  //         $file = $request->file('full_logo');
  //         // File extension
  //         $extension = $file->getClientOriginalExtension();
  //         // File Name
  //         $filename3 = time().'l3'.rand(1,99).'.'.$extension;
  //         // File upload location
  //         $location = AWS_PATH.'/client_logo/';
  //         // Upload file
  //         $file->move($location,$filename3);
  //       }

  //       if($request->file('fav_icon')){
  //         $file = $request->file('fav_icon');
  //         // File extension
  //         $extension = $file->getClientOriginalExtension();
  //         // File Name
  //         $filename4 = time().'l4'.rand(1,99).'.'.$extension;
  //         // File upload location
  //         $location = AWS_PATH.'/client_logo/';
  //         // Upload file
  //         $file->move($location,$filename4);
  //       }

  //       $saveData = [
  //         'parent_client_id'=>Auth::User()->client_id,
  //         'code'=>$getCode,
  //         'name'=>$request->input('name'),

  //         'is_active'=>$request->input('status') == 1 ? 'y' : 'n',

  //         'active_from'=>$request->active_from ? Carbon::createFromFormat('d-m-Y H:i',$request->active_from)->format('Y-m-d H:i:0') : null,

  //         'active_to'=>$request->active_to ? Carbon::createFromFormat('d-m-Y H:i',$request->active_to)->format('Y-m-d H:i:0') : null,

  //         'details'=>$request->input('detail'),

  //         // 'primary_color'=>$request->input('primary_color'),
  //         // 'secondary_color'=>$request->input('secondary_color'),
  //         'logomark'=>$filename1,
  //         'logo_2'=>$filename2,
  //         'full_logo'=>$filename3,
  //         'fav_icon'=>$filename4,
  //         'copyright'=>$request->input('copyright'),
  //         'completed_step' =>1,
  //         'created_by'=>Auth::User()->id
  //       ];
  //       //Insert exam configuration data and return insert id
  //       $insertId = ClientModel::insertGetId($saveData);

             
  //       if($insertId)
  //       {
  //         DB::commit();
  //         if($request->ajax())
  //         {
  //           return true;
  //         }
  //         else
  //         {
  //           Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Client')]));
  //           Session::flash('success_details', trans('flash.AddedSuccessfully', ['title' => $saveData['name']]));
  //           if(Auth::User()->client_id ==1)
  //           {
  //             //return redirect(Route('client.package',$insertId));
  //             return redirect(Route('client.user',$insertId));
  //           }
  //           else
  //           {
  //             return redirect(Route('client.user',$insertId));
  //           }
            
  //         }
  //       }
  //       else
  //       {
  //         Session::flash('error',trans('flash.AddErorr'));
  //         return redirect(Route('client.created'));
  //       }
  //     }
  //     catch(\Throwable  $e){ 
  //       dd($e);
  //       DB::rollback(); 
  //       Session::flash('error',trans('flash.AddErorr'));
  //       return redirect(Route('client.index'));
  //     }
  //   }

   

  //   return view('admin_new.client.add');//->with($this->data);
  // }

  // public function edit(Request $request,$client_id)
  // {
  //   $this->data['cities'] = Allcity::all();
  //   $this->data['states'] = Allstate::all();
  //   $this->data['countries'] = Allcountry::all();

  //   $this->data['client_per_info'] = ClientModel::find($client_id);
  //   $this->data['active_tab'] = 1;

  //   if($request->isMethod('post')) {



  //     $validator = Validator::make($request->all(), [
  //       'name' => 'required|max:30',
  //       'active_from' => 'required',
  //       // 'primary_color' => 'max:25',
  //       // 'secondary_color' => 'max:25'  
  //     ]);

  //     if($request->file('logomark')){
  //       $rules = [
  //         'logomark' => 'image|mimes:jpeg,jpg,png,gif|max:2000'     
  //       ];
  //     }

  //     if($request->file('logo_2')){
  //       $rules = [
  //         'logo_2' => 'image|mimes:jpeg,jpg,png,gif|max:2000'     
  //       ];
  //     }

  //     if($request->file('full_logo')){
  //       $rules = [
  //         'full_logo' => 'image|mimes:jpeg,jpg,png,gif|max:2000'     
  //       ];
  //     }

  //     if($request->file('fav_icon')){
  //       $rules = [
  //         'fav_icon' => 'image|mimes:jpeg,jpg,png,gif|max:2000'     
  //       ];
  //     }


  //     if ($validator->fails()) {
  //       if($request->ajax())
  //       {
  //         return response()->json([
  //           'error' => $validator->errors()->all()
  //         ]);
  //       }
  //       else
  //       {
  //         return redirect()->back()->withErrors($validator)->withInput();
  //       }
  //     }
  //     DB::beginTransaction();
  //     try {

  //       //dd($request->input());

  //       $getCode = $this->getCode(Auth::User()->client_id);

  //       $filename1 = $filename2 = $filename3 = $filename4 = '';
  //       if($request->file('logomark')){
  //           $file = $request->file('logomark');
  //           // File extension
  //           $extension = $file->getClientOriginalExtension();
  //           // File Name
  //           $filename1 = time().'l1'.$client_id.'.'.$extension;
  //           // File upload location
  //           $location = AWS_PATH.'/client_logo/';
  //           // Upload file
  //           $file->move($location,$filename1);
  //       }

  //       if($request->file('logo_2')){
  //         $file = $request->file('logo_2');
  //         // File extension
  //         $extension = $file->getClientOriginalExtension();
  //         // File Name
  //         $filename2 = time().'l2'.$client_id.'.'.$extension;
  //         // File upload location
  //         $location = AWS_PATH.'/client_logo/';
  //         // Upload file
  //         $file->move($location,$filename2);
  //       }

  //       if($request->file('full_logo')){
  //         $file = $request->file('full_logo');
  //         // File extension
  //         $extension = $file->getClientOriginalExtension();
  //         // File Name
  //         $filename3 = time().'l3'.$client_id.'.'.$extension;
  //         // File upload location
  //         $location = AWS_PATH.'/client_logo/';
  //         // Upload file
  //         $file->move($location,$filename3);
  //       }

  //       if($request->file('fav_icon')){
  //         $file = $request->file('fav_icon');
  //         // File extension
  //         $extension = $file->getClientOriginalExtension();
  //         // File Name
  //         $filename4 = time().'l4'.$client_id.'.'.$extension;
  //         // File upload location
  //         $location = AWS_PATH.'/client_logo/';
  //         // Upload file
  //         $file->move($location,$filename4);
  //       }


  //       $saveData = [
  //         'parent_client_id'=>Auth::User()->client_id,
  //         //'code'=>$getCode,
  //         'name'=>$request->input('name'),

  //         'is_active'=>$request->input('status') == 1 ? 'y' : 'n',

  //         'active_from'=>$request->active_from ? Carbon::createFromFormat('d-m-Y H:i',$request->active_from)->format('Y-m-d H:i:0') : null,

  //         'active_to'=>$request->active_to ? Carbon::createFromFormat('d-m-Y H:i',$request->active_to)->format('Y-m-d H:i:0') : null,

  //         'details'=>$request->input('detail'),
  //         'completed_step' =>1,
  //         'created_by'=>Auth::User()->id,
  //         'copyright'=>$request->input('copyright'),


  //         'width_demo_data'=>$request->input('width_demo_data') == 1 ? 'y' : 'n',

  //         'release_status'=>$request->input('release_status') == 1 ? 'y' : 'n',

  //         // 'primary_color'=>$request->input('primary_color'),
  //         // 'secondary_color'=>$request->input('secondary_color'),
          
  //       ];

  //       if($filename1!=''){
  //         $saveData['logomark']=$filename1;
  //       }

  //       if($filename2!=''){
  //         $saveData['logo_2']=$filename2;
  //       }

  //       if($filename3!=''){
  //         $saveData['full_logo']=$filename3;
  //       }

  //       if($filename4!=''){
  //         $saveData['fav_icon']=$filename4;
  //       }
        

  //       //Insert exam configuration data and return insert id
  //       $insertId = ClientModel::where('client_id',$client_id)->update($saveData);



       
       
  //       if($insertId)
  //       {
  //         DB::commit();
  //         if($request->ajax())
  //         {
  //           return true;
  //         }
  //         else
  //         {
  //           Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Client')]));
  //           Session::flash('success_details', trans('flash.UpdatedSuccessfullyClientInfo', ['title' => $saveData['name']]));
  //           if(Auth::User()->role ==1)
  //           {
  //             return redirect(Route('client.package',$client_id));
  //           }
  //           else
  //           {
  //             return redirect(Route('client.user',$client_id));
  //           }
            
  //         }
  //       }
  //       else
  //       {
  //         Session::flash('error',trans('flash.AddErorr'));
  //         return redirect(Route('client.created'));
  //       }
  //     }
  //     catch(\Throwable  $e){ //dd($e->getMessage());

       
  //       DB::rollback(); 
  //       Session::flash('error',trans('flash.AddErorr'));
  //       return redirect(Route('client.index'));
  //     }
  //   }
    
  //   return view('admin_new.client.edit',$this->data);

  // }

  // public function create(Request $request)
  // {
  //     if ($request->isMethod('post')) {
  //         $rules = [
  //             'name' => 'required|max:30',
  //             'active_from' => 'required',
  //             'active_to' => 'required',
  //             // 'primary_color' => 'max:25',
  //             // 'secondary_color' => 'max:25'   
  //         ];

  //         // Define image validation rules
  //         $imageRules = [
  //             'image' => 'image|mimes:jpeg,jpg,png,gif|max:2000'
  //         ];

  //         // Check each file upload and merge validation rules
  //         if ($request->file('logomark')) {
  //             $rules = array_merge($rules, ['logomark' => $imageRules['image']]);
  //         }

  //         if ($request->file('logo_2')) {
  //             $rules = array_merge($rules, ['logo_2' => $imageRules['image']]);
  //         }

  //         if ($request->file('full_logo')) {
  //             $rules = array_merge($rules, ['full_logo' => $imageRules['image']]);
  //         }

  //         if ($request->file('fav_icon')) {
  //             $rules = array_merge($rules, ['fav_icon' => $imageRules['image']]);
  //         }

  //         $validator = Validator::make($request->all(), $rules);

  //         if ($validator->fails()) {
  //             if ($request->ajax()) {
  //                 return response()->json([
  //                     'error' => $validator->errors()->all()
  //                 ]);
  //             } else {
  //                 return redirect()->back()->withErrors($validator)->withInput();
  //             }
  //         }

  //         DB::beginTransaction();
  //     try {

  //       // dd($request->input());

  //       if(!File::exists(AWS_PATH.'/client_logo/')){
  //         File::makeDirectory(AWS_PATH.'/client_logo/', 0777, true, true);
  //       }

  //       $getCode = $this->getCode(Auth::User()->client_id);

  //       $filename1 = $filename2 = $filename3 = $filename4 = '';
  //       if($request->file('logomark')){
  //           $file = $request->file('logomark');
  //           // File extension
  //           $extension = $file->getClientOriginalExtension();
  //           // File Name
  //           $filename1 = time().'l1'.rand(1,99).'.'.$extension;
  //           // File upload location
  //           $location = AWS_PATH.'/client_logo/';
  //           // Upload file
  //           $file->move($location,$filename1);
  //       }

  //       if($request->file('logo_2')){
  //         $file = $request->file('logo_2');
  //         // File extension
  //         $extension = $file->getClientOriginalExtension();
  //         // File Name
  //         $filename2 = time().'l2'.rand(1,99).'.'.$extension;
  //         // File upload location
  //         $location = AWS_PATH.'/client_logo/';
  //         // Upload file
  //         $file->move($location,$filename2);
  //       }

  //       if($request->file('full_logo')){
  //         $file = $request->file('full_logo');
  //         // File extension
  //         $extension = $file->getClientOriginalExtension();
  //         // File Name
  //         $filename3 = time().'l3'.rand(1,99).'.'.$extension;
  //         // File upload location
  //         $location = AWS_PATH.'/client_logo/';
  //         // Upload file
  //         $file->move($location,$filename3);
  //       }

  //       if($request->file('fav_icon')){
  //         $file = $request->file('fav_icon');
  //         // File extension
  //         $extension = $file->getClientOriginalExtension();
  //         // File Name
  //         $filename4 = time().'l4'.rand(1,99).'.'.$extension;
  //         // File upload location
  //         $location = AWS_PATH.'/client_logo/';
  //         // Upload file
  //         $file->move($location,$filename4);
  //       }

  //       $saveData = [
  //         'parent_client_id'=>Auth::User()->client_id,
  //         'code'=>$getCode,
  //         'name'=>$request->input('name'),

  //         'is_active'=>$request->input('status') == 1 ? 'y' : 'n',

  //         'active_from'=>$request->active_from ? Carbon::createFromFormat('d-m-Y H:i',$request->active_from)->format('Y-m-d H:i:0') : null,

  //         'active_to'=>$request->active_to ? Carbon::createFromFormat('d-m-Y H:i',$request->active_to)->format('Y-m-d H:i:0') : null,

  //         'details'=>$request->input('detail'),

  //         // 'primary_color'=>$request->input('primary_color'),
  //         // 'secondary_color'=>$request->input('secondary_color'),
  //         'logomark'=>$filename1,
  //         'logo_2'=>$filename2,
  //         'full_logo'=>$filename3,
  //         'fav_icon'=>$filename4,
  //         'copyright'=>$request->input('copyright'),
  //         'completed_step' =>1,
  //         'created_by'=>Auth::User()->id
  //       ];
  //       //Insert exam configuration data and return insert id
  //       $insertId = ClientModel::insertGetId($saveData);

             
  //       if($insertId)
  //       {
  //         DB::commit();
  //         if($request->ajax())
  //         {
  //           return true;
  //         }
  //         else
  //         {
  //           Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Client')]));
  //           Session::flash('success_details', trans('flash.AddedSuccessfully', ['title' => $saveData['name']]));
  //           if(Auth::User()->client_id ==1)
  //           {
  //             //return redirect(Route('client.package',$insertId));
  //             return redirect(Route('client.user',$insertId));
  //           }
  //           else
  //           {
  //             return redirect(Route('client.user',$insertId));
  //           }
            
  //         }
  //       }
  //       else
  //       {
  //         Session::flash('error',trans('flash.AddErorr'));
  //         return redirect(Route('client.created'));
  //       }
  //     }
  //     catch(\Throwable  $e){ 
  //       dd($e);
  //       DB::rollback(); 
  //       Session::flash('error',trans('flash.AddErorr'));
  //       return redirect(Route('client.index'));
  //     }
  //   }

  //     return view('admin_new.client.add');
  // }

  public function create(Request $request)
{
    if ($request->isMethod('post')) {
        $rules = [
            'name' => 'required|max:30',
            'active_from' => 'required',
            'active_to' => 'required',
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
            if(!File::exists(AWS_PATH.'/client_logo/')){
                File::makeDirectory(AWS_PATH.'/client_logo/', 0777, true, true);
            }

            $getCode = $this->getCode(Auth::User()->client_id);

            // Default file path
            $defaultFile = public_path('images/logo/footer_logo.png');

            // Process logomark
            $filename1 = $request->file('logomark') ? $this->processFile($request->file('logomark'), 'l1') : $this->copyDefaultFile($defaultFile, 'l1');

            // Process logo_2
            $filename2 = $request->file('logo_2') ? $this->processFile($request->file('logo_2'), 'l2') : $this->copyDefaultFile($defaultFile, 'l2');

            // Process full_logo
            $filename3 = $request->file('full_logo') ? $this->processFile($request->file('full_logo'), 'l3') : $this->copyDefaultFile($defaultFile, 'l3');

            // Process fav_icon
            $filename4 = $request->file('fav_icon') ? $this->processFile($request->file('fav_icon'), 'l4') : $this->copyDefaultFile($defaultFile, 'l4');

            $saveData = [
                'parent_client_id' => Auth::User()->client_id,
                'code' => $getCode,
                'name' => $request->input('name'),
                'is_active' => $request->input('status') == 1 ? 'y' : 'n',
                'active_from' => $request->active_from ? Carbon::createFromFormat('d-m-Y H:i', $request->active_from)->format('Y-m-d H:i:0') : null,
                'active_to' => $request->active_to ? Carbon::createFromFormat('d-m-Y H:i', $request->active_to)->format('Y-m-d H:i:0') : null,
                'details' => $request->input('detail'),
                'logomark' => $filename1,
                'logo_2' => $filename2,
                'full_logo' => $filename3,
                'fav_icon' => $filename4,
                'copyright' => $request->input('copyright'),
                'completed_step' => 1,
                'created_by' => Auth::User()->id
            ];

            // Insert exam configuration data and return insert id
            $insertId = ClientModel::insertGetId($saveData);

            if ($insertId) {
                DB::commit();
                if ($request->ajax()) {
                    return true;
                } else {
                    Session::flash('success', trans('flash.Added', ['module' => __('adminstaticword.Client')]));
                    Session::flash('success_details', trans('flash.AddedSuccessfully', ['title' => $saveData['name']]));
                    if (Auth::User()->client_id == 1) {
                        return redirect(Route('client.user', $insertId));
                    } else {
                        return redirect(Route('client.user', $insertId));
                    }
                }
            } else {
                Session::flash('error', trans('flash.AddErorr'));
                return redirect(Route('client.created'));
            }
        } catch (\Throwable $e) {
            DB::rollback();
            Session::flash('error', trans('flash.AddErorr'));
            return redirect(Route('client.index'));
        }
    }

    return view('admin_new.client.add');
}

private function processFile($file, $prefix)
{
    // File extension
    $extension = $file->getClientOriginalExtension();
    // File Name
    $filename = time() . $prefix . rand(1, 99) . '.' . $extension;
    // File upload location
    $location = AWS_PATH . '/client_logo/';
    // Upload file
    $file->move($location, $filename);

    return $filename;
}

private function copyDefaultFile($defaultFile, $prefix)
{
    $filename = time() . $prefix . rand(1, 99) . '.png';
    $location = AWS_PATH . '/client_logo/';
    File::copy($defaultFile, $location . $filename);

    return $filename;
}


  public function edit(Request $request, $client_id)
  {
        $this->data['cities'] = Allcity::all();
        $this->data['states'] = Allstate::all();
        $this->data['countries'] = Allcountry::all();

        $this->data['client_per_info'] = ClientModel::find($client_id);
        $this->data['active_tab'] = 1;

        if ($request->isMethod('post')) {
          $rules = [
              'name' => 'required|max:30',
              'active_from' => 'required',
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

        $filename1 = $filename2 = $filename3 = $filename4 = '';
        if($request->file('logomark')){
            $file = $request->file('logomark');
            // File extension
            $extension = $file->getClientOriginalExtension();
            // File Name
            $filename1 = time().'l1'.$client_id.'.'.$extension;
            // File upload location
            $location = AWS_PATH.'/client_logo/';
            // Upload file
            $file->move($location,$filename1);
        }

        if($request->file('logo_2')){
          $file = $request->file('logo_2');
          // File extension
          $extension = $file->getClientOriginalExtension();
          // File Name
          $filename2 = time().'l2'.$client_id.'.'.$extension;
          // File upload location
          $location = AWS_PATH.'/client_logo/';
          // Upload file
          $file->move($location,$filename2);
        }

        if($request->file('full_logo')){
          $file = $request->file('full_logo');
          // File extension
          $extension = $file->getClientOriginalExtension();
          // File Name
          $filename3 = time().'l3'.$client_id.'.'.$extension;
          // File upload location
          $location = AWS_PATH.'/client_logo/';
          // Upload file
          $file->move($location,$filename3);
        }

        if($request->file('fav_icon')){
          $file = $request->file('fav_icon');
          // File extension
          $extension = $file->getClientOriginalExtension();
          // File Name
          $filename4 = time().'l4'.$client_id.'.'.$extension;
          // File upload location
          $location = AWS_PATH.'/client_logo/';
          // Upload file
          $file->move($location,$filename4);
        }


        $saveData = [
          'parent_client_id'=>Auth::User()->client_id,
          //'code'=>$getCode,
          'name'=>$request->input('name'),

          'is_active'=>$request->input('status') == 1 ? 'y' : 'n',

          'active_from'=>$request->active_from ? Carbon::createFromFormat('d-m-Y H:i',$request->active_from)->format('Y-m-d H:i:0') : null,

          'active_to'=>$request->active_to ? Carbon::createFromFormat('d-m-Y H:i',$request->active_to)->format('Y-m-d H:i:0') : null,

          'details'=>$request->input('detail'),
          'completed_step' =>1,
          'created_by'=>Auth::User()->id,
          'copyright'=>$request->input('copyright'),


          'width_demo_data'=>$request->input('width_demo_data') == 1 ? 'y' : 'n',

          'release_status'=>$request->input('release_status') == 1 ? 'y' : 'n',

          // 'primary_color'=>$request->input('primary_color'),
          // 'secondary_color'=>$request->input('secondary_color'),
          
        ];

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
        

        //Insert exam configuration data and return insert id
        $insertId = ClientModel::where('client_id',$client_id)->update($saveData);



       
       
        if($insertId)
        {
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

          /*Update user */
          if($data)
          {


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

          $input['email_verified_at'] = \Carbon\Carbon::now()->toDateTimeString();


          $data = User::create($input);

          ClientModel::where('client_id',$client_id)->update(['completed_step'=>2]);

          $insertId = $data->save();
          $insertId = $data->id;

          /*New user create*/
          if($insertId)
          {

            

            $role = RoleModel::create(['name' => $client_id,'guard_name'=>'web','system_create'=>'y','client_id'=>$client_id]);

            $getPermissions = PermissionsModel::setClientPermission($client_id,$role->id,$insertId);

            User::where('id',$insertId)->update(['role'=>$role->id]);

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
        $isDelete =ClientPackageModel::where('client_id',$client_id)->delete();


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
    
        if($insertId)
        {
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
              return redirect(Route('client.view',$client_id));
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
          }
          
          $getPermissions = PermissionsModel::setClientPermission($client_id,$role->id,$getUser->id,$request->permission);

          ClientModel::where('client_id',$client_id)->update(['completed_step'=>3]);
          DB::commit();


          /*Set default client value*/
        

          $per_formance = DB::select('call sp_DefaultDataSetClient('.$getUser->client_id.')');




          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Client')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfullyAccessPermission',['title'=>$this->data['client_per_info']->name]));
            return redirect(Route('client.view',$client_id));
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

              $user = User::where('client_id',$request->client_id)->first();
              if($user){
                $user->status = ($request->status=='y')?1:0;
                $user->save();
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
    
}
