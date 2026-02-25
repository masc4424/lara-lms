<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumPostCommentLikeDetails extends Model
{
    protected $table = 'adm_forum_post_comment_like_details';
    protected $primaryKey = 'forum_post_comment_like_details_id';
    protected $fillable = [
        'forum_post_comment_id',
        'forum_post_id',
        'created_by',
        'is_like',
        'is_dislike',
        'client_id',
        'is_active',
        'updated_by'
    ];
}
