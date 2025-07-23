<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OMPModel extends Model
{
    protected $table = 'adm_mst_omp';
    protected $primaryKey = 'omp_id';
    protected $fillable = [ 'name', 'is_active' ];
   
}


