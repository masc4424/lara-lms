<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class PoProgramModel extends Model
{
    protected $table = 'adm_mst_po_program';

    protected $primaryKey = 'po_program_id';

    protected $fillable = [
		'po_program_id','po_id','university_program_id','client_id','is_active','is_deleted','created_by','created_at','updated_by','updated_at','po_order'
    ];


    
    
}
