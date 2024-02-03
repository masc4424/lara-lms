<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

use App\Course;

class BulkImportDetailsModel extends Model
{

    protected $table = 'adm_tran_bulk_import_details';
    protected $primaryKey = 'bulk_import_details_id';
    protected $fillable = ['bulk_import_header_id']; 



    
}