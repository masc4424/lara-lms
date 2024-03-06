<?php

namespace App;

use Auth;
use DB;


use Illuminate\Database\Eloquent\Model;

class CategoryModel extends Model
{
	protected $table = 'adm_mst_category';
	protected $primaryKey = 'category_id';
	protected $fillable = ['category_name', 'category_code', 'is_active']; 
}


