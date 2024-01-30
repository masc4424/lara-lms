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
        //$per_formance = DB::select('call test_student_course_performance('.$structure->course_structure_id.','.Auth::User()->id.')');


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

    public static function getCourseContent($courseId, $contentId)
    {
        return DB::table('adm_tran_course_structure_content_session as cscs')
                ->join('adm_tran_course_structure as cs', 'cscs.course_structure_id', '=', 'cs.course_structure_id')
                ->join('courses as c', function($join)
                    {
                        $join->on('c.id', '=', 'cs.course_id');
                        $join->on('c.term_id', '=', 'cscs.term_id');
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
}
