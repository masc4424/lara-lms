<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;

class HoliDay extends Model
{
  protected $table = 'adm_mst_holy_day_type';
  protected $primaryKey = 'holy_type_id';
  protected $fillable = [ 'client_id', 'name', 'is_active' ];
  //protected $appends = ['expires_on'];

  public static function updateHoliDayTypeByErpId($update_data,$update_by) 
  {
    HoliDay::where([
      'client_id' => $update_by['client_id'],
      'erp_id' => $update_by['erp_id']
    ])->update(
    [
      'name'            => $update_data['name'],
      'updated_by'      => $update_data['updated_by']
    ]
    );
  }

  public static function insertHoliDayTypeByErpId($insert_data) 
  {
    HoliDay::insert($insert_data);
  }

  public static function getHolidayTypeByErpId($erp_id,$client_id)
  {
    if(!empty($erp_id)) {
      if(HoliDay::where('client_id',$client_id)->where('erp_id',$erp_id)->exists()) {
        return HoliDay::where('client_id',$client_id)->where('erp_id',$erp_id)->first('holy_type_id')->holy_type_id;
      }
    }
    return NULL;
  }

}