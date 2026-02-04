<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;


class RoutineHeaderModel extends Model
{



    protected $table = 'adm_tran_routine_header';

    protected $primaryKey = 'routine_header_id';
    public $timestamps = false;

    protected $fillable = [
        'routine_type',
        'online_platform',
        'routine_categories',
        'omp_details_id',
        'term_id',
        'program_id',
        'course_id',
        'user_id',
        'class_joining_link',
        'is_repeat',
        'start_date',
        'end_date',
        //'start_time',
        'duration',
        //'end_time',
        'location',
        'description',
        'param1',
        'param2',
        'param3',
        'param4',
        'param5',
        'param6',
        'param7',
        'param8',
        'param9',
        'param10',
        'client_id',
        'erp_id',
        'created_by',
        'updated_by',
        'is_active',
        'is_deleted',
        'category_id',
    ];


    public static function conflictCheck($routineInsertId)
    {




    /* Insert Routine data */
      DB::statement("
      INSERT INTO adm_tran_temp_routine(
          routine_header_id
          ,routine_type
          ,online_platform
          ,routine_categories
          ,program_id
          ,course_id
          -- ,section_id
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
        SELECT
        t1.routine_header_id,
        t1.routine_type,
        t1.online_platform,
        t1.routine_categories,
        t1.program_id,
        t1.course_id,
        t1.user_id,
        t1.class_joining_link,
        t1.location,
        t1.description,
        t1.client_id,
        DATE_ADD(
        t1.start_date,
        INTERVAL(t2.id -1) DAY
        ) AS dt,
        DATE_ADD(
        rd.start_time,
        INTERVAL 1 MINUTE
        ) AS start_time,
        rd.end_time,
        t1.created_by
        FROM
        adm_tran_routine_header AS t1
        JOIN adm_incr AS t2
        ON
        t2.id <= DATEDIFF(t1.end_date, t1.start_date) + 1
        JOIN adm_tran_routine_day AS rd
        ON
        rd.routine_header_id = t1.routine_header_id AND LOWER(
        DATE_FORMAT(
            DATE_ADD(
                t1.start_date,
                INTERVAL(t2.id -1) DAY
            ),
            '%a'
        )
        ) = LOWER(rd.day_name)
        WHERE
        t1.routine_header_id = $routineInsertId
        ORDER BY
        `dt` ASC;

      ");


   
      

        $result = DB::select("


SELECT count(t1.routine_header_id) as is_confict,t1.routine_header_id  FROM
(
    SELECT
    rhs.section_id

    ,rhs.university_program_id
    ,rhg.routine_header_group_id
    ,r.*
    FROM adm_tran_temp_routine as r
    JOIN adm_tran_routine_header as rh_
    ON
    rh_.routine_header_id = r.routine_header_id AND rh_.is_deleted = 'n'
    JOIN adm_tran_routine_header_section as rhs on rhs.routine_header_id = rh_.routine_header_id 

    left JOIN adm_tran_routine_header_group as rhg on rhg.routine_header_id =rh_.routine_header_id        
    WHERE
    r.routine_header_id = ".$routineInsertId."
) as t2 

join(
    SELECT
    rhs.section_id
    ,rhs.university_program_id
    ,rhg.routine_header_group_id
    ,r.*
    FROM
    `adm_tran_temp_routine` AS rh
    JOIN adm_tran_routine AS r
    ON
    rh.date = r.date AND(
    rh.start_time <= r.end_time AND rh.end_time >= r.start_time
    ) 
    JOIN adm_tran_routine_header AS rh_
    ON
    rh_.routine_header_id = r.routine_header_id AND rh_.is_deleted = 'n'
    JOIN adm_tran_routine_header_section as rhs on rhs.routine_header_id = rh_.routine_header_id

    left JOIN adm_tran_routine_header_group as rhg on rhg.routine_header_id =rh_.routine_header_id 

    WHERE
    rh.routine_header_id = ".$routineInsertId."
) as t1 on  t1.user_id = t2.user_id OR (t1.course_id = t2.course_id and t1.section_id = t2.section_id 
 and (t2.university_program_id = t1.university_program_id or t2.university_program_id is null) 
 and (t2.routine_header_group_id = t1.routine_header_group_id or t2.routine_header_group_id is null));

            ");

    //DB::commit();

    //dd($result);
        
    DB::select("
    DELETE  FROM `adm_tran_temp_routine` WHERE `routine_header_id` = $routineInsertId;
  
    ");
    
    


        return $result;
    }

    public static function sessionConflictCheck($routineInsertId)
    {

        /* Insert Routine data */
        DB::statement("
        INSERT INTO adm_tran_temp_routine(
                routine_header_id,
                routine_type,
                online_platform,
                routine_categories,
                user_id,
                class_joining_link,
                location,
                description,
                client_id,
                date,
                start_time,
                end_time,
                created_by
            )
            SELECT 
                t1.routine_header_id,
                t1.routine_type,
                t1.online_platform,
                t1.routine_categories,
                t1.user_id,
                t1.class_joining_link,
                t1.location,
                t1.description,
                t1.client_id,
                t1.dt,
                t1.start_time,
                t1.end_time,
                t1.created_by 
            FROM (
                SELECT 
                    t1.routine_header_id,
                    t1.routine_type,
                    t1.online_platform,
                    t1.routine_categories,
                    t1.user_id,
                    t1.class_joining_link,
                    t1.location,
                    t1.description,
                    t1.client_id,
                    DATE_ADD(
                        t1.start_date,
                        INTERVAL (t2.id - 1) DAY
                    ) AS dt,
                    DATE_ADD(
                        rd.start_time,
                        INTERVAL 1 MINUTE
                    ) AS start_time,
                    rd.end_time,
                    t1.created_by
                FROM adm_tran_routine_header AS t1
                JOIN adm_incr AS t2
                    ON t2.id <= DATEDIFF(t1.end_date, t1.start_date) + 1
                JOIN adm_tran_routine_day AS rd
                    ON rd.routine_header_id = t1.routine_header_id 
                    AND LOWER(
                        DATE_FORMAT(
                            DATE_ADD(
                                t1.start_date,
                                INTERVAL (t2.id - 1) DAY
                            ),
                            '%a'
                        )
                    ) = LOWER(rd.day_name)
                WHERE t1.routine_header_id = 185
            ) AS t1
            ORDER BY dt ASC;
           "
      );


   
      

        $result = DB::select("


SELECT count(t1.routine_header_id) as is_confict,t1.routine_header_id  FROM
(
    SELECT
    rhs.section_id

    ,rhs.university_program_id
    ,rhg.routine_header_group_id
    ,r.*
    FROM adm_tran_temp_routine as r
    JOIN adm_tran_routine_header as rh_
    ON
    rh_.routine_header_id = r.routine_header_id AND rh_.is_deleted = 'n'
    JOIN adm_tran_routine_header_section as rhs on rhs.routine_header_id = rh_.routine_header_id 

    left JOIN adm_tran_routine_header_group as rhg on rhg.routine_header_id =rh_.routine_header_id        
    WHERE
    r.routine_header_id = ".$routineInsertId."
) as t2 

join(
    SELECT
    rhs.section_id
    ,rhs.university_program_id
    ,rhg.routine_header_group_id
    ,r.*
    FROM
    `adm_tran_temp_routine` AS rh
    JOIN adm_tran_routine AS r
    ON
    rh.date = r.date AND(
    rh.start_time <= r.end_time AND rh.end_time >= r.start_time
    ) 
    JOIN adm_tran_routine_header AS rh_
    ON
    rh_.routine_header_id = r.routine_header_id AND rh_.is_deleted = 'n'
    JOIN adm_tran_routine_header_section as rhs on rhs.routine_header_id = rh_.routine_header_id

    left JOIN adm_tran_routine_header_group as rhg on rhg.routine_header_id =rh_.routine_header_id 

    WHERE
    rh.routine_header_id = ".$routineInsertId."
) as t1 on  t1.user_id = t2.user_id OR (t1.course_id = t2.course_id and t1.section_id = t2.section_id 
 and (t2.university_program_id = t1.university_program_id or t2.university_program_id is null) 
 and (t2.routine_header_group_id = t1.routine_header_group_id or t2.routine_header_group_id is null));

            ");

    //DB::commit();

    //dd($result);
        
    DB::select("
    DELETE  FROM `adm_tran_temp_routine` WHERE `routine_header_id` = $routineInsertId;
  
    ");
    
    


        return $result;
    }


    public static function getConflictDetails($conflictRoutineHeaderID = null)
    {
       

        $routineDetails = DB::table('adm_tran_routine_header as rh')
            ->join('adm_trn_term as t', 't.term_id', '=', 'rh.term_id')
            ->join('adm_mst_program as p', 'p.program_id', '=', 'rh.program_id')
            ->join('courses as c', 'c.id', '=', 'rh.course_id')
            ->join('users as u', 'u.id', '=', 'rh.user_id')
            ->leftJoin('adm_tran_routine_day as rd','rd.routine_header_id','rh.routine_header_id') 
            ->leftjoin('adm_tran_routine_header_section as rhs', 'rhs.routine_header_id', '=', 'rh.routine_header_id')
            ->leftjoin('adm_mst_section as s', 's.section_id', '=', 'rhs.section_id')
            ->leftJoin('adm_tran_routine_header_group as rhg', 'rhg.routine_header_id', '=', 'rh.routine_header_id')
            ->leftJoin('adm_mst_groups as g', 'g.group_id', '=', 'rhg.group_id')
            ->where('rh.routine_header_id', $conflictRoutineHeaderID)
            ->select(
                't.term_name',
                'c.title as course_name',
                'u.full_name',
                'rh.start_date',
                'rh.end_date',
                DB::raw("GROUP_CONCAT(DISTINCT s.name SEPARATOR ', ') as section_names"),
                DB::raw("GROUP_CONCAT(DISTINCT g.name SEPARATOR ', ') as group_names"),
                DB::raw("GROUP_CONCAT(DISTINCT rd.start_time SEPARATOR ', ') as start_time"),
                DB::raw("GROUP_CONCAT(DISTINCT rd.end_time SEPARATOR ', ') as end_time"),
            )
            ->groupBy(
            't.term_name',
            'c.title',
            'u.full_name',
            'rh.start_date',
            'rh.end_date',
            'rd.start_time',
            'rd.end_time'
            )
            ->first(); 

        return $routineDetails;

    }

    public static function getSessionConflictDetails($conflictRoutineHeaderID = null)
    {
       

        $routineDetails = DB::table('adm_tran_routine_header as rh')
            ->join('adm_trn_term as t', 't.term_id', '=', 'rh.term_id')
            ->join('users as u', 'u.id', '=', 'rh.user_id')
            ->join('adm_tran_routine_header as rd','rd.routine_header_id','rh.routine_header_id')
            ->leftjoin('adm_tran_routine_header_section as rhs', 'rhs.routine_header_id', '=', 'rh.routine_header_id')
            ->where('rh.routine_header_id', $conflictRoutineHeaderID)
            ->select(
                't.term_name',
                'u.full_name',
                'rh.start_date',
                'rh.end_date',
                DB::raw("GROUP_CONCAT(DISTINCT rd.start_time SEPARATOR ', ') as start_time"),
                DB::raw("GROUP_CONCAT(DISTINCT rd.end_time SEPARATOR ', ') as end_time"),
            )
            ->groupBy(
            't.term_name',
            'u.full_name',
            'rh.start_date',
            'rh.end_date',
            'rd.start_time',
            'rd.end_time'
            )
            ->first(); 

        return $routineDetails;

    }
  
}
