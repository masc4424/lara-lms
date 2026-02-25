<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoPoDeleteModify extends Model
{
  protected $table = 'adm_mst_co_po_delete_modify';
  protected $primaryKey = 'co_po_delete_modify_id';

  protected $fillable = [
        'co_po_id',
        'co_id',
        'po_program_id',
        'course_id',
        'points',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
    ];
}
