<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\RoutineModel;
use App\ExaminationQuestionModel;

use Carbon\Carbon;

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
    $mst_courses_id = DB::table('courses')->where('id', $course_id)->value('mst_courses_id');

    $routineUnitIds = DB::table('adm_mst_routine_lesson_plan_session')
        ->where('routine_id', $routine_id)
        ->where('is_active', 'y')
        ->pluck('lesson_plan_units_id')
        ->unique()
        ->toArray();

    $lesson_plans = DB::table('adm_tran_lesson_plan as lp')
        ->join('adm_tran_teacher_lesson_plan_course_session as cs', 'lp.lesson_plan_id', '=', 'cs.lesson_plan_id')
        ->join('adm_tran_teacher_lesson_plan_course as tlc', 'cs.teacher_lesson_plan_course_id', '=', 'tlc.teacher_lesson_plan_course_id')
        ->join('courses as c', 'c.mst_courses_id', '=', 'tlc.mst_courses_id')
        ->leftJoin('adm_tran_lesson_plan_units as lu', 'lp.lesson_plan_id', '=', 'lu.lesson_plan_id')
        ->leftJoin('adm_tran_lesson_plan_blooms_taxonomy as bl', 'lp.lesson_plan_id', '=', 'bl.lesson_plan_id')
        ->leftjoin('adm_mst_blooms_taxonomy_level as btl', 'bl.blooms_taxonomy_level_id', '=', 'btl.blooms_taxonomy_level_id')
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
            'rlps.routine_lesson_plan_session_id',
            'rlps.lesson_plan_units_id'
        )
        ->groupBy('lp.lesson_plan_id', 'lp.module_title', 'cs.teacher_lesson_plan_course_session_id')
        ->get();

    $lessonPlans = $lesson_plans->map(function ($lesson) use ($mst_courses_id, $routineUnitIds) {
        $lesson->cos = DB::table('adm_tran_lesson_plan_cos as lp_cos')
            ->join('adm_mst_co as co', 'lp_cos.co_id', '=', 'co.co_id')
            ->leftJoin('adm_mst_co_blooms_taxonomy as co_blooms', 'co_blooms.co_id', '=', 'co.co_id')
            ->leftJoin('adm_mst_blooms_taxonomy_level as blooms', 'blooms.blooms_taxonomy_level_id', '=', 'co_blooms.blooms_taxonomy_level_id')
            ->where('lp_cos.lesson_plan_id', $lesson->lesson_plan_id)
            ->where('co.client_id', Auth::user()->client_id)
            ->where('co.mst_courses_id', $mst_courses_id)
            ->groupBy('co.co_id', 'co.co_order', 'co.description')
            ->orderBy('co.co_order', 'asc')
            ->selectRaw("
                lp_cos.lesson_plan_cos_id,
                co.co_id,
                CONCAT('CO', co.co_order) as name,
                co.description
            ")
            ->get()
            ->map(function ($co) {
                $co->blooms_levels = DB::table('adm_mst_co_blooms_taxonomy')
                    ->join('adm_mst_blooms_taxonomy_level', 'adm_mst_co_blooms_taxonomy.blooms_taxonomy_level_id', '=', 'adm_mst_blooms_taxonomy_level.blooms_taxonomy_level_id')
                    ->where('adm_mst_co_blooms_taxonomy.co_id', $co->co_id)
                    ->get([
                        'adm_mst_co_blooms_taxonomy.blooms_taxonomy_level_id',
                        'adm_mst_blooms_taxonomy_level.name'
                    ]);
                return $co;
            });

            // dd($lesson->cos);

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
            ->when(!empty($routineUnitIds), function ($query) use ($routineUnitIds) {
                $query->whereIn('lu.lesson_plan_units_id', $routineUnitIds);
            })
            ->select('lu.lesson_plan_units_id', 'lu.unit_title', 'lu.learning_outcome as unit_learning_outcome')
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

    public static function post_quiz_review($routine_lesson_plan_session_id, $examination_lesson_plan_id)
    {
        //dd($routine_lesson_plan_session_id, $examination_lesson_plan_id);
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

        // dd($sectionDetails);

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
                LEFT JOIN adm_tran_student_examination_final AS se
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

        //dd($data);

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
                'option_attemp_percentage' => round((float) $row->give_opt_percentage, 2),
            ];
        }

        $num_students = $data[0]->num_student ?? 0;
        $result =[];
        
        if ($sectionDetails){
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
                    })->unique('section_id')->values()->all(),
                    'section_name' => implode(', ', array_column(
                        collect($sectionDetails)->map(function ($s) {
                            return [
                                'section_id' => $s->section_id,
                                'section_name' => $s->section_name
                            ];
                        })->unique('section_id')->values()->all(),
                        'section_name'
                    )),
                ],
                'question' => $questions
            ];
            
        }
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
            JOIN adm_tran_student_examination_final AS se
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
        //dd($examination_lesson_plan_id, $routine_lesson_plan_session_id);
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
        
        //dd($not_attempted_students);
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
            'section_name' => implode(', ', array_column(
                collect($sectionDetails)->map(function ($s) {
                    return [
                        'section_id' => $s->section_id,
                        'section_name' => $s->section_name
                    ];
                })->unique('section_id')->values()->all(),
                'section_name'
            )),
            'attempted_students_count' => count($attempted),
            'not_attempted_students_count' => count($not_attempted)
        ];

        $result['attempted_students'] = $attempted;
        $result['not_attempted_students'] = $not_attempted;

        return $result;
    }

    public static function view_lesson_plan($routine_id, $examination_id)
    {
        $lesson_plan = DB::table('adm_mst_routine_lesson_plan_session as rlps')
            ->join('adm_tran_teacher_lesson_plan_course_session as tlpcs', 'tlpcs.teacher_lesson_plan_course_session_id', '=', 'rlps.teacher_lesson_plan_course_session_id')
            ->join('adm_mst_examination_lesson_plan as elp', 'elp.lesson_plan_id', '=', 'tlpcs.lesson_plan_id')
            ->join('adm_tran_examination as e', 'e.examination_id', '=', 'elp.examination_id')
            ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','e.exam_configuration_id')
            ->leftJoin('adm_tran_examination_question as eq','eq.examination_id','e.examination_id')
            ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps',function($join){
                $join->on('elps.routine_lesson_plan_session_id','rlps.routine_lesson_plan_session_id')
                ->on('elps.examination_lesson_plan_id','elp.examination_lesson_plan_id');
            })
            ->where('rlps.routine_id', $routine_id)
            ->where('elp.examination_id', $examination_id)
            ->select(
                'e.name as examination_name',
                'e.examination_id',
                
                'elps.start_time',
                'elps.end_time'
                    
            )
            ->selectRaw('count("eq.question_id") as total_questions ,ec.total_marks as marks')
            ->groupBy('elp.examination_id')->first();

            // dd($lesson_plan);
    
            if ($lesson_plan) {

                if ($lesson_plan && $lesson_plan->start_time && $lesson_plan->end_time) {
                    $start = Carbon::parse($lesson_plan->start_time);
                    $end = Carbon::parse($lesson_plan->end_time);

                    $diffInMinutes = $end->diffInMinutes($start);

                    if ($diffInMinutes >= 1440) { // 1 day = 1440 minutes
                        $lesson_plan->validity = $end->diffInDays($start);
                        $lesson_plan->validity_type = 'days';
                    } elseif ($diffInMinutes >= 60) {
                        $lesson_plan->validity = $end->diffInHours($start);
                        $lesson_plan->validity_type = 'hours';
                    } elseif ($diffInMinutes > 0) {
                        $lesson_plan->validity = $diffInMinutes;
                        $lesson_plan->validity_type = 'minutes';
                    } else {
                        $lesson_plan->validity = null;
                        $lesson_plan->validity_type = 'Not scheduled';
                    }
                } else {
                    $lesson_plan->validity = null;
                    $lesson_plan->validity_type = 'Not scheduled';
                }


                $result_question__details = ExaminationQuestionModel::join('adm_tran_question as q','q.question_id','adm_tran_examination_question.question_id')
                ->where('examination_id',$examination_id)
                ->select('adm_tran_examination_question.*','q.question_txt')
                ->get();

                
                foreach($result_question__details as $key=>$value)
                {

                    $question_blooms=ExaminationQuestionModel::leftJoin('adm_tran_question_btl_tagging as qbt','qbt.question_id','adm_tran_examination_question.question_id')
                    ->leftJoin('adm_mst_blooms_taxonomy_level as btl','btl.blooms_taxonomy_level_id','qbt.blooms_taxonomy_level_id')
                    ->where('adm_tran_examination_question.examination_id',$examination_id)
                    ->where('adm_tran_examination_question.question_id',$value->question_id)
                    ->select('adm_tran_examination_question.question_id','qbt.*','btl.name as blooms_name')
                    ->get();

                    $blooms_arra=array();

                    foreach($question_blooms as $key_b=>$value_b)
                    {
                      $blooms_arra[]= array(
                        'blooms_id' => $value_b->blooms_taxonomy_level_id,
                        'blooms_level_name' => $value_b->blooms_name,
                        'blooms_level_code' => ''
                        );
                    }

                    $question_co=ExaminationQuestionModel::leftJoin('adm_tran_question_co_tagging as qct','qct.question_id','adm_tran_examination_question.question_id')
                    ->leftJoin('adm_mst_co as mc','qct.co_id','mc.co_id')
                    ->where('adm_tran_examination_question.examination_id',$examination_id)
                    ->where('adm_tran_examination_question.question_id',$value->question_id)
                    ->select('adm_tran_examination_question.question_id','qct.*','mc.description', DB::raw("CONCAT('CO', mc.co_order) AS co_name"))
                    ->get();

                    $cos_array=array();

                    foreach($question_co as $key_co=>$value_co)
                    {
                        $cos_array[] = array(
                        'co_id' => $value_co->co_id,
                        'co_code' => $value_co->co_name,
                        'description' => $value_co->description
                        );
                    }

                    $lesson_plan->questions[]=
                        [
                            'question_id' => $value->question_id,
                            'question_text' => trim(strip_tags(html_entity_decode($value->question_txt))),
                            'blooms_levels'=>$blooms_arra,
                            'cos'=>$cos_array
                            
                        ];

                    }
                }
    
        return $lesson_plan;
    }

    public static function view_leaderboard($course_id, $tlpcs_id)
    {

        $sql = "SELECT 
        *
        ,ROW_NUMBER() OVER(ORDER BY final_result.percentage_marks desc) student_rank
        FROM (
            SELECT
                t1.*,
                (t2.total_marks + t3.total_marks) AS total_marks,
                ROUND(t1.get_marks * 100 / (t2.total_marks + t3.total_marks), 2) AS percentage_marks

            FROM (
                SELECT
                    tlpcs.teacher_lesson_plan_course_session_id,
                    r.course_id,
                    u.id,
                    u.full_name,
                    SUM(rd.weightage) AS get_marks
                FROM
                    `adm_tran_teacher_lesson_plan_course_session` AS tlpcs
                JOIN adm_mst_routine_lesson_plan_session AS rlps
                    ON rlps.teacher_lesson_plan_course_session_id = tlpcs.teacher_lesson_plan_course_session_id
                JOIN adm_tran_routine AS r
                    ON r.routine_id = rlps.routine_id
                JOIN adm_tran_assign_exam_student AS aes
                    ON aes.routine_lesson_plan_session_id = rlps.routine_lesson_plan_session_id
                JOIN adm_tran_result_details AS rd
                    ON rd.assign_exam_student_id = aes.assign_exam_student_id
                JOIN users AS u
                    ON u.id = aes.student_id
                WHERE
                    tlpcs.teacher_lesson_plan_course_session_id = $tlpcs_id AND r.course_id = $course_id
                GROUP BY
                    u.id
            ) AS t1
            LEFT JOIN (
                SELECT
                    tlpcs.teacher_lesson_plan_course_session_id,
                    SUM(ec.total_marks) AS total_marks
                FROM
                    `adm_tran_teacher_lesson_plan_course_session` AS tlpcs
                JOIN adm_mst_routine_lesson_plan_session AS rlps
                    ON rlps.teacher_lesson_plan_course_session_id = tlpcs.teacher_lesson_plan_course_session_id
                JOIN adm_mst_examination_lesson_plan AS elp
                    ON elp.lesson_plan_id = tlpcs.lesson_plan_id
                JOIN adm_tran_examination AS e
                    ON e.examination_id = elp.examination_id
                JOIN adm_mst_examination_configuration AS ec
                    ON ec.examination_configuration_id = e.exam_configuration_id
                WHERE
                    tlpcs.teacher_lesson_plan_course_session_id = $tlpcs_id AND e.exam_type = 'a'
                GROUP BY
                    tlpcs.teacher_lesson_plan_course_session_id
            ) AS t2
                ON t1.teacher_lesson_plan_course_session_id = t2.teacher_lesson_plan_course_session_id
            LEFT JOIN (
                SELECT
                    tlpcs.teacher_lesson_plan_course_session_id,
                    SUM(eq.weightage) AS total_marks
                FROM
                    `adm_tran_teacher_lesson_plan_course_session` AS tlpcs
                JOIN adm_mst_routine_lesson_plan_session AS rlps
                    ON rlps.teacher_lesson_plan_course_session_id = tlpcs.teacher_lesson_plan_course_session_id
                JOIN adm_mst_examination_lesson_plan AS elp
                    ON elp.lesson_plan_id = tlpcs.lesson_plan_id
                JOIN adm_tran_examination AS e
                    ON e.examination_id = elp.examination_id
                JOIN adm_mst_examination_configuration AS ec
                    ON ec.examination_configuration_id = e.exam_configuration_id
                JOIN adm_tran_examination_question AS eq
                    ON eq.examination_id = e.examination_id
                WHERE
                    tlpcs.teacher_lesson_plan_course_session_id = $tlpcs_id AND e.exam_type = 'q'
                GROUP BY
                    tlpcs.teacher_lesson_plan_course_session_id
            ) AS t3
                ON t1.teacher_lesson_plan_course_session_id = t3.teacher_lesson_plan_course_session_id
        ) AS final_result;";


        $result_raw = DB::select($sql);

        $result = [
            'leaderboard' => [],
            'your_rank' => null
        ];

                
        $leaderboard = array();
        foreach($result_raw as $key=>$value)
        {
            if($value->id == Auth::user()->id)
            {
                $result['your_rank']=  
                [
                    'rank' => $value->student_rank,
                    'student_name' => 'You',
                    'score' => $value->percentage_marks
                ];

            }
           $result['leaderboard'][] =
            [
                'rank' => $value->student_rank,
                'student_name' => $value->full_name,
                'score' => $value->percentage_marks
            ] ;
        }
                    
        // dd($result);
        return $result;
    }

    public static function course_progress($term_id, $university_program_id, $program_id, $teacher_id)
    {
        $sql = "SELECT
            cu.course_id,
            cu.term_id,
            t.term_name,
            c.title,
            c.course_code,
            COUNT(
                DISTINCT rlps.teacher_lesson_plan_course_session_id
            ) AS num_lesson_plan
        FROM
            `adm_trn_course_user` AS cu
        JOIN courses AS c
        ON
            c.id = cu.course_id
        JOIN adm_mst_university_program_course AS upc
        ON
            upc.mst_courses_id = c.mst_courses_id
        JOIN adm_mst_university_program_course_semester AS upcs
        ON
            upcs.university_program_course_id = upc.university_program_course_id
        JOIN adm_trn_term AS t
        ON
            t.term_id = cu.term_id
        LEFT JOIN adm_tran_routine AS r
        ON
            r.course_id = cu.course_id AND r.user_id = cu.user_id
        LEFT JOIN adm_mst_routine_lesson_plan_session AS rlps
        ON
            rlps.routine_id = r.routine_id
        WHERE
            cu.user_id = ?
            AND t.term_id = ?
            AND upc.university_program_id = ?
            AND upcs.program_id = ?
        GROUP BY
            cu.course_id,
            cu.term_id;

        ";

        $result_raw = DB::select($sql, [$teacher_id, $term_id, $university_program_id, $program_id]);

        $details = collect($result_raw)->map(function ($row) {

            return [
                'course_name' => $row->title . ' (' . $row->course_code . ')',
                'lesson_plans_count' => $row->num_lesson_plan,
                'course_id' => $row->course_id
            ];
        })->toArray();

        return [
            'details' => $details,
        ];
    }

    public static function teacher_report_lesson_plan($userId, $termId, $courseId)
    {

        $sql = "SELECT
                c.title as course_name,
                t.term_name as term_name,
                `tlpcs`.`lesson_plan_id`,
                `lp`.`module_title`,
                tlpcs.teacher_lesson_plan_course_session_id,
                rlps.routine_lesson_plan_session_id,
                rlps.partial_status,
                r.routine_id,
                

                MAX(
                    STR_TO_DATE(
                        CONCAT(r.date, ' ', r.start_time),
                        '%Y-%m-%d %H:%i:%s'
                    )
                ) as planned_on,
                MIN(
                    STR_TO_DATE(
                        CONCAT(r.date, ' ', r.start_time),
                        '%Y-%m-%d %H:%i:%s'
                    )
                ) as completed_on
                
            FROM
                `adm_tran_teacher_lesson_plan_course_session` AS `tlpcs`
            INNER JOIN `adm_tran_teacher_lesson_plan_course` AS `tlpc`
            ON
                `tlpcs`.`teacher_lesson_plan_course_id` = `tlpc`.`teacher_lesson_plan_course_id`

            INNER JOIN `adm_tran_lesson_plan` AS `lp`
            ON
                `tlpcs`.`lesson_plan_id` = `lp`.`lesson_plan_id`

            LEFT JOIN adm_mst_routine_lesson_plan_session AS rlps
            ON
                rlps.teacher_lesson_plan_course_session_id = tlpcs.teacher_lesson_plan_course_session_id
            LEFT JOIN adm_tran_routine AS r
            ON
                r.routine_id = rlps.routine_id
            left JOIN courses as c on c.id = r.course_id
            LEFT JOIN adm_trn_term as t on t.term_id = c.term_id
            WHERE
                `tlpc`.`user_id` = ?
                AND t.term_id = ?
                AND r.course_id = ?
                GROUP BY tlpcs.teacher_lesson_plan_course_session_id,r.course_id,rlps.partial_status;";

                $result_raw = DB::select($sql, [$userId, $termId, $courseId]);

                if (empty($result_raw)) {
                    return [
                        'course_name' => '',
                        'details' => [],
                    ];
                }


            $courseName = $result_raw[0]->course_name;
            $details = collect($result_raw)->map(function ($row) {

            $status = 'Not Added';
            $btnClass = 'btn-sm btn-label-danger';

            if ($row->partial_status === 'c') {
                $status = 'Completed';
                $btnClass = 'btn-sm btn-label-success';
            } elseif ($row->partial_status === 'p') {
                $status = 'Pending';
                $btnClass = 'btn-sm btn-label-warning';
            }

            return [
                'lesson_plan_id' => $row->lesson_plan_id,
                'lessonplan_name' => $row->module_title,
                'planned_on' => $row->planned_on ? date('jS M Y \a\t g:iA', strtotime($row->planned_on)) : '-',
                'completed_on' => $row->completed_on ? date('jS M Y \a\t g:iA', strtotime($row->completed_on)) : '-',
                'status' => $status,
                'btn_class' => $btnClass,
                'routine_id' => $row->routine_id,
                'course_name' => $row->course_name,
            ];
        })->toArray();

        // dd($details);

        return [
            'course_name' => $courseName,
            'details' => $details,
        ]; 
    }

    public static function markStatusComplete($routine_id) {
        DB::beginTransaction();
        
        try {
            // Update partial_status = 'c'
            $updatedCount = DB::update("
                UPDATE adm_mst_routine_lesson_plan_session AS rlps
                JOIN adm_mst_routine_lesson_plan_session AS rlps_ 
                    ON rlps_.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
                JOIN adm_tran_routine AS r 
                    ON rlps.routine_id = r.routine_id
                JOIN adm_tran_routine_header_section AS rhs 
                    ON rhs.routine_header_id = r.routine_header_id
                JOIN (
                    SELECT rhs.* 
                    FROM adm_tran_routine AS r
                    JOIN adm_tran_routine_header_section AS rhs 
                        ON rhs.routine_header_id = r.routine_header_id
                    WHERE r.routine_id = ?
                ) AS t1 ON rhs.section_id = t1.section_id
                SET rlps_.partial_status = 'c'
                WHERE rlps.routine_id = ?
            ", [$routine_id, $routine_id]);
            
            // Delete the future sessions
            $deletedCount = DB::delete("
                DELETE rlps_
                FROM adm_mst_routine_lesson_plan_session AS rlps
                JOIN adm_mst_routine_lesson_plan_session AS rlps_ 
                    ON rlps_.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id
                JOIN adm_tran_routine AS r 
                    ON rlps_.routine_id = r.routine_id
                JOIN adm_tran_routine_header_section AS rhs 
                    ON rhs.routine_header_id = r.routine_header_id
                JOIN (
                    SELECT rhs.* 
                    FROM adm_tran_routine AS r
                    JOIN adm_tran_routine_header_section AS rhs 
                        ON rhs.routine_header_id = r.routine_header_id
                    WHERE r.routine_id = ?
                ) AS t1 ON rhs.section_id = t1.section_id
                WHERE rlps.routine_id = ? 
                AND r.date > NOW()
            ", [$routine_id, $routine_id]);
            
            DB::commit();
            
            return [
                'updated' => $updatedCount,
                'deleted' => $deletedCount,
                'success' => true
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("Error in markStatusComplete: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }


}
