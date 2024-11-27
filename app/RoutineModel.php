<?php

namespace App;
use Illuminate\Database\Eloquent\Model;
use Auth;


class RoutineModel extends Model
{

    protected $table = 'adm_tran_routine';
    protected $primaryKey = 'routine_id';



    public static function getMyClass($is_scheduled = null){
        $user_id = Auth::User()->id;
        $todayDate = date("Y-m-d");  

        $result = RoutineModel::join('courses as c', 'c.id', '=', 'adm_tran_routine.course_id')
        ->join('adm_trn_course_user as cu', function ($join) use($user_id){
            $join->on('cu.course_id', '=', 'adm_tran_routine.course_id')
                 ->where('cu.user_id', '=', $user_id); // Replace 4347 with the actual dynamic user ID if needed
        })
        ->join('adm_tran_routine_header as rh', 'rh.routine_header_id', '=', 'adm_tran_routine.routine_header_id')
        ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
        ->join('adm_trn_term as t', 't.term_id', '=', 'c.term_id')
        ->join('adm_mst_section as se', function ($join) {
            $join->on('se.section_id', '=', 'adm_tran_routine.section_id')
                 ->on('cu.section_id', '=', 'se.section_id');
        })
        ->leftJoin('adm_trn_student_attendence as sa', 'sa.routine_id', '=', 'adm_tran_routine.routine_id')
        ->where(function ($query) use($todayDate){
            $query->whereRaw('? BETWEEN rh.start_date AND rh.end_date', [$todayDate]);
        })
        ->where('adm_tran_routine.user_id', '=', $user_id) // Replace 4347 with the dynamic user ID if needed
        ->select(
            'adm_tran_routine.*',
            'c.title',
            'p.name as p_name',
            't.term_name as t_name',
            'se.name as se_name',
            'sa.student_attendence_id',
            'rh.location',
            'rh.routine_type'
        )
        ->groupBy('adm_tran_routine.routine_id')
        ->get();

        return $result;


    }

    public static function getOfflineRoutineData($routine_header_id = null){
        $result = RoutineModel::join('courses as c', 'c.id', '=', 'adm_tran_routine.course_id')        
        ->join('adm_tran_routine_header as rh', 'rh.routine_header_id', '=', 'adm_tran_routine.routine_header_id')
        ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id') 
        ->join('adm_tran_venue as v', 'v.venue_id', 'rh.location')
        ->select(
            'adm_tran_routine.*',
            'c.title',
            'p.name as p_name',            
            'rh.routine_type',
            'v.name as location'
        )
        ->first();

        return $result;
    } 

  
}
