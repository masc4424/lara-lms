<?php

namespace App;
use DB;

use Illuminate\Database\Eloquent\Model;

class AcademicStructureUserRoleModel extends Model
{
    protected $table = 'adm_trn_academic_structure_user_role';

    protected $primaryKey = 'academic_structure_user_role_id';

    protected $fillable = [
        'academic_group_id','academic_struct_id', 'user_id', 'role_id', 'client_id', 'status'
    ];
    
}
