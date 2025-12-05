<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopSheetDetailModel extends Model
{
    protected $table = 'adm_tran_top_sheet_details';
    protected $primaryKey = 'top_sheet_details_id';
    protected $fillable = [
        'exam_schedule_foil_id',
        'number_of_student',
        'absent_student',
        'foil_packet_date',
        'evaluator',
        'evaluator_recept_date',
        'evaluator_expected_submition_date',
        'evaluator_submition_date',
        'evaluator_reback_date',
        'evaluator_reback_reason',
        'evaluation_status',
        'scrutinizer',
        'scrutinizer_recept_date',
        'scrutinizer_expected_submition_date',
        'scrutinizer_submition_date',
        'scrutinizer_reback_date',
        'scrutinizer_reback_reason',
        'scrutinizer_status',
        'head_examiner',
        'head_examiner_recept_date',
        'head_examiner_expected_submition_date',
        'head_examiner_submition_date',
        'head_examiner_reback_date',
        'head_examiner_reback_reason',
        'head_examiner_status',
        'is_active',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
    ];
}
