<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

use Auth;
use DB;

use App\Helpers\ImageHelper;

class LessonPlanModel extends Model
{
  public Static function getAllLessonPlans($userId,$mstCoursesId,$courseId)
  {
    $lessonPlansCO = collect(DB::select("SELECT t1.*
      FROM
      (SELECT
        tlpc.teacher_lesson_plan_course_id,
        tlpc.user_id, 
        tlpc.mst_courses_id, 
        tlpcs.teacher_lesson_plan_course_session_id, 
        tlpcs.lesson_plan_id, 
        lp.module_title, 
        lp.learning_outcome, 
        lp.resource, 
        lpc.co_id, 
        co.co_order, 
        co.description,
        rlps.is_complete as partial_status
      FROM adm_tran_teacher_lesson_plan_course AS tlpc
      JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpc.teacher_lesson_plan_course_id = tlpcs.teacher_lesson_plan_course_id
      JOIN adm_tran_lesson_plan AS lp ON lp.lesson_plan_id = tlpcs.lesson_plan_id
      LEFT JOIN adm_mst_routine_lesson_plan_session AS rlps ON rlps.teacher_lesson_plan_course_session_id = tlpcs.teacher_lesson_plan_course_session_id
      LEFT JOIN adm_tran_lesson_plan_cos AS lpc ON lpc.lesson_plan_id = lp.lesson_plan_id AND lpc.lesson_plan_units_id IS NULL
      LEFT JOIN adm_mst_co as co on co.co_id = lpc.co_id
      WHERE tlpc.user_id = $userId AND tlpc.mst_courses_id = $mstCoursesId GROUP BY lp.lesson_plan_id, lpc.co_id) as t1
      LEFT JOIN (
        SELECT
          tlpcs.lesson_plan_id
        FROM adm_mst_routine_lesson_plan_session AS rlps
        JOIN adm_tran_routine AS r ON r.routine_id = rlps.routine_id AND r.course_id = $courseId
        JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
        WHERE rlps.is_complete = 'c'
      ) as t2 ON t1.lesson_plan_id = t2.lesson_plan_id
      WHERE t2.lesson_plan_id IS NULL"));

    $lessonPlansBTL = collect(DB::select("SELECT t1.*
      FROM
      (SELECT 
        tlpc.teacher_lesson_plan_course_id, 
        tlpc.user_id, 
        tlpc.mst_courses_id, 
        tlpcs.teacher_lesson_plan_course_session_id, 
        tlpcs.lesson_plan_id, 
        lp.module_title, 
        lp.learning_outcome, 
        lp.resource, 
        lpbt.blooms_taxonomy_level_id, 
        btl.name as btl_name 
      FROM adm_tran_teacher_lesson_plan_course AS tlpc
      JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpc.teacher_lesson_plan_course_id = tlpcs.teacher_lesson_plan_course_id
      JOIN adm_tran_lesson_plan AS lp ON lp.lesson_plan_id = tlpcs.lesson_plan_id
      LEFT JOIN adm_tran_lesson_plan_blooms_taxonomy as lpbt on lpbt.lesson_plan_id =lp.lesson_plan_id and lpbt.lesson_plan_units_id is null
      LEFT JOIN adm_mst_blooms_taxonomy_level as btl on btl.blooms_taxonomy_level_id = lpbt.blooms_taxonomy_level_id
      WHERE tlpc.user_id = $userId AND tlpc.mst_courses_id = $mstCoursesId) as t1
      LEFT JOIN (
        SELECT
          tlpcs.lesson_plan_id
        FROM adm_mst_routine_lesson_plan_session AS rlps
        JOIN adm_tran_routine AS r ON r.routine_id = rlps.routine_id AND r.course_id = $courseId
        JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
        WHERE rlps.is_complete = 'c'
      ) as t2 ON t1.lesson_plan_id = t2.lesson_plan_id
      WHERE t2.lesson_plan_id IS NULL"));

    $lessonPlansUnitsCO = collect(DB::select("SELECT t1.*
      FROM
      (SELECT
        tlpc.teacher_lesson_plan_course_id,
        tlpc.`user_id`,
        tlpc.mst_courses_id,
        tlpcs.teacher_lesson_plan_course_session_id,
        tlpcs.lesson_plan_id,
        lp.module_title,
        lp.learning_outcome,
        lp.resource,
        lpu.lesson_plan_units_id,
        lpu.order_of_units,
        lpu.unit_title,
        lpu.learning_outcome as unit_learning_outcome,
        rlps.partial_status as unit_status,
        lpc.co_id,
        co.co_order,
        co.description
      FROM `adm_tran_teacher_lesson_plan_course` AS tlpc
      JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpc.teacher_lesson_plan_course_id = tlpcs.teacher_lesson_plan_course_id
      JOIN adm_tran_lesson_plan AS lp ON lp.lesson_plan_id = tlpcs.lesson_plan_id
      JOIN adm_tran_lesson_plan_units as lpu on lpu.lesson_plan_id = lp.lesson_plan_id
      LEFT JOIN adm_mst_routine_lesson_plan_session AS rlps ON rlps.teacher_lesson_plan_course_session_id = tlpcs.teacher_lesson_plan_course_session_id AND lpu.lesson_plan_units_id = rlps.lesson_plan_units_id
      LEFT JOIN adm_tran_lesson_plan_cos AS lpc ON lpc.lesson_plan_id = lp.lesson_plan_id AND lpc.lesson_plan_units_id = lpu.lesson_plan_units_id
      LEFT JOIN adm_mst_co as co on co.co_id = lpc.co_id
      WHERE tlpc.user_id = $userId AND tlpc.mst_courses_id = $mstCoursesId) as t1
      LEFT JOIN (
        SELECT
          tlpcs.lesson_plan_id
        FROM adm_mst_routine_lesson_plan_session AS rlps
        JOIN adm_tran_routine AS r ON r.routine_id = rlps.routine_id AND r.course_id = $courseId
        JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
        WHERE rlps.is_complete = 'c'
      ) as t2 ON t1.lesson_plan_id = t2.lesson_plan_id
      WHERE t2.lesson_plan_id IS NULL"));

    $lessonPlansUnitsBTL = collect(DB::select("SELECT t1.*
      FROM
      (SELECT
        tlpc.teacher_lesson_plan_course_id,
        tlpc.`user_id`,
        tlpc.mst_courses_id,
        tlpcs.teacher_lesson_plan_course_session_id,
        tlpcs.lesson_plan_id,
        lp.module_title,
        lp.learning_outcome,
        lp.resource,
        lpu.lesson_plan_units_id,
        lpu.order_of_units,
        lpu.unit_title,
        lpu.learning_outcome as unit_learning_outcome,
        lpbt.blooms_taxonomy_level_id,
        btl.name as btl_name,
        btl.description as btl_description
      FROM `adm_tran_teacher_lesson_plan_course` AS tlpc
      JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpc.teacher_lesson_plan_course_id = tlpcs.teacher_lesson_plan_course_id
      JOIN adm_tran_lesson_plan AS lp ON lp.lesson_plan_id = tlpcs.lesson_plan_id
      JOIN adm_tran_lesson_plan_units as lpu on lpu.lesson_plan_id = lp.lesson_plan_id
      LEFT JOIN adm_tran_lesson_plan_blooms_taxonomy as lpbt on lpbt.lesson_plan_id =lp.lesson_plan_id and lpbt.lesson_plan_units_id = lpu.lesson_plan_units_id
      LEFT JOIN adm_mst_blooms_taxonomy_level as btl on btl.blooms_taxonomy_level_id = lpbt.blooms_taxonomy_level_id 
      WHERE tlpc.user_id = $userId AND tlpc.mst_courses_id = $mstCoursesId) as t1
      LEFT JOIN (
        SELECT
          tlpcs.lesson_plan_id
        FROM adm_mst_routine_lesson_plan_session AS rlps
        JOIN adm_tran_routine AS r ON r.routine_id = rlps.routine_id AND r.course_id = $courseId
        JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
        WHERE rlps.is_complete = 'c'
      ) as t2 ON t1.lesson_plan_id = t2.lesson_plan_id
      WHERE t2.lesson_plan_id IS NULL"));

    $lessonPlansExams = collect(DB::select("SELECT t1.*
      FROM
      (SELECT
        tlpc.teacher_lesson_plan_course_id,
        tlpc.`user_id`,
        tlpc.mst_courses_id,
        tlpcs.teacher_lesson_plan_course_session_id,
        tlpcs.lesson_plan_id,
        lp.module_title,
        lp.learning_outcome,
        lp.resource,
        elp.examination_id,
        elp.examination_lesson_plan_id,
        elp.pop_quiz_order_number,
        elp.exam_type,
        elp.validity,
        e.name as exam_name,
        COUNT(eq.examination_question_id) as total_questions
      FROM `adm_tran_teacher_lesson_plan_course` AS tlpc
      JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpc.teacher_lesson_plan_course_id = tlpcs.teacher_lesson_plan_course_id
      JOIN adm_tran_lesson_plan AS lp ON lp.lesson_plan_id = tlpcs.lesson_plan_id
      LEFT JOIN adm_mst_examination_lesson_plan as elp ON elp.lesson_plan_id = lp.lesson_plan_id AND elp.is_active = 'y'
      LEFT JOIN adm_tran_examination as e ON e.examination_id = elp.examination_id
      LEFT JOIN adm_tran_examination_question as eq ON eq.examination_id = elp.examination_id
      WHERE tlpc.user_id = $userId AND tlpc.mst_courses_id = $mstCoursesId
      GROUP BY elp.examination_id) as t1
      LEFT JOIN (
        SELECT
          tlpcs.lesson_plan_id
        FROM adm_mst_routine_lesson_plan_session AS rlps
        JOIN adm_tran_routine AS r ON r.routine_id = rlps.routine_id AND r.course_id = $courseId
        JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
        WHERE rlps.is_complete = 'c'
      ) as t2 ON t1.lesson_plan_id = t2.lesson_plan_id
      WHERE t2.lesson_plan_id IS NULL"));

    $lessonPlansReason = collect(DB::select("SELECT t1.*
      FROM
      (SELECT
        tlpc.teacher_lesson_plan_course_id,
        tlpc.user_id, 
        tlpc.mst_courses_id, 
        tlpcs.teacher_lesson_plan_course_session_id, 
        tlpcs.lesson_plan_id, 
        lp.module_title, 
        lp.learning_outcome, 
        lp.resource,
        lpr.lesson_plan_reason_id, 
        lpr.reason,
        lpr.created_at
      FROM adm_tran_teacher_lesson_plan_course AS tlpc
      JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpc.teacher_lesson_plan_course_id = tlpcs.teacher_lesson_plan_course_id
      JOIN adm_tran_lesson_plan AS lp ON lp.lesson_plan_id = tlpcs.lesson_plan_id
      LEFT JOIN adm_mst_routine_lesson_plan_session AS rlps ON rlps.teacher_lesson_plan_course_session_id = tlpcs.teacher_lesson_plan_course_session_id
      LEFT JOIN adm_mst_lesson_plan_reason AS lpr ON lpr.routine_lesson_plan_session_id = rlps.routine_lesson_plan_session_id
      WHERE tlpc.user_id = $userId AND tlpc.mst_courses_id = $mstCoursesId ORDER BY lpr.created_at DESC) as t1
      LEFT JOIN (
        SELECT
          tlpcs.lesson_plan_id
        FROM adm_mst_routine_lesson_plan_session AS rlps
        JOIN adm_tran_routine AS r ON r.routine_id = rlps.routine_id AND r.course_id = $courseId
        JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
        WHERE rlps.is_complete = 'c'
      ) as t2 ON t1.lesson_plan_id = t2.lesson_plan_id
      WHERE t2.lesson_plan_id IS NULL"));

    $mergedData = $lessonPlansCO->groupBy('lesson_plan_id')->map(function ($coGroup) use ($lessonPlansBTL, $lessonPlansUnitsCO, $lessonPlansUnitsBTL, $lessonPlansExams, $lessonPlansReason) {
      $first = $coGroup->first();
  
      // Fetch Bloom's Taxonomy for this lesson plan
      $btlGroup = $lessonPlansBTL->where('lesson_plan_id', $first->lesson_plan_id);
  
      // Fetch Units for this lesson plan
      $unitGroup = $lessonPlansUnitsCO->where('lesson_plan_id', $first->lesson_plan_id)->unique('lesson_plan_units_id')->map(function ($unit) use ($lessonPlansUnitsBTL, $lessonPlansUnitsCO) {
          
        // Fetch class outcomes related to this specific unit (using `lesson_plan_units_id`)
        $unitClassOutcomes = $lessonPlansUnitsCO->where('lesson_plan_units_id', $unit->lesson_plan_units_id)->filter(fn($item) => !is_null($item->co_id));
  
        // Fetch Bloom's Taxonomy Levels related to this specific unit
        $unitBTL = $lessonPlansUnitsBTL->where('lesson_plan_units_id', $unit->lesson_plan_units_id)->filter(fn($item) => !is_null($item->blooms_taxonomy_level_id));
  
        return [
          'unitId'  => (int)$unit->lesson_plan_units_id,
          'unitTitle' => (string)$unit->unit_title,
          'unitLearingOutcomes' => (string)$unit->unit_learning_outcome,
          'unitStatus' => (string)$unit->unit_status,
          'classOutcomes' => $unitClassOutcomes->map(fn($item) => [
              'id' => (int)$item->co_id,
              'title' => (string)'CO'.$item->co_order,
              'description' => (string)$item->description,
          ])->values(),
          'bloomsTaxonomyLevels' => $unitBTL->map(fn($item) => [
              'id' => (int)$item->blooms_taxonomy_level_id,
              'title' => (string)$item->btl_name,
          ])->values(),
        ];
      });

      //Fetch Incomplete Reason
      $reasonGroup = $lessonPlansReason->where('lesson_plan_id', $first->lesson_plan_id)->filter(fn($item) => !is_null($item->lesson_plan_reason_id));
      $topicLeft = $reasonGroup->map(fn($item) => [
        'reason' => (string)$item->reason,
        'reasonDate' => (string)$item->created_at
      ])->values();
  
      // Fetch Exams and Assignments
      $taskGroup = $lessonPlansExams->where('lesson_plan_id', $first->lesson_plan_id);
      $popQuizzes = $taskGroup->where('exam_type', 'q')->map(fn($item) => [
          'examId' => (int)$item->examination_id,
          'examinationLessonPlanId' => (int)$item->examination_lesson_plan_id,
          'title' => (string)$item->exam_name,
          'totalQuestions' => (int)$item->total_questions
      ])->values();
  
      $assignments = $taskGroup->where('exam_type', 'a')->map(fn($item) => [
          'examId' => (int)$item->examination_id,
          'examinationLessonPlanId' => (int)$item->examination_lesson_plan_id,
          'title' => (string)$item->exam_name,
          'totalQuestions' => (int)$item->total_questions
      ])->values();
  
      return [
          'lessonPlanId' => (int)$first->lesson_plan_id,
          'lessonPlanCourseSessionId' => (int)$first->teacher_lesson_plan_course_session_id,
          'details' => [
              'title' => (string)$first->module_title ?? "",
              'partial_status' => (string)$first->partial_status ?? "",
              'learningOutcomes' => (string)$first->learning_outcome ?? "",
              'resourses' => (string)$first->resource ?? "",
              'classOutcomes' => $coGroup
                  ->filter(fn($item) => !is_null($item->co_id))
                  ->map(fn($item) => [
                      'id' => (int)$item->co_id,
                      'title' => (string)'CO'.$item->co_order,
                      'description' => (string)$item->description,
                  ])->values(),
              'bloomsTaxonomyLevels' => $btlGroup
                  ->filter(fn($item) => !is_null($item->blooms_taxonomy_level_id))
                  ->map(fn($item) => [
                      'id' => (int)$item->blooms_taxonomy_level_id,
                      'title' => (string)$item->btl_name,
                  ])->values(),
              'units' => $unitGroup->values(),
              'topicsLeft' => $topicLeft
          ],
          'tasks' => [
              'popQuizes' => $popQuizzes,
              'assignments' => $assignments
          ]
      ];
    })->values();
  
    return $mergedData;
  }

  public static function getSingleLessonPlanByRoutineId($userId,$classId)
  {
    // Get basic lesson plan & session info
    $lessonPlan = collect(DB::select("
        SELECT
            tlpc.teacher_lesson_plan_course_id,
            tlpc.user_id, 
            tlpcs.teacher_lesson_plan_course_session_id, 
            tlpcs.lesson_plan_id, 
            lp.module_title, 
            lp.learning_outcome, 
            lp.resource,
            rlps.routine_lesson_plan_session_id,
            rlps.teacher_lesson_plan_course_session_id,
            rlps.partial_status as status
        FROM adm_mst_routine_lesson_plan_session AS rlps
        JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
        JOIN adm_tran_teacher_lesson_plan_course AS tlpc ON tlpc.teacher_lesson_plan_course_id = tlpcs.teacher_lesson_plan_course_id
        JOIN adm_tran_lesson_plan AS lp ON lp.lesson_plan_id = tlpcs.lesson_plan_id
        WHERE rlps.routine_id = $classId"))->first();

    if (!$lessonPlan) {
        return null;
    }

    $lessonPlanId = $lessonPlan->lesson_plan_id;
    // $routineLessonPlanSessionId = $lessonPlan->routine_lesson_plan_session_id;
    // $teacherLessonPlanCourseSessionId = $lessonPlan->teacher_lesson_plan_course_session_id;

    // Class Outcomes (without units)
    $coList = collect(DB::select("
        SELECT DISTINCT
          lpc.co_id,
          co.co_order, 
          co.description
        FROM adm_mst_routine_lesson_plan_session AS rlps
        JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
        JOIN adm_tran_teacher_lesson_plan_course AS tlpc ON tlpc.teacher_lesson_plan_course_id = tlpcs.teacher_lesson_plan_course_id
        JOIN adm_tran_lesson_plan AS lp ON lp.lesson_plan_id = tlpcs.lesson_plan_id
        JOIN adm_tran_lesson_plan_cos AS lpc ON lpc.lesson_plan_id = lp.lesson_plan_id AND lpc.lesson_plan_units_id IS NULL
        JOIN adm_mst_co AS co ON co.co_id = lpc.co_id
        WHERE rlps.routine_id = ?
        ORDER BY co.co_order
    ", [$classId]));

    // Bloom's Taxonomy (without units)
    $btlList = collect(DB::select("
        SELECT DISTINCT 
          lpbt.blooms_taxonomy_level_id,
          btl.name as btl_name
        FROM adm_mst_routine_lesson_plan_session AS rlps
        JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
        JOIN adm_tran_teacher_lesson_plan_course AS tlpc ON tlpc.teacher_lesson_plan_course_id = tlpcs.teacher_lesson_plan_course_id
        JOIN adm_tran_lesson_plan AS lp ON lp.lesson_plan_id = tlpcs.lesson_plan_id
        JOIN adm_tran_lesson_plan_blooms_taxonomy AS lpbt ON lpbt.lesson_plan_id = lp.lesson_plan_id AND lpbt.lesson_plan_units_id IS NULL 
        JOIN adm_mst_blooms_taxonomy_level AS btl ON btl.blooms_taxonomy_level_id = lpbt.blooms_taxonomy_level_id
        WHERE rlps.routine_id = ?
        ORDER BY lpbt.blooms_taxonomy_level_id
    ", [$classId]));

    // Units
    $units = collect(DB::select("
        SELECT 
          lpu.lesson_plan_units_id, 
          lpu.order_of_units, 
          lpu.unit_title, 
          lpu.learning_outcome
        FROM adm_mst_routine_lesson_plan_session AS rlps
        JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
        JOIN adm_tran_teacher_lesson_plan_course AS tlpc ON tlpc.teacher_lesson_plan_course_id = tlpcs.teacher_lesson_plan_course_id
        JOIN adm_tran_lesson_plan AS lp ON lp.lesson_plan_id = tlpcs.lesson_plan_id
        JOIN adm_tran_lesson_plan_units AS lpu ON lpu.lesson_plan_id = lp.lesson_plan_id AND rlps.lesson_plan_units_id = lpu.lesson_plan_units_id
        WHERE rlps.routine_id = ?
    ", [$classId]));

    // Units COs
    $unitsCO = collect(DB::select("
        SELECT 
          lpc.lesson_plan_units_id, 
          lpc.co_id, 
          co.co_order, 
          co.description
        FROM adm_mst_routine_lesson_plan_session AS rlps
        JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
        JOIN adm_tran_teacher_lesson_plan_course AS tlpc ON tlpc.teacher_lesson_plan_course_id = tlpcs.teacher_lesson_plan_course_id
        JOIN adm_tran_lesson_plan AS lp ON lp.lesson_plan_id = tlpcs.lesson_plan_id
        JOIN adm_tran_lesson_plan_units AS lpu ON lpu.lesson_plan_id = lp.lesson_plan_id AND rlps.lesson_plan_units_id = lpu.lesson_plan_units_id
        JOIN adm_tran_lesson_plan_cos AS lpc ON lpu.lesson_plan_units_id = lpc.lesson_plan_units_id
        JOIN adm_mst_co AS co ON co.co_id = lpc.co_id
        WHERE rlps.routine_id = ?
        ORDER BY co.co_order
    ", [$classId]));

    // Units Bloom's
    $unitsBTL = collect(DB::select("
        SELECT 
          lpbt.lesson_plan_units_id, 
          lpbt.blooms_taxonomy_level_id, 
          btl.name as btl_name
        FROM adm_mst_routine_lesson_plan_session AS rlps
        JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
        JOIN adm_tran_teacher_lesson_plan_course AS tlpc ON tlpc.teacher_lesson_plan_course_id = tlpcs.teacher_lesson_plan_course_id
        JOIN adm_tran_lesson_plan AS lp ON lp.lesson_plan_id = tlpcs.lesson_plan_id
        JOIN adm_tran_lesson_plan_units AS lpu ON lpu.lesson_plan_id = lp.lesson_plan_id AND rlps.lesson_plan_units_id = lpu.lesson_plan_units_id
        JOIN adm_tran_lesson_plan_blooms_taxonomy AS lpbt ON lpu.lesson_plan_units_id = lpbt.lesson_plan_units_id
        JOIN adm_mst_blooms_taxonomy_level AS btl ON btl.blooms_taxonomy_level_id = lpbt.blooms_taxonomy_level_id
        WHERE rlps.routine_id = ?
        ORDER BY lpbt.blooms_taxonomy_level_id
    ", [$classId]));

    $lessonPlansExams = collect(DB::select("
        SELECT t2.*, rlps.routine_id, elps.start_time, elps.duration, COUNT(aes1.assign_exam_student_id) as total_assigned_count
        FROM
        (
          SELECT t1.*, COUNT(aes.assign_exam_student_id) as assigned_count, SUM(IF(rd.answer_status = 'c', 1, 0)) AS total_correct_answer
          FROM
          (
            SELECT
                elp.examination_id, elp.examination_lesson_plan_id, elp.pop_quiz_order_number, elp.exam_type, elp.validity, e.name as exam_name, COUNT(eq.examination_question_id) as total_questions
            FROM `adm_mst_examination_lesson_plan` AS elp
            JOIN adm_tran_examination as e ON e.examination_id = elp.examination_id
            LEFT JOIN adm_tran_examination_question as eq ON eq.examination_id = elp.examination_id
            WHERE elp.lesson_plan_id = $lessonPlanId
            GROUP BY elp.examination_id
          ) AS t1 
          LEFT JOIN adm_tran_assign_exam_student as aes ON aes.examination_id = t1.examination_id AND aes.routine_lesson_plan_session_id IS NOT NULL AND aes.student_id = $userId AND aes.start_time IS NOT NULL
          LEFT JOIN adm_tran_result_details as rd ON rd.assign_exam_student_id = aes.assign_exam_student_id AND rd.student_id = $userId
          GROUP BY t1.examination_id
        ) AS t2
        LEFT JOIN adm_tran_assign_exam_student as aes1 ON aes1.examination_id = t2.examination_id AND aes1.routine_lesson_plan_session_id IS NOT NULL
        LEFT JOIN adm_mst_routine_lesson_plan_session as rlps ON rlps.routine_lesson_plan_session_id = aes1.routine_lesson_plan_session_id
        LEFT JOIN adm_tran_examination_lesson_plan_schedule as elps ON elps.routine_lesson_plan_session_id = rlps.routine_lesson_plan_session_id AND elps.examination_lesson_plan_id = t2.examination_lesson_plan_id
        GROUP BY t2.examination_id"));

    $lessonPlansReason = collect(DB::select("
      SELECT
          lpr.lesson_plan_reason_id, lpr.reason, lpr.created_at
      FROM adm_mst_lesson_plan_reason AS lpr
      JOIN adm_mst_routine_lesson_plan_session AS rlps ON rlps.routine_lesson_plan_session_id = lpr.routine_lesson_plan_session_id
      JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs ON rlps.teacher_lesson_plan_course_session_id = tlpcs.teacher_lesson_plan_course_session_id
      WHERE tlpcs.lesson_plan_id = ?
      ", [$lessonPlanId]));

    $unitData = $units->map(function ($unit) use ($unitsCO, $unitsBTL) {
        $unitCOs = $unitsCO->where('lesson_plan_units_id', $unit->lesson_plan_units_id)->filter(fn($c) => !is_null($c->co_id));
        $unitBTLs = $unitsBTL->where('lesson_plan_units_id', $unit->lesson_plan_units_id)->filter(fn($b) => !is_null($b->blooms_taxonomy_level_id));
        return [
            'unitId'  => (int)$unit->lesson_plan_units_id,
            'unitTitle' => (string) $unit->unit_title,
            'unitLearingOutcomes' => (string) $unit->learning_outcome,
            'classOutcomes' => $unitCOs->map(fn($c) => [
                'id' => (int)$c->co_id,
                'title' => (string)'CO'.$c->co_order,
                'description' => (string)$c->description,
            ])->values(),
            'bloomsTaxonomyLevels' => $unitBTLs->map(fn($b) => [
                'id' => (int)$b->blooms_taxonomy_level_id,
                'title' => (string)$b->btl_name,
            ])->values(),
        ];
    });

    //Fetch Incomplete Reason
    $reasonGroup = $lessonPlansReason->filter(fn($item) => !is_null($item->lesson_plan_reason_id));
    $topicLeft = $reasonGroup->map(fn($item) => [
      'reason' => (string)$item->reason,
      'reasonDate' => (string)$item->created_at
    ])->values();

    // Fetch Exams and Assignments
    $popQuizzes = $lessonPlansExams->where('exam_type', 'q')->map(fn($item) => [
        'examId' => (int)$item->examination_id,
        'examinationLessonPlanId' => (int)$item->examination_lesson_plan_id,
        'title' => (string)$item->exam_name,
        'totalQuestions' => (int)$item->total_questions,
        'examInitiated' => (int)$item->total_assigned_count ? 'true' : 'false',
        'examInitiatedClass' => $item->routine_id ? (string)$item->routine_id : NULL,
        'examInitiatedAt' => $item->start_time ? (string)$item->start_time : NULL,
        'examDuration' => $item->duration ? (string)$item->duration : NULL,
        'examGiven' => (int)$item->assigned_count ? 'true' : 'false',
        'totalCorrectAnswers' => (int)$item->total_correct_answer,
    ])->values();

    $assignments = $lessonPlansExams->where('exam_type', 'a')->map(fn($item) => [
        'examId' => (int)$item->examination_id,
        'examinationLessonPlanId' => (int)$item->examination_lesson_plan_id,
        'title' => (string)$item->exam_name,
        'totalQuestions' => (int)$item->total_questions,
        'examInitiated' => (int)$item->total_assigned_count ? 'true' : 'false',
        'examInitiatedClass' => $item->routine_id ? (string)$item->routine_id : NULL,
        'examInitiatedAt' => $item->start_time ? (string)$item->start_time : NULL,
        'examDuration' => $item->duration ? (string)$item->duration : NULL,
        'examGiven' => (int)$item->assigned_count ? 'true' : 'false',
        'totalCorrectAnswers' => (int)$item->total_correct_answer
    ])->values();

    return [
        'lessonPlanId' => (int)$lessonPlanId,
        'lessonPlanCourseSessionId' => (int)$lessonPlan->teacher_lesson_plan_course_session_id,
        'status' => (string)$lessonPlan->status,
        'details' => [
            'title' => (string)$lessonPlan->module_title,
            'learningOutcomes' => (string)$lessonPlan->learning_outcome,
            'resources' => (string)$lessonPlan->resource,
            'classOutcomes' => $coList->map(fn($c) => [
                'id' => (int)$c->co_id,
                'title' => (string)'CO'.$c->co_order,
                'description' => (string)$c->description,
            ])->values(),
            'bloomsTaxonomyLevels' => $btlList->map(fn($b) => [
                'id' => (int)$b->blooms_taxonomy_level_id,
                'title' => (string)$b->btl_name,
            ])->values(),
            'units' => $unitData->values(),
            'topicsLeft' => $topicLeft
        ],
        'tasks' => [
            'popQuizes' => $popQuizzes,
            'assignments' => $assignments
        ]
    ];
  }

  public Static function getLessonPlanReviewDetails($userType,$examinationLessonPlanId,$teacherLessonPlanCourseSessionId,$courseId, $join="JOIN")
  {
    $lessonPlanExamReviewDetails = collect(DB::select("SELECT
        elp.examination_id,
        elp.exam_type,
        e.name,
        eq.question_id,
        q.question_txt,
        q.question_img,
        q.question_hint_txt,
        q.question_type_id,
        qt.name AS question_type_name,
        eq.weightage,
        qo.question_option_id,
        qo.option_value,
        qo.is_correct,
        t.num_student,
        COUNT(t1.assign_exam_student_id) as num_ans_ind_opt_student,
        (COUNT(t1.assign_exam_student_id) * 100 / t.num_student) as give_opt_percentage,
        elps.start_time,
        elps.end_time,
        elps.duration,
        ec.total_marks as exam_total_marks
      FROM
        `adm_mst_routine_lesson_plan_session` AS rlps

      JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs
      ON
        tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
      JOIN adm_mst_examination_lesson_plan AS elp
      ON
        elp.lesson_plan_id = tlpcs.lesson_plan_id AND elp.examination_lesson_plan_id = $examinationLessonPlanId
      JOIN adm_tran_examination_question AS eq
      ON
        eq.examination_id = elp.examination_id
      JOIN adm_tran_examination AS e
      ON
        e.examination_id = elp.examination_id

      JOIN adm_mst_examination_configuration AS ec
      ON
        e.exam_configuration_id = ec.examination_configuration_id


      JOIN adm_tran_question AS q
      ON
        q.question_id = eq.question_id
      JOIN adm_mst_question_type AS qt
      ON
        q.question_type_id = qt.question_type_id
      $join adm_tran_examination_lesson_plan_schedule AS elps
      ON
        elps.routine_lesson_plan_session_id = rlps.routine_lesson_plan_session_id AND elps.examination_lesson_plan_id = $examinationLessonPlanId
      LEFT JOIN(
            
          SELECT
            elp.examination_id,
            COUNT(
                DISTINCT aes.assign_exam_student_id
              ) AS num_student,
          rlps.routine_lesson_plan_session_id
          FROM
            `adm_mst_routine_lesson_plan_session` AS rlps
          JOIN adm_tran_routine AS r
          ON
            r.routine_id = rlps.routine_id AND r.course_id = $courseId
          JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs
          ON
            tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
          JOIN adm_mst_examination_lesson_plan AS elp
          ON
            elp.lesson_plan_id = tlpcs.lesson_plan_id AND elp.examination_lesson_plan_id = $examinationLessonPlanId
          JOIN adm_tran_assign_exam_student AS aes
          ON
            aes.examination_id = elp.examination_id AND aes.routine_lesson_plan_session_id = rlps.`routine_lesson_plan_session_id`
          WHERE
            tlpcs.teacher_lesson_plan_course_session_id = $teacherLessonPlanCourseSessionId
          ) AS t
      ON
        t.examination_id = elp.examination_id and t.routine_lesson_plan_session_id = rlps.routine_lesson_plan_session_id
      LEFT JOIN adm_tran_question_option AS qo
      ON
        qo.question_id = eq.question_id
      
      LEFT JOIN(
            
          SELECT
              elp.examination_id,
            aes.assign_exam_student_id,
            se.question_id,
            se.ans1,
            se.ans2,
            se.ans3,
            se.ans4,
            se.ans5,
            se.desc_ans1,
            se.desc_ans2,
            se.doc_ans1,
            se.doc_ans2
          FROM
            `adm_mst_routine_lesson_plan_session` AS rlps
          JOIN adm_tran_routine AS r
          ON
            r.routine_id = rlps.routine_id AND r.course_id = $courseId
          JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs
          ON
            tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
          JOIN adm_mst_examination_lesson_plan AS elp
          ON
            elp.lesson_plan_id = tlpcs.lesson_plan_id AND elp.examination_lesson_plan_id = $examinationLessonPlanId
          JOIN adm_tran_assign_exam_student AS aes
          ON
            aes.examination_id = elp.examination_id AND aes.routine_lesson_plan_session_id = rlps.`routine_lesson_plan_session_id`
          LEFT JOIN adm_tran_student_examination_final AS se
          ON
            se.assign_exam_student_id = aes.assign_exam_student_id
          WHERE
            tlpcs.teacher_lesson_plan_course_session_id = $teacherLessonPlanCourseSessionId
          ) AS t1
      ON
        t1.question_id = eq.question_id and (t1.ans1 = qo.question_option_id or t1.ans2=qo.question_option_id or t1.ans3=qo.question_option_id or t1.ans4=qo.question_option_id or t1.desc_ans1 IS NULL  or t1.desc_ans2 IS NULL or t1.doc_ans1 IS NULL or t1.doc_ans2 IS NULL) 
        
      GROUP BY
        eq.question_id,
        qo.question_option_id"));
    

    $grouped = $lessonPlanExamReviewDetails->groupBy('question_id')->map(function ($items, $questionId) {
      $first = $items->first();
      $examType = (string)$first->exam_type;

      $question = [
        'questionId' => (int)$first->question_id,
        'questionTypeId' => (int)$first->question_type_id,
        'questionType' => (string)$first->question_type_name,
        'questionTitle' => (string)$first->question_txt,
        'questionAudio' => ((!empty($first->question_img) && ImageHelper::file_exists_check('question_file/'.$first->question_img)) ? AWS_PATH_SHOW.'/question_file/'.$first->question_img : NULL),
        'questionHint' => (string)$first->question_hint_txt,
        'questionMarks' => $first->weightage
      ];

      if ($examType === 'q') {
          $question['questionOptions'] = $items->map(function ($item) {
              return [
                  'optionId' => (int)$item->question_option_id,
                  'optionValue' => (string)$item->option_value,
                  'isCorrect' => ($item->is_correct === 'on' ? 'true' : 'false'),
                  'totalStudentChecked' => (int)$item->num_ans_ind_opt_student,
                  'percentage' => round($item->give_opt_percentage, 2),
              ];
          })->values();
      }

      return $question;

    })->values();
    return $lessonPlanExamReviewDetails->isEmpty() ? [] :
    [
      'examId' => (int)$lessonPlanExamReviewDetails->first()->examination_id ?? null,
      'examType' => (string)$lessonPlanExamReviewDetails->first()->exam_type,
      'examTitle' => (string)$lessonPlanExamReviewDetails->first()->name,
      'examStartTime' => (string)$lessonPlanExamReviewDetails->first()->start_time,
      'examEndTime' => (string)$lessonPlanExamReviewDetails->first()->end_time,
      'duration' => (string)$lessonPlanExamReviewDetails->first()->duration,
      'total_marks' => $lessonPlanExamReviewDetails->first()->exam_total_marks,
      'totalStudents' => (int)$lessonPlanExamReviewDetails->first()->num_student,
      'questions' => $grouped,
    ];
  }

  public Static function getLessonPlanExamStudents($examinationLessonPlanId,$routineLessonPlanSessionId)
  {
    $lessonPlanExamStudents = collect(DB::select("
      SELECT
        aes.assign_exam_student_id,
        aes.student_id,
        u.full_name,
        CONCAT(SUBSTRING(u.fname, 1, 1), SUBSTRING(u.lname, 1, 1)) AS student_short_name,
        u.user_img,
        COALESCE(SUM(eq.weightage),0) AS total_marks,
        COALESCE(SUM(rd.weightage),0) AS student_marks,
        if(sa.attendence_type = 1 , 'Present', 'Absent') as class_present_status,
        CASE WHEN aes.start_time IS NULL THEN 'not_given'
            WHEN aes.end_at IS NULL THEN 'not_submitted'
            WHEN aes.end_at IS NOT NULL AND aes.is_result_publish = 'n' THEN 'result_not_yet_published'
            WHEN aes.end_at IS NOT NULL AND aes.is_result_publish = 'y' THEN 'result_published'
            END as exam_status
        FROM
            `adm_mst_examination_lesson_plan` AS elp
        JOIN `adm_tran_examination` AS e ON e.examination_id = elp.examination_id
        JOIN `adm_tran_examination_question` AS eq ON eq.examination_id = elp.examination_id
        JOIN `adm_tran_assign_exam_student` AS aes ON aes.examination_id = elp.examination_id AND aes.routine_lesson_plan_session_id = $routineLessonPlanSessionId
        JOIN `adm_mst_routine_lesson_plan_session` AS rlps on rlps.routine_lesson_plan_session_id = aes.routine_lesson_plan_session_id
        JOIN `users` AS u ON u.id = aes.student_id
        left join `adm_trn_student_attendence` as sa on sa.routine_id = rlps.routine_id AND aes.student_id = sa.student_id
        LEFT JOIN `adm_tran_result_details` AS rd ON rd.assign_exam_student_id = aes.assign_exam_student_id AND eq.question_id = rd.question_id
        WHERE elp.examination_lesson_plan_id = $examinationLessonPlanId
        GROUP BY aes.assign_exam_student_id;
    "));
    $results = $lessonPlanExamStudents->map(function ($item) {
      $studentProfile = NULL;
      if(!empty($item->user_img) && ImageHelper::file_exists_check('profile_img/'.$item->user_img)) 
      {
        $studentProfile = AWS_PATH_SHOW.'/profile_img/'.$item->user_img;
      }
      return [
        'studentId'     => (int)$item->student_id,
        'studentName'   => (string)$item->full_name,
        'studentProfile'=> ($studentProfile ? (string)$studentProfile : NULL),
        'studentMarks'  => (string)$item->student_marks,
        'totalMarks'    => (string)$item->total_marks,
        'examStatus'    => (string)$item->exam_status,
        'class_present_status' => (string)$item->class_present_status
      ];
    });
    return $results;
  }

}