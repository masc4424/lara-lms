<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $table = 'states';
    protected $primaryKey = 'id';

    protected $fillable = [
        'state_id',
        'name',
        'country_id'
    ];

    public function country()
    {
    	return $this->belongsTo('App\Country','country_id', 'country_id');
    }

    public function city(){

    	return $this->hasMany('App\City','state_id');
    }

    public static function getStateIdByErpId($erp_id,$client_id)
    {
        $record = State::first(['id']);
        return $record?->id;
    }
}
