<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class VenueSelectionModel extends Model
{

	//use HasTranslations;

	protected $table = 'adm_mst_venue_selection';
	protected $primaryKey = 'venue_selection_id';

	protected $fillable = ['name','code'];

	
}