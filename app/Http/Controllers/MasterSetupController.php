<?php

namespace App\Http\Controllers;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use DataTables;
use App\Setting;
use App\CategoryModel;
use App\CategoryDetailsModel;
use App\ExaminationNameModel;
use App\QuestionDifficultyModel;
use App\QuestionCategoriesModel;
use App\SectionModel;
use App\SemesterNatureModel;
use App\AcademicStructModel;
use App\FaqModel;
use App\CommonModel;
use App\PoModel;
use App\PoAccountModel;

class MasterSetupController extends Controller
{
  protected $permissions;

  public function __construct()
  {
    $this->permissions = ['master_setup_examination','master_setup_question_difficulty','master_setup_question_categories','master_setup_gender','master_setup_section','master_setup_question_type','master_setup_holiday_type','master_setup_degree_type','master_setup_course_type','master_setup_semester_type','master_setup_award','master_setup_result_formate_header','master_setup_camera','master_setup_rfid','All Permission'];
  }
  
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */

  public function index(Request $request)
  {//dd(Auth::user());
    if(!permissionCheck($this->permissions)){
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    if ($request->ajax()) {
      $header_code = $request->header_code;
      $master_setup = DB::table('master_setup_header')->where('code',$header_code)->first();
      $model_name = $master_setup->model_name;
      $primary_key = app("App\\".$model_name)->getKeyName();
      if($header_code=='omp'){
        $results = app("App\\".$model_name);
      }
      else if($header_code=='master_setup_section'){

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $results = app("App\\".$model_name)::leftJoin('adm_tran_academic_struct','adm_tran_academic_struct.academic_struct_id','adm_mst_section.academic_struct_id')->where('adm_mst_section.is_program_section','n')->where('adm_mst_section.client_id', Auth::user()->client_id);
        if(!empty($parentChildAccount))
        {
          $results = $results->where(function($con) use($parentChildAccount){
            $con->whereIn('adm_tran_academic_struct.academic_struct_id',$parentChildAccount)->orWhereNull('adm_tran_academic_struct.academic_struct_id');
          });
        }


        $results = $results->select(['adm_mst_section.*','adm_tran_academic_struct.name as struct_name']);
      }
      /////////////////////////////// Start For FAQ Section ////////////////////////////////
      else if($header_code=='master_setup_faq'){
        $results = DB::table('adm_tran_faq AS atf')->join('adm_mst_faq_categories as amfc','amfc.faq_categories_id','=','atf.faq_categories_id')->select(
          'amfc.name AS category_name'
          ,'atf.faq_id AS faq_id'
          ,'atf.client_id AS client_id'
          ,'atf.question AS name'
          ,'atf.answer AS answer'
          ,'atf.platforms_website AS platforms_website'
          ,'atf.platforms_mobile AS platforms_mobile'
          ,'atf.users_support_staff AS users_support_staff'
          ,'atf.users_support_teacher AS users_support_teacher'
          ,'atf.users_support_students AS users_support_students'
          ,'atf.is_active AS is_active'
        )->orderBy('atf.faq_id', 'desc');
        if(Auth::user()->client_id != "1")
        {
          $results = $results->where(function($query) {
            $query->where('atf.client_id', Auth::user()->client_id)
                  ->orWhere('atf.client_id', 1);
          });
        }
      }
      /////////////////////////////// End For FAQ Section ////////////////////////////////


      /////////////////////////////// Start For CO PO Section ///////////////////////
      else if($header_code=='master_setup_po'){

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $results = DB::table('adm_mst_po AS ampo')
        ->join('adm_mst_po_account as ampa','ampa.po_id','ampo.po_id')
        ->join('adm_tran_academic_struct as atas','atas.academic_struct_id','ampa.academic_struct_id')
        ->select(
          'ampo.po_id AS po_id'
          ,'ampo.name AS name'
          ,'ampo.is_active AS is_active'
          ,'ampa.academic_struct_id AS academic_struct'
          ,DB::raw("GROUP_CONCAT(atas.name SEPARATOR ',') as `academic_struct_name`")
        )
        ->where('ampo.client_id', '=' , Auth::User()->client_id)
        ->where('ampo.is_pso', 'n');

        if(!empty($parentChildAccount))
        {
          $results = $results->where(function($con) use($parentChildAccount){
            $con->whereIn('atas.academic_struct_id',$parentChildAccount)->orWhereNull('atas.academic_struct_id');
          });
        }
        
        $results = $results->groupBy('ampo.po_id')
        ->orderBy('ampo.po_order', 'asc');
      }
      /////////////////////////////// End For CO PO Section ///////////////////////

      else if($header_code=='master_setup_semester_type') {
        $results = app("App\\".$model_name)::leftJoin('adm_mst_semester_nature','adm_mst_semester_nature.semester_nature_id','adm_mst_semester_type.semester_nature_id')->where('adm_mst_semester_type.client_id', Auth::user()->client_id)->select(['adm_mst_semester_type.*','adm_mst_semester_nature.name as nature_name']);
      }
      else {
        $results = app("App\\".$model_name)::where('client_id', Auth::user()->client_id);
      }
      if(!permissionCheck([$header_code,'All Permission'])) {
        $results = [];
      }

      $ChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);
      $ParentAccount = CommonModel::parentAccountStructure(Auth::User()->last_login_auth_struct);

      return DataTables::of($results)
        ->addIndexColumn()
        ->filter(function ($query) use ($request, $header_code) {
          if ($request->has('search') && $request->search['value'] != '') {
              $search = $request->search['value'];
              if($header_code=='master_setup_section') 
              {
                $query->where('adm_mst_section.name', 'like', "%{$search}%")
                      ->orWhere('adm_tran_academic_struct.name', 'like', "%{$search}%");
              } 
              else if($header_code=='master_setup_semester_type') 
              {
                $query->where('adm_mst_semester_type.name', 'like', "%{$search}%")
                      ->orWhere('adm_mst_semester_nature.name', 'like', "%{$search}%");
              }
              else if($header_code=='master_setup_faq') 
              {
                $query->where(function($query) use ($search) {
                  $query->where('atf.question', 'like', "%{$search}%")
                        ->orWhere('amfc.name', 'like', "%{$search}%");
                });
              }
              else 
              {
                $query->where('name', 'like', "%{$search}%");
              }
              
              
          }
        })
        ->addColumn('name', function($row) use($primary_key, $master_setup, $header_code) {
            if($header_code=='master_setup_section') {
              return '<div class="d-flex flex-column">'.$row->name.(($row->is_default=='y') ? ' (Default)' : '').'<small class="emp_post text-truncate text-muted">'.$row->struct_name.'</small></div>';
            }
            if($header_code=='master_setup_semester_type') {
              return '<div class="d-flex flex-column">'.$row->name.'<small class="emp_post text-truncate text-muted">'.$row->nature_name.'</small></div>';
            }
            else if($header_code=='master_setup_faq') {
              return '<div class="truncate"><a href="'.route("faq.master_setupfaq_details",[$row->faq_id]).'">'.$row->name.'</a></div>';
            } else {
              return $row->name;
            }
        })
        ->addColumn('academic_struct_name', function($row) use($primary_key, $master_setup, $header_code) {
            if($header_code=='master_setup_po') {

              if(isset($row->academic_struct_name)) { 
              $new_array = explode(',',$row->academic_struct_name);
              }
              $returnhtml = '';
              if(count($new_array) > 1)
              {
                $returnhtml .= '<div class="h-px-25">';
                  $returnhtml .= '<div class="dropdown h-25">';
                    $returnhtml .= '<small class="mb-1">'.str_limit($new_array[0], 16, '..').'</small>';

                    $returnhtml .= '<small type="button" class="text-primary" 
                                  id="dropdownLabelOne"
                                  data-bs-toggle="dropdown"
                                  aria-haspopup="true"
                                  aria-expanded="false"> &'.(count($new_array)-1).' More
                                </small>';

                    $returnhtml .= '<div  style="z-index: 10000;" class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownLabelOne">';
                                if (is_array($new_array) && count($new_array) > 0){
                                foreach($new_array as $info){
                    $returnhtml .= '<a class="dropdown-item" href="javascript:void(0)">
                                    <i class="badge badge-dot bg-success me-1"></i>
                                    <span class="align-middle">'.$info.'</span>
                                  </a>';
                                  }
                                }
                    $returnhtml .= '</div>';

                  $returnhtml .= '</div>';
                $returnhtml .= '</div>';
              }
              elseif(count($new_array) == 1)
              {
                $returnhtml .= str_limit($new_array[0], 15, '...');
              }
              else
              {
                $returnhtml .= '';
              }

              return $returnhtml;
            }
            else {
              return '';
            }
        })
        ->addColumn('action', function($row) use($primary_key, $master_setup, $header_code,$ChildAccount,$ParentAccount){
          $btn = '<div class="d-inline-block">
            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
            <div class="dropdown-menu dropdown-menu-end m-0">';

            if($header_code=='master_setup_faq') {

              if(($row->client_id == Auth::user()->client_id) ||  (Auth::user()->client_id == '1'))
              {
                $btn .='<a href="'.route("faq.editfaq",[$row->faq_id]).'" class="dropdown-item">Edit</a>';

                $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->faq_id.'" data-action="'.route('faq.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>';
                $btn .='<form class="form-delete" id="form_delete_'.$row->faq_id.'" data-title="'.$row->name.'" action="'.route("faq.delete",$row->faq_id).'" method="post">
                    '.csrf_field().'
                    <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                    <button type="submit" class="dropdown-item text-danger">Delete</button>
                    </form>
                  </div>';
              }

            }
            else if($header_code=='master_setup_po') {


               // $btn .='<a href="'.route("master_setup.edit_po",[$row->po_id]).'" class="dropdown-item">Edit1</a>';

                $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->po_id.'" data-action="'.route('master_setup.change_status_po').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>';
                $btn .='<form class="form-delete" id="form_delete_'.$row->po_id.'" data-title="'.$row->name.'" action="'.route("master_setup.delete_po",$row->po_id).'" method="post">
                    '.csrf_field().'
                    <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                    <button type="submit" class="dropdown-item text-danger">Delete</button>
                    </form>
                  </div>';
     

            }
            else
            {

              if($header_code=='master_setup_section')
              {



                if($row->academic_struct_id && in_array($row->academic_struct_id,$ChildAccount))
                {
                  $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->$primary_key.'" data-action="'.route('master_setup.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                 
                    $btn .='<div class="dropdown-divider"></div>
                      <form class="form-delete" id="form_delete_'.$row->$primary_key.'" data-title="'.$row->name.'" action="'.route("master_setup.delete",$row->$primary_key).'" method="post">
                      '.csrf_field().'
                      <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                      </form>
                    </div>';
                }
                else
                {
                  if(empty($ParentAccount))
                  {
                    


                    $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->$primary_key.'" data-action="'.route('master_setup.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                 
                    $btn .='<div class="dropdown-divider"></div>
                      <form class="form-delete" id="form_delete_'.$row->$primary_key.'" data-title="'.$row->name.'" action="'.route("master_setup.delete",$row->$primary_key).'" method="post">
                      '.csrf_field().'
                      <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                      </form>
                    </div>';
                    


                  }
                }

                

              }
              else
              {


                if($master_setup->has_details=='y') {
                  $btn .='<a href="'.route("master_setup.details",[$master_setup->id,$row->$primary_key]).'" class="dropdown-item">View Details</a>';
                }

                $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->$primary_key.'" data-action="'.route('master_setup.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                if($header_code!='omp')
                {
                  $btn .='<div class="dropdown-divider"></div>
                    <form class="form-delete" id="form_delete_'.$row->$primary_key.'" data-title="'.$row->name.'" action="'.route("master_setup.delete",$row->$primary_key).'" method="post">
                    '.csrf_field().'
                    <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                    <button type="submit" class="dropdown-item text-danger">Delete</button>
                    </form>
                  </div>';
                }


              }



              
            }
            $btn .='</div>';
            if($header_code!='master_setup_faq')
            {
              if($header_code=='master_setup_section')
              {
                if($row->academic_struct_id && in_array($row->academic_struct_id,$ChildAccount))
                {
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.update",$row->$primary_key).'" data-title="'.__('adminstaticword.Edit').' '.$master_setup->name.'"><i class="text-primary ti ti-pencil"></i></a>';
                }
                else
                {

                 
                  if(empty($ParentAccount) || (count($ParentAccount) == 1))
                  {
                    $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.update",$row->$primary_key).'" data-title="'.__('adminstaticword.Edit').' '.$master_setup->name.'"><i class="text-primary ti ti-pencil"></i></a>';
                  }
                }

                

              }
              else if($header_code=='master_setup_po')
              {
                
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.edit_po",$row->$primary_key).'"><i class="text-primary ti ti-pencil"></i></a>';

              }
              else
              {
                $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.update",$row->$primary_key).'" data-title="'.__('adminstaticword.Edit').' '.$master_setup->name.'"><i class="text-primary ti ti-pencil"></i></a>';
              }
              
            }
          return $btn;
        })
        ->rawColumns(['name','action','academic_struct_name'])
        ->make(true);
    } else {
      $headers = DB::table('master_setup_header')->where('is_active','y')->orderBy('ordering','asc')->get();
      $this->data['headers'] = [];
      foreach($headers as $key => $header)
      {
        if(permissionCheck([$header->code,'All Permission'])) {
          $this->data['headers'][] = $header;
        }
      }
      $this->data['code'] = $request->has('code') ? $request->get('code') : $this->data['headers'][0]->code;
      $this->data['tab_content'] = view(theme_admin.'.master_setup.tabs.examination', $this->data)->render();
      return view(theme_admin.'.master_setup.index',$this->data);
    }
  }

  public function index_course(Request $request)
  {//dd(Auth::user());
    if(!permissionCheck($this->permissions)){
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    if ($request->ajax()) {
      $header_code = $request->header_code;
      $master_setup = DB::table('master_setup_header')->where('code',$header_code)->first();
      $model_name = $master_setup->model_name;
      $primary_key = app("App\\".$model_name)->getKeyName();
      if($header_code=='omp'){
        $results = app("App\\".$model_name);
      }
      else if($header_code=='master_setup_section'){

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $results = app("App\\".$model_name)::leftJoin('adm_tran_academic_struct','adm_tran_academic_struct.academic_struct_id','adm_mst_section.academic_struct_id')->where('adm_mst_section.is_program_section','n')->where('adm_mst_section.client_id', Auth::user()->client_id);
        if(!empty($parentChildAccount))
        {
          $results = $results->where(function($con) use($parentChildAccount){
            $con->whereIn('adm_tran_academic_struct.academic_struct_id',$parentChildAccount)->orWhereNull('adm_tran_academic_struct.academic_struct_id');
          });
        }


        $results = $results->select(['adm_mst_section.*','adm_tran_academic_struct.name as struct_name']);
      }
      /////////////////////////////// Start For FAQ Section ////////////////////////////////
      else if($header_code=='master_setup_faq'){
        $results = DB::table('adm_tran_faq AS atf')->join('adm_mst_faq_categories as amfc','amfc.faq_categories_id','=','atf.faq_categories_id')->select(
          'amfc.name AS category_name'
          ,'atf.faq_id AS faq_id'
          ,'atf.client_id AS client_id'
          ,'atf.question AS name'
          ,'atf.answer AS answer'
          ,'atf.platforms_website AS platforms_website'
          ,'atf.platforms_mobile AS platforms_mobile'
          ,'atf.users_support_staff AS users_support_staff'
          ,'atf.users_support_teacher AS users_support_teacher'
          ,'atf.users_support_students AS users_support_students'
          ,'atf.is_active AS is_active'
        )->orderBy('atf.faq_id', 'desc');
        if(Auth::user()->client_id != "1")
        {
          $results = $results->where(function($query) {
            $query->where('atf.client_id', Auth::user()->client_id)
                  ->orWhere('atf.client_id', 1);
          });
        }
      }
      /////////////////////////////// End For FAQ Section ////////////////////////////////


      /////////////////////////////// Start For CO PO Section ///////////////////////
      else if($header_code=='master_setup_po'){

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $results = DB::table('adm_mst_po AS ampo')
        ->join('adm_mst_po_account as ampa','ampa.po_id','ampo.po_id')
        ->join('adm_tran_academic_struct as atas','atas.academic_struct_id','ampa.academic_struct_id')
        ->select(
          'ampo.po_id AS po_id'
          ,'ampo.name AS name'
          ,'ampo.is_active AS is_active'
          ,'ampa.academic_struct_id AS academic_struct'
          ,DB::raw("GROUP_CONCAT(atas.name SEPARATOR ',') as `academic_struct_name`")
        )
        ->where('ampo.client_id', '=' , Auth::User()->client_id)
        ->where('ampo.is_pso', 'n');

        if(!empty($parentChildAccount))
        {
          $results = $results->where(function($con) use($parentChildAccount){
            $con->whereIn('atas.academic_struct_id',$parentChildAccount)->orWhereNull('atas.academic_struct_id');
          });
        }
        
        $results = $results->groupBy('ampo.po_id')
        ->orderBy('ampo.po_order', 'asc');
      }
      /////////////////////////////// End For CO PO Section ///////////////////////

      else if($header_code=='master_setup_semester_type') {
        $results = app("App\\".$model_name)::leftJoin('adm_mst_semester_nature','adm_mst_semester_nature.semester_nature_id','adm_mst_semester_type.semester_nature_id')->where('adm_mst_semester_type.client_id', Auth::user()->client_id)->select(['adm_mst_semester_type.*','adm_mst_semester_nature.name as nature_name']);
      }
      else {
        $results = app("App\\".$model_name)::where('client_id', Auth::user()->client_id);
      }
      if(!permissionCheck([$header_code,'All Permission'])) {
        $results = [];
      }

      $ChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);
      $ParentAccount = CommonModel::parentAccountStructure(Auth::User()->last_login_auth_struct);

      return DataTables::of($results)
        ->addIndexColumn()
        ->filter(function ($query) use ($request, $header_code) {
          if ($request->has('search') && $request->search['value'] != '') {
              $search = $request->search['value'];
              if($header_code=='master_setup_section') 
              {
                $query->where('adm_mst_section.name', 'like', "%{$search}%")
                      ->orWhere('adm_tran_academic_struct.name', 'like', "%{$search}%");
              } 
              else if($header_code=='master_setup_semester_type') 
              {
                $query->where('adm_mst_semester_type.name', 'like', "%{$search}%")
                      ->orWhere('adm_mst_semester_nature.name', 'like', "%{$search}%");
              }
              // else if($header_code=='master_setup_faq') 
              // {
              //   $query->where(function($query) use ($search) {
              //     $query->where('atf.question', 'like', "%{$search}%")
              //           ->orWhere('amfc.name', 'like', "%{$search}%");
              //   });
              // }
              else 
              {
                $query->where('name', 'like', "%{$search}%");
              }
              
              
          }
        })
        ->addColumn('name', function($row) use($primary_key, $master_setup, $header_code) {
            if($header_code=='master_setup_section') {
              return '<div class="d-flex flex-column">'.$row->name.(($row->is_default=='y') ? ' (Default)' : '').'<small class="emp_post text-truncate text-muted">'.$row->struct_name.'</small></div>';
            }
            if($header_code=='master_setup_semester_type') {
              return '<div class="d-flex flex-column">'.$row->name.'<small class="emp_post text-truncate text-muted">'.$row->nature_name.'</small></div>';
            }
            else if($header_code=='master_setup_faq') {
              return '<div class="truncate"><a href="'.route("faq.master_setupfaq_details",[$row->faq_id]).'">'.$row->name.'</a></div>';
            } else {
              return $row->name;
            }
        })
        ->addColumn('academic_struct_name', function($row) use($primary_key, $master_setup, $header_code) {
            if($header_code=='master_setup_po') {

              if(isset($row->academic_struct_name)) { 
              $new_array = explode(',',$row->academic_struct_name);
              }
              $returnhtml = '';
              if(count($new_array) > 1)
              {
                $returnhtml .= '<div class="h-px-25">';
                  $returnhtml .= '<div class="dropdown h-25">';
                    $returnhtml .= '<small class="mb-1">'.str_limit($new_array[0], 16, '..').'</small>';

                    $returnhtml .= '<small type="button" class="text-primary" 
                                  id="dropdownLabelOne"
                                  data-bs-toggle="dropdown"
                                  aria-haspopup="true"
                                  aria-expanded="false"> &'.(count($new_array)-1).' More
                                </small>';

                    $returnhtml .= '<div  style="z-index: 10000;" class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownLabelOne">';
                                if (is_array($new_array) && count($new_array) > 0){
                                foreach($new_array as $info){
                    $returnhtml .= '<a class="dropdown-item" href="javascript:void(0)">
                                    <i class="badge badge-dot bg-success me-1"></i>
                                    <span class="align-middle">'.$info.'</span>
                                  </a>';
                                  }
                                }
                    $returnhtml .= '</div>';

                  $returnhtml .= '</div>';
                $returnhtml .= '</div>';
              }
              elseif(count($new_array) == 1)
              {
                $returnhtml .= str_limit($new_array[0], 15, '...');
              }
              else
              {
                $returnhtml .= '';
              }

              return $returnhtml;
            }
            else {
              return '';
            }
        })
        ->addColumn('action', function($row) use($primary_key, $master_setup, $header_code,$ChildAccount,$ParentAccount){
          $btn = '<div class="d-inline-block">
            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
            <div class="dropdown-menu dropdown-menu-end m-0">';

            if($header_code=='master_setup_faq') {

              if(($row->client_id == Auth::user()->client_id) ||  (Auth::user()->client_id == '1'))
              {
                $btn .='<a href="'.route("faq.editfaq",[$row->faq_id]).'" class="dropdown-item">Edit</a>';

                $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->faq_id.'" data-action="'.route('faq.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>';
                $btn .='<form class="form-delete" id="form_delete_'.$row->faq_id.'" data-title="'.$row->name.'" action="'.route("faq.delete",$row->faq_id).'" method="post">
                    '.csrf_field().'
                    <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                    <button type="submit" class="dropdown-item text-danger">Delete</button>
                    </form>
                  </div>';
              }

            }
            else if($header_code=='master_setup_po') {


               // $btn .='<a href="'.route("master_setup.edit_po",[$row->po_id]).'" class="dropdown-item">Edit1</a>';

                $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->po_id.'" data-action="'.route('master_setup.change_status_po').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>';
                $btn .='<form class="form-delete" id="form_delete_'.$row->po_id.'" data-title="'.$row->name.'" action="'.route("master_setup.delete_po",$row->po_id).'" method="post">
                    '.csrf_field().'
                    <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                    <button type="submit" class="dropdown-item text-danger">Delete</button>
                    </form>
                  </div>';
     

            }
            else
            {

              if($header_code=='master_setup_section')
              {



                if($row->academic_struct_id && in_array($row->academic_struct_id,$ChildAccount))
                {
                  $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->$primary_key.'" data-action="'.route('master_setup.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                 
                    $btn .='<div class="dropdown-divider"></div>
                      <form class="form-delete" id="form_delete_'.$row->$primary_key.'" data-title="'.$row->name.'" action="'.route("master_setup.delete",$row->$primary_key).'" method="post">
                      '.csrf_field().'
                      <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                      </form>
                    </div>';
                }
                else
                {
                  if(empty($ParentAccount))
                  {
                    


                    $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->$primary_key.'" data-action="'.route('master_setup.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                 
                    $btn .='<div class="dropdown-divider"></div>
                      <form class="form-delete" id="form_delete_'.$row->$primary_key.'" data-title="'.$row->name.'" action="'.route("master_setup.delete",$row->$primary_key).'" method="post">
                      '.csrf_field().'
                      <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                      </form>
                    </div>';
                    


                  }
                }

                

              }
              else
              {


                if($master_setup->has_details=='y') {
                  $btn .='<a href="'.route("master_setup.details",[$master_setup->id,$row->$primary_key]).'" class="dropdown-item">View Details</a>';
                }

                $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->$primary_key.'" data-action="'.route('master_setup.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                if($header_code!='omp')
                {
                  $btn .='<div class="dropdown-divider"></div>
                    <form class="form-delete" id="form_delete_'.$row->$primary_key.'" data-title="'.$row->name.'" action="'.route("master_setup.delete",$row->$primary_key).'" method="post">
                    '.csrf_field().'
                    <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                    <button type="submit" class="dropdown-item text-danger">Delete</button>
                    </form>
                  </div>';
                }


              }



              
            }
            $btn .='</div>';
            if($header_code!='master_setup_faq')
            {
              if($header_code=='master_setup_section')
              {
                if($row->academic_struct_id && in_array($row->academic_struct_id,$ChildAccount))
                {
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.update",$row->$primary_key).'" data-title="'.__('adminstaticword.Edit').' '.$master_setup->name.'"><i class="text-primary ti ti-pencil"></i></a>';
                }
                else
                {

                 
                  if(empty($ParentAccount) || (count($ParentAccount) == 1))
                  {
                    $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.update",$row->$primary_key).'" data-title="'.__('adminstaticword.Edit').' '.$master_setup->name.'"><i class="text-primary ti ti-pencil"></i></a>';
                  }
                }

                

              }
              else if($header_code=='master_setup_po')
              {
                
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.edit_po",$row->$primary_key).'"><i class="text-primary ti ti-pencil"></i></a>';

              }
              else
              {
                $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.update",$row->$primary_key).'" data-title="'.__('adminstaticword.Edit').' '.$master_setup->name.'"><i class="text-primary ti ti-pencil"></i></a>';
              }
              
            }
          return $btn;
        })
        ->rawColumns(['name','action','academic_struct_name'])
        ->make(true);
    } else {
      $headers = DB::table('master_setup_header')->where('is_active','y')->orderBy('ordering','asc')->get();
      $this->data['headers'] = [];
      foreach($headers as $key => $header)
      {
        if(permissionCheck([$header->code,'All Permission'])) {
          $this->data['headers'][] = $header;
        }
      }
      $this->data['code'] = $request->has('code') ? $request->get('code') : $this->data['headers'][0]->code;
      $this->data['tab_content'] = view(theme_admin.'.master_setup.tabs.course', $this->data)->render();
      return view(theme_admin.'.master_setup.index',$this->data);
    }
  }
  /**
   * Master Setup Create
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
  */

	public function create(Request $request)
	{
		if($request->isMethod('post')) {
			$rule  =  array(
				'name' => 'required',
        'header_code' => 'required'
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
				DB::beginTransaction();
				try {
					$input = array(
						'name'        		    => $request->name,
						'client_id'						=> Auth::User()->client_id,
						'created_by'					=> Auth::User()->id	
					);
          if($request->header_code == 'master_setup_question_type')
          {
            $input['question_type_id'] = !empty($request->question_type_id) ? $request->question_type_id : 5;
            $input['menual_order'] = 11;
            $input['is_numeric_or_single_word'] = $request->is_numeric_or_single_word;
          }
          if($request->header_code == 'master_setup_section')
          {
            $input['academic_struct_id'] = $request->academic_struct_id;
          }
          if($request->header_code == 'master_setup_semester_type')
          {
            $input['semester_nature_id'] = $request->semester_nature_id;
          }
          $master_setup = DB::table('master_setup_header')->where('code',$request->header_code)->first();
          $model_name = $master_setup->model_name;
					$data = app("App\\".$model_name)::create($input);
					$data->save();
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>$master_setup->name]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->name])]);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
		} else {
			$this->data['header_code'] = $request->header_code;
      if($request->header_code == 'master_setup_question_type') {
        $this->data['mst_question_type'] = DB::table('adm_mst_question_type')->where('is_active','y')->orderBy('menual_order')->get(['question_type_id','name']);
      }
      if($request->header_code == 'master_setup_semester_type') {
        $this->data['semester_nature'] = SemesterNatureModel::where('client_id',Auth::User()->client_id)->where('is_active','y')->get();
      }
      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
			$formHtml = view(theme_admin.'.master_setup.form', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('master_setup.create')]);
		}
	}

  /**
   * Master Setup Update
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
  */

	public function update(Request $request, $id)
	{
    $header_code = $request->header_code;
    $master_setup = DB::table('master_setup_header')->where('code',$header_code)->first();
    $model_name = $master_setup->model_name;
		if($request->isMethod('post')) { 
			$rule  =  array(
				'name' => 'required',
        'header_code' => 'required'
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
				DB::beginTransaction();
				try {
					$data = app("App\\".$model_name)::findOrFail($id);
					$input = array(
						'name'        		    => $request->name,
						'updated_by'					=> Auth::User()->id	
					);
          if($request->header_code == 'master_setup_question_type')
          {
            $input['question_type_id'] = !empty($request->question_type_id) ? $request->question_type_id : 5;
            $input['menual_order'] = 11;
            $input['is_numeric_or_single_word'] = $request->is_numeric_or_single_word;
          }
          if($request->header_code == 'master_setup_section')
          {
            $input['academic_struct_id'] = $request->academic_struct_id;
          }
          if($request->header_code == 'master_setup_semester_type')
          {
            $input['semester_nature_id'] = $request->semester_nature_id;
          }        
					$data->update($input);
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>$master_setup->name]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->name])]);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
		} else {
			$this->data['row'] = app("App\\".$model_name)::findOrFail($id);
      $this->data['header_code'] = $header_code;
      if($request->header_code == 'master_setup_question_type') {
        $this->data['mst_question_type'] = DB::table('adm_mst_question_type')->where('is_active','y')->orderBy('menual_order')->get(['question_type_id','name']);
      }
      if($request->header_code == 'master_setup_semester_type') {
        $this->data['semester_nature'] = SemesterNatureModel::where('client_id',Auth::User()->client_id)->where('is_active','y')->get();
      }
      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
			$formHtml = view(theme_admin.'.master_setup.form', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('master_setup.update', $id)]);
		}
	}

  /**
   * Master Setup Details
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
  */

  public function details(Request $request, $hid, $id)
  {
    $master_setup = DB::table('master_setup_header')->where('id',$hid)->first();
    if(!permissionCheck([$master_setup->code,'All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $model_name = $master_setup->model_name;
    $primary_key = app("App\\".$model_name)->getKeyName();
    $master_setup_details = app("App\\".$model_name)::where($primary_key,$id)->first();
    $this->data['master_setup'] = $master_setup;
    $this->data['master_setup_details'] = $master_setup_details;
    return view(theme_admin.'.master_setup.'.$master_setup->code, $this->data);
  }

  /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_status(Request $request)
  {
		// if(!(Gate::check('All Permission') || Gate::check('term.update')))
		// {
		// 	return response()->json(['error' => trans('flash.NoPermission')]);
		// }
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
          'header_code' => 'required'
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $header_code = $request->header_code;
              $master_setup = DB::table('master_setup_header')->where('code',$header_code)->first();
              $model_name = $master_setup->model_name;
              $data = app("App\\".$model_name)::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              DB::commit();
							$status_change = ['module'=>$master_setup->name,'title'=>$data->name];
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
    if($request->ajax()) {
      DB::beginTransaction();
			try {
        $header_code = $request->header_code;
        $master_setup = DB::table('master_setup_header')->where('code',$header_code)->first();
        $model_name = $master_setup->model_name;
        $data = app("App\\".$model_name)::findOrFail($request->id);
        $old_data = $data;
        $data->delete();
        DB::commit();
        return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>$master_setup->name]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
    }
  } 

  public function create_po(Request $request)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required',
        'academic_struct_id' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {

          //dd($request->academic_struct_id);

          $input = array(
            'name'                => $request->name,
            'po_order'            => $request->po_order,
            'description'         => $request->description,
            'client_id'           => Auth::User()->client_id,
            'created_by'          => Auth::User()->id 
          );
          $master_setup = DB::table('master_setup_header')->where('code',$request->header_code)->first();
          $data = PoModel::create($input);

          
         // $data->save();
          DB::commit();

          if(isset($data))
          {
            $academicStructIds = $request->academic_struct_id;
            if(isset($academicStructIds))
            {
              foreach ($academicStructIds as $academicStructId) {
                DB::beginTransaction();
                $input1 = array(
                          'po_id'               => $data->po_id,
                          'academic_struct_id'  => $academicStructId,
                          'client_id'           => Auth::user()->client_id,
                          'created_by'          => Auth::user()->id,
                          'updated_by'          => Auth::user()->id
                      );

                      $data1 = PoAccountModel::create($input1);
                DB::commit();
              }
            }
          }

          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>$master_setup->name]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['header_code'] = $request->header_code;

      $results = DB::table('adm_mst_po AS ampo')       
        ->where('ampo.client_id', '=' , Auth::User()->client_id)
        ->where('ampo.is_pso', 'n')
        ->orderBy('ampo.po_order','desc')->limit(1)->first();

      if((isset($results->po_order)) && ($results->po_order > 0))
      {
        $ore = $results->po_order;
      }
      else
      {
        $ore = 0;
      }
      $po_new_order = ($ore + 1);

      //$po_new_order = ($results->po_order + 1);
      $new_name = 'PO' . $po_new_order;
      $this->data['name'] = $new_name;
      $this->data['po_order'] = $po_new_order;
      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
      $formHtml = view(theme_admin.'.master_setup.create_po_form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('master_setup.create_po')]);
    }
  }

  public function change_status_po(Request $request)
  {
      if($request->ajax()) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'status' => 'required',
            'header_code' => 'required'
        ]);
        if($validator->fails()) {
            return response()->json(['error' => trans('flash.UpdateError')]);
        } else {
            DB::beginTransaction();
            try {

                $data = PoModel::findOrFail($request->id);
                $data->is_active = $request->status;
                $data->save();
                DB::commit();
                              $status_change = ['module'=>'PO (Program Outcomes)','title'=>$data->name];
                return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
            }   
            catch(Exception $e) {   
                DB::rollback(); 
                return back();
            }
        }
      }
  }
  public function delete_po(Request $request, $id)
  {
      if($request->ajax()) {
        DB::beginTransaction();
              try {
          $header_code = $request->header_code;
          
          $data = PoModel::findOrFail($request->id);
          $old_data = $data;
          $data->delete();
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>'PO (Program Outcomes)']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
              }   
              catch(Exception $e) {   
                      DB::rollback(); 
                      return back();
              }
      }
  }
  public function edit_po(Request $request, $po_id)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        //'name' => 'required',
        'academic_struct_id' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {

          //dd($request->academic_struct_id);
          $poRecord = PoModel::find($request->po_id);
          if($poRecord) {
          $input = array(
            'description'         => $request->description,
            'client_id'           => Auth::User()->client_id,
            'created_by'          => Auth::User()->id 
          );
          
          //$data = PoModel::create($input);
          $poRecord->update($input);

        }
        $master_setup = DB::table('master_setup_header')->where('code',$request->header_code)->first();
          
         // $data->save();
          DB::commit();
          //dd($request->academic_struct_id);
          // if(isset($data))
          // {
            $academicStructIds = $request->academic_struct_id;
            if(isset($academicStructIds))
            {

              $po_account_foradd = DB::table('adm_mst_po_account')
              ->where('po_id',$request->po_id)
              ->where('client_id', '=' , Auth::User()->client_id)
              ->pluck('academic_struct_id')
              ->toArray();
              foreach($academicStructIds as $academicStructId)
              {
                if(!in_array($academicStructId, $po_account_foradd))
                {
                  $input1 = array(
                          'po_id'               => $request->po_id,
                          'academic_struct_id'  => $academicStructId,
                          'client_id'           => Auth::user()->client_id,
                          'created_by'          => Auth::user()->id,
                          'updated_by'          => Auth::user()->id
                      );

                      $data1 = PoAccountModel::create($input1);
                }
              }

              

              $po_account = DB::table('adm_mst_po_account')
              ->where('po_id',$request->po_id)
              ->where('client_id', '=' , Auth::User()->client_id)
              ->select('po_account_id','po_id','academic_struct_id')
              ->get();

              if((isset($po_account)) && (count($po_account) > 0))
              {
                foreach ($po_account as $val)
                {
                  if(!in_array($val->academic_struct_id, $academicStructIds))
                  {
                    $record = PoAccountModel::where('academic_struct_id', $val->academic_struct_id)
                    ->where('client_id', '=' , Auth::User()->client_id)
                    ->where('po_id',$val->po_id)
                    ->where('po_account_id',$val->po_account_id)
                    ->first();
    
                    if ($record) {
                        $record->delete();
                    }

                  }

                }
              }


              //foreach ($academicStructIds as $academicStructId) {
                DB::beginTransaction();
                // $input1 = array(
                //           'po_id'               => $data->po_id,
                //           'academic_struct_id'  => $academicStructId,
                //           'client_id'           => Auth::user()->client_id,
                //           'created_by'          => Auth::user()->id
                //       );

                //       $data1 = PoAccountModel::create($input1);
                DB::commit();
              //}
            }
          // }

          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>$master_setup->name]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$poRecord->name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['header_code'] = $request->header_code;

      $results = DB::table('adm_mst_po')       
        ->where('client_id', '=' , Auth::User()->client_id)
        ->where('po_id', $po_id)->first();

      $results_po_account = DB::table('adm_mst_po_account')       
        ->where('client_id', '=' , Auth::User()->client_id)
        ->where('po_id', $po_id)
        ->pluck('academic_struct_id')
    ->toArray();
//dd($results_po_account);

      $this->data['results'] = $results;
      $this->data['results_po_account'] = $results_po_account;
      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
      $formHtml = view(theme_admin.'.master_setup.edit_po_form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('master_setup.edit_po',$po_id)]);
    }
  }    
}
