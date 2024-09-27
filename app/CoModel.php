<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class CoModel extends Model
{
    protected $table = 'adm_mst_co';

    protected $primaryKey = 'co_id';

    protected $fillable = [
		'co_id','mst_courses_id','name','co_order','description','client_id','is_active','created_by','created_at','updated_by','updated_at'
    ];


    
    
}
