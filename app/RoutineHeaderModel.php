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
      

        $result = DB::select("


            SELECT
            count(*) as is_confict
            FROM
            `adm_tran_routine_header` AS rh
            JOIN adm_tran_routine AS r
            ON
            r.date BETWEEN rh.start_date AND rh.end_date 
            AND (rh.start_time < r.end_time AND rh.end_time > r.start_time)
            AND (
            rh.user_id = r.user_id or (rh.program_id = r.program_id and rh.course_id=r.course_id and rh.section_id = r.section_id))

            WHERE
            rh.`routine_header_id` = $routineInsertId;



            ");


        return $result;
    }

  
}
