<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateHeader extends Model
{

  protected $table = 'adm_mst_certificate_header';
  protected $primaryKey = 'certificate_header_id';

  protected $fillable = [
    'name',
    'image',
    'type',
    'client_id',
    'is_active',
    'created_by',
    'updated_by'
  ];
}