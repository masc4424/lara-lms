<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;


class ProctoringResponseValueModel extends Model
{

    protected $table = 'proc_mst_respone_value';
    protected $primaryKey = 'respone_value_id';
    protected $fillable = [
        'value', // Add 'value' attribute here
    ];
}