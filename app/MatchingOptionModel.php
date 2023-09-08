<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class MatchingOptionModel extends Model
{


    protected $table = 'adm_tran_matching_option';
    protected $primaryKey = 'matching_option_id';





    protected $fillable = [
        'left_option','right_option'
    ]; 


   

}
