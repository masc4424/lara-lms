<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MarkingSchemeCourseMaster extends Model
{
    protected $table = 'adm_gc_marking_scheme_mst_course';
    protected $primaryKey = 'gc_marking_scheme_mst_course_id';

    protected $fillable = [
        'gc_marking_scheme_header_id',
        'mst_course_id',
        'client_id',
        'is_active',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
    ];
}
