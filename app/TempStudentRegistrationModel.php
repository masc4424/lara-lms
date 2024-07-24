<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class TempStudentRegistrationModel extends Model
{

    protected $table = 'adm_trn_temp_student_registrations';
    protected $primaryKey = 'temp_student_registration_id';


    public static function getTempStudentRegistration(){
        $registrations = DB::table('adm_trn_temp_student_registrations as sr')
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'sr.university_program_id')
        ->join('adm_tran_program_student as ps','ps.program_student_id','sr.program_student_id')
        ->join('adm_tran_program_student as ps_','ps.user_id','ps_.user_id')
        ->join('adm_trn_term as t', 't.term_id', '=', 'ps.term_id')
        ->join('adm_mst_program as p', 'p.program_id', '=', 'ps.program_id')
        ->join('users as u', 'u.id', '=', 'ps.user_id')
        ->where('sr.created_by', Auth::user()->id)
        ->select('sr.*', 'up.name as program_name', 'p.name as semester_name', 't.term_name','u.full_name','u.email','ps.program_id','ps.term_id',DB::raw('GROUP_CONCAT(ps_.program_id) as already_reg_program_id'))
        ->groupBy('sr.program_student_id')
        ->get();
        return $registrations;
    }





}


