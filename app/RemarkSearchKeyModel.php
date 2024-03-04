<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class RemarkSearchKeyModel extends Model
{

    protected $table = 'adm_mst_remark_search_key';
    protected $primaryKey = 'remark_search_key_id';
    protected $fillable = ['key_word','is_active', 'client_id']; 


  

}