<?php

namespace App;
use Illuminate\Database\Eloquent\Model;
use DB;

class Allstate extends Model
{
	protected $table = 'allstates';

	public $timestamps = false;

	protected $fillable = ['name', 'country_id'];

    public function country(){
    	return $this->belongsTo('App\Allcountry','country_id','id');
    }

    public function city(){
    	return $this->hasMany('App\Allcity','state_id');
    }

    public Static function getAll($country_id=NULL) {
      if($country_id) {
        return DB::table('allstates')->whereCountryId($country_id)->get();
      } else {
        return [];
      }
    }
}
