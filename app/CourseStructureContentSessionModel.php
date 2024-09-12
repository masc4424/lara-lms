<?php

namespace App;
use Auth;
use DB;

use Illuminate\Database\Eloquent\Model;

class CourseStructureContentSessionModel extends Model
{
  protected $table = 'adm_tran_course_structure_content_session';
  protected $primaryKey = 'course_structure_content_session_id';
  protected $fillable = ['course_structure_id', 'course_content_id', 'term_id', 'is_active', 'created_by', 'updated_by']; 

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
      $result =  CourseStructureContentSessionModel::join('adm_tran_course_structure as cs','cs.course_structure_id','adm_tran_course_structure_content_session.course_structure_id')
                ->join('courses as c','c.id','cs.course_id')
                ->join('adm_tran_course_content as cc', 'cc.course_content_id', '=', 'adm_tran_course_structure_content_session.course_content_id')
                ->join('adm_mst_media_type as mt', 'mt.media_type_id', '=', 'cc.media_type_id')
                ->where('c.client_id', Auth::User()->client_id);
                $result = $result->where('cs.course_id', $course_id)
                ->where(function($query) use ($section_id) {
                  $query->where('c.contain_seperation', 'y')
                        ->orWhere(function($query) use ($section_id) {
                            $query->where('cs.section_id', $section_id);
                        });
                })

                ->where(function ($query) use ($user_id) {
                    // Apply the condition based on `created_by`
                    $query->where('adm_tran_course_structure_content_session.created_by', $user_id)
                          ->orWhere(function ($query) use ($user_id) {
                              $query->where('adm_tran_course_structure_content_session.created_by', '!=', $user_id)
                                    ->where('adm_tran_course_structure_content_session.is_active', 'y');
                          });
                })

                ->orderBy('adm_tran_course_structure_content_session.ordering', 'asc')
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
                'cc.media_path',
                'mt.code',
                'mt.icon',
                'c.contain_seperation',
                'cs.section_id'
              ]);
  }
}


