<?php

namespace App\Http\Controllers;

use App\User;
use App\Allstate;
use App\Allcity;
use App\Allcountry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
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
use App\Models\ActivityLog;




class AccessModuleController extends Controller
{

    public function __construct()
    {
        return $this->middleware('auth');
    }
    



    public function index(Request $request)
    {

      if(!(Gate::check('All Permission') || Gate::check('access_module.index')))
      {

        return redirect()->back()->withErrors(trans('flash.NoPermission'));
        
      }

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
      $this->data['dt_ajax_url'] = route('access_module.getAjax');
      $this->data['columnSort'] =  $columnSort;


      $clientCount = ModuleModel::count();

      $this->data['create_assignment_btn'] = $clientCount ? '<div class="create-btn pull-right"></div>' : '';

      $this->data['create_assignment_btn_new'] = $clientCount ? '' : '<div class="create-btn"></div>';



      return view('admin.access_module.index',$this->data);      
    }


    public function getAjax(Request $request)
    {

      if($request->ajax()) {



        $column_list = [
            "1" => 'module_id',
            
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

        $module = new ModuleModel;

        //$clientList = $client->where('code',)
       
        $preXhrDt = array();


        $module = $module->where('status','on');
         
        $moduleinfo = $module->get();


        $iTotalRecords = count($moduleinfo);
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

       
        $moduleInfoList = $module->orderBy($orderColumn, $order['dir'])->limit($iDisplayLength)->offset($iDisplayStart)->get();

        //print_r($questions);die;
        $i = $iDisplayStart;
        $status_list = [
        'on' => ['color'=>'green','label'=>'Active'],
        'off' => ['color'=>'red','label'=>'Inactive'],
        ];


        foreach ($moduleInfoList as $key => $listRecode) {

            $actions = "";

            $view ="";
            $delete = "";
         
            $status = $status_list[$listRecode->status];
            
            $view .= '<a class="btn btn-primary" href="'.route('access_module.view',$listRecode->module_id) .'">
            <i class="glyphicon glyphicon-eye-open"></i></a>';

              
            $records["data"][] = [ 
             

              $listRecode->module_id,
             
              $listRecode->name,

              $listRecode->description,

              $status_list[$listRecode->status]['label'],
              
              $view
            ];
        }

        $records["draw"] = $sEcho;
        $records["recordsTotal"] = $iTotalRecords;
        $records["recordsFiltered"] = $iTotalRecords;


       return response()->json($records);
        }
    }

    public function view(Request $request,$module_id)
    {


      $this->data['package_model'] = ModuleModel::where('module_id',$module_id)->get();

      

      return view('admin.access_module.permission')->with($this->data);

    }

    
}
