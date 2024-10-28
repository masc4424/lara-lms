<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class Allcity extends Model
{
    protected $table = 'allcities';

    public function state(){
    	return $this->belongsTo('App\Allstate','state_id','id');
    }

    public Static function getAll($state_id=NULL) {
      if($state_id) {
        return DB::table('allcities')->whereStateId($state_id)->get();
      } else {
        return [];
      }
    }
}
