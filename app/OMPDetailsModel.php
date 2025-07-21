<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OMPDetailsModel extends Model
{
    protected $table = 'adm_tran_omp_details';
    protected $primaryKey = 'omp_details_id';

    protected $fillable = ['omp_id','routine_id','client_id','zoom_account_id','zoom_client_id','zoom_client_secret', 'sdk_key', 'sdk_secret_key','created_by'];
   
}


