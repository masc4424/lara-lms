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

  public static function getFaqCategoryIdByErpId($erp_id,$client_id)
  {
    if(!empty($erp_id)) {
      return FaqCategoryModel::where('client_id',$client_id)->where('erp_id',$erp_id)->first('faq_categories_id')->faq_categories_id;
    }
    return NULL;
  }
}
