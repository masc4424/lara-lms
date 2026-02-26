<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExternalApiParameters extends Model
{
  protected $table = 'adm_tran_external_api_parameters';
  protected $primaryKey = 'external_api_parameters_id';

  protected $fillable = [
    'external_api_details_id',
    'param_key',
    'param_value',
    'created_by',
    'updated_by'
    
  ];

 
}