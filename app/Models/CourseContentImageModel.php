<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseContentImageModel extends Model
{
    protected $table = 'adm_tran_course_content_images';
    protected $primaryKey = 'course_content_image_id';
    protected $fillable = [
        'course_content_id',
        'image_path',
        'ordering',
        'is_active',
        'created_by',
        'updated_by',
    ];
}