<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Course;
use Auth;

class CourseUser extends Model
{

  protected $table = 'adm_trn_course_user';
  protected $primaryKey = 'course_user_id';
  protected $fillable = ['client_id','course_id', 'section_id', 'term_id', 'user_id', 'university_program_id', 'is_active', 'created_by', 'updated_by'];

  public static function upsertCourseSectionUser($lmsClientUserId,$lmsClientId,$courseId,$sectionId,$userId=NULL,$programId=NULL)
  {
    $course = Course::find($courseId);
    $insertData = [];
    $courseSectionQur = CourseUser::whereClientId($lmsClientId)->whereCourseId($courseId)->whereSectionId($sectionId);
    if($courseSectionQur->exists())
    {
      if($userId) 
      {
        $courseSectionUserQur = $courseSectionQur->whereUserId($userId);
        if($courseSectionUserQur->exists()) 
        {
          return '3';
        }
        else 
        {
          $courseSectionNoUserQuery = CourseUser::whereClientId($lmsClientId)->whereCourseId($courseId)->whereSectionId($sectionId)->whereNull('user_id');
          if($courseSectionNoUserQuery->exists())
          {
            $updateData = array(
              'user_id'     => $userId,
              'updated_by'  => $lmsClientUserId
            );
            $courseSectionNoUserQuery->update($updateData);
            return '2';
          }
        }
      }
      else
      {
        return '3';
      }      
    }
    $insertData = array(
      'course_id'   => $courseId,
      'section_id'  => $sectionId,
      'term_id'     => $course->term_id,
      'user_id'     => $userId,
      'created_by'  => $lmsClientUserId,
      'client_id'   => $lmsClientId
    );
    CourseUser::insert($insertData);
    return '1';
  }

  public static function availableTeachersBySectionProgram($courseId,$sectionId,$programId=NULL)
  {
    return CourseUser::where('client_id', Auth::user()->client_id)
                                      ->where('course_id', $courseId)
                                      ->where('section_id', $sectionId)
                                      ->when($programId, function ($q) use ($programId) {
                                        return $q->where('university_program_id', $programId);
                                      })
                                      ->pluck('user_id')
                                      ->toArray();
  }
}


