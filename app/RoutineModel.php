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
    protected $fillable = [
        'routine_header_id',
        'date',
        'start_time',
        'end_time',
        'routine_type',
        'online_platform',
        'routine_categories',
        'program_id',
        'course_id',
        'user_id',
        'class_joining_link',
        'location',
        'description',
        'is_conducted',
        'category_id',
        'client_id',
        'erp_id',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
        'is_active',
    ];


    public static function getMyClass($is_scheduled = null, $search_param = null){
        $user_id = Auth::User()->id;
        $todayDate = date("Y-m-d");  
        $currentTime = Carbon::now()->format('H:i:s');

        $result = RoutineModel::join('courses as c', 'c.id', '=', 'adm_tran_routine.course_id')
        ->join('adm_trn_course_user as cu', function ($join) use($user_id){
            $join->on('cu.course_id', '=', 'adm_tran_routine.course_id');
                 //->where('cu.user_id', '=', $user_id); 
        })
        ->join('adm_tran_routine_header as rh', 'rh.routine_header_id', '=', 'adm_tran_routine.routine_header_id')

        ->join('adm_tran_routine_header_section as rhs','rhs.routine_header_id','rh.routine_header_id')

        ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
        ->join('adm_trn_term as t', 't.term_id', '=', 'c.term_id')
        ->join('adm_mst_section as se', function ($join) {
            $join->on('se.section_id', '=', 'rhs.section_id')
                 ->on('cu.section_id', '=', 'se.section_id');
        })
        ->leftJoin('adm_trn_student_attendence as sa', 'sa.routine_id', '=', 'adm_tran_routine.routine_id');
        
        $result = $result->leftJoin('adm_tran_omp_routine as ompr', function($join){
            $join->on('ompr.routine_id','=', 'adm_tran_routine.routine_id')
            ->leftJoin('adm_tran_omp_transactions as ompt', 'ompt.omp_routine_id', 'ompr.omp_routine_id');         
        });

        if(isset($search_param['term_id']) && $search_param['term_id'] != null){
            $result = $result->where('t.term_id', $search_param['term_id']);
        }
        
        if(isset($search_param['course_id']) && $search_param['course_id'] != null){
            $result = $result->where('c.id', $search_param['course_id']);
        }

        if(isset($search_param['section_id']) && $search_param['section_id'] != null){
            $result = $result->where('se.section_id', $search_param['section_id']);
        }

        if(isset($search_param['type']) && $search_param['type'] != null && $search_param['type'] != "both"){
            $result = $result->where('adm_tran_routine.routine_type', $search_param['type']);
        }

        if(isset($search_param['start_on']) && isset($search_param['end_at']) && $search_param['start_on'] != null && $search_param['end_at'] != null){
            $startDate = Carbon::parse($search_param['start_on']);
            $endDate = Carbon::parse($search_param['end_at']);
            $result = $result->whereBetween('adm_tran_routine.date', [$startDate, $endDate]);
        }

        if($is_scheduled){
             $result = $result->whereRaw("NOW() < STR_TO_DATE(CONCAT(adm_tran_routine.date, ' ', adm_tran_routine.end_time), '%Y-%m-%d %H:%i:%s')");
        } else {
           $result = $result->whereRaw("NOW() > STR_TO_DATE(CONCAT(adm_tran_routine.date, ' ', adm_tran_routine.end_time), '%Y-%m-%d %H:%i:%s')");
            
        }
        

        $result = $result->where('adm_tran_routine.user_id', '=', $user_id)
                         ->where('rh.is_deleted','n') // Replace 4347 with the dynamic user ID if needed
        ->select(
            'adm_tran_routine.*',
            'c.title',
            'p.name as p_name',
            't.term_name as t_name',
            'se.name as se_name',
            'sa.student_attendence_id',
            'rh.location',
            'rh.routine_type',
            DB::raw("GROUP_CONCAT(ompt.recording_file SEPARATOR ', ') AS recording"),
            'ompt.omp_transaction_id'            
        );
        if($is_scheduled){
            $result = $result->orderBy('adm_tran_routine.date', 'DESC');
            $result = $result->orderBy('adm_tran_routine.start_time', 'DESC');
        } else {
            $result = $result->orderBy('adm_tran_routine.date', 'DESC');
            $result = $result->orderBy('adm_tran_routine.start_time', 'DESC');
        }
        $result = $result->groupBy('adm_tran_routine.routine_id')
        ->get();
        // dd($result);

        return $result;


    }


    public static function getOfflineRoutineData($routine_header_id = null, $routine_id = null){
        $result = RoutineModel::join('courses as c', 'c.id', '=', 'adm_tran_routine.course_id')        
        ->join('adm_tran_routine_header as rh', 'rh.routine_header_id', '=', 'adm_tran_routine.routine_header_id')
        ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id') 
        ->leftjoin('adm_tran_venue as v', 'v.venue_id', 'rh.location')
        ->select(
            'adm_tran_routine.*',
            'c.title',
            'p.name as p_name',            
            'rh.routine_type',
            'v.name as location'
        );

        if($routine_id != null){
            //dd($routine_id);
           $result = $result->where('adm_tran_routine.routine_id', $routine_id);
        }

        $result = $result->first();
        return $result;
    }    

    public static function getStudentClass($is_scheduled = null, $search_param = null)
    {
        $userId = Auth::User()->id;
        $todayDate = date("Y-m-d");
        $result = RoutineModel::join('courses as c', 'c.id', 'adm_tran_routine.course_id')
            ->join('adm_tran_routine_header as rh', 'rh.routine_header_id', 'adm_tran_routine.routine_header_id')
            ->join('adm_tran_routine_header_section as rhs','rhs.routine_header_id','rh.routine_header_id')
            ->join('adm_mst_program as p', 'p.program_id', 'c.program_id')
            ->join('adm_trn_term as t', 't.term_id', 'c.term_id')
            ->join('adm_mst_section as se', 'se.section_id', 'rhs.section_id')
            ->join('users as u', 'u.id', 'rh.user_id')
            ->join('adm_tran_course_student as cs', function ($join) use ($userId) {
                $join->on('cs.course_id', 'adm_tran_routine.course_id')
                    ->on('cs.section_id', 'rhs.section_id')
                    ->where('cs.user_id', $userId);
            })
            ->leftJoin('adm_trn_student_attendence as sa', function ($join) use ($userId) {
                $join->on('sa.routine_id', 'adm_tran_routine.routine_id')
                    ->where('sa.student_id', $userId);
            });

            $result = $result->leftJoin('adm_tran_omp_routine as ompr', function($join){
                $join->on('ompr.routine_id','=', 'adm_tran_routine.routine_id')
                ->leftJoin('adm_tran_omp_transactions as ompt', 'ompt.omp_routine_id', 'ompr.omp_routine_id');         
            });


            if(isset($search_param['course_id']) && $search_param['course_id'] != null){
            $result = $result->where('c.id', $search_param['course_id']);
            }

            if(isset($search_param['teacher_id']) && $search_param['teacher_id'] != null){
                $result = $result->where('adm_tran_routine.user_id', $search_param['teacher_id']);
            }

            if(isset($search_param['type']) && $search_param['type'] != null && $search_param['type'] != "both"){
                $result = $result->where('adm_tran_routine.routine_type', $search_param['type']);
            }

            if(isset($search_param['start_on']) && isset($search_param['end_at']) && $search_param['start_on'] != null && $search_param['end_at'] != null){
                $startDate = Carbon::parse($search_param['start_on']);
                $endDate = Carbon::parse($search_param['end_at']);
                $result = $result->whereBetween('adm_tran_routine.date', [$startDate, $endDate]);
            }

            if($is_scheduled)
            {
                $result = $result->whereRaw("NOW() < STR_TO_DATE(CONCAT(adm_tran_routine.date, ' ', adm_tran_routine.end_time), '%Y-%m-%d %H:%i:%s')");
                
            } 
            else 
            {
               $result = $result->whereRaw("NOW() > STR_TO_DATE(CONCAT(adm_tran_routine.date, ' ', adm_tran_routine.end_time), '%Y-%m-%d %H:%i:%s')");                
            }
            $result = $result->where('rh.is_deleted','n');
            $result = $result->select(
                'adm_tran_routine.*',
                'c.title',
                'p.name as p_name',
                't.term_name as t_name',
                'se.name as se_name',
                'sa.student_attendence_id',
                'sa.attendence_type',
                'rh.location',
                'rh.routine_type',
                DB::raw("GROUP_CONCAT(ompt.recording_file SEPARATOR ', ') AS recording"),
                'ompt.omp_transaction_id'
            );

            if($is_scheduled){
                $result = $result->orderBy('adm_tran_routine.date', 'DESC');
                $result = $result->orderBy('adm_tran_routine.start_time', 'DESC');
            } else {
                $result = $result->orderBy('adm_tran_routine.date', 'DESC');
                $result = $result->orderBy('adm_tran_routine.start_time', 'DESC');
            }

            $result = $result->groupBy('adm_tran_routine.routine_id')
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

    public static function getLessonplan($routine_id=null)
    {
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
    }

    public static function insertRoutineData($routineInsertId)
    {
      DB::statement("INSERT INTO adm_tran_routine(
          routine_header_id
          ,routine_type
          ,online_platform
          ,routine_categories
          ,program_id
          ,course_id
          ,category_id
          ,user_id
          ,class_joining_link
          ,location
          ,description
          ,client_id
          ,date
          ,start_time
          ,end_time
          ,created_by
        )
        SELECT t1.routine_header_id
        ,t1.routine_type
        ,t1.online_platform
        ,t1.routine_categories
        ,t1.program_id
        ,t1.course_id
        ,t1.category_id
        ,t1.user_id
        ,t1.class_joining_link
        ,t1.location
        ,t1.description
        ,t1.client_id
        ,t1.dt
        ,t1.start_time
        ,t1.end_time
        ,t1.created_by FROM
        ( 
        SELECT 
          t1.routine_header_id
          ,t1.routine_type
          ,t1.online_platform
          ,t1.routine_categories
          ,t1.program_id
          ,t1.course_id
          ,t1.category_id
         
          ,t1.user_id
          ,t1.class_joining_link
          ,t1.location
          ,t1.description
          ,t1.client_id
          ,date_add(start_date, interval (t2.id-1) day) as dt
          ,t1.start_time
          ,t1.end_time
          ,t1.created_by
          ,case when WEEKDAY(date_add(start_date, interval (t2.id-1) day)) = 6 and t1.sun = 'y' then 1
          when WEEKDAY(date_add(start_date, interval (t2.id-1) day)) = 0 and t1.mon = 'y' then 1
          when WEEKDAY(date_add(start_date, interval (t2.id-1) day)) = 1 and t1.tue = 'y' then 1
          when WEEKDAY(date_add(start_date, interval (t2.id-1) day)) = 2 and t1.wed = 'y' then 1
          when WEEKDAY(date_add(start_date, interval (t2.id-1) day)) = 3 and t1.thu = 'y' then 1
          when WEEKDAY(date_add(start_date, interval (t2.id-1) day)) = 4 and t1.fri = 'y' then 1
          when WEEKDAY(date_add(start_date, interval (t2.id-1) day)) = 5 and t1.sat = 'y' then 1
          else 0
          end  as active_day
          FROM `adm_tran_routine_header` as t1
          join adm_incr as t2 on t2.id<=datediff(end_date,start_date)+1
          WHERE t1.routine_header_id=".$routineInsertId."
          ) as t1 where active_day=1;"
        );
    }

    public static function getClassStudents($routine_id)
    {
      return  DB::table('adm_tran_routine as r')

                ->join('adm_tran_routine_header_section as rhs','rhs.routine_header_id','r.routine_header_id')

                ->join('adm_tran_course_student',function($join) use($routine_id) {
                  $join->on('r.course_id','adm_tran_course_student.course_id')
                      ->on('rhs.section_id','adm_tran_course_student.section_id')
                      ->where('r.routine_id',$routine_id);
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
                  'u.user_img',
                  'u.identification_number',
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



}
