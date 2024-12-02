<?php

namespace App;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;
use Carbon\Carbon;


class RoutineModel extends Model
{

    protected $table = 'adm_tran_routine';
    protected $primaryKey = 'routine_id';



    public static function getMyClass($is_scheduled = null){
        $user_id = Auth::User()->id;
        $todayDate = date("Y-m-d");  
        $currentTime = Carbon::now()->format('H:i:s');

        $result = RoutineModel::join('courses as c', 'c.id', '=', 'adm_tran_routine.course_id')
        ->join('adm_trn_course_user as cu', function ($join) use($user_id){
            $join->on('cu.course_id', '=', 'adm_tran_routine.course_id')
                 ->where('cu.user_id', '=', $user_id); 
        })
        ->join('adm_tran_routine_header as rh', 'rh.routine_header_id', '=', 'adm_tran_routine.routine_header_id')
        ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
        ->join('adm_trn_term as t', 't.term_id', '=', 'c.term_id')
        ->join('adm_mst_section as se', function ($join) {
            $join->on('se.section_id', '=', 'adm_tran_routine.section_id')
                 ->on('cu.section_id', '=', 'se.section_id');
        })
        ->leftJoin('adm_trn_student_attendence as sa', 'sa.routine_id', '=', 'adm_tran_routine.routine_id');        

        if($is_scheduled){
             $result = $result->whereRaw("NOW() < STR_TO_DATE(CONCAT(adm_tran_routine.date, ' ', adm_tran_routine.end_time), '%Y-%m-%d %H:%i:%s')");
            
        } else {
           $result = $result->whereRaw("NOW() > STR_TO_DATE(CONCAT(adm_tran_routine.date, ' ', adm_tran_routine.end_time), '%Y-%m-%d %H:%i:%s')");
            
        }

        $result = $result->where('adm_tran_routine.user_id', '=', $user_id) // Replace 4347 with the dynamic user ID if needed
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
        //->groupBy('adm_tran_routine.routine_id')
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

    public static function getStudentClass($is_scheduled = null)
    {
        $userId = Auth::User()->id;
        $todayDate = date("Y-m-d");
        $result = RoutineModel::join('courses as c', 'c.id', 'adm_tran_routine.course_id')
            ->join('adm_tran_routine_header as rh', 'rh.routine_header_id', 'adm_tran_routine.routine_header_id')
            ->join('adm_mst_program as p', 'p.program_id', 'c.program_id')
            ->join('adm_trn_term as t', 't.term_id', 'c.term_id')
            ->join('adm_mst_section as se', 'se.section_id', 'adm_tran_routine.section_id')
            ->join('users as u', 'u.id', 'rh.user_id')
            ->join('adm_tran_course_student as cs', function ($join) use ($userId) {
                $join->on('cs.course_id', 'adm_tran_routine.course_id')
                    ->on('cs.section_id', 'adm_tran_routine.section_id')
                    ->where('cs.user_id', $userId);
            })
            ->leftJoin('adm_trn_student_attendence as sa', function ($join) use ($userId) {
                $join->on('sa.routine_id', 'adm_tran_routine.routine_id')
                    ->where('sa.student_id', $userId);
            });

         if($is_scheduled){
             $result = $result->whereRaw("NOW() < STR_TO_DATE(CONCAT(adm_tran_routine.date, ' ', adm_tran_routine.end_time), '%Y-%m-%d %H:%i:%s')");
            
        } else {
           $result = $result->whereRaw("NOW() > STR_TO_DATE(CONCAT(adm_tran_routine.date, ' ', adm_tran_routine.end_time), '%Y-%m-%d %H:%i:%s')");
            
        }

        $result = $result->select(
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


    public static function getOnlineRoutineData($routine_id = null){
        $result = RoutineModel::join('courses as c', 'c.id', '=', 'adm_tran_routine.course_id')
            ->join('users as u', 'u.id', '=', 'adm_tran_routine.user_id') 
            ->select(
                'adm_tran_routine.*',
                'c.title',
                'u.full_name'
            )
            ->when($routine_id, function ($query) use ($routine_id) {
                $query->where('adm_tran_routine.routine_id', $routine_id); 
            })
            ->first();
        
        return $result;
    }

    public static function getAttendanceType($userId, $courseId = null)
    {
        $query = DB::table('adm_tran_routine as r')
            ->join('courses as c', 'c.id', '=', 'r.course_id')
            ->join('adm_trn_term as t', 't.term_id', '=', 'c.term_id')
            ->join('adm_tran_course_student as cs', function ($join) use ($userId) {
                $join->on('cs.course_id', '=', 'c.id')
                    ->where('cs.user_id', '=', $userId);
            })
            ->leftJoin('adm_trn_student_attendence as sa', function ($join) use ($userId) {
                $join->on('sa.routine_id', '=', 'r.routine_id')
                    ->where('sa.student_id', '=', $userId);
            })
            ->where('t.is_active', '=', 'y')
            ->select(
                'c.title',
                'c.course_code',
                'c.id',
                'sa.attendence_type',
                DB::raw('COUNT(r.date) as total_classes'),
                DB::raw('SUM(COALESCE(sa.attendence_type = 1, 0)) as present'),
                DB::raw('SUM(COALESCE(sa.attendence_type = 0, 0)) as absent'),
                DB::raw('SUM(COALESCE(sa.attendence_type IS NULL, 1, 0)) as unmarked')
            )
            ->groupBy('c.id');

        if ($courseId) {
            $query->where('c.id', '=', $courseId);
        }

        return $query->get();
    }

}
