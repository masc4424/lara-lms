<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class ExaminationScheduleApplication extends Model
{

    protected $table = 'adm_tran_examination_schedule_application';
    protected $primaryKey = 'examination_schedule_application_id';
    protected $fillable = ['examination_schedule_id', 'program_id', 'student_id', 'registration_no', 'rejection_reason' , 'is_mig_student', 'client_id', 'is_active', 'is_approved', 'reviewer_lebel_id', 'reviewer_id', 'application_status', 'ready_for_exam_enrolement','created_by','created_at','updated_by','updated_at']; 


    public static function approveForExamApplication($studentIds=[], $examination_schedule_id)
    {
        DB::beginTransaction();

        DB::statement("
        CREATE TEMPORARY TABLE temp_form_data (
        program_student_id INT,
        examination_schedule_id INT,
        random INT
        )
        ");


        $rand_number = rand();
        $application_array = array();
        foreach($studentIds as $key=>$value)
        {
           $application_array[]=array(
           'program_student_id'=>$value,
           'examination_schedule_id'=>$examination_schedule_id,
           'random'=>$rand_number
           ); 
        }
        if(!empty($application_array))
        {
            DB::table('temp_form_data')->insert($application_array);
        }

        DB::statement("

            INSERT INTO `adm_tran_examination_schedule_application`(
            `examination_schedule_id`,
            `program_id`,
            `student_id`,
            `registration_no`,
            `client_id`,
            `created_by`
            )
            SELECT
            tfd.examination_schedule_id,
            ps.program_id,
            u.id,
            u.identification_number,
            ps.client_id,
            ".Auth::User()->id." as created_by 

            FROM
            temp_form_data as tfd
            JOIN `adm_tran_program_student` as ps on ps.program_student_id =tfd.program_student_id
            JOIN users as u on u.id=ps.user_id
            left JOIN adm_tran_examination_schedule_application as esa on esa.student_id = ps.user_id and esa.program_id=ps.program_id and esa.examination_schedule_id=tfd.examination_schedule_id and ps.is_delete='n'
            WHERE tfd.random=".$rand_number." AND esa.examination_schedule_application_id is null; 


            ");
                DB::commit(); 

        //dd(DB::table('temp_form_data')->get());
        return true;



    }

    public static function removeFromExamApplication($studentIds = [], $examination_schedule_id)
    {
        DB::beginTransaction();

        try {
            // Create temporary table
            DB::statement("
                CREATE TEMPORARY TABLE temp_delete_data (
                    program_student_id INT,
                    examination_schedule_id INT,
                    random INT
                )
            ");

            $rand_number = rand();
            $delete_array = [];

            // Prepare data
            foreach ($studentIds as $value) {
                $delete_array[] = [
                    'program_student_id' => $value,
                    'examination_schedule_id' => $examination_schedule_id,
                    'random' => $rand_number
                ];
            }

            // Insert into temp table
            if (!empty($delete_array)) {
                DB::table('temp_delete_data')->insert($delete_array);
            }

            // Delete matching records
            DB::statement("
                DELETE esa
                FROM adm_tran_examination_schedule_application AS esa
                JOIN adm_tran_program_student AS ps 
                    ON ps.program_id = esa.program_id 
                    AND ps.user_id = esa.student_id
                JOIN temp_delete_data AS tdd 
                    ON tdd.program_student_id = ps.program_student_id
                    AND tdd.examination_schedule_id = esa.examination_schedule_id
                WHERE tdd.random = {$rand_number}
            ");

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error removing exam applications: ' . $e->getMessage());
            return false;
        }
    }
}