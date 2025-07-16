<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class PoModel extends Model
{
  protected $table = 'adm_mst_po';

  protected $primaryKey = 'po_id';

  protected $fillable = [
  'po_id','name','client_id','description','is_pso','is_active','created_by','created_at','updated_by','updated_at','po_order'
  ];

  public static function updatePOByErpId($update_data,$update_by) 
  {
    PoModel::where([
      'client_id' => $update_by['client_id'],
      'erp_id' => $update_by['erp_id']
    ])->update(
    [
      'description'     => $update_data['description'],
      'degree_type_id'  => $update_data['degree_type_id'],
      'updated_by'      => $update_data['updated_by']
    ]
    );
  }

  public static function insertPOByErpId($insert_data) 
  {
    PoModel::insert($insert_data);
  }
    
    
}
