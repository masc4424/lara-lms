<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HolyDayType extends Model
{
  protected $table = 'adm_mst_holy_day_type';
  protected $primaryKey = 'holy_type_id';

  protected $fillable = [
        'client_id',
        'erp_id',
        'name',
        'is_active',
        'created_by',
        'updated_by',
    ];
}
