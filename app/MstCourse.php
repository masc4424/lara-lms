<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use Auth;
use App\CommonModel;
use App\AcademicStructModel;
use DB;

class MstCourse extends Model
{
    use HasTranslations;
    
    public $translatable = ['title', 'short_detail', 'detail', 'requirement', 'text'];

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

    protected $table = 'adm_mst_courses'; 
    protected $primaryKey ='mst_courses_id'; 

    protected $fillable = [
      'client_id',
      'academic_group_id',
      'academic_struct_id',
      'department_id',
      'course_template_header_id',
      'language_id',
      'course_code',
      'title',
      'course_name',
      'name',
      'short_detail',
      'detail',
      'featured',
      'slug',
      'is_active',
      'preview_image',
      'course_display_order',
      'course_duration',
      'course_due_date',
      'reactivate_course_yr',
      'type',
      'duration',
      'course_credits',
      'is_elective_course',
      'is_student_assign_semester_split',
      'is_non_reviewable',
      'non_academic_exam_paper',
      'is_academic_course',
      'is_exam_paper',
      'full_marks',
      'course_type_id',
      'course_category_id',
      'award_id',
      'result_formate_header_id',
      'duration_type',
      'section_create_methode',
      'internal_marks',
      'l',
      'p',
      't',
      'is_deleted',
      'erp_id',
      'batch_year',
  ];


    


    protected $casts = [
        'course_tags' => 'array'
    ];


    public Static function getClientCourse()
    {
        $client_id = Auth::User()->client_id;

        $result = MstCourse::where('client_id',$client_id)->where('is_active','y')->get();

        return $result;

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
        $result =  Course::where('is_active','y');
        if($id != null)
        {
          $result = $result->where('id',$id);  
          $result = $result->select('id as id','title')->first(); 
        }
        else
        {
            $result = $result->get(); 
        
        }


        
        return $result;
    }

    public static function getTeacherCourses(){
        $result = Course::where('courses.client_id', '=' , Auth::User()->client_id)
        ->Join('adm_trn_course_user as cu','cu.course_id','courses.id')
        ->join('users as u','cu.user_id','u.id')
        ->where('cu.user_id',Auth::User()->id)
        ->select(['courses.id', 'course_code', 'title', 'courses.is_active'])
        ->groupBy('courses.id')->get();
        return $result;
    }

    public static function teacherSpacificCoursemaste(){

        
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);


   
        $courses = MstCourse::join('adm_tran_academic_struct as atas','atas.academic_struct_id','adm_mst_courses.academic_struct_id')->where('adm_mst_courses.client_id', '=' , Auth::User()->client_id)

          ->where('adm_mst_courses.is_deleted', '!=', 'y');

          if(!empty($parentChildAccount))
          {
            $courses = $courses->whereIn('adm_mst_courses.academic_struct_id',$parentChildAccount);
          }

  

        $courses = $courses->select(['adm_mst_courses.mst_courses_id', 'adm_mst_courses.course_code', 'adm_mst_courses.course_name', 'adm_mst_courses.title', 'adm_mst_courses.is_active','adm_mst_courses.academic_struct_id','atas.name as account_name']);

        // return MstCourse::all();
        return $courses->get();
    }

    public static function getCourseIdByErpId($erp_id,$client_id)
    {
      if(!empty($erp_id)) {
        if(MstCourse::where('client_id',$client_id)->where('erp_id',$erp_id)->exists()) {
          return MstCourse::where('client_id',$client_id)->where('erp_id',$erp_id)->first('mst_courses_id')->mst_courses_id;
        }
      }
      return NULL;
    }

    public static function insertCourseByErpId($insert_data) 
    {
      MstCourse::insert($insert_data);
    }
    
    public static function updateCourseByErpId($update_data,$update_by) 
    {
      MstCourse::where([
          'client_id' => $update_by['client_id'],
          'erp_id' => $update_by['erp_id']
        ])->update(
        [
          'title'                     => $update_data['name'],
          'name'                      => $update_data['name'],
          'course_name'               => $update_data['name'],
          'course_code'               => $update_data['course_code'],
          'course_credits'            => $update_data['course_credits'],
          'is_elective_course'        => $update_data['is_elective_course'],
          'course_template_header_id' => $update_data['course_template_header_id'],
          'course_type_id'            => $update_data['course_type_id'],
          'academic_struct_id'        => $update_data['academic_struct_id'],
          'department_id'             => $update_data['department_id'],
          'award_id'                  => $update_data['award_id'],
          'l'                         => $update_data['l'],
          't'                         => $update_data['t'],
          'p'                         => $update_data['p'],
          'is_active'                 => $update_data['is_active'],
          'updated_by'                => $update_data['updated_by'],
        ]
      );
    }

    public static function getActiveTerm($courseId, $lmsClientId){
      $startDate = date('Y-m-d');
      $endDate = date('Y-m-d');
      $termQuery = Course::join('adm_trn_term as t',function($join) use($startDate,$endDate){
        $join->on('t.term_id','courses.term_id')
            ->on('t.client_id','courses.client_id')
            ->whereDate('t.start_date', '<=', $startDate)
            ->whereDate('t.end_date', '>=', $endDate);
        })
      ->where('courses.mst_courses_id',$courseId)
      ->where('courses.client_id',$lmsClientId)
      ->select('t.*')->first();

      if($termQuery){
        $activeCourse = DB::table('courses')->where(['term_id' => $termQuery->term_id, 'mst_courses_id' => $courseId, 'client_id' => $lmsClientId])->first();
        if($activeCourse){
          return $activeCourse->id;
        } else{
          return null;
        }
      } else {
        return null;
      }

    }
    

    public static function getUnassignedGDMstCourseList(){
      $result = MstCourse::select('course_name','course_code','mst_courses_id')->where(['client_id' => Auth::user()->client_id, 'is_active' => 'y'])->whereNull('result_formate_header_id')->get();
      return $result;
    }

    public static function getAssignedGDMstCourseList(){
      $result = MstCourse::select('adm_mst_courses.course_name','adm_mst_courses.course_code','adm_mst_courses.mst_courses_id','rfh.result_formate_header_id','rfh.name as gd_name')
      ->join('adm_mst_result_formate_header as rfh','rfh.result_formate_header_id','adm_mst_courses.result_formate_header_id')
      ->where(['adm_mst_courses.client_id' => Auth::user()->client_id, 'adm_mst_courses.is_active' => 'y'])->whereNotNull('adm_mst_courses.result_formate_header_id')->get();
      return $result;
    }

    
}
