<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Auth;
use DB;

use App\Course;
use App\ProgramModel;
use App\ExaminationModel;
use App\AssignExamStudentModel;
use App\Terms;

class ReportsContoller extends Controller
{
    
    /**
     * Display Exam Report
     *
     * @return \Illuminate\Http\Response
     */
    public function exam_report(Request $request)
    {

      
      $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;

      $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
      $this->data['exam_id'] = isset($request->exam_id) ? $request->exam_id : NULL;
      //dd($this->data['exam_id']);

      $this->data['programs'] = ProgramModel::getStudentPrograms();
      $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);
      $chartData = array();
      /*Data*/
      $is_result_process_is_complete = ExaminationModel::where('result_process_status', 'c')->count() ? 'adm_tran_student_examination_final' : 'adm_tran_student_examination';


      if($request->exam_id)
      {
        $exam_info = DB::select("

              SELECT
            c.examination_id,
            IF(
                c.exam_type = 'e',
                'Examination',
                IF(
                    c.exam_type = 'q',
                    'Quizze',
                    'Assessment'
                )
            ) AS exam_type,
            NULL AS start_time,
            NULL AS end_at,
            c.name,
            ec.exam_review_by_student,
            if(ec.schedule_type='nt','No timer',if(ec.schedule_type='npt' ,'No Pause Time','Pause Time')) as schedule_type,
            if(ec.exam_template_type='ns','Non-Sectional',if(ec.exam_template_type='st' ,'Sectional With Time','Sectional with out time')) as exam_template_type,
            ec.duration,
            sum(cd.pass_marks) as pass_marks,
            sum(cd.total_marks) as total_marks,
            sum(cd.max_attempt_question) as max_attempt_question,
            sum(cd.total_number_question) as total_number_question 
            FROM
            adm_tran_examination AS c
            JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
            JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id

            left JOIN courses as c1 on c1.id = cd.course_id
            LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id



            WHERE
            c.examination_id = ".$request->exam_id."  group by c.examination_id having c.examination_id is not null Limit 1"
                  
        );
        // dd($exam_info);

        $check_student_attent_exam = AssignExamStudentModel::where('examination_id',$request->exam_id)->where('student_id',Auth::User()->id)->whereNotNull('start_time')->count();


        $getStudentExamId = AssignExamStudentModel::where('examination_id',$request->exam_id)->where('student_id',Auth::User()->id)->where('is_result_publish','y')->first();

        if(isset($getStudentExamId->assign_exam_student_id))
        {
           $this->data['result_summary_details'] = ExaminationModel::getResultSummaryDetails($getStudentExamId->assign_exam_student_id); 
        }
        

       // dd($check_student_attent_exam1->assign_exam_student_id);



      
        if(count($exam_info) &&  $check_student_attent_exam){

          $this->data['exam_info'] = $exam_info[0];

          //dd($this->data['exam_info']->exam_review_by_student);

          if($this->data['exam_info']->exam_review_by_student == 'n')
          {
            return back();
          }


         

         /*Rank List*/

         $this->data['Rank_list'] = DB::Select("


        select t1.*,
                  ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
                   from(



                    SELECT
                    u.id ,u.fname ,u.mname ,u.lname ,u.full_name,u.email ,
                    ecd.group_name,
                    ec.configuration_name,

                    sum(COALESCE(rd.weightage)) as get_marks_,
                    sum(COALESCE(rd.negative_marks)) as negative_marks,

                    sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,

                    if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
                    sum(if(rd.answer_status='c',1,0)) as get_correct,
                    sum(if(rd.answer_status='p',1,0))  as get_pertial_incorrect,
                    sum(if(rd.answer_status in('c','p','i'),1,0)) as attempted,
                    ecd.max_attempt_question as total_question,

                    sum(if(rd.answer_status='i',1,0))  as get_incorrect,

       
                    ecd.pass_marks,
                    rd.examination_configuration_details_id
                    ,rd.examination_id

                FROM
                    `adm_tran_result_details` AS rd
                JOIN adm_mst_examination_configuration_details AS ecd
                ON
                    ecd.examination_configuration_details_id = rd.examination_configuration_details_id
                JOIN adm_mst_examination_configuration ec ON
                    ec.examination_configuration_id = ecd.examination_configuration_id
                JOIN adm_tran_examination_question AS eq
                ON
                    eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
                JOIN ".$is_result_process_is_complete." AS se
                ON
                    se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
                JOIN users as u on u.id=rd.student_id and u.user_type = 's'    
                WHERE
                    rd.examination_id = ".$request->exam_id."
                GROUP BY
                    rd.student_id

                ORDER BY get_marks DESC) as t1

        ");

        
     
                if(count($this->data['Rank_list'])){

                  $my_rank_sql = DB::Select("
                  select t2.* from(
                  select t1.*,
                  ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
                   from(



                    SELECT
                    u.id ,u.fname ,u.mname ,u.lname ,u.email ,
                    ecd.group_name,
                    ec.configuration_name,

                    sum(COALESCE(rd.weightage)) as get_marks_,
                    sum(COALESCE(rd.negative_marks)) as negative_marks,

                    sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,

                    if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
                    sum(if(rd.answer_status='c',1,0)) as get_correct,
                    sum(if(rd.answer_status='p',1,0)) as get_pertial_correct,
                    sum(if(rd.answer_status in('c','p','i'),1,0)) as attempted,
                    ecd.max_attempt_question as total_question,

                    sum(if(rd.answer_status='i',1,0))  as get_incorrect,
                    ecd.pass_marks,
                    rd.examination_configuration_details_id
                    ,rd.examination_id

                    FROM
                        `adm_tran_result_details` AS rd
                    JOIN adm_mst_examination_configuration_details AS ecd
                    ON
                        ecd.examination_configuration_details_id = rd.examination_configuration_details_id
                    JOIN adm_mst_examination_configuration ec ON
                        ec.examination_configuration_id = ecd.examination_configuration_id
                    JOIN adm_tran_examination_question AS eq
                    ON
                        eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
                    JOIN ".$is_result_process_is_complete." AS se
                    ON
                        se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
                    JOIN users as u on u.id=rd.student_id and u.user_type = 's'    
                    WHERE
                        rd.examination_id = ".$request->exam_id."
                    GROUP BY
                        rd.student_id

                    ORDER BY get_marks DESC) as t1) as t2 where t2.id =".Auth::User()->id

                    );

                $this->data['my_rank'] = $my_rank = $my_rank_sql[0];

               





                //dd($this->data['my_rank']); 
                /*Get persentage*/
                $get_persentage = $my_rank->total_marks ? ($my_rank->get_marks /  $my_rank->total_marks * 100) : 0;

                //dd($get_persentage); 

                $get_persentage = round($get_persentage);

                /*Get Accuracy*/
                $get_accuracy =  $my_rank->attempted ?  $my_rank->get_correct * 100 / $my_rank->attempted : 0 ;

                $get_accuracy = round($get_accuracy); 

                /*Correct Persentage*/
                $correct_persentage = round($my_rank->get_correct*100/$exam_info[0]->max_attempt_question);

                $correct_persentage = round($correct_persentage); 



                /*In correct Persentage*/
                $incorrect_persentage = $my_rank->get_incorrect*100/$exam_info[0]->max_attempt_question;

                $incorrect_persentage = round($incorrect_persentage); 


                /*Not Attemp*/

                $not_atm_persentage = ($exam_info[0]->max_attempt_question - $my_rank->attempted)*100/$exam_info[0]->max_attempt_question;

                $not_atm_persentage = round($not_atm_persentage);


        $chartData = array(
          'analysisChart' => array(
            'labels' => ['Correct '.$correct_persentage.'%', 'Incorrect '.$incorrect_persentage.'%', 'Not Attempted '.$not_atm_persentage.'%'],
            'series' => [$correct_persentage, $incorrect_persentage, $not_atm_persentage],
            'correctValue' => $correct_persentage
          ),
          'accuracyChart' => array(
            'series' => [$get_accuracy],
          ),

          
        
          'percentileChart' => array(
            'series' => [$get_persentage],
          )
        );



        } 
        else
        {
          $this->data['exam_id'] = null;
        }


       /*My rank*/


        }
        else
        {
          $this->data['exam_id'] = NULL;
        }
      }

      $this->data['list_exam'] =ExaminationModel::getExamByProgramTermCourseUser($this->data['program_id'],$this->data['term_id'],$this->data['course_id']);
     // dd($this->data['list_exam']);
      $this->data['chartData'] = json_encode($chartData);

      return view(view_student.'.reports.exam', $this->data);
    }

    public function course_report(Request $request)
    {


        $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;

        $this->data['programs'] = ProgramModel::getStudentPrograms();
        $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);


        $chartData = [];

        if( $request->program_id && $request->term_id && $request->course_id)
        {


            /*individual question*/

            $result = DB::select("
                select 
                t2.examination_id
                ,t2.max_weightage
                ,t3.won_weightage
                ,t3.name
                ,cou.id
                ,cou.term_id
                ,cou.program_id
                ,ec.total_marks
                ,if(ec.total_marks,t3.won_weightage*100/ec.total_marks,t3.won_weightage) as marks_percentage
                ,t3.correct_answer
                
                ,t3.in_correct_answer
                ,ecd.max_attempt_question - sum(ecd.max_attempt_question) as not_attem
                
                ,sum(ecd.max_attempt_question) as total_number_question

                FROM

                (
                    
                    SELECT 
                    t1.examination_id
                    ,t1.assign_exam_student_id
                    ,max(t1.weightage) as max_weightage    
                        FROM(
                            SELECT
                            rd.examination_id
                            ,rd.assign_exam_student_id
                            ,sum(rd.weightage) as weightage
                            FROM
                            `adm_tran_result_details` as rd
                            GROUP BY rd.examination_id,rd.assign_exam_student_id
                        ) as t1

                    GROUP by t1.examination_id


                ) as t2
                JOIN 
                (
                SELECT
                rd.examination_id
                ,e.name   
                ,e.exam_configuration_id    
                ,rd.assign_exam_student_id
                ,sum(rd.weightage) as won_weightage
                ,sum(if(rd.answer_status='c',1,0)) as correct_answer
                 ,sum(if(rd.answer_status='i',1,0)) as in_correct_answer
                     -- ,sum(if(rd.answer_status,0,1)) as not_attem
                    ,sum(if(rd.answer_status in('c','p','i'),1,0)) as not_attem_pre
                    
               
                FROM
                `adm_tran_result_details` as rd
                JOIN adm_tran_examination as e on e.examination_id =rd.examination_id 
                -- JOIN adm_mst_examination_configuration_details as ecd on e.exam_configuration_id = ecd.examination_configuration_id   
                WHERE rd.student_id = ".Auth::User()->id."   
                GROUP BY rd.examination_id,rd.assign_exam_student_id
                ) as t3 on t3.examination_id = t2.examination_id
                JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = t3.exam_configuration_id and ec.exam_review_by_student = 'y'
                JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = ec.examination_configuration_id
                JOIN (

                    select p3.examination_configuration_id,if(count(distinct new_course_id)>1,'1','0') as problem_status
                    from
                    (
                    SELECT p2.examination_configuration_id,if(p2.course_id is null,-1,p2.course_id) as new_course_id
                    FROM `adm_mst_examination_configuration_details` as p1 
                    join adm_mst_examination_configuration_details as p2 on p1.examination_configuration_id = p2.examination_configuration_id
                    WHERE p1.course_id =".$request->course_id."
                    group by p2.examination_configuration_details_id
                    ) as p3
                    group by p3.examination_configuration_id

                ) as chk on chk.examination_configuration_id=ecd.examination_configuration_id and problem_status = 0

                JOIN courses as cou on cou.id = ecd.course_id

                WHERE cou.id =".$request->course_id."
                and cou.term_id=".$request->term_id."
                and cou.program_id = ".$request->program_id."
                GROUP by t3.examination_id;



            ");

            //dd($result);

            if(count($result)>0)
            {

                $this->data['result'] = $result;

                $maxMark = 0;

                //dd($result);

                foreach($result as $key=>$value)
                {


                    $maxMark = $maxMark < $value->max_weightage ?  $value->max_weightage  : $maxMark;

                    $xLabels[] = $value->name;
                    $highestMarks[] = $value->max_weightage;
                    $myMarks[] = $value->won_weightage;
                }



                /*Overal result*/

                $result1= DB::select("


                    select 
                    sum(t4.correct_answer) as correct_answer
                    ,sum(t4.in_correct_answer) as in_correct_answer
                    ,sum(t4.not_attem) as not_attem
                    ,sum(t4.total_number_question) as total_number_question
                    FROM
                    (
                    select 
                    t2.examination_id
                    ,t2.student_id
                    ,t2.max_weightage
                    ,t3.won_weightage
                    ,t3.name
                    ,cou.id
                    ,cou.term_id
                    ,cou.program_id
                    ,if(ec.total_marks,t3.won_weightage*100/ec.total_marks,t3.won_weightage) as marks_percentage
                    ,t3.correct_answer
                    
                    ,t3.in_correct_answer
                    ,t3.not_attem
                    
                    ,sum(ecd.max_attempt_question) as total_number_question
                    FROM
                    (
                    SELECT 
                    t1.examination_id
                    ,t1.assign_exam_student_id
                    ,t1.student_id    
                        
                    ,max(t1.weightage) as max_weightage    
                    FROM(
                    SELECT
                    rd.examination_id
                    ,rd.assign_exam_student_id
                    ,sum(rd.weightage) as weightage
                    ,rd.student_id        
                    FROM
                    `adm_tran_result_details` as rd
                    GROUP BY rd.examination_id,rd.assign_exam_student_id
                    ) as t1

                    GROUP by t1.examination_id) as t2
                    JOIN 
                    (
                    SELECT
                    rd.examination_id
                    ,e.name   
                    ,e.exam_configuration_id    
                    ,rd.assign_exam_student_id
                    ,sum(rd.weightage) as won_weightage
                    ,sum(if(rd.answer_status='c',1,0)) as correct_answer
                     ,sum(if(rd.answer_status='i',1,0)) as in_correct_answer
                        ,sum(if(rd.answer_status,0,1)) as not_attem
                        
                   
                    FROM
                    `adm_tran_result_details` as rd
                    JOIN adm_tran_examination as e on e.examination_id =rd.examination_id    
                    WHERE rd.student_id = ".Auth::User()->id."   
                    GROUP BY rd.examination_id,rd.assign_exam_student_id
                    ) as t3 on t3.examination_id = t2.examination_id
                    JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = t3.exam_configuration_id
                    JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = ec.examination_configuration_id


                    JOIN courses as cou on cou.id = ecd.course_id
                    WHERE cou.id =".$request->course_id."
                    and cou.term_id=".$request->term_id."
                    and cou.program_id = ".$request->program_id."
                    GROUP by t3.examination_id) as t4
                    GROUP by t4.student_id;

                ");

                $Correct =  $result1[0]->total_number_question != 0 ? round($result1[0]->correct_answer * 100/$result1[0]->total_number_question) :0;

                $in_Correct =  $result1[0]->total_number_question != 0 ? round($result1[0]->in_correct_answer * 100/$result1[0]->total_number_question) :0;
                $not_attem =  $result1[0]->total_number_question != 0 ? round($result1[0]->not_attem * 100/$result1[0]->total_number_question) :0;





                $chartData = array(
                    'lineChart' => array(

                        'maxMark' => $maxMark+10,
                        'xLabels' => $xLabels,
                        'highestMarks' => $highestMarks,
                        'myMarks' => $myMarks,
                     
                    ),
                    'analysisChart' => array(
                      'labels' => ['Correct '.$Correct.'%', 'Incorrect '.$in_Correct.'%', 'Not Attempted '.$not_attem.'%'],
                      'series' => [$Correct, $in_Correct, $not_attem],
                      'correctValue' => $Correct
                    ),
                    'accuracyChart' => array(
                      'series' => [$Correct],
                    ),
                    'percentileChart' => array(
                      'series' => [92],
                    )
                );

            } 

            else{
                $this->data['program_id'] =  NULL;
                $this->data['term_id'] = NULL;
                $this->data['course_id'] = NULL;
            }

        }


        $this->data['chartData'] = json_encode($chartData);
        return view(view_student.'.reports.course', $this->data);
    }

    public function exam_leaderboard_report(Request $request)
    {
      $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
      $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;


      if($request->program_id && $request->term_id && $request->course_id)
      {

        $result = DB::select("

        SELECT 
            student_data.*
        FROM (
            SELECT 
                DENSE_RANK() OVER(ORDER BY sub.weightage DESC) AS student_rank,
                sub.examination_id,
                sub.assign_exam_student_id,
                sub.weightage,
                sub.student_id,
                sub.fname,
                sub.mname,
                sub.lname
            FROM (
                SELECT
                    rd.examination_id, 
                    rd.assign_exam_student_id, 
                    SUM(rd.weightage) AS weightage, 
                    rd.student_id,  
                    u.fname, 
                    u.mname, 
                    u.lname
                FROM `adm_tran_result_details` AS rd
                JOIN adm_mst_examination_configuration_details AS ecd 
                    ON rd.examination_configuration_details_id = ecd.examination_configuration_details_id
                JOIN (
                    SELECT 
                        p3.examination_configuration_id, 
                        IF(COUNT(DISTINCT new_course_id) > 1, '1', '0') AS problem_status
                    FROM (
                        SELECT 
                            p2.examination_configuration_id, 
                            IF(p2.course_id IS NULL, -1, p2.course_id) AS new_course_id
                        FROM `adm_mst_examination_configuration_details` AS p1 
                        JOIN adm_mst_examination_configuration_details AS p2 
                            ON p1.examination_configuration_id = p2.examination_configuration_id
                        WHERE p1.course_id = ".$request->course_id."
                        GROUP BY p2.examination_configuration_details_id
                    ) AS p3
                    GROUP BY p3.examination_configuration_id
                ) AS chk 
                ON chk.examination_configuration_id = ecd.examination_configuration_id 
                AND problem_status = 0
                JOIN users AS u 
                    ON u.id = rd.student_id 
                    AND u.user_type = 's'
                GROUP BY rd.student_id, rd.examination_id, rd.assign_exam_student_id, u.fname, u.mname, u.lname
            ) AS sub
            JOIN adm_tran_examination AS e 
                ON e.examination_id = sub.examination_id
            JOIN adm_mst_examination_configuration AS ec 
                ON ec.examination_configuration_id = e.exam_configuration_id 
                AND ec.exam_review_by_student = 'y'
            JOIN adm_mst_examination_configuration_details AS ecd 
                ON ecd.examination_configuration_id = ec.examination_configuration_id
            JOIN (
                SELECT 
                    p3.examination_configuration_id, 
                    IF(COUNT(DISTINCT new_course_id) > 1, '1', '0') AS problem_status
                FROM (
                    SELECT 
                        p2.examination_configuration_id, 
                        IF(p2.course_id IS NULL, -1, p2.course_id) AS new_course_id
                    FROM `adm_mst_examination_configuration_details` AS p1 
                    JOIN adm_mst_examination_configuration_details AS p2 
                        ON p1.examination_configuration_id = p2.examination_configuration_id
                    WHERE p1.course_id = ".$request->course_id."
                    GROUP BY p2.examination_configuration_details_id
                ) AS p3
                GROUP BY p3.examination_configuration_id
            ) AS chk 
            ON chk.examination_configuration_id = ec.examination_configuration_id 
            AND problem_status = 0
            JOIN courses AS cou 
                ON cou.id = ecd.course_id
            WHERE cou.id = ".$request->course_id."
            AND cou.term_id = ".$request->term_id."
            AND cou.program_id = ".$request->program_id."
        ) AS student_data
        GROUP BY student_data.student_id
        ORDER BY student_data.student_rank;
        ");
        // dd($result);


        /*My result*/


        $result_my = DB::select("
        SELECT
            t2.*,
            sum(ecd.total_marks) as total_marks
        FROM
        (
            SELECT 
                ROW_NUMBER() OVER(ORDER BY t1.weightage desc) student_rank,
                t1.*,
                e.exam_configuration_id
            FROM
            (
                SELECT
                    rd.examination_id,
                    rd.assign_exam_student_id,
                    sum(rd.weightage) as weightage,
                    rd.student_id,
                    u.fname,
                    u.mname,
                    u.lname
                FROM
                    `adm_tran_result_details` as rd
                JOIN adm_mst_examination_configuration_details as ecd 
                    ON rd.examination_configuration_details_id = ecd.examination_configuration_details_id
                JOIN (
                    SELECT 
                        p3.examination_configuration_id,
                        if(count(distinct new_course_id)>1,'1','0') as problem_status
                    FROM
                    (
                        SELECT 
                            p2.examination_configuration_id,
                            if(p2.course_id is null,-1,p2.course_id) as new_course_id
                        FROM `adm_mst_examination_configuration_details` as p1 
                        JOIN adm_mst_examination_configuration_details as p2 
                            ON p1.examination_configuration_id = p2.examination_configuration_id
                        WHERE p1.course_id = ".$request->course_id."
                        GROUP BY p2.examination_configuration_details_id
                    ) as p3
                    GROUP BY p3.examination_configuration_id
                ) as chk 
                    ON chk.examination_configuration_id=ecd.examination_configuration_id 
                    AND problem_status = 0
                JOIN users as u 
                    ON u.id = rd.student_id 
                    AND u.user_type = 's'
                GROUP BY rd.student_id, rd.examination_id, rd.assign_exam_student_id, u.fname, u.mname, u.lname
            ) as t1
            JOIN adm_tran_examination as e 
                ON e.examination_id = t1.examination_id
            ORDER BY student_rank
        ) as t2
        JOIN adm_mst_examination_configuration as ec 
            ON ec.examination_configuration_id = t2.exam_configuration_id
        JOIN adm_mst_examination_configuration_details as ecd 
            ON ecd.examination_configuration_id = ec.examination_configuration_id
        JOIN courses as cou 
            ON cou.id = ecd.course_id
        WHERE cou.id = ".$request->course_id."
        AND cou.term_id = ".$request->term_id."
        AND cou.program_id = ".$request->program_id."
        AND t2.student_id = ".Auth::User()->id."
        GROUP BY t2.student_id, t2.examination_id, t2.assign_exam_student_id
        ");

        // dd($result_my);

        if (isset($result_my[0])) {
            $this->data['result_my'] = $result_my[0];
        } else {
            $this->data['result_my'] = null;
        }
             

        if(count($result) > 0)
        {
            $this->data['result_list'] = $result;
        }
        else
        {

            $this->data['program_id'] =  NULL;
            $this->data['term_id'] = NULL;
            $this->data['course_id'] = NULL;
        }

        


      }
      
      $this->data['programs'] = ProgramModel::getStudentPrograms();
      $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);
      return view(view_student.'.reports.exam_leaderboard', $this->data);
    }

    public function term_report(Request $request)
    {
      $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
      $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      
      $this->data['programs'] = ProgramModel::getStudentPrograms();
      $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);

      $this->data['reports_result'] = null;

      if($request->program_id && $request->term_id)
      {

        $sql = DB::select("

            SELECT
            t5.user_id,
            t5.term_id,
            t5.course_id,
            t5.title,
            t5.course_code,
            t5.total_content,
            t5.total_percentage,
            t5.contain_read_count,
            t5.total_red_performance,
            t5.total_red_performance_percentage,

            count(t4.examination_id) as total_exam,
            count(t4.start_time) as total_attemp_exam,
            t5.total_asessment,
            t5.total_attemp_asessment,
            t5.total_quize,
            t5.total_attemp_quize
            FROM


            (


            SELECT
            t3.`user_id`
            ,t3.`term_id`
            ,t3.course_id
            ,t3.title
            ,t3.course_code
            ,COALESCE(t3.total_content,0) as total_content
            ,COALESCE(t3.total_percentage,0) as total_percentage
            ,COALESCE(t3.contain_read_count,0) as contain_read_count
            ,COALESCE(t3.total_red_performance,0) as total_red_performance
            ,COALESCE(t3.total_red_performance_percentage,0) as total_red_performance_percentage
            ,t3.exam_type
         
            ,sum(t3.asessment) as total_asessment
            ,sum(t3.attemp_asessment) as total_attemp_asessment
            ,sum(t3.quize) as total_quize
            ,sum(t3.attemp_quize) as total_attemp_quize
              
            FROM
            (



            select
            t1.*
            ,t2.exam_type
            
            ,if(t2.exam_type = 'a',1,0) as asessment
            ,if(t2.exam_type = 'q',1,0) as quize
                  
            
            ,if(t2.exam_type = 'a' and t2.start_time is not null,1,0) as attemp_asessment
            ,if(t2.exam_type = 'q' and t2.start_time is not null,1,0) as attemp_quize      
                  
            ,t2.examination_id
            ,t2.examination_name_id

            ,t2.student_id
            ,t2.start_time
            ,t2.end_at
            FROM
            (

                SELECT
                    
                    cs.`course_student_id`
                    ,cs.`course_id`
                    ,cc.`media_content`
                    ,cs.`section_id`
                    ,cs.`user_id`
                    ,cs.`term_id`
                    ,c.title
                    ,c.course_code
                    ,count(cc.course_content_id) as total_content
                    ,count(cc.course_content_id) * 100 as total_percentage
                    ,count(csp.course_student_performance_id) as contain_read_count
                    ,sum(csp.performance_percentage) as total_red_performance
                    ,sum(csp.performance_percentage) /count(cc.course_content_id) as total_red_performance_percentage 
                    
                    
                FROM
                    `adm_tran_course_student` as cs
                    JOIN courses as c on cs.course_id = c.id
                    JOIN adm_tran_course_structure as cstr on cstr.course_id = c.id AND 
                    (cs.section_id = cstr.section_id or cstr.section_id is null)

                    LEFT JOIN adm_tran_course_structure_content_session as cscs on cscs.course_structure_id = cstr.course_structure_id and cscs.course_content_id is not null
                    left JOIN adm_tran_course_content as cc on cc.course_content_id = cscs.course_content_id
                    LEFT JOIN adm_tran_course_student_performance as csp on csp.course_structure_content_session_id = cscs.course_structure_content_session_id and cs.user_id = csp.student_id
                    
                WHERE
                   
                    c.term_id=".$request->term_id."
                   and c.program_id=".$request->program_id."
                   and cc.course_content_id is not null
                   and cs.`user_id` = ".Auth::User()->id."
                   GROUP by cs.course_student_id
               ) as t1
               
                left JOIN
                (
                    SELECT
                    e.exam_type
                    ,e.examination_id
                    ,e.examination_name_id
                    ,ecd.course_id
                    ,aes.student_id
                    ,aes.start_time
                    ,aes.end_at
                    FROM
                    `adm_tran_examination` as e
                    JOIN adm_tran_course_content as cc on cc.media_content = e.examination_id    

                    JOIN adm_mst_examination_configuration as ec on e.exam_configuration_id=ec.examination_configuration_id 

                    JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = ec.examination_configuration_id and ecd.course_id is not null


                    JOIN adm_tran_assign_exam_student as aes on aes.examination_id = e.examination_id
                   
                ) as t2 on t1.course_id = t2.course_id  and t1.user_id = t2.student_id

                        
            ) AS t3
            WHERE
                t3.course_id IS NOT NULL AND t3.user_id IS NOT NULL
            GROUP BY
                t3.user_id,
                -- t3.exam_type,
                t3.course_id
                
             ) as t5

             LEFT JOIN(
                SELECT
                    e.exam_type, 
                    e.examination_id,
                    e.examination_name_id,
                    ecd.course_id, 
                    aes.student_id, 
                    aes.start_time, 
                    aes.end_at 
                FROM
                    `adm_tran_examination` AS e
                    -- JOIN adm_tran_course_content as cc on cc.media_content = e.examination_id 
                JOIN adm_mst_examination_configuration AS ec
                ON
                    e.exam_configuration_id = ec.examination_configuration_id
                JOIN adm_mst_examination_configuration_details AS ecd
                ON
                    ecd.examination_configuration_id = ec.examination_configuration_id
                JOIN adm_tran_assign_exam_student AS aes
                ON
                    aes.examination_id = e.examination_id
                    
                 JOIN adm_tran_course_student as cs on cs.course_id = ecd.course_id and aes.student_id = cs.user_id and cs.user_id = ".Auth::User()->id." 
                    WHERE e.exam_type = 'e'
                  GROUP by e.examination_id 
            ) AS t4
            ON
                
                t5.course_id = t4.course_id  AND t5.user_id = t4.student_id
                GROUP BY t5.course_id;

        ");

        $this->data['reports_result'] = $sql;

        //dd($this->data['reports_result']);

        if(count($this->data['reports_result'])==0)
        {
            return back();
        }

      }


    
      return view(view_student.'.reports.term', $this->data);
    }

    public function attendance_report(Request $request)
    {
        // dd(123);
        $this->data['programs'] = ProgramModel::getStudentPrograms();
        $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);

        $program = $this->data['programs']->first();
        $terms = $this->data['terms']->first();

        $program_id = isset($request->program_id) ? $request->program_id : $program->program_id;
        $term_id = isset($request->term_id) ? $request->term_id : $terms->term_id;

        $this->data['program_id'] = $program_id; //$program_id = isset($request->program_id) ? $request->program_id : NULL;
        $this->data['term_id'] = $term_id; //=  isset($request->term_id) ? $request->term_id : NULL;


      if($program_id && $term_id)
      {
        // dd(123);


        /*$sql = DB::select('
        SELECT
        t1.title
        ,t1.course_code
        ,t1.id
        ,t1.attendence_type
        ,count(t1.date) as total_class
        ,sum(t1.prasent) as prasent
        ,sum(t1.absent) as absent
        ,sum(t1.no_mark) as no_mark

        FROM
        (

        SELECT
            r.routine_id
            ,c.title
            ,c.course_code
            ,c.id
            ,sa.attendence_type
            ,IF(COALESCE(sa.attendence_type) = 1,1,0) prasent
            ,IF(COALESCE(sa.attendence_type) = 0,1,0) absent
            ,IF(sa.attendence_type,0,1) no_mark
            ,r.date
        FROM
            `adm_tran_routine121212` as r
            Join adm_tran_routine_header as rh on rh.routine_header_id = r.routine_header_id

            JOIN courses as c on c.id=r.course_id
            LEFT JOIN adm_trn_student_attendence as sa on sa.routine_id = r.routine_id 
            and sa.student_id = '.Auth::User()->id.'
        WHERE
            NOW() >= r.`date` and c.program_id = '.$program_id.' and c.term_id = '.$term_id.' and rh.is_deleted = "n") as t1
            GROUP BY t1.id;

        ');*/

       $sql = DB::select('SELECT
        r.routine_id,
        c.title,
        c.course_code,
        c.id,
        COUNT(
            if(sa.attendence_type = "1",
            1,
            null)
        ) prasent,
        COUNT(
            IF(COALESCE(sa.attendence_type) = "0",
            1,
            null)
        ) absent,
       	COUNT(sa.student_attendence_id) as total_class
        FROM
            `adm_tran_routine` AS r
        JOIN adm_tran_routine_header AS rh
        ON
            rh.routine_header_id = r.routine_header_id
        JOIN courses AS c
        ON
            c.id = r.course_id
        LEFT JOIN adm_trn_student_attendence AS sa
        ON
            sa.routine_id = r.routine_id AND sa.student_id = '.Auth::User()->id.'
        WHERE
            NOW() >= r.`date` AND c.program_id = '.$program_id.' AND c.term_id = '.$term_id.' 
            GROUP BY c.id;');

        $this->data['result_list'] = $sql;





        $sql_overall = DB::select('SELECT
        r.routine_id,
        c.title,
        c.course_code,
        c.id,
        COUNT(
            IF(sa.attendence_type = "1",
            1,
            null)
        ) prasent,
        COUNT(
            IF(COALESCE(sa.attendence_type) = "0",
            1,
            null)
        ) absent,
       	COUNT(sa.student_attendence_id) as total_class
        FROM
            `adm_tran_routine` AS r
        JOIN adm_tran_routine_header AS rh
        ON
            rh.routine_header_id = r.routine_header_id
        JOIN courses AS c
        ON
            c.id = r.course_id
        LEFT JOIN adm_trn_student_attendence AS sa
        ON
            sa.routine_id = r.routine_id AND sa.student_id = '.Auth::User()->id.'
        WHERE
            NOW() >= r.`date` AND c.program_id = '.$program_id.' AND c.term_id = '.$term_id);

        // dd($sql_overall);
        $this->data['sql_overall'] = $sql_overall[0];

        if($sql_overall[0]->prasent == 0)
        {
            return back();
        }


        }


       



      
      return view(view_student.'.reports.attendance', $this->data);
    }

}