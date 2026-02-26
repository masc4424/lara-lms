<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MentorDiractoryRatingModel extends Model
{
    protected $table = 'adm_tran_mentor_diractory_rating';
    protected $primaryKey = 'mentor_diractory_rating_id';

    public $timestamps = true;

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


