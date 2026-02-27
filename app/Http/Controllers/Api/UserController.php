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
use App\Models\ActivityLog;
use App\Helpers\ImageHelper;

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
            $username = $request->query('username');

            if(!$username)
            {
                return $this->sendError('Username is required', 400);
            }

            $user = User::where('username', $username)->first();

            if(!$user)
            {
                return $this->sendError('User not found', 404);
            }

            $updateData = [];

            if($request->filled('fname'))    $updateData['fname']     = $request->fname;
            if($request->filled('mname'))    $updateData['mname']     = $request->mname;
            if($request->filled('lname'))    $updateData['lname']     = $request->lname;
            if($request->filled('email'))    $updateData['email']     = $request->email;
            if($request->filled('mobile'))   $updateData['mobile']    = $request->mobile;
            if($request->filled('dob'))      $updateData['dob']       = date('Y-m-d', strtotime($request->dob));
            if($request->filled('password')) $updateData['password']  = bcrypt($request->password);

            // Rebuild full_name only if any name part is being updated
            if($request->filled('fname') || $request->filled('mname') || $request->filled('lname'))
            {
                $fname = $request->filled('fname') ? $request->fname : $user->fname;
                $mname = $request->filled('mname') ? $request->mname : $user->mname;
                $lname = $request->filled('lname') ? $request->lname : $user->lname;

                $updateData['full_name'] = trim($fname . ($mname ? ' ' . $mname : '') . ($lname ? ' ' . $lname : ''));
            }

            if(empty($updateData))
            {
                return $this->sendError('No valid fields provided to update', 400);
            }

            $user->update($updateData);

            /*Activity Log Start*/
            $logInfo['referral_id'] = $user->id;
            $logInfo['ip']          = $request->has('ip') ? $request->ip : NULL;
            $logInfo['user_agent']  = $request->has('user_agent') ? $request->user_agent : NULL;
            ActivityLog::create_activity_logAPI('update', 'User', $logInfo);
            /*Activity Log End*/

            return $this->sendResponse('', '', 'array');
        }
        catch(Exception $e) {
            return $this->sendError('Forbidden', 403);
        }
    }

    public function createUserAPI(Request $request)
    {
        if(!$this->validateClient($this->client)) {
            return $this->sendError('Invalid Client ID or Secret', 401);
        }

        try {

            $validator = Validator::make($request->all(), [
                'fname'         => 'required',
                'lname'         => 'required',
                'email'         => 'required|email|unique:users',
                'username'      => 'required',
                'password'      => 'required',
                'client_id'     => 'required',
                'user_type'     => 'required|in:s,op,t',
                'dob'           => 'nullable|date',
                'signature_img' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            if ($request->user_type === 's') {
                $rules['identification_number'] = 'required|unique:users';
            } else {
                $rules['employee_id'] = 'required|unique:users';
            }

            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 403);
            }

            DB::beginTransaction();

            $client_id = $request->client_id;

            // Fetch defaults if not provided
            $university_program_id = $request->university_program_id
                ?? DB::table('adm_mst_university_program')
                    ->where('client_id', $client_id)
                    ->value('university_program_id');

            $term_id = $request->term_id
                ?? DB::table('adm_trn_term')
                    ->where('client_id', $client_id)
                    ->where('is_active', 'y')
                    ->whereDate('start_date', '<=', now())
                    ->whereDate('end_date', '>=', now())
                    ->orderBy('ordering_key', 'desc')
                    ->value('term_id');

            $section_id = $request->section_id
                ?? DB::table('adm_mst_section')
                    ->where('client_id', $client_id)
                    ->value('section_id');

            $academic_struct_id = $request->academic_struct_id
                ?? DB::table('adm_tran_academic_struct')
                    ->where('client_id', $client_id)
                    ->value('academic_struct_id');

            $program_id = $request->semester_id
                ?? DB::table('adm_mst_program')
                    ->where('client_id', $client_id)
                    ->value('program_id');

            // Fetch default student role
            $role = DB::table('roles')
                        ->where('client_id', $client_id)
                        ->where('is_dafult_student_role', 'y')
                        ->first();

            // Fetch academic_group_id
            $academic_group_id = DB::table('adm_tran_academic_struct')
                                    ->where('academic_struct_id', $academic_struct_id)
                                    ->value('academic_group_id');

            $signaturePath = null;

            if ($request->hasFile('signature_img')) {
                $file = $request->file('signature_img');
                $filename = time().'_'.$file->getClientOriginalName();
                $file->move(public_path('lms_media/signature_img'), $filename);
                $signaturePath = 'lms_media/signature_img/'.$filename;
            }

            $insertData = [
                'fname'                  => $request->fname,
                'mname'                  => $request->mname,
                'lname'                  => $request->lname,
                'full_name'              => trim($request->fname.($request->mname ? ' '.$request->mname : '').($request->lname ? ' '.$request->lname : '')),
                'dob'                    => $request->dob ?? null,
                'email'                  => $request->email,
                'username'               => $request->username,
                'password'               => Hash::make($request->password),
                'client_id'              => $client_id,
                'user_type'              => $request->user_type,
                'signature_img'          => $signaturePath,
                'academic_struct_id'     => $academic_struct_id,
                'last_login_auth_struct' => $academic_struct_id,
                'academic_group_id'      => $academic_group_id,
                'role'                   => $role->id ?? null,
                'last_login_role'        => $role->name ?? null,
                'status'                 => 1,
                'verified'               => 1,
                'braintree_id'           => 1,
                'created_at'             => now()
            ];

            if ($request->user_type === 's') {
                $insertData['identification_number'] = $request->identification_number;
            } else {
                $insertData['employee_id'] = $request->employee_id;
            }

            $user = User::create($insertData);

            if(!$user) {
                DB::rollback();
                return $this->sendError('User not created', 500);
            }

            // Insert model_has_roles
            DB::table('model_has_roles')->insert([
                'role_id'    => $role->id ?? null,
                'model_type' => 'App\\User',
                'model_id'   => $user->id
            ]);

            // Insert academic structure user role
            DB::table('adm_trn_academic_structure_user_role')->insert([
                'academic_group_id'  => $academic_group_id,
                'academic_struct_id' => $academic_struct_id,
                'user_id'            => $user->id,
                'role_id'            => $role->id ?? null,
                'client_id'          => $client_id,
                'created_by'         => $client_id,
                'created_at'         => now()
            ]);

            // If student
            if ($request->user_type === 's') {

                // Insert adm_student
                DB::table('adm_student')->insertOrIgnore([
                    'user_id'           => $user->id,
                    'system_generte_id' => $insertData['identification_number'],
                ]);

                // Insert program student enrollment
                if ($university_program_id && $term_id) {
                    DB::table('adm_tran_program_student')->insert([
                        'university_program_id' => $university_program_id,
                        'user_id'               => $user->id,
                        'term_id'               => $term_id,
                        'program_id'            => $program_id,
                        'section_id'            => $section_id,
                        'academic_struct_id'    => $academic_struct_id,
                        'client_id'             => $client_id,
                        'is_active'             => 'y',
                        'created_by'            => $client_id,
                        'created_at'            => now()
                    ]);
                }
            }

            $logInfo['referral_id'] = $user->id;
            $logInfo['ip']          = $request->ip();
            $logInfo['user_agent']  = $request->userAgent();
            ActivityLog::create_activity_logAPI('create', 'User', $logInfo);

            DB::commit();

            return $this->sendResponse([
                'user_id'               => $user->id,
                'full_name'             => $user->full_name,
                'email'                 => $user->email,
                'university_program_id' => $university_program_id,
                'term_id'               => $term_id,
                'section_id'            => $section_id,
                'academic_struct_id'    => $academic_struct_id,
                'program_id'            => $program_id,
            ], 'User created successfully');

        } catch (\Exception $e) {
            DB::rollback();
            return $this->sendError($e->getMessage(), 500);
        }
    }

    public function createBulkUserAPI(Request $request)
    {
        if (!$this->validateClient($this->client)) {
            return $this->sendError('Invalid Client ID or Secret', 401);
        }

        try {

            $validator = Validator::make($request->all(), [
                'users'                         => 'required|array|min:1',
                'users.*.fname'                 => 'required',
                'users.*.lname'                 => 'required',
                'users.*.email'                 => 'required|email|distinct|unique:users,email',
                'users.*.username'              => 'required|distinct',
                'users.*.password'              => 'required',
                'users.*.client_id'             => 'required',
                'users.*.user_type'             => 'required|in:s,op,t',
                'users.*.dob'                   => 'nullable|date',
                'users.*.identification_number' => 'required_if:users.*.user_type,s|nullable|unique:users,identification_number',
                'users.*.employee_id'           => 'required_if:users.*.user_type,op,t|nullable|unique:users,employee_id',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 422);
            }

            DB::beginTransaction();

            $createdUsers = [];

            foreach ($request->users as $userData) {

                $client_id = $userData['client_id'];

                // Fetch defaults if not provided
                $university_program_id = $userData['university_program_id']
                    ?? DB::table('adm_mst_university_program')
                        ->where('client_id', $client_id)
                        ->value('university_program_id');

                $term_id = $userData['term_id']
                    ?? DB::table('adm_trn_term')
                        ->where('client_id', $client_id)
                        ->where('is_active', 'y')
                        ->whereDate('start_date', '<=', now())
                        ->whereDate('end_date', '>=', now())
                        ->orderBy('ordering_key', 'desc')
                        ->value('term_id');

                $section_id = $userData['section_id']
                    ?? DB::table('adm_mst_section')
                        ->where('client_id', $client_id)
                        ->value('section_id');

                $academic_struct_id = $userData['academic_struct_id']
                    ?? DB::table('adm_tran_academic_struct')
                        ->where('client_id', $client_id)
                        ->value('academic_struct_id');

                $program_id = $userData['semester_id']
                    ?? DB::table('adm_mst_program')
                        ->where('client_id', $client_id)
                        ->value('program_id');

                // Fetch default student role
                $role = DB::table('roles')
                            ->where('client_id', $client_id)
                            ->where('is_dafult_student_role', 'y')
                            ->first();

                // Fetch academic_group_id
                $academic_group_id = DB::table('adm_tran_academic_struct')
                                        ->where('academic_struct_id', $academic_struct_id)
                                        ->value('academic_group_id');

                $insertData = [
                    'fname'                  => $userData['fname'],
                    'mname'                  => $userData['mname'] ?? null,
                    'lname'                  => $userData['lname'],
                    'full_name'              => trim(
                        $userData['fname'] .
                        (isset($userData['mname']) ? ' ' . $userData['mname'] : '') .
                        ' ' . $userData['lname']
                    ),
                    'dob'                    => $userData['dob'] ?? null,
                    'email'                  => $userData['email'],
                    'username'               => $userData['username'],
                    'password'               => Hash::make($userData['password']),
                    'client_id'              => $client_id,
                    'user_type'              => $userData['user_type'],
                    'academic_struct_id'     => $academic_struct_id,
                    'last_login_auth_struct' => $academic_struct_id,
                    'academic_group_id'      => $academic_group_id,
                    'role'                   => $role->id ?? null,
                    'last_login_role'        => $role->name ?? null,
                    'status'                 => 1,
                    'verified'               => 1,
                    'braintree_id'           => 1,
                    'created_at'             => now()
                ];

                if ($userData['user_type'] === 's') {
                    $insertData['identification_number'] = $userData['identification_number'];
                } else {
                    $insertData['employee_id'] = $userData['employee_id'];
                }

                $user = User::create($insertData);

                if (!$user) {
                    DB::rollback();
                    return $this->sendError('User creation failed', 500);
                }

                // Insert model_has_roles
                DB::table('model_has_roles')->insert([
                    'role_id'    => $role->id ?? null,
                    'model_type' => 'App\\User',
                    'model_id'   => $user->id
                ]);

                // Insert academic structure user role
                DB::table('adm_trn_academic_structure_user_role')->insert([
                    'academic_group_id'  => $academic_group_id,
                    'academic_struct_id' => $academic_struct_id,
                    'user_id'            => $user->id,
                    'role_id'            => $role->id ?? null,
                    'client_id'          => $client_id,
                    'created_by'         => $client_id,
                    'created_at'         => now()
                ]);

                // If student
                if ($userData['user_type'] === 's') {

                    // Insert adm_student
                    DB::table('adm_student')->insertOrIgnore([
                        'user_id'           => $user->id,
                        'system_generte_id' => $insertData['identification_number'],
                    ]);

                    // Insert program student enrollment
                    if ($university_program_id && $term_id) {
                        DB::table('adm_tran_program_student')->insert([
                            'university_program_id' => $university_program_id,
                            'user_id'               => $user->id,
                            'term_id'               => $term_id,
                            'program_id'            => $program_id,
                            'section_id'            => $section_id,
                            'academic_struct_id'    => $academic_struct_id,
                            'client_id'             => $client_id,
                            'is_active'             => 'y',
                            'created_by'            => $client_id,
                            'created_at'            => now()
                        ]);
                    }
                }

                $logInfo = [
                    'referral_id' => $user->id,
                    'ip'          => $request->ip(),
                    'user_agent'  => $request->userAgent()
                ];

                ActivityLog::create_activity_logAPI('create', 'User', $logInfo);

                $createdUsers[] = [
                    'user_id'               => $user->id,
                    'full_name'             => $user->full_name,
                    'email'                 => $user->email,
                    'user_type'             => $user->user_type,
                    'university_program_id' => $university_program_id,
                    'term_id'               => $term_id,
                    'section_id'            => $section_id,
                    'academic_struct_id'    => $academic_struct_id,
                    'program_id'            => $program_id,
                ];
            }

            DB::commit();

            return $this->sendResponse($createdUsers, 'Users created successfully');

        } catch (\Exception $e) {
            DB::rollback();
            return $this->sendError($e->getMessage(), 500);
        }
    }

    public function enrollStudentInCourse(Request $request)
    {
        if (!$this->validateClient($this->client)) {
            return $this->sendError('Invalid Client ID or Secret', 401);
        }

        try {

            $validator = Validator::make($request->all(), [
                'course_codes'   => 'required|array|min:1',
                'course_codes.*' => 'required|string',
                'username'       => 'required',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 422);
            }

            // Find student by username
            $student = DB::table('users')
                            ->where('username', $request->username)
                            ->where('user_type', 's')
                            ->first();

            if (!$student) {
                return $this->sendError('Student not found with given username', 404);
            }

            // Get section_id from student's program enrollment
            $programStudent = DB::table('adm_tran_program_student')
                                    ->where('user_id', $student->id)
                                    ->where('is_active', 'y')
                                    ->orderBy('program_student_id', 'desc')
                                    ->first();

            $section_id = $programStudent->section_id ?? null;

            DB::beginTransaction();

            $enrolled    = [];
            $skipped     = [];
            $notFound    = [];

            foreach ($request->course_codes as $course_code) {

                // Find course by course_code
                $course = DB::table('courses')
                                ->where('course_code', $course_code)
                                ->where('client_id', $student->client_id)
                                ->where('is_active', 'y')
                                ->first();

                if (!$course) {
                    $notFound[] = $course_code;
                    continue;
                }

                // Check if already enrolled
                $alreadyEnrolled = DB::table('adm_tran_course_student')
                                        ->where('course_id', $course->id)
                                        ->where('user_id', $student->id)
                                        ->exists();

                if ($alreadyEnrolled) {
                    $skipped[] = $course_code;
                    continue;
                }

                // Enroll student in course
                DB::table('adm_tran_course_student')->insert([
                    'course_id'  => $course->id,
                    'section_id' => $section_id,
                    'user_id'    => $student->id,
                    'term_id'    => $course->term_id,
                    'client_id'  => $student->client_id,
                    'created_by' => $student->client_id,
                    'created_at' => now(),
                ]);

                $enrolled[] = [
                    'course_code' => $course_code,
                    'course_id'   => $course->id,
                    'course_name' => $course->title,
                    'term_id'     => $course->term_id,
                    'section_id'  => $section_id,
                ];
            }

            $logInfo = [
                'referral_id' => $student->id,
                'ip'          => $request->ip(),
                'user_agent'  => $request->userAgent()
            ];

            ActivityLog::create_activity_logAPI('create', 'CourseEnrollment', $logInfo);

            DB::commit();

            return $this->sendResponse([
                'student_id'     => $student->id,
                'full_name'      => $student->full_name,
                'email'          => $student->email,
                'enrolled'       => $enrolled,
                'already_enrolled' => $skipped,
                'not_found'      => $notFound,
                'total_enrolled' => count($enrolled),
                'total_skipped'  => count($skipped),
                'total_not_found'=> count($notFound),
            ], 'Enrollment process completed');

        } catch (\Exception $e) {
            DB::rollback();
            return $this->sendError($e->getMessage(), 500);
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
        //Sync with AI
        if(Auth::user()->user_type == 's') {
          $identification_number = Auth::user()->identification_number ? Auth::user()->identification_number : Auth::user()->id;
        } else {
          $identification_number = Auth::user()->employee_id ? Auth::user()->employee_id : Auth::user()->id;
        }
        $response = AiAttendanceModel::syncProfileImageToAI($identification_number,$file);
        if($response['success'])
        {
          //Upload image
          $filename = ImageHelper::file_upload($file,'profile_img',$user->user_img);
          
          //Update DB Data
          $updateData = array(
            'user_img' => $filename,
            'user_img_sync_with_ai' => ($response['success']==1) ? 'y' : 'n',
            'updated_by' => Auth::user()->id
          );
          //Update Query
          if($user){
            $user->update($updateData);
            $user->save();
            /*Activity Log Start*/
            $logInfo['referral_id'] = Auth::user()->id;
            $logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
            $logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
            ActivityLog::create_activity_logAPI('update', 'User', $logInfo);
          /*Activity Log End*/
            return $this->sendResponse('','', 'array');
          }
        }
        else
        {
          return $this->sendError($response['msg'], 415);
        }
			} else {
				if(!empty($user->user_img)){
          ImageHelper::file_remove('profile_img',$user->user_img);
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
            // API call to sync user data to central domain start
            $syncSetting = DB::table('adm_client_settings_value')->where('client_id', Auth::user()->client_id)->where('sync_central_domain_enable', 'y')->first();
            if ($syncSetting) {
              $response = User::syncUser(Auth::user()->id);
              if ($response) {
                User::where('id', Auth::user()->id)->update(['sync_to_parent' => 'y','is_default_password_update' => 'y']);
              }
            }
            // API call to sync user data to central domain end 
						/*Activity Log Start*/
            $logInfo['referral_id'] = Auth::user()->id;
            $logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
            $logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
            ActivityLog::create_activity_logAPI('password_update', 'User', $logInfo);
						/*Activity Log End*/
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
	  try 
    {
	    $id = Auth::user()->id;
	    $user_type = Auth::user()->user_type;
	    $suppot_user_type = Auth::user()->suppot_user_type;
	    $client_id = Auth::user()->client_id;
	  	if($user_type == "c" || $suppot_user_type == "c")
      {
	      $sql = 'SELECT t1.*, `cr`.`role_name`, roles.id as role_id, `roles`.`name` AS `unique_role_name`
	      FROM `roles`
	      JOIN `adm_trn_client_role` AS `cr` ON `cr`.`client_role_id` = `roles`.`client_role_id` and cr.client_id = '.$client_id.'
	      JOIN
	      (
	        SELECT
	          as.academic_struct_id,
	          `as`.`name` AS `account_name`,
	          `at`.`type_name`,
	          as.academic_group_id
	        FROM `adm_tran_academic_struct` AS `as`
          JOIN `adm_mst_academic_type` AS `at` ON `at`.`academic_type_id` = `as`.`academic_type_id` and as.client_id = '.$client_id.' 
        ) as t1 on 1=1
	      ORDER BY `t1`.`type_name`';
	  	} 
      else 
      {
        $sql = 'SELECT
        `asur`.`academic_struct_id`,
        `asur`.`academic_group_id`,
        `asur`.`role_id`,
        `asur`.`user_id`,
        `cr`.`role_name`,
        `as`.`name` AS `account_name`,
        `at`.`type_name`,
        `roles`.`name` AS `unique_role_name`,
        CASE WHEN roles.student_specific = "y" THEN "s" 
            WHEN roles.is_teacher_spacific = "y" THEN "t"
            ELSE "op"
        END AS u_type
        FROM
            `adm_trn_academic_structure_user_role` AS `asur`
        JOIN `users` AS u ON u.id = asur.user_id
        JOIN `roles` ON `roles`.`id` = `asur`.`role_id`
        JOIN `adm_trn_client_role` AS `cr` ON `cr`.`client_role_id` = `roles`.`client_role_id`
        JOIN `adm_tran_academic_struct` AS `as` ON `asur`.`academic_struct_id` = `as`.`academic_struct_id`
        JOIN `adm_mst_academic_type` AS `at` ON `at`.`academic_type_id` = `as`.`academic_type_id`
        where `asur`.`user_id` = '.$id;
	    }
      $collection = collect(DB::select($sql));
      $grouped = $collection->groupBy('academic_struct_id')->map(function ($group) {
        // Prepare role list
        $roles = $group->map(function ($item) {
          $isSelected = $item->unique_role_name == Auth::user()->last_login_role_mobile && $item->academic_struct_id == Auth::user()->last_login_auth_struct_mobile;
          return [
            'role_id'            => (string) $item->role_id,
            'academic_struct_id' => (string) $item->academic_struct_id,
            'academic_group_id'  => $item->academic_group_id ? (string) $item->academic_group_id : null,
            'role_name'          => $item->role_name,
            'is_selected'        => $isSelected,
            'userType'           => USER_TYPE[$item->u_type] ?? null,
          ];
        });
        // Use the first record for account_name & type
        $first = $group->first();
        return [
          'account_name' => "{$first->account_name} ({$first->type_name})",
          'roles'        => $roles->values(),
        ];
      });
      // Convert to normal array (optional for API)
      $data_set = $grouped->values()->toArray();
      if(isset($data_set) && !empty($data_set)){
        $this->data['role_list'] = $data_set;
      } else {
        $this->data = null;
      }
      return $this->sendResponse($this->data,'', 'object');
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
        
        // Not required now //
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

        }
        
        $isUpdate = User::where('id', $id)->update($input);

        if($isUpdate)
        {
          DB::commit();       

          DB::select('call parent_to_child_account_structure_mobile('.Auth::User()->id.')');    
					
					/*Activity Log Start*/
					$logInfo['referral_id'] = Auth::user()->id;
					$logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
					$logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
					ActivityLog::create_activity_logAPI('update_role', 'User', $logInfo);
					/*Activity Log End*/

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

	public function matchFace(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'image_b64' => 'required',
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
				$response = User::compareWebcamImageWithProfileImage2($request->image_b64);
				if($response['result'] == 1) {
					return $this->sendResponse('','', 'object');
				} else {
					return $this->sendError($response['error'], 400);
				}
			}
		}
		catch(Exception $e) {
			DB::rollback(); 
			return $this->sendError('Forbidden', 403);
		}
	}




}