<?php

namespace App;

use Auth;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Passport\HasApiTokens;
use Illuminate\Support\Str;
use Modules\Wallet\Models\Wallet;
use Modules\Wallet\Models\Affiliate;
use Spatie\Translatable\HasTranslations;
use App\Mail\WelcomeOnboard;
use App\Setting;
use Carbon\Carbon;
use DB;
use Hash;
use GuzzleHttp;
use Laravel\Passport\Client;
use Illuminate\Support\Facades\Log;
use App\Helpers\ImageHelper;
use App\AcademicStructModel;
use App\CommonModel;



class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable, HasApiTokens,HasTranslations,HasRoles;

    
    public $translatable = ['title', 'short_detail', 'requirement'];

    protected $table = 'users';
    protected $appends = ['short_name'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'identification_number','fname', 'mname', 'email','full_name', 'personal_email','password', 'lname','full_name', 'dob', 'doa', 'mobile', 'address', 'city_id',
        'state_id', 'country_id', 'gender_id', 'pin_code', 'status', 'verified', 'role', 'married_status','user_img', 
        'detail', 'braintree_id', 'fb_url', 'twitter_url', 'youtube_url', 'linkedin_url', 'email_verified_at', 'code', 
        'google_id', 'facebook_id', 'amazon_id', 'gitlab_id', 'linkedin_id', 'twitter_id', 'jwt_token', 'zoom_email', 
        'referred_by', 'affiliate_id', 'google2fa_secret', 'google2fa_enable','client_id','user_type','user_type_mobile','raddress',
        'rcountry_id','rstate_id','rcity_id','rpin_code','username','last_login_auth_struct','last_login_role','academic_group_id','academic_struct_id','availability','id','suppot_user_type', 'employee_id', 'my_cto', 'father_email', 'mother_email', 'father_mobile', 'mother_mobile', 'signature_img'
    ];

    

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */

    protected $guard_name = "web";

    protected $hidden = [
        'password', 'remember_token', 'google2fa_secret',
    ];

    public function getFullNameAttribute() // notice that the attribute name is in CamelCase.
    {
        $fullname = $this->fname;
        if($this->mname) {
            $fullname .= ' '.$this->mname; 
        }
        $fullname .= ' '.$this->lname;
        return $fullname;
    }
    
    public function getShortNameAttribute() // notice that the attribute name is in CamelCase.
    {
        $shortname = substr($this->fname, 0, 1);
        return strtoupper($shortname)    ;
    }

    public static function createReferCode()
    {
        
        $seed = str_split('abcdefghijklmnopqrstuvwxyz'
            . 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'
            . '0123456789!$&'); 
        shuffle($seed); 
        $rand = '';
        $affiliate = Affiliate::first();
        $ref_id = $affiliate->ref_length;
        foreach (array_rand($seed , $ref_id) as $k) {
            $rand .= $seed[$k];
        }
        return Str::upper($rand);
    }

    public static function getAllotedPapers($user_id)
    {
        $result = User::join('adm_tran_assign_exam_teacher as aet','aet.teacher_id','users.id')
                    ->join('adm_tran_assign_exam_teacher_student as aets','aets.assign_exam_teacher__id','aet.assign_exam_teacher_id')
                    ->where('users.id',$user_id)->count();
        return $result;            
    }

    public static function getCompletePapers($user_id)
    {
        $result = User::join('adm_tran_assign_exam_teacher as aet','aet.teacher_id','users.id')
            ->join('adm_tran_assign_exam_teacher_student as aets','aets.assign_exam_teacher__id','aet.assign_exam_teacher_id')
            ->where('users.id',$user_id)
            ->where('aets.paper_checking_status','c')
            ->count();
        return $result;

    }
    public static function getNotCompletePapers($user_id)
    {
        $result = User::join('adm_tran_assign_exam_teacher as aet','aet.teacher_id','users.id')
            ->join('adm_tran_assign_exam_teacher_student as aets','aets.assign_exam_teacher__id','aet.assign_exam_teacher_id')
            ->where('users.id',$user_id)
            ->where('aets.paper_checking_status','!=','c')
            ->count();
        return $result;

    }

    public static function getStudent($client_id,$parentChildAccount=[])
    {


        $result = User::join('model_has_roles as mhr','mhr.model_id','users.id')
                        ->join('roles as r',function($join){
                            $join->on('r.id','mhr.role_id')
                            ->where('student_specific','y');
                        })
                        ->join('adm_trn_academic_structure_user_role as asur',function($join){
                        $join->on('asur.user_id','users.id')
                        ->on('r.id','asur.role_id');
                        })

                        ->join('adm_tran_program_student as ps',function($join){
                        $join->on('ps.user_id','users.id')
                        ->where('ps.is_active','y');
                        })
                        ->join('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')

                        ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                       
                        ->where('users.client_id',$client_id)
                        ->where('users.is_deleted','n');
                        if(!empty($parentChildAccount))
                        {
                          $result = $result->whereIn('up.academic_struct_id',$parentChildAccount);
                        }

                        $result = $result->select('users.*')
                        ->selectRaw("GROUP_CONCAT(if(r.system_create='y',r.name,cr.role_name) SEPARATOR ',') as role_name")
                        ->groupBy('users.id')
                        ->get();

        //dd(count($result));
                     
        return $result;

    }

    public static function getTeacher($client_id,$parentChildAccount=[])
    {
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $result = User::join('model_has_roles as mhr','mhr.model_id','users.id')
                      ->join('roles as r',function($join){
                        $join->on('r.id','mhr.role_id')
                        ->where('is_teacher_spacific','y');
                    })
                      ->join('adm_trn_academic_structure_user_role as asur',function($join){
                        $join->on('asur.user_id','users.id')
                        ->on('r.id','asur.role_id');
                    })

                      ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                      ->where('users.is_deleted','n')
                      ->where('users.status', 1) 
                      ->where('users.verified', 1) 
                      ->where('users.client_id', Auth::User()->client_id);

                        if(!empty($parentChildAccount))
                        {
                          $result = $result->whereIn('asur.academic_struct_id',$parentChildAccount);
                        } 

                      $result= $result->select('users.*')
                      //->selectRaw("r.name as role_name")
                      ->groupBy('users.id')
                        ->selectRaw("GROUP_CONCAT(if(r.system_create='y',r.name,cr.role_name) SEPARATOR ',') as role_name")
                      ->get();
        return $result;
    }

    public static function getEmployee($client_id,$parentChildAccount=[])
    {
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $result = User::join('model_has_roles as mhr','mhr.model_id','users.id')
                      ->join('roles as r',function($join){
                        $join->on('r.id','mhr.role_id')
                        ->where('student_specific','!=','y');
                    })
                      ->join('adm_trn_academic_structure_user_role as asur',function($join){
                        $join->on('asur.user_id','users.id')
                        ->on('r.id','asur.role_id');
                    })

                      ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                      
                      ->where('users.is_deleted','n')
                      ->where('users.client_id', Auth::User()->client_id)
                      ->where('users.id', '!=', Auth::User()->id);

                        if(!empty($parentChildAccount))
                        {
                          $result = $result->whereIn('asur.academic_struct_id',$parentChildAccount);
                        } 

                      $result= $result->select('users.*')
                      //->selectRaw("r.name as role_name")
                      ->groupBy('users.id')
                        ->selectRaw("GROUP_CONCAT(if(r.system_create='y',r.name,cr.role_name) SEPARATOR ',') as role_name")
                      ->get();
        return $result;
    }

    public static function getCTO($client_id,$parentChildAccount=[])
    {
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $result = User::join('model_has_roles as mhr','mhr.model_id','users.id')
                    ->join('roles as r', function($join){
                        $join->on('r.id','mhr.role_id')
                            ->where('student_specific','!=','y');
                    })
                    ->join('adm_trn_academic_structure_user_role as asur', function($join){
                        $join->on('asur.user_id','users.id')
                            ->on('r.id','asur.role_id');
                    })
                    ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
                    ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                    ->where('users.is_deleted','n')
                    ->where('users.client_id', Auth::User()->client_id)
                    ->whereIn('users.user_type',['op','t'])
                    ->where('users.status', 1) // Only active CTOs
                    ->where(function($con){
                        $con->where('users.suppot_user_type','<>','c')
                            ->orWhereNull('users.suppot_user_type');
                    })
                    // Filter to show only users who are CTOs for the logged-in user
                    ->where('users.my_cto', Auth::User()->id);

                      // if(!empty($parentChildAccount))
                      // {
                      //   $result = $result->whereIn('asur.academic_struct_id',$parentChildAccount);
                      // } 

                    $result= $result->select('users.*')
                    //->selectRaw("r.name as role_name")
                    ->groupBy('users.id')
                      ->selectRaw("GROUP_CONCAT(if(r.system_create='y',r.name,cr.role_name) SEPARATOR ',') as role_name")
                    ->get();
      return $result;
    }

    public static function getUser($client_id)
    {
        $result = User::join('model_has_roles as mhr','mhr.model_id','users.id')
        //->join('adm_trn_employee_details as ed','ed.user_id','users.id')
            ->join('roles as r',function($join){
                    $join->on('r.id','mhr.role_id')
                    ->where('is_teacher_spacific','!=','y')
                    ->where('student_specific','!=','y');
                })
            ->join('adm_trn_academic_structure_user_role as asur',function($join){
                    $join->on('asur.user_id','users.id')
                    ->on('r.id','asur.role_id');
                })
            ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
            ->where('users.is_deleted','n')
            ->where('users.client_id',$client_id)
            ->where('users.user_type','!=','c')
            ->where('users.suppot_user_type','!=','c')
            ->where('users.status', 1) 
            ->where('users.verified', 1) 
            ->groupBy('users.id')
            ->select('users.*')
            ->selectRaw("GROUP_CONCAT(if(r.system_create='y',r.name,cr.role_name) SEPARATOR ',') as role_name")
            ->get();

            //dd($result);
        return $result;

    }

    public static function getStaff($client_id)
    {
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $users = User::join('model_has_roles as mhr','mhr.model_id','users.id')
        ->join('roles as r',function($join){
        $join->on('r.id','mhr.role_id')
        ->where('is_teacher_spacific','!=','y')
        ->where('student_specific','!=','y');
        })
        ->join('adm_trn_academic_structure_user_role as asur',function($join){
        $join->on('asur.user_id','users.id')
        ->on('r.id','asur.role_id');
        })

            ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
            ->where('users.is_deleted','n')
            ->where('users.client_id',$client_id)
            ->where('users.user_type','!=','c')
            ->where(function($con){
            $con->where('users.suppot_user_type','<>','c')
                ->orWhereNull('users.suppot_user_type');
        });
            
        if(Auth::User()->last_login_auth_struct && Auth::User()->user_type != 'c') {
          $users = $users->where('asur.academic_struct_id',Auth::User()->last_login_auth_struct);
        } 

        // commented As discussed with Satya
      // if(!empty($parentChildAccount)){
      //   $users = $users->whereIn('asur.academic_struct_id',$parentChildAccount);
      // }
      
      $users =$users->groupBy('users.id')->get();
      return $users;
    }

    public static function getClientUser($client_id)
    {
        $result = User::join('roles','roles.name','users.client_id')->where('roles.name',$client_id)->select('users.*')->first();
        return $result;
    }

    public static function sendSingleOnboardEmail($mail_data)
    {
      if(checkMailConfiguration('single_user_onboarding_mail') == 'y') {
        try{
          $user = User::where('email', $mail_data['email'])->where('is_deleted', 'n')->first();
          $client = DB::table('adm_mst_client')->where('client_id', Auth::User()->client_id)->first();
          // Create a password reset token for the user
          $token = Password::broker()->createToken($user); 
          $resetUrl = URL::temporarySignedRoute(
            'account.activation',
            Carbon::now()->addMinutes(config('auth.passwords.users.activation_expire')),
            ['token' => $token, 'email' => $user->email]
          );
          $mail_data['client_name'] = $client->name;
          $mail_data['resetUrl'] = $resetUrl;
          $mail_data['action'] = 'single';
          $mail_status = Mail::to($mail_data['email'])->send(new WelcomeOnboard($mail_data));
          User::where('email',$mail_data['email'])->update(['has_onboarding_mail_sent' => 'y']);
          return 1;
        }
        catch(\Swift_TransportException $e){
          return 2;
        }
      }
      return 1;
    }

    public static function sendBulkOnboardEmail($mail_users, $user_type='staff')
    {
      if(checkMailConfiguration('bulk_user_onboarding_mail') == 'y') {
        try{
          $client = DB::table('adm_mst_client')->where('client_id', Auth::User()->client_id)->first();
          if($user_type=='teacher') $fname = 'Instructor';
          elseif($user_type=='student') $fname = 'Learner';
          else $fname = 'Admin';
          $mail_data = [
            'fname' => $fname,
            'user_type' => $user_type,
            'client_name'=> $client->name,
            'action' => 'bulk'
          ];
          $mail_status = Mail::bcc($mail_users)->send(new WelcomeOnboard($mail_data));
          User::whereIn('email',$mail_users)->update(['has_onboarding_mail_sent' => 'y']);
          return 1;
        }
        catch(\Swift_TransportException $e){
          return 2;
        }
      }
      return 3;
    }

    public static function sendBulkOnboardEmailByCron($mail_users, $user_type='staff')
    {
      //if(checkMailConfiguration('bulk_user_onboarding_mail') == 'y') {
        try{
          //$client = DB::table('adm_mst_client')->where('client_id', Auth::User()->client_id)->first();
          if($user_type=='teacher') $fname = 'Instructor';
          elseif($user_type=='student') $fname = 'Learner';
          else $fname = 'Admin';
          $mail_data = [
            'fname' => $fname,
            'user_type' => $user_type,
          //  'client_name'=> $client->name,
            'client_name'=> 'Adamas University',
            'action' => 'bulk'
          ];
          $mail_status = Mail::bcc($mail_users)->send(new WelcomeOnboard($mail_data));
          User::whereIn('email',$mail_users)->update(['has_onboarding_mail_sent' => 'y']);
          return 1;
        }
        catch(\Swift_TransportException $e){
          return 2;
        }
     // }
     // return 3;
    }

    public function country()
    {
      return $this->belongsTo('App\Allcountry','country_id', 'id');
    }

    public function state()
    {
      return $this->belongsTo('App\Allstate','state_id','id');
    }   

    public function city()
    {
        return $this->belongsTo('App\Allcity','city_id','id');
    }                                                                                               
    public function courses()
    {
        return $this->hasMany('App\Course','user_id');

    }     
    public function answer()
    {
        return $this->hasMany('App\Question','user_id');
    }   

    public function announsment()
    {
        return $this->hasMany('App\Announcement','user_id');
    }  

    public function review()
    {
        return $this->hasMany('App\ReviewRating','user_id');
    } 

    public function reportreview()
    {
        return $this->hasMany('App\ReportReview','user_id');
    }  

    public function viewprocess()
    {
        return $this->hasMany('App\ViewProcess','user_id');
    }   

    public function wishlist()
    {
        return $this->hasMany('App\Wishlist','user_id');
    }  

    public function blogs()
    {
        return $this->hasMany('App\Blog','user_id');
    }

    public function relatedcourse()
    {
        return $this->hasMany('App\RelatedCourse','user_id');
    }

    public function courseclass()
    {
        return $this->hasMany('App\CourseClass','user_id');
    } 

    public function orders()
    {
        return $this->hasMany('App\Order','user_id');
    } 

    public function pending()
    {
        return $this->hasMany('App\PendingPayout','user_id');
    }
    
    public function liveclass()
    {
        return $this->hasMany('App\LiveCourse','user_id');
    } 

    public function completed()
    {
        return $this->hasMany('App\CompletedPayout','user_id');
    }  

    public function bundle()
    {
        return $this->hasMany('App\BundleCourse','user_id');
    } 

    public function plans()
    {
        return $this->hasMany('App\PlanSubscribe','user_id');
    }

    public function routeNotificationForOneSignal()
    {
        return ['include_external_user_ids' => [$this->id.""]];
    }


    public function wallet()
    {
        return $this->hasOne(Wallet::class, 'user_id', 'id');
    }

    
    public static function syncUser($user_id, $lmsClientId=NULL)
    {
      if(empty($lmsClientId)) {
        $lmsClientId = Auth::user()->client_id;
      }

      $lmsClient = DB::table('adm_mst_client')->where('client_id', $lmsClientId)->first();

      if (!$lmsClient || empty($lmsClient->parent_domain)) {
          return false;
      }

      $central_domain = $lmsClient->parent_domain;
      
      $client = new GuzzleHttp\Client();

      $auth_client = Client::where('lms_client_id', $lmsClientId)->where('type', 'r')->where('reciever', 'central')->where('app_type', 'rest_api')->first();

      if (!$auth_client || empty($auth_client->reciver_secret)) {
        return false;
      } 
      try {
        $user = DB::table('users')->whereId($user_id)->first();

        $response = $client->post($central_domain . '/api/arivoo-app/syncUserDataToCentralDomain', [
          'headers' => [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'x-api-key' => $auth_client->reciver_secret,
            'receiver-code' => CENTRAL_DOMAIN_CODE
          ],
          'json' => [
            [
              'fname' => $user->fname,
              'mname' => $user->mname,
              'lname' => $user->lname,
              'full_name' => $user->full_name,
              'dob' => $user->dob,
              'email' => $user->email,
              'password' => $user->password,
              'mobile' => $user->mobile,
              'user_type' => $user->user_type,
              'academic_struct_id' => $user->academic_struct_id,
              'gender_id' => $user->gender_id,
              'status' => 0,
              'verified' => 0,
              'availability' => $user->availability,
              'identification_number' => $user->identification_number,
              'employee_id' => $user->employee_id,
              'erp_id' => $user->id
            ]
          ],
        ]);

        $response = json_decode((string) $response->getBody(), true);
        
        if(isset($response['status']) && $response['status']=='200') {
          if(count($response['processed'])>0) return true;
        }

        return false;

      } catch (Exception $e) {
        return false;
      }
      
    }

    public static function syncBulkUser($user_type='s', $lmsClientId=NULL)
    {
      $processed = [];
      $errors = [];
      
      if(empty($lmsClientId)) {
        $lmsClientId = Auth::user()->client_id;
      }
      $lmsClient = DB::table('adm_mst_client')->where('client_id', $lmsClientId)->first();
      if (!$lmsClient || empty($lmsClient->parent_domain)) {
        return ['status'=> 'error', 'message' => 'No Central domain found'];
      }

      $central_domain = $lmsClient->parent_domain;

      $client = new GuzzleHttp\Client();

      $auth_client = Client::where('lms_client_id', $lmsClientId)->where('type', 'r')->where('reciever', 'central')->where('app_type', 'rest_api')->first();

      if (!$auth_client || empty($auth_client->reciver_secret)) {
        return ['status'=> 'failure', 'message' => 'Central domain authendication error'];
      }
      $max_sync_users_onetime = checkMailConfiguration('max_sync_users_onetime');
      
      $users = DB::table('users')->where('client_id',$lmsClientId)->where('user_type', $user_type)->where('sync_to_parent', 'n')->limit($max_sync_users_onetime)->get();

      $data = [];

      foreach($users as $user)
      {
        $data[] = [
          'fname' => $user->fname,
          'mname' => $user->mname,
          'lname' => $user->lname,
          'full_name' => $user->full_name,
          'dob' => $user->dob,
          'email' => $user->email,
          'password' => $user->password,
          'mobile' => $user->mobile,
          'user_type' => $user->user_type,
          'academic_struct_id' => $user->academic_struct_id,
          'gender_id' => $user->gender_id,
          'status' => 0,
          'verified' => 0,
          'availability' => $user->availability,
          'identification_number' => $user->identification_number,
          'employee_id' => $user->employee_id,
          'erp_id' => $user->id
        ];
      }

      $response = $client->post($central_domain . '/api/arivoo-app/syncUserDataToCentralDomain', [
        'headers' => [
          'Accept' => 'application/json',
          'Content-Type' => 'application/json',
          'x-api-key' => $auth_client->reciver_secret,
          'receiver-code' => CENTRAL_DOMAIN_CODE
        ],
        'json' => $data,
      ]);

      $response = json_decode((string) $response->getBody(), true);

      return $response;
    }

    public static function compareWebcamImageWithProfileImage($base64WebCamImage)
    {
      $result = '0';
      if(Auth::User())
      {
        $proc_compare_data = [
          'user_id' => Auth::User()->id,
          'source_img' => $base64WebCamImage,
          'target_img' => NULL
        ];
        $insertLogId =  DB::table('proc_tran_compare')->insertGetId($proc_compare_data);
        if(Auth::User()->user_img) {
          if($base64WebCamImage && ImageHelper::isBase64Image($base64WebCamImage))
          {
            $base64ProfileImage = ImageHelper::getBase64Image(Auth::User()->user_img,'profile_img');
            DB::table('proc_tran_compare')->where('proc_tran_compare_id',$insertLogId)->update(['target_img'=>$base64ProfileImage]);
            if($base64ProfileImage && ImageHelper::isBase64Image($base64ProfileImage))
            {
              try {
                $client = new GuzzleHttp\Client();
                $response = $client->post('https://proctorcheck.adamastech.org/comparefaces', [
                  'body' => json_encode(['source_image' => $base64WebCamImage, 'target_image' => $base64ProfileImage]),
                  // Optional: Set headers if required
                  'headers' => [
                    'Content-Type' => 'application/json',
                  ],
                ]);
                $responseJson = json_decode($response->getBody()->getContents(),true);
                if($responseJson && $responseJson['match'] == 'true') {
                  $result = '1';
                }
              } catch (\Exception $e) {
                $result = '0';
              }
            }
          } 
        }
        // Save
        // $imageData = base64_decode($imageData);
        // $fileName = 'login_' . rand() . '_' . now()->format('Ymd_His') . '.png';
        // $folder = public_path('webcam_logins');
        // if (!File::exists($folder)) {
        //     File::makeDirectory($folder, 0755, true);
        // }
        // File::put($folder . '/' . $fileName, $imageData);
      }
      return $result;
    }

    public static function compareWebcamImageWithProfileImage2($base64WebCamImage)
    {
        $result = '0';
        $errorMessage = null;
        
        if(Auth::User())
        {
            $proc_compare_data = [
                'user_id' => Auth::User()->id,
                'source_img' => $base64WebCamImage,
                'target_img' => NULL
            ];
            $insertLogId = DB::table('proc_tran_compare')->insertGetId($proc_compare_data);
            
            if(Auth::User()->user_img) {
                if($base64WebCamImage && ImageHelper::isBase64Image($base64WebCamImage))
                {
                    $base64ProfileImage = ImageHelper::getBase64Image(Auth::User()->user_img,'profile_img');
                    DB::table('proc_tran_compare')->where('proc_tran_compare_id',$insertLogId)->update(['target_img'=>$base64ProfileImage]);
                    
                    if($base64ProfileImage && ImageHelper::isBase64Image($base64ProfileImage))
                    {
                        try {
                            $client = new GuzzleHttp\Client();
                            $response = $client->post('https://proctorcheck.adamastech.org/comparefaces', [
                                'body' => json_encode(['source_image' => $base64WebCamImage, 'target_image' => $base64ProfileImage]),
                                'headers' => [
                                    'Content-Type' => 'application/json',
                                ],
                            ]);
                            $responseJson = json_decode($response->getBody()->getContents(),true);
                            
                            if($responseJson) {
                                // Check for specific error conditions
                                if(isset($responseJson['error'])) {
                                    $errorLower = strtolower($responseJson['error']);
                                    if (strpos($errorLower, 'multiple') !== false || 
                                        strpos($errorLower, 'more than one') !== false ||
                                        strpos($errorLower, 'several') !== false) {
                                        $errorMessage = 'Multiple people detected in the image. Please ensure only you are visible in the camera.';
                                    } elseif (strpos($errorLower, 'no face') !== false || 
                                            strpos($errorLower, 'face not found') !== false) {
                                        $errorMessage = 'No face detected in the image. Please ensure your face is clearly visible.';
                                    } else {
                                        $errorMessage = $responseJson['error'];
                                    }
                                } elseif (isset($responseJson['face_count']) && $responseJson['face_count'] > 1) {
                                    $errorMessage = 'Multiple people detected in the image. Please ensure only you are visible in the camera.';
                                } elseif (isset($responseJson['match']) && $responseJson['match'] == 'true') {
                                    $result = '1';
                                } elseif (isset($responseJson['match']) && $responseJson['match'] == 'false') {
                                    $errorMessage = 'Your profile image does not match with your current image!';
                                } else {
                                    $errorMessage = 'Face comparison service returned unexpected response.';
                                }
                            } else {
                                $errorMessage = 'Face comparison service returned empty response.';
                            }
                        } catch (\Exception $e) {
                            $errorMessage = 'Face comparison service error: ' . $e->getMessage();
                        }
                    } else {
                        $errorMessage = 'Profile image could not be processed. Please update your profile image.';
                    }
                } else {
                    $errorMessage = 'Webcam image is invalid or corrupted. Please try again.';
                }
            } else {
                $errorMessage = 'No profile image found. Please upload a profile image first.';
            }
        } else {
            $errorMessage = 'User not authenticated.';
        }
        
        return [
            'result' => $result,
            'error' => $errorMessage
        ];
    }

    public function getProfileImageUrlAttribute()
    {
        if ($this->user_img && \App\Helpers\ImageHelper::file_exists_check('profile_img/' . $this->user_img)) {
            return AWS_PATH_SHOW . '/profile_img/' . $this->user_img;
        }
        return \Avatar::create($this->short_name)->toBase64();
    }

    public static function getStudentByIdentification($identification_number, $client_id)
    {
      $student = User::where('users.user_type', 's')
          ->where('users.client_id', $client_id)
          ->where('users.identification_number', $identification_number)
          ->select('users.id')
          ->first();

      return $student ? $student->id : null;
    }


    public static function getReportUserCount($city_id=null,$state_id=null,$country_id=null,$term_id=null)
    {


        
        if($city_id==null && $state_id==null && $country_id==null)
        {
            $countryStruct = AcademicStructModel::where('client_id', Auth::user()->client_id)
                ->where('academic_type_id', 9)
                ->orderBy('name','asc')
                ->first();
            if ($countryStruct) {
                // dd("in if");
                $country_id = $countryStruct->academic_struct_id;
            } else {
                // dd("in else");
                $country_id = null;
            }
        }
     
        
        if($city_id)
        {
          if($state_id==null)
          {
            $state_id = AcademicStructModel::where('academic_struct_id',$city_id)->first()->parent_academic_struct_id;
          } 
          
          if($country_id==null)
          {
            $country_id =AcademicStructModel::where('academic_struct_id',$state_id)->first()->parent_academic_struct_id;

          }
        }

        if($state_id)
        {
           
          if($country_id==null)
          {
            $country_id =AcademicStructModel::where('academic_struct_id',$state_id)->first()->parent_academic_struct_id;

          }
          if($city_id==null)
          {
            $city_id = AcademicStructModel::where('parent_academic_struct_id',$state_id)->orderBy('name','asc')->first()->academic_struct_id;
          }
        }

        if($country_id)
        {
        
          if($state_id==null)
          {
            $state_id = AcademicStructModel::where('parent_academic_struct_id',$country_id)->orderBy('name','asc')->first()->academic_struct_id;
          }
          if($city_id==null)
          {
            $city_id = AcademicStructModel::where('parent_academic_struct_id',$state_id)->orderBy('name','asc')->first()->academic_struct_id;
          }
        }

       

    /*country*/    

    $obj_1 = $country_list_sql =AcademicStructModel::where('client_id', Auth::user()->client_id)

    ->where('academic_type_id', 9);
   

    $country_list_sql = $country_list_sql->orderBy('name','asc')
    ->select([
    'academic_struct_id',
    'code',
    'name',
    'details',
    'academic_type_id',
    'parent_academic_struct_id'
    ]);
    
  
    $country_list = $country_list_sql->get();

    if($country_id)
    {
      $obj_1 = $obj_1->where('academic_struct_id',$country_id);  
    }
    $first_country = $obj_1->first();

    if (!$first_country) {
        return [
            'error' => true,
            'message' => 'No country found',
            'country' => ['info' => null, 'count' => []],
            'state' => [],
            'center_details' => []
        ];
    }


    $result = array();

    $child_accademic_structure_id = CommonModel::childAccountStructure($first_country->academic_struct_id);

    $child_accademic_structure_id = !empty($child_accademic_structure_id) ? $child_accademic_structure_id : [0=>-1];

    //dd($child_accademic_structure_id);
        $country_user_count = DB::select("
        SELECT

        r.id AS role_id,
        cr.role_name,
        t1.academic_struct_id,
        t1.user_id,
        COALESCE(t1.role_count_user, 0) AS number_role_user
        FROM
        roles AS r
        JOIN adm_trn_client_role AS cr
        ON
        cr.spatie_unique_name = r.name
        LEFT JOIN(


    SELECT
        asur.academic_struct_id,
        asur.user_id,
        asur.role_id,
        r.id,
        COUNT(DISTINCT asur.user_id) AS role_count_user
        /*COUNT(asur.academic_struct_id) AS role_count_user*/
    FROM
        roles AS r
    JOIN `adm_trn_academic_structure_user_role` AS asur
    ON
        r.id = asur.role_id
    JOIN adm_tran_academic_struct AS acs
    ON
        acs.academic_struct_id = asur.academic_struct_id
    JOIN users AS u
    ON
        u.id = asur.user_id AND u.suppot_user_type IS NULL
    JOIN adm_tran_program_student as ps on ps.user_id=u.id and ps.is_delete='n' and ps.is_active='y' ".($term_id ? "AND ps.term_id = ".$term_id : "")."    
    WHERE
        u.is_deleted = 'n' AND r.student_specific = 'y' AND asur.academic_struct_id IN(".implode(",",$child_accademic_structure_id)."

            )
        GROUP BY
        r.id

        UNION



        SELECT
            asur.academic_struct_id,
            asur.user_id,
            asur.role_id,
            r.id,
            COUNT(DISTINCT asur.user_id) AS role_count_user
            /*COUNT(asur.academic_struct_id) AS role_count_user*/
        FROM
            roles AS r
        JOIN `adm_trn_academic_structure_user_role` AS asur
        ON
            r.id = asur.role_id
        JOIN adm_tran_academic_struct AS acs
        ON
            acs.academic_struct_id = asur.academic_struct_id
        JOIN users AS u
        ON
            u.id = asur.user_id AND u.suppot_user_type IS NULL
        WHERE
            u.is_deleted = 'n' AND r.student_specific = 'n' AND u.status = 1 AND asur.academic_struct_id IN(".implode(",",$child_accademic_structure_id)."

            )
        GROUP BY
        r.id





        ) AS t1
        ON
        t1.id = r.id
        WHERE
        r.client_id = ".Auth::User()->client_id." order By number_role_user desc;

        ");

   
    $result['country']['count']=$country_user_count;
    $result['country']['info']=$first_country;

    /*state*/
    $state_list_sql =AcademicStructModel::where('client_id', Auth::user()->client_id)
    ->where('academic_type_id', 10)
    ->where('parent_academic_struct_id',$country_id);

   

    $state_list_sql = $state_list_sql->orderBy('name','asc')
    ->select([
    'academic_struct_id',
    'code',
    'name',
    'details',
    'academic_type_id',
    'parent_academic_struct_id'
    ]);
  
    $state_list = $state_list_sql->get();

    $state_user_count_array=array();


    foreach($state_list as $key=>$value)
    {
        //dd(CommonModel::childAccountStructure(6));

        /*Indivitual state user count*/


        $child_accademic_structure_id= CommonModel::childAccountStructure($value->academic_struct_id);

        $child_accademic_structure_id = !empty($child_accademic_structure_id) ? $child_accademic_structure_id : [0=>-1];


        //dd($child_accademic_structure_id);
        $state_user_count_array[$value->name]['count'] = DB::select("
        SELECT

        r.id AS role_id,
        cr.role_name,
        t1.academic_struct_id,
        t1.user_id,
        COALESCE(t1.role_count_user, 0) AS number_role_user,
        t3.num_student AS certificate_issue_count
        FROM
        roles AS r
        JOIN adm_trn_client_role AS cr
        ON
        cr.spatie_unique_name = r.name
        LEFT JOIN(


                SELECT
                asur.academic_struct_id,
                asur.user_id,
                asur.role_id,
                r.id,
                COUNT(DISTINCT asur.user_id) AS role_count_user
                /*COUNT(asur.academic_struct_id) AS role_count_user*/
                FROM
                roles AS r
                JOIN `adm_trn_academic_structure_user_role` AS asur
                ON
                r.id = asur.role_id
                JOIN adm_tran_academic_struct AS acs
                ON
                acs.academic_struct_id = asur.academic_struct_id
                JOIN users AS u
                ON
                u.id = asur.user_id AND u.suppot_user_type IS NULL
                JOIN adm_tran_program_student as ps on ps.user_id=u.id and ps.is_delete='n' and ps.is_active='y' ".($term_id ? "AND ps.term_id = ".$term_id : "")."    
                WHERE
                u.is_deleted = 'n' AND r.student_specific = 'y' AND asur.academic_struct_id IN(".implode(",",$child_accademic_structure_id)."

                )
                GROUP BY
                r.id

                UNION



                SELECT
                asur.academic_struct_id,
                asur.user_id,
                asur.role_id,
                r.id,
                COUNT(DISTINCT asur.user_id) AS role_count_user
                /*COUNT(asur.academic_struct_id) AS role_count_user*/
                FROM
                roles AS r
                JOIN `adm_trn_academic_structure_user_role` AS asur
                ON
                r.id = asur.role_id
                JOIN adm_tran_academic_struct AS acs
                ON
                acs.academic_struct_id = asur.academic_struct_id
                JOIN users AS u
                ON
                u.id = asur.user_id AND u.suppot_user_type IS NULL
                WHERE
                u.is_deleted = 'n' AND r.student_specific = 'n' AND u.status = 1 AND asur.academic_struct_id IN(".implode(",",$child_accademic_structure_id)."

            )
        GROUP BY
        r.id





        ) AS t1
        ON
        t1.id = r.id

        JOIN(

             SELECT
    COUNT(
        adm_mst_ind_student_certification.ind_student_certification_id
    ) AS num_student
FROM
    `adm_mst_ind_student_certification`
INNER JOIN `adm_tran_course_student` AS `cs`
ON
    `cs`.`course_student_id` = `adm_mst_ind_student_certification`.`course_student_id`
INNER JOIN `courses` AS `c`
ON
    `c`.`id` = `cs`.`course_id`
JOIN adm_trn_academic_structure_user_role AS asur
ON
    cs.user_id = asur.user_id
WHERE
    `c`.`term_id` = 1 AND `is_publish` = 'y' AND asur.academic_struct_id IN(
        ".implode(",",$child_accademic_structure_id)."
        )

            ) as t3 on 1=1
        WHERE
        r.client_id = ".Auth::User()->client_id." order By number_role_user desc;


        ");



        /*state waise contain performance*/

        $qur_states_summary_1 = DB::select("
            SELECT
                    t3.course_id,
                    t3.title,
                    t3.course_code,
                    SUM(t3.num_taken_class) AS total_taken_class,
                    SUM(
                    t3.section_wise_coursecomputaion
                    ) AS total_section_wise_coursecomputaion,
                    SUM(
                    t3.section_wise_coursecomputaion
                    ) / if(COUNT(t3.section_id)>0,COUNT(t3.section_id),100000) AS total_conducted_percentage,
                    SUM(t3.num_absent_student) AS total_num_absent_student,
                    SUM(t3.num_pransent_student) AS number_present_student,
                    SUM(t3.num_student) AS total_num_student,
                    SUM(t3.num_pransent_student) * 100 / IF(
                    SUM(t3.num_student) > 0,
                    SUM(t3.num_student),
                    1000000000
                    ) AS number_present_persentage,
                    0 as issue_certificate

                    FROM
                    (
                    SELECT
                    t1.course_id,
                    t1.title,
                    t1.course_code,
                    t1.section_id,
                    t2.routine_id,
                    t2.routine_header_id,
                    t2.section_id AS routine_section,
                    COUNT(DISTINCT sa.routine_id) AS num_taken_class,
                    IF(
                    COUNT(DISTINCT sa.routine_id) * 2.5 > 99,
                    100,
                    COUNT(DISTINCT sa.routine_id) * 2.5
                    ) AS section_wise_coursecomputaion,
                    COUNT(
                    IF(sa.attendence_type = '0', 1, NULL)
                    ) AS num_absent_student,
                    COUNT(
                    IF(sa.attendence_type = '1', 1, NULL)
                    ) AS num_pransent_student,
                    COUNT(sa.student_attendence_id) AS num_student
                    FROM
                    (
                    SELECT
                    c.id AS course_id,
                    c.title,
                    c.course_code,
                    cu.section_id
                    FROM
                    `courses` AS c
                    JOIN adm_trn_course_user AS cu
                    ON
                    c.id = cu.course_id
                    JOIN adm_mst_section AS s
                    ON
                    s.section_id = cu.section_id
                    JOIN `adm_tran_academic_struct` AS ast on s.academic_struct_id = ast.academic_struct_id
                    

                    ".($term_id ? "WHERE c.term_id = ".$term_id : "")."
                    and ast.academic_struct_id  IN(".implode(",",$child_accademic_structure_id).")
                    and ast.is_active ='y'
                    GROUP BY
                    c.id,
                    cu.section_id
                    ) AS t1
                    LEFT JOIN(
                    SELECT
                    r.routine_id,
                    r.course_id,
                    rhs.routine_header_id,
                    rhs.section_id
                    FROM
                    adm_tran_routine AS r
                    LEFT JOIN adm_tran_routine_header_section AS rhs
                    ON
                    rhs.routine_header_id = r.routine_header_id
                    ) AS t2
                    ON
                    t2.course_id = t1.course_id AND t2.section_id = t1.section_id
                    LEFT JOIN adm_tran_course_student AS cs
                    ON
                    cs.course_id = t2.course_id AND cs.section_id = t2.section_id
                    LEFT JOIN adm_trn_student_attendence AS sa
                    ON
                    sa.student_id = cs.user_id AND t2.routine_id = sa.routine_id
                    GROUP BY
                    t1.course_id,
                    t1.section_id
                    ) AS t3;
                    

            ");


        //dd($qur_states_summary_1[0]);

        $state_user_count_array[$value->name]['corse_performance'] = !empty($qur_states_summary_1) ? $qur_states_summary_1[0] : $defaultCoursePerformance = (object)[
    "id" => 1,
    "title" => "QNX RTOS",
    "number_present_persentage" => "0",
    "total_conducted_percentage" => "0",
    "issue_certificate" => 0,
];


            $city_list_sql =DB::table('adm_tran_academic_struct as acs')->join('adm_tran_academic_struct as acs_1','acs.parent_academic_struct_id','acs_1.academic_struct_id')
        ->join('adm_tran_academic_struct as acs_2','acs_1.parent_academic_struct_id','acs_2.academic_struct_id')

        ->where('acs.client_id', Auth::user()->client_id)


        ->where('acs.academic_type_id', 11)
        ->where('acs_1.academic_struct_id',$value->academic_struct_id);
       

        $city_list_sql = $city_list_sql->orderBy('acs.name','asc')
        ->select([
        'acs.academic_struct_id',
        'acs.code',
        'acs.name',
        'acs.details',
        'acs.academic_type_id',
        'acs.parent_academic_struct_id'
        ]);
      
        $state_user_count_array[$value->name]['city_list'] = $city_list_sql->get();
    }


      $result['state']=$state_user_count_array;


    /*city college details*/
    $result['center_details'] = DB::select("

            SELECT
            t2.center_name,
            t2.academic_struct_id,
            SUM(CASE WHEN t2.role_name = 'Program Manager' THEN t2.number_role_user ELSE 0 END) AS `pm`,
            SUM(CASE WHEN t2.role_name = 'Admin' THEN t2.number_role_user ELSE 0 END) AS `Admin`,
            SUM(CASE WHEN t2.role_name = 'Teacher' THEN t2.number_role_user ELSE 0 END) AS `Teacher`,
            SUM(CASE WHEN t2.role_name = 'Student' THEN t2.number_role_user ELSE 0 END) AS `Student`,
            SUM(institute_certificate_issued) as institute_certificate_issued
            FROM
            (

            SELECT
            t1.center_name,
            r.id AS role_id,
            cr.role_name,
            t1.academic_struct_id,
            t1.user_id,
            COALESCE(t1.role_count_user, 0) AS number_role_user,
            COALESCE(t1.institute_certificate_issued, 0) AS institute_certificate_issued
            FROM
            roles AS r
            JOIN adm_trn_client_role AS cr
            ON
            cr.spatie_unique_name = r.name

            LEFT JOIN ( 

                SELECT
                acs.name as center_name,
                asur.academic_struct_id,
                asur.user_id,
                asur.role_id,
                r.id,
                COUNT(DISTINCT asur.user_id) AS role_count_user,
                COUNT(DISTINCT isc.course_student_id) AS institute_certificate_issued 

                /*COUNT(asur.academic_struct_id) AS role_count_user*/
                FROM
                roles AS r
                JOIN `adm_trn_academic_structure_user_role` AS asur
                ON
                r.id = asur.role_id
                JOIN adm_tran_academic_struct AS acs
                ON
                acs.academic_struct_id = asur.academic_struct_id
                JOIN users AS u
                ON
                u.id = asur.user_id AND u.suppot_user_type IS NULL
                JOIN adm_tran_program_student as ps on ps.user_id=u.id and ps.is_delete='n' and ps.is_active='y' ".($term_id ? "AND ps.term_id = ".$term_id : "")."
                left JOIN adm_tran_course_student as cs on cs.user_id = asur.user_id 
                left JOIN adm_mst_ind_student_certification as isc on isc.course_student_id=cs.course_student_id and isc.is_publish='y'

                WHERE
                u.is_deleted = 'n' AND r.student_specific = 'y' AND acs.parent_academic_struct_id = ".$city_id." 
                GROUP BY acs.academic_struct_id,asur.role_id



                UNION



                SELECT
                acs.name as center_name,
                asur.academic_struct_id,
                asur.user_id,
                asur.role_id,
                r.id,
                COUNT(DISTINCT asur.user_id) AS role_count_user,
                0 AS institute_certificate_issued 
                /*COUNT(asur.academic_struct_id) AS role_count_user*/
                FROM
                roles AS r
                JOIN `adm_trn_academic_structure_user_role` AS asur
                ON
                r.id = asur.role_id
                JOIN adm_tran_academic_struct AS acs
                ON
                acs.academic_struct_id = asur.academic_struct_id
                JOIN users AS u
                ON
                u.id = asur.user_id AND u.suppot_user_type IS NULL
                WHERE
                u.is_deleted = 'n' AND r.student_specific = 'n' AND u.status = 1 AND acs.parent_academic_struct_id = ".$city_id."
                GROUP BY acs.academic_struct_id,asur.role_id




            ) AS t1
            ON
            t1.id = r.id
            WHERE
            r.client_id = ".Auth::User()->client_id." ORDER BY t1.academic_struct_id
            ) as t2
            GROUP BY
            t2.center_name,
            t2.academic_struct_id
            HAVING t2.center_name is not null
            ORDER BY
            t2.center_name;


            ");  


    return $result;  
    }
    public static function getCityWithInstituteCount($city_id)
    {
      $city_details =    [
                          'city_name' => 'Bangalore1',
                          'institute_count' => '11'
                        ];
      return (object)$city_details;
    }
    public static function getInstituteByCity()
    {
      $city_data = [                              
                      [
                        'institute_id' => 1,
                        'institute_name' => 'BNM',
                        'student_count' => 400,
                        'teacher_count'  => 100,
                        'pm_count' => 20,
                        'admin_count' => 4
                      ],
                      [
                        'institute_id' => 2,
                        'institute_name' => 'MS',
                        'student_count' => 500,
                        'teacher_count'  => 200,
                        'pm_count' => 30,
                        'admin_count' => 5
                      ]                                   
                  ];
      return $city_data;
    }

    public static function getIdByEnrolmentId($identification_number,$client_id)
    {
      if(!empty($identification_number)) {
        if(User::where('client_id',$client_id)->where('identification_number',$identification_number)->exists()) {
          return User::where('client_id',$client_id)->where('identification_number',$identification_number)->first('id')->id;
        }
      }
      return NULL;
    }


    public static function getInstituteUserCount($academic_struct_id)
    {
        return DB::select("
            SELECT
                r.id AS role_id,
                cr.role_name,
                COALESCE(t1.role_count_user, 0) AS number_role_user
            FROM
                roles AS r
            JOIN adm_trn_client_role AS cr
                ON cr.spatie_unique_name = r.name
            LEFT JOIN (
                -- Student users
                SELECT
                    asur.role_id,
                    r.id,
                    COUNT(DISTINCT asur.user_id) AS role_count_user
                FROM
                    roles AS r
                JOIN `adm_trn_academic_structure_user_role` AS asur
                    ON r.id = asur.role_id
                JOIN users AS u
                    ON u.id = asur.user_id AND u.suppot_user_type IS NULL
                JOIN adm_tran_program_student as ps 
                    ON ps.user_id = u.id AND ps.is_delete = 'n' AND ps.is_active = 'y'
                WHERE
                    asur.academic_struct_id = ?
                    AND u.is_deleted = 'n' 
                    AND r.student_specific = 'y'
                GROUP BY r.id

                UNION ALL

                -- Non-student users (teachers, admins, etc.)
                SELECT
                    asur.role_id,
                    r.id,
                    COUNT(DISTINCT asur.user_id) AS role_count_user
                FROM
                    roles AS r
                JOIN `adm_trn_academic_structure_user_role` AS asur
                    ON r.id = asur.role_id
                JOIN users AS u
                    ON u.id = asur.user_id AND u.suppot_user_type IS NULL
                WHERE
                    asur.academic_struct_id = ?
                    AND u.is_deleted = 'n' 
                    AND r.student_specific = 'n' 
                    AND u.status = 1
                GROUP BY r.id
            ) AS t1
                ON t1.id = r.id
            WHERE
                r.client_id = ?
            ORDER BY number_role_user DESC
        ", [$academic_struct_id, $academic_struct_id, Auth::user()->client_id]);
    }

}