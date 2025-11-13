<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamScheduleSlotModel extends Model
{
    protected $table = 'adm_tran_examination_schedule_slot';
    protected $primaryKey = 'examination_schedule_slot_id';

    protected $fillable = [
        'examination_schedule_details_id',
        'date',
        'start_time',
        'duration',
        'client_id',
        'is_active',
        'created_by',
        'updated_by',
        'is_deleted'
    ];
}
