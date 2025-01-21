<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\CommonModel;
use Auth;
use Carbon;

class AnnouncementUserModel extends Model
{
    protected $table = 'adm_trn_announcements_users';
}
