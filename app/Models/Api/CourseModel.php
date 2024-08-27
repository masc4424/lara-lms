<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use DB;

class CourseModel extends Model
{
    protected $table = 'courses';

    public static function getCourseTemplates($courseId)
    {
      return  DB::table('adm_tran_course_template as ct')
                ->join('courses as c', 'c.course_template_header_id', '=', 'ct.course_template_header_id')
                ->where('c.id', '=' ,$courseId)
                ->get(['course_template_id','parent_course_template_id','name','is_leaf_node']);
    }

    public static function getCourseStructures($courseId,$user_type='s',$section_id=NULL)
    {
      $courseStructure =  DB::table('adm_tran_course_structure as cs')
                            ->join('courses as c','c.id','cs.course_id')
                            ->join('adm_tran_course_template as ct', 'cs.course_template_id', '=', 'ct.course_template_id')
                            ->where('c.client_id', Auth::User()->client_id)
                            ->where('cs.course_id', '=' ,$courseId)
                            ->where(function($query) use ($section_id) {
                              $query->where('c.contain_seperation', 'y')
                                    ->orWhere(function($query) use ($section_id) {
                                        $query->where('cs.section_id', $section_id);
                                    });
                            });
                            if($user_type=='s') {
                              $courseStructure = $courseStructure->where('cs.is_active','y');
                            }
      $courseStructure = $courseStructure->get([
        'cs.course_structure_id',
        'cs.course_template_id',
        'ct.parent_course_template_id',
        'cs.course_id',
        'cs.parent_course_structure_id',
        'cs.title',
        'cs.is_active',
        'ct.is_leaf_node',
      ]);
      return $courseStructure;
    }

    public static function getCourseContents($courseId, $userId, $user_type='s')
    {
      $courseContent =  DB::table('adm_tran_course_structure_content_session as cscs')
                          ->join('adm_tran_course_structure as cs', 'cscs.course_structure_id', '=', 'cs.course_structure_id')
                          ->join('courses as c', function($join)
                              {
                                  $join->on('c.id', '=', 'cs.course_id');
                                  $join->on('c.term_id', '=', 'cscs.term_id');
                              })
                          ->join('adm_tran_course_student as cst', function($join) use ($userId)
                              {
                                  $join->on('c.id', 'cst.course_id')
                                  ->where('cst.user_id', $userId);
                              })
                          ->join('adm_tran_course_content as cc', 'cscs.course_content_id', '=', 'cc.course_content_id')
                          ->join('adm_mst_media_type as mt', 'cc.media_type_id', '=', 'mt.media_type_id')
                          ->leftJoin('adm_tran_course_student_performance as csp',function($join) use ($userId) {
                              $join->on('csp.course_structure_content_session_id','cscs.course_structure_content_session_id')
                              ->where('student_id', $userId);
                          })
                          ->where('cs.course_id', '=' ,$courseId);
                          if($user_type=='s') {
                            $courseContent = $courseContent->where('cscs.is_active','y');
                          }
      $courseContent = $courseContent->get([
                            'cscs.course_structure_content_session_id',
                            'cscs.course_structure_id',
                            'cc.media_type_id',
                            'cc.media_title',
                            'cc.media_content',
                            'mt.code',
                            'csp.performance_percentage',
                            'csp.remaining_time'
                        ]);
      return $courseContent;
    }

    public static function getCourseContent($courseId, $contentId, $userId)
    {
        return DB::table('adm_tran_course_structure_content_session as cscs')
                ->join('adm_tran_course_structure as cs', 'cscs.course_structure_id', '=', 'cs.course_structure_id')
                ->join('courses as c', function($join)
                    {
                        $join->on('c.id', '=', 'cs.course_id');
                        $join->on('c.term_id', '=', 'cscs.term_id');
                    })
                ->join('adm_tran_course_student as cst', function($join) use ($userId)
                    {
                        $join->on('c.id', 'cst.course_id')
                        ->where('cst.user_id', $userId);
                    })
                ->join('adm_tran_course_content as cc', 'cscs.course_content_id', '=', 'cc.course_content_id')
                ->join('adm_mst_media_type as mt', 'cc.media_type_id', '=', 'mt.media_type_id')
                ->leftJoin('adm_tran_course_student_performance as csp',function($join) use ($userId) {
                    $join->on('csp.course_structure_content_session_id','cscs.course_structure_content_session_id')
                    ->where('student_id', $userId);
                })
                ->where('cs.course_id', '=' ,$courseId)
                ->where('cscs.course_structure_content_session_id', '=' ,$contentId)
                ->first([
                    'cc.media_title',
                    'cc.media_content',
                    'cc.media_path',
                    'mt.code',
                    'csp.performance_percentage',
                    'csp.remaining_time'
                ]);
    }

    public Static function markCourseMaterialStatus($userId, $courseId, $contentId, $remainingTime=NULL)
    {
        $course_student = DB::table('adm_tran_course_student')
                            ->where('course_id', $courseId)
                            ->where('user_id', $userId);
        if($course_student->count()>0) {
            $course_student_row = $course_student->first('section_id');
            $course_performance = DB::table('adm_tran_course_student_performance')
                                    ->where('course_structure_content_session_id', $contentId)
                                    ->where('course_id', $courseId)
                                    ->where('student_id', $userId);
            if(!$course_performance->exists()) {
                $input_data = array(
                    'course_structure_content_session_id' => $contentId,
                    'course_id' => $courseId,
                    'section_id' => $course_student_row->section_id,
                    'student_id' => $userId,
                    'performance_percentage' => ($remainingTime == NULL || (int)$remainingTime == 0) ? 100 : 0,
                    'remaining_time' => $remainingTime,
                    'created_by' => $userId
                );
                DB::table('adm_tran_course_student_performance')->insert($input_data);
            } else {
                $input_data = array(
                    'performance_percentage' => ($remainingTime == NULL || (int)$remainingTime == 0) ? 100 : 0,
                    'remaining_time' => $remainingTime,
                    'updated_by' => $userId
                );
                $course_performance->update($input_data);
            }
        }
    }

    public static function getCoursePages($user_id, $courseId, $page, $limit)
    {
        $data = DB::table('adm_trn_course_page as cp')
                    ->join('courses as c', function($join)
                        {
                            $join->on('c.id', 'cp.course_id');
                            $join->on('c.term_id', 'cp.term_id');
                        })
                    ->join('users as u','u.id','cp.created_by')
                    ->where('cp.course_id', $courseId)
                    ->where('cp.is_active', 'y')
                    ->select(['cp.course_page_id', 'cp.title', 'cp.content', 'cp.publish_on'])
                    ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by");
        $result['total_record'] = $data->count();
        $data = $data->limit($limit)->offset(($page - 1) * $limit);
        $result['pages'] = $data->get();
        return $result;
    }
}
