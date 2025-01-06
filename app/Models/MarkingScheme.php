<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MarkingScheme extends Model
{
    protected $table = 'adm_tran_gc_marking_scheme';
    protected $primaryKey = 'tran_gc_marking_scheme_id';

    protected $fillable = [
        'gc_marking_scheme_header_id',
        'nevigate_type',
        'examination_name_id',
        'custom_name',
        'custom_nevigate_id',
        'weightage',
        'client_id',
        'is_active',
        'created_by',
        'updated_by',
    ];
}
