<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class Allcountry extends Model
{
    protected $table = 'allcountry';

    public function states(){
    	return $this->hasMany('App\Allstate','country_id');
    }

    public Static function getAll() {
      return DB::table('allcountry')->whereId(101)->get();
    }
}
