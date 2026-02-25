<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MentorChangeApplication extends Model
{
  protected $table = 'adm_tran_mentor_change_application';
  protected $primaryKey = 'change_application_id';

  protected $fillable = [
        'mentor_assign_id',
        'change_mentor_request',
        'change_mentor_reason',
        'rejection_reason',
        'created_by',
        'updated_by',
        'is_active',
    ];
}