<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class GcMarkingSchemeCustomMarksScoreMapping extends Model
{
    protected $table = 'adm_tran_gc_marking_scheme_custom_marks_score_mapping';
    protected $primaryKey = 'marking_scheme_custom_marks_score_mapping_id';

     protected $fillable = [
        'rubric_id',
        'gc_marking_scheme_custom_marks_indicators_id',
        'points',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'updated_by',
    ];




}
