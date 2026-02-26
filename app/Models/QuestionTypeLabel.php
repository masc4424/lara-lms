<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class QuestionTypeLabel extends Model
{
  protected $table = 'adm_mst_question_type_label';
  protected $primaryKey = 'question_type_label_id';

  protected $fillable = [
        'question_type_id',
        'menual_order',
        'name',
        'description',
        'hint_text',
        'is_active',
        'is_numeric_or_single_word',
        'client_id',
        'erp_id',
        'created_by',
        'updated_by',
    ];
}

