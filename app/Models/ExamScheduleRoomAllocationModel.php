<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class ExamScheduleRoomAllocationModel extends Model
{
  protected $table = 'adm_tran_exam_schedule_room_allocation';
  protected $primaryKey = 'exam_schedule_room_allocation_id';
  protected $fillable = [
    'examination_schedule_details_id',
    'venue_id',
    'from_roll_number',
    'total_students',
    'examiner_1',
    'examiner_2',
    'examiner_3',
    'examiner_4',
    'examiner_5',
    'client_id',
    'created_by',
    'updated_by',
  ];
}