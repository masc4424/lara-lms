<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;
use App\RoleModel;
use DB;
use Validator;
use Hash;

use App\User;
use App\Models\Api\AiAttendanceModel;

class UserController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}

	public function updateProfileDetails(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'fname' => 'required',
				'lname' => 'required',
				'dob' => 'required',
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
				$user = User::whereId(Auth::user()->id)->first();
				$updateData = array(
					'fname' => $request->fname,
					'mname' => $request->mname,
					'lname' => $request->lname,
					'full_name' => trim($request->fname.($request->mname ? ' '.$request->mname : '').($request->lname ? ' '.$request->lname : '')),
					'dob' => date('Y-m-d',strtotime($request->dob))
				);
				if($user){
					$user->update($updateData);
					$user->save();
					return $this->sendResponse('','', 'array');
				}
			}
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 
	}

	public function updateProfileImage(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$user = User::whereId(Auth::user()->id)->first();
			if($request->file('profile_image')) {
				$file = $request->file('profile_image');
				// File extension
				$extension = $file->getClientOriginalExtension();
				// File Name
				$filename = time().'.'.$extension;
				// File upload location
				$location = AWS_PATH.'/profile_img/';
        //Sync with AI
        $response = AiAttendanceModel::syncProfileImageToAI(Auth::user()->id,$request->file('profile_image'));
				// Upload file
				$file->move($location,$filename);
				// Remove if file exist
				if(!empty($user->user_img)){
					if(file_exists(AWS_PATH.'/profile_img/'.$user->user_img)){
						unlink(AWS_PATH.'/profile_img/'.$user->user_img);
					}
				}
				//Update DB Data
				$updateData = array(
					'user_img' => $filename,
          'user_img_sync_with_ai' => (isset($response['success']) && $response['success']) ? 'y' : 'n',
					'updated_by' => Auth::user()->id
				);
				//Update Query
				if($user){
					$user->update($updateData);
					$user->save();
					return $this->sendResponse('','', 'array');
				}
			} else {
				if(!empty($user->user_img)){
					if(file_exists(AWS_PATH.'/profile_img/'.$user->user_img)){
						unlink(AWS_PATH.'/profile_img/'.$user->user_img);
					}
				}
				//Update DB Data
				$updateData = array(
					'user_img' => NULL,
					'updated_by' => Auth::user()->id
				);
				//Update Query
				if($user){
					$user->update($updateData);
					$user->save();
					return $this->sendResponse('','', 'array');
				}
			}
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 
	}

	public function changePassword(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'oldPassword' => 'required',
				'newPassword' => 'required|min:8',
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
				if(!(Hash::check($request->oldPassword, Auth::user()->password))) {
					return $this->sendError('Your current password does not match', 401);
				} else {
					$user = User::whereId(Auth::user()->id)->first();
					if($user){
						$user->update(['password' => Hash::make($request->newPassword)]);
						$user->save();
						return $this->sendResponse('','', 'array');
					}
				}
			}
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 
	}

	public function getRoleList(Request $request)
  	{
	  try {
	    $id = Auth::user()->id;
	    $user_type = Auth::user()->user_type;

	    $suppot_user_type = Auth::user()->suppot_user_type;

	    $client_id = Auth::user()->client_id;
    
	  	if($user_type == "c" || $suppot_user_type == "c"){
	     $sql = 'SELECT
	          t1.*,
	          `cr`.`role_name`,
	          roles.id as role_id,
	          `roles`.`name` AS `unique_role_name`
	      FROM
	          `roles`
	      JOIN `adm_trn_client_role` AS `cr`
	      ON
	          `cr`.`client_role_id` = `roles`.`client_role_id`
	          and cr.client_id = '.$client_id.'
	      JOIN
	      (
	      SELECT
	          as.academic_struct_id,
	          `as`.`name` AS `account_name`,
	          `at`.`type_name`,
	          as.academic_group_id
	          FROM
	      `adm_tran_academic_struct` AS `as`
	      
	      JOIN `adm_mst_academic_type` AS `at`
	      ON
	          `at`.`academic_type_id` = `as`.`academic_type_id` and as.client_id = '.$client_id.' ) as t1 on 1=1
	          ORDER BY `t1`.`type_name`';
	  	} else {
	    $sql = 'SELECT
	    `asur`.`academic_struct_id`,
	    `asur`.`academic_group_id`,
	    `asur`.`role_id`,
	    `asur`.`user_id`,
	    `cr`.`role_name`,
	    `as`.`name` AS `account_name`,
	    `at`.`type_name`,
	    `roles`.`name` AS `unique_role_name`
	    FROM
	        `adm_trn_academic_structure_user_role` AS `asur`
	    JOIN `roles` ON `roles`.`id` = `asur`.`role_id`
	    JOIN `adm_trn_client_role` AS `cr`
	    ON
	        `cr`.`client_role_id` = `roles`.`client_role_id`
	    JOIN `adm_tran_academic_struct` AS `as`
	    ON
	        `asur`.`academic_struct_id` = `as`.`academic_struct_id`
	    JOIN `adm_mst_academic_type` AS `at` ON `at`.`academic_type_id` = `as`.`academic_type_id`
	    where `asur`.`user_id` = '.$id;
	  }
          

		$result = DB::select($sql);
		  
		$nestedArray = [];

		foreach ($result as $item) {
		    $nestedArray[$item->academic_struct_id][] = [
	          'academic_group_id' => $item->academic_group_id,
	          'academic_struct_id' => $item->academic_struct_id,
	          'role_id' => $item->role_id,
	          'role_name' => $item->role_name,
	          'account_name' => $item->account_name,
	          'type_name' => $item->type_name,
	          'unique_role_name' => $item->unique_role_name
		    ];
		}     


	  	$i = 0;
	  	$data_set = array();
	  	foreach($nestedArray as $key => $account){

      	$j = 0; $checked = false; $roles_arr = array();
      	foreach($account as $role){
	      	if(($role['unique_role_name'] == Auth::user()->last_login_role_mobile) && $role['academic_struct_id'] == Auth::user()->last_login_auth_struct_mobile) {	        
	          	$checked = true;

	      	} else {
	          $checked = false;
	      	}

	      	$roles_arr[] = array(
		      	"role_id" => $role['role_id'],
		      	"academic_struct_id" => $account[$i]['academic_struct_id'],
		      	"academic_group_id" => $account[$i]['academic_group_id'],
	          "role_name" => $role['role_name'],
	          "is_selected" => $checked
	      	);
		    $j++;
        }


      	$data_set[] = array(
      		'account_name' => $account[$i]['account_name'].'('.$account[$i]['type_name'].')',
      		'roles' => $roles_arr
      	);
      	
    	}
	    return $this->sendResponse($data_set,'', 'object');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	  
	}


	public function submitRole(Request $request){
		$id = Auth::user()->id;
	    $user_type = Auth::user()->user_type;
	    $suppot_user_type = Auth::user()->suppot_user_type;
	    $client_id = Auth::user()->client_id;
      	DB::beginTransaction();
      	try {
        $user = User::where('id', $id)->first();
        $struct_id = $request->academic_struct_id;
        
        if($user_type == "c" && $struct_id == null && $request->role_id == null){
          $role_id = Auth::user()->role;
          $role_name = RoleModel::select('name')->where('id', $role_id)->first();

          $input = array(
            'last_login_auth_struct_mobile' => null,
            'last_login_role_mobile' => $role_name->name,
          );
        } else {        

          $role_id = $request->role_id;

          $role_name = RoleModel::select('name')->where('id', $role_id)->first();
          //dd($role_name);
          $input = array(
            'last_login_auth_struct_mobile' => $struct_id,
            'last_login_role_mobile' => $role_name ? $role_name->name : Auth::user()->client_id,
          );

          if($user_type == "c" || $suppot_user_type == "c")
          {
            $input['suppot_user_type']="c";
          }

          /*check role nature*/
          if(RoleModel::where('id',$request->role_id)->where('student_specific','y')->count())
          {
            $input['user_type'] = 's';
          }
          else if(RoleModel::where('id',$request->role_id)->where('is_teacher_spacific','y')->count())
          {
            $input['user_type'] = 't';
          }
          else
          {            
            $input['user_type'] = 'op';          
          
          }

        }
        
        $isUpdate = User::where('id', $id)->update($input);

        if($isUpdate)
        {
          DB::commit();       

          DB::select('call parent_to_child_account_structure_mobile('.Auth::User()->id.')');          

          return $this->sendResponse('','', 'array');
        }
        else
        {
          DB::rollback();
          return $this->sendError('Forbidden', 403);
        }
      }
      catch(Exception $e) {
        DB::rollback(); 
        return $this->sendError('Forbidden', 403);
      }
    
	}




}