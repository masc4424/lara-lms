<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\RoutineModel;
class LessonPlan extends Model
{
  protected $table = 'adm_tran_lesson_plan';
  protected $primaryKey = 'lesson_plan_id';

  protected $fillable = [
    'module_title',
    'learning_outcome',
    'resource',
    'client_id',
    'is_active',
    'created_by',
    'updated_by'
  ];

  public static function getLessonPlansByRoutine($routine_id)
  {
    $client_id = Auth::user()->client_id;
    
    $routine_details = RoutineModel::join('courses as c', 'c.id', '=', 'adm_tran_routine.course_id')
        ->join('adm_tran_routine_header as rh', 'rh.routine_header_id', '=', 'adm_tran_routine.routine_header_id')
        ->where('adm_tran_routine.routine_id', $routine_id)
        ->select(
            'adm_tran_routine.*',
            'c.id as course_id',
            'c.title as class_name',
            'rh.routine_type',
            DB::raw('(SELECT COUNT(DISTINCT section_id) FROM adm_tran_routine_header_section WHERE routine_header_id = rh.routine_header_id) as section_count'),
            DB::raw('(SELECT GROUP_CONCAT(DISTINCT s.name ORDER BY s.name ASC SEPARATOR ", ") 
                      FROM adm_tran_routine_header_section AS h
                      JOIN adm_mst_section AS s ON s.section_id = h.section_id
                      WHERE h.routine_header_id = rh.routine_header_id) as section_names')
        )
        ->first();

    if ($routine_details) {
        $routine_details->mode = $routine_details->routine_type == "on" ? 'Online' : 'Offline';
    }
    return $routine_details;
  }

  public static function getLessonPlans($routine_id, $course_id)
  {
    $client_id = Auth::user()->client_id;

    $lesson_plans = DB::table('adm_tran_lesson_plan as lp')
        ->join('adm_tran_teacher_lesson_plan_course_session as cs', 'lp.lesson_plan_id', '=', 'cs.lesson_plan_id')
        ->join('adm_tran_teacher_lesson_plan_course as tlc', 'cs.teacher_lesson_plan_course_id', '=', 'tlc.teacher_lesson_plan_course_id')
        ->join('courses as c', 'c.mst_courses_id', '=', 'tlc.mst_courses_id')
        ->leftJoin('adm_tran_lesson_plan_units as lu', 'lp.lesson_plan_id', '=', 'lu.lesson_plan_id')
        ->leftJoin('adm_tran_lesson_plan_blooms_taxonomy as bl', 'lp.lesson_plan_id', '=', 'bl.lesson_plan_id')
        ->join('adm_mst_blooms_taxonomy_level as btl', 'bl.blooms_taxonomy_level_id', '=', 'btl.blooms_taxonomy_level_id')
        ->join('adm_mst_routine_lesson_plan_session as rlps', function ($join) use ($routine_id) {
            $join->on('rlps.teacher_lesson_plan_course_session_id', '=', 'cs.teacher_lesson_plan_course_session_id')
                ->where('rlps.routine_id', '=', $routine_id)
                ->where('rlps.is_active', '=', 'y');
        })
        ->where('lp.client_id', $client_id)
        ->where('c.id', $course_id)
        ->select(
            'lp.lesson_plan_id',
            'lp.module_title',
            'lp.learning_outcome',
            'cs.teacher_lesson_plan_course_session_id',
            'lu.unit_title',
            'lu.learning_outcome as unit_learning_outcome',
            'btl.name as blooms_taxonomy_level_name',
            'rlps.routine_lesson_plan_session_id'
        )
        ->groupBy('lp.lesson_plan_id', 'lp.module_title', 'cs.teacher_lesson_plan_course_session_id')
        ->get();

    $lessonPlans = $lesson_plans->map(function ($lesson) {
        $lesson->cos = DB::table('adm_tran_lesson_plan_cos as cos')
            ->join('adm_mst_co as amc', 'cos.co_id', '=', 'amc.co_id')
            ->where('cos.lesson_plan_id', $lesson->lesson_plan_id)
            ->select(
                'cos.lesson_plan_cos_id',
                'amc.name',
                'amc.description',
                'amc.co_id'
            )
            ->get();

        $lesson->blooms_taxonomy_levels = DB::table('adm_tran_lesson_plan_blooms_taxonomy as bl')
            ->join('adm_mst_blooms_taxonomy_level as btl', 'bl.blooms_taxonomy_level_id', '=', 'btl.blooms_taxonomy_level_id')
            ->where('bl.lesson_plan_id', $lesson->lesson_plan_id)
            ->whereNull('bl.lesson_plan_units_id')
            ->select(
                'bl.blooms_taxonomy_level_id',
                'btl.name as blooms_taxonomy_level_name'
            )
            ->get();

        $lesson->units = DB::table('adm_tran_lesson_plan_units as lu')
            ->where('lu.lesson_plan_id', $lesson->lesson_plan_id)
            ->select(
                'lu.lesson_plan_units_id',
                'lu.unit_title',
                'lu.learning_outcome as unit_learning_outcome'
            )
            ->get();

        $lesson->units->transform(function ($unit) use ($lesson) {
            $unit->blooms_taxonomy_levels = DB::table('adm_tran_lesson_plan_blooms_taxonomy as bl')
                ->join('adm_mst_blooms_taxonomy_level as btl', 'bl.blooms_taxonomy_level_id', '=', 'btl.blooms_taxonomy_level_id')
                ->where('bl.lesson_plan_id', $lesson->lesson_plan_id)
                ->where('bl.lesson_plan_units_id', $unit->lesson_plan_units_id) 
                ->select(
                    'bl.blooms_taxonomy_level_id',
                    'btl.name as blooms_taxonomy_level_name'
                )
                ->get();
            
            return $unit;
        });

        return $lesson;
    });

    return $lessonPlans;
  }

    // public static function post_quiz_review($routine_lesson_plan_session_id, $examination_lesson_plan_id)
    // {

    //     $result['details']=[
    //         'title'=>'Quiz Title A',
    //         'is_finished'=>'y',
    //         'number_student'=>39,
    //         'section'=>2,
    //         'section_details'=>[
    //             '0'=>[
    //                 'section_name'=>'section-A',
    //                 'section_id'=>'1'
    //             ],
    //             '1'=>[
    //                 'section_name'=>'section-A',
    //                 'section_id'=>'1'
    //             ]

    //         ]
    //     ];

    //     $result['question'][0]=[
    //         'question_id'=>'1',
    //         'question'=>'what is your name?',
    //         'option'=>[
    //             '0'=>[
    //                 'option_id'=>'1234',
    //                 'option'=>'option-1',
    //                 'option_attemp_percentage'=>30,
    //             ],
    //             '1'=>[
    //                 'option_id'=>'1232',
    //                 'option'=>'option-2',
    //                 'option_attemp_percentage'=>75,
    //             ],
    //             '2'=>[
    //                 'option_id'=>'1234',
    //                 'option'=>'option-3',
    //                 'option_attemp_percentage'=>25,
    //             ]



    //         ]

    //     ];


    //     $result['question'][1]=[
    //         'question_id'=>'2345',
    //         'question'=>'what is your nick name?',
    //         'option'=>[
    //             '0'=>[
    //                 'option_id'=>'12344',
    //                 'option'=>'option-1',
    //                 'option_attemp_percentage'=>20,
    //             ],
    //             '1'=>[
    //                 'option_id'=>'12325',
    //                 'option'=>'option-2',
    //                 'option_attemp_percentage'=>75,
    //             ],
    //             '2'=>[
    //                 'option_id'=>'1234',
    //                 'option'=>'option-3',
    //                 'option_attemp_percentage'=>25,
    //             ]



    //         ]

    //     ];
    //     return $result;
        
    // }

    public static function post_quiz_review($routine_lesson_plan_session_id, $examination_lesson_plan_id)
    {
        $sectionDetails = DB::select("
            SELECT t1.*, rhs.*, s.name as section_name FROM (
                SELECT
                    e.name,
                    e.examination_id,
                    r.routine_id,
                    rhs.routine_header_id,
                    COUNT(DISTINCT rhs.routine_header_section_id) AS number_section,
                    COUNT(DISTINCT aes.assign_exam_student_id) as number_of_student
                FROM adm_mst_routine_lesson_plan_session AS rlps
                JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs
                    ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
                JOIN adm_mst_examination_lesson_plan AS elp
                    ON elp.lesson_plan_id = tlpcs.lesson_plan_id AND elp.examination_lesson_plan_id = ?
                JOIN adm_tran_examination AS e
                    ON e.examination_id = elp.examination_id
                JOIN adm_tran_routine AS r
                    ON r.routine_id = rlps.routine_id
                JOIN adm_tran_routine_header_section AS rhs
                    ON rhs.routine_header_id = r.routine_header_id
                JOIN adm_tran_assign_exam_student AS aes
                    ON aes.examination_id = e.examination_id AND aes.routine_lesson_plan_session_id = rlps.routine_lesson_plan_session_id
                WHERE rlps.routine_lesson_plan_session_id = ?
                GROUP BY e.examination_id, r.routine_id, rhs.routine_header_id
            ) AS t1
            JOIN adm_tran_routine_header_section AS rhs ON rhs.routine_header_id = t1.routine_header_id
            JOIN adm_mst_section AS s ON s.section_id = rhs.section_id
        ", [
            $examination_lesson_plan_id,
            $routine_lesson_plan_session_id
        ]);

        $data = DB::select("
            SELECT
                elp.examination_id,
                eq.question_id,
                q.question_txt,
                qo.question_option_id,
                qo.option_value,
                t.num_student,
                COUNT(t1.assign_exam_student_id) AS num_ans_ind_opt_student,
                (COUNT(t1.assign_exam_student_id) * 100 / t.num_student) AS give_opt_percentage
            FROM adm_mst_routine_lesson_plan_session AS rlps
            JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs
                ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
            JOIN adm_mst_examination_lesson_plan AS elp
                ON elp.lesson_plan_id = tlpcs.lesson_plan_id AND elp.examination_lesson_plan_id = ?
            JOIN adm_tran_examination_question AS eq
                ON eq.examination_id = elp.examination_id
            JOIN adm_tran_question_option AS qo
                ON qo.question_id = eq.question_id
            JOIN adm_tran_question AS q
                ON q.question_id = eq.question_id
            JOIN (
                SELECT
                    elp.examination_id,
                    COUNT(DISTINCT aes.assign_exam_student_id) AS num_student
                FROM adm_mst_routine_lesson_plan_session AS rlps
                JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs
                    ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
                JOIN adm_mst_examination_lesson_plan AS elp
                    ON elp.lesson_plan_id = tlpcs.lesson_plan_id AND elp.examination_lesson_plan_id = ?
                JOIN adm_tran_assign_exam_student AS aes
                    ON aes.examination_id = elp.examination_id
                    AND aes.routine_lesson_plan_session_id = rlps.routine_lesson_plan_session_id
                WHERE rlps.routine_lesson_plan_session_id = ?
            ) AS t ON t.examination_id = eq.examination_id
            LEFT JOIN (
                SELECT elp.examination_id,
                    aes.assign_exam_student_id,
                    se.question_id,
                    se.ans1, se.ans2, se.ans3, se.ans4, se.ans5
                FROM adm_mst_routine_lesson_plan_session AS rlps
                JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs
                    ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
                JOIN adm_mst_examination_lesson_plan AS elp
                    ON elp.lesson_plan_id = tlpcs.lesson_plan_id AND elp.examination_lesson_plan_id = ?
                JOIN adm_tran_assign_exam_student AS aes
                    ON aes.examination_id = elp.examination_id
                    AND aes.routine_lesson_plan_session_id = rlps.routine_lesson_plan_session_id
                LEFT JOIN adm_tran_student_examination AS se
                    ON se.assign_exam_student_id = aes.assign_exam_student_id
                WHERE rlps.routine_lesson_plan_session_id = ?
            ) AS t1
                ON t1.question_id = eq.question_id
                AND (
                    qo.question_option_id = t1.ans1 OR qo.question_option_id = t1.ans2 OR
                    qo.question_option_id = t1.ans3 OR qo.question_option_id = t1.ans4
                )
            WHERE rlps.routine_lesson_plan_session_id = ?
            GROUP BY eq.question_id, qo.question_option_id
        ", [
            $examination_lesson_plan_id,
            $examination_lesson_plan_id,
            $routine_lesson_plan_session_id,
            $examination_lesson_plan_id,
            $routine_lesson_plan_session_id,
            $routine_lesson_plan_session_id
        ]);

        $questions = [];
        $questionMap = [];

        foreach ($data as $row) {
            $questionId = $row->question_id;

            if (!isset($questionMap[$questionId])) {
                $questionMap[$questionId] = count($questions);
                $questions[] = [
                    'question_id' => $questionId,
                    'question' => trim(strip_tags(html_entity_decode($row->question_txt))),
                    'option' => []
                ];
            }

            $questions[$questionMap[$questionId]]['option'][] = [
                'option_id' => $row->question_option_id,
                'option' => strip_tags( $row->option_value),
                'option_attemp_percentage' => (float) $row->give_opt_percentage
            ];
        }

        $num_students = $data[0]->num_student ?? 0;

        $result = [
            'details' => [
                'title' => $sectionDetails[0]->name,
                'is_finished' => 'y',
                'number_student' => $num_students,
                'section' => $sectionDetails[0]->number_section,
                'section_details' => collect($sectionDetails)->map(function ($s) {
                    return [
                        'section_id' => $s->section_id,
                        'section_name' => $s->section_name
                    ];
                })->unique('section_id')->values()->all()
            ],
            'question' => $questions
        ];

        return $result;
    }

    public static function view_results($routine_lesson_plan_session_id, $examination_lesson_plan_id)
    {
        $sectionDetails = DB::select("
            SELECT t1.*, rhs.*, s.name as section_name FROM (
                SELECT
                    e.name,
                    e.examination_id,
                    r.routine_id,
                    rhs.routine_header_id,
                    COUNT(DISTINCT rhs.routine_header_section_id) AS number_section,
                    COUNT(DISTINCT aes.assign_exam_student_id) as number_of_student
                FROM adm_mst_routine_lesson_plan_session AS rlps
                JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs
                    ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
                JOIN adm_mst_examination_lesson_plan AS elp
                    ON elp.lesson_plan_id = tlpcs.lesson_plan_id AND elp.examination_lesson_plan_id = ?
                JOIN adm_tran_examination AS e
                    ON e.examination_id = elp.examination_id
                JOIN adm_tran_routine AS r
                    ON r.routine_id = rlps.routine_id
                JOIN adm_tran_routine_header_section AS rhs
                    ON rhs.routine_header_id = r.routine_header_id
                JOIN adm_tran_assign_exam_student AS aes
                    ON aes.examination_id = e.examination_id AND aes.routine_lesson_plan_session_id = rlps.routine_lesson_plan_session_id
                WHERE rlps.routine_lesson_plan_session_id = ?
                GROUP BY e.examination_id, r.routine_id, rhs.routine_header_id
            ) AS t1
            JOIN adm_tran_routine_header_section AS rhs ON rhs.routine_header_id = t1.routine_header_id
            JOIN adm_mst_section AS s ON s.section_id = rhs.section_id
        ", [
            $examination_lesson_plan_id,
            $routine_lesson_plan_session_id
        ]);

        $attempted_students = DB::select("
            SELECT
                elp.examination_id,
                aes.assign_exam_student_id,
                COUNT(se.question_id) AS num_of_question,
                COUNT(se.ans1) AS num_of_give_ans,
                u.id AS user_id,
                u.full_name AS user_name,
                u.user_img AS profile_img,
                CONCAT(SUBSTRING(u.fname, 1, 1), SUBSTRING(u.lname, 1, 1)) AS student_short_name
            FROM adm_mst_routine_lesson_plan_session AS rlps
            JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs
                ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
            JOIN adm_mst_examination_lesson_plan AS elp
                ON elp.lesson_plan_id = tlpcs.lesson_plan_id AND elp.examination_lesson_plan_id = ?
            JOIN adm_tran_assign_exam_student AS aes
                ON aes.examination_id = elp.examination_id
                AND aes.routine_lesson_plan_session_id = rlps.routine_lesson_plan_session_id
                AND aes.start_time IS NOT NULL
            JOIN adm_tran_student_examination AS se
                ON se.assign_exam_student_id = aes.assign_exam_student_id
            JOIN users AS u
                ON u.id = aes.student_id
            WHERE rlps.routine_lesson_plan_session_id = ?
            GROUP BY aes.assign_exam_student_id
        ", [$examination_lesson_plan_id, $routine_lesson_plan_session_id]);

        $attempted = [];
        foreach ($attempted_students as $student) {
            $attempted[] = [
                'user_id' => $student->user_id,
                'profile_img' => $student->profile_img,
                'user_name' => $student->user_name,
                'student_short_name' => $student->student_short_name,
                'total_marks' => $student->num_of_question,
                'obtained_marks' => $student->num_of_give_ans
            ];
        }

        $not_attempted_students = DB::select("
            SELECT u.id AS user_id, u.full_name AS user_name, u.user_img AS profile_img,
            CONCAT(SUBSTRING(u.fname, 1, 1), SUBSTRING(u.lname, 1, 1)) AS student_short_name
            FROM adm_mst_routine_lesson_plan_session AS rlps
            JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs
                ON tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
            JOIN adm_mst_examination_lesson_plan AS elp
                ON elp.lesson_plan_id = tlpcs.lesson_plan_id AND elp.examination_lesson_plan_id = ?
            JOIN adm_tran_assign_exam_student AS aes
                ON aes.examination_id = elp.examination_id
                AND aes.routine_lesson_plan_session_id = rlps.routine_lesson_plan_session_id
                AND aes.start_time IS NULL
            JOIN users AS u
                ON u.id = aes.student_id
            WHERE rlps.routine_lesson_plan_session_id = ?
        ", [$examination_lesson_plan_id, $routine_lesson_plan_session_id]);

        $not_attempted = [];
        foreach ($not_attempted_students as $student) {
            $not_attempted[] = [
                'user_id' => $student->user_id,
                'profile_img' => $student->profile_img,
                'user_name' => $student->user_name,
                'student_short_name' => $student->student_short_name,
                'obtained_marks' => 'NA',
            ];
        }

        $result['details'] = [
            'title' => $sectionDetails[0]->name,
            'date' => '12th, Feb 2025',
            'section' => $sectionDetails[0]->number_section,
            'section_details' => collect($sectionDetails)->map(function ($s) {
                return [
                    'section_id' => $s->section_id,
                    'section_name' => $s->section_name
                ];
            })->unique('section_id')->values()->all(),
            'attempted_students_count' => count($attempted),
            'not_attempted_students_count' => count($not_attempted)
        ];

        $result['attempted_students'] = $attempted;
        $result['not_attempted_students'] = $not_attempted;

        return $result;
    }
}
