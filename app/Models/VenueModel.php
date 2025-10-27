<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class VenueModel extends Model
{

	//use HasTranslations;

	protected $table = 'adm_tran_venue';
	protected $primaryKey = 'venue_id';

	protected $fillable = [
        'parent_venue_id',
        'account_struct_id',
        'venue_type_id',
        'code',
        'code_numeric',
        'name',
        'is_default_venue',
        'is_exam_venue',
        'total_capacity',
        'actual_capacity',
        'contact_person',
        'phone',
        'altenative_phone',
        'email',
        'alternative_email',
        'camera_id',
        'rfid_id',
        'country',
        'state_id',
        'city',
        'district_id',
        'address_1',
        'address_2',
        'pincode',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'updated_by',
    ];

	public static function updateVenueByErpId($update_data,$update_by) 
  {
    VenueModel::where([
      'client_id' => $update_by['client_id'],
      'erp_id' => $update_by['erp_id']
    ])->update(
    [
      'name'            		=> $update_data['name'],
			'account_struct_id'   => $update_data['account_struct_id'],
			'code'            		=> $update_data['code'],
			'code_numeric'        => $update_data['code_numeric'],
			'total_capacity'      => $update_data['total_capacity'],
			'actual_capacity'     => $update_data['actual_capacity'],
			'contact_person'      => $update_data['contact_person'],
			'phone'            		=> $update_data['phone'],
			'email'            		=> $update_data['email'],
			'alternative_email'   => $update_data['alternative_email'],
			'altenative_phone'    => $update_data['altenative_phone'],
			'camera_id'           => $update_data['camera_id'],
			'rfid_id'             => $update_data['rfid_id'],
			'country'            	=> $update_data['country'],
			'state_id'            => $update_data['state_id'],
			'city'            		=> $update_data['city'],
			'address_1'           => $update_data['address_1'],
			'pincode'            	=> $update_data['pincode'],
      'updated_by'      		=> $update_data['updated_by']
    ]
    );
  }

  public static function insertVenueByErpId($insert_data) 
  {
    VenueModel::insert($insert_data);
  }

  public static function getVenueIdByErpId($erp_id,$client_id)
  {
    if(!empty($erp_id)) {
      if(VenueModel::where('client_id',$client_id)->where('erp_id',$erp_id)->exists()) {
        return VenueModel::where('client_id',$client_id)->where('erp_id',$erp_id)->first('venue_id')->venue_id;
      }
    }
    return NULL;
  }
}