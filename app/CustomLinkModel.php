<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;

class CustomLinkModel extends Model
{
  protected $table = 'adm_mst_custom_link';
  protected $primaryKey = 'custom_link_id';
  protected $fillable = [ 'display_text','custom_link','is_admin','is_teacher','is_student','set_color','client_id', 'name', 'is_active', 'created_by', 'updated_by' ];

  public static function updateCustomLinkByErpId($update_data,$update_by) 
  {
    CustomLinkModel::where([
      'client_id' => $update_by['client_id'],
      'erp_id' => $update_by['erp_id']
    ])->update(
    [
      'display_text'    => $update_data['display_text'],
      'custom_link'     => $update_data['custom_link'],
      'is_admin'        => $update_data['is_admin'],
      'is_teacher'      => $update_data['is_teacher'],
      'is_student'      => $update_data['is_student'],
      'set_color'       => $update_data['set_color'],
      'updated_by'      => $update_data['updated_by']
    ]
    );
  }

  public static function insertCustomLinkByErpId($insert_data) 
  {
    CustomLinkModel::insert($insert_data);
  }

}