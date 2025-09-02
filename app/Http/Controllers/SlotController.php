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

use App\Models\ExamSlotModel;
use App\Models\ExamSlotInvigilatorModel;
use App\Models\ExamSlotInvigilatorStudentModel;

use App\Models\ActivityLog;

class SlotController extends Controller
{
  public function index(Request $request)
  {
      if($request->ajax()) {
          try {
              $query = ExamSlotModel::where('adm_tran_exam_slot.client_id', '=', Auth::User()->client_id)->orderBy('exam_slot_id','DESC');
              
              // Apply filter based on request parameter
              if ($request->has('filter')) {
                  $filter = $request->get('filter');
                  $today = now()->format('Y-m-d');
                  $now = now();
                  
                  switch ($filter) {
                      case 'today':
                          // Show slots that are active today (started before/on today and end after/on today)
                          $query->where(function($q) use ($today) {
                              $q->whereDate('exam_start_at', '<=', $today)
                                ->whereDate('exam_end_at', '>=', $today);
                          });
                          break;
                      
                      case 'upcoming':
                          // Show slots that start in the future
                          $query->whereDate('exam_start_at', '>', $today);
                          break;
                      
                      case 'completed':
                          // Show slots that have completely ended
                          $query->whereDate('exam_end_at', '<', $today);
                          break;
                      
                      default:
                          // If no valid filter, default to today
                          $query->where(function($q) use ($today) {
                              $q->whereDate('exam_start_at', '<=', $today)
                                ->whereDate('exam_end_at', '>=', $today);
                          });
                          break;
                  }
              } else {
                  // Default to today if no filter specified
                  $query->where(function($q) use ($today) {
                      $q->whereDate('exam_start_at', '<=', $today)
                        ->whereDate('exam_end_at', '>=', $today);
                  });
              }
              
              $slots = $query->get();

              return DataTables::of($slots)
                  ->addIndexColumn()
                  ->addColumn('name', function($row) {
                      return $row['name'];
                  })
                  ->addColumn('exam_start_at', function($row) {
                      $btn = '';
                      if ($row->exam_start_at) {
                          $btn = '<div class="fw-bold">' . date("h:i A", strtotime($row->exam_start_at)) . '</div>
                                  <div class="text-muted">on ' . date("d-M-Y", strtotime($row->exam_start_at)) . '</div>';
                      }
                      return $btn;
                  })
                  ->addColumn('exam_end_at', function($row) {
                      $btn = '';
                      if ($row->exam_end_at) {
                          $btn = '<div class="fw-bold">' . date("h:i A", strtotime($row->exam_end_at)) . '</div>
                                  <div class="text-muted">on ' . date("d-M-Y", strtotime($row->exam_end_at)) . '</div>';
                      }
                      return $btn;
                  })
                  ->addColumn('invigilators', function($row) {
                      $invigilatorCount = ExamSlotInvigilatorModel::where('exam_slot_id', $row->exam_slot_id)->count();
                      $assignUrl = route('slot.assignTeacherSlot', ['id' => $row->exam_slot_id, 'type' => 'new']);
                      if ($invigilatorCount == 0) {
                          return '<a href="'.$assignUrl.'" class="btn btn-sm btn-primary">Assign</a>';
                      }
                      return '<a href="'.$assignUrl.'">'.$invigilatorCount.' Assigned</a>';
                  })
                  ->addColumn('action', function($row) {
                      $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                              <i class="text-primary ti ti-dots-vertical"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end m-0">';

                      $btn .= '<a href="javascript:void(0);" class="dropdown-item item-edit form-open" data-action="'.route("slot.update", $row->exam_slot_id).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.slot').'">
                                  <i class="ti ti-pencil text-primary"></i> '.__('adminstaticword.Edit').'
                              </a>';

                      $btn .= '<div class="dropdown-divider"></div>
                              <form class="form-delete" id="form_delete_'.$row->exam_slot_id.'" data-title="'.$row->name.'" action="'.route("slot.delete", $row->exam_slot_id).'" method="post">
                                  '.csrf_field().'
                                  <button type="submit" class="dropdown-item text-danger">'.__('adminstaticword.Delete').'</button>
                              </form>';

                      $btn .= '</div></div>';

                      return $btn;
                  })
                  ->rawColumns(['exam_start_at', 'exam_end_at', 'invigilators', 'action'])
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
				'name' => 'required',
				'instruction_page_duration' => 'required',
        'ans_sheet_upload_duration'=>'required',
				'exam_start_at' => 'required',
				'exam_end_at' => 'required'
			);
			$validator = Validator::make($request->all(),$rule);

      if (!$validator->fails()) { 
        $publishDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('exam_start_at'));
        $endDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('exam_end_at'));

        $validator->after(function ($validator) use ($publishDate, $endDate) {
          if ($endDate < $publishDate) {
            $validator->errors()->add('exam_end_at', 'Slot end date cannot be before the Slot start date.');
          }
          if ($publishDate->toDateTimeString() === $endDate->toDateTimeString()) {
            $validator->errors()->add('exam_end_at', 'Slot start date and Slot end date cannot have the same time.');
          }
        });
      }

			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
				DB::beginTransaction();
				try {
          $input = array(
						'name'        		            => $request->name,
						'instruction_page_duration'   => $request->instruction_page_duration,
						'ans_sheet_upload_duration' 	=> $request->ans_sheet_upload_duration,
						'exam_start_at' 					    => Carbon::parse($request->exam_start_at),
						'exam_end_at' 						    => Carbon::parse($request->exam_end_at),
						'client_id'						        => Auth::User()->client_id,
						'created_by'					        => Auth::User()->id,
					);
					$insertId = ExamSlotModel::insertGetId($input);
          ActivityLog::create_activity_log('create', 'Exam Slot', $insertId);
					
					DB::commit();
					return \Response::json(['status' => 'true', 'redirect_url' => route('slot',$insertId), 'success'=> trans('flash.Added',['module'=>__('adminstaticword.slot')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->name])]);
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

  public function update(Request $request, $id)
  {
    if ($request->isMethod('post')) {
      $rule = array(
        'name' => 'required',
        'instruction_page_duration' => 'required',
        'ans_sheet_upload_duration' => 'required',
        'exam_start_at' => 'required',
        'exam_end_at' => 'required'
      );

      $validator = Validator::make($request->all(), $rule);

      if (!$validator->fails()) { 
        $publishDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('exam_start_at'));
        $endDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('exam_end_at'));

        $validator->after(function ($validator) use ($publishDate, $endDate) {
          if ($endDate < $publishDate) {
            $validator->errors()->add('exam_end_at', 'Slot end date cannot be before the Slot start date.');
          }
          if ($publishDate->toDateTimeString() === $endDate->toDateTimeString()) {
            $validator->errors()->add('exam_end_at', 'Slot start date and Slot end date cannot have the same time.');
          }
        });
      }
      
      if ($validator->fails()) {
        return \Response::json(['errors' => $validator->errors()]);
      } else {
          DB::beginTransaction();

          try {
            $data = ExamSlotModel::findOrFail($id);

            $exam_start_at = Carbon::parse($request->exam_start_at);
            $exam_end_at = Carbon::parse($request->exam_end_at);

            $input = array(
              'name' => $request->name,
              'instruction_page_duration' => $request->instruction_page_duration,
              'ans_sheet_upload_duration' => $request->ans_sheet_upload_duration,
              'exam_start_at' => $exam_start_at,
              'exam_end_at' => $exam_end_at,
              'updated_by' => Auth::user()->id,
            );

            $data->update($input);

            $examinationIds = DB::table('adm_tran_examination')->where('exam_slot_id', $id)->pluck('examination_id');

            if ($examinationIds->isNotEmpty()) {
              DB::table('adm_tran_examination_lesson_plan_schedule')
                  ->whereIn('examination_id', $examinationIds)
                  ->update([
                      'max_instruction_page_time' => $request->instruction_page_duration,
                      'max_answer_sheet_upload_time' => $request->ans_sheet_upload_duration,
                      'start_time' => $exam_start_at,
                      'end_time' => $exam_end_at,
                  ]);
            }

            ActivityLog::create_activity_log('update', 'Exam Slot', $id);
            DB::commit();

            return \Response::json([
              'status' => 'true',
              'success' => trans('flash.Updated', ['module' => __('adminstaticword.slot')]),
              'success_details' => trans('flash.UpdatedSuccessfully', ['title' => $data->name])
            ]);
          } catch (\Exception $e) {
              DB::rollback();
              return back()->with('error', 'Something went wrong.');
          }
      }
    } else {
        $this->data['row'] = ExamSlotModel::findOrFail($id);
        $formHtml = view(theme_admin . '.slot.form', $this->data)->render();
        return \Response::json(['html' => $formHtml, 'action' => route('slot.update', $id)]);
    }
  }

  public function delete(Request $request, $id)
  {
    if ($request->ajax()) {
      DB::beginTransaction();
      try {

        // Get all examination IDs linked to the exam slot
        $examinations = DB::table('adm_tran_examination')->where('exam_slot_id', $id)->pluck('examination_id');

        // Delete from lesson plan schedules
        DB::table('adm_tran_examination_lesson_plan_schedule')->whereIn('examination_id', $examinations)->delete();
        
        // Set exam_slot_id to null in examination
        DB::table('adm_tran_examination')->where('exam_slot_id', $id)->update(['exam_slot_id' => null]);

        // Find out invigilator related to the exam slot
        $invigilatorIds = DB::table('adm_tran_exam_slot_invigilator')->where('exam_slot_id', $id)->pluck('exam_slot_invigilator_id');

        // Delete related invigilator-student mappings
        DB::table('adm_tran_exam_slot_invigilator_student')->whereIn('exam_slot_invigilator_id', $invigilatorIds)->delete();

        // Delete from adm_tran_exam_slot_invigilator
        DB::table('adm_tran_exam_slot_invigilator')->where('exam_slot_id', $id)->delete();

        // Delete from exam slot
        $data = ExamSlotModel::findOrFail($id);
        $old_data = clone $data;
        $data->delete();
        ActivityLog::create_activity_log('delete', 'Exam Slot', $id);

        DB::commit();

        return \Response::json([
          'status' => 'true',
          'success' => trans('flash.Deleted', ['module' => __('adminstaticword.slot')]),
          'success_details' => trans('flash.DeletedSuccessfully', ['title' => $old_data->name])
        ]);
      } catch (\Exception $e) {
          DB::rollback();
          // dd($e);
          return \Response::json(['status' => 'false', 'error' => 'Something went wrong.'], 500);
      }
    }
  }


  public function assignTeacherExam(Request $request,$exam_slot_id)
  {
    // dd(4);
    $this->data['per_info'] = ExamSlotModel::getInfo($exam_slot_id);
    // dd($this->data['per_info']);
    // $this->data['count_student'] = AssignExamStudentModel::where('examination_id',$examination_id)->count();
    $this->data['teacher_info'] = ExamSlotInvigilatorModel::getExamTeacherStudentCount($exam_slot_id);
    if($request->isMethod('post')) {

      // dd($request->input());

        if($request->input('submit') == 'delete')
        {
          $validator = Validator::make($request->all(), [
      
          'assign_exam_student_id'=>'required'
        ]);
        }
        else
        {
          $validator = Validator::make($request->all(), [
          
          'user_id' => 'required',
          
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

        
          $teacher_array = $request->input('user_id');
          $role_id = $request->input('role_id');
          $assign_exam_student_id_array = $request->input('assign_exam_student_id');
          DB::beginTransaction();
          $saveData = array();
        

          if($request->input('submit') == 'delete')
          {

              // foreach ($assign_exam_student_id_array as $key => $value) {

              // $deleteData = [
              // 'examination_id'=>$examination_id,
              
              // 'assign_exam_student_id'=>$value,
              
              // ];
              // $is_delete = AssignExamStudentModel::where($deleteData)->delete();  
              // ActivityLog::create_activity_log('delete', 'Assign Exam Student', $value);         
            // }

          }
        else
        {

          foreach ($teacher_array as $key => $value) {
            $param['role_id'] = $role_id;
            $param['user_id'] = $value;
            $saveData[] = [
            'exam_slot_id' => $exam_slot_id,
            'user_id'      => $value,
            'client_id'    =>Auth::User()->client_id,
            'created_by'   =>Auth::User()->id
            ];

          }

          //dd($saveData);
          
          if(!empty($saveData))
          {
            $insertId = ExamSlotInvigilatorModel::insert($saveData);

            ActivityLog::create_activity_log('create', 'Assign Exam Slot Invigilator', $insertId);
            
            ExaminationModel::assignStudentsToInvigilatorsByExamSlot($exam_slot_id);
          }
        }

        if($insertId||$is_delete)
        {

        	// $is_update = ExaminationModel::where('adm_tran_examination.examination_id',$examination_id)->update(['examination_step_complete'=>'on']);
          // ActivityLog::create_activity_log('update', 'Exam', $examination_id);         
         
          DB::commit();

          if($request->ajax())
          {
          return true;
          }
          else
          {
            Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.User')]));
            Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>__('adminstaticword.User')]));
            return redirect()->back();
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect()->back();
        }

      }
      catch(\Throwable  $e){ 
        dd($e);
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect()->back();
      }
    }

   
    
    $this->data['dt_ajax_url'] = route('slot.getSssignTeacherExamAjax',$exam_slot_id);
    $this->data['dt_ajax_url_new'] = route('slot.newSssignTeacherExamAjax',$exam_slot_id);
    $this->data['accounts'] = AcademicStructModel::get_structures(Auth::user()->client_id);
    $this->data['role_list'] = ClientRoleModel::getCLientRole();
    // $this->data['is_new'] = ExamSlotInvigilatorModel::where('exam_slot_id',$exam_slot_id)->count() ? 'new' : 'assing';

    $type = $request->query('type');

    if ($type === 'assigned') {
      $this->data['is_new'] = 'assing';
    } else {
      $this->data['is_new'] = 'new';
    }

    
    return view(theme_admin.'.slot.assign_teacher_exam',$this->data);
  }

  public function newSssignTeacherExamAjax(Request $request,$exam_slot_id)
  {
    // dd(123);
   	if($request->ajax()) {
      $questions = new User;

      $questions = $questions->leftJoin('adm_tran_exam_slot_invigilator as esi',function($join) use($exam_slot_id){
        $join->on('esi.user_id','users.id')->where('esi.exam_slot_id',$exam_slot_id);
      });

      $questions = $questions->where('users.client_id',Auth::User()->client_id);
      $questions = $questions->where('users.user_type','!=','s');
      $questions = $questions->whereNull('esi.user_id');

      if($request->input('account_id'))
      {
        $questions = $questions->where('users.academic_struct_id',$request->input('account_id'));
      }

      if($request->input('role_id'))
      {
        $questions = $questions->where('users.role',$request->input('role_id'));
      }

      $programs = $questions->selectRaw("users.id as user_id,concat(users.fname,' ',if(users.mname,users.mname,' '),' ',users.lname) as name,users.email")->get();
      
			return DataTables::of($programs)
			  ->addIndexColumn()
			  ->addColumn('checkbox', function($row){
            $btn = '<input type="checkbox" class="form-check-input all_select" name="user_id[]" value="'.$row->user_id.'">';
            return $btn;
			    })
			  ->addColumn('action', function($row){
			      $btn = '<div class="d-inline-block">
			                <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
			              </div>';
			      
			      return $btn;
			  })
			  ->rawColumns(['action','checkbox'])
			  ->make(true);
     	return response()->json($records);
    }
  }

  public function getSssignTeacherExamAjax(Request $request, $examination_id)
  {

    dd(3);
    if($request->ajax()) {

      $column_list = [
        "1" => 'adm_tran_examination.examination_id',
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

      $questions = new ExaminationModel;

      // $questions = $questions->leftJoin('adm_tran_assign_exam_teacher as aet','aet.examination_id','adm_tran_examination.examination_id');

      $questions = $questions->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id');
      $questions = $questions->join('adm_tran_batch_allowed_courses as bac','bac.course_id','ec.course_id');
      $questions = $questions->join('adm_tran_batch_allowed_users as bau','bau.batch_id','bac.batch_id');

      $questions = $questions->Join('users as u','u.id','bau.user_id','bac.batch_id');


      $questions = $questions->leftJoin('adm_tran_assign_exam_student as aes',function($join) use($examination_id){
        $join->on('aes.student_id','bau.user_id')->where('aes.examination_id',$examination_id);
      });
      

      $questions = $questions->where('adm_tran_examination.examination_id',$examination_id);
      $questions = $questions->where('u.role',2);
      $questions = $questions->whereNull('aes.assign_exam_student_id');




      // $questions = $questions->Join('adm_mst_question_paper_master as qpm','qpm.question_paper_master_id','adm_tran_examination.question_paper_master_id');

      $questions = $questions->select('u.id','u.fname','u.lname','u.email','bac.batch_id');
      // $questions = $questions->selectRaw('count(DISTINCT aet.teacher_id) as total_teacher,count(DISTINCT aes.student_id) as total_student');

      //$questions = $questions->groupBy('adm_tran_examination.examination_id');


     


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

     
      $questions = $questions->orderBy($orderColumn, $order['dir'])
        ->limit($iDisplayLength)
        ->offset($iDisplayStart)
      
        ->get();

      $i = $iDisplayStart;
      $status_list = [
      'on' => ['color'=>'green','label'=>'Active'],
      'off' => ['color'=>'red','label'=>'Inactive'],
      ];
      $type_list=[
        'e'=>'Examination','q'=>'Quizzes','a'=>'Assignment',''=>''
      ];

      foreach ($questions as $key => $question) {

        $records["data"][] = [ 
      
          $key+1,
          $question->id,
          $question->fname.' '.$question->lname,
          //'<input type="checkbox" class="form-check-input">',
          $question->email,

          '<input type="hidden" name="batch['.$key.']" value="'.$question->batch_id.'"/><input type="checkbox" class="form-check-input all_select" name="student_id['.$key.']" value="'.$question->id .'">',
        ];
      }

      $records["draw"] = $sEcho;
      $records["recordsTotal"] = $iTotalRecords;
      $records["recordsFiltered"] = $iTotalRecords;

     // echo json_encode($records);

     return response()->json($records);
    }
  }

  public function assignExamTeacherStudent(Request $request, $examination_id)
  {
    if($request->isMethod('post')) 
    {
      $validator = Validator::make($request->all(), [
        'assigned_teacher_student' => 'required',
      ]);

      $assigned_teacher_student_array = $request->input('assigned_teacher_student');

      $total_assign_student = AssignExamStudentModel::where('examination_id',$examination_id)->count();
      $teacher_student_intrgrate = array_sum($assigned_teacher_student_array);

      $validator->after(function ($validator) use($total_assign_student,$teacher_student_intrgrate)
      {
        if($total_assign_student < $teacher_student_intrgrate)
        {
          $validator->errors()->add('student_count', 'Mismatch ! Your Integrate Student Not Matching on count of Assigned Student');   
        }
         
      });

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
      try{

          /*Delete previous Assign Student*/
          $AssignExamTeacherStudentDelete = AssignExamTeacherStudentModel::where('examination_id',$examination_id)->delete();
          ActivityLog::create_activity_log('delete', 'Assign Exam Teacher Student', '-100');         

          /*Retrive Assign Student*/
          $assign_student_list = AssignExamStudentModel::where('examination_id',$examination_id)->select('assign_exam_student_id')->get()->toArray();

          $assign_student_list_key = array_keys($assign_student_list);

          //dd($request->input());

          foreach ($assigned_teacher_student_array as $key => $value) {
            $value = $value ? $value : 0;
            
            for($i=0;$i<$value;$i++)
            {

              $current_key = reset($assign_student_list_key);
              $current_student_value = $assign_student_list[$current_key];
              $saveData[] = [
                'examination_id'=>$examination_id,
                'assign_exam_teacher__id'=>$key,
                'assign_exam_student_id'=>$current_student_value['assign_exam_student_id'],
                'client_id'=>Auth::User()->client_id,
                'created_by'=>Auth::User()->id,
              ];
            
              unset($assign_student_list[$current_key]);
              $assign_student_list_key = array_keys($assign_student_list);
            }
          }

          $isInsert = AssignExamTeacherStudentModel::insert($saveData);

          if($isInsert)
          {
            ActivityLog::create_activity_log('create', 'Assign Exam Teacher Student', '-100');         
            DB::commit();

            if($request->ajax())
            {
              return true;
            }
            else
            {
              //Session::flash('success',trans('flash.AddedSuccessfully'));

              Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Teacher')]));
              Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>__('adminstaticword.Teacher')]));

              return redirect(Route('exam_setup'));
            }
           
          }
          else
          {
            Session::flash('error',trans('flash.AddErorr'));
            return redirect(Route('exam_setup.assignTeacherExam',$examination_id));
          }
      }
      catch(\Throwable  $e){ 
        DB::rollback();
 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('exam_setup.assignTeacherExam',$examination_id));
      }

    }
    else
    {
      Session::flash('error',trans('flash.AddErorr'));
      return redirect(Route('exam_setup.assignTeacherExam',$examination_id));
    }
  }

  public function assignTeacherExamDetails(Request $request, $exam_slot_invigilator_id)
  {
    $this->data['primary_info'] = $primary_info = ExamSlotInvigilatorModel::where('exam_slot_invigilator_id', $exam_slot_invigilator_id)->first();
    $this->data['instruction_info'] = ExamSlotInvigilatorModel::getExamTeacherStudentCount($primary_info->exam_slot_id, $primary_info->exam_slot_invigilator_id);

    if ($request->isMethod('post')) {
      \Log::info('Submit value:', ['submit' => $request->input('submit')]);

      if ($request->input('submit') == 'delete') {
        $validator = Validator::make($request->all(), [
          'exam_slot_invigilator_student_id' => 'required',
        ]);
      } else {
          $validator = Validator::make($request->all(), [
            'assign_exam_student_id' => 'required',
          ]);
      }

      if ($validator->fails()) {
        if ($request->ajax()) {
          return response()->json([
            'error' => $validator->errors()->all()
          ]);
        } else {
            return redirect()->back()->withErrors($validator)->withInput();
        }
      }

      try {
        $saveData = array();
        $insertId = 0;
        $is_delete = 0;

        $exam_slot_invigilator_student_id_array = $request->input('exam_slot_invigilator_student_id');
        $assign_exam_student_id_array = $request->input('assign_exam_student_id');
        
        DB::beginTransaction();
        $saveData = array();

        if ($request->input('submit') == 'delete') {
          foreach ($exam_slot_invigilator_student_id_array as $key => $value) {
            $deleteData = [
              'exam_slot_invigilator_student_id'=>$value,
            ];
            $is_delete = ExamSlotInvigilatorStudentModel::where($deleteData)->delete();
            ActivityLog::create_activity_log('delete', 'Assign Exam Teacher Student', $value);         
          }
        } else {            
            foreach ($assign_exam_student_id_array as $key => $value) {
              $saveData[] = [
                'exam_slot_invigilator_id' => $exam_slot_invigilator_id,
                'assign_exam_student_id' => $value,
                'client_id' => Auth::User()->client_id,
                'created_by' => Auth::User()->id,
              ];
            }

            if (!empty($saveData)) {                    
              $insertId = ExamSlotInvigilatorStudentModel::insert($saveData);
              ActivityLog::create_activity_log('create', 'Assign Exam Invigilator Student', '-100');
            }
        }

        if ($insertId || $is_delete) 
        {
          DB::commit();
          if ($request->ajax()) {
              return response()->json(['success' => true]);
          } else {
              Session::flash('success', trans('flash.AddedSuccessfully'));
              return redirect(Route('slot.assignInvigilatorExamSlotDetails', $exam_slot_invigilator_id));
          }
        } else {
            DB::rollback();
            Session::flash('error', trans('flash.AddErorr'));
            return redirect(Route('slot.assignInvigilatorExamSlotDetails', $exam_slot_invigilator_id));
        }
      } catch (\Throwable $e) {
          DB::rollback();
          Session::flash('error', trans('flash.AddErorr') . ' - ' . $e->getMessage());
          return redirect(Route('slot.assignInvigilatorExamSlotDetails', $exam_slot_invigilator_id));
      }
    }

    $examinations = new User;
    $examinations = $examinations->join('adm_tran_exam_slot_invigilator as esi','esi.user_id','users.id');
    $examinations = $examinations->join('adm_tran_exam_slot_invigilator_student as esis','esis.exam_slot_invigilator_id','esi.exam_slot_invigilator_id');
    $examinations = $examinations->join('adm_tran_exam_slot as es', 'es.exam_slot_id', 'esi.exam_slot_id');
    $examinations = $examinations->join('adm_tran_assign_exam_student as aes','aes.assign_exam_student_id','esis.assign_exam_student_id');
    $examinations = $examinations->join('users as u_student','u_student.id','aes.student_id');

    $examinations = $examinations->where('esi.user_id',$primary_info->user_id);
    $examinations = $examinations->where('es.exam_slot_id',$primary_info->exam_slot_id);
    $examinations = $examinations->where('u_student.role',2);
   
    $examinations = $examinations->select('esis.exam_slot_invigilator_student_id' ,'es.name','u_student.fname','u_student.lname','aes.start_time')->get();

    $this->data['student_info'] = $examinations;

    $this->data['is_new'] = ExamSlotInvigilatorStudentModel::whereIn('exam_slot_invigilator_id', function($query) use ($primary_info) {
        $query->select('exam_slot_invigilator_id')->from('adm_tran_exam_slot_invigilator')->where('exam_slot_id', $primary_info->exam_slot_id);
    })->count() ? 'assign' : 'new';

    $this->data['teacher_info'] = User::where('id',$this->data['primary_info']->user_id)->first();
    $this->data['dt_ajax_url'] = route('slot.assignInvigilatorExamSlotDetailsAjax',$exam_slot_invigilator_id);
    $this->data['dt_ajax_url_new'] = route('slot.newassignInvigilatorExamSlotDetailsAjax',$primary_info->exam_slot_id);

    return view(theme_admin.'.slot.view_teacher_student',$this->data);
  }

  public function assignTeacherExamDetailsAjax(Request $request, $exam_slot_invigilator_id)
  {
    if($request->ajax()) 
    {
      $questions = new ExamSlotModel;
      
      $questions = $questions->join('adm_tran_examination as e', 'e.exam_slot_id', 'adm_tran_exam_slot.exam_slot_id');
      $questions = $questions->join('adm_tran_assign_exam_student as aes', 'aes.examination_id', 'e.examination_id');
      $questions = $questions->join('users as u', 'u.id', 'aes.student_id');
      $questions = $questions->join('adm_tran_exam_slot_invigilator_student as esis', 'aes.assign_exam_student_id', 'esis.assign_exam_student_id');
      $questions = $questions->where('esis.exam_slot_invigilator_id', $exam_slot_invigilator_id);
      
      $programs = $questions->selectRaw("u.id as user_id, concat(u.fname,' ',if(u.mname,u.mname,' '),' ',u.lname) as name, u.email, aes.assign_exam_student_id, u.mobile, esis.exam_slot_invigilator_student_id")->get();
      
      return DataTables::of($programs)
        ->addIndexColumn()
        ->addColumn('checkbox', function($row){
            $btn = '<input type="checkbox" class="form-check-input all_select" name="exam_slot_invigilator_student_id[]" value="'.$row->exam_slot_invigilator_student_id.'">';
            return $btn;
        })
        ->rawColumns(['checkbox'])
        ->make(true);
    }
  }

  public function newassignTeacherExamDetailsAjax(Request $request, $exam_slot_id)
  {
    if($request->ajax()) {

      $questions = new ExamSlotModel;

      $questions = $questions->join('adm_tran_examination as e','e.exam_slot_id','adm_tran_exam_slot.exam_slot_id');
      $questions = $questions->Join('adm_tran_assign_exam_student as aes','aes.examination_id','e.examination_id');
      $questions = $questions->Join('users as u','u.id','aes.student_id');
      $questions = $questions->LeftJoin('adm_tran_exam_slot_invigilator_student as aets','aes.assign_exam_student_id','aets.assign_exam_student_id');
      $questions = $questions->where('adm_tran_exam_slot.exam_slot_id', $exam_slot_id);
      $questions = $questions->whereNull('aets.assign_exam_student_id');

      $programs = $questions->selectRaw("u.id as user_id,concat(u.fname,' ',if(u.mname,u.mname,' '),' ',u.lname) as name,u.email,aes.assign_exam_student_id,u.mobile,aes.assign_exam_student_id")->get();

      return DataTables::of($programs)
        ->addIndexColumn()
        ->addColumn('checkbox', function($row){
            $btn = '<input type="checkbox" class="form-check-input all_select" name="assign_exam_student_id[]" value="'.$row->assign_exam_student_id.'">';
            return $btn;
          })
        ->rawColumns(['checkbox'])
        ->make(true);
     return response()->json($records);
    }
  }

  public function assignTeacherExamDelete(Request $request, $exam_slot_invigilator_id)
  {
    $per_info = ExamSlotInvigilatorModel::find($exam_slot_invigilator_id);
    try {
      DB::beginTransaction();
      $is_deleted = ExamSlotInvigilatorModel::deleteAssignTeacherData($exam_slot_invigilator_id);
      if($is_deleted)
      {
        ExaminationModel::assignStudentsToInvigilatorsByExamSlot($per_info->exam_slot_id);
        ActivityLog::create_activity_log('delete', 'Assign Exam Slot Invigilator', $exam_slot_invigilator_id);         
        DB::commit();
        Session::flash('success',trans('flash.DeletedSuccessfully',['title'=>__('adminstaticword.User')]));
        return redirect()->route('slot.assignTeacherSlot', ['id' => $per_info->exam_slot_id, 'type' => 'assigned']);
      }
    }catch(\Throwable  $e){ 
      DB::rollback();  
      Session::flash('delete',trans('flash.DeletedError'));
      return redirect(Route('slot.assignTeacherSlot',$per_info->exam_slot_id));
    }  
  }

  public function refreshSlot(Request $request)
  {
    ExaminationModel::assignStudentsToInvigilatorsByExamSlot($request->exam_slot_id);   
    return redirect(Route('slot.assignTeacherSlot', $request->exam_slot_id));
  }


  public function getAssignmentRow(Request $request)
  {
    $this->data['teacher_info'] = User::get();
    $html = view(theme_admin.'.slot.slot_row', $this->data)->render();
    return response()->json(['html' => $html]);
  }

}