<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;


use DB;

class CategoryCalenderActivity extends Model
{


	protected $table = 'adm_mst_category_calender_activity';
  protected $primaryKey = 'category_calender_activity_id	';

  protected $fillable = [
        'name',
        'code',
        'client_id',
        'description',
        'is_active',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
        'erp_id'
    ];

}
	