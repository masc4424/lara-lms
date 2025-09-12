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

	 protected $fillable = [
        'examination_schedule_id',
        'examination_schedule_details_id',
        'venue_id',
        'registration_no',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'updated_by',
        'transaction_id',
    ];

	
}