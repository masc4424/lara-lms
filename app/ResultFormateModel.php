<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class ResultFormateModel extends Model
{

	//use HasTranslations;

	protected $table = 'adm_mst_result_formate_header';
	protected $primaryKey = 'result_formate_header_id';

	public static function updateGradingSchemeByErpId($update_data,$update_by) 
  {
    ResultFormateModel::where([
      'client_id' => $update_by['client_id'],
      'erp_id' => $update_by['erp_id']
    ])->update(
    [
      'name'        => $update_data['name'],
      'updated_by'  => $update_data['updated_by']
    ]
    );
  }

  public static function insertGradingSchemeByErpId($insert_data) 
  {
    ResultFormateModel::insert($insert_data);
  }
}