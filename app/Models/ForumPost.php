<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class ForumPost extends Model
{
    protected $table = 'adm_forum_post';
    protected $primaryKey = 'forum_post_id';

    protected $fillable = [
        'name',
        'description',
        'img',
        'slug',
        'created_by',
        'client_id',
        'is_active',
        'updated_by',
        'total_like',
        'total_dislike',
        'total_command'
    ];
}

