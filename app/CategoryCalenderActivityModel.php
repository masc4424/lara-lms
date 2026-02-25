<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;

class CategoryCalenderActivityModel extends Model
{
  protected $table = 'adm_mst_category_calender_activity';
  protected $primaryKey = 'category_calender_activity_id';
  protected $fillable = [ 'name', 'code', 'client_id', 'description', 'is_active', 'erp_id' ];


}
