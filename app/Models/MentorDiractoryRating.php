<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MentorDiractoryRating extends Model
{
  protected $table = 'adm_tran_mentor_diractory_rating';
  protected $primaryKey = 'mentor_diractory_rating_id';

  protected $fillable = [
        'mentor_diractory_id',
        'reason_esc',
        'number_of_rating',
        'student_id',
        'client_id',
        'is_active',
        'start_date',
        'end_date',
        'erp_id',
        'created_by',
        'updated_by',
    ];


}