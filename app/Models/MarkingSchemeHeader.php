<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class GcMarkingSchemeHeader extends Model
{
  protected $table = 'adm_mst_gc_marking_scheme_header';
  protected $primaryKey = 'gc_marking_scheme_header_id';
  protected $fillable = [
      'name',
      'client_id',
      'is_active',
      'created_by',
      'updated_by',
  ];
}
