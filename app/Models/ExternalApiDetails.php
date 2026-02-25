<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExternalApiDetails extends Model
{
  protected $table = 'adm_tran_external_api_details';
  protected $primaryKey = 'external_api_details_id';

  protected $fillable = [
        'external_api_code',
        'api_domain_name',
        'api_endpoint',
        'client_id',
        'is_active',
        'created_by',
        'updated_by',
   ];
}
