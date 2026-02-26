<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExaminationResultTabModel extends Model
{
    use HasFactory;

    // Specify the table name
    protected $table = 'adm_tran_result_details_tab_entry';

    // Specify the primary key
    protected $primaryKey = 'result_details_tab_entry_id';

    // Disable auto-incrementing if needed (optional, here it's auto-increment)
    // public $incrementing = true;

    // Specify the data type of primary key (optional)
    protected $keyType = 'int';

    // Columns that can be mass-assigned
    protected $fillable = [
        'assign_exam_teacher_student_id',
        'assign_exam_student_id',
        'examination_id',
        'exam_configuration_id',
        'examination_configuration_details_id',
        'student_id',
        'question_id',
        'examination_question_id',
        'question_type_id',
        'answer_status',
        'weightage',
        'negative_marks',
        'status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    // If your table uses timestamps and the column names are not standard, set these
    public $timestamps = true; // default true
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
}
