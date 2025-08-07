<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class AvailabilityModel extends Model
{
    protected $table = 'adm_mst_availability';
    protected $primaryKey = 'availability_id';

}
