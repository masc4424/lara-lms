<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MarkingSchemeCourse extends Model
{
    protected $table = 'adm_gc_marking_scheme_course';
    protected $primaryKey = 'gc_marking_scheme_course_id';

    protected $fillable = [
        'gc_marking_scheme_header_id',
        'course_id',
        'grading_process',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
    ];
}
