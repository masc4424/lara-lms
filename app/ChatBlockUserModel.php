<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class ChatBlockUserModel extends Model
{
    protected $table = 'adm_tran_chat_block_user';

    protected $primaryKey = 'chat_block_user_id';

    protected $fillable = [
		'chat_block_user_id','blocker_id','blocked_id','reason_for_block','client_id','created_by','created_at','updated_by','updated_at'
    ];


    
    
}
