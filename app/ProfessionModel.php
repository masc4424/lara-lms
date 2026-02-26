<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;

class ProfessionModel extends Model
{
  protected $table = 'adm_tran_profession';
  protected $primaryKey = 'profession_id';
  protected $fillable = [ 'name','client_id', 'is_active' ];


}