<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;
use Validator;
use Hash;

use App\User;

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

}