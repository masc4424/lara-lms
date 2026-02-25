<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionBtlTagging extends Model
{
  protected $table = 'adm_tran_question_btl_tagging';
  protected $primaryKey = 'question_btl_tagging_id';

  protected $fillable = [
    'blooms_taxonomy_level_id',
    'courses_id',
    'question_id',
    'status',
    'created_by',
    'updated_by'
  ];
}
	