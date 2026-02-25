<?php

namespace App\Models;

use DB;

use Illuminate\Database\Eloquent\Model;

class CoPo extends Model
{
    protected $table = 'adm_mst_co_po';

    protected $primaryKey = 'co_po_id';

    protected $fillable = [
        'co_id',
        'po_program_id',
        'points',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'updated_by',
    ];


    
    
}
