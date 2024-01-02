<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class RoutineModel extends Model
{
    public static function getClassDetails($user_id,$status='scheduled',$programId=NULL,$termId=NULL)
    {
        $class = DB::table('adm_tran_routine as routine')
                    ->join('adm_tran_routine_header as routine_head','routine.routine_header_id','routine_head.routine_header_id')
                    ->leftJoin('adm_mst_program as program','routine.program_id','program.program_id')
                    ->leftJoin('courses','routine.course_id','courses.id')
                    ->leftJoin('adm_mst_section as section','routine.section_id','section.section_id')
                    ->join('users as u', 'u.id', 'routine_head.user_id')
                    ->Join('adm_tran_course_student as cs', function ($join) {
                        $join->on('cs.course_id', '=', 'routine.course_id')
                            ->where(function ($query) {
                                $query->on('cs.section_id', '=', 'routine.section_id')
                                    ->orWhere('routine.section_id', '=', null);
                            })
                            ->orWhereNull('cs.course_id');
                    })
                    ->where('cs.user_id',$user_id)
                    ->selectRaw("
                        'Completed' as class_status,
                        CONCAT(routine.date, 'T', routine_head.start_time)  as date,
                        CASE WHEN routine_head.routine_type = 'on' THEN 'Online' ELSE 'Offline' END as class_mode,
                        'false' as present,
                        program.name as programName,
                        courses.title as courseName,
                        '60 Mins' as duration,
                        '' as join_link,
                        '' as record_link
                    ")->groupBy('routine.routine_id')
                    ->get();
    }
}
