<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class GcMarkingSchemeIndTotalCustomMarks extends Model
{
    protected $table = 'adm_tran_gc_marking_scheme_ind_total_custom_marks';
    protected $primaryKey = 'gc_marking_scheme_ind_total_custom_marks_id';

    protected $fillable = [
        'tran_gc_marking_scheme_id',
        'gc_marking_scheme_mst_course_id',
        'points',
        'client_id',
        'erp_id',
        'is_complete',
        'is_active',
        'created_by',
        'created_at',
        'updated_at',
        'updated_by',
    ];




}
