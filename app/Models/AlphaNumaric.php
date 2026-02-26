<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class AlphaNumaric extends Model
{
    protected $table = 'alpha_numaric';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name'
        
    ];



}
