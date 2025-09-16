<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Countries extends Model
{
  protected $table = 'countries';
  protected $primaryKey = 'id';

  protected $fillable = [
    'country_id',
    'iso',
    'name',
    'nicename',
    'iso3',
    'numcode'


  ];
}
	