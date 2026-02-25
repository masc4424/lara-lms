<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class IndStudentCustomMarkingSchemeVal extends Model
{
    protected $table = 'adm_mst_ind_student_custom_marking_scheme_val';
    protected $primaryKey = 'ind_student_custom_marking_scheme_val_id';

    protected $fillable = [
        'tran_gc_marking_scheme_id',
        'student_id',
        'mst_courses_id',
        'term_id',
        'get_score',
        'client_id',
        'erp_id',
        'is_active',
        'is_show_for_student',
        'created_by',
        'updated_by',
    ];




}
