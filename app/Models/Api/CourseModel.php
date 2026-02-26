<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use DB;

use App\CourseStructureContentSessionModel;

class CourseModel extends Model
{
    protected $table = 'courses';

    public static function getCourseList($clientId, $userId, $userType='s',$termId=NULL,$programId=NULL,$semesterId=NULL, $page, $limit)
    {
      if($userType == 's') 
      {
        $results = DB::table(DB::raw('(SELECT
        `courses`.*,
        `course_students`.`user_id` AS user_id,
        p.name AS program_name,
        COUNT(course_contents.course_content_id) AS total_content,
        COUNT(course_contents.course_content_id) * 100 AS total_percentage,
        COUNT(course_student_performances.course_student_performance_id) AS content_read_count,
        SUM(course_student_performances.performance_percentage) AS total_read_performance,
        GROUP_CONCAT(DISTINCT CONCAT(u.id, "|", u.full_name, "|", COALESCE(u.user_img, "default123.jpg")) ORDER BY users.id ASC) AS teacher_details,
        MAX(COALESCE(course_student_performances.updated_at,course_student_performances.created_at)) AS last_updated_at
        FROM
            `adm_tran_course_student` AS `course_students`
        INNER JOIN `users` ON `course_students`.`user_id` = `users`.`id`
        INNER JOIN `courses` ON `course_students`.`course_id` = `courses`.`id`
        INNER JOIN `adm_mst_program` AS `p` ON `p`.`program_id` = `courses`.`program_id`
        LEFT JOIN `adm_tran_course_structure` AS `course_structures` ON `course_structures`.`course_id` = `courses`.`id`
        LEFT JOIN `adm_tran_course_structure_content_session` AS `course_structure_content_sessions` ON `course_structure_content_sessions`.`course_structure_id` = `course_structures`.`course_structure_id` AND `course_structure_content_sessions`.`course_content_id` IS NOT NULL
        LEFT JOIN `adm_tran_course_content` AS `course_contents` ON `course_contents`.`course_content_id` = `course_structure_content_sessions`.`course_content_id`
        LEFT JOIN `adm_tran_course_student_performance` AS `course_student_performances` ON `course_student_performances`.`course_structure_content_session_id` = `course_structure_content_sessions`.`course_structure_content_session_id` AND `course_students`.`user_id` = '.$userId.' AND `course_student_performances`.`student_id` = `course_students`.`user_id`
        LEFT JOIN `adm_trn_course_user` AS `cu` ON `cu`.`course_id` = `courses`.`id` AND `cu`.`section_id` = `course_students`.`section_id`
        LEFT JOIN `users` AS `u` ON `cu`.`user_id` = `u`.`id`
        WHERE
            `courses`.`is_active` = "y" AND `course_students`.`user_id` = '.$userId.' AND `courses`.`client_id` = '.$clientId.'
        GROUP BY
            `course_students`.`course_student_id`
        ) AS t1'))
        ->join('adm_trn_term as t','t.term_id','t1.term_id')
        ->join('adm_mst_courses as mc','mc.mst_courses_id','t1.mst_courses_id')
        ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','mc.mst_courses_id')
        ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
        ->leftJoin('adm_tran_course_student_performance as csp', function($join) {
            $join->on('csp.student_id', '=', 't1.user_id')
                 ->on(DB::raw('COALESCE(csp.updated_at, csp.created_at)'),'=','t1.last_updated_at');
        })
        ->leftJoin('adm_tran_course_structure_content_session as cscs', 'cscs.course_structure_content_session_id', '=', 'csp.course_structure_content_session_id')
        ->leftJoin('adm_tran_course_content as cc', 'cc.course_content_id', '=', 'cscs.course_content_id')
        ->where('t1.user_id', $userId)
        ->groupBy('t1.id')
        ->select('t1.*', 'cc.media_title as last_viewed_content','up.university_program_id','up.name as university_program_name','t.term_name');
        if($termId) {
            $results = $results->where('t1.term_id',$termId);
        }
        if($programId) {
            $results = $results->where('up.university_program_id',$programId);
        }
        if($semesterId) {
          $results = $results->where('t1.program_id',$semesterId);
        }
        $result['total_record'] = $results->count();
        $data = $results->limit($limit)->offset(($page - 1) * $limit);
        $result['courses'] = $data->get();
        return $result;
      }
      else
      {


        // Create temporary table with a subquery
        /*DB::statement('
        

        CREATE TEMPORARY TABLE temp_op_table AS
        SELECT
        courses.*,
        course_teachers.user_id AS user_id,
        p.name AS program_name,
        COUNT(course_contents.course_content_id) AS total_content,
        "0" AS total_percentage,
        "0" AS content_read_count,
        "0" AS total_read_performance,
        "0" AS total_read_performance_percentage,
        GROUP_CONCAT(DISTINCT CONCAT(users.id, "|", users.full_name, "|", COALESCE(users.user_img, "default123.jpg")) ORDER BY users.id ASC) AS teacher_details,
        GROUP_CONCAT(DISTINCT CONCAT(s.section_id) ORDER BY s.section_id ASC) AS section_id,
        GROUP_CONCAT(DISTINCT CONCAT(s.name) ORDER BY s.section_id ASC) AS section_name,
        "" AS last_updated_at
        FROM adm_trn_course_user AS course_teachers
        INNER JOIN users AS u ON course_teachers.user_id = u.id
        INNER JOIN courses ON course_teachers.course_id = courses.id
        INNER JOIN adm_mst_program AS p ON p.program_id = courses.program_id
        INNER JOIN adm_tran_course_structure AS course_structures ON course_structures.course_id = courses.id
        LEFT JOIN adm_tran_course_structure_content_session AS course_structure_content_sessions ON course_structure_content_sessions.course_structure_id = course_structures.course_structure_id AND course_structure_content_sessions.course_content_id IS NOT NULL
        LEFT JOIN adm_tran_course_content AS course_contents ON course_contents.course_content_id = course_structure_content_sessions.course_content_id
        LEFT JOIN adm_trn_course_user AS cu ON cu.course_id = course_teachers.course_id AND cu.user_id IS NOT NULL
        LEFT JOIN users ON cu.user_id = users.id
        LEFT JOIN adm_trn_course_user AS cu2 ON cu2.course_id = course_teachers.course_id AND cu2.course_id = courses.id AND cu2.user_id = '.$userId.'
        LEFT JOIN adm_mst_section AS s ON s.section_id = cu2.section_id
        WHERE course_contents.course_content_id IS NOT NULL AND courses.is_active = "y" AND course_teachers.user_id = '.$userId.' AND courses.client_id = '.$clientId.' 
        GROUP BY course_teachers.course_user_id
        ');*/

        DB::statement('CREATE TEMPORARY TABLE temp_op_table AS
        SELECT
        courses.*,
        course_teachers.user_id AS user_id,
        course_teachers.section_id as section_id_,
        course_teachers.university_program_id,

        p.name AS program_name,
        COUNT(course_contents.course_content_id) AS total_content,
        "0" AS total_percentage,
        "0" AS content_read_count,
        "0" AS total_read_performance,
        "0" AS total_read_performance_percentage,
        GROUP_CONCAT(DISTINCT CONCAT(users.id, "|", users.full_name, "|", COALESCE(users.user_img, "default123.jpg")) ORDER BY users.id ASC) AS teacher_details,
        GROUP_CONCAT(DISTINCT CONCAT(s.section_id) ORDER BY s.section_id ASC) AS section_id,
        GROUP_CONCAT(DISTINCT CONCAT(s.name) ORDER BY s.section_id ASC) AS section_name,
        "" AS last_updated_at
        FROM adm_trn_course_user AS course_teachers
        INNER JOIN users AS u ON course_teachers.user_id = u.id
        INNER JOIN courses ON course_teachers.course_id = courses.id
        INNER JOIN adm_mst_program AS p ON p.program_id = courses.program_id
        LEFT JOIN adm_tran_course_structure AS course_structures ON course_structures.course_id = courses.id
        LEFT JOIN adm_tran_course_structure_content_session AS course_structure_content_sessions ON course_structure_content_sessions.course_structure_id = course_structures.course_structure_id AND course_structure_content_sessions.course_content_id IS NOT NULL
        LEFT JOIN adm_tran_course_content AS course_contents ON course_contents.course_content_id = course_structure_content_sessions.course_content_id
        -- LEFT JOIN adm_trn_course_user AS cu ON cu.course_id = course_teachers.course_id AND cu.user_id IS NOT NULL
        
        LEFT JOIN adm_trn_course_user AS cu2 ON cu2.course_id = course_teachers.course_id AND cu2.course_id = courses.id AND cu2.user_id =  '.$userId.'
        LEFT JOIN users ON cu2.user_id = users.id
        LEFT JOIN adm_mst_section AS s ON s.section_id = cu2.section_id
        WHERE courses.is_active = "y" AND course_teachers.user_id =  '.$userId.' AND courses.client_id = '.$clientId.'
        GROUP BY course_teachers.course_user_id');

        /*$results = DB::table('adm_tran_course_student as cs')
        ->join('temp_op_table as t1', 'cs.course_id', '=', 't1.id')
        ->join('adm_trn_term as t', 't.term_id', '=', 't1.term_id')
        ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 't1.mst_courses_id')
        ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'mc.mst_courses_id')
        ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
        ->where('t1.user_id', $userId)
        ->groupBy('t1.id')

        ->select('t1.*', 'up.university_program_id','up.name as university_program_name','t.term_name',
          DB::raw('count(cs.course_student_id) AS total_student')
        );*/

        $results = DB::table('adm_tran_course_student as cs')
                      ->select('t1.*', 'up.university_program_id','up.name as university_program_name','t.term_name',
                          DB::raw('count(cs.course_student_id) AS total_student')
                        )
                      //->selectRaw('COUNT(cs.course_student_id) as total_student')
                      ->join('adm_tran_program_student as ps', function($join) {
                          $join->on('ps.user_id', '=', 'cs.user_id')
                              ->on('ps.term_id', '=', 'cs.term_id')
                              ->where('ps.is_active', '=', 'y');
                      })
                      ->join('temp_op_table as t1', function($join) {
                          $join->on('cs.course_id', '=', 't1.id')
                              ->on('cs.section_id', '=', 't1.section_id_')
                              ->whereRaw('(IF(t1.university_program_id IS NOT NULL, t1.university_program_id = cs.university_program_id, 1=1))');
                      })
                      ->join('adm_trn_term as t', 't.term_id', '=', 't1.term_id')
                      ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 't1.mst_courses_id')
                      ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'mc.mst_courses_id')
                      ->join('adm_mst_university_program as up', function($join) {
                          $join->on('up.university_program_id', '=', 'upc.university_program_id')
                              ->on('up.university_program_id', '=', 'ps.university_program_id');
                      })
                      ->where('t1.user_id', $userId)
                      ->groupBy('t1.id');
        if($termId) {
            $results = $results->where('t1.term_id',$termId);
        }
        if($programId) {
            $results = $results->where('up.university_program_id',$programId);
        }
        if($semesterId) {
          $results = $results->where('t1.program_id',$semesterId);
        }
        $result['total_record'] = $results->count();
        $data = $results->limit($limit)->offset(($page - 1) * $limit);
        $result['courses'] = $data->get();
        return $result;

      }
    }

    public static function getCourseTemplates($courseId)
    {
      return  DB::table('adm_tran_course_template as ct')
                ->join('courses as c', 'c.course_template_header_id', '=', 'ct.course_template_header_id')
                ->where('c.id', '=' ,$courseId)
                ->get(['course_template_id','parent_course_template_id','name','is_leaf_node']);
    }

    public static function getCourseStructures($courseId,$userType='s',$sectionId=NULL)
    {
      $courseStructure =  DB::table('adm_tran_course_structure as cs')
                            ->join('courses as c','c.id','cs.course_id')
                            ->join('adm_tran_course_template as ct', 'cs.course_template_id', '=', 'ct.course_template_id')
                            ->where('c.client_id', Auth::User()->client_id)
                            ->where('cs.course_id', '=' ,$courseId)
                            ->where(function($query) use ($sectionId) {
                              $query->where('c.contain_seperation', 'y')
                                    ->orWhere(function($query) use ($sectionId) {
                                        $query->where('cs.section_id', $sectionId);
                                    });
                            });
                            if($userType=='s') {
                              $courseStructure = $courseStructure->where('cs.is_active','y');
                            }
      $courseStructure = $courseStructure->orderBy('cs.ordering', 'asc');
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

    public Static function getCourseContents($courseId, $userId, $userType='s', $sectionId=NULL)
    {
      if($userType == 's')
      {
        return  CourseStructureContentSessionModel::join('adm_tran_course_structure as cs','cs.course_structure_id','adm_tran_course_structure_content_session.course_structure_id')
                  ->join('courses as c','c.id','cs.course_id')
                  ->join('adm_tran_course_content as cc', 'cc.course_content_id', '=', 'adm_tran_course_structure_content_session.course_content_id')
                  ->join('adm_mst_media_type as mt', 'mt.media_type_id', '=', 'cc.media_type_id')
                  ->join('adm_tran_course_student as cst', function($join) use ($userId)
                    {
                        $join->on('c.id', 'cst.course_id')
                        ->where('cst.user_id', $userId);
                    })
                  ->leftJoin('adm_tran_course_student_performance as csp',function($join) use($userId) {
                    $join->on('csp.course_structure_content_session_id','adm_tran_course_structure_content_session.course_structure_content_session_id')
                    ->where('student_id', $userId);
                  })
                  ->where('c.client_id', Auth::User()->client_id)
                  ->where('cs.course_id', $courseId)
                  ->where('adm_tran_course_structure_content_session.is_active', '=', 'y')
                  ->where(function($query) use ($sectionId) {
                    $query->where('c.contain_seperation', 'y')
                          ->orWhere(function($query) use ($sectionId) {
                              $query->where('cs.section_id', $sectionId);
                          });
                  })
                  ->groupBy('adm_tran_course_structure_content_session.course_structure_content_session_id')
                  ->orderBy('adm_tran_course_structure_content_session.ordering', 'asc')
                  ->get([
                      'adm_tran_course_structure_content_session.course_structure_content_session_id',
                      'adm_tran_course_structure_content_session.course_structure_id',
                      'cc.media_type_id',
                      'cc.media_title',
                      'cc.media_content',
                      'mt.name',
                      'mt.code',
                      'mt.icon',
                      'csp.performance_percentage',
                      'csp.remaining_time'
                  ]);
      }
      else
      {
        return  CourseStructureContentSessionModel::join('adm_tran_course_structure as cs','cs.course_structure_id','adm_tran_course_structure_content_session.course_structure_id')
                  ->join('courses as c','c.id','cs.course_id')
                  ->join('adm_tran_course_content as cc', 'cc.course_content_id', '=', 'adm_tran_course_structure_content_session.course_content_id')
                  ->join('adm_mst_media_type as mt', 'mt.media_type_id', '=', 'cc.media_type_id')
                  ->where('c.client_id', Auth::User()->client_id)
                  ->where('cs.course_id', $courseId)
                  ->where(function($query) use ($sectionId) {
                    $query->where('c.contain_seperation', 'y')
                          ->orWhere(function($query) use ($sectionId) {
                              $query->where('cs.section_id', $sectionId);
                          });
                  })
                  ->get([
                      'adm_tran_course_structure_content_session.course_structure_content_session_id',
                      'adm_tran_course_structure_content_session.course_structure_id',
                      'cc.media_type_id',
                      'cc.media_title',
                      'cc.media_content',
                      'mt.name',
                      'mt.code',
                      'mt.icon'
                  ]);
      }
    }

    public static function getCourseContent($courseId, $contentId, $userId, $userType='s')
    {
      if($userType == 's')
      {
        return  CourseStructureContentSessionModel::join('adm_tran_course_structure as cs','cs.course_structure_id','adm_tran_course_structure_content_session.course_structure_id')
                  ->join('courses as c','c.id','cs.course_id')
                  ->join('adm_tran_course_content as cc', 'cc.course_content_id', '=', 'adm_tran_course_structure_content_session.course_content_id')
                  ->join('adm_mst_media_type as mt', 'mt.media_type_id', '=', 'cc.media_type_id')
                  ->join('adm_tran_course_student as cst', function($join) use ($userId)
                    {
                        $join->on('c.id', 'cst.course_id')
                        ->where('cst.user_id', $userId);
                    })
                  ->leftJoin('adm_tran_course_student_performance as csp',function($join) use($userId) {
                    $join->on('csp.course_structure_content_session_id','adm_tran_course_structure_content_session.course_structure_content_session_id')
                    ->where('student_id', $userId);
                  })
                  ->where('c.client_id', Auth::User()->client_id)
                  ->where('cs.course_id', $courseId)
                  ->where('adm_tran_course_structure_content_session.is_active', '=', 'y')
                  ->where('adm_tran_course_structure_content_session.course_structure_content_session_id', '=' ,$contentId)
                  ->first([
                      'cc.media_type_id',
                      'cc.media_title',
                      'cc.media_content',
                      'cc.media_path',
                      'mt.name',
                      'mt.code',
                      'mt.icon',
                      'csp.performance_percentage',
                      'csp.remaining_time'
                  ]);
      }
      else
      {
        return  CourseStructureContentSessionModel::join('adm_tran_course_structure as cs','cs.course_structure_id','adm_tran_course_structure_content_session.course_structure_id')
                  ->join('courses as c','c.id','cs.course_id')
                  ->join('adm_tran_course_content as cc', 'cc.course_content_id', '=', 'adm_tran_course_structure_content_session.course_content_id')
                  ->join('adm_mst_media_type as mt', 'mt.media_type_id', '=', 'cc.media_type_id')
                  ->where('c.client_id', Auth::User()->client_id)
                  ->where('cs.course_id', $courseId)
                  ->where('adm_tran_course_structure_content_session.course_structure_content_session_id', '=' ,$contentId)
                  ->first([
                      'cc.media_type_id',
                      'cc.media_title',
                      'cc.media_content',
                      'cc.media_path',
                      'mt.name',
                      'mt.code',
                      'mt.icon'
                  ]);
      }
    }

    public Static function markCourseMaterialStatus($userId, $courseId, $contentId, $remainingTime=NULL)
    {
        $course_student = DB::table('adm_tran_course_student')
                            ->where('course_id', $courseId)
                            ->where('user_id', $userId);

        $media_type_id = DB::table('adm_tran_course_content')
                            ->where('course_content_id', $contentId)
                            ->value('media_type_id');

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

    public static function getCoursePages($user_id, $user_type='s', $courseId, $page, $limit)
    {
        $data = DB::table('adm_trn_course_page as cp')
                    ->join('courses as c', function($join)
                        {
                            $join->on('c.id', 'cp.course_id');
                            $join->on('c.term_id', 'cp.term_id');
                        })
                    ->join('users as u','u.id','cp.created_by')
                    ->where('cp.course_id', $courseId);
                    if($user_type=='s') {
                      $data = $data->where('cp.is_active', 'y');
                    }
                    $data = $data->select(['cp.course_page_id', 'cp.title', 'cp.content', 'cp.publish_on'])
                    ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by");
        $result['total_record'] = $data->count();
        $data = $data->limit($limit)->offset(($page - 1) * $limit);
        $result['pages'] = $data->get();
        return $result;
    }

    public static function getCourseSections($client_id, $user_id, $user_type='s', $course_id)
    {
      $results = array();
      if($user_type=='t')
      {
        $results = DB::table('adm_trn_course_user as cu')
                    ->join('adm_mst_section as sec', 'sec.section_id', '=', 'cu.section_id')
                    ->join('users as u', 'u.id', '=', 'cu.user_id')
                    ->leftJoin('adm_tran_course_student as cs', function ($join) {
                        $join->on('cs.course_id', '=', 'cu.course_id')
                            ->on('cs.section_id', '=', 'cu.section_id');
                    })
                    ->select(
                        'sec.name as section_name',
                        DB::raw('CAST(COUNT(cs.user_id) AS CHAR) as total_students'),
                        DB::raw('CAST(cu.section_id AS CHAR) AS section_id')

                    )
                    ->where('cu.client_id',$client_id)
                    ->where('cu.course_id', $course_id)
                    ->where('cu.user_id', $user_id)
                    ->groupBy('cu.section_id', 'cu.course_id', 'sec.name')
                    ->orderBy('cu.course_user_id','asc')
                    ->get();
      }
      return $results;
    }

    public static function getCourseStudents($client_id, $user_id, $user_type='s', $course_id)
    {
      $results = array();
      if($user_type=='t')
      {
        $results = DB::table('adm_tran_course_student as cs')
                      ->join('courses as c', 'c.id', 'cs.course_id')
                      ->join('users as u', 'u.id', 'cs.user_id')
                      ->join('adm_trn_course_user as cu', 'cu.course_id', 'cs.course_id')
                      ->join('adm_mst_section as s','s.section_id','cs.section_id')
                      ->join('adm_tran_program_student as ps', function($join) {
                            $join->on('ps.user_id', 'cs.user_id')
                            ->on('c.term_id', 'ps.term_id');
                          })
                      ->where('cs.client_id',$client_id)
                      ->where('cu.course_id', $course_id)
                      ->where('cu.user_id', $user_id)
                      ->groupBy('cs.user_id')
                      ->orderBy('cu.course_user_id','asc')
                      ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS student_name,CAST(cu.section_id AS CHAR) AS section_id,u.email")
                      ->get();
      }
      return $results;
    }
}
