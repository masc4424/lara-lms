<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class CoBloomsTaxonomy extends Model
{
    protected $table = 'adm_mst_co_blooms_taxonomy';
    protected $primaryKey = 'co_blooms_taxonomy_id';

    protected $fillable = [
        'co_id',
        'blooms_taxonomy_level_id',
        'client_id',
        'erp_id',
        'created_by',
        'updated_by',
    ];



}
