<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class FaqModel extends Model
{
    protected $table = 'adm_tran_faq';

    protected $primaryKey = 'faq_id';

    protected $fillable = [
		'faq_id','question','answer','faq_categories_id','platforms_mobile','users_support_staff','users_support_teacher','users_support_students','platforms_website','platforms_mobile','client_id','created_by'
    ];

  public static function updateFaqByErpId($update_data,$update_by) 
  {
    FaqModel::where([
      'client_id' => $update_by['client_id'],
      'erp_id' => $update_by['erp_id']
    ])->update(
    [
      'question'                  => $update_data['question'],
      'answer'                    => $update_data['answer'],
      'faq_categories_id'         => $update_data['faq_categories_id'],
      'platforms_website'         => $update_data['platforms_website'],
      'platforms_mobile'          => $update_data['platforms_mobile'],
      'users_support_staff'       => $update_data['users_support_staff'],
      'users_support_teacher'     => $update_data['users_support_teacher'],
      'users_support_students'    => $update_data['users_support_students'],
      'updated_by'                => $update_data['updated_by']
    ]
    );
  }

  public static function insertFaqByErpId($insert_data) 
  {
    FaqModel::insert($insert_data);
  }
    
    
}
