<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;

class RoutineCategory extends Model
{
  protected $table = 'adm_mst_routine_categories';
  protected $primaryKey = 'category_id';
  protected $fillable = [ 'client_id', 'name', 'is_active' ];

  public static function insertRoutineCategoryByErpId($insert_data) 
  {
    RoutineCategory::insert($insert_data);
  }
  
  public static function updateRoutineCategoryByErpId($update_data,$update_by) 
  {
    RoutineCategory::where([
        'client_id' => $update_by['client_id'],
        'erp_id' => $update_by['erp_id']
      ])->update(
      [
        'name'        => $update_data['name'],
        'updated_by'  => $update_data['updated_by']
      ]
    );
  }

}
