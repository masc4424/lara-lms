<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class FaqCategoryModel extends Model
{
    protected $table = 'adm_mst_faq_categories';

    protected $primaryKey = 'faq_categories_id';

    protected $fillable = [
		'faq_categories_id','name'
    ];
}
