<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cities extends Model
{
  protected $table = 'cities';
  protected $primaryKey = 'id';

  protected $fillable = [
    'name',
    'country_id',
    'state_id',
    'pincode'

  ];
}
