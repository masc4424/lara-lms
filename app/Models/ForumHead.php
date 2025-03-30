<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ForumHead extends Model
{
    protected $table = 'adm_tran_forum_head';
    protected $primaryKey = 'forum_head_id';
    protected $fillable = ['forum_post_id', 'client_id', 'program_id', 'course_id', 'term_id', 'academic_group_id', 'academic_struct_id', 'section_id',  'publish_on', 'expires_on', 'is_active', 'created_by', 'updated_by', 'university_program_id']; 
}


