<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\CommonModel;
use Auth;
use Carbon;

class AnnouncementModel extends Model
{
    //protected $table = 'courses';
    protected $table = 'adm_tran_announcements';

  
    public static function getAnnouncements($user_id, $user_type='s', $courseId=NULL, $page, $limit)
    {
      if($user_type == 's')
      {
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        // Subquery for section
        $sectionSubquery = DB::table('adm_tran_announcements as a')
          ->leftJoin('adm_tran_course_student as cu', function($join) use($user_id) {
              $join->on('cu.course_id', '=', 'a.course_id')
                  ->on('cu.section_id', '=', 'a.section_id')
                  ->where('cu.user_id', '=', $user_id);
          })
          ->whereNotNull('a.section_id')
          ->whereNull('cu.course_student_id')
          ->select('a.announcements_id');
  
        // Subquery for course
        $courseSubquery = DB::table('adm_tran_announcements as a')
          ->leftJoin('adm_tran_course_student as cu', function($join) use($user_id) {
              $join->on('cu.course_id', '=', 'a.course_id')
                  ->on('cu.section_id', '=', 'a.section_id')
                  ->where('cu.user_id', '=', $user_id);
          })
          ->whereNotNull('a.section_id')
          ->whereNull('cu.course_student_id')
          ->select('a.announcements_id');
  
        // Subquery for program
        $programSubquery = DB::table('adm_tran_announcements as a')
          ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'a.university_program_id')
          ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', '=', 'up.university_program_id')
          ->join('courses as c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')
          ->join('adm_trn_term as t', function($join) {
              $join->on('t.term_id', '=', 'c.term_id')
                  ->where('t.is_active', '=', 'y');
          })
          ->leftJoin('adm_tran_course_student as cu', function($join) use($user_id) {
              $join->on('cu.course_id', '=', 'c.id')
                  ->where('cu.user_id', '=', $user_id);
          })
          ->whereNull('cu.course_student_id')
          ->select('a.announcements_id');
  
        // Main query
        // $results = DB::table('adm_tran_announcements as a')
        //   ->join('users as u', 'u.id', '=', 'a.created_by')
        //   ->leftJoinSub($sectionSubquery, 'section', function($join) {
        //       $join->on('section.announcements_id', '=', 'a.announcements_id');
        //   })
        //   ->leftJoinSub($courseSubquery, 'course_', function($join) {
        //       $join->on('course_.announcements_id', '=', 'a.announcements_id');
        //   })
        //   ->leftJoinSub($programSubquery, 'program_', function($join) {
        //       $join->on('program_.announcements_id', '=', 'a.announcements_id');
        //   })
        //   ->leftJoin('courses AS c', 'c.id', '=', 'a.course_id')
        //   ->leftJoin('adm_mst_section AS s', 's.section_id', '=', 'a.section_id')
        //   ->leftJoin('adm_mst_program AS p', 'p.program_id', '=', 'a.program_id')
        //   ->leftJoin('adm_mst_university_program AS up', 'up.university_program_id', '=', 'a.university_program_id')
        //   ->leftJoin('adm_trn_announcements_users AS au', 'au.announcements_id', '=', 'a.announcements_id')
        //   ->whereNull('section.announcements_id')
        //   ->whereNull('course_.announcements_id')
        //   ->whereNull('program_.announcements_id')
        //   ->where('a.client_id', Auth::user()->client_id)
        //   ->where('a.expires_on', '>=', date('Y-m-d'));
        //   if(!empty($courseId)){
        //     $results = $results->where('a.course_id', $courseId);
        //   }

        $results = DB::table('adm_tran_course_student as cu')
      ->join('courses as c', 'cu.course_id', '=', 'c.id')
      ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
      ->join('adm_tran_announcements as a', function ($join) {
          $join->on('a.client_id', '=', 'cu.client_id');
      })
      
      ->join('users as u', 'u.id', '=', 'a.created_by')
      ->leftJoin('adm_trn_announcements_users AS au', 'au.announcements_id', '=', 'a.announcements_id')
      ->leftjoin('courses as c_', 'c_.id', '=', 'a.course_id')
      ->where('cu.user_id', $user_id)
      ->where('a.is_active', 'y')
      ->where(function ($query) {
          $query->where(function ($subQuery) {
              $subQuery->whereNotNull('a.course_id')
                        ->whereColumn('a.course_id', '=', 'cu.course_id');
          })->orWhereRaw('1 = 1');
      })
      ->where(function ($query) {
          $query->where(function ($subQuery) {
              $subQuery->whereNotNull('a.section_id')
                        ->whereColumn('a.section_id', '=', 'cu.section_id');
          })->orWhereRaw('1 = 1');
      })
      ->where(function ($query) {
          $query->where(function ($subQuery) {
              $subQuery->whereNotNull('a.program_id')
                        ->whereColumn('a.program_id', '=', 'c.program_id');
          })->orWhereRaw('1 = 1');
      })
      ->where(function ($query) {
          $query->where(function ($subQuery) {
              $subQuery->whereNotNull('a.term_id')
                        ->whereColumn('a.term_id', '=', 'cu.term_id');
          })->orWhereRaw('1 = 1');
      })
      ->where(function ($query) {
          $query->where(function ($subQuery) {
              $subQuery->whereNotNull('a.university_program_id')
                        ->whereColumn('a.university_program_id', '=', 'upc.university_program_id');
          })->orWhereRaw('1 = 1');
      })
      ->where(function ($query) use($parentChildAccount){
          $query->where(function ($subQuery) use($parentChildAccount){
              $subQuery->whereNotNull('a.academic_struct_id')
              ->whereIn('a.academic_struct_id', $parentChildAccount);
          })->orWhereRaw('1 = 1');
      });


      if(!empty($courseId)){
        $results = $results->where('c.id', $courseId)
                            ->where('a.course_id', $courseId);
      }

      $results = $results->groupBy('a.announcements_id');
      $results = $results->orderBy('a.created_at', 'DESC');
  
        //   if(!empty($parentChildAccount)){
        //     $results = $results->where(function($con) use($parentChildAccount){
        //         $con->whereIn('a.academic_struct_id',$parentChildAccount)->orWhereNull('a.academic_struct_id');
        //       });
        //   }
          $results = $results->select(['a.announcements_id', 'a.name', 'a.description', 'a.announcement_file','u.full_name as created_by','au.is_seen','c.title as course_name','a.expires_on','a.publish_on']);
          $result['total_record'] = $results->count();
          $data = $results->limit($limit)->offset(($page - 1) * $limit);
          $result['announcements'] = $data->get();
          return $result;
      }
      else
      {
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
          // Subquery for section
          $sectionSubquery = DB::table('adm_tran_announcements as a')
              ->leftJoin('adm_trn_course_user as cu', function($join) use($user_id) {
                  $join->on('cu.course_id', '=', 'a.course_id')
                      ->on('cu.section_id', '=', 'a.section_id')
                      ->where('cu.user_id', '=', $user_id);
                })
              ->whereNotNull('a.section_id')
              ->whereNull('cu.course_user_id')
              ->select('a.announcements_id');

          // Subquery for course
          $courseSubquery = DB::table('adm_tran_announcements as a')
              ->leftJoin('adm_trn_course_user as cu', function($join) use($user_id) {
                  $join->on('cu.course_id', '=', 'a.course_id')
                      ->on('cu.section_id', '=', 'a.section_id')
                      ->where('cu.user_id', '=', $user_id);
              })
              ->whereNotNull('a.section_id')
              ->whereNull('cu.course_user_id')
              ->select('a.announcements_id');

          // Subquery for program
          $programSubquery = DB::table('adm_tran_announcements as a')
              ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'a.university_program_id')
              ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', '=', 'up.university_program_id')
              ->join('courses as c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')
              ->join('adm_trn_term as t', function($join) {
                  $join->on('t.term_id', '=', 'c.term_id')
                      ->where('t.is_active', '=', 'y');
              })
              ->leftJoin('adm_trn_course_user as cu', function($join) use($user_id) {
                  $join->on('cu.course_id', '=', 'c.id')
                      ->where('cu.user_id', '=', $user_id);
              })
              ->whereNull('cu.course_user_id')
              ->select('a.announcements_id');

          // Main query
          $results =  DB::table('adm_tran_announcements as a')
                        ->join('users as u', 'u.id', '=', 'a.created_by')
                        ->leftJoinSub($sectionSubquery, 'section', function($join) {
                            $join->on('section.announcements_id', '=', 'a.announcements_id');
                        })
                        ->leftJoinSub($courseSubquery, 'course_', function($join) {
                            $join->on('course_.announcements_id', '=', 'a.announcements_id');
                        })
                        ->leftJoinSub($programSubquery, 'program_', function($join) {
                            $join->on('program_.announcements_id', '=', 'a.announcements_id');
                        })
                        ->leftJoin('courses AS c', 'c.id', '=', 'a.course_id')
                        ->leftJoin('adm_mst_section AS s', 's.section_id', '=', 'a.section_id')
                        ->leftJoin('adm_mst_program AS p', 'p.program_id', '=', 'a.program_id')
                        ->leftJoin('adm_mst_university_program AS up', 'up.university_program_id', '=', 'a.university_program_id')
                        ->leftJoin('adm_trn_announcements_users AS au', 'au.announcements_id', '=', 'a.announcements_id')
                        ->whereNull('section.announcements_id')
                        ->whereNull('course_.announcements_id')
                        ->whereNull('program_.announcements_id')
                        ->where('a.client_id', AUth::user()->client_id)
                        ->where('a.expires_on', '>=', date('Y-m-d'));
          if(!empty($courseId)){
            $results = $results->where('a.course_id', $courseId);
          }
          $results = $results->select(['a.announcements_id', 'a.name', 'a.description', 'a.announcement_file','u.full_name as created_by','au.is_seen','c.title as course_name','a.expires_on','a.publish_on']);
          $result['total_record'] = $results->count();
          $data = $results->limit($limit)->offset(($page - 1) * $limit);
          $result['announcements'] = $data->get();
          return $result;
      }
      
    }
}
