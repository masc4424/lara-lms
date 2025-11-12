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
use App\DegreeTypeModel;
use App\FileFormat;
use App\CustomLinkModel;
use App\GroupModel;
use App\ClientSettingsValueModel;
use App\Models\MasterSetupTableCheck;
use App\CategoryCalenderActivityModel;
use App\VenueTypeModel;
use App\QuestionTypeModel;
use App\CourseTypeModel;
use App\Models\MasterSetupHeader;
use App\Models\MasterSetupHeaderGroup;
use App\Models\ResultFormateMarksDivision;
use App\Models\CoursetypeDegreetypeMapping;
use App\MstCourse;
use App\ResultFormateModel;
use App\AuthorityModel;
use App\Helpers\ImageHelper;

class MasterSetupController extends Controller
{
  protected $permissions;

  public function __construct()
  {
    $this->permissions = ['master_setup_examination','master_setup_question_difficulty','master_setup_question_categories','master_setup_gender','master_setup_section','master_setup_question_type','master_setup_holiday_type','master_setup_degree_type','master_setup_course_type','master_setup_semester_type','master_setup_award','master_setup_result_formate_header','master_setup_camera','master_setup_rfid','master_setup_external_link','master_setup_routine_categories', 'master_setup_file_format','master_setup_highest_education_values','master_setup_profession','master_setup_groups','master_setup_category_calender_activity', 'master_setup_venue_type', 'bulk_assign_grading_scheme', 'master_setup_authority', 'All Permission'];
  }
  
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */

  // public function index(Request $request)
  // {
  //   if(!permissionCheck($this->permissions)){
  //     return redirect()->back()->withErrors(trans('flash.NoPermission'));
  //   }
  //   if ($request->ajax()) {
  //     return $this->master_setup_data($request);
  //   }
  //   $headers = DB::table('master_setup_header')
  //       ->where('is_active', 'y')
  //       //->where('master_setup_group_code', 'examination')
  //       ->orderBy('ordering', 'asc')
  //       ->get();
  //   $this->data['headers'] = [];
  //   foreach($headers as $key => $header)
  //   {
  //     if(permissionCheck([$header->code,'All Permission'])) {
  //       $this->data['headers'][] = $header;
  //     }
  //   }

  //   $group_code = [];
  //   foreach($this->data['headers'] as $head) {
  //     $group_code[] = $head->master_setup_group_code;
  //   } 

  //   $group_headers = DB::table('master_setup_header_group')
  //   ->where('is_active', 'y')
  //   ->whereIn('group_code', $group_code)
  //   ->orderBy('ordering', 'asc')
  //   ->get();
  //   $this->data['group_headers'] = [];
    
  //   foreach($group_headers as $key1 => $group_header)
  //   {
  //       $this->data['group_headers'][] = $group_header;
  //   }
  //   $this->data['code'] = $request->has('code') ? $request->get('code') : $this->data['headers'][0]->code;
  //   $this->data['group_code'] = $request->has('group_code') ? $request->get('group_code') : $this->data['group_headers'][0]->group_code;

  //   return view(theme_admin.'.master_setup.index',$this->data);
  // }

  public function index(Request $request)
  {
      if(!permissionCheck($this->permissions)){
          return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      if ($request->ajax()) {
          return $this->master_setup_data($request);
      }
      
      $all_headers = MasterSetupHeader::where('is_active', 'y')
          ->orderBy('ordering', 'asc')
          ->get();
      
      $accessible_group_codes = [];
      foreach($all_headers as $header) {
          if(permissionCheck([$header->code,'All Permission'])) {
              $accessible_group_codes[$header->master_setup_group_code] = true;
          }
      }
  
      $group_headers = MasterSetupHeaderGroup::where('is_active', 'y')
          ->whereIn('group_code', array_keys($accessible_group_codes))
          ->orderBy('ordering', 'asc')
          ->get();
  
      $this->data['group_headers'] = [];
      foreach($group_headers as $key1 => $group_header)
      {
          $this->data['group_headers'][] = $group_header;
      }
  
      $selected_group_code = $request->has('group_code') ? $request->get('group_code') : ($this->data['group_headers'][0]->group_code ?? '');
  
      $headers = MasterSetupHeader::where('is_active', 'y')
          ->where('master_setup_group_code', $selected_group_code)
          ->orderBy('ordering', 'asc')
          ->get();
  
      $this->data['headers'] = [];
      foreach($headers as $key => $header)
      {
          if(permissionCheck([$header->code,'All Permission'])) {
              $this->data['headers'][] = $header;
          }
      }
      
      $this->data['code'] = $request->has('code') ? $request->get('code') : ($this->data['headers'][0]->code ?? '');
      $this->data['group_code'] = $selected_group_code;
      $this->data['client_setting'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('is_section_order');

      return view(theme_admin.'.master_setup.index',$this->data);
  }

  // public function group(Request $request, $group_code)
  // {
  //   if(!permissionCheck($this->permissions)){
  //     return redirect()->back()->withErrors(trans('flash.NoPermission'));
  //   }
    
  //   if ($request->ajax()) {
  //     return $this->master_setup_data($request);
  //   }

  //   $headers = DB::table('master_setup_header')
  //       //->join('master_setup_header_group', 'master_setup_header.master_setup_group_code', '=', 'master_setup_header_group.group_code')
  //       // ->where('master_setup_header.group_code', $group_code)
  //       // ->where('master_setup_header.is_active', 'y')
  //       // ->orderBy('master_setup_header.ordering', 'asc')
  //       ->where('is_active', 'y')
  //       ->where('master_setup_group_code', $group_code)
  //       ->orderBy('ordering', 'asc')
  //       ->get();

  //   $this->data['headers'] = [];
  //   foreach($headers as $key => $header)
  //   {
  //     if(permissionCheck([$header->code,'All Permission'])) {
  //       $this->data['headers'][] = $header;
  //     }
  //   }

  //   $group_headers = DB::table('master_setup_header_group')->where('is_active','y')->orderBy('ordering','asc')->get();
  //   $this->data['group_headers'] = [];
  //   foreach($group_headers as $key1 => $group_header)
  //   {
  //       $this->data['group_headers'][] = $group_header;
  //   }

  //   $this->data['code'] = $request->has('code') ? $request->get('code') : $this->data['headers'][0]->code;
  //   $this->data['group_code'] = $request->has('group_code') ? $request->get('group_code') : $this->data['group_headers'][0]->group_code;

  //   return view(theme_admin.'.master_setup.index',$this->data);
  // }

  
  public function group(Request $request, $group_code)
  {
      if(!permissionCheck($this->permissions)){
          return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      
      if ($request->ajax()) {
          return $this->master_setup_data($request);
      }

      // Get headers for current group
      $headers = MasterSetupHeader::where('is_active', 'y')
          ->where('master_setup_group_code', $group_code)
          ->orderBy('ordering', 'asc')
          ->get();
      

      $this->data['headers'] = [];
      foreach($headers as $key => $header)
      {
          if(permissionCheck([$header->code,'All Permission'])) {
              $this->data['headers'][] = $header;
          }
      }

      // Get ALL headers to determine which groups have accessible headers
      $all_headers = MasterSetupHeader::where('is_active', 'y')
          ->get();

      // Filter headers by permission and collect group codes
      $accessible_group_codes = [];
      foreach($all_headers as $header) {
          if(permissionCheck([$header->code,'All Permission'])) {
              $accessible_group_codes[$header->master_setup_group_code] = true;
          }
      }

      // Get group headers only for groups that have accessible headers
      $group_headers = MasterSetupHeaderGroup::where('is_active', 'y')
          ->whereIn('group_code', array_keys($accessible_group_codes))
          ->orderBy('ordering', 'asc')
          ->get();

      $this->data['group_headers'] = [];
      foreach($group_headers as $key1 => $group_header)
      {
          $this->data['group_headers'][] = $group_header;
      }

      $this->data['code'] = $request->has('code') ? $request->get('code') : ($this->data['headers'][0]->code ?? '');
      $this->data['group_code'] = $request->has('group_code') ? $request->get('group_code') : ($this->data['group_headers'][0]->group_code ?? '');
      $this->data['client_setting'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('is_section_order');
  
      // dd($this->data['client_setting']);

      return view(theme_admin.'.master_setup.index',$this->data);
  }
  public function master_setup_data(Request $request)
  {
    // if ($request->ajax()) {
      $header_code = $request->header_code;
      $master_setup = MasterSetupHeader::where('code',$header_code)->first();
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
        $results = FaqModel::from('adm_tran_faq AS atf')->join('adm_mst_faq_categories as amfc','amfc.faq_categories_id','=','atf.faq_categories_id')->select(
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

       // dd($request['search']['value']);

        // $results = DB::table('adm_mst_po AS ampo')
        // ->join('adm_mst_po_account as ampa','ampa.po_id','ampo.po_id')
        // ->join('adm_tran_academic_struct as atas','atas.academic_struct_id','ampa.academic_struct_id')
        // ->select(
        //   'ampo.po_id AS po_id'
        //   ,'ampo.name AS name'
        //   ,'ampo.is_active AS is_active'
        //   ,'ampa.academic_struct_id AS academic_struct'
        //   ,DB::raw("GROUP_CONCAT(atas.name SEPARATOR ',') as `academic_struct_name`")
        // )
        // ->where('ampo.client_id', '=' , Auth::User()->client_id)
        // ->where('ampo.is_pso', 'n');

        //dd($request);
        $results = DegreeTypeModel::from('adm_mst_degree_type as dt')
        ->leftJoin('adm_mst_po as mp', 'mp.degree_type_id', '=', 'dt.degree_type_id')
        ->where('dt.client_id', Auth::User()->client_id);


        if($request['search']['value'])
        {
          $results = $results->where('dt.name','like','%'.$request['search']['value'].'%');
        }

        $results = $results->select(DB::raw('count(mp.po_id) as count'), 'dt.name as degree_type_name','dt.is_active','dt.degree_type_id',
        DB::raw('COUNT(CASE WHEN mp.is_active = "y" THEN 1 END) AS active_count'))
        ->groupBy('dt.degree_type_id');
       // ->get();


        // if(!empty($parentChildAccount))
        // {
        //   $results = $results->where(function($con) use($parentChildAccount){
        //     $con->whereIn('atas.academic_struct_id',$parentChildAccount)->orWhereNull('atas.academic_struct_id');
        //   });
        // }
        
       // $results = $results->groupBy('ampo.po_id')
       // ->orderBy('ampo.po_order', 'asc');
      }
      /////////////////////////////// End For CO PO Section ///////////////////////
      else if($header_code=='master_setup_external_link'){
        $results = CustomLinkModel::from('adm_mst_custom_link as cl')
        ->where('cl.client_id', Auth::User()->client_id)
        ->select('cl.*',
          'cl.display_text AS name'
      );

      }

      else if($header_code=='bulk_assign_grading_scheme'){
        $results = $gdAssign = MstCourse::getAssignedGDMstCourseList();       

      }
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
      //dd($results);

      $index = 0;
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
              else if($header_code=='master_setup_po') 
              {
                $query->where('dt.name', 'like', "%{$search}%");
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
            }
            else if($header_code=='bulk_assign_grading_scheme') {
              return $row->course_name;
            }
            
            else if($header_code=='master_setup_po') {
              return '<div class="truncate">'.$row->degree_type_name.'</div>';
            } else {
              if($master_setup->has_details=='y') 
              {
                return '<a href="'.route("master_setup.details",[$master_setup->id,$row->$primary_key]).'" class="text-body">'.$row->name.'</a>';
              }
              else
              {
                return $row->name;
              }
            }
        })
        ->addColumn('po_count', function($row) use($primary_key, $master_setup, $header_code) {
           if($header_code=='master_setup_po') {
            return $row->count;
          }
        })
        ->addColumn('po_status_count', function($row) use($primary_key, $master_setup, $header_code) {
          if($header_code=='master_setup_po') {
          return '<span class="badge  bg-label-primary">'.$row->active_count.' Active</span>';
          }
        })
   /*     ->addColumn('academic_struct_name', function($row) use($primary_key, $master_setup, $header_code) {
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
        })*/

        ->addColumn('gd_name', function($row) use($primary_key, $master_setup, $header_code) {
           if($header_code=='bulk_assign_grading_scheme') {
            return $row->gd_name;
          }
        })
        ->addColumn('sr_no', function($row) use($index, $master_setup, $header_code) {
           if($header_code=='master_setup_authority') {
            return ++$index;
          }
        })
        ->addColumn('signature', function($row) use($primary_key, $master_setup, $header_code) {
          if ($header_code == 'master_setup_authority') {
            $signaturePath = null;
            $imageHtml = '';

            if (!empty($row->signature) && ImageHelper::file_exists_check('signature/' . $row->signature)) {
              $signaturePath = ImageHelper::file_get_path('signature/' . $row->signature);
              $imageHtml = '<img src="' . $signaturePath . '" alt="Signature" style="width:80px; height:auto;">';
            } else {
              $shortname = strtoupper(substr($row->name ?? 'NA', 0, 2));
              $imageHtml = '<span class="avatar-initial rounded-circle bg-light border text-muted d-inline-flex align-items-center justify-content-center" style="width:80px; height:80px;">' . $shortname . '</span>';
            }

           return '<div class="text-center">' . $imageHtml . '</div>';
          }

          return ''; // return empty if not authority
        })

        ->addColumn('action', function($row) use($primary_key, $master_setup, $header_code,$ChildAccount,$ParentAccount){
          if($header_code == "master_setup_authority") {
            $btn = '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" 
                      data-action="'.route("master_setup.upload_signature",$row->$primary_key).'" 
                      data-title="'.__('adminstaticword.Upload').' '.__('adminstaticword.Signature').'">
                      <i class="text-primary ti ti-upload"></i>
                    </a>';
            return $btn;
          }
          else {
            $btn = '<div class="d-inline-block">
              <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
              <div class="dropdown-menu dropdown-menu-end m-0">';

              if($header_code=='master_setup_faq') {

                if(($row->client_id == Auth::user()->client_id) ||  (Auth::user()->client_id == '1'))
                {
                  if($master_setup->has_edit_option == 'y'){
                    $btn .='<a href="'.route("faq.editfaq",[$row->faq_id]).'" class="dropdown-item">Edit</a>';
                  }

                  $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->faq_id.'" data-action="'.route('faq.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>';
                  if($master_setup->has_delete_option == 'y') {
                    $btn .='<form class="form-delete" id="form_delete_'.$row->faq_id.'" data-title="'.$row->name.'" action="'.route("faq.delete",$row->faq_id).'" method="post">
                        '.csrf_field().'
                        <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                        <button type="submit" class="dropdown-item text-danger">Delete</button>
                        </form>
                      </div>';
                  }
                }

              }
              else if($header_code=='master_setup_po') {


                  $btn .='<a href="'.route("master_setup.add_new_po",[$row->degree_type_id]).'" class="dropdown-item">Add PO</a>';
                // $btn .='<a href="'.route("master_setup.delete_all_po_by_degree_type",[$row->degree_type_id]).'" class="dropdown-item">Delete</a>';

                if($master_setup->has_delete_option == 'y') {
                    $btn .='<form class="form-delete-for-allpo-by-degree" id="form_delete_'.$row->degree_type_id.'" data-title="'.$row->degree_type_name.'" action="'.route("master_setup.delete_all_po_by_degree_type",$row->degree_type_id).'" method="post">
                        '.csrf_field().'
                        <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                        <input type="hidden" name="degree_type_name" value="'.$row->degree_type_name.'">
                        <input type="hidden" name="degree_type_id" value="'.$row->degree_type_id.'">
                        <button type="submit" class="dropdown-item text-danger">Delete</button>
                        </form>
                      </div>';
                }

                  // $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->degree_type_id.'" data-action="'.route('master_setup.change_status_po').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>';
                  // $btn .='<form class="form-delete" id="form_delete_'.$row->degree_type_id.'" data-title="'.$row->degree_type_name.'" action="'.route("master_setup.delete_po",$row->degree_type_id).'" method="post">
                  //     '.csrf_field().'
                  //     <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                  //     <button type="submit" class="dropdown-item text-danger">Delete</button>
                  //     </form>
                  //   </div>';
                  $btn .='';

              }
              else if($header_code=='bulk_assign_grading_scheme') {                
                  $btn .='<div class="dropdown-divider"></div>
                      <form class="form-delete" id="form_delete_'.$row->$primary_key.'" data-title="'.$row->course_name.'" action="'.route("master_setup.delete_gradingScheme",$row->$primary_key).'" method="post">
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
                  
                    if($master_setup->has_delete_option == 'y') {
                      $btn .='<div class="dropdown-divider"></div>
                        <form class="form-delete" id="form_delete_'.$row->$primary_key.'" data-title="'.$row->name.'" action="'.route("master_setup.delete",$row->$primary_key).'" method="post">
                        '.csrf_field().'
                        <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                        <button type="submit" class="dropdown-item text-danger">Delete</button>
                        </form>
                      </div>';
                    }
                  }
                  else
                  {
                    if(empty($ParentAccount))
                    {
                      


                      $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->$primary_key.'" data-action="'.route('master_setup.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                  
                      if($master_setup->has_delete_option == 'y') {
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

                  

                }
                else
                {


                  if($master_setup->has_details=='y') {
                    $btn .='<a href="'.route("master_setup.details",[$master_setup->id,$row->$primary_key]).'" class="dropdown-item">View Details</a>';
                  }

                  if ($header_code == 'master_setup_partial_mark_rules') {
                    $btn .= '<a href="' . route('partial_marks_set_rules.index', [$row->$primary_key]) . '" class="dropdown-item">Set Rules</a>';
                  } 

                  if($header_code=='master_setup_degree_type') {
                    $btn .='<a href="javascript:void(0);" class="dropdown-item form-open" data-action="'.route('master_setup.assignedCourseTypeToDegreeType',$row->$primary_key).'" data-title="Course Type Mapping">Course Type Mapping</a><div class="dropdown-divider"></div>';
                  }

                  if($header_code != 'bulk_assign_grading_scheme'){
                    $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->$primary_key.'" data-action="'.route('master_setup.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                  }
                  
                  if($header_code!='omp' && $master_setup->has_delete_option == 'y')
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
                    if($master_setup->has_edit_option == 'y') {
                      $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.update",$row->$primary_key).'" data-title="'.__('adminstaticword.Edit').' '.$master_setup->name.'"><i class="text-primary ti ti-pencil"></i></a>';
                    }
                  }
                  else
                  {

                  
                    if(empty($ParentAccount) || (count($ParentAccount) == 1))
                    {
                      if($master_setup->has_edit_option == 'y') {
                        $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.update",$row->$primary_key).'" data-title="'.__('adminstaticword.Edit').' '.$master_setup->name.'"><i class="text-primary ti ti-pencil"></i></a>';
                      }
                    }
                  }

                  

                }
                else if($header_code=='master_setup_po')
                {
                  
                  // $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.edit_po",$row->$primary_key).'"><i class="text-primary ti ti-pencil"></i></a>';

                }
                else if($header_code=='bulk_assign_grading_scheme')
                {
                  
                  // $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.edit_po",$row->$primary_key).'"><i class="text-primary ti ti-pencil"></i></a>';

                }
                
                else
                {
                  if($master_setup->has_edit_option == 'y') {
                    $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.update",$row->$primary_key).'" data-title="'.__('adminstaticword.Edit').' '.$master_setup->name.'"><i class="text-primary ti ti-pencil"></i></a>';
                  }
                }
                
              }
            return $btn;
          }
        })
        ->rawColumns(['name','gd_name','action','po_count','po_status_count','signature'])
        ->make(true);
    //}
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
				// 'name' => 'required',
        'header_code' => 'required'
			);
      if($request->header_code == 'master_setup_external_link') {
        $rule['display_text'] = 'required';
        $rule['custom_link'] = 'required|url';
        $rule['colorOptions'] = 'required';
      
      } elseif ($request->header_code == 'master_setup_semester_nature') {
        $rule['name'] = 'required';
        $rule['duration_unit_in_months'] = 'required';
      }
      elseif ($request->header_code == 'bulk_assign_grading_scheme') {
        $rule['mst_courses_id'] = 'required';
        $rule['result_formate_header_id'] = 'required';
      }
       else {
          $rule['name'] = 'required';
      }
      $master_setup = MasterSetupHeader::where('code',$request->header_code)->first();
      $model_name = $master_setup->model_name;
      $model_class = "App\\".$model_name;

      // Case-insensitive duplicate name checking (except for external_link which doesn't use name)
      if($request->header_code != 'master_setup_external_link' && !empty($request->name) && $request->header_code != 'bulk_assign_grading_scheme') {
          $duplicate_check_query = $model_class::where('client_id', Auth::User()->client_id)
              ->whereRaw('LOWER(name) = ?', [strtolower($request->name)]);
          $parent_structure = CommonModel::parentChildAccountStructure($request->academic_struct_id);
          // Special handling for sections with parent structure
          if($request->header_code == 'master_setup_section') {
              $duplicate_check_query->whereIn('academic_struct_id', $parent_structure);
          }
          
          $exists = $duplicate_check_query->exists();
          
          if ($exists) {
              $display_name = $request->name;
              return \Response::json([
                  'errors' => ['name' => ["The '<strong>{$display_name}</strong>' already exists. Names are case-insensitive."]]
              ]);
          }
      }
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
        $parent_structure = CommonModel::parentChildAccountStructure($request->academic_struct_id);
        DB::beginTransaction();
				try {
					$input = array(
						// 'name'        		    => $request->name,
						'client_id'						=> Auth::User()->client_id,
						'created_by'					=> Auth::User()->id	
					);
          if($request->header_code != 'master_setup_external_link') {
            $input['name'] = $request->name;
          }
          if($request->header_code == 'master_setup_course_type')
          {
            $input['is_elective'] = $request->has('is_elective') ? 'y' : 'n';
          }
          if($request->header_code == 'master_setup_question_type')
          {
            $input['question_type_id'] = !empty($request->question_type_id) ? $request->question_type_id : 5;
            $input['menual_order'] = 11;
            $input['is_numeric_or_single_word'] = $request->is_numeric_or_single_word;
          }
          if($request->header_code == 'master_setup_section')
          {
            $input['academic_struct_id'] = $request->academic_struct_id;
            $input['manual_order'] = $request->manual_order;

            $section_name = $request->name;

            $exists = SectionModel::whereIn('academic_struct_id', $parent_structure)->where('name', $section_name)->exists();

            if ($exists) {
              return \Response::json([
                'errors' => ['name' => ["The '{$section_name}' already exists under the selected parent structure."]]
              ]);
            }    
          }
          if($request->header_code == 'master_setup_semester_type')
          {
            $input['semester_nature_id'] = $request->semester_nature_id;
          }
          if($request->header_code == 'master_setup_semester_nature') {
              $input['duration_unit_in_months'] = $request->duration_unit_in_months;
          }
          if($request->header_code == 'master_setup_course_type')
          {
            $input['is_elective'] = $request->has('is_elective') ? 'y' : 'n';
          } 
          if($request->header_code == 'master_setup_category_calender_activity')
          {
            $input['code'] = $request->code;
          }
          if($request->header_code == 'master_setup_external_link') {
            $input['display_text'] = $request->display_text;
            $input['custom_link'] = $request->custom_link;
            $input['set_color'] = $request->colorOptions;
            $input['is_student'] = $request->has('is_student') ? 'y' : 'n';
            $input['is_teacher'] = $request->has('is_teacher') ? 'y' : 'n';
            $input['is_admin'] = $request->has('is_admin') ? 'y' : 'n';
            $input['is_active'] = $request->has('is_active') ? 'y' : 'n';
            
         }

          if($request->header_code == 'bulk_assign_grading_scheme')
          {
            $result_formate_header_id = $request->result_formate_header_id;
            $mst_courses_id = $request->mst_courses_id;

            if(!empty($mst_courses_id)){
              foreach($mst_courses_id as $val){
                $gdAssign = MstCourse::where(['client_id' => Auth::user()->client_id, 'mst_courses_id' => $val])->update(['result_formate_header_id' => $result_formate_header_id]);
              }
            }
            
            $data_title = $master_setup->empty_title;
          }
          else
          {
            $master_setup = MasterSetupHeader::where('code',$request->header_code)->first();
            $model_name = $master_setup->model_name;
            $data = app("App\\".$model_name)::create($input);
            $data->save();

            $data_title = $data->name;
          }         


					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>$master_setup->name]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data_title])]);
				}
				catch(Exception $e) {

					DB::rollback(); 
					return back();
				}
			}
		} else {
			$this->data['header_code'] = $request->header_code;
      if($request->header_code == 'master_setup_question_type') {
          try {
              // Try to query with current user's client_id
              $this->data['mst_question_type'] = QuestionTypeModel::where('is_active', 'y')
                  ->where('client_id', Auth::User()->client_id)
                  ->distinct()
                  ->orderBy('menual_order')
                  ->get(['question_type_id', 'name']);
                  
              // If no records found for current client, try client_id = 1
              if ($this->data['mst_question_type']->isEmpty()) {
                  $this->data['mst_question_type'] = QuestionTypeModel::where('is_active', 'y')
                      ->where('client_id', 1)
                      ->distinct()
                      ->orderBy('menual_order')
                      ->get(['question_type_id', 'name']);
              }
          } catch (\Exception $e) {
              // If client_id column doesn't exist or any error, get all active records
              $this->data['mst_question_type'] = QuestionTypeModel::where('is_active', 'y')
                  ->distinct()
                  ->orderBy('menual_order')
                  ->get(['question_type_id', 'name']);
          }
      }
      if($request->header_code == 'master_setup_semester_type') {
        $this->data['semester_nature'] = SemesterNatureModel::where('client_id',Auth::User()->client_id)->where('is_active','y')->get();
      }

      if($request->header_code == 'bulk_assign_grading_scheme') {
        $this->data['mst_courses'] = MstCourse::getUnassignedGDMstCourseList();
        $this->data['gd_schemes'] = ResultFormateModel::where(['client_id' => Auth::User()->client_id, 'is_active' => 'y'])->get();
      }

      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
      $this->data['client_setting'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('is_section_order');
      //dd($this->data['header_code']);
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
    $master_setup = MasterSetupHeader::where('code',$header_code)->first();
    $model_name = $master_setup->model_name;
		if($request->isMethod('post')) { 
			$rule  =  array(
				// 'name' => 'required',
        'header_code' => 'required'
			);
      if($header_code == 'master_setup_external_link') {
        $rule['display_text'] = 'required';
        $rule['custom_link'] = 'required|url';
        $rule['colorOptions'] = 'required';
      } elseif ($request->header_code == 'master_setup_semester_nature') {
        $rule['name'] = 'required';
        $rule['duration_unit_in_months'] = 'required';

      }
      elseif ($request->header_code == 'bulk_assign_grading_scheme') {
        $rule['mst_courses_id'] = 'required';
        $rule['result_formate_header_id'] = 'required';
      }
      elseif ($request->header_code == 'master_setup_authority') {
        $rule['signature'] = 'required';
      }
      else {
          $rule['name'] = 'required';
      }
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
          $parent_structure = CommonModel::parentChildAccountStructure($request->academic_struct_id);

          if($header_code != 'master_setup_external_link' && !empty($request->name) && $request->header_code != 'bulk_assign_grading_scheme') {
              // Get the model instance to find the primary key
              $model_instance = app("App\\".$model_name);
              $primary_key = $model_instance->getKeyName();
              
              $duplicate_check_query = $model_instance::where('client_id', Auth::User()->client_id)
                  ->whereRaw('LOWER(name) = ?', [strtolower($request->name)])
                  ->where($primary_key, '!=', $id); // Exclude current record from duplicate check
              
              // Special handling for sections with parent structure
              if($header_code == 'master_setup_section') {
                  $duplicate_check_query->whereIn('academic_struct_id', $parent_structure);
              }
              
              $exists = $duplicate_check_query->exists();
              
              if ($exists) {
                  $display_name = $request->name;
                  return \Response::json([
                      'errors' => ['name' => ["The '<strong>{$display_name}</strong>' already exists. Names are case-insensitive."]]
                  ]);
              }
          }

				 DB::beginTransaction();
				try {
					$data = app("App\\".$model_name)::findOrFail($id);
					$input = array(
						// 'name'        		    => $request->name,
						'updated_by'					=> Auth::User()->id	
					);
          if($header_code != 'master_setup_external_link') {
            $input['name'] = $request->name;
          }
          if($request->header_code == 'master_setup_course_type')
          {
              $input['is_elective'] = $request->has('is_elective') ? 'y' : 'n';
          }
          if($request->header_code == 'master_setup_category_calender_activity')
          {
            $input['code'] = $request->code;
          }
          if($request->header_code == 'master_setup_question_type')
          {
            $input['question_type_id'] = !empty($request->question_type_id) ? $request->question_type_id : 5;
            $input['menual_order'] = 11;
            $input['is_numeric_or_single_word'] = $request->is_numeric_or_single_word;
          }
          if($request->header_code == 'master_setup_section')
          {
            $input['academic_struct_id'] = $request->academic_struct_id;
            $input['manual_order'] = $request->manual_order;
            
            $section_name = $request->name;

            $exists = SectionModel::whereIn('academic_struct_id', $parent_structure)->where('name', $section_name)
            ->where('section_id', '!=', $id)->exists();

            if ($exists) {
              return \Response::json([
                'errors' => ['name' => ["The '{$section_name}' already exists under the selected parent structure."]]
              ]);
            }
          }
          if($request->header_code == 'master_setup_semester_type')
          {
            $input['semester_nature_id'] = $request->semester_nature_id;
          }    
          if($request->header_code == 'master_setup_semester_nature') {
              $input['duration_unit_in_months'] = $request->duration_unit_in_months;
          }
  
          if($header_code == 'master_setup_external_link') {
            $input['display_text'] = $request->display_text;
            $input['custom_link'] = $request->custom_link;
            $input['set_color'] = $request->colorOptions;
            $input['is_student'] = $request->has('is_student') ? 'y' : 'n';
            $input['is_teacher'] = $request->has('is_teacher') ? 'y' : 'n';
            $input['is_admin'] = $request->has('is_admin') ? 'y' : 'n';
            $input['is_active'] = $request->has('is_active') ? 'y' : 'n';
          }  


          if($request->header_code == 'bulk_assign_grading_scheme')
          {
            $result_formate_header_id = $request->result_formate_header_id;
            $mst_courses_id = $request->mst_courses_id;
            $gdAssign = MstCourse::where(['client_id' => Auth::user()->client_id, 'mst_courses_id' => $mst_courses_id])->update(['result_formate_header_id' => $result_formate_header_id]);
            $data_title = $master_setup->empty_title;
          }

          if($request->header_code == 'master_setup_authority')
          {
            $data = app("App\\".$model_name)::findOrFail($id);

            if ($request->hasFile('signature')) {
              $file = $request->file('signature');
              $filename = ImageHelper::file_upload($file, 'signature', $data->signature);
              $data->signature = $filename;
            }

            $data->updated_by = Auth::user()->id;
            $data->save();

            $data_title = $data->name;
          }

          else
          {
            $data->update($input);
            $data_title = $data->name;
          }

					
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>$master_setup->name]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data_title])]);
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
        $this->data['mst_question_type'] = QuestionTypeModel::where('is_active','y')->orderBy('menual_order')->get(['question_type_id','name']);
      }
      if($request->header_code == 'master_setup_semester_type') {
        $this->data['semester_nature'] = SemesterNatureModel::where('client_id',Auth::User()->client_id)->where('is_active','y')->get();
      }
      if($request->header_code == 'bulk_assign_grading_scheme') {
        $this->data['mst_courses'] = MstCourse::getAssignedGDMstCourseList();
        $this->data['gd_schemes'] = ResultFormateModel::where(['client_id' => Auth::User()->client_id, 'is_active' => 'y'])->get();
      }
      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
      $this->data['client_setting'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('is_section_order');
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
    $master_setup = MasterSetupHeader::where('id',$hid)->first();
    if(!permissionCheck([$master_setup->code,'All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $model_name = $master_setup->model_name;
    $primary_key = app("App\\".$model_name)->getKeyName();
    $master_setup_details = app("App\\".$model_name)::where($primary_key,$id)->first();
    $this->data['master_setup'] = $master_setup;
    $this->data['master_setup_details'] = $master_setup_details;
    $this->data['hid'] = $hid;
    $this->data['id'] = $id;
    if($master_setup->code == 'master_setup_result_formate_header')
    {
      $this->data['marks_divisions'] = ResultFormateMarksDivision::where('client_id',Auth::User()->client_id)->where('result_formate_header_id',$id)->whereNull('course_id')->groupBy('marks_from', 'marks_to', 'name', 'client_id')->orderBy('marks_to','asc')->get();
    }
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
              $master_setup = MasterSetupHeader::where('code',$header_code)->first();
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
  // public function delete(Request $request, $id)
  // {
  //   if($request->ajax()) {
  //     DB::beginTransaction();
	// 		try {
  //       $header_code = $request->header_code;
  //       $master_setup = DB::table('master_setup_header')->where('code',$header_code)->first();
  //       $model_name = $master_setup->model_name;
  //       $data = app("App\\".$model_name)::findOrFail($request->id);
  //       $old_data = $data;

  //       $primaryKey = $data->getKeyName();
  //       $primaryKeyValue = $data->getKey();

  //       // Find all tables that have columns referencing this primary key
  //       $foreignKeyReferences = [];
        
  //       // Get all tables with columns that might reference this record
  //       $possibleForeignKeys = [];
  //       if ($primaryKey === 'id') {
  //           // For standard 'id' primary key, check for table_name_id pattern
  //           $tableName = $data->getTable();
  //           $possibleForeignKeys[] = rtrim($tableName, 's') . '_id'; // singular form + _id
  //           $possibleForeignKeys[] = $tableName . '_id'; // table name + _id
  //       }
  //       $possibleForeignKeys[] = $primaryKey; // exact primary key name
        
  //       // Debug information - remove this dd() before deploying
  //       $debugInfo = [
  //           'primary_key' => $primaryKey,
  //           'primary_key_value' => $primaryKeyValue,
  //           'table_name' => $data->getTable(),
  //           'possible_foreign_keys' => $possibleForeignKeys,
  //           'tables_found' => []
  //       ];
        
  //       // Check each possible foreign key column
  //       foreach ($possibleForeignKeys as $fkColumn) {
  //           // Find tables that have this column
  //           $tablesWithColumn = DB::select("
  //               SELECT TABLE_NAME 
  //               FROM INFORMATION_SCHEMA.COLUMNS 
  //               WHERE COLUMN_NAME = ? 
  //               AND TABLE_SCHEMA = DATABASE()
  //           ", [$fkColumn]);
            
  //           $debugInfo['tables_found'][$fkColumn] = array_column($tablesWithColumn, 'TABLE_NAME');
            
  //           foreach ($tablesWithColumn as $tableInfo) {
  //               $tableName = $tableInfo->TABLE_NAME;
                
  //               // Skip the current table to avoid self-reference
  //               if ($tableName === $data->getTable()) {
  //                   continue;
  //               }
                
  //               // Check if there are any records referencing this ID
  //               $count = DB::table($tableName)->where($fkColumn, $primaryKeyValue)->count();
                
  //               if ($count > 0) {
  //                   $foreignKeyReferences[] = [
  //                       'table' => $tableName,
  //                       'column' => $fkColumn,
  //                       'count' => $count
  //                   ];
  //               }
  //           }
  //       }

  //       // Debug dump - REMOVE THIS dd() BEFORE DEPLOYING TO PRODUCTION
  //       // dd([
  //       //     'debug_info' => $debugInfo,
  //       //     'foreign_key_references_found' => $foreignKeyReferences
  //       // ]);

  //       // If there are foreign key references, prevent deletion
  //       // if (!empty($foreignKeyReferences)) {
  //       //     DB::rollback();
            
  //       //     // Build error message
  //       //     $errorMessage = "Cannot delete this {$master_setup->name} because it is being used in:\n";
  //       //     foreach ($foreignKeyReferences as $ref) {
  //       //         $tableName = str_replace('_', ' ', $ref['table']);
  //       //         $tableName = ucwords($tableName);
  //       //         $errorMessage .= "• {$tableName} ({$ref['count']} record" . ($ref['count'] > 1 ? 's' : '') . ")\n";
  //       //     }
  //       //     $errorMessage .= "\nPlease remove or update these references before deleting.";
            
  //       //     return \Response::json([
  //       //         'status' => 'false', 
  //       //         'error' => $errorMessage,
  //       //         'foreign_key_references' => $foreignKeyReferences
  //       //     ]);
  //       // }
  //       if (!empty($foreignKeyReferences)) {
  //           DB::rollback();

  //           $errorMessage = "Cannot delete this as it is being used in another table. Please remove or update these references before deleting.";

  //           return \Response::json([
  //               'status' => 'false', 
  //               'error' => $errorMessage,
  //               'foreign_key_references' => $foreignKeyReferences
  //           ]);
  //       }

  //       $data->delete();
  //       DB::commit();
  //       return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>$master_setup->name]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
	// 		}   
	// 		catch(Exception $e) {   
	// 				DB::rollback(); 
	// 				return back();
	// 		}
  //   }
  // } 

  public function delete(Request $request, $id)
  {
      if($request->ajax()) {
          DB::beginTransaction();
          try {
              $header_code = $request->header_code;
              $master_setup = MasterSetupHeader::where('code',$header_code)->first();
              $model_name = $master_setup->model_name;
              $data = app("App\\".$model_name)::findOrFail($request->id);
              $old_data = $data;

              $primaryKey = $data->getKeyName();
              $primaryKeyValue = $data->getKey();
              $tableName = $data->getTable();

              // Get possible foreign key column names
              $possibleForeignKeys = [];
              if ($primaryKey === 'id') {
                  $possibleForeignKeys[] = rtrim($tableName, 's') . '_id'; // user_id
                  $possibleForeignKeys[] = $tableName . '_id'; // users_id
              }
              $possibleForeignKeys[] = $primaryKey; // id

              $foreignKeyReferences = MasterSetupTableCheck::checkForeignKeysWithDescribe($possibleForeignKeys, $primaryKeyValue, $tableName);
              
              // dd($foreignKeyReferences);

              if (!empty($foreignKeyReferences)) {
                  DB::rollback();
                  $errorMessage = "This parameter cannot be deleted because it is already being used elsewhere in the system. Please remove or update its usage first before trying again.";
                  return \Response::json([
                      'status' => 'false', 
                      'error' => $errorMessage,
                      'foreign_key_references' => $foreignKeyReferences
                  ]);
              }

              $data->delete();
              DB::commit();
              return \Response::json([
                  'status' => 'true', 
                  'success'=> trans('flash.Deleted',['module'=>$master_setup->name]), 
                  'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])
              ]);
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
          $master_setup = MasterSetupHeader::where('code',$request->header_code)->first();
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

      $results = PoModel::from('adm_mst_po AS ampo')       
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
        $master_setup = MasterSetupHeader::where('code',$request->header_code)->first();
          
         // $data->save();
          DB::commit();
          //dd($request->academic_struct_id);
          // if(isset($data))
          // {
            $academicStructIds = $request->academic_struct_id;
            if(isset($academicStructIds))
            {

              $po_account_foradd = PoAccountModel::where('po_id',$request->po_id)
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

              

              $po_account = PoAccountModel::where('po_id',$request->po_id)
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

      $results = PoModel::where('client_id', '=' , Auth::User()->client_id)
        ->where('po_id', $po_id)->first();

      $results_po_account = PoAccountModel::where('client_id', '=' , Auth::User()->client_id)
        ->where('po_id', $po_id)
        ->pluck('academic_struct_id')
    ->toArray();


      $this->data['results'] = $results;
      $this->data['results_po_account'] = $results_po_account;
      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
      $formHtml = view(theme_admin.'.master_setup.edit_po_form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('master_setup.edit_po',$po_id)]);
    }
  }
  public function add_new_po(Request $request, $degree_type_id = null)
  {
    if($request->ajax())
    {
      $rule = array(
        'degree_type_id' => 'required'
      );
      $validator = validator::make($request->all(),$rule);
      if($validator->fails())
      {
        Return \Response::json(['errors'=>$validator->errors()]);
      }
      else
      {
        DB::beginTransaction();
        try{

          $po_id = $request->input('po_id'); // Array of po_ids
          $description = $request->input('description'); // Array of descriptions
          $status = $request->input('newstatus'); // Array of descriptions
          $sequence_number_match = 0;
          //dd($request);
          foreach($description as $index => $description_val) {
            $sequence_number_match +=1;

            if(isset($po_id[$index]) && (PoModel::where('po_id',$po_id[$index])->where('client_id',Auth::User()->client_id)->where('degree_type_id',$request->input('degree_type_id'))->count() > 0))
            {
                $updateData = [
                'degree_type_id' => $request->input('degree_type_id'),
                'description' => $request->description[$index],
                'is_active' => $request->newstatus[$index],
                'client_id' => Auth::User()->client_id,
                'created_by' => Auth::User()->id,
              ];
              PoModel::where('po_id',$po_id[$index])->where('client_id',Auth::User()->client_id)->where('degree_type_id',$request->input('degree_type_id'))->update($updateData); 
            }
            else
            {
              $forAddData[] = [
                'degree_type_id' => $request->input('degree_type_id'),
                'description' => $request->description[$index],
                'is_active' => $request->newstatus[$index],
                'client_id' => Auth::User()->client_id,
                'created_by' => Auth::User()->id
              ];

            }

            
            
            
          }
           if(!empty($forAddData))
              {              
                $isPoInsert = PoModel::insert($forAddData);              
              }
          DB::commit();

          if($sequence_number_match > 0)
          {
              return response()->json([
                'success' => 'PO', 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>"PO"]), 'sourse_from_url'=>route("master_setup.index_group",["course","code=master_setup_po"])
              ]);
          }
        }
        catch(Exception $e){
          DB::rollback();
          return back();
        }
      }
    }
    else
    {
      if(isset($degree_type_id))
      {
        $this->data['degree'] = DegreeTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->where('degree_type_id',$degree_type_id)->first();
        $this->data['degree_type_id'] = $degree_type_id;
      }
      $this->data['degree_types'] = DegreeTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['title'] = 'New POs';
      $this->data['route_list'] = route("master_setup.index_group",["course","code=master_setup_po"]);
      return view(view_admin.'.co_po.create_form',$this->data);
    }
  }
  public function getPoRow(Request $request)
  {
     $i = $request->input('i');
        $new_qua = '';
    

                $new_qua .= '<div class="card mt-2">
                              <div class="card-body">
                                  <div class="col-md-12">
                                      <div class="d-flex align-items-md-start align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                                        

                                        <div class="wrapper-counter-status">
                                        <span class="badge bg-label-info counter-de">'.$i.'</span>

                                                  <label class="switch switch-primary switch-sm me-4 pe-2">
                                                    <input type="checkbox" name="status[]" class="switch-input" checked="" value="y" />
                                                    <span class="switch-toggle-slider">
                                                      <span class="switch-on">
                                                        <span class="switch-off"></span>
                                                      </span>
                                                    </span>
                                                  </label>
                                        </div>


                                        <div class="create-button" id="add_button_master_setup_degree_type">
                                            <a type="button" name="btn_rem" href="javascript:void(0)" class="btn btn-close btn_rem_del waves-effect waves-light"><i class="ti ti-x ti-xs"></i></a>
                                        </div>
                                      </div>
                                  </div>
                                  <div class="col-md-12">
                                    <div class="form-group mb-3">
                                      <label class="form-label" for="detail">Description <span class="text-danger">*</span></label>
                                      <textarea rows="2" class="form-control " id="description" placeholder="Start writing here..." name="description[]" required></textarea>
                                    </div>
                                  </div>
                              </div>
                            </div>';

        //echo $new_qua;
        return \Response::json(['html'=>$new_qua]);
  }
  public function getPoByDegree(Request $request)
  {
    $degree_type_id = $request->degree_type_id;
    $this->data['getPo'] = PoModel::where('degree_type_id',$degree_type_id)->get();//dd($this->data['getPo']);
    $formHtml = view(view_admin.'.co_po.get_po_by_degree',$this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>'']);
  }
  public function delete_all_po_by_degree_type(Request $request, $id)
  {
      if($request->ajax()) {
        DB::beginTransaction();
              try {
          $header_code = $request->header_code;
          
          $data = PoModel::where('degree_type_id',$request->degree_type_id)->where('client_id',Auth::user()->client_id)->get();
          $old_data = $data;//dd($data);
          if(isset($data))
          {
              // Check foreign key references before deletion
              $tableName = 'adm_mst_po';
              $allForeignKeyReferences = [];
              
              foreach($data as $record) {
                  $primaryKeyValue = $record->po_id;
                  
                  $possibleForeignKeys = [
                      'po_id',
                  ];
                  
                  $foreignKeyReferences = MasterSetupTableCheck::checkForeignKeysWithDescribe(
                      $possibleForeignKeys, 
                      $primaryKeyValue, 
                      $tableName
                  );
                  
                  if(!empty($foreignKeyReferences)) {
                      $allForeignKeyReferences[$primaryKeyValue] = [
                          'po_name' => $record->name,
                          'references' => $foreignKeyReferences
                      ];
                  }
              }
              
              if(!empty($allForeignKeyReferences)) {
                  DB::rollback();
                  $errorMessage = "This parameter cannot be deleted because it is already being used elsewhere in the system. Please remove or update its usage first before trying again.";
                  
                  return \Response::json([
                      'status' => 'false', 
                      'error' => $errorMessage,
                      'foreign_key_references' => $allForeignKeyReferences
                  ]);
              }
              
              PoModel::where('degree_type_id',$request->degree_type_id)->where('client_id',Auth::user()->client_id)->delete();
          }
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>'PO (Program Outcomes)']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>'all PO under '.$request->degree_type_name])]);
              }   
              catch(Exception $e) {   
                      DB::rollback(); 
                      return back();
              }
      }
  } 

  public function assignedCourseTypeToDegreeType(Request $request, $id)
  {
    if($request->isMethod('post')) {
			$rule  =  array(
				'course_types' => 'required|array',
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
				DB::beginTransaction();
				try {
          $course_types = $request->input('course_types', []); // Get selected checkboxes

          // Step 1: Insert or update selected degrees
          $upsertData = [];
          foreach ($course_types as $course_type) {
            $upsertData[] = [
              'course_type_id'  => $course_type,
              'degree_type_id'  => $id,
              'client_id'       => Auth::User()->client_id,
              'created_by'      => Auth::User()->id,
              'updated_by'      => Auth::User()->id
            ];
          }
          // Use upsert to insert or update records
          CoursetypeDegreetypeMapping::upsert($upsertData, ['client_id', 'degree_type_id', 'course_type_id'],['updated_by']);

          // Step 2: Delete degrees that were unchecked
          CoursetypeDegreetypeMapping::where('client_id', Auth::User()->client_id)->where('degree_type_id', $id)->whereNotIn('course_type_id', $course_types)->delete();
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>'Degree Type']), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>'Course Type Mapping'])]);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
		} else {
      $this->data['course_types'] = CourseTypeModel::from('adm_mst_course_type as ct')
                                      ->leftJoin('adm_tran_coursetype_degreetype_mapping as cdm',function($join) use($id){
                                        $join->on('cdm.course_type_id','=','ct.course_type_id')
                                            ->where('cdm.client_id',Auth::User()->client_id)
                                            ->where('cdm.degree_type_id',$id);
                                      })
                                      ->where('ct.client_id',Auth::User()->client_id)
                                      ->orderBy('ct.name','asc')->get(['ct.course_type_id','ct.name','cdm.coursetype_degreetype_mapping_id']);
			$formHtml = view(theme_admin.'.master_setup.coursetype_degreetype_mapping', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('master_setup.assignedCourseTypeToDegreeType',$id)]);
		}
  }

  public function delete_gradingScheme(Request $request, $id)
  {
    
      if($request->ajax()) {
        DB::beginTransaction();
              try {
          $header_code = $request->header_code;
          $data = MstCourse::findOrFail($request->id);
          $data->update(['result_formate_header_id' => null]);
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>'Grading Scheme']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$data->course_name])]);
              }   
              catch(Exception $e) {   
                      DB::rollback(); 
                      return back();
              }
      }
  }

}
