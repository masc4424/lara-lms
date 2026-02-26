<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AuthorityModel extends Model
{
  protected $table = 'adm_mst_authority';
  protected $primaryKey = 'authority_id';

  protected $fillable = [
    'name',
    'code',
    'signature',
    'client_id',
    'start_date',
    'end_date',
    'erp_id',
    'description',
    'is_active',
    'is_elective',
    'created_by',
    'updated_by',
  ];
}