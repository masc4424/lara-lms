<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use DB;

class CourseModel extends Model
{
    protected $table = 'courses';

    public static function getCourseTemplates($courseId)
    {
        return DB::table('adm_tran_course_template as ct')
                        ->join('courses as c', 'c.course_template_header_id', '=', 'ct.course_template_header_id')
                        ->where('c.id', '=' ,$courseId)
                        ->get(['course_template_id','parent_course_template_id','name','is_leaf_node']);
    }

    public static function getCourseStructures($courseId)
    {
        return DB::table('adm_tran_course_structure as cs')
                ->join('adm_tran_course_template as ct', 'cs.course_template_id', '=', 'ct.course_template_id')
                ->where('course_id', '=' ,$courseId)
                ->get([
                    'cs.course_structure_id',
                    'cs.course_template_id',
                    'ct.parent_course_template_id',
                    'cs.course_id',
                    'cs.parent_course_structure_id',
                    'cs.title',
                    'cs.is_active',
                    'ct.is_leaf_node',
                ]);
    }

    public static function getCourseContents($courseId, $userId)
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
                ->get([
                    'cscs.course_structure_content_session_id',
                    'cscs.course_structure_id',
                    'cc.media_type_id',
                    'cc.media_title',
                    'mt.code',
                    'csp.course_student_performance_id'
                ]);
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
                ->where('cs.course_id', '=' ,$courseId)
                ->where('cscs.course_structure_content_session_id', '=' ,$contentId)
                ->first([
                    'cc.media_title',
                    'cc.media_content',
                    'cc.media_path',
                    'mt.code',
                ]);
    }

    public Static function markCourseMaterialStatus($courseId, $contentId, $userId)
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
                    'performance_percentage' => 100,
                    'created_by' => $userId
                );
                DB::table('adm_tran_course_student_performance')->insert($input_data);
            } else {
                $input_data = array(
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

    public static function getCourseAnnouncements($user_id, $courseId, $page, $limit)
    {
        $data = DB::table('adm_tran_announcements as a')
                    ->join('courses as c', function($join)
                        {
                            $join->on('c.id', 'a.course_id');
                            $join->on('c.term_id', 'a.term_id');
                        })
                    ->join('users as u','u.id','a.created_by')
                    ->where('a.course_id', $courseId)
                    ->where('a.is_active', 'y')
                    ->select(['a.announcements_id', 'a.name', 'a.description', 'a.announcement_file'])
                    ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by");
        $result['total_record'] = $data->count();
        $data = $data->limit($limit)->offset(($page - 1) * $limit);
        $result['announcements'] = $data->get();
        return $result;
    }
}
