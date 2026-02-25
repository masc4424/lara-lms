<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExternalApiCalllog extends Model
{


  protected $table = 'adm_tran_external_api_calllog';
  protected $primaryKey = 'external_api_calllog_id';

  protected $fillable = [
    'external_api_details_id',
    'request_set',
    'response_set',
    'status',
    'created_by',
    'updated_by'
    
  ];
 
}