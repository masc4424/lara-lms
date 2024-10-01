<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class PoModel extends Model
{
    protected $table = 'adm_mst_po';

    protected $primaryKey = 'po_id';

    protected $fillable = [
		'po_id','name','client_id','description','is_pso','is_active','created_by','created_at','updated_by','updated_at','po_order'
    ];


    
    
}
