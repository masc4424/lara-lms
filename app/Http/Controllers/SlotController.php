<?php

namespace App\Http\Controllers;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use DataTables;
use App\Setting;

use App\common\Utils;
use App\User;
use Carbon\Carbon;

use App\ExaminationModel;
use App\ExaminationConfigurationModel;
use App\ExaminationConfigurationDetailsModel;
use App\AssignExamStudentModel;
use App\AssignExamTeacherModel;
use App\AssignExamTeacherStudentModel;
use App\ExaminationQuestionModel;
use App\ExaminationResultDetailsModel;
use App\LibraryModel;
use App\ExaminationNameModel;
use App\SectionModel;
use App\OfflineQuestionLebel;
use App\OfflineQuestionSerial;
use App\Terms;
use App\ProgramModel;
use App\UniversityProgramModel;
use App\RemarkSearchKeyModel;
use App\Models\ExamScheduleModel;
use App\Models\ExamScheduleDetailsModel;
use App\ClientRoleModel;
use App\RoleModel;
use App\AcademicStructModel;
use App\StudentExaminationModel;
use App\ProctoringActionValueModel;
use App\ProctoringResponseValueModel;
use App\CommonModel;


class SlotController extends Controller
{
	public function index(Request $request)
  {
    if($request->ajax()) {
      try {
        $slots = collect([
          [
            'slot_name' => 'Slot1',
            'start_time' => '12:00 PM',
            'end_time' => '12:00 PM',
            'invigilators' => 0,
            'date' => '23-Sep-2023',
          ],
          [
            'slot_name' => 'Slot1',
            'start_time' => '12:00 PM',
            'end_time' => '12:00 PM',
            'invigilators' => 2,
            'date' => '23-Sep-2023',
          ],
          [
            'slot_name' => 'Slot1',
            'start_time' => '12:00 PM',
            'end_time' => '12:00 PM',
            'invigilators' => 2,
            'date' => '23-Sep-2023',
          ],
        ]);

        return DataTables::of($slots)
          ->addIndexColumn()
          ->addColumn('slot_name', function($row) {
              return $row['slot_name'];
          })
          ->addColumn('start_time', function($row) {
              return $row['start_time'] ? $row['start_time'].'<br>on '.$row['date'] : 'NA';
          })
          ->addColumn('end_time', function($row) {
              return $row['end_time'] ? $row['end_time'].'<br>on '.$row['date'] : 'NA';
          })
          ->addColumn('invigilators', function($row) {
              if ($row['invigilators'] == 0) {
                return '<a href="'.route('slot.assignTeacherSlot', ['id' => 205]).'" class="btn btn-sm btn-primary">Assign</a>';
              }
              return $row['invigilators'].' Assigned';
          })
          ->addColumn('action', function($row) {
              return '<div class="d-inline-block">
                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="text-primary ti ti-dots-vertical"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end m-0">
                      <a href="javascript:void(0);" class="dropdown-item">Action 1</a>
                      <div class="dropdown-divider"></div>
                      <a href="javascript:void(0);" class="dropdown-item">Action 2</a>
                  </div>
              </div>';
          })
          ->rawColumns(['start_time', 'end_time', 'invigilators', 'action'])
          ->make(true);

      } catch (\Exception $e) {
            return null;
        }
    }

    return view(theme_admin.'.slot.index');
  }

  public function create(Request $request)
	{
		if($request->isMethod('post')) {
			$rule  =  array(
				'term_name' => 'required',
				//'academic_group_id' => 'required',
				'academic_struct_id' => 'required',
				'start_date' => 'required',
				'end_date' => 'required',
				'semester_type_id'=>'required'
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
				DB::beginTransaction();
				try {
					
					DB::commit();

					
					return \Response::json(['status' => 'true', 'redirect_url' => route('terms.createTermActiveCourse',$insertId), 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Term')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->term_name])]);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
		} else {
			$formHtml = view(theme_admin.'.slot.form')->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('slot.create')]);
		}
	}

  public function assignTeacherExam(Request $request,$examination_id)
  {
    $this->data['per_info'] = ExaminationModel::getInfo($examination_id);
    $this->data['count_student'] = AssignExamStudentModel::where('examination_id',$examination_id)->count();
    $this->data['teacher_info'] = AssignExamTeacherModel::getExamTeacherStudentCount($examination_id);
    if($request->isMethod('post')) {

      //dd($request->input());

        if($request->input('submit') == 'delete')
        {
          $validator = Validator::make($request->all(), [
      
          'assign_exam_student_id'=>'required'
        ]);
        }
        else
        {
          $validator = Validator::make($request->all(), [
          
          'teacher_id' => 'required',
          
        ]);

        }

        if ($validator->fails()) {

         // dd(113123);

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

        //dd(9999999);
     
        try {


          $saveData = array();
          $insertId = 0;
          $is_delete = 0;
          $is_insert = 0;

        
          $teacher_array = $request->input('teacher_id');
          $role_id = $request->input('role_id');
          $assign_exam_student_id_array = $request->input('assign_exam_student_id');
          DB::beginTransaction();
          $saveData = array();
        

          if($request->input('submit') == 'delete')
          {

              foreach ($assign_exam_student_id_array as $key => $value) {

              $deleteData = [
              'examination_id'=>$examination_id,
              
              'assign_exam_student_id'=>$value,
              
              ];
              $is_delete = AssignExamStudentModel::where($deleteData)->delete();  
              ActivityLog::create_activity_log('delete', 'Assign Exam Student', $value);         
            }

          }
        else
        {

          foreach ($teacher_array as $key => $value) {

            /*$getAuthStructureByCourse = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_configuration_details as esd', 'esd.examination_configuration_id', 'ec.examination_configuration_id')
            ->leftjoin('courses','courses.id','esd.course_id')
            ->where('adm_tran_examination.examination_id',$examination_id)
            ->first('courses.academic_struct_id','courses.academic_group_id');*/

            //dd($getAuthStructureByCourse);
            //$param['academic_struct_id'] = $getAuthStructureByCourse->academic_struct_id;
            //$param['academic_group_id'] = $getAuthStructureByCourse->academic_group_id;
            $param['role_id'] = $role_id;
            $param['user_id'] = $value;
            //$checkUserRoleOrAssign = RoleModel::checkUserRoleOrAssign($param);

            $saveData[] = [
            'examination_id'=>$examination_id,
            
            'teacher_id'=>$value,
            'role_id'=>$role_id,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
            ];

          }

          //dd($saveData);
          
          if(!empty($saveData))
          {
            $insertId = AssignExamTeacherModel::insert($saveData);
            ActivityLog::create_activity_log('create', 'Assign Exam Teacher', $insertId);         
          }
        }

        if($insertId||$is_delete)
        {

        	$is_update = ExaminationModel::where('adm_tran_examination.examination_id',$examination_id)->update(['examination_step_complete'=>'on']);
          ActivityLog::create_activity_log('update', 'Exam', $examination_id);         
         
          DB::commit();

          if($request->ajax())
          {
          return true;
          }
          else
          {//dd('123');
         // Session::flash('success',trans('flash.AddedSuccessfully'));
          //return redirect(Route('exam_setup',$examination_id));


          Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.User')]));
          Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>__('adminstaticword.User')]));


          return redirect()->back();
          }
        }
     
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          //return redirect(Route('exam_setup.assignTeacherExam',$examination_id));
          return redirect()->back();
        }

      }
      catch(\Throwable  $e){ 
        //dd($e);
        DB::rollback(); 

        Session::flash('error',trans('flash.AddErorr'));
        //return redirect(Route('exam_setup.assignTeacherExam',$examination_id));
        return redirect()->back();
      }
    }

   
    
    $this->data['dt_ajax_url'] = route('exam_setup.getSssignTeacherExamAjax',$examination_id);
    $this->data['dt_ajax_url_new'] = route('exam_setup.newSssignTeacherExamAjax',$examination_id);
    $this->data['accounts'] = AcademicStructModel::get_structures(Auth::user()->client_id);
    $this->data['role_list'] = ClientRoleModel::getCLientRole();
    $this->data['is_new'] = AssignExamTeacherModel::where('examination_id',$examination_id)->count() ? 'assing' : 'new';
    
    return view(theme_admin.'.slot.assign_teacher_exam',$this->data);
  }

  public function getAssignmentRow(Request $request)
  {
    $this->data['teacher_info'] = User::get();
    $html = view(theme_admin.'.slot.slot_row', $this->data)->render();
    return response()->json(['html' => $html]);
  }

}