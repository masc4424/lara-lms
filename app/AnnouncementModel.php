<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AnnouncementModel extends Model
{
    protected $table = 'adm_tran_announcements';
    protected $primaryKey = 'announcements_id';
    protected $fillable = ['client_id', 'program_id', 'course_id', 'term_id', 'academic_group_id', 'academic_struct_id', 'section_id', 'name', 'description', 'announcement_file', 'publish_on', 'expires_on', 'is_active', 'created_by', 'updated_by', 'university_program_id']; 
}


