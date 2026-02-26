<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


class AcademicGroupModel extends Model
{
    protected $table = 'adm_tran_academic_group';
    protected $primaryKey = 'academic_group_id';
    protected $fillable = ['client_id', 'erp_id','name', 'description', 'is_active', 'created_by','updated_by'];
}
