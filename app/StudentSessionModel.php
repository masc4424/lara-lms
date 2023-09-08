<?php

namespace App;


use Auth;
use DB;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class StudentSessionModel extends Model
{
    protected $table = 'adm_trn_student_session';
    protected $primaryKey = 'student_session_id'; 

  

    

}
