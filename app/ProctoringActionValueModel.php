<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;


class ProctoringActionValueModel extends Model
{

    protected $table = 'proc_mst_action';
    protected $primaryKey = 'action_id';
    protected $fillable = [
        'value', // Add 'value' attribute here
    ];
}