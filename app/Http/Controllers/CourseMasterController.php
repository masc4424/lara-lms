<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;

use DataTables;
use Validator;
use DB;
use Image;
use Auth;
use Session;

use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\CourseTemplateHeaderModel;
use App\CourseTemplateModel;
use App\CourseStructureModel;
use App\CourseContentModel;
use App\CourseStructureContentSessionModel;
use App\SectionModel;
use App\CourseUser;
use App\CoursePageModel;
use App\MediaTypeModel;
use App\CourseStudentModel;
use App\ResultFormateHeaderModel;

use App\Course;
use App\MstCourse;
use App\CourseTypeModel;
use App\CourseCategoryModel;
use App\AwardModel;
use Exception;
use App\CommonModel;
use App\CoModel;
use App\ClientSettingsValueModel;
use App\Models\ActivityLog;
use App\Models\BloomsTaxonomyLevel;
use App\Models\CoBloomsTaxonomy;
use App\Helpers\ImageHelper;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CourseMasterReportExport;
use App\Models\MarkingSchemeHeader;
use App\Models\MarkingSchemeCourseMaster;

class CourseMasterController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request)
  {
 
    $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();   
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    // Fetch all course types from CourseTypeModel
    $courseTypes = CourseTypeModel::select('course_type_id', 'name')->get();
    $this->data['course_types'] = $courseTypes;
    // dd($courseTypes);

    if ($request->ajax()) {
      try {
        sleep(1);
        // $courses = MstCourse::where('adm_mst_courses.client_id', '=' , Auth::User()->client_id);
        $courses = MstCourse::join('adm_tran_academic_struct as atas','atas.academic_struct_id','adm_mst_courses.academic_struct_id')
        ->leftJoin('adm_gc_marking_scheme_mst_course as msmc', 'msmc.mst_course_id', '=', 'adm_mst_courses.mst_courses_id')
        ->leftJoin('adm_mst_gc_marking_scheme_header as gmsh', 'gmsh.gc_marking_scheme_header_id', '=', 'msmc.gc_marking_scheme_header_id')
        ->leftJoin('adm_mst_result_formate_header as rfh', 'rfh.result_formate_header_id', '=', 'adm_mst_courses.result_formate_header_id')
        ->where('adm_mst_courses.client_id', '=' , Auth::User()->client_id)

          ->where('adm_mst_courses.is_deleted', '!=', 'y');

          if(!empty($parentChildAccount))
          {
            $courses = $courses->whereIn('adm_mst_courses.academic_struct_id',$parentChildAccount);
          }

        if($request->name)
        {
          $courses =$courses->where('adm_mst_courses.course_name','like','%'.$request->name.'%');
        }
        if($request->code)
        {
          $courses =$courses->where('adm_mst_courses.course_code','like','%'.$request->code.'%');
        }
        if($request->course_type)
        {
          $courses =$courses->where('adm_mst_courses.course_type_id','like','%'.$request->course_type.'%');
        }
        if($request->academic_struct_id)
        {
          $courses =$courses->where('adm_mst_courses.academic_struct_id',$request->academic_struct_id);
        }
        if($request->course_category_id)
        {
          $courses =$courses->where('adm_mst_courses.course_category_id',$request->course_category_id);
        }

        $courses = $courses->select(['adm_mst_courses.mst_courses_id', 'adm_mst_courses.course_code', 'adm_mst_courses.is_academic_course', 'adm_mst_courses.is_exam_paper', 'adm_mst_courses.course_name', 'adm_mst_courses.is_active','adm_mst_courses.academic_struct_id','atas.name as account_name','gmsh.name as marking_scheme','rfh.name as grading_scheme','gmsh.gc_marking_scheme_header_id','rfh.result_formate_header_id',])
                          ->selectRaw('ROW_NUMBER() OVER(ORDER BY adm_mst_courses.created_at DESC) as Serial');
                           
        $sl = 1;  

    //dd($courses->get()->toArray());
        $ChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $ParentAccount = CommonModel::parentAccountStructure(Auth::User()->last_login_auth_struct);
        if(permissionCheck(['course_master_update','All Permission'])) {
          $course_master_update = true;
        } else{
          $course_master_update = false;
        }
        if(permissionCheck( ['co_view','All Permission'])) {
          $co_view = true;
        } else{
          $co_view = false;
        }
        if(permissionCheck(['course_master_delete','All Permission'])) {
          $course_master_delete = true;
        } else{
          $course_master_delete = false;
        }
        return DataTables::of($courses)
        ->addIndexColumn()
        ->addColumn('sl_no', function($row){
          return $row->Serial;
        })
        ->addColumn('account_name', function($row){
          return $row->account_name;
        })
        ->addColumn('marking_scheme', function($row){
          return $row->marking_scheme != null ? '<a href="'.route('grading-certificate.marking-scheme.view', $row->gc_marking_scheme_header_id).'">'.$row->marking_scheme.'</a>' : '--';
        })

        ->addColumn('grading_scheme', function($row){
          return $row->grading_scheme != null ? '<a href="'.route('master_setup.details', [11, $row->result_formate_header_id]).'">'.$row->grading_scheme.'</a>' : '--';
        })

        ->addColumn('academic_course', function($row){          
          return $row->is_academic_course === 'y' ? '<span class="badge  bg-label-warning">Yes</span>' : '<span class="badge  bg-label-success">No</span>';
        })
        ->addColumn('exam_paper', function($row){          
          return $row->is_exam_paper === 'y' ? '<span class="badge  bg-label-warning">Yes</span>' : '<span class="badge  bg-label-success">No</span>';
        })
        ->addColumn('action', function($row) use($ChildAccount,$ParentAccount, $course_master_update, $co_view, $course_master_delete){
          $btn = '';

          if(in_array($row->academic_struct_id,$ChildAccount) || empty($ParentAccount))
          {


          if($course_master_update || $co_view || $course_master_delete) {
          $btn = '<div class="d-inline-block">
                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                  <div class="dropdown-menu dropdown-menu-end m-0">';
                      if($course_master_update) {

                      $btn.= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->mst_courses_id.'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Publish" : "Unpublish").'</a>
                      <div class="dropdown-divider"></div>';
                      
                      }
                      if($co_view) {
                      $btn.= '<a href="'.route('course.co',$row->mst_courses_id).'" class="dropdown-item" data-id="'.$row->id.'">Course Outcomes</a><div class="dropdown-divider"></div>';
                      }


                    //  if(permissionCheck(['course_master_update','All Permission'])) {

                      $btn.= '<a href="javascript:;" class="dropdown-item change-academic-course" data-id="'.$row->mst_courses_id.'" data-inverse-status="'.($row->is_academic_course=='n' ? "y" : "n").'">'.($row->is_academic_course=='n' ? "Mark as Academic Course" : "Mark as Non Academic Course").'</a>
                      <div class="dropdown-divider"></div>';

                      $btn.= '<a href="javascript:;" class="dropdown-item change-exam-paper" data-id="'.$row->mst_courses_id.'" data-inverse-status="'.($row->is_exam_paper=='n' ? "y" : "n").'">'.($row->is_exam_paper=='n' ? "Mark as Exam Paper" : "Mark as Non Exam Paper").'</a>
                      <div class="dropdown-divider"></div>';
                      
                    //  }

                      if($course_master_delete) {
                      $btn.= '<form class="form-delete" id="form_delete_'.$row->mst_courses_id.'" data-title="'.$row->title.'" action="'.route("course-mst.destroy",$row->mst_courses_id).'" method="post">
                      '.csrf_field().'
                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                      </form>';
                      }
            $btn.= '</div>
                  </div>';
            if($course_master_update) {
              $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("course-mst.edit",$row->mst_courses_id).'" data-title="'. __("adminstaticword.edit") .' '. __('adminstaticword.Course').'"><i class="text-primary ti ti-pencil"></i></a>';
            }
          }
        }
          return $btn;
        })
        ->rawColumns(['sl_no','action','account_name','marking_scheme','grading_scheme','academic_course','exam_paper'])
        ->make(true);


      }
      catch(Exception $e)
      {
        return null;
      }     
    } else {
        if(!permissionCheck(['course_master_list','All Permission'])){
          return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }
        $this->data['course_category_list'] = CourseCategoryModel::where('client_id', '=' ,Auth::User()->client_id)->where('is_active', 'y')->get();
        return view(theme_admin.'.course_master.index', $this->data);
    }
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */

  public function create(Request $request)
  {
    if(!permissionCheck(['course_master_create','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }

    // Add the line to fetch academic structure data
    $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();

    $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

    $departments = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']);

    if(!empty($childAccount))
    {
      $departments = $departments->whereIn('academic_struct_id',$childAccount);
    }

    $this->data['departments'] = $departments ->get();

    if($request->isMethod('post')) {
      $rule  =  array(
        'title' => 'required',
        'course_code'=>'required',
        //'slug' => 'required|unique:courses,slug',
        // 'academic_group_id' => 'required',
        'academic_struct_id' => 'required',
        'course_template_header_id' => 'required',
        'courrse_duration_months' => 'required',
        'section_create_methode' => 'required',
      );

      $messages = [
      'section_create_methode.required' => 'The section create method field is required.',
      ];
      $validator = Validator::make($request->all(),$rule,$messages);
      $course_code =$request->course_code;
      /*Unique course code check*/
      
      $haveCode = MstCourse::where('course_code', $request->course_code)
          ->where('client_id', Auth::User()->client_id)
          ->exists();

      if($haveCode){
          $validator->after(function ($validator) use ($request){
              $validator->errors()->add(
                  'Duplicate_course_code',
                  $request->course_code.' course code already exist in system'
              );
          });
      }

      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $input = $request->all();
          $input['client_id'] = Auth::User()->client_id;
          if(!isset($request->featured)) {
            $input['featured'] = 0;
          }
          $input['name'] = $input['title'];

          $input['course_name'] = $input['title'];


          $input['is_student_assign_semester_split'] = (!empty($request->input('is_student_assign_semester_split')) && $request->input('is_student_assign_semester_split')=='on') ?'y':'n';
          $input['is_non_reviewable'] = (!empty($request->input('is_non_reviewable')) && $request->input('is_non_reviewable')=='on') ?'y':'n';

          $input['course_type_id'] = $request->input('course_type_id');
          $input['course_category_id'] = $request->input('course_category_id');
          $input['award_id'] = $request->input('award_id');
          $input['department_id'] = $request->input('department_id');


          $input['l'] = $request->input('Periods_per_week_L');
          $input['t'] = $request->input('Periods_per_week_T');
          $input['p'] = $request->input('Periods_per_week_P');
          $input['section_create_methode'] = $request->input('section_create_methode');



          $data = MstCourse::create($input);
          $data->save();
          $insertId = $data->mst_courses_id;
          ActivityLog::create_activity_log('create', 'Course Master', $insertId);

          if($request->input('gc_marking_scheme_header_id'))
          {
            $markingSchemeData['mst_course_id'] = $insertId;
            $markingSchemeData['gc_marking_scheme_header_id'] = $request->input('gc_marking_scheme_header_id');
            $markingSchemeData['client_id'] = Auth::User()->client_id;
            $markingSchemeData['created_by'] = Auth::User()->id;

            $MarkingSchemeCourseId = MarkingSchemeCourseMaster::insert($markingSchemeData);
          }
       
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Course')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->title])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      if(Auth::user()->academic_group_id)
      {
          $this->data['academic_structure_group'] = AcademicGroupModel::where('academic_group_id',Auth::user()->academic_group_id)->where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      }
      else
      {
        $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      }
      // $this->data['course_type_list'] = CourseTypeModel::where('client_id', '=' ,Auth::User()->client_id)->get();
      $this->data['course_type_list'] = CourseTypeModel::where('client_id', Auth::User()->client_id)
        ->where('is_active', 'y')
        ->get();

      // $this->data['award_list'] = AwardModel::where('client_id', '=' ,Auth::User()->client_id)->get();
      $this->data['award_list'] = AwardModel::where('client_id', Auth::User()->client_id)
        ->where('is_active', 'y')
        ->get();

      // $this->data['templates'] = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();
      $this->data['templates'] = CourseTemplateHeaderModel::where('client_id', Auth::User()->client_id)
        ->where('is_active', 'y')
        ->get();

      $this->data['grading_schemes'] = ResultFormateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();
      $this->data['marking_schemes'] = MarkingSchemeHeader::getMarkingScheme();
      //dd($this->data['marking_schemes']);
      $this->data['course_category_list'] = CourseCategoryModel::where('client_id', '=' ,Auth::User()->client_id)->where('is_active', 'y')->get();
      $formHtml = view(theme_admin.'.course_master.form_popup', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('course-mst.create')]);
    }
    
  }

  public function edit(Request $request,$id)
  {
    if(!permissionCheck(['course_master_update','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }

    // Add the line to fetch academic structure data
    $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();

    if($request->isMethod('post')) {
      $MstCourse = MstCourse::find($id);
      $rule  =  array(
        'title' => 'required',
        //'slug' => 'required|unique:courses,slug',
        // 'academic_group_id' => 'required',
        'academic_struct_id' => 'required',
        'course_template_header_id' => 'required',
        'courrse_duration_months' => 'required',
        'section_create_methode' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      $course_code =$request->course_code;
      /*Unique course code check*/
      if ($request->course_code != $MstCourse->course_code) {
          $haveCode = MstCourse::where('course_code', $request->course_code)
              ->where('client_id', Auth::user()->client_id)
              ->where('mst_courses_id', '!=', $id)
              ->exists();

          if ($haveCode) {
              $validator->after(function ($validator) use ($request) {
                  $validator->errors()->add(
                      'Duplicate_course_code',
                      $request->course_code . ' course code already exists in the system'
                  );
              });
          }
      }
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $input = $request->all();
          $haveProgramCourse = DB::table('adm_mst_university_program_course')->where('mst_courses_id', $id)->exists();
          $haveActiveCourse = DB::table('courses')->where('mst_courses_id', $id)->exists();

          if (!$haveProgramCourse && !$haveActiveCourse) {
            $input['is_elective_course'] = $request->input('is_elective_course') ? $request->input('is_elective_course') : 'n';
          } else {
              if ($request->has('is_elective_course') && $request->input('is_elective_course') != $MstCourse->is_elective_course) {
                $validator = Validator::make([], []);
                $validator->after(function ($validator) use ($MstCourse) {
                  $validator->errors()->add(
                    'is_elective_course',
                    'This course is already mapped with programs or course as an active course, so you cannot modify the course type.'                  
                  );
                });
                  return response()->json(['errors' => $validator->errors()]);
              }
              $input['is_elective_course'] = $MstCourse->is_elective_course;
          }

          // $input['is_elective_course'] = $request->input('is_elective_course') ? $request->input('is_elective_course') : 'n';
          $input['client_id'] = Auth::User()->client_id;
          if(!isset($request->featured)) {
            $input['featured'] = 0;
          }
          $input['name'] = $input['title'];

          $input['course_name'] = $input['title'];
          


          $input['is_student_assign_semester_split'] = (!empty($request->input('is_student_assign_semester_split')) && $request->input('is_student_assign_semester_split')=='on') ?'y':'n';
          $input['is_non_reviewable'] = (!empty($request->input('is_non_reviewable')) && $request->input('is_non_reviewable')=='on') ?'y':'n';

          $input['course_type_id'] = $request->input('course_type_id');
          $input['course_category_id'] = $request->input('course_category_id');
          $input['award_id'] = $request->input('award_id');
          $input['department_id'] = $request->input('department_id');

          $input['l'] = $request->input('Periods_per_week_L');
          $input['t'] = $request->input('Periods_per_week_T');
          $input['p'] = $request->input('Periods_per_week_P');

          $input['section_create_methode'] = $request->input('section_create_methode');

          //dd($input);
          $MstCourse->update($input);
          ActivityLog::create_activity_log('update', 'Course Master', $id);

          if($request->input('gc_marking_scheme_header_id'))
          {
            $markingSchemeData['mst_course_id'] = $id;
            $markingSchemeData['gc_marking_scheme_header_id'] = $request->input('gc_marking_scheme_header_id');
            $markingSchemeData['client_id'] = Auth::User()->client_id;
            $markingSchemeData['created_by'] = Auth::User()->id;

            
            $checkMCExist = MarkingSchemeCourseMaster::where(['client_id' => Auth::user()->client_id, 'is_active' => 'y','mst_course_id' => $id])->first();

            if($checkMCExist){
              $MarkingSchemeCourseId = MarkingSchemeCourseMaster::where('gc_marking_scheme_mst_course_id', $checkMCExist->gc_marking_scheme_mst_course_id)->update($markingSchemeData);
            } else {            
              $MarkingSchemeCourseId = MarkingSchemeCourseMaster::insert($markingSchemeData);
            }       
          }  else{
            $checkMCExist = MarkingSchemeCourseMaster::where(['client_id' => Auth::user()->client_id, 'is_active' => 'y','mst_course_id' => $id])->first();
            if($checkMCExist){
              $MarkingSchemeCourseId = MarkingSchemeCourseMaster::where('gc_marking_scheme_mst_course_id', $checkMCExist->gc_marking_scheme_mst_course_id)->delete();
            }
          }



          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Course')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$MstCourse->title])]);
        }
        catch(Exception $e) {
          //dd($e);
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['per_info'] = MstCourse::find($id);
      $this->data['tagged_marking_schemes'] = MarkingSchemeCourseMaster::where(['client_id' => Auth::user()->client_id, 'is_active' => 'y','mst_course_id' => $id])->select('gc_marking_scheme_header_id')->first();
      //dd($this->data['tagged_marking_schemes']->gc_marking_scheme_header_id);

      if(Auth::user()->academic_group_id) {
        $this->data['academic_structure_group'] = AcademicGroupModel::where('academic_group_id',Auth::user()->academic_group_id)->where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      } else {
        $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      }

    $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

    if(!empty($childAccount)) {
        $parentStructures = [];
        $currentStruct = Auth::User()->last_login_auth_struct;
        
        // Walk up the hierarchy to get parent structures
        while($currentStruct) {
            $parent = AcademicStructModel::where('academic_struct_id', $currentStruct)
                ->where('client_id', Auth::user()->client_id)
                ->where('is_active', 'y')
                ->first();
                
            if($parent && $parent->parent_academic_struct_id != 0) {
                $parentStructures[] = $parent->parent_academic_struct_id;
                $currentStruct = $parent->parent_academic_struct_id;
            } else {
                break;
            }
        }
        
        // Merge parent structures with child account structures
        $childAccount = array_unique(array_merge($childAccount, $parentStructures));
    }

        if(!empty($childAccount)) {
            // Temporarily override the user's access for this query
            $originalAccess = Auth::User()->access_to_academic_struct_id;
            Auth::User()->access_to_academic_struct_id = implode(',', $childAccount);
            
            $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
            
            // Restore original access
            Auth::User()->access_to_academic_struct_id = $originalAccess;
        } else {
            $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
        }

      $departments = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']);

      if(!empty($childAccount))
      {
        $departments = $departments->whereIn('academic_struct_id',$childAccount);
      }

      $this->data['departments'] = $departments ->get();
      
      // $this->data['course_type_list'] = CourseTypeModel::where('client_id', '=' ,Auth::User()->client_id)->get();
      $this->data['course_type_list'] = CourseTypeModel::where('client_id', Auth::User()->client_id)
        ->where('is_active', 'y')
        ->get();
      // $this->data['award_list'] = AwardModel::where('client_id', '=' ,Auth::User()->client_id)->get();
      $this->data['award_list'] = AwardModel::where('client_id', Auth::User()->client_id)
        ->where('is_active', 'y')
        ->get();

      // $this->data['templates'] = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();
      $this->data['templates'] = CourseTemplateHeaderModel::where('client_id', Auth::User()->client_id)
        ->where('is_active', 'y')
        ->get();

      $this->data['grading_schemes'] = ResultFormateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();
      $this->data['marking_schemes'] = MarkingSchemeHeader::getMarkingScheme();
      $this->data['course_category_list'] = CourseCategoryModel::where('client_id', '=' ,Auth::User()->client_id)->where('is_active', 'y')->get();
      $formHtml = view(theme_admin.'.course_master.form_popup_edit', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('course-mst.edit',$id)]);
    }
  }

   
  public function settings(Request $request, $id)
  {
    if(!permissionCheck(['course_master_update','All Permission'])) {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    if($request->isMethod('post')) {
      $rule  =  array(
        'title' => 'required',
        //'slug' => 'required|unique:courses,slug',
        'academic_group_id' => 'required',
        'academic_struct_id' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $input = $request->all();
          $input['client_id'] = Auth::User()->client_id;
          if(!isset($request->featured)) {
            $input['featured'] = 0;
          }
          $data = Course::findOrFail($id);
          $data->update($input);
          ActivityLog::create_activity_log('update', 'Active Course', $id);

          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Course').' '.__('adminstaticword.Settings')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$data->title]));
          return redirect()->route('course.edit', $id);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {

      $cor = Course::find($id);

      $this->data['row'] = $cor;
      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::user()->client_id,$cor->academic_group_id);
      $this->data['templates'] = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();
      $this->data['title'] = __('adminstaticword.Settings');
      $this->data['custom_js'] = 'course_settings.js';
      $this->data['tab_content'] = view(theme_admin.'.course.tabs.settings', $this->data)->render();
      return view(theme_admin.'.course.form', $this->data);
    }
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \App\course  $course
   * @return \Illuminate\Http\Response
   */

  public function update(Request $request, $id)
  {
    if(!permissionCheck(['course_master_update','All Permission'])) {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $this->validate($request,[
      'title' => 'required',
      'slug' => 'required|unique:courses,slug,'.$id,
      'academic_group_id' => 'required',
      'academic_struct_id' => 'required',
      'course_template_header_id' => 'required',
      'courrse_duration_months' => 'required',
    ]);

    $course = Course::findOrFail($id);
    $input = $request->all();
          
    if ($file = $request->file('image')) {
      if($course->preview_image != null) {
        $content = @file_get_contents(public_path().'/images/course/'.$course->preview_image);
        if ($content) {
          unlink(public_path().'/images/course/'.$course->preview_image);
        }
      }
      $optimizeImage = Image::make($file);
      $optimizePath = public_path().'/images/course/';
      $image = time().$file->getClientOriginalName();
      $optimizeImage->save($optimizePath.$image, 72);
      $input['preview_image'] = $image;
    }

    $course->update($input);
    ActivityLog::create_activity_log('update', 'Active Course', $id);

    Session::flash('success',trans('flash.UpdatedSuccessfully'));
    return redirect('course-mgt');
  }

    /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_status(Request $request)
  {
    if(!permissionCheck(['course_master_update','All Permission'])) {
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
              $data = MstCourse::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'Course Master', $request->id);

              DB::commit();
							$status_change = ['module'=>__('adminstaticword.Course'),'title'=>$data->title];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusPublished', $status_change) : trans('flash.StatusUnpublished', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }


  public function change_academic_exam_paper_status(Request $request)
  {
    // if(!permissionCheck(['course_master_update','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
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
              $data = MstCourse::findOrFail($request->id);
              $data->is_academic_course = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'Academic Course', $request->id);

              DB::commit();
              $status_change = __('adminstaticword.Academic'). ' ' .__('adminstaticword.Course'). ' ' .__('adminstaticword.Status');
              return response()->json(['success' => ($data->is_academic_course == 'y') ? $status_change.' : '.__('adminstaticword.Yes') : $status_change.' : '.__('adminstaticword.No')]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function change_schedule_exam_paper_status(Request $request)
  {
    // if(!permissionCheck(['course_master_update','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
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
              $data = MstCourse::findOrFail($request->id);
              $data->is_exam_paper = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'Exam Paper', $request->id);

              DB::commit();
              $status_change = __('adminstaticword.Exam'). ' ' .__('adminstaticword.Paper'). ' ' .__('adminstaticword.Status');
              return response()->json(['success' => ($data->is_exam_paper == 'y') ? $status_change.' : '.__('adminstaticword.Yes') : $status_change.' : '.__('adminstaticword.No')]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }


  /**
   * Remove the specified resource from storage.
   *
   * @param  \App\course  $course
   * @return \Illuminate\Http\Response
   */
  
  public function destroy($id)
  {
      if (!permissionCheck(['course_master_delete', 'All Permission'])) {
          return response()->json(['error' => trans('flash.NoPermission')]);
      }

      DB::beginTransaction();
      try {
          $course = MstCourse::findOrFail($id);

          if (!$course) {
              throw new Exception(trans('flash.CannotDelete'));
          }

          // Check if the course is active in the courses table
          $activeCourse = Course::where('mst_courses_id', $course->mst_courses_id)->exists();

          if ($activeCourse) {
              throw new Exception(trans('flash.ActiveCourseCannotDelete', ['title' => $course->title]));
          }

          // Update is_deleted flag (if necessary)
          $course->is_deleted = 'y';
          $course->save();
          ActivityLog::create_activity_log('delete', 'Course Master', $id);


          DB::commit();

          return response()->json([
              'success' => trans('flash.DeletedSuccessfully', ['title' => $course->title])
          ]);
      } catch (Exception $e) {
          DB::rollback();
          return response()->json(['error' => $e->getMessage()]);
      }
  }


  public function autoStudentCourseAssign($module = null, $id = null, $id2 = null, $id3 = null){ 
    $param['id'] = $id;
    $param['id2'] = $id2;
    $param['id3'] = $id3;
    $result = Course::autoStudentCourseAssign($module, $param);
    if($module == "student"){
      if($result){
        Session::flash('success',"Course Assigned Successfully");
        return redirect()->route('student.index');
      } else {
        Session::flash('error',"Course has not been Assigned Successfully");
        return redirect()->route('student.index');
      }
      
    } 
    else if($module == "term"){
      if($result){
        Session::flash('success',"Auto Assign Learner to Active Course");
        return redirect()->route('terms.index');
      } else {
        Session::flash('error',"Course has not been Assigned Successfully");
        return redirect()->route('terms.index');
      }
    }
    else if($module == "program"){
      if($result){
        Session::flash('success',"Auto Assign Learner to Active Course");
        return redirect()->route('universityprogram.index');
      } else {
        Session::flash('error',"Course has not been Assigned Successfully");
        return redirect()->route('universityprogram.index');
      }
    }

    else if($module == "program_term"){
      if($result){
        Session::flash('success',"Course Assigned Successfully");
        return redirect()->back();
      } else {
        Session::flash('error',"Course has not been Assigned Successfully");
        return redirect()->back();
      }
    }

    else if($module == "program_term_course"){
      if($result){
        Session::flash('success',"Course Assigned Successfully");
        return redirect()->back();
      } else {
        Session::flash('error',"Course has not been Assigned Successfully");
        return redirect()->back();
      }
    }

    else if($module == "program_term_semester"){
      if($result){
        Session::flash('success',"Course Assigned Successfully");
        return redirect()->back();
      } else {
        Session::flash('error',"Course has not been Assigned Successfully");
        return redirect()->back();
      }
    }




  }


  public function image_upload(Request $request)
  {
    $this->data['course_id'] = $request->course_id;
    //return $request->course_id;
    $formHtml = view(theme_admin.'.course.tabs.form_course_image', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('course.image_upload_save',$request->course_id)]);
  }

  public function image_upload_save(Request $request,$course_id)
  {
        DB::beginTransaction();
          try {
            $input = $request->all();
           // $input['client_id'] = Auth::User()->client_id;
           
            //dd($input);
            
            $data = Course::findOrFail($course_id);
            // Start Preview limages//
            if($request->file('preview_image')) {
            $file = $request->file('preview_image');

            $filename = ImageHelper::file_upload($file,'course',$data->preview_image);

            $input['preview_image'] = $filename;
          }
          // End Preview images //


            //dd($input);
            //$data = Course::findOrFail($id);
            $data->update($input);
            ActivityLog::create_activity_log('update', 'Active Course', $course_id);

            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Course').' '.__('adminstaticword.Image')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$data->title. ' ' . __('adminstaticword.Course').' '.__('adminstaticword.Image')]));
            //return redirect()->route('course.index', $id);
            return redirect()->route('course.edit', $course_id);
          }
          catch(Exception $e) {
            DB::rollback(); 
            return back();
          }
  }

  public function co(Request $request,$course_id)
  {
    if ($request->ajax()) {
        try {
            sleep(1);
            $co = CoModel::where('adm_mst_co.client_id', Auth::User()->client_id)

              ->where('adm_mst_co.mst_courses_id', $course_id);

             
            if($request['search']['value'])
            {
              $co =$co->where('description','like','%'.$request['search']['value'].'%');
            }
            $co =$co->orderBy('adm_mst_co.co_order','asc');
                                         
            if(permissionCheck(['co_update','All Permission'])) {
              $co_update = true;
            } else{
              $co_update = false;
            }
            return DataTables::of($co)
                ->addIndexColumn()
                ->addColumn('co_id', function ($row) {
                  return '';
                })
                ->addColumn('co_number', function ($row) {
                    return 'CO'.$row->co_order;
                })
                ->addColumn('detail', function ($row) {
                    return '<div class="truncate_co_details">'.$row->description.'</div>';
                })
                
                ->addColumn('action', function($row) use ($course_id, $co_update) {
                  $btn = '<div class="d-inline-block">';
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>';
                           $btn .='<div class="dropdown-menu dropdown-menu-end m-0">';

                        //  $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->co_id.'" data-action="'.route('course.co.change_status_co').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>';

                     //     $btn.= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->co_id.'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Publish" : "Unpublish").'</a>';

                           $btn.= '<form class="co-form-delete" id="form_delete_'.$course_id.'" data-title="CO'.$row->co_order.'" action="'.route("course.co.delete_co",[$course_id,$row->co_id]).'" method="post">
                      '.csrf_field().'
                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                      </form>';


                        $btn .='</div>';

                if($co_update) {
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('course.co.active_course_copo_edit',[$course_id,$row->co_id]).'" ><i class="text-primary ti ti-pencil"></i></a>';
                }

                  $btn .='</div>';
                  return $btn;
                })

                ->rawColumns(['action','detail'])
                ->make(true);

        } catch (Exception $e) {
            return null;
        }
    } else {
        $course = MstCourse::findOrFail($course_id);
        $this->data['course'] = $course;
        $this->data['course_id'] = $course_id;
        return view(theme_admin.'.course.tabs.course_outcomes',$this->data);
      }
  }

  public function co_create(Request $request,$course_id)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required',
        'description' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      }
      else
      {
        DB::beginTransaction();
        try {

          //dd($request->academic_struct_id);

          $results = CoModel::from('adm_mst_co AS amco')       
        ->where('amco.client_id', '=' , Auth::User()->client_id)
        ->where('amco.mst_courses_id', '=' , $course_id)
        ->orderBy('amco.co_order','desc')->limit(1)->first();

        if((isset($results->co_order)) && ($results->co_order > 0))
        {
          $ore = $results->co_order;
        }
        else
        {
          $ore = 0;
        }
        $po_new_order = ($ore + 1);

          $input = array(
           // 'name'                => $request->name,
            'co_order'            => $po_new_order,
            'description'         => $request->description,
            'mst_courses_id'      => $request->course_id,
            'client_id'           => Auth::User()->client_id,
            'created_by'          => Auth::User()->id 
          );
          $data = CoModel::create($input);
          $insertId = $data->co_id;
          ActivityLog::create_activity_log('create', 'CO', $insertId);

         // $data->save();
          DB::commit();

          

          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>$request->name]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'CO'])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    }
    else
    {
      $results = CoModel::from('adm_mst_co AS amco')       
        ->where('amco.client_id', '=' , Auth::User()->client_id)
        ->where('amco.mst_courses_id', '=' , $course_id)
        ->orderBy('amco.co_order','desc')->limit(1)->first();

      if((isset($results->co_order)) && ($results->co_order > 0))
      {
        $ore = $results->co_order;
      }
      else
      {
        $ore = 0;
      }
      $po_new_order = ($ore + 1);
      $new_name = 'CO';
      $this->data['name'] = $new_name;
      $this->data['co_order'] = $po_new_order;
      $this->data['course_id'] = $course_id;

      $formHtml = view(theme_admin . '.course.tabs.course_outcomes_form',$this->data)->render();
      return response()->json(['html' => $formHtml, 'action' => route('course.co.co_create',$course_id)]);
    }
  }

  public function active_course_copo_add(Request $request, $mst_courses_id)
  {
      $CO_query = CoModel::selectRaw('COUNT(co_id) as total_co,MAX(co_order) as last_co_index')->where('mst_courses_id',$mst_courses_id);
      $this->data['total_co'] = 0;
      $this->data['last_co_index'] = 0;
      if($CO_query->exists())
      {
        $CO_result = $CO_query->first();
        $this->data['total_co'] = $CO_result->total_co;
        $this->data['last_co_index'] = $CO_result->last_co_index;
      }
      $this->data['is_blooms_required'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
        ->value('is_blooms_required');
      if($request->ajax())
      {
        if($request->isMethod('post')) {
          $rule  =  array(
            'description' => 'required'
          );
          if ($this->data['is_blooms_required'] === 'y') {
              $rule['co_blooms_taxonomy'] = 'required|array|min:1';
          }
          $validator = Validator::make($request->all(),$rule);
          if($validator->fails()) {
            return \Response::json(['errors'=>$validator->errors()]);
          } else {
            DB::beginTransaction();
            try {
              $co_input = [
                'mst_courses_id' => $mst_courses_id,
               // 'name'  => 'CO'.($this->data['last_co_index']+1),
                'co_order' => ($this->data['last_co_index']+1),
                'description' => $request->description,
                'client_id' => Auth::User()->client_id,
                'created_by' => Auth::User()->id
              ];
              $insertId = CoModel::insertGetId($co_input);
              if(!empty($request->co_blooms_taxonomy))
              {
                $co_blooms_inputs = [];
                foreach($request->co_blooms_taxonomy as $co_blooms_taxonomy)
                {
                  $co_blooms_inputs[] = [
                    'co_id' => $insertId,
                    'blooms_taxonomy_level_id' => $co_blooms_taxonomy,
                    'client_id' => Auth::User()->client_id,
                    'created_by' => Auth::User()->id
                  ];
                }
                if(count($co_blooms_inputs)>0) {
                  CoBloomsTaxonomy::insert($co_blooms_inputs);
                }
              }
              ActivityLog::create_activity_log('create', 'CO', $insertId);
              DB::commit();
              return \Response::json(['status' => 'true', 'redirect_url' => route('course.co.active_course_copo_add',$mst_courses_id), 'success'=> trans('flash.Added',['module'=> 'CO']), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'CO'.($this->data['last_co_index']+1)])]);
            }
            catch(Exception $e) {
              DB::rollback(); 
              return back();
            }
          }
        } else {
          $this->data['blooms_taxonomy_levels'] = BloomsTaxonomyLevel::where('client_id',Auth::User()->client_id)->get(['blooms_taxonomy_level_id','name']);
          $formHtml = view(theme_admin.'.course.tabs.form_co',$this->data)->render();
          return \Response::json(['html'=>$formHtml, 'action'=>route('course.co.active_course_copo_add',$mst_courses_id)]);
        }
      }
  }

  public function active_course_copo_edit(Request $request, $mst_courses_id, $co_id)
  {
    $this->data['is_blooms_required'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
        ->value('is_blooms_required');
    //$course = Course::find($id);
    if($request->ajax())
    {
      if($request->isMethod('post')) {
        $rule  =  array(
          'description' => 'required'
        );
        if ($this->data['is_blooms_required'] === 'y') {
              $rule['co_blooms_taxonomy'] = 'required|array|min:1';
         }
        $validator = Validator::make($request->all(),$rule);
        if($validator->fails()) {
          return \Response::json(['errors'=>$validator->errors()]);
        } else {
          DB::beginTransaction();
          try {
            $co_input = [
              'description' => $request->description,
              'client_id' => Auth::User()->client_id,
              'updated_by' => Auth::User()->id
            ];
            CoModel::where('mst_courses_id',$mst_courses_id)->where('co_id',$co_id)->update($co_input);
            $co_blooms_taxonomy = $request->input('co_blooms_taxonomy', []); // Get selected checkboxes

            // Step 1: Insert or update selected degrees
            $upsertData = [];
            foreach ($co_blooms_taxonomy as $co_blooms_taxonom) {
              $upsertData[] = [
                'co_id' => $co_id,
                'blooms_taxonomy_level_id' => $co_blooms_taxonom,
                'client_id' => Auth::User()->client_id,
                'created_by' => Auth::User()->id,
                'updated_by' => Auth::User()->id
              ];
            }
            CoBloomsTaxonomy::upsert($upsertData, ['client_id', 'co_id', 'blooms_taxonomy_level_id'],['updated_by']);

            // Step 2: Delete degrees that were unchecked
            CoBloomsTaxonomy::where('client_id', Auth::User()->client_id)->where('co_id', $co_id)->whereNotIn('blooms_taxonomy_level_id', $co_blooms_taxonomy)->delete();
            
            ActivityLog::create_activity_log('update', 'CO', $co_id);
            DB::commit();
            return \Response::json(['status' => 'true', 'redirect_url' => route('course.co.active_course_copo_add',$mst_courses_id), 'success'=> trans('flash.Updated',['module'=> 'CO']), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=> $request->name])]);
          }
          catch(Exception $e) {
            DB::rollback(); 
            return back();
          }
        }
      } else {
        $this->data['course_co'] = CoModel::from('adm_mst_co as co')
                                     ->leftJoin('adm_mst_co_blooms_taxonomy as co_blooms','co_blooms.co_id','co.co_id')
                                     ->where('co.client_id',Auth::User()->client_id)
                                     ->where('co.co_id',$co_id)
                                     ->groupBy('co.co_id')
                                     ->selectRaw("
                                        co.co_id,
                                        co.name,
                                        co.co_order,
                                        co.description,
                                        GROUP_CONCAT(co_blooms.blooms_taxonomy_level_id SEPARATOR ',') AS blooms_taxonomy
                                     ")
                                     ->first();
        //dd($this->data['course_co']);
        $this->data['blooms_taxonomy_levels'] = BloomsTaxonomyLevel::where('client_id',Auth::User()->client_id)->get(['blooms_taxonomy_level_id','name']);
        $formHtml = view(theme_admin.'.course.tabs.form_co',$this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('course.co.active_course_copo_edit',[$mst_courses_id,$co_id])]);
      }
    }
  }

  public function change_status_co(Request $request)
  {
      if($request->ajax()) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'status' => 'required'
        ]);
        if($validator->fails()) {
            return response()->json(['error' => trans('flash.UpdateError')]);
        } else {
            DB::beginTransaction();
            try {

                $data = CoModel::findOrFail($request->id);
                $data->is_active = $request->status;
                $data->save();
                ActivityLog::create_activity_log('change status', 'CO', $request->id);
                DB::commit();
                              $status_change = ['module'=>'CO','title'=>$data->name];
                return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
            }   
            catch(Exception $e) {   
                DB::rollback(); 
                return back();
            }
        }
      }
  }

  public function edit_co(Request $request, $co_id)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        //'name' => 'required',
        //'academic_struct_id' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {

          //dd($request->academic_struct_id);
          $poRecord = CoModel::find($request->co_id);
          if($poRecord) {
          $input = array(
            'description'         => $request->description,
            'created_by'          => Auth::User()->id 
          );
          
          //$data = PoModel::create($input);
          $poRecord->update($input);
          ActivityLog::create_activity_log('update', 'CO', $co_id);

        }


          DB::commit();


          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>'Course Outcomes (CO)']), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$request->name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {

      $results = CoModel::where('client_id', '=' , Auth::User()->client_id)
        ->where('co_id', $co_id)->first();

      

      $this->data['results'] = $results;
      $this->data['co_id'] = $co_id;
      $formHtml = view(theme_admin.'.course_master.edit_co_form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('course.co.edit_co',$co_id)]);
    }
  }
  
  public function export_criteria(Request $request)
  {
    $this->data['columns'] = [
      'course_code'     => 'Code',
      'course_title'    => 'Title',
      'course_type'     => 'Course Type',
      'course_credits'  => 'Credits',
      'account'         => 'Account',
      'l'               => 'L',
      't'               => 'T',
      'p'               => 'P',
      'elective'        => 'Elective',
      'number_of_co'    => 'Number of COs'
    ];
    $formHtml = view(theme_admin.'.course_master.export_criteria', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('course-mst.export')]);
  }

  public function export(Request $request)
  {
    $file_name="course_report_".time().".xls";
    ob_end_clean();
    ob_start();
    return Excel::download(new CourseMasterReportExport($request), $file_name, \Maatwebsite\Excel\Excel::XLS);
  }
  public function getDetails(Request $request)
{
    $courseTypeId = $request->input('course_type_id');
    $courseType = CourseTypeModel::where('course_type_id', $courseTypeId)
                                 ->where('client_id', Auth::User()->client_id)
                                 ->first();
    
    if ($courseType) {
        return response()->json([
            'is_elective' => $courseType->is_elective
        ]);
    }
    
    return response()->json(['error' => 'Course type not found'], 404);
}

  public function delete_co(Request $request, $mst_courses_id, $co_id)
  {
    if($request->ajax()) {
      DB::beginTransaction();
      try {

        //dd($request);


        $data = CoModel::from('adm_mst_co as c')->where('c.co_id',$co_id)->first();
        $old_data = $data;
        CoBloomsTaxonomy::where('co_id', $co_id)->delete();
        CoModel::where('co_id', $co_id)->delete();
        $deleteId = $old_data->co_id;
        ActivityLog::create_activity_log('delete', 'CO', $deleteId);
        DB::commit();
        DB::beginTransaction();
        $result = CoModel::from('adm_mst_co as co')          
        ->join('courses as c','c.mst_courses_id','co.mst_courses_id')
        ->where('co.mst_courses_id',$mst_courses_id)
        ->select('co.co_order','co.co_id','co.mst_courses_id')
        ->orderBy('co.co_id','asc')
        ->get();
        //dd($result);
        if(isset($result) && (count($result)>0))
        {
          foreach($result as $ind => $co_val)
          {
              if(isset($co_val->co_id))
              {
                  $newind = $ind + 1;
                  $re = CoModel::from('adm_mst_co as co')
                    ->where('co.co_id', $co_val->co_id)
                    ->where('co.client_id', Auth::User()->client_id)
                    ->where('co.mst_courses_id', $co_val->mst_courses_id)
                    ->update(['co_order' => $newind]);
              }
          }
        }
        DB::commit();

        return \Response::json(['status' => 'true', 'redirect_url' => route('course.co',$mst_courses_id), 'success'=> trans('flash.Deleted',['module'=>'CO']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>'COs'])]);
            }   
            catch(Exception $e) {   
                    DB::rollback(); 
                    return back();
            }
    }
  }

}
