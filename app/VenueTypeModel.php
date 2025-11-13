<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;

class VenueTypeModel extends Model
{
  protected $table = 'adm_mst_venue_type';
  protected $primaryKey = 'venue_type_id';
  protected $fillable = ['is_room', 'name', 'client_id', 'description', 'is_active', 'erp_id'];
}
