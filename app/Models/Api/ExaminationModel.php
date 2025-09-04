<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use DB;
use Illuminate\Support\Facades\URL;

use App\AssignExamStudentModel;
use App\StudentExaminationModel;
use App\StudentExaminationFinalModel;
use App\StudentExaminationOptionModel;
use App\StudentExaminationOptionFinalModel;
use App\StudentExaminationMatchingOptionModel;
use App\StudentExaminationMatchingOptionFinalModel;
use App\Models\IndGradeBook;
use App\ExaminationResultDetailsModel;

use App\Helpers\ImageHelper;

class ExaminationModel extends Model
{
  protected $table = 'adm_tran_examination';
  protected $primaryKey = 'examination_id';

  public Static function getExaminations($user_id, $user_type='s', $programId, $semesterId, $termId, $courseId=NULL, $examTypes, $page, $limit)
  {
    $exam_id = null;
    $current_datetime = date('Y-m-d H:i:s');
    if($user_type == 's')
    {
      $data =   DB::table('adm_tran_examination as exm')
                          ->join("adm_tran_assign_exam_student as asgn_exm", "asgn_exm.examination_id", "=", "exm.examination_id")

                          ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

                            $join->on('elps.examination_id', '=', 'asgn_exm.examination_id')
                        
                              ->orOn('elps.course_structure_content_session_id', '=', 'asgn_exm.course_structure_content_session_id');
                        
                              //->orOn('elps.routine_lesson_plan_session_id', '=', 'asgn_exm.routine_lesson_plan_session_id')                        
                              //->orOn('elps.course_survey_header_id', '=', 'asgn_exm.course_survey_header_id');
                        
                            })


                          ->join("adm_mst_examination_name", "adm_mst_examination_name.examination_name_id", "=", "exm.examination_name_id")
                          ->join("adm_mst_examination_configuration as exm_config", "exm_config.examination_configuration_id", "=", "exm.exam_configuration_id")
                          ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'exm_config.examination_configuration_id')
                          ->leftjoin('courses as c', 'c.id', 'ecd.course_id')
                          ->leftjoin('adm_trn_term as t', 't.term_id', 'c.term_id')
                          ->leftJoin('adm_mst_university_program_course as pc','pc.mst_courses_id', 'c.mst_courses_id')
                          ->leftJoin('adm_mst_university_program as up', 'up.university_program_id','pc.university_program_id')

                          
                          ->leftJoin('adm_tran_course_content as cc','cc.media_content','exm.examination_id')
                          ->leftJoin('adm_tran_course_structure_content_session AS cscs','cscs.course_content_id','cc.course_content_id')

                          // ->leftjoin('adm_mst_examination_lesson_plan as elp', function($join) use($exam_id) {
                          //   $join->on('elp.examination_lesson_plan_id','elps.examination_lesson_plan_id')
                          //   ->where('elp.examination_id', $exam_id);
                          // })

                          ->whereRaw("(cc.course_content_id IS NULL OR cscs.is_active = 'y')")

                          ->whereIn('exm.exam_type', $examTypes)

                          // ->where(function ($query) {
                          //   $query->where(function ($subQuery) {
                          //       $subQuery->whereIn('exm.exam_type', ['q', 'a'])
                          //               ->where('cscs.is_active', 'y')->orWhereNotNull('asgn_exm.routine_lesson_plan_session_id');
                          //   })
                          //   ->orWhere('exm.exam_type', 'e');
                          // })


                          ->where('asgn_exm.student_id', $user_id);


                          $data = $data->selectRaw("exm.examination_id, 
                          exm.exam_method,
                          t.term_name, 
                          exm.exam_configuration_id, 
                          exm.name as exam_name, 
                          elps.start_time, 
                          exm.have_grace_time, 
                          exm.grace_time, 
                          elps.end_time as end_at, 
                          exm.is_fixed_end_time, 
                          exm.instruction, 
                          exm.result_publish_type, 
                          exm.publish_time, 
                          c.id as course_id, 
                          c.title as course_name, 
                          cscs.course_structure_content_session_id,
                          up.name as program_name,
                          asgn_exm.assign_exam_student_id,
                          asgn_exm.start_time as exam_start_time, 
                          asgn_exm.is_paused, 
                          COALESCE(asgn_exm.time_elapsed,0) as time_elapsed, 
                          asgn_exm.end_at as exam_end_at,
                          IFNULL(exm.duration,TIMESTAMPDIFF(minute, elps.start_time, elps.end_time)) as duration,

                          IF(exm.duration, least((exm.duration-COALESCE(asgn_exm.total_time_elapsed,0)), TIMESTAMPDIFF(minute, '".$current_datetime."', elps.end_time)), (TIMESTAMPDIFF(minute, '".$current_datetime."', elps.end_time) - COALESCE(asgn_exm.total_time_elapsed,0))) as duration_pending,
                          adm_mst_examination_name.name,exm.exam_type,exm_config.total_marks,exm.result_process_status");

      $data = $data->selectRaw(
        "CASE 
        
        WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND exm.grace_time IS NULL AND '".$current_datetime."' BETWEEN elps.start_time AND elps.end_time) THEN 'yet_to_start'
        
        WHEN(asgn_exm.start_time IS NOT NULL AND asgn_exm.end_at IS NULL AND exm.grace_time IS NULL AND '".$current_datetime."' BETWEEN elps.start_time AND elps.end_time) THEN 'resume_exam'

        WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND exm.grace_time IS NOT NULL AND '".$current_datetime."' BETWEEN elps.start_time AND DATE_ADD(elps.start_time,INTERVAL exm.grace_time MINUTE)) THEN 'yet_to_start' 
        
        WHEN(elps.start_time > '".$current_datetime."') THEN 'upcoming' 
        
        WHEN(elps.start_time < '".$current_datetime."' AND asgn_exm.end_at IS NOT NULL) THEN 'completed' 
        
        WHEN(asgn_exm.start_time IS NULL AND exm.grace_time IS NULL AND elps.end_time < '".$current_datetime."') THEN 'expired' 
        
        WHEN(asgn_exm.start_time IS NULL AND exm.grace_time IS NOT NULL AND DATE_ADD(elps.start_time,INTERVAL exm.grace_time MINUTE) < '".$current_datetime."') THEN 'expired'
        END AS exam_status"
      
      );

      $data = $data->orderBy('elps.start_time', 'DESC');
      $data = $data->groupBy('exm.examination_id');

      
      $temp_data = $data->get();
      $result['total_record'] = $temp_data->count();
      $data = $data->limit($limit)->offset(($page - 1) * $limit);
      $result['examLists'] = $data->get();

      //dd($result['examLists']); 
      return $result;
    }
    else
    {
      $data = DB::table('adm_tran_examination')
                ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
                ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
                
               
                ->leftjoin('adm_tran_assign_exam_teacher AS et', function ($join) use ($user_id) {
                    $join->on('et.examination_id', '=', 'adm_tran_examination.examination_id')
                        ->where('et.teacher_id', '=', $user_id);
                }) // As discussed all the exam which is not assigned with teacher will be listed here. (Like: Quiz)

                ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

                  $join->on('elps.examination_id', '=', 'adm_tran_examination.examination_id')
              
                    ->orOn('elps.course_structure_content_session_id', '=', 'et.course_structure_content_session_id');
              
                    //->orOn('elps.routine_lesson_plan_session_id', '=', 'asgn_exm.routine_lesson_plan_session_id')                        
                    //->orOn('elps.course_survey_header_id', '=', 'asgn_exm.course_survey_header_id');
              
                  })

                
                  
                ->leftJoin(DB::raw('(
                    SELECT 
                        tc_al.examination_id, 
                        GROUP_CONCAT(DISTINCT `paper_checking_status` SEPARATOR ", ") AS _status 
                    FROM adm_tran_assign_exam_teacher_student AS tc_al 
                    GROUP BY tc_al.examination_id
                ) as t_s_status'), 't_s_status.examination_id', '=', 'adm_tran_examination.examination_id')
                ->leftJoin('courses as c', 'c.id', '=', 'ecd.course_id')
                ->leftjoin('adm_trn_term as t', 't.term_id', 'c.term_id')
                ->leftJoin('adm_mst_university_program_course as pc', 'pc.mst_courses_id', '=', 'c.mst_courses_id')
                ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'pc.university_program_id')
                ->leftJoin(DB::raw('(
                    SELECT 
                        aes.examination_id AS exam 
                    FROM adm_trn_course_user AS cu 
                    JOIN adm_tran_course_student AS cs ON cu.course_id = cs.course_id AND cu.section_id = cs.section_id 
                    JOIN adm_tran_assign_exam_student AS aes ON aes.student_id = cs.user_id 
                    WHERE cu.user_id = '.$user_id.' 
                    GROUP BY exam
                ) as t1'), 't1.exam', '=', 'adm_tran_examination.examination_id')
                ->whereNotNull('t1.exam')
                ->groupBy('adm_tran_examination.examination_id')
                ->select(
                    'ec.examination_configuration_id',
                    'adm_tran_examination.examination_id',
                    'adm_tran_examination.name as exam_name',
                    'elps.start_time',
                    'elps.end_time as end_at',
                    'adm_tran_examination.exam_type',
                    'adm_tran_examination.exam_method',
                    't.term_name',
                    'ec.pass_marks',
                    'c.id as course_id',
                    'c.title as course_name',
                    'up.name as program_name',
                    'adm_tran_examination.result_publish_type',
                    'adm_tran_examination.result_process_status',
                    DB::raw("CASE WHEN t_s_status._status = 'n' THEN 'Incomplete' WHEN t_s_status._status = 'c' THEN 'completed' ELSE 'Unmarked' END as is_active"),
                    DB::raw('SUM(ec.total_marks) as total_marks'),
                    DB::raw('SUM(ec.duration) as duration'),
                    DB::raw("CASE 
                                WHEN elps.start_time > '$current_datetime' THEN 'upcoming'
                                WHEN elps.start_time < '$current_datetime' AND elps.end_time < '$current_datetime' THEN 'completed'
                                WHEN elps.start_time < '$current_datetime' AND elps.end_time > '$current_datetime' THEN 'Ongoing'
                            END as exam_status")
                );
      $result['total_record'] = $data->count();
      $data = $data->limit($limit)->offset(($page - 1) * $limit);
      $result['examLists'] = $data->get();
      //dd($result['examLists']);
      return $result;
    }
  }

  public Static function getTestGuardSchedules($Auth, $page, $limit)
  {
    $data = DB::table('adm_tran_examination AS e')
    ->select(
        'e.examination_id',
        'e.name',
        'e.exam_type',
        'elps.start_time',
        'elps.end_time',
        DB::raw('IFNULL(e.duration, TIMESTAMPDIFF(MINUTE, elps.start_time, elps.end_time)) AS duration'),
        DB::raw('COUNT(aes.assign_exam_student_id) AS allocated_students')
    )
    ->join('adm_mst_examination_configuration AS ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
    ->join('adm_test_gurd_exam_center AS tgec', 'tgec.examination_id', '=', 'e.examination_id')
    ->join('adm_tran_venue AS v', 'v.account_struct_id', '=', 'tgec.academic_struct_id')
    ->leftJoin('adm_tran_assign_exam_student AS aes', function($join) {
        $join->on('aes.examination_id', '=', 'e.examination_id')
             ->on('v.venue_id', '=', 'aes.venue_id');
    })
    ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

      $join->on('elps.examination_id', '=', 'aes.examination_id')

           ->orOn('elps.course_structure_content_session_id', '=', 'aes.course_structure_content_session_id')

           ->orOn('elps.routine_lesson_plan_session_id', '=', 'aes.routine_lesson_plan_session_id')

           ->orOn('elps.course_survey_header_id', '=', 'aes.course_survey_header_id');

     })
    ->leftJoin('users AS u', function($join) {
        $join->on('u.id', '=', 'aes.student_id')
             ->where('u.user_type', '=', 's');
    })
    ->where('ec.is_testgurad', 'y')
    //->where('e.end_at', '>=', DB::raw('NOW()'))
    ->where('e.end_at', '>=', DB::raw('CURRENT_DATE()'))
    ->where('tgec.academic_struct_id', $Auth->last_login_auth_struct)
    ->groupBy('e.examination_id');
    $result['total_record'] = $data->count();
    $data = $data->limit($limit)->offset(($page - 1) * $limit);
    $result['schedules'] = $data->get();
    return $result;
  }

  public Static function getTestGuardSchedule($Auth, $exam_id)
  {
    $data = DB::table('adm_tran_examination AS e')
    ->select(
        'e.examination_id',
        'e.name',
        'e.exam_type',
        'elps.start_time',
        'elps.end_time',
        DB::raw('IFNULL(e.duration, TIMESTAMPDIFF(MINUTE, elps.start_time, elps.end_time)) AS duration'),
        DB::raw('COUNT(aes.assign_exam_student_id) AS allocated_students')
    )
    ->join('adm_mst_examination_configuration AS ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
    ->join('adm_test_gurd_exam_center AS tgec', 'tgec.examination_id', '=', 'e.examination_id')
    ->join('adm_tran_venue AS v', 'v.account_struct_id', '=', 'tgec.academic_struct_id')
    ->leftJoin('adm_tran_assign_exam_student AS aes', function($join) {
        $join->on('aes.examination_id', '=', 'e.examination_id')
             ->on('v.venue_id', '=', 'aes.venue_id');
    })
    ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

      $join->on('elps.examination_id', '=', 'aes.examination_id')

           ->orOn('elps.course_structure_content_session_id', '=', 'aes.course_structure_content_session_id')

           ->orOn('elps.routine_lesson_plan_session_id', '=', 'aes.routine_lesson_plan_session_id')

           ->orOn('elps.course_survey_header_id', '=', 'aes.course_survey_header_id');

    })
    ->leftJoin('users AS u', function($join) {
        $join->on('u.id', '=', 'aes.student_id')
             ->where('u.user_type', '=', 's');
    })
    ->where('e.examination_id',$exam_id)
    ->groupBy('e.examination_id')
    ->first();
    return $data;
  }

  public Static function getAssignedStudentsByTestGuardExamid($Auth, $exam_id)
  {
    $query = "SELECT
        u.id as lms_id,
        u.full_name,
        u.email,
        'Test@123' as password,
        u.user_img as user_image,
        IFNULL(gen.name,'Male') as gender,
        u.dob,
        IF(u.status=1,'y','n') AS is_active,
        u.created_at,
        u.client_id as created_by,
        u.updated_at,
        u.updated_by,
        aes.assign_exam_student_id,
        aes.attendence_status,
        aes.attendence_status_in_centre,
        aes.examination_id,
        v.name as room_no,
        aes.start_time,
        aes.end_at,
        aes.duration,
        aes.is_result_publish,
        aes.created_by as aes_created_by,
        aes.created_at as aes_created_at,
        aes.updated_by as aes_updated_by,
        aes.updated_at as aes_updated_at,
        aes.is_paused,
        aes.time_elapsed,
        aes.total_time_elapsed    
      FROM
        adm_tran_examination AS e
      JOIN adm_mst_examination_configuration AS ec
      ON
        ec.examination_configuration_id = e.exam_configuration_id
      JOIN adm_test_gurd_exam_center AS tgec
      ON
        tgec.examination_id = e.examination_id
      JOIN adm_tran_venue AS v
      ON
        v.account_struct_id = tgec.academic_struct_id
      JOIN adm_tran_assign_exam_student AS aes
      ON
        aes.examination_id = e.examination_id AND v.venue_id = aes.venue_id
      JOIN users AS u
      ON
        u.id = aes.student_id AND u.user_type = 's'
      LEFT JOIN adm_mst_gender AS gen
      ON
        gen.gender_id = u.gender_id
      WHERE
        tgec.academic_struct_id = ".$Auth->last_login_auth_struct." AND e.examination_id = ".$exam_id." AND  ec.is_testgurad = 'y'";

      return $results = DB::select(DB::raw($query));
  }

  public Static function getQuestionPaperByTestGuardExamid($Auth, $exam_id)
  {
    $query = "SELECT
      e.examination_id as lms_exam_id,
      e.exam_configuration_id as lms_exam_configuration_id,
      e.name,
      e.exam_type,
      e.exam_method,
      e.require_attendance_in_centre,
      e.start_time,
      e.have_grace_time,
      e.grace_time,
      e.end_at,
      e.is_fixed_end_time,
      e.duration,
      e.remark,
      e.instruction,
      ec.examination_configuration_id as lms_exam_configuration_id,
      ec.configuration_name,
      ec.exam_template_type,
      ec.schedule_type,
      ec.description,
      ec.question_navigation,
      ec.shuffle_question,
      ec.shuffle_question_option,
      ec.total_marks,
      ec.pass_marks,
      ec.have_grace_time as ec_have_grace_time,
      ecd.examination_configuration_details_id as lms_examination_configuration_details_id,
      ecd.group_name,
      ecd.pass_marks,
      ecd.question_marks,
      ecd.negative_marks,
      ecd.partial_marks,
      ecd.max_attempt_question,
      ecd.total_number_question,
      ecd.duration_in_minutes,
      ecd.note,
      eq.position_order,
      eq.question_id as lms_question_id,
      eq.weightage,
      q.question_type_id as lms_question_type_id,
      q.question_txt,
      q.is_group_question,
      q.paragraph_contain_id as lms_paragraph_contain_id,
      qo.question_option_id as lms_question_option_id,
      qo.option_sequence,
      qo.option_value,
      qo.is_correct,
      qo.status
      FROM
          `adm_tran_examination` AS e
      JOIN adm_mst_examination_configuration ec ON
          e.exam_configuration_id = ec.examination_configuration_id
      JOIN adm_mst_examination_configuration_details AS ecd
      ON
          ecd.examination_configuration_id = ec.examination_configuration_id
      JOIN adm_tran_examination_question AS eq
      ON
          ecd.examination_configuration_details_id = eq.examination_configuration_details_id
      JOIN adm_tran_question AS q
      ON
          q.question_id = eq.question_id
      JOIN adm_tran_question_option qo ON
          qo.question_id = q.question_id
      WHERE
          e.`examination_id` = ".$exam_id;

      return $results = DB::select(DB::raw($query));
  }

  public Static function init_student_exam($student_id,$examination_id)
  {
    DB::statement("INSERT INTO adm_tran_student_examination(
      assign_exam_student_id,
      student_id,
      sequence_number,
      examination_configuration_details_id,
      question_id,
      created_by
    )
    SELECT
      t1.assign_exam_student_id AS assign_exam_id,
      t1.student_id,
      t1.sequence_number,
      t1.examination_configuration_details_id,
      t1.question_id,
      '1' AS created_by
    FROM
      (
      SELECT
        assign_exam_student_id,
        student_id,
        IF(@st = student_id, @sl := @sl +1, @sl := 1) AS sequence_number,
        examination_configuration_details_id,
        question_id,
        @st := student_id
      FROM
        (
        SELECT
            t1.assign_exam_student_id,
            t1.student_id,
            t3.examination_configuration_details_id,
            t3.question_id,
            FLOOR(15 + RAND() *(100 -15)) AS rnd
        FROM
            `adm_tran_assign_exam_student` AS t1
        JOIN adm_tran_examination AS t2
        ON
            t1.examination_id = t2.examination_id
        JOIN adm_mst_examination_configuration as ec
        ON 
            ec.examination_configuration_id = t2.exam_configuration_id    
        JOIN adm_tran_examination_question AS t3
        ON
            t3.examination_id = t2.examination_id
        JOIN(
        SELECT
            @sl := 0,
            @st := 0
        ) AS v
      WHERE
        t1.examination_id = $examination_id
        and t1.student_id = $student_id   
      ORDER BY
          t1.student_id, t3.examination_configuration_details_id,
          case when ec.shuffle_question = 'y' then 
          rnd else t3.question_id end) AS t1
      ) AS t1
    LEFT JOIN adm_tran_student_examination AS t2
    ON
      t1.assign_exam_student_id = t2.assign_exam_student_id AND t1.student_id = t2.student_id
    WHERE
      t2.student_examination_id IS NULL");



    /*Reandom option*/
    DB::statement("INSERT INTO adm_tran_student_examination_option(
      assign_exam_student_id,
      student_id,
      sequence_number,
      question_id,
      question_option_id,
      created_by
    )
    SELECT
      r.assign_exam_student_id,
      r.student_id,
      r.sequence_number,
      r.question_id,
      r.question_option_id,
      r.created_by
    FROM
    (
      SELECT
      v.assign_exam_student_id,
      v.student_id,
      /*IF(
          @st = v.question_id,
          @sl := @sl +1,
          @sl := 1
      ) AS sequence_number,*/
      v.rnd as sequence_number,
      v.question_id,
      v.question_option_id,
      1 AS created_by,
      @st := v.question_id
      FROM
      (
        SELECT
            se.question_id,
            se.assign_exam_student_id,
            se.student_id,
            qp.question_option_id,
            -- FLOOR(15 + RAND() *(100 -15)) AS rnd
            qp.option_sequence as rnd
        FROM
            adm_tran_question_option AS qp
        JOIN adm_tran_student_examination AS se
        ON
            se.question_id = qp.question_id
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.assign_exam_student_id = se.assign_exam_student_id
        JOIN adm_tran_examination AS exa 
          ON exa.examination_id  =  aes.examination_id

        JOIN adm_mst_examination_configuration as ec
        ON 
            ec.examination_configuration_id = exa.exam_configuration_id

        JOIN(
        SELECT
            @sl := 0,
            @st := 0
      ) AS t
      WHERE

      aes.examination_id = $examination_id 
      AND aes.student_id = $student_id

      -- ORDER BY
      -- se.question_id,
    
      /*case when ec.shuffle_question_option = 'y' then 
          rnd else qp.question_option_id end ASC*/
          
            -- qp.question_option_id  ASC

          ) AS v
      LEFT JOIN adm_tran_student_examination_option AS seo
      ON
          seo.assign_exam_student_id = v.assign_exam_student_id AND seo.student_id = v.student_id AND seo.question_id = v.question_id AND seo.question_option_id = v.question_option_id
      WHERE
          seo.assign_exam_student_id IS NULL
    ) AS r ORDER BY r.question_option_id");


    /*Rander Matching option*/

    DB::statement("INSERT INTO adm_tran_student_examination_matching_option(
      assign_exam_student_id,
      student_id,
      sequence_number,
      question_id,
      question_option_id,
      created_by
    )
    SELECT
      r.assign_exam_student_id,
      r.student_id,
      r.sequence_number,
      r.question_id,
      r.matching_option_id,
      r.created_by
    FROM
    (
      SELECT
      v.assign_exam_student_id,
      v.student_id,
      IF(
          @st = v.question_id,
          @sl := @sl +1,
          @sl := 1
      ) AS sequence_number,
      v.question_id,
      v.matching_option_id,
      1 AS created_by,
      @st := v.question_id
      FROM
      (
        SELECT
            se.question_id,
            se.assign_exam_student_id,
            se.student_id,
            qp.matching_option_id,
            FLOOR(15 + RAND() *(100 -15)) AS rnd
        FROM
            adm_tran_matching_option AS qp
        JOIN adm_tran_student_examination AS se
        ON
            se.question_id = qp.question_id
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.assign_exam_student_id = se.assign_exam_student_id
        JOIN adm_tran_examination AS exa
        ON 
            exa.examination_id  =  aes.examination_id

        JOIN adm_mst_examination_configuration as ec
        ON 
            ec.examination_configuration_id = exa.exam_configuration_id
                
        JOIN(
        SELECT
            @sl := 0,
            @st := 0
      ) AS t
      WHERE
      aes.examination_id = $examination_id AND aes.student_id = $student_id
      ORDER BY
      se.question_id,
        qp.matching_option_id) AS v
      LEFT JOIN adm_tran_student_examination_matching_option AS seo
      ON
          seo.assign_exam_student_id = v.assign_exam_student_id AND seo.student_id = v.student_id AND seo.question_id = v.question_id AND seo.question_option_id = v.matching_option_id
      WHERE
          seo.assign_exam_student_id IS NULL
    ) AS r;");



  }

  public Static function get_student_examination($student_id,$examination_id)
  {
    $current_datetime = date('Y-m-d H:i:s');
    return  DB::table('adm_tran_examination as exm')
              ->join("adm_tran_assign_exam_student as asgn_exm", "asgn_exm.examination_id", "=", "exm.examination_id")
              ->join("adm_mst_examination_name", "adm_mst_examination_name.examination_name_id", "=", "exm.examination_name_id")
              ->join("adm_mst_examination_configuration as exm_config", "exm_config.examination_configuration_id", "=", "exm.exam_configuration_id")
              
              
              ->join('adm_tran_examination_lesson_plan_schedule as elps', function($join) use($examination_id) {
									$join->on(function($on) {
									$on->whereRaw('elps.routine_lesson_plan_session_id = asgn_exm.routine_lesson_plan_session_id')
                  ->orWhereRaw('elps.course_structure_content_session_id = asgn_exm.course_structure_content_session_id')
									->orWhereRaw('elps.examination_id = exm.examination_id');
								})
									
                ->where(function($where) use($examination_id) {

                    $where->where('elps.examination_id', $examination_id);
                      //->orWhere('elps.course_structure_content_session_id', $custom_param)
                      //->orWhere('elps.examination_lesson_plan_id', $custom_param);
                    });
                })

              ->where('asgn_exm.student_id', '=', $student_id)
              
              ->selectRaw(
                "exm.examination_id, 
                exm.exam_configuration_id, 
                exm.name as exam_name, 
                elps.start_time, 
                exm.have_grace_time, 
                exm.grace_time, 
                elps.end_time as end_at, 
                exm.is_fixed_end_time, 
                exm.instruction, 
                exm.result_publish_type, 
                exm.publish_time, 
                asgn_exm.assign_exam_student_id,
                asgn_exm.start_time as exam_start_time, 
                asgn_exm.is_paused, 
                COALESCE(asgn_exm.time_elapsed,0), 
                asgn_exm.end_at as exam_end_at,
                asgn_exm.time_elapsed,
                asgn_exm.total_time_elapsed,
                IFNULL(exm.duration,TIMESTAMPDIFF(minute, elps.start_time, elps.end_time)) as duration,
                IF(exm.duration, least((exm.duration-COALESCE(asgn_exm.total_time_elapsed,0)), TIMESTAMPDIFF(minute, '".$current_datetime."', elps.end_time)), (TIMESTAMPDIFF(minute, '".$current_datetime."', elps.end_time) - COALESCE(asgn_exm.total_time_elapsed,0))) as duration_pending,
                adm_mst_examination_name.name,exm.exam_type,exm.exam_method,exm_config.exam_template_type,exm_config.total_marks,exm_config.schedule_type,elps.result_process_status")
              ->selectRaw("CASE 
              WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND exm.grace_time IS NULL AND '".$current_datetime."' BETWEEN elps.start_time AND elps.end_time) THEN 'yet_to_start'
                WHEN(asgn_exm.start_time IS NOT NULL AND asgn_exm.end_at IS NULL AND exm.grace_time IS NULL AND '".$current_datetime."' BETWEEN elps.start_time AND elps.end_time) THEN 'resume_exam'
                WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND exm.grace_time IS NOT NULL AND '".$current_datetime."' BETWEEN elps.start_time AND DATE_ADD(elps.start_time,INTERVAL exm.grace_time MINUTE)) THEN 'yet_to_start' 
                WHEN(elps.start_time > '".$current_datetime."') THEN 'upcoming' 
                WHEN(elps.start_time < '".$current_datetime."' AND asgn_exm.end_at IS NOT NULL) THEN 'completed' 
                WHEN(asgn_exm.start_time IS NULL AND exm.grace_time IS NULL AND elps.end_time < '".$current_datetime."') THEN 'expired' 
                WHEN(asgn_exm.start_time IS NULL AND exm.grace_time IS NOT NULL AND DATE_ADD(elps.start_time,INTERVAL exm.grace_time MINUTE) < '".$current_datetime."') THEN 'expired'
                END AS exam_scheduled_status")
              ->orderBy('elps.start_time', 'ASC')
              ->first();
  }

  public Static function get_examination_question_group($assign_exam_student_id)
  {
    $assign_exam_student = DB::table('adm_tran_assign_exam_student')->where('assign_exam_student_id',$assign_exam_student_id)->first();
    $table_name = ($assign_exam_student->is_result_publish == 'y') ? 'adm_tran_student_examination_final' : 'adm_tran_student_examination';

    return DB::table($table_name.' as stud_exm')
      ->join("adm_mst_examination_configuration_details as ques_grp", "ques_grp.examination_configuration_details_id", "=", "stud_exm.examination_configuration_details_id")
      ->where('stud_exm.assign_exam_student_id', '=', $assign_exam_student_id)
      ->whereNotNull('stud_exm.examination_configuration_details_id')
      ->groupby('stud_exm.examination_configuration_details_id')
      ->orderBy('stud_exm.sequence_number')
      ->get(['ques_grp.examination_configuration_details_id','ques_grp.group_name','ques_grp.duration_in_minutes','ques_grp.total_marks','ques_grp.max_attempt_question']);
  }

  public Static  function prepare_examination_questions($student_id,$assign_exam_student_id,$result_published=false)
  {
    $assign_exam_student = DB::table('adm_tran_assign_exam_student')->where('assign_exam_student_id',$assign_exam_student_id)->first();
    $adm_tran_student_examination = ($assign_exam_student->is_result_publish == 'y') ? 'adm_tran_student_examination_final' : 'adm_tran_student_examination';
    $adm_tran_student_examination_option = ($assign_exam_student->is_result_publish == 'y') ? 'adm_tran_student_examination_option_final' : 'adm_tran_student_examination_option';

    $examination_questions = array();
    $sql = "SELECT MAX(temp.num_option) AS max_option FROM ( SELECT atq.question_id, COUNT(qop.question_id) AS num_option FROM ".$adm_tran_student_examination." as se JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN adm_tran_question_option AS qop ON atq.question_id = qop.question_id where se.assign_exam_student_id=".$assign_exam_student_id." and se.student_id=".$student_id." GROUP BY atq.question_id ) AS temp";
    $get_max_option = DB::select($sql)[0]->max_option;
    if(!$get_max_option)
    {
      $get_max_option = 0;
    }

    $sql = "SELECT MAX(temp.num_matching) AS max_matching FROM ( SELECT atq.question_id, COUNT(mop.question_id) AS num_matching FROM ".$adm_tran_student_examination." as se JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN adm_tran_matching_option AS mop ON atq.question_id = mop.question_id where se.assign_exam_student_id=".$assign_exam_student_id." and se.student_id=".$student_id." GROUP BY atq.question_id ) AS temp";
    $get_max_matching = DB::select($sql)[0]->max_matching;
    if(!$get_max_matching)
    {
      $get_max_matching = 0;
    }

    $sub_sql = 'SELECT mst.name as question_type_name,pc.contain,atq.*,
    ateq.weightage,
    ateq.negative_marks,
    mst.description as question_type_desc,se.examination_configuration_details_id,se.student_examination_id,se.sequence_number,rd.weightage as student_marks,rd.answer_status as student_give_ans_status,se.is_student_answered,ans1,ans2,ans3,ans4,ans5,desc_ans1,desc_ans2,student_remark,'.$get_max_option.' as maxoption, '.$get_max_matching.' as maxmatching ';
    $option_number ='option_';
    $option_id ='option_id_';
    $is_correct ='is_correct_';
    for($i=1; $i<=$get_max_option; $i++) 
    {
      $sub_sql .=', MAX( IF( seo.sequence_number = '.$i.', tqo.option_value, NULL ) ) AS '.$option_number.$i;
      $sub_sql .=', MAX( IF( seo.sequence_number = '.$i.', tqo.question_option_id, NULL ) ) AS '.$option_id.$i;
      $sub_sql .=', MAX( IF( seo.sequence_number = '.$i.', tqo.is_correct, NULL ) ) AS '.$is_correct.$i;
    }
    $left_matching = "left_matching_";
    $right_matching = "right_matching_";
    for($i=1; $i<=$get_max_matching; $i++) 
    {
      $sub_sql .=', MAX( IF( tmo.sequence_number = '.$i.', tmo.left_option, NULL ) ) AS '.$left_matching.$i;
      $sub_sql .=', MAX( IF( tmo.sequence_number = '.$i.', tmo.right_option, NULL ) ) AS '.$right_matching.$i;
    }
    $details_sql = $sub_sql.' '." FROM ".$adm_tran_student_examination." as se 
    
    JOIN adm_tran_examination_question AS ateq on se.examination_configuration_details_id=ateq.examination_configuration_details_id and se.question_id=ateq.question_id AND ateq.examination_id = ".$assign_exam_student->examination_id."
    
    JOIN adm_tran_question AS atq on se.question_id=atq.question_id LEFT JOIN adm_tran_result_details as rd on rd.question_id = se.question_id and  se.assign_exam_student_id = rd.assign_exam_student_id  JOIN `adm_mst_question_type` AS mst ON atq.question_type_id = mst.question_type_id LEFT JOIN ".$adm_tran_student_examination_option." as seo on atq.question_id = seo.question_id AND seo.assign_exam_student_id=".$assign_exam_student_id." and seo.student_id=".$student_id."  LEFT JOIN  `adm_tran_question_option` as tqo on seo.question_option_id = tqo.question_option_id AND seo.question_id = tqo.question_id LEFT JOIN `adm_tran_matching_option` as tmo on seo.question_id = tmo.question_id LEFT JOIN adm_tran_paragraph_contain as pc on pc.paragraph_contain_id  = atq.paragraph_contain_id where se.assign_exam_student_id=".$assign_exam_student_id." and se.student_id=".$student_id." GROUP BY se.question_id order by se.sequence_number asc ";
    $examination_questions = DB::select($details_sql);
    return $examination_questions;
  }

  public Static function prepare_student_exam_result($assign_exam_student_id)
	{
		DB::statement("INSERT INTO `adm_tran_result_details`(
			`assign_exam_student_id`,
			`examination_id`,
			`exam_configuration_id`,
			`examination_configuration_details_id`,
			`student_id`,
			`question_id`,
			`question_type_id`,
			`answer_status`,
			`weightage`,
			`negative_marks`
	  )
    SELECT
      pre_result.*
    FROM
		(
			SELECT
				ae.assign_exam_student_id,
				e.examination_id,
				e.exam_configuration_id,
				se.examination_configuration_details_id,
				se.student_id,
				q.question_id,
				q.question_type_id,
				CASE WHEN CONVERT(CAST(ans1 as BINARY) USING utf8) IS NOT NULL 
                THEN 
				CASE WHEN(
						q.question_type_id IN(5, 7) AND FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_option_value as BINARY) USING utf8))
				) THEN 'c' WHEN(
						q.question_type_id = 2 AND(
								FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) and FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
						)
				) THEN 'c' 

				WHEN(
						q.question_type_id = 2 AND(
								NOT FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) and FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
						)
				) THEN 'p' 
				WHEN(
						q.question_type_id = 2 AND(
								 FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) and NOT FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
						)
				) THEN 'p' 

				WHEN(
						q.question_type_id = 1 AND FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
				) THEN 'c' WHEN(
						q.question_type_id = 3 AND mtch_ans.is_correct = 1
				) THEN 'c' WHEN(
						q.question_type_id = 6 AND aetsm.question_id IS NOT NULL
				) THEN 'c' ELSE 'i'
                END
                ELSE NULL                
				END AS answer_status,
				CASE WHEN(
						q.question_type_id IN(5, 7) AND FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8) ,CONVERT(CAST(correct_option_value as BINARY) USING utf8) )
				) THEN qpq.weightage WHEN(
						q.question_type_id = 2 AND(
								FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) OR FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
						)
				) THEN IF(
						FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) AND FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)),
						qpq.weightage,
						IF(
								ecd.partial_marks IS NOT NULL,
								(
										qpq.weightage *(ecd.partial_marks / 100)
								),
								qpq.weightage
						)
				) WHEN(
						q.question_type_id = 1 AND FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
				) THEN qpq.weightage WHEN(
						q.question_type_id = 3 AND mtch_ans.is_correct = 1
				) THEN qpq.weightage WHEN(
						q.question_type_id = 6 AND aetsm.question_id IS NOT NULL
				) THEN aetsm.marks ELSE 0
				END AS weightage,
				CASE WHEN(
						q.question_type_id IN(5, 7) AND ! FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_option_value as BINARY) USING utf8))
				) THEN IF(
						ecd.negative_marks IS NOT NULL,
						qpq.weightage *(ecd.negative_marks / 100),
						0
				) WHEN(
						q.question_type_id = 2 AND(
								! FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) AND ! FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
						)
				) THEN IF(
						ecd.negative_marks IS NOT NULL,
						qpq.weightage *(ecd.negative_marks / 100),
						0
				) WHEN(
						q.question_type_id = 1 AND ! FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
				) THEN IF(
						ecd.negative_marks IS NOT NULL,
						qpq.weightage *(ecd.negative_marks / 100),
						0
				) WHEN(
						q.question_type_id = 3 AND mtch_ans.is_correct = 0
				) THEN IF(
						ecd.negative_marks IS NOT NULL,
						qpq.weightage *(ecd.negative_marks / 100),
						0
				) WHEN(q.question_type_id = 6) THEN 0 ELSE 0
				END AS negative_marks
			FROM
				`adm_tran_student_examination` AS se
				JOIN adm_tran_question AS q ON q.question_id = se.question_id
				LEFT JOIN(
					SELECT
							question_id,
							GROUP_CONCAT(question_option_id) AS correct_ans_id,
							GROUP_CONCAT(option_value) AS correct_option_value
					FROM
							`adm_tran_question_option`
					WHERE
							is_correct = 'on'
					GROUP BY
							question_id
			) AS qo
			ON se.question_id = qo.question_id
			JOIN adm_tran_assign_exam_student AS ae ON ae.assign_exam_student_id = se.assign_exam_student_id
			JOIN adm_tran_examination AS e ON e.examination_id = ae.examination_id
			JOIN adm_tran_examination_question AS qpq ON qpq.examination_id = e.examination_id AND qpq.question_id = se.question_id
			LEFT JOIN(
				SELECT
						`question_id`,
						`student_id`,
						`assign_exam_student_id`,
						IF(
								MAX(
										IF(
												left_ans_option_id != right_ans_option_id,
												1,
												0
										)
								) = 1,
								0,
								1
						) AS is_correct
				FROM
					`adm_tran_student_examination_matching_option`
				GROUP BY
					`question_id`,
					`student_id`,
					`assign_exam_student_id`
				) AS mtch_ans
				ON
						mtch_ans.`question_id` = se.question_id AND se.student_id = mtch_ans.student_id AND mtch_ans.assign_exam_student_id = se.assign_exam_student_id
				LEFT JOIN adm_mst_examination_configuration_details AS ecd
				ON
						ecd.examination_configuration_details_id = se.examination_configuration_details_id
				LEFT JOIN adm_tran_assign_exam_teacher_student AS aets
				ON
						aets.assign_exam_student_id = se.assign_exam_student_id
				LEFT JOIN adm_tran_assign_exam_teacher_student_marks AS aetsm
				ON
						aetsm.assign_exam_teacher_student_id = aets.assign_exam_teacher_student_id AND aetsm.question_id = se.question_id
				WHERE
						ae.assign_exam_student_id = $assign_exam_student_id
				) AS pre_result
				LEFT JOIN adm_tran_result_details AS rd
				ON
						rd.examination_id = pre_result.examination_id AND rd.exam_configuration_id = pre_result.exam_configuration_id AND rd.examination_configuration_details_id = pre_result.examination_configuration_details_id AND rd.student_id = pre_result.student_id AND rd.question_id = pre_result.question_id
				WHERE
		rd.result_details_id IS NULL;








		INSERT INTO `adm_tran_student_examination_final`(
   `examination_configuration_details_id`, `assign_exam_student_id`, `student_id`, `sequence_number`, `question_id`, `is_student_answered`, `ans1`, `ans2`, `ans3`, `ans4`, `ans5`, `desc_ans1`, `desc_ans2`, `doc_ans1`, `doc_ans2`, `student_remark`, `teacher_remark`, `created_by`, `created_at`, `updated_by`, `updated_at`)
    SELECT 

    se.`examination_configuration_details_id`, se.`assign_exam_student_id`, se.`student_id`, se.`sequence_number`, se.`question_id`, se.`is_student_answered`, se.`ans1`, se.`ans2`, se.`ans3`, se.`ans4`, se.`ans5`, se.`desc_ans1`, se.`desc_ans2`, se.`doc_ans1`, se.`doc_ans2`, se.`student_remark`, se.`teacher_remark`, se.`created_by`, se.`created_at`, se.`updated_by`, se.`updated_at`

    FROM
      adm_tran_student_examination as se
        JOIN `adm_tran_assign_exam_student` as aes on se.assign_exam_student_id = aes.assign_exam_student_id and  aes.`assign_exam_student_id` = $assign_exam_student_id;
        
    DELETE
      se.*
    FROM
      adm_tran_student_examination as se
        JOIN `adm_tran_assign_exam_student` as aes on se.assign_exam_student_id = aes.assign_exam_student_id and  aes.`assign_exam_student_id` = $assign_exam_student_id;


    INSERT INTO `adm_tran_student_examination_option_final`(
      `assign_exam_student_id`,`student_id`,`sequence_number`,`question_id`,`question_option_id`,`created_by`,`created_at`,`updated_by`,`updated_at`)

    select
      se.`assign_exam_student_id`, se.`student_id`, se.`sequence_number`, se.`question_id`, se.`question_option_id`, se.`created_by`, se.`created_at`, se.`updated_by`, se.`updated_at`
      
    FROM
      adm_tran_student_examination_option as se
        JOIN `adm_tran_assign_exam_student` as aes on se.assign_exam_student_id = aes.assign_exam_student_id and  aes.`assign_exam_student_id` = $assign_exam_student_id;
        
    DELETE
      se.*
    FROM
      adm_tran_student_examination_option as se
    JOIN `adm_tran_assign_exam_student` as aes on se.assign_exam_student_id = aes.assign_exam_student_id and  aes.`assign_exam_student_id` = $assign_exam_student_id;




		");

		DB::statement("update adm_tran_assign_exam_student as aes  set aes.is_result_publish = 'y' WHERE  aes.assign_exam_student_id ='".$assign_exam_student_id."'");

		//DB::statement("update  adm_tran_examination  set result_process_status = 'c' WHERE  assign_exam_student_id ='".$assign_exam_student_id."'");

		//DB::statement("update  adm_tran_examination  set result_process_status = 'c' WHERE  examination_id ='".$examination_id."'");	
		//dd(1234);
		DB::statement("DELETE
							    igb.*
							FROM
							    adm_tran_ind_grade_book AS igb
							JOIN(
							    SELECT
							        rd.`examination_id`,
							        rd.assign_exam_student_id,
							        aes.student_id,
							        ec.integrated_course_id,
							        ec.total_marks,
							        SUM(rd.weightage) AS get_score,
							        ec.client_id,
							        ec.client_id AS created_by
							    FROM
							        `adm_tran_result_details` AS rd
							    JOIN adm_mst_examination_configuration AS ec
							    ON
							        ec.examination_configuration_id = rd.exam_configuration_id
							    JOIN adm_tran_assign_exam_student AS aes
							    ON
							        aes.assign_exam_student_id = rd.assign_exam_student_id
							    WHERE
							        rd.assign_exam_student_id = $assign_exam_student_id
							    GROUP BY
							        rd.assign_exam_student_id
							) AS t1
							ON
							    t1.examination_id = igb.examination_id AND t1.student_id = igb.student_id AND t1.integrated_course_id = igb.course_id;
							INSERT INTO `adm_tran_ind_grade_book`(
							    `examination_id`,
							    `student_id`,
							    `course_id`,
							    `total_marks`,
							    `get_score`,
							    `client_id`,
							    `created_by`
							)
							SELECT
							    rd.`examination_id`,
							    aes.student_id,
							    ec.integrated_course_id,
							    ec.total_marks,
							    SUM(rd.weightage) AS get_score,
							    ec.client_id,
							    ec.client_id
							FROM
							    `adm_tran_result_details` AS rd
							JOIN adm_mst_examination_configuration AS ec
							ON
							    ec.examination_configuration_id = rd.exam_configuration_id
							JOIN adm_tran_assign_exam_student AS aes
							ON
							    aes.assign_exam_student_id = rd.assign_exam_student_id
							WHERE
							    rd.assign_exam_student_id = $assign_exam_student_id
							GROUP BY
							    rd.assign_exam_student_id
		");	
	}

  public Static function get_examination_result($studentId,$examStudentAssignedId,$examination_id)
  {
    $data = [];
    if($examination_id)
    {
      $examInfoQuery = DB::select("SELECT t1.*, sum(if(q.question_type_id=6,1,0)) as total_number_subjective_question 
                                   FROM
                                    (
                                      SELECT c.examination_id,IF(c.exam_type = 'e','Examination',IF(c.exam_type = 'q','Quiz','Assignment')) AS exam_type,
                                            
                                            elps.start_time,
                                            elps.end_time as end_at,

                                            
                                            
                                            c.name,IF(ec.schedule_type = 'nt','No timer',IF(ec.schedule_type = 'npt','No Pause Time','Pause Time')) AS schedule_type,
                                            IF(ec.exam_template_type = 'ns','Non-Sectional',IF(ec.exam_template_type = 'st','Sectional With Time','Sectional with out time')) AS exam_template_type,
                                            ec.duration,SUM(cd.pass_marks) AS pass_marks,SUM(cd.max_attempt_question) AS max_attempt_question,SUM(cd.total_number_question) AS total_number_question
                                      FROM
                                          adm_tran_examination AS c
                                      JOIN adm_mst_examination_configuration AS ec
                                      ON
                                          ec.examination_configuration_id = c.exam_configuration_id
                                      JOIN adm_mst_examination_configuration_details AS cd
                                      ON
                                          cd.examination_configuration_id = ec.examination_configuration_id

                                      

                                      Left Join adm_tran_course_content as cc ON cc.media_content = c.examination_id
                                      Left Join adm_tran_course_structure_content_session AS cscs ON cscs.course_content_id = cc.course_content_id

                                      /*JOIN adm_tran_examination_lesson_plan_schedule elps
                                      ON (
                                          elps.examination_id = c.examination_id
                                          OR elps.course_structure_content_session_id = cscs.course_structure_content_session_id
                                        )*/

                                      LEFT JOIN adm_tran_examination_lesson_plan_schedule elps
                                        ON elps.examination_id = c.examination_id
                                      AND (
                                            elps.course_structure_content_session_id = cscs.course_structure_content_session_id 
                                            OR elps.course_structure_content_session_id IS NULL
                                      )

                                       

                                      
                                      LEFT JOIN courses AS c1
                                      ON
                                          c1.id = cd.course_id
                                      LEFT JOIN adm_mst_program AS p
                                      ON
                                          p.program_id = c1.program_id
                                      WHERE
                                          c.examination_id = $examination_id
                                      GROUP BY
                                          c.examination_id
                                      HAVING
                                          c.examination_id IS NOT NULL
                                      LIMIT 1
                                  ) AS t1
                                  JOIN adm_tran_examination_question AS eq
                                  ON
                                      eq.examination_id = t1.examination_id
                                  LEFT JOIN adm_tran_question AS q
                                  ON
                                      q.question_id = eq.question_id AND q.question_type_id = 6"
                                );
        //dd($examInfoQuery);
      if(count($examInfoQuery)) {           
        $examInfo = $examInfoQuery[0];
        /*Total marks*/
        $totalMarkQuery = DB::select("SELECT t1.examination_id,sum(t1.total_marks) as total_marks from adm_tran_examination AS e
                                    JOIN(
                                      SELECT e.examination_id,if(ecd.max_attempt_question,ecd.max_attempt_question*ecd.question_marks,sum(eq.weightage)) as total_marks,ecd.max_attempt_question
                                      FROM adm_tran_examination AS e
                                      JOIN adm_mst_examination_configuration as ec on e.exam_configuration_id = ec.examination_configuration_id
                                      JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = ec.examination_configuration_id
                                      JOIN adm_tran_examination_question as eq on eq.examination_configuration_details_id = ecd.examination_configuration_details_id
                                      WHERE e.examination_id = ".$examination_id." 
                                      GROUP by ecd.examination_configuration_details_id,e.examination_id
                                    ) as t1 on t1.examination_id = e.examination_id GROUP by e.examination_id");
        $totalMarks = $totalMarkQuery[0]->total_marks;

        /*Rank List*/
        $rankListQuery = DB::Select("SELECT t1.*,ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
                                    FROM(
                                      SELECT u.id ,u.fname ,u.mname ,u.lname ,u.full_name,u.email,ecd.group_name,ec.configuration_name,
                                            sum(COALESCE(rd.weightage)) as postive_marks,sum(COALESCE(rd.negative_marks)) as negative_marks,
                                            sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,
                                            if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
                                            sum(if(rd.answer_status='c',1,0)) as get_correct,
                                            sum(if(rd.answer_status in('c','p','i'),1,0)) as attempted,
                                            ecd.max_attempt_question as total_question,
                                            sum(if(rd.answer_status='i',1,0))  as get_incorrect,
                                            ecd.pass_marks,rd.examination_configuration_details_id,rd.examination_id
                                      FROM `adm_tran_result_details` AS rd
                                      JOIN adm_mst_examination_configuration_details AS ecd
                                        ON ecd.examination_configuration_details_id = rd.examination_configuration_details_id
                                      JOIN adm_mst_examination_configuration ec 
                                        ON ec.examination_configuration_id = ecd.examination_configuration_id
                                      JOIN adm_tran_examination_question AS eq
                                        ON eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
                                      JOIN adm_tran_student_examination_final AS se
                                        ON se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
                                        JOIN users as u on u.id = rd.student_id
                                      WHERE rd.examination_id = ".$examination_id."
                                      GROUP BY rd.student_id ORDER BY get_marks DESC
                                    )
                                    as t1");
        if(count($rankListQuery)) {
          $rankList = $rankListQuery[0];


          $myRankQuery = DB::Select("SELECT t2.* 
                                    FROM(
                                      SELECT t1.*, ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
                                      FROM(
                                            SELECT u.id ,u.fname ,u.mname ,u.lname ,u.email, ecd.group_name,ec.configuration_name,
                                            sum(COALESCE(rd.weightage)) as postive_marks,sum(COALESCE(rd.negative_marks)) as negative_marks,
                                            sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,
                                            if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
                                            sum(if(rd.answer_status='c',1,0)) as get_correct,
                                            sum(if(rd.answer_status in('c','p','i'),1,0)) as attempted,
                                            ecd.max_attempt_question as total_question,
                                            sum(if(rd.answer_status='i',1,0))  as get_incorrect,ecd.pass_marks,
                                            rd.examination_configuration_details_id,rd.examination_id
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
                                            JOIN adm_tran_student_examination_final AS se
                                            ON
                                                se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
                                            JOIN users as u on u.id=rd.student_id    
                                            WHERE rd.examination_id = ".$examination_id."
                                            GROUP BY rd.student_id
                                            ORDER BY get_marks DESC
                                          ) 
                                      as t1) 
                                    as t2 where t2.id =".$studentId);
          if(count($myRankQuery)) {
            $my_rank = $myRankQuery[0];
            $data['my_rank'] =  $my_rank;

            /*Get Percentage*/
            $percentage = $my_rank->total_marks ? ($my_rank->get_marks /  $my_rank->total_marks * 100) : 0;

            /*Get Accuracy*/
            $accuracy =  $my_rank->attempted ?  $my_rank->get_correct * 100 / $my_rank->attempted : 0 ; 

            /*Correct Percentage*/
            $correct_percentage = round($my_rank->get_correct*100/$examInfo->max_attempt_question);
            
            /*Incorrect Percentage*/
            $incorrect_percentage = $my_rank->get_incorrect*100/$examInfo->max_attempt_question; 

            /*Not Attempted*/
            $not_attempt_percentage = ($examInfo->max_attempt_question - $my_rank->attempted)*100/$examInfo->max_attempt_question;

            $data = [
              'myRank' => (int)$my_rank->student_rank,
              'highestRank' => (string)count($rankListQuery),
              'myScore' => $my_rank->get_marks,
              'totalScore' => $my_rank->total_marks,
              'highestScore' => $rankList->get_marks,
              'percentile' => round($percentage).'%',
              'accuracy' => round($accuracy).'%',
              'myAttempts' => $my_rank->attempted,
              'maxAttempts' => $examInfo->max_attempt_question,
              'correct' => $my_rank->get_correct,
              'incorrect' => $my_rank->get_incorrect,
              'isSectionalExam' => $examInfo->exam_template_type=='Non-Sectional' ? 'false' : 'true',
              'isSubjectiveExam' => $examInfo->total_number_subjective_question>0 ? 'true' : 'false'
            ];
            
            if($examInfo->total_number_subjective_question>0)
            {
              $data['annotatedFile'] = NULL;
              $data['annotatedFileExtension'] = NULL;
              $my_exam_summary = DB::table('adm_tran_assign_exam_student as aes')->where('assign_exam_student_id',$examStudentAssignedId)->first();
              if(!empty($my_exam_summary->annoted_file) && ImageHelper::file_exists_check('student_ans_files/'.$my_exam_summary->annoted_file)){
                $data['annotatedFile'] = AWS_PATH_SHOW . '/student_ans_files/' . $my_exam_summary->annoted_file;
                $data['annotatedFileExtension'] = strtolower(pathinfo($my_exam_summary->annoted_file, PATHINFO_EXTENSION));
              }
              else if(!empty($my_exam_summary->all_question_one_file_upload) && ImageHelper::file_exists_check('student_ans_files/'.$my_exam_summary->all_question_one_file_upload)){
                $data['annotatedFile'] = AWS_PATH_SHOW . '/student_ans_files/' . $my_exam_summary->all_question_one_file_upload;
                $data['annotatedFileExtension'] = strtolower(pathinfo($my_exam_summary->all_question_one_file_upload, PATHINFO_EXTENSION));
              }
              $questions = ExaminationModel::prepare_examination_questions($studentId,$examStudentAssignedId,true);
              $individual_results = [];
              foreach($questions as $question) {
                $individual_results[] = array(
                  'questionTitle' => $question->question_txt,
                  'questionPositiveMarks' => $question->weightage,
                  'questionNegetiveMarks' => $question->negative_marks,
                  'myMarks' => $question->student_marks
                 );
              }
              $data['individual_results'] = $individual_results;
            }

            if($examInfo->exam_template_type != 'Non-Sectional')
            {
              $sectional_exam_results = ExaminationModel::get_sectional_examination_result($examStudentAssignedId);
              $sectional_results = [];
              foreach($sectional_exam_results as $sectional_exam_result)
              {
                /*Get Percentage*/
                $percentage = $sectional_exam_result->total_marks ? ($sectional_exam_result->get_marks /  $sectional_exam_result->total_marks * 100) : 0;
                /*Get Accuracy*/
                $attempted = $sectional_exam_result->total_question - $sectional_exam_result->not_attempted;
                $accuracy =  $attempted ?  $sectional_exam_result->get_correct * 100 / $attempted : 0 ;
                
                $sectional_results[] = array(
                  'group_name' => $sectional_exam_result->group_name,
                  'myScore' => $sectional_exam_result->get_marks,
                  'totalScore' => $sectional_exam_result->total_marks,
                  'percentile' => round($percentage).'%',
                  'accuracy' => round($accuracy).'%',
                  'myAttempts' => $attempted
                );
              }
              $data['sectional_exam_results'] = $sectional_results;
            }
          }                             
        }
      }
    }
    return $data;
  }

  public Static function get_sectional_examination_result($assign_exam_student_id)
  {
    $sql =  "SELECT ecd.group_name,
                    ec.configuration_name,
                    sum(COALESCE(rd.negative_marks)) as negative_marks,
                    sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,
                    if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
                    sum(if(rd.answer_status='c',1,0)) as get_correct,
                    sum(if(rd.answer_status='p',1,0)) as get_pertial_correct,
                    ecd.max_attempt_question - sum(if(rd.answer_status in('c','p','i'),1,0)) as not_attempted,
                    ecd.max_attempt_question as total_question,
                    sum(if(rd.answer_status='i',1,0))  as get_incorrect,
                    ecd.pass_marks,
                    rd.examination_configuration_details_id
            FROM  `adm_tran_result_details` as rd
            JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_details_id =rd.examination_configuration_details_id
            JOIN adm_mst_examination_configuration ec on ec.examination_configuration_id = ecd.examination_configuration_id
            JOIN adm_tran_examination_question as eq on eq.examination_id = rd.examination_id and eq.question_id = rd.question_id
            JOIN adm_tran_student_examination_final as se on se.examination_configuration_details_id = rd.examination_configuration_details_id and se.assign_exam_student_id = rd.assign_exam_student_id and se.question_id = rd.question_id
		        WHERE rd.`assign_exam_student_id` = ".$assign_exam_student_id."
		        GROUP BY rd.examination_configuration_details_id";
		$result = DB::select($sql);
		return $result;
  }

  public Static  function clear_exam_records($client_id, $student_id, $examination_id)
	{
		if(AssignExamStudentModel::where('student_id',$student_id)->where('examination_id',$examination_id)->exists()) 
		{
			$assign_exam_student_id = AssignExamStudentModel::where('student_id',$student_id)->where('examination_id',$examination_id)
																											->first(['assign_exam_student_id'])->assign_exam_student_id;
			if(StudentExaminationModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();                                          
			}
      // Delete from Student examination final
      if(StudentExaminationFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();                                           
			}

			if(StudentExaminationOptionModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationOptionModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();                                          
			}

      // Delete from Student examination Option final
      if(StudentExaminationOptionFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationOptionFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();                                          
			}


			if(StudentExaminationMatchingOptionModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationMatchingOptionModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();                                            
			}

      // Delete from Student examination matching Option final
      if(StudentExaminationMatchingOptionFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationMatchingOptionFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();                                           
			}

      // Delete from Student gradebook data
      if(IndGradeBook::where('student_id',$student_id)->where('examination_id',$examination_id)->exists()) {
				IndGradeBook::where('student_id',$student_id)->where('examination_id',$examination_id)->delete();                                            
			}

			if(ExaminationResultDetailsModel::where('student_id',$student_id)->where('examination_id',$examination_id)->exists()) {
				ExaminationResultDetailsModel::where('student_id',$student_id)->where('examination_id',$examination_id)->delete();                                            
			}
			AssignExamStudentModel::where('student_id',$student_id)->where('examination_id',$examination_id)->delete();                                           
		}
		$assign_exam_data[]=[
			'examination_id'=>$examination_id,
			'student_id'=>$student_id,
			'client_id'=>$client_id,
			'created_by'=>$student_id
		];
		AssignExamStudentModel::insert($assign_exam_data);                                            
		return true;
	}

  public static function getAdminResult($examination_id)
  {

    $details_result = DB::select("

    SELECT
    rd.`assign_exam_student_id`,
    ecd.group_name,
    ec.configuration_name,
    sum(COALESCE(rd.weightage)) as get_marks_,
    sum(COALESCE(rd.negative_marks)) as negative_marks,

    sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,

    if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
    sum(if(rd.answer_status='c',1,0)) as get_correct,
    ecd.max_attempt_question - sum(if(rd.answer_status in('c','p','i'),1,0)) as not_attempted,
    ecd.max_attempt_question as total_question,

    sum(if(rd.answer_status='i',1,0))  as get_incorrect,

    ecd.pass_marks,

    rd.examination_configuration_details_id
    FROM
    `adm_tran_result_details` as rd

    JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_details_id =rd.examination_configuration_details_id
    JOIN adm_mst_examination_configuration ec on ec.examination_configuration_id = ecd.examination_configuration_id
    JOIN adm_tran_examination_question as eq on eq.examination_id = rd.examination_id and eq.question_id = rd.question_id
    JOIN adm_tran_student_examination as se on se.examination_configuration_details_id = rd.examination_configuration_details_id and se.assign_exam_student_id = rd.assign_exam_student_id and se.question_id = rd.question_id
    WHERE
    rd.examination_id = $examination_id
    -- rd.`assign_exam_student_id` = 26

    GROUP BY rd.examination_configuration_details_id,rd.assign_exam_student_id;
    ");



    $result = array();
    foreach($details_result as $key=>$value)
    {
      $result[$value->assign_exam_student_id][]=$value;
    }




    $result_samary = DB::select("
    SELECT 
      users.id,
      users.full_name,
      users.dob,
      users.email,
      sch.name as school_name,
      sect.name as section_name,
      strm.name as stream,
      t1.assign_exam_student_id,
      sum(t1.get_marks) as actual_total_get_marks,
      sum(t1.get_marks_) as original_total_get_marks,
      sum(t1.negative_marks) as original_total_negative_marks,
      CAST(COUNT(*) AS CHAR) as total_row,
      CAST(ROW_NUMBER() OVER(ORDER BY SUM(t1.get_marks) DESC) AS CHAR) AS rank_,
      CONCAT('".AWS_PATH_SHOW."/profile_img/',users.user_img) AS img_path
    FROM adm_tran_assign_exam_student as t2
    JOIN users on t2.student_id = users.id and users.user_type='s'
    JOIN adm_tran_program_student as ps ON ps.user_id = users.id and ps.is_active = 'y'
    LEFT JOIN adm_mst_section as sch ON ps.section_id = sch.section_id
    LEFT JOIN adm_mst_section as sect ON ps.section_id_2 = sect.section_id 
    LEFT JOIN adm_mst_section as strm ON ps.section_id_3 = strm.section_id 
    JOIN
    (
      SELECT
        rd.`assign_exam_student_id`,
        ecd.group_name,
        ec.configuration_name,
        sum(COALESCE(rd.weightage)) as get_marks_,
        sum(COALESCE(rd.negative_marks)) as negative_marks,
        sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,
        if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
        sum(if(rd.answer_status='c',1,0)) as get_correct,
        ecd.max_attempt_question - sum(if(rd.answer_status in('c','p','i'),1,0)) as not_attempted,
        ecd.max_attempt_question as total_question,
        sum(if(rd.answer_status='i',1,0))  as get_incorrect,
        ecd.pass_marks,
        rd.examination_configuration_details_id
    FROM `adm_tran_result_details` as rd
    JOIN adm_mst_examination_configuration_details as ecd ON ecd.examination_configuration_details_id =rd.examination_configuration_details_id
    JOIN adm_mst_examination_configuration ec ON ec.examination_configuration_id = ecd.examination_configuration_id
    JOIN adm_tran_examination_question as eq ON eq.examination_id = rd.examination_id and eq.question_id = rd.question_id
    JOIN adm_tran_student_examination as se ON se.examination_configuration_details_id = rd.examination_configuration_details_id and se.assign_exam_student_id = rd.assign_exam_student_id and se.question_id = rd.question_id
    WHERE
    rd.examination_id = $examination_id
    GROUP BY rd.examination_configuration_details_id,rd.assign_exam_student_id) as t1 on t1.assign_exam_student_id = t2.assign_exam_student_id
    GROUP BY t1.assign_exam_student_id ORDER BY actual_total_get_marks DESC;");
    $final_result = array();
    foreach($result_samary as $key=>$value)
    {
      if(isset($result[$value->assign_exam_student_id]))
      {
        $final_result['leaderboar'][]=$value;
      }
    }
    return($final_result);
  }


  public static function getStudentPerformance($examination_id,$student_id)
  {


    $data['student_id'] = DB::table('adm_tran_assign_exam_student')->where('examination_id',$examination_id)->where('student_id',$student_id)->count() ? DB::table('adm_tran_assign_exam_student')->where('examination_id',$examination_id)->where('student_id',$student_id)->first()->assign_exam_student_id : 0;
    $data['user_info'] = DB::table('users')->find($student_id);

    $data['exam_id'] = $examination_id;

      
      $chartData = array();
      /*Data*/
      if($examination_id)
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
            c.examination_id = ".$examination_id."  group by c.examination_id having c.examination_id is not null Limit 1"
                  
        );
      
        if(count($exam_info)){

          $data['exam_info'] = $exam_info[0];

         /*Rank List*/

         
          

         $data['Rank_list'] = DB::Select("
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
        JOIN users as u on u.id=rd.student_id   and u.user_type = 's' 
        WHERE
            rd.examination_id = ".$examination_id."
        GROUP BY
            rd.student_id

        ORDER BY get_marks DESC) as t1 

        ");

        
        if(count($data['Rank_list'])){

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
        JOIN users as u on u.id=rd.student_id    and u.user_type = 's'
        WHERE
            rd.examination_id = ".$examination_id."
        GROUP BY
            rd.student_id

        ORDER BY get_marks DESC) as t1) as t2 where t2.id =".$student_id

                );

         $data['my_rank'] = $my_rank = $my_rank_sql[0];



        //dd($this->data['my_rank']); 
        /*Get persentage*/
        $get_persentage = $my_rank->total_marks ? ($my_rank->get_marks / $my_rank->total_marks * 100) : 0; 

        $get_persentage = round($get_persentage,1);

        /*Get Accuracy*/
        $get_accuracy = ($my_rank->total_question - $my_rank->not_attempted) ? ($my_rank->get_correct * 100) / ($my_rank->total_question - $my_rank->not_attempted)  : 0; 

        $get_accuracy = round($get_accuracy,1);

        /*Correct Persentage*/
        $correct_persentage = round(($my_rank->get_correct*100/$my_rank->total_question),1);



        /*In correct Persentage*/
        $incorrect_persentage = round(($my_rank->get_incorrect*100/$my_rank->total_question),1);


        /*Not Attemp*/




        $not_atm_persentage = round(($my_rank->not_attempted*100/$my_rank->total_question),1);



        /*percentile cal*/
        $percentile_cal = round((((count($data['Rank_list'])-$my_rank->student_rank)+1)/count($data['Rank_list']))*100,2);
        //dd($percentile_cal);
          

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
            'series' => [$percentile_cal],
          )
        );



        } 
        else
        {
          $data['exam_id'] = null;
        }


       /*My rank*/


        }
        else
        {
          $data['exam_id'] = NULL;
        }
      }
      $data['chartData'] = json_encode($chartData);
      return $this->data;
  }


  public Static function getResultSummaryDetails($assign_exam_student_id)
  {





    $sql = "SELECT
    ecd.group_name,
    ec.configuration_name,
    sum(COALESCE(rd.weightage)) as get_marks_,
    sum(COALESCE(rd.negative_marks)) as negative_marks,

    sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,

    if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
    sum(if(rd.answer_status='c',1,0)) as get_correct,
    sum(if(rd.answer_status='p',1,0)) as get_pertial_correct,
    ecd.max_attempt_question - sum(if(rd.answer_status in('c','p','i'),1,0)) as not_attempted,
    ecd.max_attempt_question as total_question,

    sum(if(rd.answer_status='i',1,0))  as get_incorrect,

    ecd.pass_marks,

    rd.examination_configuration_details_id
    FROM
    `adm_tran_result_details` as rd

    JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_details_id =rd.examination_configuration_details_id
    JOIN adm_mst_examination_configuration ec on ec.examination_configuration_id = ecd.examination_configuration_id
    JOIN adm_tran_examination_question as eq on eq.examination_id = rd.examination_id and eq.question_id = rd.question_id
    JOIN adm_tran_student_examination as se on se.examination_configuration_details_id = rd.examination_configuration_details_id and se.assign_exam_student_id = rd.assign_exam_student_id and se.question_id = rd.question_id
    WHERE
    rd.`assign_exam_student_id` = ".$assign_exam_student_id."
    GROUP BY rd.examination_configuration_details_id";
    $result = DB::select($sql);
    return $result;

  } 

  protected function reinitialize_exam($client_id, $student_id,$examination_id)
	{
		if(AssignExamStudentModel::where('student_id',$student_id)->where('examination_id',$examination_id)->exists()) 
		{
			$assign_exam_student_id = AssignExamStudentModel::where('student_id',$student_id)->where('examination_id',$examination_id)
																											->first(['assign_exam_student_id'])->assign_exam_student_id;
			if(StudentExaminationModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();
        // ActivityLog::create_activity_log('delete', 'Student Exam','-100');                                            
			}
      // Delete from Student examination final
      if(StudentExaminationFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();
        // ActivityLog::create_activity_log('delete', 'Student Exam Final','-100');                                            
			}

			if(StudentExaminationOptionModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationOptionModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();
        // ActivityLog::create_activity_log('delete', 'Student Exam Option','-100');                                            
			}

      // Delete from Student examination Option final
      if(StudentExaminationOptionFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationOptionFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();
        // ActivityLog::create_activity_log('delete', 'Student Exam Option Final','-100');                                            
			}


			if(StudentExaminationMatchingOptionModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationMatchingOptionModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();
        // ActivityLog::create_activity_log('delete', 'Student Exam Matching Option','-100');                                            
			}

      // Delete from Student examination matching Option final
      if(StudentExaminationMatchingOptionFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationMatchingOptionFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();
        // ActivityLog::create_activity_log('delete', 'Student Exam Matching Option Final','-100');                                            
			}

      // Delete from Student gradebook data
      if(IndGradeBook::where('student_id',$student_id)->where('examination_id',$examination_id)->exists()) {
				IndGradeBook::where('student_id',$student_id)->where('examination_id',$examination_id)->delete();
        // ActivityLog::create_activity_log('delete', 'Gradebook','-100');                                            

			}

			if(ExaminationResultDetailsModel::where('student_id',$student_id)->where('examination_id',$examination_id)->exists()) {
				ExaminationResultDetailsModel::where('student_id',$student_id)->where('examination_id',$examination_id)->delete();
        // ActivityLog::create_activity_log('delete', 'Exam Result Details','-100');                                            
			}
			AssignExamStudentModel::where('student_id',$student_id)->where('examination_id',$examination_id)->delete();
      // ActivityLog::create_activity_log('delete', 'Assign Exam Student',$assign_exam_student_id);                                            

		}
		$assign_exam_data[]=[
			'examination_id'=>$examination_id,
			'student_id'=>$student_id,
			'client_id'=>$client_id,
			'created_by'=>$student_id
		];
		AssignExamStudentModel::insert($assign_exam_data);
    // ActivityLog::create_activity_log('create', 'Assign Exam Student','-100');                                            
		return true;
	}




}
