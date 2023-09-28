<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Auth;
use DB;

use App\Course;
use App\ProgramModel;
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

      $this->data['programs'] = ProgramModel::getStudentPrograms();
      $this->data['terms'] = Terms::getStudentTerms();
      $chartData = array();
      /*Data*/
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
            c.start_time,
            c.end_at,
            c.name,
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
      
        if(count($exam_info)){

          $this->data['exam_info'] = $exam_info[0];

         /*Rank List*/

         $this->data['Rank_list'] = DB::Select("
          select t1.*,
          ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
           from(



            SELECT
            u.id ,u.fname ,u.mname ,u.lname ,u.email ,
            ecd.group_name,
            ec.configuration_name,
         
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_marks,
            IF(
                ecd.question_marks,
                ecd.question_marks * ecd.max_attempt_question,
                SUM(COALESCE(eq.weightage))
            ) AS total_marks,
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_correct,
            SUM(
                IF(se.is_student_answered = 'n', 1, 0)
            ) AS not_attempted,
            ecd.max_attempt_question AS total_question,
            SUM(
                IF(se.is_student_answered = 'y', 1, 0)
            ) - SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_incorrect,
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
        JOIN adm_tran_student_examination AS se
        ON
            se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
        JOIN users as u on u.id=rd.student_id    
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
            
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_marks,
            IF(
                ecd.question_marks,
                ecd.question_marks * ecd.max_attempt_question,
                SUM(COALESCE(eq.weightage))
            ) AS total_marks,
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_correct,
            SUM(
                IF(se.is_student_answered = 'n', 1, 0)
            ) AS not_attempted,
            ecd.max_attempt_question AS total_question,
            SUM(
                IF(se.is_student_answered = 'y', 1, 0)
            ) - SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_incorrect,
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
        JOIN adm_tran_student_examination AS se
        ON
            se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
        JOIN users as u on u.id=rd.student_id    
        WHERE
            rd.examination_id = ".$request->exam_id."
        GROUP BY
            rd.student_id

        ORDER BY get_marks DESC) as t1) as t2 where t2.id =".Auth::User()->id

                );

         $this->data['my_rank'] = $my_rank = $my_rank_sql[0];

        //dd($this->data['my_rank']); 
        /*Get persentage*/
        $get_persentage = $my_rank->total_marks ? ($my_rank->get_marks / $my_rank->total_marks * 100) : 0; 

        /*Get Accuracy*/
        $get_accuracy = ($my_rank->total_question - $my_rank->not_attempted) ? ($my_rank->get_correct * 100) / ($my_rank->total_question - $my_rank->not_attempted)  : 0; 

        /*Correct Persentage*/
        $correct_persentage = $my_rank->get_correct*100/$my_rank->total_question;



        /*In correct Persentage*/
        $incorrect_persentage = $my_rank->get_incorrect*100/$my_rank->total_question;


        /*Not Attemp*/

        $not_atm_persentage = $my_rank->not_attempted*100/$my_rank->total_question;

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
      $this->data['chartData'] = json_encode($chartData);
      return view(view_student.'.reports.exam', $this->data);
    }

    public function course_report(Request $request)
    {
      $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
      $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;

      $this->data['programs'] = ProgramModel::getStudentPrograms();
      $this->data['terms'] = Terms::getStudentTerms();

      $chartData = array(
        'lineChart' => array(
          'maxMark' => 400,
          'xLabels' => ['Exam 01', 'Exam 02', 'Exam 03', 'Quiz 01', 'Quiz 02', 'Exam 04', 'Exam 05'],
          'highestMarks' => ['285', '260', '270', '250', '290', '245', '156'],
          'myMarks' => ['85', '60', '240', '50', '90', '45', '56'],
        ),
        'analysisChart' => array(
          'labels' => ['Correct 50%', 'Incorrect 10%', 'Not Attempted 40%'],
          'series' => [50, 10, 40],
          'correctValue' => 50
        ),
        'accuracyChart' => array(
          'series' => [78],
        ),
        'percentileChart' => array(
          'series' => [92],
        )
      );
      $this->data['chartData'] = json_encode($chartData);
      return view(view_student.'.reports.course', $this->data);
    }

    public function exam_leaderboard_report(Request $request)
    {
      $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
      $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
      
      $this->data['programs'] = ProgramModel::getStudentPrograms();
      $this->data['terms'] = Terms::getStudentTerms();
      return view(view_student.'.reports.exam_leaderboard', $this->data);
    }

    public function term_report(Request $request)
    {
      $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
      $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      
      $this->data['programs'] = ProgramModel::getStudentPrograms();
      $this->data['terms'] = Terms::getStudentTerms();

      dd();

      return view(view_student.'.reports.term', $this->data);
    }

    public function attendance_report(Request $request)
    {


      $this->data['program_id'] = $program_id = isset($request->program_id) ? $request->program_id : NULL;
      $this->data['term_id'] = $term_id=  isset($request->term_id) ? $request->term_id : NULL;
      
      $this->data['programs'] = ProgramModel::getStudentPrograms();
      $this->data['terms'] = Terms::getStudentTerms();



      if($program_id && $term_id)
      {



        $sql = DB::select('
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
            ,IF(sa.attendence_type = 1,1,0) prasent
            ,IF(sa.attendence_type = 1,0,0) absent
            ,IF(sa.attendence_type,0,1) no_mark
            ,r.date
        FROM
            `adm_tran_routine` as r
            JOIN courses as c on c.id=r.course_id
            LEFT JOIN adm_trn_student_attendence as sa on sa.routine_id = r.routine_id 
            and sa.student_id = '.Auth::User()->id.'
        WHERE
            NOW() >= r.`date` and c.program_id = '.$program_id.' and c.term_id = '.$term_id.') as t1
            GROUP BY t1.id;

        ');

        $this->data['result_list'] = $sql;



        $sql_overall = DB::select('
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
            ,IF(sa.attendence_type = 1,1,0) prasent
            ,IF(sa.attendence_type = 1,0,0) absent
            ,IF(sa.attendence_type,0,1) no_mark
            ,r.date
        FROM
            `adm_tran_routine` as r
            JOIN courses as c on c.id=r.course_id
            LEFT JOIN adm_trn_student_attendence as sa on sa.routine_id = r.routine_id 
            and sa.student_id = '.Auth::User()->id.'
        WHERE
            NOW() >= r.`date` and c.program_id = '.$program_id.' and c.term_id = '.$term_id.') as t1;

        ');

        $this->data['sql_overall'] = $sql_overall[0];

        }






      
      return view(view_student.'.reports.attendance', $this->data);
    }

}