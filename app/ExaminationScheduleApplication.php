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

        dd(DB::table('temp_form_data')->get());
        DB::commit(); 




    }
}