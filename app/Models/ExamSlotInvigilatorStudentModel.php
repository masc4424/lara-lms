<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class ExamSlotInvigilatorStudentModel extends Model
{
  protected $table = 'adm_tran_exam_slot_invigilator_student';
  protected $primaryKey = 'exam_slot_invigilator_student_id';

  protected $fillable = [
    'exam_slot_invigilator_id',
    'assign_exam_student_id',
    'client_id',
    'is_active',
    'created_by',
    'updated_by'
  ];
}