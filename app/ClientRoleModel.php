<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use App\RoleModel;
use Auth;

use DB;

class ClientRoleModel extends Model
{

	use HasTranslations;

	protected $table = 'adm_trn_client_role';
	protected $primaryKey = 'client_role_id';

	public $translatable = [''];


	protected $fillable = ['role_name','spatie_unique_name','client_id','is_active','created_by','updated_by'];


	public static function getPerInfo($role_id)
	{
		$result = RoleModel::leftJoin('adm_trn_client_role','roles.client_role_id','adm_trn_client_role.client_role_id')->where('roles.id',$role_id)->select('roles.*','adm_trn_client_role.client_role_id')
		->selectRaw("if (roles.system_create = 'y',roles.name,adm_trn_client_role.role_name) as role_name")
		->first();



		return $result;
	}


	public static function getCLientRole(){
		$result = RoleModel::leftJoin('adm_trn_client_role','roles.client_role_id','adm_trn_client_role.client_role_id')->where('roles.client_id',Auth::user()->client_id)->select('roles.*','adm_trn_client_role.client_role_id')
		->selectRaw("if (roles.system_create = 'y',roles.name,adm_trn_client_role.role_name) as role_name")
		->orderBy('roles.id', 'desc')
		->get();
		return $result;
	}





	





}