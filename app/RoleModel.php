<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class RoleModel extends Model
{

	//use HasTranslations;

	protected $table = 'roles';
	protected $primaryKey = 'id';

	//public $translatable = ['name'];

	protected $fillable = ['name', 'detail', 'guard_name', 'student_specific', 'is_teacher_spacific', 'client_role_id', 'client_id', 'created_by', 'updated_by','dependent_role_id','show_partial_data'];

	public static function getClientRole($client_id,$user_id=null,$student_spacific=null,$teacher_spacific=null, $teacher_and_staff_spe = null)
	{
		//$result = RoleModel::join('adm_trn_client_role as cr','cr.client_role_id','roles.client_role_id');
		
		
		// $result = $result->where(function($join) use($client_id){

		// 	$join->where('roles.client_id',$client_id)
		// 	->orWhere('system_create','1');
		// })
		// ->where('roles.system_create','n')
		// ->select('roles.*','cr.role_name as name')
		// ->get();



		$result =  RoleModel::leftJoin('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'roles.client_role_id');

		if($user_id)
		{

			$result = $result->leftJoin('model_has_roles as hr',function($join) use($user_id){
			$join->on('hr.role_id','roles.id')
			->where('hr.model_id',$user_id);

			});
			$result = $result->select('hr.role_id as role_id','roles.*');
		}
		else
		{
			$result = $result->selectRaw('"null" as role_id')->select('roles.*');
		}
		$result = $result->selectRaw("cr.role_name as name");

		if($student_spacific=='y')
		{
			$result = $result->where('roles.student_specific','y');
		}
		else if($teacher_spacific == 'y')
		{
			//$result = $result->where('roles.is_teacher_spacific','y');
			$result = $result->where('roles.student_specific','n');
		}
		else
		{
			if($teacher_and_staff_spe == 'y'){
				$result = $result->where('roles.student_specific','n');
			} else {
				$result = $result->where('roles.student_specific','n')->where('roles.is_teacher_spacific','n');
			}
			


		}
		

		$result = $result->where(function ($query) use ($client_id) {
		$query->where(function ($subQuery) use ($client_id) {
		$subQuery->where('roles.client_id', $client_id);
		
		})->orWhere(function ($subQuery) use ($client_id) {
		$subQuery->where('roles.system_create', 'n')
		->where('roles.client_id', $client_id);
		});
		})
		->where('roles.is_hidden', 'n')
		->where('roles.is_active', 'y')
		->where('roles.name','!=',$client_id)
		->get();

		return $result;
	}

	public static function getClientRoleAll($client_id,$user_id=null)
	{
		$result = RoleModel::leftJoin('adm_trn_client_role as cr','cr.client_role_id','roles.client_role_id');
		if($user_id)
		{

			$result = $result->leftJoin('model_has_roles as hr',function($join) use($user_id){
			$join->on('hr.role_id','roles.id')
			->where('hr.model_id',$user_id);

			});
			$result = $result->select('hr.role_id as role_id','roles.*','cr.role_name');
		}
		else
		{
			$result = $result->selectRaw('"null" as role_id')->select('roles.*','cr.role_name');

		}

		$result = $result->where(function($q) use($client_id){
			$q->where('roles.client_id',$client_id)
			 ->orWhereIn('roles.id',[3]);
		});
		
		
		//$result = $result->where('roles.client_id',$client_id)
			
		$result = $result->select('roles.*','cr.role_name')
			->selectRaw('if(roles.client_role_id is not null,cr.role_name,roles.name) as name')
			//->selectRaw('if(cr.client_role_id,cr.role_name,roles.name) as name')
			->get();

		return $result;
	}


	public static function deleteRole($role_id)
	{
		$sql = "delete t1.*,t2.*
		FROM roles AS t1 
		join adm_trn_client_role as t2 on t2.client_role_id  = t1.client_role_id
		
		WHERE t1.id  = ".$role_id;
		//dd($sql);
		$is_delete = DB::select($sql);

		return true;

	}

	public static function checkUserRoleOrAssign($param = array()){
		$result = DB::table('adm_trn_academic_structure_user_role as asur')->where(['user_id' => $param['user_id'], 'role_id' => $param['role_id'],'academic_struct_id' => $param['academic_struct_id']])->count();

		//dd($result);
		if($result < 1 ){
			$result = DB::table('adm_trn_academic_structure_user_role')->insertGetId(['user_id' => $param['user_id'], 'role_id' => $param['role_id'],'academic_struct_id' => $param['academic_struct_id']]);

			$result_role = DB::table('model_has_roles as mhr')->where(['role_id' =>$param['role_id'],'model_id' =>  $param['user_id']])->count();

			if($result_role < 1 ){
				$result_model_has_roles = DB::table('model_has_roles')->insertGetId(['role_id' =>$param['role_id'], 'model_type' =>'App\User' ,'model_id' =>  $param['user_id']]);
			}


			return true;
		}
		return false;
	}
	
	public static function getNonStudentRoles($client_id, $user_id = null)
	{
			$result = RoleModel::leftJoin('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'roles.client_role_id');

			if($user_id) {
					$result = $result->leftJoin('model_has_roles as hr', function($join) use($user_id) {
							$join->on('hr.role_id', 'roles.id')
									->where('hr.model_id', $user_id);
					});
					$result = $result->select('hr.role_id as role_id', 'roles.*');
			} else {
					$result = $result->selectRaw('"null" as role_id')->select('roles.*');
			}
			
			$result = $result->selectRaw("cr.role_name as name");

			// Exclude only student-specific roles
			$result = $result->where('roles.student_specific', 'n');

			$result = $result->where(function ($query) use ($client_id) {
					$query->where(function ($subQuery) use ($client_id) {
							$subQuery->where('roles.client_id', $client_id);
					})->orWhere(function ($subQuery) use ($client_id) {
							$subQuery->where('roles.system_create', 'n')
											->where('roles.client_id', $client_id);
					});
			})
			->where('roles.is_hidden', 'n')
			->where('roles.is_active', 'y')
			->where('roles.name', '!=', $client_id)
			->get();

			return $result;
	}



	





}