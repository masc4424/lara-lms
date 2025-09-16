<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BulkQuestionTagging extends Model
{
  protected $table = 'adm_tran_bulk_question_tagging';
  protected $primaryKey = 'bulk_question_tagging_id';

  protected $fillable = [
        'courses_id',
        'examination_name_id',
        'university_program_id',
        'label-0',
        'label-1',
        'label-2',
        'label-3',
        'label-4',
        'label-5',
        'label-6',
        'label-7',
        'question_difficulty_id',
        'question_categories_id',
        'marks',
        'bulk_import_header_id',
        'question_type_id',
        'created_by',
        'updated_by'
    ];
}
