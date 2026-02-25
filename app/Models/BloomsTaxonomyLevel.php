<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloomsTaxonomyLevel extends Model
{
  protected $table = 'adm_mst_blooms_taxonomy_level';
  protected $primaryKey = 'blooms_taxonomy_level_id';

  protected $fillable = [
    'name',
    'client_id',
    'erp_id',
    'description',
    'is_active',
    'created_by',
    'updated_by'
  ];
}
