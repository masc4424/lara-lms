<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;


class RoutineHeaderModel extends Model
{



    protected $table = 'adm_tran_routine_header';

    protected $primaryKey = 'routine_header_id';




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
          ,section_id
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
      ,t1.section_id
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
          ,t1.section_id
          ,t1.user_id
          ,t1.class_joining_link
          ,t1.location
          ,t1.description
          ,t1.client_id
          ,date_add(start_date, interval (t2.id-1) day) as dt
        
          ,DATE_ADD(t1.start_time,INTERVAL 1 MINUTE) as start_time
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


   
      

        $result = DB::select("

            SELECT
            count(r.routine_id) as is_confict
            FROM
            `adm_tran_temp_routine` AS rh
            JOIN adm_tran_routine as r 
            on rh.date = r.date
            AND (rh.start_time <= r.end_time AND rh.end_time >= r.start_time)
            AND (
            rh.user_id = r.user_id or (rh.program_id = r.program_id and rh.course_id=r.course_id and rh.section_id = r.section_id))

            JOIN adm_tran_routine_header as rh_ on rh_.routine_header_id = r.routine_header_id and rh_.is_deleted = 'n'
            

            WHERE
            rh.routine_header_id = $routineInsertId

            ");

        DB::select("DELETE  FROM `adm_tran_temp_routine` WHERE `routine_header_id` = $routineInsertId");


        return $result;
    }

  
}
