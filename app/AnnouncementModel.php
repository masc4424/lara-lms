<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AnnouncementModel extends Model
{
    protected $table = 'adm_tran_announcements';
    protected $primaryKey = 'announcements_id';
    protected $fillable = [
        'client_id',
        'erp_id',
        'program_id',
        'term_id',
        'university_program_id',
        'academic_group_id',
        'academic_struct_id',
        'course_id',
        'section_id',
        'name',
        'description',
        'announcement_file',
        'publish_on',
        'expires_on',
        'created_by',
        'is_active',
        'updated_by',
    ];
}


