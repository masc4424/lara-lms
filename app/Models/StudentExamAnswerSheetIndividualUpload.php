<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentExamAnswerSheetIndividualUpload extends Model
{
  protected $table = 'adm_tran_student_exam_answer_sheet_individual_upload';
  protected $primaryKey = 'student_exam_answer_sheet_individual_upload_id';

  protected $fillable = [
        'assign_exam_student_id',
        'examination_configuration_details_id',
        'document_name',
        'document_order',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'updated_by',
    ];
}