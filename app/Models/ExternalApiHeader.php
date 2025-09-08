<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExternalApiHeader extends Model
{
  protected $table = 'adm_mst_external_api_header';
  protected $primaryKey = 'external_api_header_id';

  protected $fillable = [
    'external_api_name',
    'external_api_code',
    'is_active',
    'created_by',
    'updated_by'
    
  ];
}
