<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumPostComment extends Model
{
    protected $table = 'adm_forum_post_comment';
    protected $primaryKey = 'forum_post_comment_id';

    protected $fillable = [
        'forum_post_id',
        'comment',
        'parent_forum_post_comment',
        'number_like',
        'number_dis_like',
        'created_by',
        'client_id',
        'is_active',
        'updated_by'
    ];

    
}
