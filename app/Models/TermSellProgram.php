<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class TermSellProgram extends Model
{
  protected $table = 'adm_tran_term_sell_program';

  protected $primaryKey = 'term_sell_program_id';
  protected $fillable = [
        'term_id',
        'university_program_id',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'updated_by'
    ];



}