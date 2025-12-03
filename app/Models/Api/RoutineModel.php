<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use DB;
use Carbon\Carbon;

class RoutineModel extends Model
{
    public static function getClassDetails($user_id, $user_type, $termId=NULL, $semesterId=NULL, $programId=NULL, $page, $limit, $keyword = NULL, $isComplete=null, $isForToday = null)
    {
      // Get the current date and time
      $currentDate = Carbon::now()->toDateString();
      $currentTime = Carbon::now()->toTimeString();
      $data['total_record'] = 0;  
      if($user_type=='s') 
      {
        $temp_sql = "DROP TEMPORARY TABLE IF EXISTS temp_op_table;
                CREATE TEMPORARY TABLE temp_op_table 
                SELECT 
                  routine.routine_id,
                  cs.section_id,
                  routine.course_id,
                  cs.user_id,
                  routine.location,
                  routine.program_id,
                  routine_head.routine_type,
                  routine.date,
                  routine.start_time,
                  routine.end_time,
                  routine.class_joining_link,
                  u.full_name AS teacher_name,
                  u.user_img AS teacher_image
                FROM
                  `adm_tran_routine` AS `routine`
                INNER JOIN `adm_tran_routine_header` AS `routine_head`
                ON
                  `routine`.`routine_header_id` = `routine_head`.`routine_header_id`
                INNER JOIN `adm_tran_routine_header_section` AS `rhs`
                ON
                  `rhs`.`routine_header_id` = `routine_head`.`routine_header_id`
                INNER JOIN `users` AS `u`
                ON
                  `u`.`id` = `routine_head`.`user_id`
                INNER JOIN `adm_tran_course_student` AS `cs`
                ON
                  `cs`.`course_id` = `routine`.`course_id` AND(
                      `cs`.`section_id` = `rhs`.`section_id` OR `rhs`.`section_id` IS NULL
                  )
                WHERE
                    `cs`.`user_id` = $user_id AND `routine`.`is_active` = 'y' AND `routine_head`.`is_deleted` = 'n'";

                if($termId) {
                  $temp_sql .= " AND routine_head.term_id = $termId";
                }
                if($semesterId) {
                  //$temp_sql .= " AND routine_head.program_id = $semesterId";
                }
                if($isForToday == 'yes') {
                  $temp_sql .= " AND DATE(routine.date) = '$currentDate'";
                  if($isComplete == 'yes') {
                    $temp_sql .= " AND TIME(routine.end_time) < '$currentTime'";
                  } else if($isComplete == 'no') {
                    $temp_sql .= " AND TIME(routine.end_time) >= '$currentTime'";
                  }
                } else {
                  if($isComplete == 'yes') {
                    $temp_sql .= " AND (DATE(routine.date) < '$currentDate' OR TIME(routine.end_time) < '$currentTime')";
                  } else if($isComplete == 'no') {
                    $temp_sql .= " AND (DATE(routine.date) > '$currentDate' OR (DATE(routine.date) = '$currentDate' AND TIME(routine.end_time) > '$currentTime'))";
                  }
                }
        $temp_sql .= " GROUP BY `routine`.`routine_id`";
        if($isComplete == 'yes') {
          $temp_sql .= " ORDER BY CONCAT(routine.date,'T',routine_head.start_time) DESC";
        }
        else {
          $temp_sql .= " ORDER BY CONCAT(routine.date,'T',routine_head.start_time) ASC";
        }
        DB::statement($temp_sql);
        
        $classes = DB::table('temp_op_table AS r')
                  ->join('courses', 'r.course_id', '=', 'courses.id')
                  ->join('adm_mst_university_program_course AS upc', 'upc.mst_courses_id', '=', 'courses.mst_courses_id')
                  ->join('adm_mst_university_program AS up', 'up.university_program_id', '=', 'upc.university_program_id')
                  ->join('adm_mst_section AS section', 'r.section_id', '=', 'section.section_id')
                  ->join('adm_trn_term AS t', 't.term_id', '=', 'courses.term_id')
                  ->join('adm_tran_program_student AS ps', function ($join) {
                      $join->on('ps.university_program_id', '=', 'up.university_program_id')
                          ->on('courses.term_id', '=', 'ps.term_id')
                          ->on('r.user_id', '=', 'ps.user_id');
                  })
                  ->leftJoin('adm_mst_program AS program', 'r.program_id', '=', 'program.program_id')
                  ->leftJoin('adm_mst_routine_lesson_plan_session as rlps','rlps.routine_id','r.routine_id')
                  ->leftJoin('adm_tran_teacher_lesson_plan_course_session as tlpcs','tlpcs.teacher_lesson_plan_course_session_id','rlps.teacher_lesson_plan_course_session_id')
                  ->leftJoin('adm_tran_lesson_plan as lp','lp.lesson_plan_id','tlpcs.lesson_plan_id')
                  ->leftJoin('adm_tran_venue AS venue', 'r.location', '=', 'venue.venue_id')
                  ->leftJoin('adm_tran_academic_struct as center','center.academic_struct_id','venue.account_struct_id')
                  ->leftJoin('adm_trn_student_attendence AS sa', function ($join) use ($user_id) {
                      $join->on('sa.routine_id', '=', 'r.routine_id')
                          ->where('sa.student_id', '=', $user_id);
                  })
                  ->groupBy('r.routine_id')
                  ->select([
                      'r.routine_id',
                      't.term_name',
                      't.term_id',
                      DB::raw("CASE WHEN r.routine_type = 'on' THEN 'Online' ELSE 'Offline' END AS class_mode"),
                      DB::raw("CONCAT(r.date, 'T', r.start_time) AS date"),
                      DB::raw("CASE 
                                  WHEN r.date > '$currentDate' THEN 'Upcoming' 
                                  WHEN r.date = '$currentDate' AND r.start_time >= '$currentTime' THEN 'Scheduled' 
                                  WHEN r.date < '$currentDate' OR r.end_time < '$currentTime' THEN 'Completed' 
                                  ELSE 'Ongoing' 
                              END AS class_status"),
                      DB::raw("IF(sa.student_attendence_id, 'true', 'false') AS present"),
                      'up.university_program_id AS programId',
                      'up.name AS programName',
                      'courses.id AS courseId',
                      'courses.title AS courseName',
                      'section.section_id AS sectionId',
                      'section.name AS sectionName',
                      DB::raw("FLOOR((TIME_TO_SEC(r.end_time) - TIME_TO_SEC(r.start_time)) / 60) AS duration"),
                      'venue.name AS location',
                      'center.latitude',
                      'center.longitude',
                      'center.distance',
                      'lp.lesson_plan_id',
                      'lp.module_title as lesson_plan_title',
                      'rlps.partial_status as lesson_plan_status',
                      DB::raw("IF(r.class_joining_link, r.class_joining_link, '') AS join_link"),
                      DB::raw("'' AS record_link"),
                      'r.teacher_name',
                      'r.teacher_image',
                  ]);
        if($termId) {
          $classes = $classes->where('t.term_id',$termId);
        }
        if($semesterId) {
          //$classes = $classes->where('r.program_id',$semesterId);
        }
        if($programId) {
          $classes = $classes->where('up.university_program_id',$programId);
        }
        if($isForToday == 'yes') {
          $classes = $classes->whereRaw("DATE(r.date) = '$currentDate'");
          if($isComplete == 'yes') {
            $classes = $classes->whereRaw("TIME(r.end_time) < '$currentTime'");
          } else if($isComplete == 'no') {
            $classes = $classes->whereRaw("TIME(r.end_time) >= '$currentTime'");
          }
        } else {
          if($isComplete == 'yes') {
            $classes = $classes->whereRaw("(DATE(r.date) < '$currentDate' OR (DATE(r.date) = '$currentDate' AND TIME(r.end_time) < '$currentTime'))");
          } else if($isComplete == 'no') {
            $classes = $classes->whereRaw("(DATE(r.date) > '$currentDate' OR (DATE(r.date) = '$currentDate' AND TIME(r.end_time) > '$currentTime'))");
          }
        }
        if($keyword)
        {
          $classes = $classes->where(function($condition) use ($keyword) {
            $condition->whereRaw('LOWER(program.name) LIKE ?', ['%' . strtolower($keyword) . '%'])
                      ->orWhereRaw('LOWER(courses.title) LIKE ?', ['%' . strtolower($keyword) . '%'])
                      ->orWhereRaw('LOWER(r.location) LIKE ?', ['%' . strtolower($keyword) . '%'])
                      ->orWhereRaw('LOWER(r.teacher_name) LIKE ?', ['%' . strtolower($keyword) . '%']);
          });
        }
        $data['total_record'] = $classes->distinct()->count('r.routine_id');
        $classes = $classes->limit($limit)->offset(($page - 1) * $limit);
        $data['classes'] = $classes->get();
        return $data; 
      }
      else
      {
        $classes =  DB::table('adm_tran_routine as routine')
                      ->join('adm_tran_routine_header as routine_head','routine.routine_header_id','routine_head.routine_header_id')
                      ->join('adm_tran_routine_header_section as rhs','rhs.routine_header_id','routine_head.routine_header_id')
                      ->join('users as u', 'u.id', 'routine_head.user_id')
                      ->join('courses','courses.id','routine.course_id')
                      ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                      ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                      ->join('adm_trn_course_user as cu',function($join) use ($user_id){
                        $join->on('cu.course_id','routine.course_id');
                        $join->where('cu.user_id','=', $user_id);
                      })
                      ->join('adm_mst_program as program','program.program_id','courses.program_id')
                      ->join('adm_mst_program as ps','ps.program_id','courses.program_id')
                      ->join('adm_trn_term as t','t.term_id','courses.term_id')
                      ->join('adm_mst_section as section', function($join) { // Updated (AMIT)
                        $join->on('section.section_id','rhs.section_id');
                        //$join->on('cu.section_id', 'rhs.section_id');
                      })
                      ->leftJoin('adm_trn_course_section_unprogram as csup', function($join) { // Updated (AMIT)
                        $join->on('csup.term_id','courses.term_id');
                        $join->on('csup.course_id', 'cu.course_id');
                        $join->on('csup.section_id', 'rhs.section_id');
                      })
                      ->leftJoin('adm_mst_university_program as up2','up2.university_program_id','csup.university_program_id')
                      ->leftJoin('adm_mst_routine_lesson_plan_session as rlps','rlps.routine_id','routine.routine_id')
                      ->leftJoin('adm_tran_teacher_lesson_plan_course_session as tlpcs','tlpcs.teacher_lesson_plan_course_session_id','rlps.teacher_lesson_plan_course_session_id')
                      ->leftJoin('adm_tran_lesson_plan as lp','lp.lesson_plan_id','tlpcs.lesson_plan_id')
                      ->leftJoin('adm_tran_venue as venue','routine.location','venue.venue_id')
                      ->leftJoin('adm_tran_academic_struct as center','center.academic_struct_id','venue.account_struct_id')
                      ->leftJoin('adm_trn_student_attendence as sa',function($join){
                          $join->on('sa.routine_id','routine.routine_id');
                      })
                      ->where('routine.user_id',$user_id)
                      ->where('routine.is_active','y')
                      ->where('routine_head.is_deleted','n');
        if($termId) {
          $classes = $classes->where('routine_head.term_id',$termId);
        }
        if($semesterId) {
          //$classes = $classes->where('ps.program_id',$semesterId);
        }
        if($programId) {
          $classes = $classes->where('up.university_program_id',$programId);
        }

        if($isForToday == 'yes') {
          $classes = $classes->whereRaw("DATE(routine.date) = '$currentDate'");
          if($isComplete == 'yes') {
            $classes = $classes->whereRaw("TIME(routine.end_time) < '$currentTime'");
          } else if($isComplete == 'no') {
            $classes = $classes->whereRaw("TIME(routine.end_time) >= '$currentTime'");
          }
        } else {
          if($isComplete == 'yes') {
            $classes = $classes->whereRaw("(DATE(routine.date) < '$currentDate' OR (DATE(routine.date) = '$currentDate' AND TIME(routine.end_time) < '$currentTime'))");
          } else if($isComplete == 'no') {
            $classes = $classes->whereRaw("(DATE(routine.date) > '$currentDate' OR (DATE(routine.date) = '$currentDate' AND TIME(routine.end_time) > '$currentTime'))");
          }
        }
        if($keyword)
        {
          $classes = $classes->where(function($condition) use ($keyword) {
            $condition->whereRaw('LOWER(program.name) LIKE ?', ['%' . strtolower($keyword) . '%'])
                      ->orWhereRaw('LOWER(courses.title) LIKE ?', ['%' . strtolower($keyword) . '%'])
                      ->orWhereRaw('LOWER(routine.location) LIKE ?', ['%' . strtolower($keyword) . '%'])
                      ->orWhereRaw('LOWER(u.fname) LIKE ?', ['%' . strtolower($keyword) . '%']);
          });
        }
        $classes = $classes->selectRaw("
                        routine.routine_id,
                        t.term_name,
                        t.term_id,
                        CASE WHEN routine_head.routine_type = 'on' THEN 'Online' ELSE 'Offline' END as class_mode,
                        CONCAT(routine.date, 'T', routine_head.start_time) as date,
                        CASE
                          WHEN routine.date > '$currentDate' THEN 'Upcoming'
                          WHEN routine.date = '$currentDate' AND routine.start_time >= '$currentTime' THEN 'Scheduled'
                          WHEN routine.date < '$currentDate' OR routine.end_time < '$currentTime' THEN 'Completed'
                          ELSE 'Ongoing'
                        END AS class_status,
                        IF(sa.student_attendence_id,'true','false') as present,
                        up.university_program_id as programId,
                        if(up2.name IS NULL, up.name, up2.name) as programName,
                        
                        courses.id as courseId,
                        courses.title as courseName,
                        GROUP_CONCAT(DISTINCT section.section_id ORDER BY section.section_id SEPARATOR ',') as sectionId,
                        GROUP_CONCAT(DISTINCT section.name ORDER BY section.name SEPARATOR ', ') as sectionName,
                        FLOOR((TIME_TO_SEC(routine.end_time) - TIME_TO_SEC(routine.start_time))/60) as duration,
                        venue.name as location,
                        center.latitude,
                        center.longitude,
                        center.distance,
                        lp.lesson_plan_id,
                        lp.module_title as lesson_plan_title,
                        rlps.partial_status as lesson_plan_status,
                        IF(routine.class_joining_link,routine.class_joining_link,'') as join_link, 
                        '' as record_link,
                        concat(u.fname,' ',u.lname) as teacher_name,
                        user_img as teacher_image
                    ")
                    ->groupBy('routine.routine_id');
        if($isComplete == 'yes') {
          $classes = $classes->orderByRaw("CONCAT(routine.date, 'T', routine_head.start_time) DESC");
        }
        else {
          $classes = $classes->orderByRaw("CONCAT(routine.date, 'T', routine_head.start_time) ASC");
        }
        $total_record = $classes->get();
        $data['total_record'] = $classes->distinct()->count('routine.routine_id');
        $classes = $classes->limit($limit)->offset(($page - 1) * $limit);
        $data['classes'] = $classes->get();
        return $data;
      }
      return $data;
    }

    public static function getClassStudents($routine_id)
    {
      return  DB::table('adm_tran_routine as r')
                ->join('adm_tran_routine_header as routine_head','r.routine_header_id','routine_head.routine_header_id')
                ->join('adm_tran_routine_header_section as rhs','rhs.routine_header_id','r.routine_header_id')
                
                
                // ->join('adm_tran_course_student',function($join) use($routine_id) {
                //   $join->on('r.course_id','adm_tran_course_student.course_id')
                //       ->on('rhs.section_id','adm_tran_course_student.section_id')
                //       ->where('r.routine_id',$routine_id);
                // })

                ->leftjoin('adm_tran_routine_header_group as rhg','rhg.routine_header_id','routine_head.routine_header_id')
                ->join('adm_tran_course_student', function($join) use ($routine_id) {
                      $join->on('r.course_id', '=', 'adm_tran_course_student.course_id')
                          ->on('rhs.section_id', '=', 'adm_tran_course_student.section_id')
                          ->where('r.routine_id', $routine_id)
                          ->where(function($q) {
                              $q->whereColumn('rhs.university_program_id', 'adm_tran_course_student.university_program_id')
                                ->orWhereNull('rhs.university_program_id')
                                ->orWhereNull('adm_tran_course_student.university_program_id');
                          })
                          ->where(function ($query) {
                              $query->on('adm_tran_course_student.group_id', '=', 'rhg.group_id')
                                    ->orWhereNull('adm_tran_course_student.group_id');
                                    //->orWhereNull('rhg.group_id');
                          });

                  })


                ->join('adm_mst_section as s','s.section_id','adm_tran_course_student.section_id')
                ->leftJoin('adm_trn_student_attendence as sa',function($join) use($routine_id) {
                  $join->on('sa.student_id','adm_tran_course_student.user_id')
                       ->where('sa.routine_id',$routine_id);
                })
                ->join('courses as c','c.id','r.course_id')
                ->join('users as u','u.id','adm_tran_course_student.user_id')


                ->leftJoin('adm_tran_program_student as ps',function($join){
                  $join->on('ps.user_id','adm_tran_course_student.user_id')
                    ->on('ps.term_id','c.term_id');
                })
                ->leftjoin('adm_mst_program as p','p.program_id','ps.program_id')
                ->groupBy('adm_tran_course_student.user_id')
                ->orderBy('adm_tran_course_student.user_id')
                ->select(
                  'p.name as semester_name',
                  's.name as section_name',
                  'adm_tran_course_student.user_id',
                  'u.full_name',
                  'u.email',
                  'u.user_img',
                  'u.identification_number',
                  'u.erp_id',
                  DB::raw("
                      CASE 
                          WHEN sa.attendence_type = '1' THEN 'Present'
                          WHEN sa.attendence_type = '0' THEN 'Absent'
                          ELSE 'Unmarked'
                      END as attendence_type
                  ")
                )
                ->get();
    }

    public static function fetchEvents($user_id, $user_type, $client_id, $term_id, $program_id, $semester_id)
    {
      if($user_type=='s') 
      {
        $class_event =  DB::table('adm_tran_routine as routine')
                        ->join('adm_tran_routine_header as routine_head','routine.routine_header_id','routine_head.routine_header_id')
                        ->join('adm_tran_routine_header_section as rhs','rhs.routine_header_id','routine_head.routine_header_id')
                        ->join('courses','routine.course_id','courses.id')
                        ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                        ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                        ->join('users as u', 'u.id', 'routine_head.user_id')
                        ->Join('adm_tran_course_student as cs', function ($join) {
                          $join->on('cs.course_id', '=', 'routine.course_id')
                              ->where(function ($query) {
                                  $query->on('cs.section_id', '=', 'rhs.section_id');
                                      //->orWhere('routine.section_id', '=', null);
                              })
                              ->orWhereNull('cs.course_id');
                        })
                        ->leftJoin('adm_tran_venue as v', 'v.venue_id', 'routine.location')
                        
                        ->leftjoin('adm_tran_routine_header_group as rhg','rhg.routine_header_id','routine_head.routine_header_id')
                        ->leftjoin('adm_mst_groups as g','rhg.group_id','g.group_id')

                        ->where('routine.client_id',$client_id)
                        ->where('cs.user_id',$user_id)
                        ->where('routine_head.is_deleted','n')
                        ->where('routine.is_active','y')
                        ->where('courses.term_id',$term_id)
                        ->where('up.university_program_id',$program_id)
                        ->where('courses.program_id', $semester_id)
                        ->selectRaw("
                          routine.routine_id as id,
                          routine_head.routine_categories as eventCategory,
                          NULL as eventType,
                          routine_head.description as eventName,
                          IF(routine_head.routine_type = 'on', 'Online', 'Offline') as eventMode,
                          IF(routine_head.routine_type = 'on', '#ff9f43', '#7367f0') as eventColor,
                          CONCAT(routine.date, 'T', routine_head.start_time) as startDate,
                          CONCAT(routine.date, 'T', routine_head.end_time) as endDate,
                          IFNULL(v.name,NULL) as location,
                          NULL as description,
                          routine.is_conducted as isConducted,
                          up.university_program_id as programId,
                          up.name as programName,
                          courses.id as courseId,
                          courses.title as courseName,
                          u.id as teacherId,
                          u.full_name as teacherName,
                          u.user_img as teacherImage
                        ")->groupBy('routine.routine_id')->get();
        
        $exam_event = DB::table('adm_tran_examination as e')
                        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'e.exam_configuration_id')
                        ->leftJoin('courses', 'courses.id', '=', 'ecd.course_id')
                        ->leftJoin('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                        ->leftJoin('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                        ->leftJoin('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
                        ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id','e.examination_id')
                        ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

                          $join->on('elps.examination_id', '=', 'aes.examination_id')
                  
                               ->orOn('elps.course_structure_content_session_id', '=', 'aes.course_structure_content_session_id')
                  
                               ->orOn('elps.routine_lesson_plan_session_id', '=', 'aes.routine_lesson_plan_session_id')
                  
                               ->orOn('elps.course_survey_header_id', '=', 'aes.course_survey_header_id');
                  
                        })
                        ->leftJoin('users as u', 'u.id', '=', 'aet.teacher_id')
                        ->where('e.client_id',$client_id)
                        ->where('aes.student_id',$user_id)
                        ->where('e.exam_type', 'e')
                        ->where('e.exam_method','on')
                        ->where('courses.term_id',$term_id)
                        ->where('up.university_program_id',$program_id)
                        ->where('courses.program_id', $semester_id)
                        ->groupBy('e.examination_id')
                        ->selectRaw("
                          e.examination_id as id,
                          'Exam' as eventCategory,
                          NULL as eventType,
                          e.name as eventName,
                          IF(e.exam_method = 'on', 'Online', 'Offline') as eventMode,
                          '#28c76f' as eventColor,
                          CONCAT(DATE_FORMAT(elps.start_time, '%Y-%m-%d'), 'T', TIME_FORMAT(elps.start_time, '%H:%i:%s')) as startDate,
                          CONCAT(DATE_FORMAT(elps.end_time, '%Y-%m-%d'), 'T', TIME_FORMAT(elps.end_time, '%H:%i:%s')) as endDate,
                          NULL as location,
                          NULL as description,
                          NULL as isConducted,
                          up.university_program_id as programId,
                          up.name as programName,
                          courses.id as courseId,
                          courses.title as courseName,
                          u.id as teacherId,
                          u.full_name as teacherName,
                          u.user_img as teacherImage
                        ")->get();

        
        $calendar_events = $class_event->merge($exam_event);
      }
      else
      {
        $class_event =  DB::table('adm_tran_routine as routine')
                        ->join('adm_tran_routine_header as routine_head','routine.routine_header_id','routine_head.routine_header_id')
                        ->join('courses','routine.course_id','courses.id')
                        ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                        ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                        ->join('users as u', 'u.id', 'routine_head.user_id')
                        ->leftJoin('adm_tran_venue as v', 'v.venue_id', 'routine.location')
                        ->where('routine.client_id',$client_id)
                        ->where('u.id',$user_id)
                        ->where('routine_head.is_deleted','n')
                        ->where('routine.is_active','y')
                        ->selectRaw("
                          routine.routine_id as id,
                          routine_head.routine_categories as eventCategory,
                          NULL as eventType,
                          routine_head.description as eventName,
                          IF(routine_head.routine_type = 'on', 'Online', 'Offline') as eventMode,
                          IF(routine_head.routine_type = 'on', '#ff9f43', '#7367f0') as eventColor,
                          CONCAT(routine.date, 'T', routine_head.start_time) as startDate,
                          CONCAT(routine.date, 'T', routine_head.end_time) as endDate,
                          IFNULL(v.name,NULL) as location,
                          NULL as description,
                          routine.is_conducted as isConducted,
                          up.university_program_id as programId,
                          up.name as programName,
                          courses.id as courseId,
                          courses.title as courseName,
                          u.id as teacherId,
                          u.full_name as teacherName,
                          u.user_img as teacherImage
                        ")->groupBy('routine.routine_id')->get();

        $exam_event = DB::table('adm_tran_examination as e')
                        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'e.exam_configuration_id')
                        ->leftJoin('courses', 'courses.id', '=', 'ecd.course_id')
                        ->leftJoin('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                        ->leftJoin('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                        ->leftJoin('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
                        ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id','e.examination_id')
                        ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

                          $join->on('elps.examination_id', '=', 'aes.examination_id')
                  
                               ->orOn('elps.course_structure_content_session_id', '=', 'aes.course_structure_content_session_id')
                  
                               ->orOn('elps.routine_lesson_plan_session_id', '=', 'aes.routine_lesson_plan_session_id')
                  
                               ->orOn('elps.course_survey_header_id', '=', 'aes.course_survey_header_id');
                  
                      })
                        ->leftJoin('users as u', 'u.id', '=', 'aet.teacher_id')
                        ->where('e.client_id',$client_id)
                        ->where('aet.teacher_id',$user_id)
                        ->where('e.exam_type', 'e')
                        ->where('e.exam_method','on')
                        ->groupBy('e.examination_id')
                        ->selectRaw("
                          e.examination_id as id,
                          'Exam' as eventCategory,
                          NULL as eventType,
                          e.name as eventName,
                          IF(e.exam_method = 'on', 'Online', 'Offline') as eventMode,
                          '#28c76f' as eventColor,
                          CONCAT(DATE_FORMAT(elps.start_time, '%Y-%m-%d'), 'T', TIME_FORMAT(elps.start_time, '%H:%i:%s')) as startDate,
                          CONCAT(DATE_FORMAT(elps.end_time, '%Y-%m-%d'), 'T', TIME_FORMAT(elps.end_time, '%H:%i:%s')) as endDate,
                          NULL as location,
                          NULL as description,
                          NULL as isConducted,
                          up.university_program_id as programId,
                          up.name as programName,
                          courses.id as courseId,
                          courses.title as courseName,
                          u.id as teacherId,
                          u.full_name as teacherName,
                          u.user_img as teacherImage
                        ")->get();
        $calendar_events = $class_event->merge($exam_event);
      }
      $holiday_event =  DB::table('adm_tran_holy_day_calendar as t1')
                            ->join('adm_mst_holy_day_type as ht','ht.holy_type_id','t1.holy_type_id')
                            // ->join('adm_incr as t2', function($join) {
                            //     $join->whereRaw('t2.id <= DATEDIFF(t1.end_day, t1.start_day) + 1');
                            // })
                            ->where('t1.client_id', $client_id)
                            ->where('t1.is_active', 'y')
                            ->selectRaw("
                              t1.holy_day_calendar_id as id,
                              'Holiday' as eventCategory,
                              ht.name as eventType,
                              t1.name as eventName,
                              NULL as eventMode,
                              '#ea5455' as eventColor,
                              CONCAT(DATE_FORMAT(t1.start_day, '%Y-%m-%d'), 'T00:00:00') as startDate,
                              CONCAT(DATE_FORMAT(t1.end_day, '%Y-%m-%d'), 'T00:00:00') as endDate,
                              NULL as location,
                              NULL as description,
                              NULL as isConducted,
                              NULL as programId,
                              NULL as programName,
                              NULL as courseId,
                              NULL as courseName,
                              NULL as teacherId,
                              NULL as teacherName,
                              NULL as teacherImage
                            ")
                            ->get();
      $calendar_events = $calendar_events->merge($holiday_event);
      return  $calendar_events;
    }

}
