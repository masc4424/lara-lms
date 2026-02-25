<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class GcMarkingSchemeCustomMarksIndicators extends Model
{
    protected $table = 'adm_tran_gc_marking_scheme_custom_marks_indicators';
    protected $primaryKey = 'gc_marking_scheme_custom_marks_indicators_id';

    protected $fillable = [
        'clone_by_id',
        'orders',
        'gc_marking_scheme_ind_total_custom_marks_id',
        'name',
        'description',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'updated_by',
    ];




}
