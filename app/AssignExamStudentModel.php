<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class AssignExamStudentModel extends Model
{
	use HasTranslations;

	public $translatable = ['title', 'short_detail', 'detail', 'requirement','assign_exam_student_id']; 

	
    protected $table = 'adm_tran_assign_exam_student';
    protected $primaryKey = 'assign_exam_student_id';

    protected $fillable = [
        
    ];






}
