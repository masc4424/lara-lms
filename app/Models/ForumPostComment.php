<?php

namespace App\Models;

use DB;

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
        'updated_by',
        'audio_blob'
    ];

    public Static function getHierarchyOfForumComments($client_id, $forum_post_id)
    {
      $query = "WITH RECURSIVE hierarchy AS (
                        SELECT
                            forum_post_comment_id,
                            parent_forum_post_comment,
                            forum_post_comment_id AS root_forum_post_comment_id,
                            comment,
                            created_at,
                            created_by,
                            0 AS depth
                        FROM adm_forum_post_comment
                        WHERE client_id = ".$client_id." AND parent_forum_post_comment = 0 AND forum_post_id = ".$forum_post_id." AND is_active = 'y'
                        UNION ALL
                        SELECT
                            fps.forum_post_comment_id,
                            fps.parent_forum_post_comment,
                            h.root_forum_post_comment_id,
                            fps.comment,
                            fps.created_at,
                            fps.created_by,
                            h.depth + 1 AS depth
                        FROM adm_forum_post_comment AS fps
                        JOIN hierarchy AS h ON fps.parent_forum_post_comment = h.forum_post_comment_id
                        WHERE fps.client_id = ".$client_id." AND fps.forum_post_id = ".$forum_post_id." AND fps.is_active = 'y'
                    )
                    SELECT h.*, u.full_name, u.user_img
                    FROM hierarchy AS h
                    JOIN users AS u ON u.id = h.created_by
                    ORDER BY root_forum_post_comment_id, depth, created_at";
      return DB::select($query);
    }

    
}
