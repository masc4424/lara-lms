<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MarkingSchemeCo extends Model
{
    protected $table = 'adm_tran_marking_scheme_co';
    protected $primaryKey = 'marking_scheme_co_id	';

    protected $fillable = [
        'co_id',
        'tran_gc_marking_scheme_id',
        'gc_marking_scheme_mst_course_id',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'updated_by',
    ];
}
