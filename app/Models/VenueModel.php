<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class VenueModel extends Model
{

	//use HasTranslations;

	protected $table = 'adm_tran_venue';
	protected $primaryKey = 'venue_id';

	protected $fillable = ['name','code'];

	
}