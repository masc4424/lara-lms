<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class PoAccountModel extends Model
{
    protected $table = 'adm_mst_po_account';

    protected $primaryKey = 'po_account_id';

    protected $fillable = [
		'po_account_id','po_id','academic_struct_id','client_id','is_active','created_by','created_at','updated_by','updated_at'
    ];


    
    
}
