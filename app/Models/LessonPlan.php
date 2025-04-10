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

    public static function post_quiz_review($routine_lesson_plan_session_id, $examination_lesson_plan_id)
    {

        $result['details']=[
            'title'=>'Quiz Title A',
            'is_finished'=>'y',
            'number_student'=>39,
            'section'=>2,
            'section_details'=>[
                '0'=>[
                    'section_name'=>'section-A',
                    'section_id'=>'1'
                ],
                '1'=>[
                    'section_name'=>'section-A',
                    'section_id'=>'1'
                ]

            ]
        ];

        $result['question'][0]=[
            'question_id'=>'1',
            'question'=>'what is your name?',
            'option'=>[
                '0'=>[
                    'option_id'=>'1234',
                    'option'=>'option-1',
                    'option_attemp_percentage'=>30,
                ],
                '1'=>[
                    'option_id'=>'1232',
                    'option'=>'option-2',
                    'option_attemp_percentage'=>75,
                ],
                '2'=>[
                    'option_id'=>'1234',
                    'option'=>'option-3',
                    'option_attemp_percentage'=>25,
                ]



            ]

        ];


        $result['question'][1]=[
            'question_id'=>'2345',
            'question'=>'what is your nick name?',
            'option'=>[
                '0'=>[
                    'option_id'=>'12344',
                    'option'=>'option-1',
                    'option_attemp_percentage'=>20,
                ],
                '1'=>[
                    'option_id'=>'12325',
                    'option'=>'option-2',
                    'option_attemp_percentage'=>75,
                ],
                '2'=>[
                    'option_id'=>'1234',
                    'option'=>'option-3',
                    'option_attemp_percentage'=>25,
                ]



            ]

        ];
        return $result;
        
    }

    public static function view_results($routine_lesson_plan_session_id, $examination_lesson_plan_id)
    {

        $result['details']=[
            'title'=>'Understanding basics of physics and its potential',
            'date'=>'12th, Feb 2025',
            'section'=>2,
            'section_details'=>[
                '0'=>[
                    'section_name'=>'section-A',
                    'section_id'=>'1'
                ],
                '1'=>[
                    'section_name'=>'section-A',
                    'section_id'=>'1'
                ]

            ],
            'attempted_students_count'=> 5,
            'not_attempted_students_count'=> 2,
        ];
        
        $result['attempted_students'][0]=[
            'user_id'=>'1',
            'user_name'=>'John Doe',
            'total_marks'=>'5',
            'obtained_marks'=>'4',
        ];

        $result['not_attempted_students'][0]=[
            'user_id'=>'5',
            'user_name'=>'Smith',
            'obtained_marks'=>'NA',
        ];

        return $result;
    }
}
