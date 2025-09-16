<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MentorDiractoryMedicalDetails extends Model
{
  protected $table = 'adm_tran_mentor_diractory_medical_details';
  protected $primaryKey = 'mentor_diractory_medical_details_id';

  protected $fillable = [
    'mentor_diractory_id',
    'medical_incidant_desc',
    'incident_date',
    'student_id',
    'client_id',
    'is_active',
    'start_date',
    'end_date',
    'erp_id',
    'created_by',
    'updated_by'
];



}