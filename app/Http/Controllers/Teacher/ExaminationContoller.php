<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;

use Auth;
use Session;
use DB;
use DataTables;

use App\User;

use App\ProgramModel;
use App\Course;
use App\ProgramCourseModel;
use App\Terms;

use App\ExaminationModel;
use App\QuestionModel;
use App\AssignExamTeacherStudentModel;
use App\AssignExamTeacherStudentMarksModel;
use App\StudentExaminationModel;
use App\ExaminationResultDetailsModel;



class ExaminationContoller extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


  public function indexBack(Request $request)
  {

    if ($request->ajax()) {
    $programs = ProgramModel::where('client_id', '=' , Auth::User()->client_id)
                      ->selectRaw("program_id, name, is_active, 'Semister II +5 more' AS terms")
                      ->get();
    return DataTables::of($programs)
      ->addIndexColumn()

       ->addColumn('duration', function($row){
                  $btn1 = '<p>satyajit</p>';
                  return $btn1;
              })
              ->addColumn('marks', function($row){
                  $btn1 = '<p>satyajit2</p>';
                 
                  return $btn1;
              })

      ->addColumn('action', function($row){
          $btn = '<div class="d-inline-block">
                    <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                    <div class="dropdown-menu dropdown-menu-end m-0">
                      <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->program_id.'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                      <div class="dropdown-divider"></div>
                      <form class="form-delete" id="form_delete_'.$row->program_id.'" data-title="'.$row->name.'" action="'.route("courseprogram.delete",$row->program_id).'" method="post">
                      '.csrf_field().'
                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                      </form>
                    </div>
                  </div>';
          $btn.= '<a href="'.route('courseprogram.update',$row->program_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
          return $btn;
      })
       ->rawColumns(['duration','marks','action'])
      ->make(true);
    } 
    else 
    {
      /*
      if(!(Gate::check('All Permission') || Gate::check('course.program.index')))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      */

      $this->data['alloted_papers']=User::getAllotedPapers(Auth::User()->id);

      $this->data['complete_papers']=User::getCompletePapers(Auth::User()->id);

      $this->data['not_complete_papers']=User::getNotCompletePapers(Auth::User()->id);


      $this->data['course_list'] = Course::getTeacherAssignCourse(Auth::User()->id);

      $this->data['examination_list'] = ExaminationModel::getUserExamination(Auth::User()->id);

      $this->data['courses'] = Course::all();
      return view(view_teacher.'.examination.index',$this->data);
      //return view(view_admin.'.course_program.index', $this->data);
    }  
  }


  public function index(Request $request)
  {
    if(!permissionCheck(['exam_management','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    if ($request->ajax()) {



      $examinations = DB::select("

      SELECT
      ec.examination_configuration_id,
      adm_tran_examination.examination_id,
      `adm_tran_examination`.`name`,
      adm_tran_examination.start_time AS schedule,
      CASE 
      when t_s_status._status='n' THEN 'n'
      when t_s_status._status='c' THEN 'c'
      ELSE 'p' END AS is_active,
      SUM(ec.total_marks) AS marks,
      SUM(ec.duration) AS duration
      FROM
          `adm_tran_examination`
      JOIN adm_mst_examination_configuration AS ec
      ON
          ec.examination_configuration_id = adm_tran_examination.exam_configuration_id
      JOIN adm_mst_examination_configuration_details AS ecd
      ON
          ecd.examination_configuration_id = ec.examination_configuration_id
      JOIN adm_tran_assign_exam_teacher AS et
      ON
          et.examination_id = adm_tran_examination.examination_id AND et.teacher_id = ".Auth::User()->id."
      JOIN(SELECT
              tc_al.examination_id,
              GROUP_CONCAT(
                  DISTINCT `paper_checking_status` SEPARATOR ', '
              ) AS _status
      FROM
          `adm_tran_assign_exam_teacher_student` AS tc_al
      GROUP BY
          tc_al.examination_id
          ) AS t_s_status
      ON
          t_s_status.examination_id = adm_tran_examination.examination_id
      WHERE adm_tran_examination.exam_type = 'e'
      GROUP BY
          adm_tran_examination.examination_id;

              
      ");
                





    return DataTables::of($examinations)
      ->addIndexColumn()

 

      ->addColumn('action', function($row){
        $btn = '';
        if($row->is_active == 'n')
        {
          if (permissionCheck(['teacher_examinaton_list_resume_button','All Permission'])) {

            $btn = '<a href="'.route("teacher.examination.student_summary",$row->examination_id).'">

            <button type="button" class="btn rounded-pill btn-warning waves-effect waves-light">Check Paper</button>

            </a>';
          }

        }
        elseif($row->is_active == 'p')
        {
          if (permissionCheck(['teacher_examinaton_list_checknow_button','All Permission'])) {

            $btn .= '<a href="'.route("teacher.examination.student_summary",$row->examination_id).'">

            <button type="button" class="btn rounded-pill btn-primary  waves-effect waves-light">Check Now</button>

            </a>';
          }
        }
        else
        {
          if (permissionCheck(['teacher_examinaton_list_viewresult_button','All Permission'])) {

            $btn .= '<a href="'.route("teacher.examination.student_summary",$row->examination_id).'">

            <button type="button" class="btn rounded-pill btn-info waves-effect waves-light">View Result</button>

            </a>';
          }
        }
          
          return $btn;
      })
       ->rawColumns(['duration','marks','action'])
      ->make(true);
    } 
    else 
    {
      /*
      if(!(Gate::check('All Permission') || Gate::check('course.program.index')))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      */

      //$this->data['alloted_papers']=User::getAllotedPapers(Auth::User()->id);

      //$this->data['complete_papers']=User::getCompletePapers(Auth::User()->id);

      //$this->data['not_complete_papers']=User::getNotCompletePapers(Auth::User()->id);


      //$this->data['course_list'] = Course::getTeacherAssignCourse(Auth::User()->id);

      //$this->data['examination_list'] = ExaminationModel::getUserExamination(Auth::User()->id);

      $this->data['courses'] = Course::all();
      return view(view_teacher.'.examination.index',$this->data);
      //return view(view_admin.'.course_program.index', $this->data);
    }  
  }

  public function studentSummary_back(Request $request,$id)
  {





    if ($request->ajax()) {



      $examinations = DB::select("

    SELECT
    ec.examination_configuration_id,
    adm_tran_examination.examination_id,
    `adm_tran_examination`.`name`,
    adm_tran_examination.start_time AS schedule,
    CASE 
    when t_s_status._status='n' THEN 'n'
    when t_s_status._status='c' THEN 'c'
    ELSE 'p' END AS is_active,
    SUM(ec.total_marks) AS marks,
    SUM(ec.duration) AS duration
    FROM
        `adm_tran_examination`
    JOIN adm_mst_examination_configuration AS ec
    ON
        ec.examination_configuration_id = adm_tran_examination.exam_configuration_id
    JOIN adm_mst_examination_configuration_details AS ecd
    ON
        ecd.examination_configuration_id = ec.examination_configuration_id
    JOIN adm_tran_assign_exam_teacher AS et
    ON
        et.examination_id = adm_tran_examination.examination_id AND et.teacher_id = ".Auth::User()->id."
    JOIN(SELECT
            tc_al.examination_id,
            GROUP_CONCAT(
                DISTINCT `paper_checking_status` SEPARATOR ', '
            ) AS _status
    FROM
        `adm_tran_assign_exam_teacher_student` AS tc_al
    GROUP BY
        tc_al.examination_id
        ) AS t_s_status
    ON
        t_s_status.examination_id = adm_tran_examination.examination_id
    GROUP BY
        adm_tran_examination.examination_id;

            
    ");
                





    return DataTables::of($examinations)
      ->addIndexColumn()

 

      ->addColumn('action', function($row){
        if($row->is_active == 'n')
        {

          $btn = ' <a href="'.route("teacher.examination.student_summary",$row->examination_id).'">

          <button type="button" class="btn rounded-pill btn-warning waves-effect waves-light">Check Paper</button>

          </a>';

        }
        elseif($row->is_active == 'p')
        {


          $btn = ' <a href="'.route("teacher.examination.student_summary",$row->examination_id).'">

          <button type="button" class="btn rounded-pill btn-primary  waves-effect waves-light">Check Now</button>

          </a>';


        }
        else
        {

          $btn = ' <a href="'.route("teacher.examination.student_summary",$row->examination_id).'">

          <button type="button" class="btn rounded-pill btn-info waves-effect waves-light">View Result</button>

          </a>';
        }
          
          return $btn;
      })
       ->rawColumns(['duration','marks','action'])
      ->make(true);
    } 
    else 
    {
      /*
      if(!(Gate::check('All Permission') || Gate::check('course.program.index')))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      */

      //$this->data['alloted_papers']=User::getAllotedPapers(Auth::User()->id);

      //$this->data['complete_papers']=User::getCompletePapers(Auth::User()->id);

      //$this->data['not_complete_papers']=User::getNotCompletePapers(Auth::User()->id);


      //$this->data['course_list'] = Course::getTeacherAssignCourse(Auth::User()->id);

      //$this->data['examination_list'] = ExaminationModel::getUserExamination(Auth::User()->id);

      $this->data['courses'] = Course::all();
      $this->data['id'] = $id;
      return view(view_teacher.'.examination.student_exam',$this->data);
      //return view(view_admin.'.course_program.index', $this->data);
    }  
  } 

  public function studentSummary(Request $request,$id)
  {



    if ($request->ajax()) {
     
      try
      {
        sleep(1);
      

    $examinations = DB::select("

          SELECT
        tc_al.assign_exam_teacher_student_id
        ,CONCAT(u.fname,' ',if(u.mname,CONCAT(u.mname,' '),''),u.lname) as name
          ,u.email
          ,tc_al.paper_checking_status as is_active
          ,'-' as ranking
          ,'-' as marks
          ,aes.end_at
          
      FROM
          adm_tran_assign_exam_teacher_student AS tc_al
          JOIN adm_tran_assign_exam_student as aes on aes.assign_exam_student_id = tc_al.assign_exam_student_id
          JOIN users as u on u.id = aes.student_id
      JOIN(
          SELECT
              ec.examination_configuration_id,
              adm_tran_examination.examination_id,
              `adm_tran_examination`.`name`,
              adm_tran_examination.start_time AS SCHEDULE,
              SUM(ec.total_marks) AS marks,
              SUM(ec.duration) AS duration
          FROM
              `adm_tran_examination`
          JOIN adm_mst_examination_configuration AS ec
          ON
              ec.examination_configuration_id = adm_tran_examination.exam_configuration_id
          JOIN adm_mst_examination_configuration_details AS ecd
          ON
              ecd.examination_configuration_id = ec.examination_configuration_id
          JOIN adm_tran_assign_exam_teacher AS et
          ON
              et.examination_id = adm_tran_examination.examination_id AND et.teacher_id = ".Auth::User()->id." 
          GROUP BY
              adm_tran_examination.examination_id
          HAVING
              adm_tran_examination.examination_id = ".$id." 
      ) AS t_s_status
      ON
          t_s_status.examination_id = tc_al.examination_id
      WHERE
          tc_al.examination_id = ".$id." ;"
   

            
    );



    //dd($examinations);

    return DataTables::of($examinations)
      ->addIndexColumn()

 

      ->addColumn('action', function($row){
        if($row->is_active == 'n')
        {

          if($row->end_at)
          {

            $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">

            <button type="button" class="btn rounded-pill btn-warning waves-effect waves-light">Check Paper</button>

            </a>';


          }
          else
          {
            $btn = '<span class="badge  bg-label-danger">Not submitted</span>';

          }

         
        }
        elseif($row->is_active == 'p')
        {


          $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">

          <button type="button" class="btn rounded-pill btn-primary  waves-effect waves-light">Check Now</button>

          </a>';


        }
        else
        {

          $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">

          <button type="button" class="btn rounded-pill btn-info waves-effect waves-light">View Result</button>

          </a>';
        }
          
          return $btn;
      })
       ->rawColumns(['action'])
      ->make(true);
    }
    catch(Exception $e)
    {
      return null;
    }
    } 
    else 
    {
      /*
      if(!(Gate::check('All Permission') || Gate::check('course.program.index')))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      */

      //$this->data['alloted_papers']=User::getAllotedPapers(Auth::User()->id);

      //$this->data['complete_papers']=User::getCompletePapers(Auth::User()->id);

      //$this->data['not_complete_papers']=User::getNotCompletePapers(Auth::User()->id);


      //$this->data['course_list'] = Course::getTeacherAssignCourse(Auth::User()->id);

      //$this->data['examination_list'] = ExaminationModel::getUserExamination(Auth::User()->id);

      $this->data['courses'] = Course::all();
      $this->data['id'] = $id;
      return view(view_teacher.'.examination.student_exam',$this->data);
      //return view(view_admin.'.course_program.index', $this->data);
    }  

  }

  public function studentSummary_from_mytask(Request $request,$id)
  {



    if ($request->ajax()) {
     
      try
      {
        sleep(1);
      

    $examinations = DB::select("

          SELECT
        tc_al.assign_exam_teacher_student_id
        ,CONCAT(u.fname,' ',if(u.mname,CONCAT(u.mname,' '),''),u.lname) as name
          ,u.email
          ,tc_al.paper_checking_status as is_active
          ,'-' as ranking
          ,'-' as marks
          ,aes.end_at
          
      FROM
          adm_tran_assign_exam_teacher_student AS tc_al
          JOIN adm_tran_assign_exam_student as aes on aes.assign_exam_student_id = tc_al.assign_exam_student_id
          JOIN users as u on u.id = aes.student_id
      JOIN(
          SELECT
              ec.examination_configuration_id,
              adm_tran_examination.examination_id,
              `adm_tran_examination`.`name`,
              adm_tran_examination.start_time AS SCHEDULE,
              SUM(ec.total_marks) AS marks,
              SUM(ec.duration) AS duration
          FROM
              `adm_tran_examination`
          JOIN adm_mst_examination_configuration AS ec
          ON
              ec.examination_configuration_id = adm_tran_examination.exam_configuration_id
          JOIN adm_mst_examination_configuration_details AS ecd
          ON
              ecd.examination_configuration_id = ec.examination_configuration_id
          JOIN adm_tran_assign_exam_teacher AS et
          ON
              et.examination_id = adm_tran_examination.examination_id AND et.teacher_id = ".Auth::User()->id." 
          GROUP BY
              adm_tran_examination.examination_id
          HAVING
              adm_tran_examination.examination_id = ".$id." 
      ) AS t_s_status
      ON
          t_s_status.examination_id = tc_al.examination_id
      WHERE
          tc_al.examination_id = ".$id." ;"
   

            
    );



    //dd($examinations);

    return DataTables::of($examinations)
      ->addIndexColumn()

 

      ->addColumn('action', function($row){
        if($row->is_active == 'n')
        {

          if($row->end_at)
          {

            $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">

            <button type="button" class="btn rounded-pill btn-warning waves-effect waves-light">View</button>

            </a>';


          }
          else
          {
            $btn = '<span class="badge  bg-label-danger">Not submitted</span>';

          }

         
        }
        elseif($row->is_active == 'p')
        {


          $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">

          <button type="button" class="btn rounded-pill btn-primary  waves-effect waves-light">Check Now</button>

          </a>';


        }
        else
        {

          $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">

          <button type="button" class="btn rounded-pill btn-info waves-effect waves-light">View Result</button>

          </a>';
        }
          
          return $btn;
      })
       ->rawColumns(['action'])
      ->make(true);
    }
    catch(Exception $e)
    {
      return null;
    }
    } 
    else 
    {
      /*
      if(!(Gate::check('All Permission') || Gate::check('course.program.index')))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      */

      //$this->data['alloted_papers']=User::getAllotedPapers(Auth::User()->id);

      //$this->data['complete_papers']=User::getCompletePapers(Auth::User()->id);

      //$this->data['not_complete_papers']=User::getNotCompletePapers(Auth::User()->id);


      //$this->data['course_list'] = Course::getTeacherAssignCourse(Auth::User()->id);

      //$this->data['examination_list'] = ExaminationModel::getUserExamination(Auth::User()->id);

      $this->data['courses'] = Course::all();
      $this->data['id'] = $id;
      $this->data['mytask_url'] = route('teacher.mytask.index');
      return view(view_teacher.'.examination.student_exam_from_mytask',$this->data);
      //return view(view_admin.'.course_program.index', $this->data);
    }  

  }

  public function confirm_paper_checked(Request $request, $examination_id)
  {
    $countExaminationPaperCheck =  ExaminationModel::countExaminationPaperCheck($examination_id);
    $countStudentExamGiven =  ExaminationModel::countStudentExamGiven($examination_id);
    return \Response::json(['countExaminationPaperCheck'=>$countExaminationPaperCheck, 'countStudentExamGiven' => $countStudentExamGiven]);
  }

  public function result_process(Request $request,$examination_id)
  {
    if($request->ajax()) {
      DB::beginTransaction();
			try {
        ExaminationResultDetailsModel::prepare_exam_result($examination_id);
        return \Response::json(['status' => 'true', 'success'=> 'Examination Result', 'success_details'=> 'Result has been published successfully']);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
    }
    
  }

}