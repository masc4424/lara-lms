<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumCommentPin extends Model
{
    protected $table = 'adm_forum_pin_details';
    protected $primaryKey = 'forum_pin_details_id';

    protected $fillable = [
        'forum_post_comment_id',
        'forum_post_id',
        'created_by',
        'client_id',
        'is_active',
        'updated_by'
    ];

}
