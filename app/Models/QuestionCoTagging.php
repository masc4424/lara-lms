<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionCoTagging extends Model
{
  protected $table = 'adm_tran_question_co_tagging';
  protected $primaryKey = 'question_co_tagging_id';

   protected $fillable = [
        'co_id',
        'courses_id',
        'question_id',
        'status',
        'created_by',
        'updated_by',
    ];
}
	