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

    public Static function getCourseExams($user_id, $courseId, $page, $limit)
	{
		$current_datetime = date('Y-m-d H:i:s');
		$data = 	DB::table('adm_tran_examination as exm')
                        ->join("adm_tran_assign_exam_student as asgn_exm", "asgn_exm.examination_id", "=", "exm.examination_id")
                        ->join("adm_mst_examination_name", "adm_mst_examination_name.examination_name_id", "=", "exm.examination_name_id")
                        ->join("adm_mst_examination_configuration as exm_config", "exm_config.examination_configuration_id", "=", "exm.exam_configuration_id")
                        ;//->where('asgn_exm.student_id', '=', $user_id);
		$data = $data->selectRaw("exm.examination_id, exm.exam_configuration_id, exm.name as exam_name, exm.start_time, exm.have_grace_time, exm.grace_time, exm.end_at, exm.is_fixed_end_time, exm.instruction, exm.result_publish_type, exm.publish_time, asgn_exm.assign_exam_student_id,asgn_exm.start_time as exam_start_time, asgn_exm.is_paused, COALESCE(asgn_exm.time_elapsed,0) as time_elapsed, asgn_exm.end_at as exam_end_at,
		IFNULL(exm.duration,TIMESTAMPDIFF(minute, exm.start_time, exm.end_at)) as duration,
		IF(exm.duration, least((exm.duration-COALESCE(asgn_exm.total_time_elapsed,0)), TIMESTAMPDIFF(minute, '".$current_datetime."', exm.end_at)), (TIMESTAMPDIFF(minute, '".$current_datetime."', exm.end_at) - COALESCE(asgn_exm.total_time_elapsed,0))) as duration_pending,
		adm_mst_examination_name.name,exm.exam_type,exm_config.total_marks,exm.result_process_status");

		$data = $data->selectRaw("CASE WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND exm.grace_time IS NULL AND '".$current_datetime."' BETWEEN exm.start_time AND exm.end_at) THEN 'yet_to_start'
		WHEN(asgn_exm.start_time IS NOT NULL AND asgn_exm.end_at IS NULL AND exm.grace_time IS NULL AND '".$current_datetime."' BETWEEN exm.start_time AND exm.end_at) THEN 'resume_exam'
				WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND exm.grace_time IS NOT NULL AND '".$current_datetime."' BETWEEN exm.start_time AND DATE_ADD(exm.start_time,INTERVAL exm.grace_time MINUTE)) THEN 'yet_to_start' 
				WHEN(exm.start_time > '".$current_datetime."') THEN 'upcoming' 
				WHEN(exm.start_time < '".$current_datetime."' AND asgn_exm.end_at IS NOT NULL) THEN 'completed' 
				WHEN(asgn_exm.start_time IS NULL AND exm.grace_time IS NULL AND exm.end_at < '".$current_datetime."') THEN 'expired' 
				WHEN(asgn_exm.start_time IS NULL AND exm.grace_time IS NOT NULL AND DATE_ADD(exm.start_time,INTERVAL exm.grace_time MINUTE) < '".$current_datetime."') THEN 'expired'
		END AS exam_scheduled_status");
		$data = $data->orderBy('exm.start_time', 'ASC');
        $result['total_record'] = $data->count();
        $data = $data->limit($limit)->offset(($page - 1) * $limit);
        $result['examLists'] = $data->get();
        return $result;
	}
}
