<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ChangeAcadmicInfoModel extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'term_id', 
        'university_program_id',
        'program_id',
        'section_id',
        'courses'
    ];
    
    protected $casts = [
        'courses' => 'array'
    ];

    /**
     * Update academic information for a student
     * 
     * @param array $data - Contains user_id, term_id, university_program_id, program_id, section_id, courses
     * @return array - Response with success status and messages
     */
    public static function updateAcademicInfo($data)
    {
        $termId = $data['term_id'];
        $universityProgramId = $data['university_program_id'];
        $programId = $data['program_id'];
        $sectionId = $data['section_id'];
        $courseIds = $data['courses'] ?? [];
        
        // Ensure $courseIds is always an array
        if (is_string($courseIds)) {
            $courseIds = explode(',', $courseIds);
        }
        $courseIds = is_array($courseIds) ? $courseIds : [];
        
        $currentUserId = Auth::id();
        
        DB::beginTransaction();
        try {
            // 🔹 Check if user_id is provided directly, otherwise use program_student_id
            if (isset($data['user_id']) && !empty($data['user_id'])) {
                // Direct user_id provided
                $userId = $data['user_id'];
            } else {
                // user_id not provided, fetch from program_student table
                $programStudentId = $data['program_student_id'];
                
                $programStudent = DB::table('adm_tran_program_student as ps')
                    ->where('ps.program_student_id', $programStudentId)
                    ->first();

                if (!$programStudent) {
                    DB::rollBack();
                    return [
                        'success' => false,
                        'message' => 'Program student record not found.'
                    ];
                }

                $userId = $programStudent->user_id;
            }
            
            // Get the user's full name
            $user = DB::table('users')->where('id', $userId)->first();
            $userFullName = $user ? $user->full_name : 'N/A';
            
            $messages = [];
            $allDataExist = true;
            
            // 🔹 Fetch academic_struct_id(s) based on user role
            $academicStructs = DB::table('adm_trn_academic_structure_user_role as ur')
                ->join('adm_tran_academic_struct as ac', 'ur.academic_struct_id', '=', 'ac.academic_struct_id')
                ->where('ur.user_id', $userId)
                ->where('ur.status', 'y')
                ->select('ur.academic_struct_id', 'ur.role_id', 'ac.name as academic_name')
                ->get();
                
            $academicStructIds = $academicStructs->pluck('academic_struct_id')->toArray();
            $primaryAcademicStructId = $academicStructIds[0] ?? null;
            
            if ($academicStructs->isEmpty()) {
                $messages[] = "No academic structure found for user {$userFullName}.";
            } else {
                $structNames = $academicStructs->pluck('academic_name')->join(', ');
                $messages[] = "Academic structure(s) for user {$userFullName}: {$structNames}.";
            }
            
            // 🔹 Check/Update ProgramStudentModel
            $existingProgramStudent = DB::table('adm_tran_program_student')
                ->where('user_id', $userId)
                ->where('term_id', $termId)
                ->where('university_program_id', $universityProgramId)
                ->where('program_id', $programId)
                ->where('section_id', $sectionId)
                ->first();
                
            if ($existingProgramStudent) {
                $messages[] = "Program data already exists for student {$userFullName} in program ID {$programId}.";
            } else {
                $allDataExist = false;
                
                $existingProgramStudentPartial = DB::table('adm_tran_program_student')
                    ->where('user_id', $userId)
                    ->where('term_id', $termId)
                    ->where('university_program_id', $universityProgramId)
                    ->where('program_id', $programId)
                    ->first();
                    
                if ($existingProgramStudentPartial) {
                    DB::table('adm_tran_program_student')
                        ->where('id', $existingProgramStudentPartial->id)
                        ->update([
                            'section_id' => $sectionId,
                            'academic_struct_id' => $primaryAcademicStructId,
                            'is_active' => 'y',
                            'updated_at' => now(),
                            'updated_by' => $currentUserId
                        ]);
                    $messages[] = "Program info updated successfully for student {$userFullName}.";
                } else {
                    DB::table('adm_tran_program_student')->insert([
                        'user_id' => $userId,
                        'term_id' => $termId,
                        'university_program_id' => $universityProgramId,
                        'program_id' => $programId,
                        'section_id' => $sectionId,
                        'academic_struct_id' => $primaryAcademicStructId,
                        'client_id' => Auth::user()->client_id,
                        'is_active' => 'y',
                        'created_at' => now(),
                        'updated_at' => now(),
                        'created_by' => $currentUserId,
                        'updated_by' => $currentUserId
                    ]);
                    $messages[] = "New program enrollment created for student {$userFullName}.";
                }
            }
            
            // 🔹 Check/Update CourseStudentModel - Only if both section_id and courses are available
            $courseMessages = [];
            if ($sectionId !== null && !empty($courseIds)) {
                foreach ($courseIds as $courseId) {
                    $existingCourse = DB::table('adm_tran_course_student')
                        ->where('user_id', $userId)
                        ->where('term_id', $termId)
                        ->where('course_id', $courseId)
                        ->first();
                        
                    if ($existingCourse && $existingCourse->is_active === 'y') {
                        $courseMessages[] = "Course ID {$courseId} already assigned to student {$userFullName}.";
                    } else {
                        $allDataExist = false;
                        if ($existingCourse) {
                            DB::table('adm_tran_course_student')
                                ->where('id', $existingCourse->id)
                                ->update([
                                    'section_id' => $sectionId,
                                    'is_active' => 'y',
                                    'updated_at' => now(),
                                    'updated_by' => $currentUserId
                                ]);
                            $courseMessages[] = "Course ID {$courseId} reactivated for student {$userFullName}.";
                        } else {
                            DB::table('adm_tran_course_student')->insert([
                                'user_id' => $userId,
                                'course_id' => $courseId,
                                'term_id' => $termId,
                                'section_id' => $sectionId,
                                'client_id' => Auth::user()->client_id,
                                'is_active' => 'y',
                                'university_program_id' => $universityProgramId,
                                'created_at' => now(),
                                'updated_at' => now(),
                                'created_by' => $currentUserId,
                                'updated_by' => $currentUserId
                            ]);
                            $courseMessages[] = "Course ID {$courseId} assigned to student {$userFullName}.";
                        }
                    }
                }
            } elseif ($sectionId !== null && empty($courseIds)) {
                // Section provided but no courses → deactivate all courses for this term
                $deactivatedCount = DB::table('adm_tran_course_student')
                    ->where('user_id', $userId)
                    ->where('term_id', $termId)
                    ->where('is_active', 'y')
                    ->update([
                        'is_active' => 'n',
                        'updated_at' => now(),
                        'updated_by' => $currentUserId
                    ]);
                    
                if ($deactivatedCount > 0) {
                    $allDataExist = false;
                    $courseMessages[] = "{$deactivatedCount} course(s) deactivated for student {$userFullName}.";
                }
            } else {
                // Neither section_id nor courses provided - skip course updates
                $courseMessages[] = "Course enrollment skipped - section_id or courses not provided.";
            }
            
            if (!empty($courseMessages)) {
                $messages[] = 'Course enrollments: ' . implode(', ', $courseMessages);
            }
            
            DB::commit();
            
            return [
                'success' => true,
                'message' => $allDataExist ? "All program and course data already exist for student {$userFullName}." : 'Academic information updated successfully.',
                'details' => $messages,
                'academic_struct_ids' => $academicStructIds
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Update failed: ' . $e->getMessage()
            ];
        }
    }
}