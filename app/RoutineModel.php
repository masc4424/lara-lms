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
                         ->where('adm_tran_routine.is_active','y')
                         ->where('adm_tran_routine.client_id',Auth::User()->client_id)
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


    public static function fetchClassRoutine($term_id, $program_id, $university_program_id,$course_id,$section_id,$group_id = null, $start_date = null, $end_date = null, $exclude_data = null){
        $ChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $class_event = RoutineModel::from('adm_tran_routine as routine')
            ->join('adm_tran_routine_header as routine_head','routine.routine_header_id','routine_head.routine_header_id')

            ->join('adm_tran_routine_header_section as rhs','rhs.routine_header_id','routine_head.routine_header_id')

            ->join('adm_trn_term as term', 'term.term_id', 'routine_head.term_id')
            ->join('adm_mst_section as section',function($join) use($ChildAccount){
                $join->on('section.section_id','rhs.section_id');
                if(!empty($ChildAccount))
                {
                $join->where(function($con) use($ChildAccount){
                $con->whereIn('section.academic_struct_id',$ChildAccount)
                ->orWhereNull('section.academic_struct_id');
                });
                }  
            })
            ->join('users as u', 'u.id', 'routine_head.user_id')
            
            ->Join('courses',function($join) use($parentChildAccount){
            $join->on('routine.course_id','courses.id');
                if(!empty($parentChildAccount))
                {
                $join->where(function($con) use($parentChildAccount){
                $con->whereIn('courses.academic_struct_id',$parentChildAccount)
                    ->orWhereNull('courses.academic_struct_id');
                });
                }
            })
            ->leftJoin('adm_mst_program as program','routine.program_id','program.program_id')
            ->leftJoin('adm_tran_venue as v', 'v.venue_id', 'routine.location')

            ->leftjoin('adm_tran_routine_header_group as rhg','rhg.routine_header_id','routine_head.routine_header_id')
            ->leftjoin('adm_mst_groups as g','rhg.group_id','g.group_id')


            ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', 'rhs.university_program_id')

            ->leftJoin('adm_trn_student_attendence as sa', 'sa.routine_id', 'routine.routine_id');

            if($exclude_data == "yes"){
                $class_event = $class_event->whereNull('sa.routine_id');
            }

            $class_event = $class_event->where(function($q) use ($parentChildAccount) { 
                if (!empty($parentChildAccount)) {
                    $q->whereNull('rhs.university_program_id');
                    $q->orWhere(function($sub) use ($parentChildAccount) {
                        $sub->whereNotNull('rhs.university_program_id')
                            ->whereIn('up.academic_struct_id', $parentChildAccount);
                    });
                }
            })



            ->where('routine_head.is_deleted','n')
            ->where('routine.is_active','y')
            ->where('term.is_active', 'y');
            if($term_id)
            {
            $class_event = $class_event->where('routine_head.term_id', $term_id);
            }

            

            /*if ($request->department) {
                $class_event = $class_event->where('u.academic_struct_id', $request->department);
            }*/

            if($program_id)
            {
            
            $class_event =  $class_event->where('routine.program_id',$program_id);

            }
            
            if($course_id)
            {

            $class_event =  $class_event->where('routine.course_id',$course_id);

            }
            if($section_id)
            {
            $sec_up = explode(',',$section_id);

            if(isset($sec_up) && !empty($sec_up['0'])){ //  Section 
                $class_event =  $class_event->where('rhs.section_id',$sec_up['0']);
            }
            if(isset($sec_up) && !empty($sec_up['1'])){ // University program
                $class_event =  $class_event->where('rhs.university_program_id',$sec_up['1']);
            }            

            }

            if($group_id)
            {
                $class_event =  $class_event->where('rhg.group_id',$group_id);
            }
            if($start_date && $end_date) {
                $class_event = $class_event->whereDate('routine.date', '>=', date('Y-m-d', strtotime($start_date)))
                                        ->whereDate('routine.date', '<=', date('Y-m-d', strtotime($end_date)));
            }

            
            // if(Auth::User()->user_type == 'c')
            // {
            //   $class_event =  $class_event->where('routine.user_id',Auth::User()->id);
            // }


            $class_event =  $class_event->where('routine.client_id',Auth::User()->client_id);

            $class_event =  $class_event->selectRaw("
            routine_head.routine_header_id,
            routine.routine_id,
            routine_head.description as title,
            CONCAT(routine.date, 'T', routine_head.start_time)  as startDate,
            CONCAT(routine.date, 'T', routine_head.end_time)  as endDate
        ")
        ->groupBy('routine.routine_id')
        ->limit(40)
        ->get();

        //dd($class_event);

        return $class_event;
    }


}
