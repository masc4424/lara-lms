<?php

namespace App;
use DB;
use Illuminate\Database\Eloquent\Model;

class Bulkimportdetail extends Model
{
    protected $table = 'adm_tran_bulk_import_details';   
    protected $primaryKey = 'bulk_import_details_id';

    

    protected $fillable = [
        'bulk_import_details_id', 'bulk_import_header_id','c1','c2','c3','c4','c5','c6','c7','c8','c9','c10','c11','c12','c13','c14','c15','c16','c17','c18','c19','c20','c21','c22','c23','c24'
    ];


    
}