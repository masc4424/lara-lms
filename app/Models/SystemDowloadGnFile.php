<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class SystemDowloadGnFile extends Model
{
  protected $table = 'adm_mst_system_dowload_gn_file';
  protected $primaryKey = 'id';
  public $timestamps = false;
  protected $fillable = [
    'name',
    'is_deleted',
    'parm_1',
    'parm_2',
    'parm_3',
    'parm_4',
    'parm_5'
  ];
}

