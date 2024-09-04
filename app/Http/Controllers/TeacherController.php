<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Auth;
use App\User;
use Session;

use Validator;

use App\Course;
use App\ExaminationModel;
use App\QuestionModel;
use App\AssignExamTeacherStudentModel;
use App\AssignExamTeacherStudentMarksModel;
use App\StudentExaminationModel;
use App\AssignExamTeacherStudentFeedbackModel;



use DB;

class TeacherController extends Controller 
{


  public function index()
  {


    $columnSort[0] =  [ 'targets' => 0, 'orderable'=> 0 ];
    $columnSort[1] =  [ 'targets' => 1, 'orderable'=> 1 ];
    $columnSort[2] =  [ 'targets' => 2, 'orderable'=> 2 ];
     $columnSort[3] =  [ 'targets' => 3, 'orderable'=> 3 ];
    $columnSort[4] =  [ 'targets' => 4, 'orderable'=> 4 ];
    $columnSort[5] =  [ 'targets' => 5, 'orderable'=> 5 ];

    $this->data['dt_ajax_url'] = route('teacher.getExamAjax');

    $this->data['datatable_listing'] = 1;
    $this->data['dt_ordering'] = 1;
    $this->data['order'] =  1;
    $this->data['order_type'] = 'asc';
    $this->data['dt_fixed_columns'] = 1;

    $this->data['alloted_papers']=User::getAllotedPapers(Auth::User()->id);

    $this->data['complete_papers']=User::getCompletePapers(Auth::User()->id);

    $this->data['not_complete_papers']=User::getNotCompletePapers(Auth::User()->id);


    $this->data['course_list'] = Course::getTeacherAssignCourse(Auth::User()->id);

    $this->data['examination_list'] = ExaminationModel::getUserExamination(Auth::User()->id);

    return view('teacher.dashboard',$this->data);
  }


  public function getExamAjax(Request $request)
  {
    if($request->ajax()) {
      $user_id = Auth::User()->id;
      $column_list = ["1" => 'users.id', "2" => 'aet.examination_id'];
      $order = (isset($_REQUEST['order']))?$_REQUEST['order'][0]:['column'=>1, 'dir'=>'desc'];

      $orderColumn = $column_list[$order['column']];
      $examType = $request->exam_type;

      $records = array();
      $records["data"] = array();
      // Custom Actions
      if ($request->input('customActionType') == "group_action") {
        $records["customActionStatus"] = "OK";
        $records["customActionMessage"] = "Group action has been successfully completed. Well done!";
      }
      $examinations = new User;

      $examinations = $examinations->join('adm_tran_assign_exam_teacher as aet','aet.teacher_id','users.id');
      $examinations = $examinations->join('adm_tran_assign_exam_teacher_student as aets','aets.assign_exam_teacher__id','aet.assign_exam_teacher_id');

      $examinations = $examinations->join('adm_tran_examination as e','e.examination_id','aets.examination_id');
      $examinations = $examinations->join('adm_mst_examination_name as c','c.examination_name_id','e.examination_name_id');
      $examinations = $examinations->join('adm_tran_assign_exam_student as aes','aes.assign_exam_student_id','aets.assign_exam_student_id');
      $examinations = $examinations->join('users as u_student','u_student.id','aes.student_id');






      $examinations = $examinations->where('aet.teacher_id',$user_id);


      if($examType != 'a')
      {
        $examinations = $examinations->where('aets.paper_checking_status',$examType);
      }
   


      $examinations = $examinations->select('aets.assign_exam_teacher_student_id' ,'e.name','u_student.fname','u_student.lname','e.end_at','aets.paper_checking_status','aes.start_time');
 
      $preXhrDt = array();
      $iTotalRecords = $examinations->count();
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
      $examinations = $examinations->orderBy($orderColumn, $order['dir'])->limit($iDisplayLength)->offset($iDisplayStart)->get();
      $i = $iDisplayStart;
      $status_list = [
      'on' => ['color'=>'green','label'=>'Active'],
      'off' => ['color'=>'red','label'=>'Inactive'],
      ];
      /*Paper chaking status*/



      foreach ($examinations as $key => $examination) {
        $status = '';
        $action_buttom = '';
        if($examination->paper_checking_status == 'p')
        {
          $status = '<span class="text-primary"><i class="fa fa-check-circle-o" aria-hidden="true">Pending</i></span> ';

          $action_buttom = '<a class="btn btn-primary " href="'.route('teacher.assessment',$examination->assign_exam_teacher_student_id).'">CONTINUE CHECKING</a>';
        }
        elseif($examination->paper_checking_status == 'c')
        {

          $status = '<span class="text-success"><i class="fa fa-check-circle-o" aria-hidden="true">completed</i></span>';

          $action_buttom = '<a class="btn btn-primary " href="'.route('teacher.assessment',$examination->assign_exam_teacher_student_id).'">VIEW EXAM</a>';
        }
        else
        {
            if($examination->start_time)
            {
              $status = '<span class="text-warning"><i class="fa fa-exclamation-circle" aria-hidden="true" >Yet to start</i></span> ';

              $action_buttom = '<a class="btn btn-primary " href="'.route('teacher.assessment',$examination->assign_exam_teacher_student_id).'">START CHECKING</a>';
            }
            else
            {
              $status = '<span class="text-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true">Not Attempted</i></span> ';
            }
        }

       
      
        $records["data"][] = [
        $examination->name,
  
        $examination->fname.' '.$examination->lname,
        $examination->end_at,
        $status,
        $action_buttom
        //$examination->assign_exam_teacher_student_id,
        ];
      }
      $records["draw"] = $sEcho;
      $records["recordsTotal"] = $iTotalRecords;
      $records["recordsFiltered"] = $iTotalRecords;
      return response()->json($records);
    }
   
  }

  public function search_papers(Request $request)
  {
    $search_criteria = $request->input();
    $returnHTML = view('teacher.ajax.lists', compact('search_criteria'))->render();// or method that you prefere to return data + RENDER is the key here
    return response()->json( array('success' => true, 'html'=>$returnHTML) );
  }

 
  public function assessment(Request $request,$assign_exam_teacher_student_id)
  {

    //dd($assign_exam_teacher_student_id);

    $this->data['tab'] = 'student-response';
    if($request->input('tab'))
    {
      $this->data['tab'] = $request->input('tab');
    } 

    $teacherStudentObj = new AssignExamTeacherStudentModel();
    $this->data['per_info'] = $teacherStudentObj->join('adm_tran_assign_exam_student as aes','aes.assign_exam_student_id','adm_tran_assign_exam_teacher_student.assign_exam_student_id')
                                                ->join('adm_tran_assign_exam_teacher as aet','aet.assign_exam_teacher_id','adm_tran_assign_exam_teacher_student.assign_exam_teacher__id')
                                                ->join('adm_tran_examination as e','e.examination_id','adm_tran_assign_exam_teacher_student.examination_id')
                                                ->join('adm_mst_examination_name as c','c.examination_name_id','e.examination_name_id')
                                                ->join('users as ut','ut.id','aet.teacher_id')
                                                ->join('users as us','us.id','aes.student_id')
                                                ->select('us.fname','us.lname','c.name as course_title','e.name as exam_name','aes.assign_exam_student_id','aes.all_question_one_file_upload','aes.annoted_file','adm_tran_assign_exam_teacher_student.assign_exam_teacher_student_id')
                                                ->where('adm_tran_assign_exam_teacher_student.assign_exam_teacher_student_id',$assign_exam_teacher_student_id)
                                                ->first();
    $this->data['pdf_file'] = '';
    if(!empty($this->data['per_info']->annoted_file)){
      if(file_exists(AWS_PATH.'/'.$this->data['per_info']->annoted_file)){
        $this->data['pdf_file'] = URL::to('/').AWS_PATH_SHOW.'/'.$this->data['per_info']->annoted_file;
      }
    }
    else if(!empty($this->data['per_info']->all_question_one_file_upload)){
      if(file_exists(AWS_PATH.'/'.$this->data['per_info']->all_question_one_file_upload)){
        $this->data['pdf_file'] = URL::to('/').AWS_PATH_SHOW.'/'.$this->data['per_info']->all_question_one_file_upload;
      }
    }

    $teacherStudentObj2 = new AssignExamTeacherStudentModel();
    $this->data['total_value'] = $teacherStudentObj2->join('adm_tran_examination as e','e.examination_id','adm_tran_assign_exam_teacher_student.examination_id')
    ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','e.exam_configuration_id')
    ->join('adm_mst_examination_configuration_details as ecd','ecd.examination_configuration_id','ec.examination_configuration_id')
    ->select(db::raw('sum(ecd.total_marks) as ecd_total_marks'),db::raw('sum(ecd.max_attempt_question) as ecd_max_attempt_question'))
    ->where('adm_tran_assign_exam_teacher_student.assign_exam_teacher_student_id',$assign_exam_teacher_student_id)
    ->get()[0];

    /*marked question*/

    $teacherStudentMarkObj = new AssignExamTeacherStudentMarksModel();
    $this->data['markd_question'] = $teacherStudentMarkObj->where('adm_tran_assign_exam_teacher_student_marks.assign_exam_teacher_student_id',$assign_exam_teacher_student_id)->count();

    /*Total obtain marks*/
    $teacherStudentMarkObj2 = new AssignExamTeacherStudentMarksModel();
    $this->data['total_obtin_marks']=$teacherStudentMarkObj2->select(db::raw('COALESCE(sum(adm_tran_assign_exam_teacher_student_marks.marks),0) as total_obtin_marks'))->where('adm_tran_assign_exam_teacher_student_marks.assign_exam_teacher_student_id',$assign_exam_teacher_student_id)->get()[0];


    /*Get question*/
    $teacherStudentObj3 = new AssignExamTeacherStudentModel();
    $this->data['question_info'] = $teacherStudentObj3->join('adm_tran_student_examination as se','se.assign_exam_student_id','adm_tran_assign_exam_teacher_student.assign_exam_student_id')
    ->join('adm_tran_question as q','q.question_id','se.question_id')
    ->join('adm_tran_examination_question as eq',function($join){
      $join->on('eq.examination_configuration_details_id','se.examination_configuration_details_id')
      ->on('eq.examination_id','adm_tran_assign_exam_teacher_student.examination_id')
      ->on('eq.question_id','se.question_id');
    })
    ->leftJoin('adm_tran_assign_exam_teacher_student_marks as tsm',function($join){
      $join->on('tsm.assign_exam_teacher_student_id','adm_tran_assign_exam_teacher_student.assign_exam_teacher_student_id')
      ->on('tsm.question_id','se.question_id');
    })
    ->where('adm_tran_assign_exam_teacher_student.assign_exam_teacher_student_id',$assign_exam_teacher_student_id)
    ->where('q.question_type_id',6)
    ->select('tsm.assign_exam_teacher_student_marks_id','tsm.marks','adm_tran_assign_exam_teacher_student.assign_exam_teacher_student_id','se.*','q.question_txt','eq.weightage')
    ->orderBy('se.sequence_number')
    ->get();
     return view(view_teacher.'.examination.assessment',$this->data);
    //return view('teacher.assessment', $this->data);
  }

  public function assessment_new(Request $request,$assign_exam_teacher_student_id)
  {
    $teacherId = Auth::User()->id;
    $exam_summary = AssignExamTeacherStudentModel::join('adm_tran_assign_exam_student as aes','aes.assign_exam_student_id','adm_tran_assign_exam_teacher_student.assign_exam_student_id')
                                                ->join('adm_tran_assign_exam_teacher as aet','aet.assign_exam_teacher_id','adm_tran_assign_exam_teacher_student.assign_exam_teacher__id')
                                                ->join('adm_tran_examination as e','e.examination_id','adm_tran_assign_exam_teacher_student.examination_id')
                                                ->join('adm_mst_examination_configuration AS ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
                                                ->join('adm_mst_examination_name as c','c.examination_name_id','e.examination_name_id')
                                                ->join('users as ut','ut.id','aet.teacher_id')
                                                ->join('users as us','us.id','aes.student_id')
                                                ->select('us.fname','us.lname','c.name as course_title','e.examination_id','e.name as exam_name','aes.assign_exam_student_id','aes.all_question_one_file_upload','aes.annoted_file','adm_tran_assign_exam_teacher_student.assign_exam_teacher_student_id')
                                                ->where('adm_tran_assign_exam_teacher_student.assign_exam_teacher_student_id',$assign_exam_teacher_student_id)
                                                ->first();
    //dd($exam_summary->toArray());
    $this->data['exam_summary'] = $exam_summary;
    $this->data['pdf_file'] = '';
    $this->data['question_groups'] = [];
    $this->data['questions'] = [];
    $this->data['assignExamStudentId'] = $exam_summary->assign_exam_student_id;
    return view('evaluation.marking',$this->data);
  }

  public function addFeedback(Request $request,$assign_exam_teacher_student_id,$question_id)
  {
    if($request->isMethod('post')) {
      $data = [
        'description' => 'required',
      ];

      $validator = Validator::make($request->all(),$data, []);
      /*Check is name is quniue*/
     
      if($validator->fails()) {

         return back();
        //return \Response::json(['errors'=>$validator->errors()]);  
      }
      else
      {

        DB::beginTransaction();
        try {
          
   
          $input['updated_by'] = Auth::User()->id;
          $input['feedback']=$request->input('description');

          if(AssignExamTeacherStudentFeedbackModel::where('assign_exam_teacher_student_id',$assign_exam_teacher_student_id)->where('question_id',$question_id)->count())
          {
            $opt = AssignExamTeacherStudentFeedbackModel::where('assign_exam_teacher_student_id',$assign_exam_teacher_student_id)->where('question_id',$question_id)->update($input);

          }
          else
          {
            $input['client_id']=Auth::User()->client_id;
            $input['question_id']=$question_id;
            $input['assign_exam_teacher_student_id']=$assign_exam_teacher_student_id;
            $opt = AssignExamTeacherStudentFeedbackModel::insertGetId($input);
          }

          DB::commit();

          return back();

          //return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('Feedback has updated')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'Feedback'])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {

      $this->data['per_info'] = AssignExamTeacherStudentFeedbackModel::where('assign_exam_teacher_student_id',$assign_exam_teacher_student_id)->where('question_id',$question_id)->count() ? AssignExamTeacherStudentFeedbackModel::where('assign_exam_teacher_student_id',$assign_exam_teacher_student_id)->where('question_id',$question_id)->get()->first() : [];

      
      $formHtml = view(view_teacher.'.examination.add_feedback_popup',$this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('teacher.add_feedback',[$assign_exam_teacher_student_id,$question_id])]);
    }
  }



  public function assessmentStore(Request $request,$assign_exam_teacher_student_id)
  {
    $teacherStudentObj2 = new AssignExamTeacherStudentModel();
    $examinationData = $teacherStudentObj2->join('adm_tran_examination as e', 'e.examination_id', 'adm_tran_assign_exam_teacher_student.examination_id')
        ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'e.exam_configuration_id')
        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', 'ec.examination_configuration_id')
        ->select(db::raw('sum(ecd.total_marks) as ecd_total_marks'), db::raw('sum(ecd.max_attempt_question) as ecd_max_attempt_question'), 'e.examination_id')
        ->where('adm_tran_assign_exam_teacher_student.assign_exam_teacher_student_id', $assign_exam_teacher_student_id)
        ->first();

        $examination_id = $examinationData->examination_id;
        
    $validator = Validator::make($request->all(), [
    'action_type' => 'required',
    'weightage.*'=>'required',
    //'scored.*'=>'required',
    ]);

    /* chak max attem question */

    $scored_array = $request->input('scored');

    $validator->after(function ($validator) use($scored_array,$assign_exam_teacher_student_id) {


      $teacherStudentObj2 = new AssignExamTeacherStudentModel();
      $ecd_max_attempt_question = $teacherStudentObj2->join('adm_tran_examination as e','e.examination_id','adm_tran_assign_exam_teacher_student.examination_id')
      ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','e.exam_configuration_id')
      ->join('adm_mst_examination_configuration_details as ecd','ecd.examination_configuration_id','ec.examination_configuration_id')
      ->select(db::raw('sum(ecd.total_marks) as ecd_total_marks'),db::raw('sum(ecd.max_attempt_question) as ecd_max_attempt_question'))
      ->where('adm_tran_assign_exam_teacher_student.assign_exam_teacher_student_id',$assign_exam_teacher_student_id)
      ->get()[0]->ecd_max_attempt_question;
     
     if(count(array_filter($scored_array)) > $ecd_max_attempt_question)
     {
        
      $validator->errors()->add('limit cross Max Attempted Question', 'You Can give marks on more than '.$ecd_max_attempt_question.' question');
     }

     if(count(array_filter($scored_array)) == 0)
     {
      $validator->errors()->add('No marks given', 'At list one question marks need required');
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
      
        return redirect(Route('teacher.examination.student_summary',$examination_id))
        ->withErrors($validator)
        ->withInput();
      }
    }
    //dd($request->input());
     DB::beginTransaction();
      try {
        $weightage_array = $request->input('weightage');
        $scored_array = $request->input('scored');
        /* delete prequestion marks*/
        $is_delete = AssignExamTeacherStudentMarksModel::where('assign_exam_teacher_student_id',$assign_exam_teacher_student_id)->delete();
        /*save data*/

        $assign_exam_teacher_student = AssignExamTeacherStudentModel::where('assign_exam_teacher_student_id',$assign_exam_teacher_student_id)->first();
        $saveData = array();
        $is_insert = 0;
        foreach ($weightage_array as $key => $value) {
          if($scored_array[$key])
          {

            $saveData[] = [
              'assign_exam_teacher_student_id'=>$assign_exam_teacher_student_id,
              'question_id'=>$key,
              'marks'=>$scored_array[$key],
              'client_id'=>Auth::User()->client_id,
              'created_by'=>Auth::User()->id
            ];

            $is_update = StudentExaminationModel::where('assign_exam_student_id',$assign_exam_teacher_student->assign_exam_student_id)->where('question_id',$key)->update(['is_student_answered'=>'y']);

          }
        }

     
        if(!empty($saveData))
        {
          $is_insert = AssignExamTeacherStudentMarksModel::insert($saveData);
        }
        if($request->input('action_type') == 'final')
        {
          /*update satus*/
          $update_satus =  AssignExamTeacherStudentModel::where('assign_exam_teacher_student_id',$assign_exam_teacher_student_id)->update(['paper_checking_status'=>'c']);
        }
        elseif($request->input('action_type') == 'save')
        {
          $update_satus =  AssignExamTeacherStudentModel::where('assign_exam_teacher_student_id',$assign_exam_teacher_student_id)->update(['paper_checking_status'=>'p']);
        }
        if($is_insert||$is_delete)
        {
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.MarkedSuccessfully',['title'=> 'Answer Paper']));
            return redirect(Route('teacher.examination.student_summary',$examination_id));
          }
         
        }
        else
        {
          Session::flash('delete',trans('flash.AddErorr'));
          return redirect(Route('teacher.examination.student_summary',$examination_id));
        }

      } 
      catch(\Throwable  $e){ 
   
        DB::rollback(); 
        return back();
      }  


  }

  public function reports_analytics()
  {
    $data = array();
    return view('teacher.dashboard', compact('data'));
  }
}