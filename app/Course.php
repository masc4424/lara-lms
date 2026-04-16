<?php

namespace App;

use App\CommonModel;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use App\Traits\BelongsToClient;

use Auth;
use DB;

class Course extends Model
{
    use HasTranslations;
    use BelongsToClient;
    
    public $translatable = [];

    /**
     * Convert the model instance to an array.
     *
     * @return array
     */
    public function toArray()
    {
      $attributes = parent::toArray();
      
      foreach ($this->getTranslatableAttributes() as $name) {
          $attributes[$name] = $this->getTranslation($name, app()->getLocale());
      }
      
      return $attributes;
    }

    protected $table = 'courses';  
    protected $primaryKey = 'id';


    protected $fillable = [
     'mst_courses_id',
     'is_elective_course',
     'is_student_assign_semester_split',
     'course_type_id',
     'course_category_id',
     'award_id',
     'term_id',
     'program_id',
     'client_id',
     'erp_id',
     'academic_group_id',
     'academic_struct_id',
     'course_template_header_id',
     'subcategory_id',
     'childcategory_id',
     'language_id',
     'course_code',
     'title',
     'short_detail',
     'detail',
     'course_credits',
     'requirement',
     'price',
     'discount_price',
     'day',
     'video',
     'url',
     'featured',
     'slug',
     'status',
     'preview_image',
     'video_url',
     'preview_type',
     'type',
     'duration',
     'created_by',
     'updated_by',
     'duration_type',
     'l',
     'p',
     't',
     'instructor_revenue',
     'involvement_request',
     'refund_policy_id',
     'level_tags',
     'assignment_enable',
     'appointment_enable',
     'certificate_enable',
     'course_tags',
     'reject_txt',
     'is_active',
     'is_deleted',
     'contain_seperation',
   ];

    protected $casts = [
        'course_tags' => 'array'
    ];


    public Static function getClientCourse()
    {
        $client_id = Auth::User()->client_id;
        $user_id = Auth::User()->id;

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);


        $result = Course::join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
                ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                
                ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id');

                if(Auth::User()->user_type == 't'){
                    $result = $result->join('users as u','cu.user_id','u.id');
                    $result = $result->where('cu.user_id', $user_id);
                } else {
                    $result = $result->leftJoin('users as u','cu.user_id','u.id');
                }
                
                $result->where('courses.client_id', '=' , $client_id)
                ->where('adm_trn_term.is_active','y');

                

        if(!empty($parentChildAccount))
        {
          $result = $result->whereIn('up.academic_struct_id',$parentChildAccount);
        }
        $result = $result->groupBy('courses.id')
        ->select(
            'courses.*',
            DB::raw("CONCAT(courses.title, ' (', courses.course_code, ')') AS title")
        )
        ->get();

        return $result;

    }

    public Static function getClientCourseDashboard()
    {
        $client_id = Auth::User()->client_id;
        $user_id = Auth::User()->id;

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);


        $result = Course::join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
                ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                
                ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id');

                if(Auth::User()->user_type == 't'){
                    $result = $result->join('users as u','cu.user_id','u.id');
                    $result = $result->where('cu.user_id', $user_id);
                } else {
                    $result = $result->leftJoin('users as u','cu.user_id','u.id');
                }
                
                $result->where('courses.client_id', '=' , $client_id)
                ->where('courses.is_active','y')
                ->where('adm_trn_term.is_active','y');

                

        if(!empty($parentChildAccount))
        {
          $result = $result->whereIn('up.academic_struct_id',$parentChildAccount);
        }
        $result = $result->groupBy('courses.id')
        ->select(
            'courses.*',
            DB::raw("CONCAT(courses.title, ' (', courses.course_code, ')') AS title")
        )
        ->get();

        return $result;

    }


    
    public static function getClientCourseByProgramTermUser()
    {
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
       
        $course = Course::join('adm_trn_course_user as cs','cs.course_id','courses.id')
                ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                ->leftjoin('users as u','cs.user_id','u.id');

        if(!empty($parentChildAccount))
        {
        $course = $course->whereIn('up.academic_struct_id',$parentChildAccount);
        }         
        $course = $course->where('courses.client_id', Auth::User()->client_id)
        ->where('courses.is_active', 'y');
        
        if(Auth::User()->user_type == 't')
        {
        $course = $course->where('cs.user_id', Auth::User()->id);
        }


        $course = $course->select('courses.title','courses.id')->get();
        return $course;
    }



    public Static function getTeacherAssignCourse($user_id)
    {
        $result = Course::join('adm_tran_batch_allowed_courses as bac','bac.course_id','courses.id')
                ->join('adm_tran_batch_allowed_users as bau','bau.batch_id','bac.batch_id')
                ->join('users as u','u.id','bau.user_id')
                ->where('u.id',$user_id)

                ->groupBy('courses.id')
                ->select('courses.id','courses.title')
                ->get();
        return $result;        
    }



    public Static function getSelectOptionQBank($course_id=null)
    {
        $result =  Course::where('courses.is_active','y')
        ->join('adm_tran_question_tagging as tqt','tqt.courses_id','courses.id');
        if($course_id)
        {
          $result = $result->where('courses.id',$course_id);  
        }
        $result =$result->select('courses.id','courses.title')
        ->groupBy('courses.id')
        ->get();
        return $result;
    }

    public Static function getInfo($id=null)
    {

        $result =  Course::join('adm_trn_term as t','t.term_id','courses.term_id')->where('courses.is_active','y')->where('courses.client_id',Auth::User()->client_id)->where('t.is_active','y');

        if($id != null)
        {
          $result = $result->where('courses.id',$id);  
          $result = $result->select('courses.id as id','courses.title')->first(); 
        }
        else
        {
            $result = $result->get(); 
        
        }


        
        return $result;
    }

    public static function programTearmCourse($program_id = null,$term_id=null)
    {
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $sql = new Course();

        if(Auth::User()->user_type == 't')
        {
            $sql = $sql->join('adm_trn_course_user as cu',function($join){
                $join->on('cu.course_id','courses.id')
                ->where('cu.user_id',Auth::User()->id);
            });
        }


        $sql = $sql->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id');

        $sql = $sql->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','upc.university_program_course_id');


        $sql = $sql->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id');

        if(!empty($parentChildAccount))
        {
        $sql = $sql->whereIn('up.academic_struct_id',$parentChildAccount);
        }  
        if($program_id)
        {
            $sql = $sql->where('upcs.program_id',$program_id);

        }
        if($term_id)
        {
            $sql = $sql->where('courses.term_id',$term_id);
        }
        $sql = $sql->where('courses.client_id',Auth::User()->client_id);
        $sql = $sql->where('courses.is_active','y');

        $sql= $sql->pluck('courses.title','courses.id');
        $result = $sql->all();

        
        return $result;


    }

    public static function programTermMstCourse($program_id = null,$term_id=null)
    {
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $sql = new Course();

        if(Auth::User()->user_type == 't')
        {
            $sql = $sql->join('adm_trn_course_user as cu',function($join){
                $join->on('cu.course_id','courses.id')
                ->where('cu.user_id',Auth::User()->id);
            });
        }


        $sql = $sql->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id');

        $sql = $sql->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','upc.university_program_course_id');


        $sql = $sql->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id');

        $sql = $sql->join('adm_mst_courses as mc','mc.mst_courses_id','courses.mst_courses_id');

        if(!empty($parentChildAccount))
        {
        $sql = $sql->whereIn('up.academic_struct_id',$parentChildAccount);
        }  
        if($program_id)
        {
            $sql = $sql->where('upcs.program_id',$program_id);

        }
        if($term_id)
        {
            $sql = $sql->where('courses.term_id',$term_id);
        }
        $sql = $sql->where('courses.client_id',Auth::User()->client_id);
        $sql = $sql->where('courses.is_active','y');

        $sql= $sql->pluck('mc.course_name','mc.mst_courses_id');
        $result = $sql->all();

        
        return $result;


    }


    public static function randCourseStudent($course_id)
    {
        $sql_result = DB::select("

        SELECT user_id,max(read_contain) as max_read_contain FROM
        (
        SELECT
        cs.user_id,count(cs.user_id) as read_contain
        FROM
        `adm_tran_course_student` as cs
        LEFT JOIN adm_tran_course_student_performance as csp  on csp.`course_id` = cs.course_id and csp.`student_id` = cs.user_id
        WHERE
        cs.`course_id` = ".$course_id." GROUP BY cs.user_id) as t;

        ");

        return $sql_result[0]->user_id;
    }

    public static function getAssignedTeacherCourse(){
        $courses = Course::where('courses.client_id', '=' , Auth::User()->client_id)
                    ->Join('adm_trn_course_user as cu','cu.course_id','courses.id')
                    ->join('users as u','cu.user_id','u.id')
                    ->where('cu.user_id',Auth::User()->id);
                    
        $courses =  $courses->select(['courses.id', 'course_code', 'title', 'courses.is_active'])
                    ->selectRaw("'' as instructors")
                    ->groupBy('courses.id')
                    ->get();
        return $courses;
        
    }


    public static function getTeacherCourses(){
        return $result = Course::join('adm_trn_course_user as cs','cs.course_id','courses.id')
        ->where('courses.client_id', Auth::User()->client_id)
        ->where('cs.user_id', Auth::User()->id)
        ->groupBy('courses.id')
        ->get(['courses.id','courses.title','courses.course_code']);
    }


    public static function getCourseStudentsForTeacher(){
        $emails = DB::table('adm_tran_course_student AS cs')
            ->join('adm_trn_course_user AS cu', function($join) {
                $join->on('cs.course_id', '=', 'cu.course_id')
                    ->on('cs.section_id', '=', 'cu.section_id');
            })
            ->join('users AS u', 'cs.user_id', '=', 'u.id')
            ->join('adm_trn_term AS t', function($join) {
                $join->on('t.term_id', '=', 'cu.term_id')
                    ->where('t.is_active', '=', 'y');
            })
            ->where('cu.user_id', '=', 56)
            ->groupBy('u.email')
            ->pluck('u.email');


        return $emails;
    }
 
     


    public function chapter()
    {
    	return $this->hasMany('App\CourseChapter','course_id');
    }

    public function whatlearns()
    {
        return $this->hasMany('App\WhatLearn','course_id');
    }

    public function progress()
    {
        return $this->hasMany('App\CourseProgress','course_id');
    }

    public function include()
    {
        return $this->hasMany('App\CourseInclude','course_id');
    }

    public function related()
    {
        return $this->hasMany('App\RelatedCourse','course_id');
    }

    public function question()
    {
        return $this->hasMany('App\Question','course_id');
    }

    public function answer()
    {
        return $this->hasMany('App\Answer','course_id');
    }

    public function announsment()
    {
        return $this->hasMany('App\Announcement','course_id');
    }

    public function courseclass()
    {
        return $this->hasMany('App\CourseClass','course_id');
    }

    public function favourite()
    {
        return $this->hasMany('App\Favourite','course_id');
    }

    public function wishlist()
    {
        return $this->hasMany('App\Wishlist','course_id');
    }

    public function review()
    {
        return $this->hasMany('App\ReviewRating','course_id');
    }

    public function reportreview()
    {
        return $this->hasMany('App\ReportReview','course_id');
    }

    public function instructor()
    {
        return $this->hasMany('App\Question','instructor_id');
    }

    public function order()
    {
        return $this->hasMany('App\Order','course_id');
    }

    public function pending()
    {
        return $this->hasMany('App\PendingPayout','course_id');
    }

    public function category()
    {
        return $this->belongsTo('App\Categories','category_id','id');
    }

    public function language()
    {
        return $this->belongsTo('App\CourseLanguage','language_id','id');
    }
    
    public function user()
    {
        return $this->belongsTo('App\User','user_id','id');
    }

    public function policy()
    {
        return $this->belongsTo('App\RefundPolicy','refund_policy_id','id');
    }

    public function quiztopic()
    {
        return $this->hasMany('App\QuizTopic','course_id');
    }

    public function scopeSearch($query, $searchTerm)
    {
        return $query->where('title', 'like', '%' .$searchTerm. '%');
    }

    public static function getLibraryCourse($library_id)
    {
        return Course::join('adm_tran_library_course_subject as lcs','courses.id','lcs.courses_id')->where('lcs.library_id',$library_id)->groupBy('lcs.courses_id')->select('courses.*')->get();


    }


    public static function autoStudentCourseAssign($module = null, $params = array()){
        $status = false;
        $term_id = 0; $program_id = 0; $course_id = 0; $student_id = 0; $semester_id = 0; //(Sequence) //

        if($module == "student"){
            $student_id = $params['id'];
            $fetcterm = DB::table('adm_tran_program_student')->where(['user_id' => $student_id, 'is_active' => 'y'])->first('term_id');
            if($fetcterm){
                $term_id = $fetcterm->term_id;
                $result = DB::select('call AutoStudentCourseAssign('.$term_id.', '.$program_id.', '.$course_id.','.$student_id.','.$semester_id.')');
              $status = true;
            } 

        } 
        else if($module == "term"){
            $term_id = $params['id'];
            $result = DB::select('call AutoStudentCourseAssign('.$term_id.', '.$program_id.', '.$course_id.','.$student_id.','.$semester_id.')');
            $status = true;
        }
        else if($module == "program"){
            $fetchTerm = DB::table('adm_mst_university_program as up')
                        ->join('adm_mst_university_program_course as upc','upc.university_program_id','up.university_program_id')
                        ->join('courses as c','c.mst_courses_id','upc.mst_courses_id')
                        ->join('adm_trn_term as t','t.term_id','c.term_id')
                        ->where(['up.university_program_id' => $params['id'], 't.is_active' => 'y'])->first('t.term_id');
            if($fetchTerm){
                $term_id = $fetchTerm->term_id;
                $program_id = $params['id'];
                $result = DB::select('call AutoStudentCourseAssign('.$term_id.', '.$program_id.', '.$course_id.','.$student_id.','.$semester_id.')');
                $status = true;
            } 
        }

        else if($module == "program_term"){
            
            $term_id = $params['id2'];
            $program_id = $params['id'];
            $result = DB::select('call AutoStudentCourseAssign('.$term_id.', '.$program_id.', '.$course_id.','.$student_id.','.$semester_id.')');
            $status = true;
        }

        else if($module == "program_term_course"){  
            //dd($params);          
            $term_id = $params['id3'];
            $program_id = $params['id'];
            $course_id = $params['id2'];
            $result = DB::select('call AutoStudentCourseAssign('.$term_id.', '.$program_id.', '.$course_id.','.$student_id.','.$semester_id.')');
            $status = true;
        }

        else if($module == "program_term_semester"){ 
            $term_id = $params['id3'];
            $program_id = $params['id'];
            $semester_id = $params['id2'];
            $result = DB::select('call AutoStudentCourseAssign('.$term_id.', '.$program_id.', '.$course_id.','.$student_id.','.$semester_id.')');
            $status = true;
        }

        return $status;
    }

    public static function courseListForStudent($student_id = null){
        $courses = DB::table('adm_tran_course_student as course_students')
        ->join('users', 'course_students.user_id', '=', 'users.id')
        ->join('courses', 'course_students.course_id', '=', 'courses.id')
        ->join('adm_trn_term', 'adm_trn_term.term_id', '=', 'courses.term_id')
        ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'courses.mst_courses_id')
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
        ->join('adm_tran_program_student as ps', function($join) {
            $join->on('ps.user_id', '=', 'course_students.user_id')
                ->on('up.university_program_id', '=', 'ps.university_program_id')
                ->on('courses.term_id', '=', 'ps.term_id')
                ->where('ps.user_id', '=', Auth::User()->id);
        })->join(DB::raw("
            (
                SELECT 
                    cs.course_id 
                FROM adm_tran_course_student as cs 
                JOIN adm_tran_course_structure as stru on cs.course_id = stru.course_id 
                JOIN adm_tran_course_structure_content_session as scs on scs.course_structure_id = stru.course_structure_id and scs.is_active = 'y' 
                WHERE cs.user_id = ".Auth::User()->id."  
                GROUP BY cs.course_id
            ) as t2
        "), 't2.course_id', '=', 'courses.id')
        ->where('courses.is_active', '=', 'y')
        ->where('course_students.user_id', '=', Auth::User()->id)
        ->where('courses.client_id', '=', Auth::User()->client_id)
        ->select('courses.title','courses.course_code','courses.id')->get();
        return $courses;
    }


    public Static function getCourseByTermOrUniversityProgram($university_program_id = null,$term_id = null)
    {
        $client_id = Auth::User()->client_id;
        $user_id = Auth::User()->id;

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);


        $result = Course::join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
            ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
            
            ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
            ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
            ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id');
            if(Auth::User()->user_type == 't'){
                $result = $result->join('users as u','cu.user_id','u.id');
                $result = $result->where('cu.user_id', $user_id);
            } else {
                $result = $result->leftJoin('users as u','cu.user_id','u.id');
            }
            $result = $result->where('courses.client_id', '=' , Auth::User()->client_id);
            

            if($university_program_id){
                $result = $result->where('up.university_program_id',$university_program_id);
            }
            if($term_id){
                $result = $result->where('courses.term_id',$term_id);
            } else {
                $result = $result->where('adm_trn_term.is_active','y');
            }

            

            if(!empty($parentChildAccount))
            {
            $result = $result->whereIn('up.academic_struct_id',$parentChildAccount);
            }
            // $result = $result->groupBy('courses.id')->pluck('courses.title','courses.id')->all();


            $result = $result->selectRaw("
               courses.id,
                  CONCAT(
                      courses.title,
                      IF(courses.course_code IS NOT NULL AND courses.course_code != '',
                          CONCAT(' (', courses.course_code, ')'),
                          ''
                       )
                   ) as title
             ")
            ->groupBy('courses.id')
            ->pluck('title', 'id')
            ->all(); 

        return $result;

    }




}
