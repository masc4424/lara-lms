<?php

namespace App;
use Auth;
use DB;

use Illuminate\Database\Eloquent\Model;

class CourseStructureContentSessionModel extends Model
{
  protected $table = 'adm_tran_course_structure_content_session';
  protected $primaryKey = 'course_structure_content_session_id';
  protected $fillable = [
          'course_structure_id',
          'copy_course_structure_content_session_id',
          'course_content_id',
          'session_id',
          'term_id',
          'is_share_is_unique',
          'section_id',
          'is_active',
          'ordering',
          'is_recent',
          'is_first_content',
          'created_by',
          'updated_by',
      ];
  public Static function getCourseContents($user_type = 'op', $course_id, $section_id=NULL, $userId = NULL)
  {
    $user_id = Auth::User()->id;
    if($user_type == 's')
    {
      return  CourseStructureContentSessionModel::join('adm_tran_course_structure as cs','cs.course_structure_id','adm_tran_course_structure_content_session.course_structure_id')
                ->join('courses as c','c.id','cs.course_id')
                ->join('adm_tran_course_content as cc', 'cc.course_content_id', '=', 'adm_tran_course_structure_content_session.course_content_id')
                ->join('adm_mst_media_type as mt', 'mt.media_type_id', '=', 'cc.media_type_id')
                ->leftJoin('adm_tran_course_student_performance as csp',function($join) use($userId) {
                  $join->on('csp.course_structure_content_session_id','adm_tran_course_structure_content_session.course_structure_content_session_id')
                  ->where('student_id', $userId);
                })
                ->where('c.client_id', Auth::User()->client_id)
                ->where('cs.course_id', $course_id)
                ->where('adm_tran_course_structure_content_session.is_active', '=', 'y')
                ->where(function($query) use ($section_id) {
                  $query->where('c.contain_seperation', 'y')
                        ->orWhere(function($query) use ($section_id) {
                            $query->where('cs.section_id', $section_id);
                        });
                })
                ->orderBy('adm_tran_course_structure_content_session.ordering', 'asc')
                ->orderBy('adm_tran_course_structure_content_session.course_structure_content_session_id', 'asc')
                ->get([
                    'adm_tran_course_structure_content_session.*',
                    'cc.media_type_id',
                    'cc.media_title',
                    'cc.media_content',
                    'cc.media_path',
                    'mt.name',
                    'mt.code',
                    'mt.icon',
                    'csp.course_student_performance_id'
                ]);
    }
    else
    {
      $result = CourseStructureContentSessionModel::join('adm_tran_course_structure as cs','cs.course_structure_id','adm_tran_course_structure_content_session.course_structure_id')
                                                  ->join('courses as c','c.id','cs.course_id')
                                                  ->join('adm_tran_course_content as cc', 'cc.course_content_id', '=', 'adm_tran_course_structure_content_session.course_content_id')
                                                  ->join('adm_mst_media_type as mt', 'mt.media_type_id', '=', 'cc.media_type_id')
                                                  ->where('c.client_id', Auth::User()->client_id)
                                                  ->where('cs.course_id', $course_id);
      $result = $result->where(function($query) use ($section_id) {
                  $query->where('c.contain_seperation', 'y')
                        ->orWhere(function($query) use ($section_id) {
                          $query->where('cs.section_id', $section_id);
                        });
                })
                ->orderBy('adm_tran_course_structure_content_session.ordering', 'asc')
                ->orderBy('adm_tran_course_structure_content_session.course_structure_content_session_id', 'asc')
                ->get([
                    'adm_tran_course_structure_content_session.*',
                    'cc.media_type_id',
                    'cc.media_title',
                    'cc.media_content',
                    'cc.media_path',
                    'mt.name',
                    'mt.code',
                    'mt.icon'
                ]);
      return $result;
    }
  }

  public Static function getCourseContentBySections($user_type = 'op', $course_id, $course_structure_content_session_id, $section_id=[])
  {
    return  DB::table('adm_tran_course_structure_content_session as cscs')
              ->join('adm_tran_course_content as cc', 'cscs.course_content_id', '=', 'cc.course_content_id')
              ->join('adm_tran_course_structure as cs','cs.course_structure_id', '=','cscs.course_structure_id')
              ->join('courses as c','c.id', '=','cs.course_id')
              ->join('adm_mst_media_type as mt', 'cc.media_type_id', '=', 'mt.media_type_id')
              ->where('c.client_id', Auth::User()->client_id)
              ->where('cs.course_id', $course_id)
              ->where('cscs.course_structure_content_session_id', '=' ,$course_structure_content_session_id)
              ->where(function($query) use ($section_id) {
                $query->where('c.contain_seperation', 'y')
                      ->orWhere(function($query) use ($section_id) {
                          $query->whereIn('cs.section_id', $section_id);
                      });
                })
              ->first([
                'cscs.course_structure_content_session_id',
                'cscs.course_structure_id',
                'cc.media_title',
                'cc.media_content',
                'cscs.course_content_id',
                'cc.media_path',
                'mt.code',
                'mt.icon',
                'c.contain_seperation',
                'cs.section_id'
              ]);
  }

  

  public Static function getCourseContentsByParentChildStructure($user_type = 'op', $course_id, $section_id=NULL)
  {
    $client_id = Auth::User()->client_id;
    if($user_type == 's' || $user_type == 'sv') {
      $query = "WITH RECURSIVE hierarchy AS (
                SELECT 
                    cs.course_structure_id, 
                    cs.parent_course_structure_id, 
                    cs.course_structure_id AS root_structure_id,
                  cs.course_id,
                    1 AS depth
                FROM adm_tran_course_structure cs
                JOIN courses as c ON c.id = cs.course_id
                WHERE c.client_id = ".$client_id." AND cs.course_id = ".$course_id." AND cs.is_active='y' AND (c.contain_seperation='y' OR cs.section_id = '".$section_id."')
                
                AND cs.course_structure_id IN (SELECT course_structure_id FROM adm_tran_course_structure_content_session)

                UNION ALL

                SELECT 
                    cs.course_structure_id, 
                    cs.parent_course_structure_id, 
                    h.root_structure_id,
                  cs.course_id,
                    h.depth + 1 AS depth
                FROM adm_tran_course_structure cs
                JOIN courses as c ON c.id = cs.course_id
                JOIN hierarchy h ON cs.course_structure_id = h.parent_course_structure_id
                WHERE c.client_id = ".$client_id." AND cs.course_id = ".$course_id." AND cs.is_active='y' AND (c.contain_seperation='y' OR cs.section_id = '".$section_id."')
              )
              SELECT 
                cscs.*, 
                cc.media_type_id,
                cc.media_title,
                cc.media_content,
                cc.media_path,
                mt.name,
                mt.code, 
                mt.icon
              FROM adm_tran_course_structure_content_session as cscs
              JOIN hierarchy as h ON cscs.course_structure_id = h.course_structure_id
              JOIN adm_tran_course_content as cc ON cc.course_content_id = cscs.course_content_id
              JOIN adm_mst_media_type as mt ON mt.media_type_id = cc.media_type_id
              WHERE h.course_id = ".$course_id." AND cscs.is_active='y'
              ORDER BY h.root_structure_id, h.depth, cscs.ordering, cscs.course_structure_content_session_id;";
    }
    else
    {
      $query = "WITH RECURSIVE hierarchy AS (
                  SELECT 
                      cs.course_structure_id, 
                      cs.parent_course_structure_id, 
                      cs.course_structure_id AS root_structure_id,
                    cs.course_id,
                      1 AS depth
                  FROM adm_tran_course_structure cs
                  JOIN courses as c ON c.id = cs.course_id
                  WHERE c.client_id = ".$client_id." AND cs.course_id = ".$course_id." AND (c.contain_seperation='y' OR cs.section_id = '".$section_id."')
                  
                  AND cs.course_structure_id IN (SELECT course_structure_id FROM adm_tran_course_structure_content_session)

                  UNION ALL

                  SELECT 
                      cs.course_structure_id, 
                      cs.parent_course_structure_id, 
                      h.root_structure_id,
                    cs.course_id,
                      h.depth + 1 AS depth
                  FROM adm_tran_course_structure cs
                  JOIN courses as c ON c.id = cs.course_id
                  JOIN hierarchy h ON cs.course_structure_id = h.parent_course_structure_id
                  WHERE c.client_id = ".$client_id." AND cs.course_id = ".$course_id." AND (c.contain_seperation='y' OR cs.section_id = '".$section_id."')
                )
                SELECT 
                  cscs.*, 
                  cc.media_type_id,
                  cc.media_title,
                  cc.media_content,
                  cc.media_path,
                  mt.name, 
                  mt.code,
                  mt.icon
                FROM adm_tran_course_structure_content_session cscs
                JOIN hierarchy as h ON cscs.course_structure_id = h.course_structure_id
                JOIN adm_tran_course_content as cc ON cc.course_content_id = cscs.course_content_id
                JOIN adm_mst_media_type as mt ON mt.media_type_id = cc.media_type_id
                WHERE h.course_id = ".$course_id."
                ORDER BY h.root_structure_id, h.depth, cscs.ordering, cscs.course_structure_content_session_id;";
    }
    return DB::select($query);
  }

  public Static function updateFirstContent($course_structure_content_session_id)
  {
    $course_structure_content_session = CourseStructureContentSessionModel::where('course_structure_content_session_id',$course_structure_content_session_id)->first();
    if(!CourseStructureContentSessionModel::where('course_structure_id',$course_structure_content_session->course_structure_id)->where('is_first_content','y')->exists())
    {
      CourseStructureContentSessionModel::where('course_structure_content_session_id',$course_structure_content_session_id)->update(['is_first_content'=>'y','updated_by'=> Auth::User()->id]);
    }
  }
}

