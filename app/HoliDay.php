<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;

class HoliDay extends Model
{
  protected $table = 'adm_mst_holy_day_type';
  protected $primaryKey = 'holy_type_id';
  protected $fillable = [ 'client_id', 'name', 'is_active' ];
  //protected $appends = ['expires_on'];

  

}
