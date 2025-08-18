<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;

class GroupModel extends Model
{
  protected $table = 'adm_mst_groups';
  protected $primaryKey = 'group_id';
  protected $fillable = [ 'client_id','erp_id','name', 'is_active', 'created_by', 'updated_by' ];


}