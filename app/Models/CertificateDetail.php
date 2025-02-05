<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateDetail extends Model
{

  protected $table = 'adm_mst_certificate_details';
  protected $primaryKey = 'certificate_details_id';

  protected $fillable = [
    'certificate_header_id',
    'certificate_parameter_id',
    'sty_1',
    'sty_2',
    'sty_3',
    'client_id',
    'is_active',
    'created_by',
    'updated_by',
  ];
}
