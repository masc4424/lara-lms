<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class GcIndiMarkingSchemeCustomMarksIndicator extends Model
{
    protected $table = 'adm_tran_gc_indi_marking_scheme_custom_marks_indicator';
    protected $primaryKey = 'indi_marking_scheme_custom_marks_indicator_id';

     protected $fillable = [
        'student_id',
        'rubric_id',
        'gc_marking_scheme_custom_marks_indicators_id',
        'mst_courses_id',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'updated_by',
    ];




}
