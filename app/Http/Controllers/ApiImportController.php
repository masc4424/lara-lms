<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use DB;
use Auth;
use Session;
use Validator;
use DataTables;
use Carbon\Carbon;

use App\User;
use App\Terms;
use App\ProgramModel;
use App\UniversityProgramModel;
use App\SectionModel;
use App\MstCourse;
use App\Course;
use App\Models\VenueModel;
use App\RoutineCategory;
use App\AcademicStructModel;
use App\SemesterTypeModel;
use App\State;
use App\City;
use App\Country;
use App\CameraModel;
use App\RfidModel;
use App\AwardModel;
use App\DegreeTypeModel;
use App\CourseTypeModel;
use App\CourseTemplateHeaderModel;
use App\SemesterNatureModel;
use App\HoliDay;
use App\QuestionTypeModel;
use App\FaqCategoryModel;
use App\Models\APIImportHeader;
use App\Models\BulkImportValidationRule;
use App\Models\BulkImportValidation;
use App\Models\APIImportDetails;


class ApiImportController extends Controller
{
  public function index(Request $request) 
  {
    if(!permissionCheck(['apiimport','All Permission'])) {
      //return response()->json(['error' => trans('flash.NoPermission')]);
    }
    $this->data['title'] = 'Api Import Module';
    return view(theme_admin .'.api_import.index', $this->data); 
  }

  public function viewLog(Request $request, $slug)
  {
    $title = "Show Log for ".ucwords(str_replace('_',' ',$slug));
    if($request->ajax()) 
    {
      try 
      {
        $results =  APIImportHeader::from('adm_tran_api_import_header as t1')
                      ->join('users as t2','t1.created_by','=','t2.id')
                      ->join('adm_tran_api_import_details as bid','bid.api_import_header_id','t1.api_import_header_id')
                      ->select('t1.api_import_header_id','t2.full_name as created_by','t1.created_at','t1.status')
                      ->selectRaw("count(bid.api_import_details_id) as total_recode, sum(IF(bid.record_status='n',1,0)) as total_error, sum(if((bid.is_active='n' and bid.record_status='y'),1,0)) as total_upload")
                      ->where('t1.module_name',$slug)
                      ->where('t1.client_id',Auth::User()->client_id)
                      ->groupBy('t1.api_import_header_id')
                      ->orderBy('t1.api_import_header_id', 'DESC')->get();
        return DataTables::of($results)
                ->addIndexColumn()
                ->addColumn('total_counter', function($row){
                  $btn_counter = '<span>'.$row->total_recode.'</span>';
                  $btn_counter .= '/<span>'.$row->total_error.'</span>';
                  $btn_counter .= '/<span>'.$row->total_upload.'</span>';
                  return $btn_counter;
                })
                ->addColumn('status', function($row){
                  $btn_record_counter = 0;
                  if(($row->total_recode > 0) && ($row->total_upload > 0) && ($row->total_upload == $row->total_recode))
                  {
                    $btn_record_counter = 3; // Uploaded
                  }
                  elseif(($row->total_recode > 0) && ($row->total_upload == 0))
                  {
                    $btn_record_counter = 1; // Pending
                  }
                  elseif(($row->total_recode > 0) && ($row->total_upload > 0) && ($row->total_error > 0) && ($row->total_recode > $row->total_upload))
                  {
                    $btn_record_counter = 2; // Partially
                  }
                  return $btn_record_counter;
                })

                ->addColumn('created_at', function($row){
                  return date('d-M-Y H:m:s',strtotime($row->created_at));
                })
                ->addColumn('action', function($row) use ($slug) {
                    $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';
                      if(($row->total_recode > 0) && ($row->total_error > 0))
                      {
                        $btn .= '<a href="'.route('development_mode.viewLogdata',[$slug,$row->api_import_header_id]).'" class="dropdown-item change-status" data-id="'.$row->api_import_header_id.'">View logs</a>';
                      }else{    
                      $btn .= '<a href="'.route('development_mode.viewLogdata',[$slug,$row->api_import_header_id]).'" class="dropdown-item change-status" data-id="'.$row->api_import_header_id.'">View logs</a>';
                    }
                                                              
                    $btn .= '</div>
                    </div>';     
                    return $btn;
                })
                ->rawColumns(['status','total_counter','action','created_at'])
                ->make(true);          
      }
      catch(Exception $e)
      {
        return null;
      }   
    }
    else
    {
      if(!permissionCheck(['apiimport_view_data','All Permission']))
      {
        //return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      $this->data['title'] = $title;
      $this->data['route_list'] = route('development_mode.view_log',[$slug]);
      $this->data['bulk_action_url'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.view_log',$this->data);
    }
  
  }

  public function viewLogdata(Request $request,$slug, $id)
  {
    if($request->ajax()) 
    { 
      try 
      {
        $rs = APIImportDetails::from('adm_tran_api_import_details as t1')
          ->join("adm_tran_api_import_header as t2",'t2.api_import_header_id','=','t1.api_import_header_id')
          ->leftJoin('adm_trn_api_import_validation_ind_status as t3',function($join ) use ($slug) {
            $join->on('t1.api_import_details_id','t3.api_import_details_id')
            ->where('t3.status','y');
          })
          ->leftjoin("adm_trn_bulk_import_validation as biv",'biv.fieldvalidation_id','=','t3.fieldvalidation_id')
          ->leftjoin("adm_mst_bulk_import_validation_rule as bivr",'bivr.rule_id','=','biv.rule_id')
          ->select('t1.api_import_details_id',DB::raw("CONCAT(COALESCE(t1.c1,' '),' ',COALESCE(t1.c2,' '),' ',COALESCE(t1.c3,'')) as userName,count(t3.api_import_details_id) as cntstatus"),'t1.c1','t1.c2','t1.c3','t1.c4','t1.c5','t1.c6','t1.c7','t1.c8','t1.c10','t2.module_name as slug',DB::raw("GROUP_CONCAT(bivr.err_msg, ' | ',biv.field_name) AS rule_name"))       
          ->where('t2.module_name',$slug)
          ->where('t1.api_import_header_id',$id)
          ->where('t1.is_active','y')
          ->groupBy('t1.api_import_details_id')
          ->get();
          return DataTables::of($rs)
            ->addColumn('errors', function($row) {
              if($row->cntstatus < 1)
              {
                return '<span class="badge bg-success rounded-pill badge-notifications" style="display: inline-block;width: 20px;height: 20px;
                line-height: 18px;">'.$row->cntstatus.'</span>';
              }
              else
              {
                $field_name = $this->ApiImportConfigurationArray($row->slug);
            
                $error = '<ul class="bulk-errors-show">';
                if(isset($row->rule_name))
                {
                  $rule = explode(',',$row->rule_name);
                  $total_count = count($rule);
                  $selected_field = null;
                  foreach($rule as $key => $val)
                  {
                    $key ++;
                    $new_val = explode('|',$val);
                    if(isset($field_name[trim($new_val[1])]))
                    {
                      $error .=  '<li>'. $key . ') ' . ucfirst(strtolower($field_name[trim($new_val[1])])) . ' ' . $new_val[0] .'.</li>';
                    }
                  }
                }
                $error .= '</ul>';
                return '<span class="badge bg-danger rounded-pill badge-notifications"  style="display: inline-block;width: 20px;height: 20px;
                line-height: 18px;" id="dropdownLabelOne'.$row->api_import_details_id.'"
                data-bs-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false" title="Click on the button">'.$row->cntstatus.'</span>

                <div  style="z-index: 10000;" class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownLabelOne'.$row->api_import_details_id.'">'.$error.'
                </div>

                ';
              }
            })
            ->addColumn('action', function($row) {
              $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                      </div>'; 
              if($row->slug == 'student_api')
              {
                $btn.= '<a href="'.route('development_mode.editStudent', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'routine_api')
              {
                $btn.= '<a href="'.route('development_mode.editRoutine', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'section_api')
              {
                $btn.= '<a href="'.route('development_mode.editSection', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'term_category_api')
              {
                $btn.= '<a href="'.route('development_mode.editTermCategory', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'venue_api')
              {
                $btn.= '<a href="'.route('development_mode.editVenue', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'teacher_api')
              {
                $btn.= '<a href="'.route('development_mode.editTeacher', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'staff_api')
              {
                $btn.= '<a href="'.route('development_mode.editStaff', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'program_api')
              {
                $btn.= '<a href="'.route('development_mode.editProgram', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'course_master_api')
              {
                $btn.= '<a href="'.route('development_mode.editCourseMaster', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'course_program_semester_api')
              {
                $btn.= '<a href="'.route('development_mode.editUpcs', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'course_section_teacher_mapping_api')
              {
                $btn.= '<a href="'.route('development_mode.editCourseteacher', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'course_section_student_mapping_api')
              {
                $btn.= '<a href="'.route('development_mode.editCourseSectionStudentMapping', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'examination_type_api')
              {
                $btn.= '<a href="'.route('development_mode.editExamination', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'question_difficulty_api')
              {
                $btn.= '<a href="'.route('development_mode.editQuestionDifficulty', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'question_categories_api')
              {
                $btn.= '<a href="'.route('development_mode.editQuestionCategories', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'question_type_api')
              {
                $btn.= '<a href="'.route('development_mode.editQuestionType', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'grading_scheme_api')
              {
                $btn.= '<a href="'.route('development_mode.editGradingScheme', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'partial_mark_rules_api')
              {
                $btn.= '<a href="'.route('development_mode.editPartialMarkRules', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'gender_api')
              {
                $btn.= '<a href="'.route('development_mode.editGender', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'degree_type_api')
              {
                $btn.= '<a href="'.route('development_mode.editDegreeType', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'course_type_api')
              {
                $btn.= '<a href="'.route('development_mode.editCourseType', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'course_categories_api')
              {
                $btn.= '<a href="'.route('development_mode.editCourseCategories', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'level_of_study_api')
              {
                $btn.= '<a href="'.route('development_mode.editLevelofStudy', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'camera_api')
              {
                $btn.= '<a href="'.route('development_mode.editCamera', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'rfid_api')
              {
                $btn.= '<a href="'.route('development_mode.editRfid', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'term_nature_api')
              {
                $btn.= '<a href="'.route('development_mode.editTermNature', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'term_type_api')
              {
                $btn.= '<a href="'.route('development_mode.editTermType', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'routine_category_api')
              {
                $btn.= '<a href="'.route('development_mode.editRoutineCategory', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'holiday_type_api')
              {
                $btn.= '<a href="'.route('development_mode.editHolidayType', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'holiday_api')
              {
                $btn.= '<a href="'.route('development_mode.editHoliday', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'po_api')
              {
                $btn.= '<a href="'.route('development_mode.editPO', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'faq_api')
              {
                $btn.= '<a href="'.route('development_mode.editFaq', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'external_link_api')
              {
                $btn.= '<a href="'.route('development_mode.editExternaLink', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              elseif($row->slug == 'student_academic_api')
              {
                $btn.= '<a href="'.route('development_mode.editStudentAcademicInfo', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              return $btn;
          })
          ->rawColumns(['errors','action'])
          ->make(true); 
      }
      catch(Exception $e)
      {
        return null;
      }   
    }
    else
    { 
      $this->data['title'] = ucwords(str_replace('_',' ',$slug));
      $this->data['route_list'] = route('development_mode.viewLogdata',[$slug,$id]);
      $this->data['bulk_action_url'] = route('development_mode.api_import');
      $this->data['api_import_header_id'] = $id;
      $this->data['slug'] = $slug;
      if($slug=='routine_api')
      {
        return view(theme_admin.'.api_import.log_routine',$this->data);
      }
      elseif($slug=='program_api')
      {
        return view(theme_admin.'.api_import.log_program',$this->data);
      }
      elseif($slug=='section_api')
      {
        return view(theme_admin.'.api_import.log_section',$this->data);
      }
      elseif($slug=='term_category_api')
      {
        return view(theme_admin.'.api_import.log_term_category',$this->data);
      }
      elseif($slug=='venue_api')
      {
        return view(theme_admin.'.api_import.log_venue',$this->data);
      }
      elseif($slug=='teacher_api')
      {
        return view(theme_admin.'.api_import.log_teacher',$this->data);
      }
      elseif($slug=='staff_api')
      {
        return view(theme_admin.'.api_import.log_staff',$this->data);
      }
      elseif($slug=='course_master_api')
      {
        return view(theme_admin.'.api_import.log_course_master',$this->data);
      }
      elseif($slug=='student_academic_api')
      {
        return view(theme_admin.'.api_import.log_student_academic_info',$this->data);
      }
      elseif($slug=='course_program_semester_api')
      {
        return view(theme_admin.'.api_import.log_program_course_sem',$this->data);
      }
      elseif($slug=='course_section_teacher_mapping_api')
      {
        return view(theme_admin.'.api_import.log_course_section_teacher_mapping',$this->data);
      }
      elseif($slug=='examination_type_api')
      {
        return view(theme_admin.'.api_import.log_examination',$this->data);
      }
      elseif($slug=='question_difficulty_api')
      {
        return view(theme_admin.'.api_import.log_question_difficulty',$this->data);
      }
      elseif($slug=='question_categories_api')
      {
        return view(theme_admin.'.api_import.log_question_categories',$this->data);
      }
      elseif($slug=='gender_api')
      {
        return view(theme_admin.'.api_import.log_gender',$this->data);
      }
      elseif($slug=='degree_type_api')
      {
        return view(theme_admin.'.api_import.log_degree_type',$this->data);
      }
      elseif($slug=='course_type_api')
      {
        return view(theme_admin.'.api_import.log_course_type',$this->data);
      }
      elseif($slug=='course_categories_api')
      {
        return view(theme_admin.'.api_import.log_course_categories',$this->data);
      }
      elseif($slug=='level_of_study_api')
      {
        return view(theme_admin.'.api_import.log_level_of_study',$this->data);
      }
      elseif($slug=='camera_api')
      {
        return view(theme_admin.'.api_import.log_camera',$this->data);
      }
      elseif($slug=='rfid_api')
      {
        return view(theme_admin.'.api_import.log_rfid',$this->data);
      }
      elseif($slug=='term_nature_api')
      {
        return view(theme_admin.'.api_import.log_term_nature',$this->data);
      }
      elseif($slug=='term_type_api')
      {
        return view(theme_admin.'.api_import.log_term_type',$this->data);
      }
      elseif($slug=='routine_category_api')
      {
        return view(theme_admin.'.api_import.log_routine_category',$this->data);
      }
      elseif($slug=='holiday_type_api')
      {
        return view(theme_admin.'.api_import.log_holiday_type',$this->data);
      }
      elseif($slug=='course_section_student_mapping_api')
      {
        return view(theme_admin.'.api_import.log_course_section_student_mapping',$this->data);
      }
      elseif($slug=='holiday_api')
      {
        return view(theme_admin.'.api_import.log_holiday',$this->data);
      }
      elseif($slug=='question_type_api')
      {
        return view(theme_admin.'.api_import.log_question_type',$this->data);
      }
      elseif($slug=='grading_scheme_api')
      {
        return view(theme_admin.'.api_import.log_grading_scheme',$this->data);
      }
      elseif($slug=='partial_mark_rules_api')
      {
        return view(theme_admin.'.api_import.log_partial_mark_rules',$this->data);
      }
      elseif($slug=='faq_api')
      {
        return view(theme_admin.'.api_import.log_faq',$this->data);
      }
      elseif($slug=='external_link_api')
      {
        return view(theme_admin.'.api_import.log_external_link',$this->data);
      }
      else
      {
        return view(theme_admin.'.api_import.log_users',$this->data);
      }
    }
  }

  public function configuration(Request $request, $slug)
  {
    if(($slug == 'student_api'))
    {
      $field_name = array(
        'c1' => 'First Name',
        'c2' => 'Middle Name',
        'c3' => 'Last Name',
        'c10' => 'Gender',
        'c4' => 'Email',
        'c6' => 'Mobile No',
        'c7' => 'Date of Birth',
        'c8' => 'Identification Number',
        'c18' => 'Term',
        'c19' => 'Program',
        'c20' => 'Semester'
      );
    }
    
    elseif(($slug == 'routine_api'))
    {
      $field_name = array(
          'c1' => 'Term',
          'c2' => 'Course',
          'c3' => 'Teacher',
          'c4' => 'Start Date',
          'c5' => 'End Date',
          'c6' => 'Start Time',          
          'c7' => 'Duration',
          'c8' => 'Routine Category',
          'c9' => 'Semester',
          'c10' => 'Routine Mode',
          'c11' => 'Routine Platform',
          'c12' => 'Routine Custom Join Link',
          'c13' => 'Venue'
      );
    }

    elseif(($slug == 'examination_type_api'))
    {
      $field_name = array(
        'c1' => 'ErpId',
        'c2' => 'Examination Title'
      );
    }

    elseif(($slug == 'question_difficulty_api'))
    {
      $field_name = array(
        'c1' => 'ErpId',
        'c2' => 'Question Difficulty Title'
      );
    }

    elseif(($slug == 'question_categories_api'))
    {
      $field_name = array(
        'c1' => 'ErpId',
        'c2' => 'Question Category Title'
      );
    }

    elseif(($slug == 'question_type_api'))
    {
      $field_name = array(
        'c1' => 'ErpId',
        'c2' => 'Question Type Title',
        'c3' => 'Question Type Group',
        'c4' => 'Is Numeric or Single Word'
      );
    }

    elseif(($slug == 'grading_scheme_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Grading Scheme Title',
      );
    }

    elseif(($slug == 'partial_mark_rules_api'))
    {
      $field_name = array(
        'c1' => 'ErpId',
        'c2' => 'Partial Mark Rule Title'
      );
    }

    elseif(($slug == 'gender_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Gender Title'
      );
    }

    elseif(($slug == 'degree_type_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Degree Type Title'
      );
    }

    elseif(($slug == 'course_type_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Course Type Title',
          'c3' => 'Is Elective'
      );
    }

    elseif(($slug == 'course_categories_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Course Category Title',
      );
    }

    elseif(($slug == 'level_of_study_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Level of Study Title',
      );
    }

    elseif(($slug == 'term_nature_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Term Nature Title',
      );
    }

    elseif(($slug == 'term_type_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Term Type Title',
          'c3' => 'Term Category Nature'
      );
    }

    elseif(($slug == 'po_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Program Outcomes Description',
          'c3' => 'Degree Type'
      );
    }

    elseif(($slug == 'camera_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Camera Title',
      );
    }

    elseif(($slug == 'rfid_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'RFID Title',
      );
    }

    elseif(($slug == 'holiday_type_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Holiday Type Title',
      );
    }

    elseif(($slug == 'section_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Section Name',
          'c3' => 'Account'
      );
    }

    elseif(($slug == 'faq_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'question',
          'c3' => 'answer',
          'c4' => 'faqCategoryErpId',
          'c5' => 'platforms_website',
          'c6' => 'platforms_mobile',
          'c7' => 'users_support_staff',
          'c8' => 'users_support_teacher',
          'c9' => 'users_support_students',
      );
    }

    elseif(($slug == 'external_link_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Display Text',
          'c3' => 'Custom Link',
          'c4' => 'Is Admin',
          'c5' => 'Is Teacher',
          'c6' => 'Is Student',
          'c7' => 'Set Color',
      );
    }
     
    elseif(($slug == 'term_category_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Program Name',
          'c3' => 'Semester Type',
          'c4' => 'Promote From'
      );
    }

    elseif(($slug == 'routine_category_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Routine Category Title',
      );
    }

    elseif(($slug == 'venue_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Venue Name',
          'c3' => 'Centre',
          'c4' => 'Code',
          'c5' => 'Code Numeric',
          'c6' => 'Total Capacity',
          'c7' => 'Actual Capacity',
          'c8' => 'Contact Person',
          'C9' => 'Contact Number',
          'c10' => 'Email',
          'c11' => 'Alternative Email',
          'c12' => 'Alternative Phone',
          'c13' => 'Camera',
          'c14' => 'RFID',
          'c15' => 'Country',
          'c16' => 'State',
          'C17' => 'City',
          'c18' => 'Address',
          'c19' => 'Pincode'
        );
    }

    elseif(($slug == 'teacher_api'))
    {
      $field_name = array(
        'c1' => 'First Name',
        'c2' => 'Middle Name',
        'c3' => 'Last Name',
        'c10' => 'Gender',
        'c4' => 'Email',
        'c6' => 'Mobile No',
        'c7' => 'Date of Birth',
        'c8' => 'Employee ID'
      );
    }

    elseif(($slug == 'staff_api'))
    {
      $field_name = array(
        'c1' => 'First Name',
        'c2' => 'Middle Name',
        'c3' => 'Last Name',
        'c10' => 'Gender',
        'c4' => 'Email',
        'c6' => 'Mobile No',
        'c7' => 'Date of Birth',
        'c8' => 'Employee ID'
      );
    }

    elseif(($slug == 'program_api'))
    {
      $field_name = array(
        'c1' => 'Erp Id',
        'c2' => 'Program Name',
        'c3' => 'Program Code',
        'c4' => 'Department',
        'c5' => 'Degree Type',
        'c6' => 'Level of Study',
        'c7' => 'Duration'
      );
    }

    elseif(($slug == 'course_master_api'))
    {
      $field_name = array(
        'c1'  => 'Erp Id',
        'c2'  => 'Course Name',
        'c3'  => 'Course Code',
        'c4'  => 'Credit',
        'c5'  => 'Elective Course',
        'c6'  => 'Course Template',
        'c7'  => 'Course Type',
        'c8'  => 'Account',
        'c9'  => 'Department',
        'c10' => 'Level Of Study',
        'c11' => 'L',
        'c12' => 'T',
        'c13' => 'P',
      );
    }

    elseif(($slug == 'course_program_semester_api'))
    {
      $field_name = array(
        'c1'  => 'University Program',
        'c2'  => 'Course',
        'c3'  => 'Semester',
      );
    }

    elseif(($slug == 'course_section_teacher_mapping_api'))
    {
      $field_name = array(
        'c1'  => 'Teacher Email ID',
        'c2'  => 'Course',
        'c3'  => 'Section',
      );
    }

    elseif(($slug == 'course_section_student_mapping_api'))
    {
      $field_name = array(
        'c1'  => 'Course',
        'c2'  => 'Section',
        // 'c3'  => 'Group',
        'c4'  => 'Student Identification Number'
      );
    }

    elseif(($slug == 'holiday_api'))
    {
      $field_name = array(
        'c1' => 'Erp Id',
        'c2' => 'Holiday Title',
        'c3' => 'Start Date',
        'c4' => 'End Date',
        'c5' => 'Holiday Type'
      );
    }

    $this->data['field_name'] = $field_name;
    $this->data['field_name'] = $this->ApiImportConfigurationArray($slug);

    /*Start Fetch validation rule */
    $select_type = BulkImportValidationRule::from('adm_mst_bulk_import_validation_rule as ambivr')
          ->select('ambivr.*')
          ->get();
            
    /*End Fetch validation rule */

    /*Start Fetch validation rule selected for particular field */
    $select_validation = BulkImportValidation::from('adm_trn_bulk_import_validation as atbiv')
          ->Join('adm_mst_bulk_import_validation_rule as ambivr','ambivr.rule_id','=','atbiv.rule_id')
          ->select('atbiv.*','ambivr.rule_name','ambivr.rule_id as rid')
          ->where('atbiv.module_name', '=' , $slug)
          ->where('atbiv.client_id', Auth::User()->client_id)
          ->get();

      /*End Fetch validation rule selected for particular field */


      $this->data['select_type'] = $select_type;
      $this->data['slug'] = $slug;
      $this->data['select_validation'] = $select_validation;
      $this->data['title'] = ucwords(str_replace('_',' ',$slug)) . ' Configuration';
      $this->data['route_list'] = route('development_mode.api_import');
      $this->data['is_student'] = true;
      $this->data['required_role'] = false;
      return view(theme_admin.'.api_import.configuration',$this->data);
  }

  public function configurationSave(Request $request)
  {
    if($request->isMethod('post'))
    {      
      $request_data = $request->All();
      //dd($request_data);
      $slug = $request->slug;
      if(isset($request_data))
      {
        foreach($request_data['validation_id'] as $key => $val)
        {
          if($val == 'new')
          {
            $field_name = $request_data['field_name'][$key];
            $field_type = $request_data['field_type'][$key];
            $decidetorecord = $request_data['decidetorecord'][$key];

            $input = array(           
                            'rule_id'      => $field_type,
                            'module_name'  => $slug,
                            'field_name'   => $field_name,
                            'status'       => $decidetorecord,
                            'client_id'       => Auth::User()->client_id
                          );
            BulkImportValidation::insert($input);
          }
          else
          {
            $field_name = $request_data['field_name'][$key];
            $field_type = $request_data['field_type'][$key];
            $decidetorecord = $request_data['decidetorecord'][$key];
            $validation_id = $request_data['validation_id'][$key];

            $input = array(           
                            'rule_id'      => $field_type,
                            'module_name'  => $slug,
                            'field_name'   => $field_name,
                            'status'       => $decidetorecord,
                            'client_id'       => Auth::User()->client_id
                          );
            BulkImportValidation::where('fieldvalidation_id', $validation_id)
            ->update($input);
          }
        }

        //Session::flash('success',trans('flash.UpdatedSuccessfully'));
       // return redirect(Route('bulkimport.index'));


        Session::flash('success',trans('flash.Updated',['module'=>ucwords(str_replace('_',' ',$slug)) . ' configuration']));
        Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>ucwords(str_replace('_',' ',$slug)) . ' configuration']));
        return redirect(Route('development_mode.api_import'));

        //return back()->with('success', 'Bulk Import Configuration update successfully..');
      }
    }
  }

  protected function ApiImportConfigurationArray($slug)
  {
    if(($slug == 'student_api'))
    {
      $field_name = array(
        'c1' => 'First Name',
        'c2' => 'Middle Name',
        'c3' => 'Last Name',
        'c10' => 'Gender',
        'c4' => 'Email',
        'c6' => 'Mobile No',
        'c7' => 'Date of Birth',
        'c8' => 'Identification Number',
        'c18' => 'Term',
        'c19' => 'Program',
        'c20' => 'Semester'
      );
    }
    elseif(($slug == 'routine_api'))
    {
      $field_name = array(
          'c1' => 'Term',
          'c2' => 'Course',
          'c3' => 'Teacher',
          'c4' => 'Start Date',
          'c5' => 'End Date',
          'c6' => 'Start Time',          
          'c7' => 'Duration',
          'c8' => 'Routine Category',
          'c9' => 'Semester',
          'c10' => 'Routine Mode',
          'c11' => 'Routine Platform',
          'c12' => 'Routine Custom Join Link',
          'c13' => 'Venue'
      );
    }
    elseif(($slug == 'examination_type_api'))
    {
      $field_name = array(
        'c1' => 'ErpId',
        'c2' => 'Examination Title'
      );
    }
    elseif(($slug == 'question_difficulty_api'))
    {
      $field_name = array(
        'c1' => 'ErpId',
        'c2' => 'Question Difficulty Title'
      );
    }
    elseif(($slug == 'question_categories_api'))
    {
      $field_name = array(
        'c1' => 'ErpId',
        'c2' => 'Question Category Title'
      );
    }
    elseif(($slug == 'question_type_api'))
    {
      $field_name = array(
        'c1' => 'ErpId',
        'c2' => 'Question Type Title',
        'c3' => 'Question Type Group',
        'c4' => 'Is Numeric or Single Word'
      );
    }
    elseif(($slug == 'grading_scheme_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Grading Scheme Title',
      );
    }
    elseif(($slug == 'partial_mark_rules_api'))
    {
      $field_name = array(
        'c1' => 'ErpId',
        'c2' => 'Partial Mark Rule Title'
      );
    }
    elseif(($slug == 'gender_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Gender Title'
      );
    }
    elseif(($slug == 'degree_type_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Degree Type Title'
      );
    }
    elseif(($slug == 'course_type_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Course Type Title',
          'c3' => 'Is Elective'
      );
    }
    elseif(($slug == 'course_categories_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Course Category Title',
      );
    }
    elseif(($slug == 'level_of_study_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Level of Study Title',
      );
    }
    elseif(($slug == 'camera_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Camera Title',
      );
    }
    elseif(($slug == 'rfid_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'RFID Title',
      );
    }
    elseif(($slug == 'term_nature_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Term Nature Title',
      );
    }
    elseif(($slug == 'term_type_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Term Type Title',
          'c3' => 'Term Category Nature'
      );
    }
    elseif(($slug == 'po_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Program Outcomes Description',
          'c3' => 'Degree Type'
      );
    }
    elseif(($slug == 'routine_category_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Routine Category Title',
      );
    }
    elseif(($slug == 'holiday_type_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Holiday Type Title',
      );
    }
    elseif(($slug == 'section_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Section Name',
          'c3' => 'Account'
      );
    }
    elseif(($slug == 'faq_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'question',
          'c3' => 'answer',
          'c4' => 'faqCategoryErpId',
          'c5' => 'platforms_website',
          'c6' => 'platforms_mobile',
          'c7' => 'users_support_staff',
          'c8' => 'users_support_teacher',
          'c9' => 'users_support_students',
      );
    }
     elseif(($slug == 'external_link_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Display Text',
          'c3' => 'Custom Link',
          'c4' => 'Is Admin',
          'c5' => 'Is Teacher',
          'c6' => 'Is Student',
          'c7' => 'Set Color',
      );
    }
    elseif(($slug == 'term_category_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Program Name',
          'c3' => 'Semester Type',
          'c4' => 'Promote From'
      );
    }
    elseif(($slug == 'venue_api'))
    {
      $field_name = array(
          'c1' => 'ErpId',
          'c2' => 'Venue Name',
          'c3' => 'Centre',
          'c4' => 'Code',
          'c5' => 'Code Numeric',
          'c6' => 'Total Capacity',
          'c7' => 'Actual Capacity',
          'c8' => 'Contact Person',
          'C9' => 'Contact Number',
          'c10' => 'Email',
          'c11' => 'Alternative Email',
          'c12' => 'Alternative Phone',
          'c13' => 'Camera',
          'c14' => 'RFID',
          'c15' => 'Country',
          'c16' => 'State',
          'C17' => 'City',
          'c18' => 'Address',
          'c19' => 'Pincode'
        );
    }
    elseif(($slug == 'teacher_api'))
    {
      $field_name = array(
        'c1' => 'First Name',
        'c2' => 'Middle Name',
        'c3' => 'Last Name',
        'c10' => 'Gender',
        'c4' => 'Email',
        'c6' => 'Mobile No',
        'c7' => 'Date of Birth',
        'c8' => 'Employee ID'
      );
    }
    elseif(($slug == 'staff_api'))
    {
      $field_name = array(
        'c1' => 'First Name',
        'c2' => 'Middle Name',
        'c3' => 'Last Name',
        'c10' => 'Gender',
        'c4' => 'Email',
        'c6' => 'Mobile No',
        'c7' => 'Date of Birth',
        'c8' => 'Employee ID'
      );
    }
    elseif(($slug == 'program_api'))
    {
      $field_name = array(
        'c1' => 'Erp Id',
        'c2' => 'Program Name',
        'c3' => 'Program Code',
        'c4' => 'Department',
        'c5' => 'Degree Type',
        'c6' => 'Level of Study',
        'c7' => 'Duration'
      );
    }
    elseif(($slug == 'course_master_api'))
    {
      $field_name = array(
        'c1' => 'Erp Id',
        'c2' => 'Course Name',
        'c3' => 'Course Code',
        'c4' => 'Course Credit',
        'c5' => 'Is Elective Course',
        'c6' => 'Course Type',
        'c7' => 'Department',
        'c8' => 'Level of Study',
      );
    }
    elseif(($slug == 'course_program_semester_api'))
    {
      $field_name = array(
        'c1'  => 'University Program',
        'c2'  => 'Course',
        'c3'  => 'Semester',
      );
    }
    elseif(($slug == 'course_section_teacher_mapping_api'))
    {
      $field_name = array(
        'c1'  => 'Teacher Email ID',
        'c2'  => 'Course',
        'c3'  => 'Section',
      );
    }
    elseif(($slug == 'course_section_student_mapping_api'))
    {
      $field_name = array(
        'c1'  => 'Course',
        'c2'  => 'Section',
        // 'c3'  => 'Group',
        'c4'  => 'Student Identification Number'
      );
    }
    elseif(($slug == 'holiday_api'))
    {
      $field_name = array(
        'c1' => 'Erp Id',
        'c2' => 'Holiday Title',
        'c3' => 'Start Date',
        'c4' => 'End Date',
        'c5' => 'Holiday Type'
      );
    }

    return $field_name;
  }

  public function getBulkImportRow(Request $request)
  {
    $slug = $request->input('slug');
    $field_name = $this->ApiImportConfigurationArray($slug);
    $select_type = BulkImportValidationRule::from('adm_mst_bulk_import_validation_rule as ambivr')
          ->select('ambivr.*')
          ->get();

      $i = $request->input('i');
      $new_qua = '';
    $new_qua .='<tr>';
            $new_qua .='<td>'.$i.'.<input type="text" id="validation_id" name="validation_id[]" value="new" hidden></td>';
          //   $new_qua .='<td><textarea required name="option[]" id="editor'.($i+2).'" class="form-control text-editor clear_txt height-34" placeholder="Enter option '.$i.'"/></textarea></td>';
          //   $new_qua .='<td><input class="form-check-input" type="radio" name="is_correct" id="inlineRadio1" value="'.$i.'"/></td>';

            $new_qua .='<td>
                            <select id="field_name_'.($i).'" name="field_name[]" class="form-select select2 field_name validate-same" data-row="'.($i).'"  data-placeholder="Select" required>
                            <option value="">Select</option>';
            foreach($field_name as $key => $val)
            {
              $new_qua .='<option value='.$key.'>'.$val.'</option>';
            }
            $new_qua .='</select>
                        </td>';

            $new_qua .='<td><select id="field_type_'.($i).'" name="field_type[]" class="form-select select2 field_type validate-same" data-row="'.($i).'" data-placeholder="Select" required>';

            $new_qua .='<option value="">Select</option>';
            foreach($select_type as $type_key => $type_val)
            {
              $new_qua .='<option value='.$type_val->rule_id.'>'.$type_val->rule_name.'</option>';
            }
            $new_qua .='</select></td>';

            $new_qua .='<td class="text-center"><select id="decidetorecord_1" name="decidetorecord[]" class="form-select"  data-placeholder="Select">
              <option value="n">No</option>                  
              <option value="y">Yes</option>                  
          </select></td> <td class="text-center">
            <button type="button" name="btn_rem" id="rem_qua" class="btn btn-error waves-effect waves-light mt-2 btn_rem_del" data-repeater-create=""><i class="ti ti-x ti-xs"></i></button>
        </td>';


            $new_qua .='</tr>';

    echo $new_qua;

  }

  public function editStudent(Request $request ,$id )
  {
    if($request->isMethod('post')) {
      // dd($request->all());
      $user = APIImportDetails::where('api_import_details_id', $id)->first();
      DB::beginTransaction();
      try {
        $input = $request->all();
        $insertData['c1'] = $request->c1; // F name
        $insertData['c2'] = $request->c2; // M name
        $insertData['c3'] = $request->c3; // L name
        $insertData['c4'] = $request->c4; // Email
        $insertData['c6'] = $request->c6; // Mobile
        $insertData['c7'] = Carbon::createFromFormat('d-m-Y',$request->c7)->format('Y-m-d'); 
        //$insertData['c8'] = $request->c8; // Identification Number / Roll No
        $insertData['c18'] = $request->c18; //Term
        $insertData['c19'] = $request->c19; //program
        $insertData['c20'] = $request->c20; // term catagory
        $insertData['c10'] = $request->c10; // Gender

     
        $insertData['updated_at'] = date('Y-m-d H:i:s');

        //dd($insertData);

        $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

        if($isUpdate)
        {
          DB::commit();          
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Student')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1.' '.$request->c3]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)'); // SP is not working 

          $import_header_data = APIImportHeader::where('api_import_header_id',$user->api_import_header_id)->first();
          $slug = $import_header_data->module_name;
         // $rand_number_is_unique = Str::uuid()->toString();
          //$update_id = BulkImportDetailsModel::where('api_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
          
          //$is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
          //$relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);
          


          return redirect()->route('development_mode.viewLogdata', ['student_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $client_id = Auth::User()->client_id;

      /*Select Program*/
      $this->data['program'] = UniversityProgramModel::select('erp_id', 'name')
        ->where('client_id', $client_id)
        // ->where('program_id', $program_id)
        ->get();


     /*Select Tearm*/

      $this->data['term'] = Terms::select('erp_id', 'term_name')
        ->where('client_id', $client_id)
        ->where('is_active', 'y')
        ->get();


      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      
     //dd($this->data['term']);

      $this->data['semesters'] = ProgramModel::getClientProgram();
      $this->data['sections'] = SectionModel::getClientSection();


      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();

      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = __('adminstaticword.Student');
      $this->data['route_list'] = route('development_mode.viewLogdata', ['type' => 'student_api', 'id' => $this->data['row']->api_import_header_id]);      
      $this->data['is_student'] = false;
      //$this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['required_role'] = false;
      // dd($this->data['program'], $this->data['term'], $this->data['semesters'], $this->data['sections']);
      return view(theme_admin.'.api_import.form_student',$this->data);
      //return view('admin.user.edit',$this->data);
    }
  }

  public function editRoutine(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'termErpId'=>'required',
        'courseErpId' => 'required',
        //'section_id'=>'required_if:allow_for_all_sections,n',
        'teacherEmail'=>'required',
        'class_mode' => 'required',
        'startDate'=>'required',
        'endDate'=>'required',
        'startTime'=>'required',
        'duration'=>'required'
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['termErpId'],
          'c2'                  => $value['courseErpId'],
          'c3'                  => $value['teacherEmail'],
          'c4'                  => $value['startDate'],
          'c5'                  => $value['endDate'],
          'c6'                  => $value['startTime'],
          'c7'                  => $value['duration'],
          'c8'                  => NULL,
          'c9'                  => NULL,
          'c10'                 => $value['class_mode'] ? $value['class_mode'] : 'off',
          'c11'                 => $value['online_platform'],
          'c12'                 => $value['class_joining_link'],
          'c13'                 => $value['venueErpId'],
          'c14'                 => $request->input('sun') == 'y' ? 'sun' : NULL,
          'c15'                 => $request->input('mon') == 'y' ? 'mon' : NULL,
          'c16'                 => $request->input('tue') == 'y' ? 'tue' : NULL,
          'c17'                 => $request->input('wed') == 'y' ? 'wed' : NULL,
          'c18'                 => $request->input('thu') == 'y' ? 'thu' : NULL,
          'c19'                 => $request->input('fri') == 'y' ? 'fri' : NULL,
          'c20'                 => $request->input('sat') == 'y' ? 'sat' : NULL,
          'updated_by'          => Auth::User()->id,
        ];

        $sectionErpIdStart = 0;
        for($i=21; $i<=46;$i++)
        {
          $import_details['c'.$i] = (isset($value['sectionErpId'][$sectionErpIdStart]) && $value['sectionErpId'][$sectionErpIdStart] ? $value['sectionErpId'][$sectionErpIdStart] : NULL);
          $sectionErpIdStart++;
        }
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id', $id)
          ->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Routine')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Routine')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['routine_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::from('adm_tran_api_import_details as aid')
                              ->leftJoin('adm_mst_program as p',function($join){
                                $join->on('p.erp_id','aid.c9')
                                ->where('p.is_active','y')
                                ->where('p.client_id',Auth::user()->client_id);
                              })
                              ->leftJoin('adm_mst_courses as mc',function($join){
                                $join->on('mc.erp_id','aid.c2')
                                ->where('mc.client_id',Auth::user()->client_id);
                              })
                              ->leftJoin('courses as c',function($join){
                                $join->on('c.mst_courses_id','mc.mst_courses_id')
                                ->where('c.client_id',Auth::user()->client_id);
                              })
                              ->where('aid.api_import_details_id',$id)->first(['aid.*','p.name as semester_name','c.title as course_name']);
      //dd($this->data['row']);
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['programs'] = ProgramModel::getClientProgram();
      $this->data['term_list'] = Terms::getClientTerms();
      $this->data['courses'] = Course::getClientCourse();
      $this->data['sections'] = SectionModel::getClientSection();
      $this->data['users'] = User::getTeacher(Auth::User()->client_id);
      $this->data['categories'] = RoutineCategory::where('client_id', Auth::user()->client_id)->whereNotNull('erp_id')->get();
      $startDate = Carbon::createFromFormat('d-m-Y',$this->data['row']->c4)->format('Y-m-d');
      $endDate = Carbon::createFromFormat('d-m-Y',$this->data['row']->c5)->format('Y-m-d');
      $courseId = MstCourse::getCourseIdByErpId($this->data['row']->c2,Auth::user()->client_id);
      if(!empty($this->data['row']->c1)) {
        $termErpId = $this->data['row']->c1;
      } else {
        $termQuery = Course::join('adm_trn_term as t',function($join) use($startDate,$endDate){
                            $join->on('t.term_id','courses.term_id')
                                ->on('t.client_id','courses.client_id')
                                ->whereDate('t.start_date', '<=', $startDate)
                                ->whereDate('t.end_date', '>=', $endDate);
                            })
                          ->where('courses.mst_courses_id',$courseId)
                          ->where('courses.client_id',Auth::user()->client_id);
        if($termQuery->exists()) {
          $termQuery = $termQuery->first(['t.erp_id']);
          $termErpId = $termQuery->erp_id;
        } else {
          $termErpId = '-1';
        }
      }
      $this->data['term_erp_id'] = $termErpId;
      $this->data['weekdays'] = [
        'sun' => $this->data['row']->c14,
        'mon' => $this->data['row']->c15,
        'tue' => $this->data['row']->c16,
        'wed' => $this->data['row']->c17,
        'thu' => $this->data['row']->c18,
        'fri' => $this->data['row']->c19,
        'sat' => $this->data['row']->c20
      ];
      $sections = [];
      for($i=21; $i<=46; $i++) {
        $field = 'c'.$i;
        if($this->data['row']->$field) {
          $sections[] = array(
            'erp_id' => $this->data['row']->$field,
            'section_name' => SectionModel::getSectionNameByErpId($this->data['row']->$field,Auth::User()->client_id)
          );
        }
      }
      $this->data['selected_sections'] = $sections;
      //dd($this->data['selected_sections']);
      $this->data['venues'] = VenueModel::where('client_id',Auth::User()->client_id)->get();
      $this->data['title'] = 'Update Routine';
      $this->data['parent_title'] = __('adminstaticword.Routine');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_routine',$this->data);
    }
  }

  public function editExamination(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'examinationTypeName' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['examinationTypeName'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module' => __('adminstaticword.Examination') . ' ' . __('adminstaticword.type')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Examination') . ' ' . __('adminstaticword.type')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['examination_type_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id', $id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['semester_natures'] = SemesterNatureModel::where('client_id', Auth::user()->client_id)->whereNotNull('erp_id')->get();
      $this->data['title'] = 'Update Examination Type';
      $this->data['parent_title'] = __('adminstaticword.Examination') . ' ' . __('adminstaticword.type');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_examination',$this->data);
    }
  }

  public function editQuestionDifficulty(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'questionDifficultyName' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['questionDifficultyName'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module' => __('adminstaticword.QuestionDifficulty')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.QuestionDifficulty')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['question_difficulty_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id', $id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['semester_natures'] = SemesterNatureModel::where('client_id', Auth::user()->client_id)->whereNotNull('erp_id')->get();
      $this->data['title'] = 'Update Question Difficulty';
      $this->data['parent_title'] = __('adminstaticword.QuestionDifficulty');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_question_difficulty',$this->data);
    }
  }

  public function editQuestionCategories(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'questionCategoryName' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['questionCategoryName'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.QuestionCategories')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.QuestionCategories')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['question_categories_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['title'] = 'Update Question Category';
      $this->data['parent_title'] = __('adminstaticword.QuestionCategories');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_question_categories',$this->data);
    }
  }

  public function editQuestionType(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'questionTypeLabelName' => 'required',
        'questionTypeErpId' => 'required',
        'numericOrSingleword' => 'required'
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['questionTypeLabelName'],
          'c3'                  => $value['questionTypeErpId'],
          'c4'                  => $value['numericOrSingleword'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.question_type')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.question_type')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['question_type_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['question_type'] = QuestionTypeModel::whereNotNull('erp_id')->get();
      $this->data['title'] = 'Update Question Type';
      $this->data['parent_title'] = __('adminstaticword.question_type');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_question_type',$this->data);
    }
  }

  public function editGradingScheme(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'gradingSchemeName' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['gradingSchemeName'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Grading_Scheme')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Grading_Scheme')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['grading_scheme_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['title'] = 'Update Grading Scheme';
      $this->data['parent_title'] = __('adminstaticword.Grading_Scheme');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_grading_scheme',$this->data);
    }
  }

  public function editPartialMarkRules(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'partialMarkRulesName' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['partialMarkRulesName'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.PartialMarkRules')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.PartialMarkRules')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['partial_mark_rules_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['title'] = 'Update Partial Mark Rules';
      $this->data['parent_title'] = __('adminstaticword.PartialMarkRules');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_partial_mark_rules',$this->data);
    }
  }

  public function editGender(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'genderName' => 'required',
        // 'accountErpId'=>'required'
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['genderName'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Gender')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Gender')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['gender_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['title'] = 'Update Gender';
      $this->data['parent_title'] = __('adminstaticword.Gender');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_gender',$this->data);
    }
  }

  public function editDegreeType(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'degreeTypeName' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['degreeTypeName'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Degree_Type')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Degree_Type')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['degree_type_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['title'] = 'Update Degree Type';
      $this->data['parent_title'] = __('adminstaticword.Degree_Type');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_degree_type',$this->data);
    }
  }

  public function editCourseType(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'courseTypeName' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['courseTypeName'],
          'c3'                  => $value['is_elective'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.course_type')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.course_type')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['course_type_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['title'] = 'Update Course Type';
      $this->data['parent_title'] = __('adminstaticword.course_type');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_course_type',$this->data);
    }
  }

  public function editCourseCategories(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'courseCategoriesName' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['courseCategoriesName'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module' => __('adminstaticword.course_category')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.course_category')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['course_categories_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['semester_natures'] = SemesterNatureModel::where('client_id', Auth::user()->client_id)->whereNotNull('erp_id')->get();
      $this->data['title'] = 'Update Course Category';
      $this->data['parent_title'] = __('adminstaticword.course_category');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_course_categories',$this->data);
    }
  }

  public function editLevelofStudy(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'levelofStudyName' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['levelofStudyName'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Award')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Award')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['level_of_study_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['title'] = 'Update Level of Study';
      $this->data['parent_title'] = __('adminstaticword.Award');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_level_of_study',$this->data);
    }
  }

  public function editCamera(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'cameraName' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['cameraName'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.camera')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.camera')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['camera_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['title'] = 'Update Camera';
      $this->data['parent_title'] = __('adminstaticword.camera');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_camera',$this->data);
    }
  }

  public function editRfid(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'rfidName' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['rfidName'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.rfid')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.rfid')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['rfid_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['title'] = 'Update RFID';
      $this->data['parent_title'] = __('adminstaticword.rfid');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_rfid',$this->data);
    }
  }

  public function editTermNature(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'termNatureName' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['termNatureName'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.semester_nature')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.semester_nature')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['term_nature_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['title'] = 'Update Term Nature';
      $this->data['parent_title'] = __('adminstaticword.semester_nature');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_term_nature',$this->data);
    }
  }

  public function editTermType(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'termTypeName' => 'required',
        'termNatureErpId' => 'required'
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['termTypeName'],
          'c3'                  => $value['termNatureErpId'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.TermType')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.TermType')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['term_type_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['semester_natures'] = SemesterNatureModel::where('client_id', Auth::user()->client_id)->whereNotNull('erp_id')->get();
      $this->data['title'] = 'Update Term Type';
      $this->data['parent_title'] = __('adminstaticword.TermType');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_term_type',$this->data);
    }
  }

  public function editPO(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'poDescription' => 'required',
        'degreeErpId' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['poDescription'],
          'c3'                  => $value['degreeErpId'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.ProgramOutcomes')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.ProgramOutcomes')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['po_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['degree_types'] = DegreeTypeModel::where('client_id', Auth::user()->client_id)->whereNotNull('erp_id')->get();
      $this->data['title'] = 'Update Program Outcomes';
      $this->data['parent_title'] = __('adminstaticword.ProgramOutcomes');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_po',$this->data);
    }
  }

  public function editFaq(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'                   => 'required',
        'question'                => 'required',
        'faqCategoryErpId'       => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['question'],
          'c3'                  => $value['answer'],
          'c4'                  => $value['faqCategoryErpId'],
          'c5'                  => $value['platforms_website'],
          'c6'                  => $value['platforms_mobile'],
          'c7'                  => $value['users_support_staff'],
          'c8'                  => $value['users_support_teacher'],
          'c9'                  => $value['users_support_students'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Faq')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Faq')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['faq_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['faq_category'] = FaqCategoryModel::whereNotNull('erp_id')->get();
      $this->data['title'] = 'Update FAQs';
      $this->data['parent_title'] = __('adminstaticword.Faq');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_faq',$this->data);
    }
  }

  public function editExternaLink(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'          => 'required',
        'display_text'   => 'required',
        'custom_link'    => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['display_text'],
          'c3'                  => $value['custom_link'],
          'c4'                  => $value['is_admin'],
          'c5'                  => $value['is_teacher'],
          'c6'                  => $value['is_student'],
          'c7'                  => $value['set_color'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.external_link')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.external_link')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['external_link_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['title'] = 'Update External Link';
      $this->data['parent_title'] = __('adminstaticword.external_link');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_external_link',$this->data);
    }
  }

  public function editRoutineCategory(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'routineCategoryName' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['routineCategoryName'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.routine_categories')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.routine_categories')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['routine_category_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['semester_natures'] = SemesterNatureModel::where('client_id', Auth::user()->client_id)->whereNotNull('erp_id')->get();
      $this->data['title'] = 'Update Routine Categories';
      $this->data['parent_title'] = __('adminstaticword.routine_categories');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_routine_categories',$this->data);
    }
  }

  public function editHolidayType(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'holidayTypeName' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['holidayTypeName'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.holiday_type')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.holiday_type')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['holiday_type_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['semester_natures'] = SemesterNatureModel::where('client_id', Auth::user()->client_id)->whereNotNull('erp_id')->get();
      $this->data['title'] = 'Update Holiday Type';
      $this->data['parent_title'] = __('adminstaticword.holiday_type');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_holiday_type',$this->data);
    }
  }

  public function editSection(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'sectionName' => 'required',
        // 'accountErpId'=>'required'
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['sectionName'],
          'c3'                  => $value['accountErpId'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Section')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Section')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['section_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::from('adm_tran_api_import_details as aid')
                              ->leftJoin('adm_tran_academic_struct as atas',function($join){
                                $join->on('atas.erp_id','aid.c3')
                                ->where('atas.is_active','y')
                                ->where('atas.client_id',Auth::user()->client_id);
                              })
                              ->where('aid.api_import_details_id',$id)->first(['aid.*','atas.name as section_name']);
      //dd($this->data['row']);
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['accounts'] = AcademicStructModel::where('client_id', Auth::user()->client_id)->whereNotNull('erp_id')->get();
      $this->data['title'] = 'Update Section';
      $this->data['parent_title'] = __('adminstaticword.Section');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_section',$this->data);
    }
  }

  public function editTermCategory(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'programName' => 'required',
        'semesterType' => 'required'
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['programName'],
          'c3'                  => $value['semesterType'],
          'c4'                  => $value['promoteFrom'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Semester')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Semester')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['term_category_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::from('adm_tran_api_import_details as aid')
                              ->leftJoin('adm_mst_semester_type as st',function($join){
                                $join->on('st.erp_id','aid.c4')
                                ->where('st.is_active','y')
                                ->where('st.client_id',Auth::user()->client_id);
                              })
                              ->where('aid.api_import_details_id',$id)->first(['aid.*','st.name as semester_type_name']);
      //dd($this->data['row']);
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['semesterType'] = SemesterTypeModel::where('client_id', Auth::user()->client_id)->whereNotNull('erp_id')->get();
      $this->data['promoteFrom'] = ProgramModel::where('client_id', Auth::user()->client_id)->whereNotNull('erp_id')->get();
      $this->data['title'] = 'Update Term Category';
      $this->data['parent_title'] = __('adminstaticword.Semester');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_term_category',$this->data);
    }
  }

  public function editVenue(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'venueName' => 'required',
        'venueCode' => 'required',
        'totalCapacity' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['venueName'],
          'c3'                  => $value['accountErpId'],
          'c4'                  => $value['venueCode'],
          'c5'                  => $value['venueCodeNumeric'],
          'c6'                  => $value['totalCapacity'],
          'c7'                  => $value['actualCapacity'],
          'c8'                  => $value['contactPerson'],
          'c9'                  => $value['contactNumber'],
          'c10'                 => $value['contactEmail'],
          'c11'                 => $value['contactAlternativeEmail'],
          'c12'                 => $value['contactAlternativePhone'],
          'c13'                 => $value['cameraErpId'],
          'c14'                 => $value['rfidErpId'],
          'c15'                 => $value['country_id'],
          'c16'                 => $value['state_id'],
          'c17'                 => $value['city_id'],
          'c18'                 => $value['address'],
          'c19'                 => $value['pincode'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Venue')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Venue')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['venue_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::from('adm_tran_api_import_details as aid')
                              ->leftJoin('adm_tran_academic_struct as atas',function($join){
                                $join->on('atas.erp_id','aid.c3')
                                ->where('atas.is_active','y')
                                ->where('atas.client_id',Auth::user()->client_id);
                              })
                              ->where('aid.api_import_details_id',$id)->first(['aid.*','atas.name as section_name']);
      //dd($this->data['row']);
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['school'] = AcademicStructModel::where(['academic_type_id' => 1, 'client_id' => Auth::user()->client_id, 'is_active' => 'y'])->whereNotNull('erp_id')->get();    
      $this->data['camera_data'] = CameraModel::where('client_id',Auth::User()->client_id)->whereNotNull('erp_id')->get();
      $this->data['rfid_data'] = RfidModel::where('client_id',Auth::User()->client_id)->whereNotNull('erp_id')->get();
      $this->data['cities'] = City::all();
      $this->data['states'] = State::all();
      $this->data['countries'] = Country::all();
      $this->data['title'] = 'Update Venue';
      $this->data['parent_title'] = __('adminstaticword.Venue');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_venue',$this->data);
    }
  }

  public function editTeacher(Request $request ,$id )
  {
    if($request->isMethod('post')) {
      // dd($request->all());
      $user = APIImportDetails::where('api_import_details_id', $id)->first();
      DB::beginTransaction();
      try {
        $input = $request->all();
        $insertData['c1'] = $request->c1; // F name
        $insertData['c2'] = $request->c2; // M name
        $insertData['c3'] = $request->c3; // L name
        $insertData['c4'] = $request->c4; // Email
        $insertData['c6'] = $request->c6; // Mobile
        $insertData['c7'] = Carbon::createFromFormat('d-m-Y',$request->c7)->format('Y-m-d'); 
        //$insertData['c8'] = $request->c8; // Identification Number / Roll No
        $insertData['c10'] = $request->c10; // Gender

     
        $insertData['updated_at'] = date('Y-m-d H:i:s');

        //dd($insertData);

        $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

        if($isUpdate)
        {
          DB::commit();          
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Student')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1.' '.$request->c3]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)'); // SP is not working 

          $import_header_data = APIImportHeader::where('api_import_header_id',$user->api_import_header_id)->first();
          $slug = $import_header_data->module_name;
         // $rand_number_is_unique = Str::uuid()->toString();
          //$update_id = BulkImportDetailsModel::where('api_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
          
          //$is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
          //$relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);
          


          return redirect()->route('development_mode.viewLogdata', ['teacher_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      
      $client_id = Auth::User()->client_id;

     

      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)
        ->first();
      
     //dd($this->data['term']);

      


      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();

      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = __('adminstaticword.Teacher');
      $this->data['route_list'] = route('development_mode.viewLogdata', ['type' => 'teacher_api', 'id' => $this->data['row']->api_import_header_id]);      
      $this->data['is_student'] = false;
      //$this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['required_role'] = false;
      // dd($this->data['program'], $this->data['term'], $this->data['semesters'], $this->data['sections']);
      return view(theme_admin.'.api_import.form_teacher',$this->data);
      //return view('admin.user.edit',$this->data);
    }
  }

  public function editStaff(Request $request ,$id )
  {
    if($request->isMethod('post')) {
      // dd($request->all());
      $user = APIImportDetails::where('api_import_details_id', $id)->first();
      DB::beginTransaction();
      try {
        $input = $request->all();
        $insertData['c1'] = $request->c1; // F name
        $insertData['c2'] = $request->c2; // M name
        $insertData['c3'] = $request->c3; // L name
        $insertData['c4'] = $request->c4; // Email
        $insertData['c6'] = $request->c6; // Mobile
        $insertData['c7'] = Carbon::createFromFormat('d-m-Y',$request->c7)->format('Y-m-d'); 
        //$insertData['c8'] = $request->c8; // Identification Number / Roll No
        $insertData['c10'] = $request->c10; // Gender
        
     
        $insertData['updated_at'] = date('Y-m-d H:i:s');

        //dd($insertData);

        $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

        if($isUpdate)
        {
          DB::commit();          
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Student')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1.' '.$request->c3]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)'); // SP is not working 

          $import_header_data = APIImportHeader::where('api_import_header_id',$user->api_import_header_id)->first();
          $slug = $import_header_data->module_name;
         // $rand_number_is_unique = Str::uuid()->toString();
          //$update_id = BulkImportDetailsModel::where('api_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
          
          //$is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
          //$relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);
          


          return redirect()->route('development_mode.viewLogdata', ['staff_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $client_id = Auth::User()->client_id;

     

      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)
      ->first();
      
     //dd($this->data['term']);

      


      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();

      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = __('adminstaticword.Staff');
      $this->data['route_list'] = route('development_mode.viewLogdata', ['type' => 'staff_api', 'id' => $this->data['row']->api_import_header_id]);      
      $this->data['is_student'] = false;
      //$this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['required_role'] = false;
      // dd($this->data['program'], $this->data['term'], $this->data['semesters'], $this->data['sections']);
      return view(theme_admin.'.api_import.form_staff',$this->data);
      //return view('admin.user.edit',$this->data);
    }
  }

  public function editProgram(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'programName' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['programName'],
          'c3'                  => $value['programCode'],
          'c4'                  => $value['departmentErpId'],
          'c5'                  => $value['degreeErpId'],
          'c6'                  => $value['levelOfStudyErpId'],
          'c7'                  => $value['semesterDurationErpId'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Program')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Program')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['program_api', $user->api_import_header_id]);
        }
        else
        {
          Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
          DB::rollback();
          return back()->withInput();
        }

      }
      catch(Exception $e) {
        // dd($e);
        DB::rollback(); 
        return back();
      }
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)
        ->first();
      //dd($this->data['row']);
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['department'] = AcademicStructModel::where('academic_type_id', 2)->where('client_id', Auth::user()->client_id)->whereNotNull('erp_id')->get();
      $this->data['degreeType'] = DegreeTypeModel::where('client_id',Auth::User()->client_id)->whereNotNull('erp_id')->get();
      $this->data['award'] = AwardModel::where('client_id',Auth::User()->client_id)->whereNotNull('erp_id')->get();
      $this->data['duration'] = ProgramModel::where('client_id',Auth::User()->client_id)->whereNotNull('erp_id')->get();
      $this->data['title'] = 'Update Program';
      $this->data['parent_title'] = __('adminstaticword.Program');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_program',$this->data);
    }
  }

  public function editCourseMaster(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'courseName' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['courseName'],
          'c3'                  => $value['courseCode'],
          'c4'                  => $value['courseCredit'],
          'c5'                  => $value['isElectiveCourse'],
          'c6'                  => $value['courseTypeErpId'],
          'c7'                  => $value['departmentErpId'],
          'c8'                 => $value['levelOfStudyErpId'],
          'c9'                 => $value['L'],
          'c10'                 => $value['T'],
          'c11'                 => $value['P'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.course_master')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.course_master')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['course_master_api', $user->api_import_header_id]);
        }
        else
        {
          Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
          DB::rollback();
          return back()->withInput();
        }

      }
      catch(Exception $e) {
        // dd($e);
        DB::rollback(); 
        return back();
      }
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)
        ->first();
      //dd($this->data['row']);
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['accounts'] = AcademicStructModel::where('client_id', Auth::user()->client_id)->whereNotNull('erp_id')->get();
      $this->data['department'] = AcademicStructModel::where('academic_type_id', 2)->where('client_id', Auth::user()->client_id)->whereNotNull('erp_id')->get();
      $this->data['award'] = AwardModel::where('client_id',Auth::User()->client_id)->whereNotNull('erp_id')->get();
      $this->data['courseType'] = CourseTypeModel::where('client_id',Auth::User()->client_id)->whereNotNull('erp_id')->get();
      $this->data['courseTemplate'] = CourseTemplateHeaderModel::where('client_id',Auth::User()->client_id)->whereNotNull('erp_id')->get();
      $this->data['title'] = 'Update Course Master';
      $this->data['parent_title'] = __('adminstaticword.course_master');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_course_master',$this->data);
    }
  }

  public function editUpcs(Request $request ,$id )
  {
    if($request->isMethod('post')) {
      // dd($request->all());
      $user = APIImportDetails::where('api_import_details_id', $id)->first();
      DB::beginTransaction();
      try {
        $input = $request->all();
        $insertData['c1'] = $request->c1;
        $insertData['c2'] = $request->c2; //"ERP-1354";
        $insertData['c3'] = $request->c3;

     
        $insertData['updated_at'] = date('Y-m-d H:i:s');

        //dd($insertData);

        $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

        if($isUpdate)
        {
          DB::commit();          
          Session::flash('success',trans('flash.Updated',['module'=> 'Univesity program course student']));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=> "Univesity program course student"]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)'); // SP is not working 

          $import_header_data = APIImportHeader::where('api_import_header_id',$user->api_import_header_id)->first();
          $slug = $import_header_data->module_name;

          return redirect()->route('development_mode.viewLogdata', ['course_program_semester_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $client_id = Auth::User()->client_id;

      /*Select Program*/
      $this->data['program'] = UniversityProgramModel::from('adm_mst_university_program as t1')
        ->select('t1.erp_id', 't1.name')
        ->where('t1.client_id',$client_id)
       // ->where('t1.program_id',$program_id)
        ->get();


      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)
      ->first();
      
     //dd($this->data['term']);

      $this->data['semesters'] = ProgramModel::getClientProgram();
      $this->data['sections'] = SectionModel::getClientSection();
      $this->data['courses'] = Course::from('adm_mst_courses as t1')->select('t1.erp_id', 't1.name')->where('t1.client_id',$client_id)->get();

      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();

      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = 'Univesity program course student';
      $this->data['route_list'] = route('development_mode.viewLogdata', ['type' => 'student_api', 'id' => $this->data['row']->api_import_header_id]);      
      $this->data['is_student'] = false;
      //$this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['required_role'] = false;
      // dd($this->data['program'], $this->data['term'], $this->data['semesters'], $this->data['sections']);
      return view(theme_admin.'.api_import.form_upcs',$this->data);
      //return view('admin.user.edit',$this->data);
    }
  }

  public function editCourseSectionTeacherMapping(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id', $id)->first();

    if($request->isMethod('post')) {
      // DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['UserEmail'],
          'c2'                  => $value['courseErpId'],
          'c3'                  => $value['sectionErpId'],
        ];

        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();          
          Session::flash('success',trans('flash.Updated',['module'=> 'Course section teacher mapping']));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=> "Course section teacher mapping"]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['course_section_teacher_mapping_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $client_id = Auth::User()->client_id;
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['sections'] = SectionModel::getClientSection();
      $this->data['courses'] = Course::from('adm_mst_courses as t1')->select('t1.erp_id', 't1.name')->where('t1.client_id',$client_id)->get();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = 'Course section teacher mapping';
      $this->data['route_list'] = route('development_mode.viewLogdata', ['type' => 'course_section_teacher_mapping_api', 'id' => $this->data['row']->api_import_header_id]);      
      return view(theme_admin.'.api_import.form_course_section_teacher_mapping',$this->data);
    }
  }

  public function editCourseSectionStudentMapping(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'courseErpId'  =>'required',
        'sectionErpId' => 'required',
        'studentId'    => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['courseErpId'],
          'c2'                  => $value['sectionErpId'],
          'c4'                  => $value['studentId'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=> 'Course section student mapping']));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=> 'Course section student mapping']));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['course_section_student_mapping_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $client_id = Auth::User()->client_id;
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['sections'] = SectionModel::getClientSection();
      $this->data['courses'] = Course::from('adm_mst_courses as t1')->select('t1.erp_id', 't1.name')->where('t1.client_id',$client_id)->get();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = 'Course section student mapping';
      $this->data['route_list'] = route('development_mode.viewLogdata', ['type' => 'course_section_student_mapping_api', 'id' => $this->data['row']->api_import_header_id]);      
      return view(theme_admin.'.api_import.form_course_section_student_mapping',$this->data);
    }
  }

  public function editHoliday(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'erpId'=>'required',
        'holidayName' => 'required',
        'startsOn' => 'required',
        'endsOn' => 'required',
        'holidayTypeErpId'=>'required'
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['holidayName'],
          'c3'                  => $value['startsOn'],
          'c4'                  => $value['endsOn'],
          'c5'                  => $value['holidayTypeErpId'],
          'updated_by'          => Auth::User()->id,
        ];
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id',$id)->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Holiday')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Holiday')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['holiday_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::where('api_import_details_id',$id)->first();
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['holiday_type'] = HoliDay::where('client_id', Auth::user()->client_id)->whereNotNull('erp_id')->get();
      $this->data['title'] = 'Update Holiday';
      $this->data['parent_title'] = __('adminstaticword.Holiday');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_holiday',$this->data);
    }
  }

  public function editStudentAcademicInfo(Request $request ,$id )
  {
    $user = APIImportDetails::where('api_import_details_id',$id)->first();
    if($request->isMethod('post')) {
      /*Validation*/
      $data = [
        'termErpId'=>'required',
        'courseErpId' => 'required',
        'teacherEmail'=>'required',
        'class_mode' => 'required',
        'startDate'=>'required',
        'endDate'=>'required',
        'startTime'=>'required',
        'duration'=>'required'
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      //DB::beginTransaction();
      try {
        $value = $request->all();
        $import_details = [
          'api_import_header_id'=> $user->api_import_header_id,
          'c1'                  => $value['termErpId'],
          'c2'                  => $value['courseErpId'],
          'c3'                  => $value['teacherEmail'],
          'c4'                  => $value['startDate'],
          'c5'                  => $value['endDate'],
          'c6'                  => $value['startTime'],
          'c7'                  => $value['duration'],
          'c8'                  => NULL,
          'c9'                  => NULL,
          'c10'                 => $value['class_mode'] ? $value['class_mode'] : 'off',
          'c11'                 => $value['online_platform'],
          'c12'                 => $value['class_joining_link'],
          'c13'                 => $value['venueErpId'],
          'c14'                 => $request->input('sun') == 'y' ? 'sun' : NULL,
          'c15'                 => $request->input('mon') == 'y' ? 'mon' : NULL,
          'c16'                 => $request->input('tue') == 'y' ? 'tue' : NULL,
          'c17'                 => $request->input('wed') == 'y' ? 'wed' : NULL,
          'c18'                 => $request->input('thu') == 'y' ? 'thu' : NULL,
          'c19'                 => $request->input('fri') == 'y' ? 'fri' : NULL,
          'c20'                 => $request->input('sat') == 'y' ? 'sat' : NULL,
          'updated_by'          => Auth::User()->id,
        ];

        $sectionErpIdStart = 0;
        for($i=21; $i<=46;$i++)
        {
          $import_details['c'.$i] = (isset($value['sectionErpId'][$sectionErpIdStart]) && $value['sectionErpId'][$sectionErpIdStart] ? $value['sectionErpId'][$sectionErpIdStart] : NULL);
          $sectionErpIdStart++;
        }
      
        $import_details['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = APIImportDetails::where('api_import_details_id', $id)
          ->update($import_details);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Routine')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Routine')]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['routine_api', $user->api_import_header_id]);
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
    } 
    else 
    {
      $this->data['row'] = APIImportDetails::from('adm_tran_api_import_details as aid')
                                            ->where('aid.api_import_details_id',$id)->first(['aid.*']);
      //dd($this->data['row']);
      $this->data['breadcrumbs'] = APIImportHeader::where('api_import_header_id',$this->data['row']->api_import_header_id)->first();
      $this->data['programs'] = UniversityProgramModel::getClientProgram();
      //dd($this->data['programs']->toArray());
      $this->data['semesters'] = ProgramModel::getClientProgram();
      $this->data['term_list'] = Terms::getClientTerms();
      $this->data['sections'] = SectionModel::getClientSection();
      $this->data['users'] = User::getTeacher(Auth::User()->client_id);
      $this->data['title'] = 'Update Routine';
      $this->data['parent_title'] = __('adminstaticword.Routine');
      $this->data['route_list'] = route('development_mode.api_import');
      return view(theme_admin.'.api_import.form_student_academic_information',$this->data);
    }
  }

  
}
