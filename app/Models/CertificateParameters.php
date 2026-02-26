<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateParameters extends Model
{
  protected $table = 'adm_mst_certificate_parameter';
  protected $primaryKey = 'certificate_parameter_id';
  protected $fillable = [
    'name',
    'type',
    'default_value',
    'is_default',
    'spacial_case_code',
    'client_id',
    'is_active',
    'created_by',
    'updated_by'
  ];
}