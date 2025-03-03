<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumPostFollowDetails extends Model
{
    protected $table = 'adm_forum_post_follow_details';
    protected $primaryKey = 'forum_post_follow_details_id';
    protected $fillable = [
        'forum_post_comment_id',
        'forum_post_id',
        'created_by',
        'is_follow',
        'is_unfollow',
        'client_id',
        'is_active',
        'updated_by'
    ];
}
