<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;

class HighestEducationValuesModel extends Model
{
  protected $table = 'adm_tran_highest_education_values';
  protected $primaryKey = 'highest_education_values_id';
  protected $fillable = [ 'name','client_id', 'is_active' ];


}