<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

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
    public static function updateAcademicInfo($data, $currentUserId, $clientId)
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
                        'client_id' => $clientId,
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
                                'client_id' => $clientId,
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

    public static function deleteAcademicInfo($requestData, $currentUserId)
    {
        // 🔹 INPUT VALIDATION
        $validationRules = [
            'program_student_id'   => 'nullable|integer|exists:adm_tran_program_student,program_student_id',
            'user_id'              => 'required_without:program_student_id|integer|exists:users,id',
            'term_id'              => 'required_without:program_student_id|integer|exists:adm_trn_term,term_id',
            'university_program_id'=> 'required_without:program_student_id|integer|exists:adm_mst_university_program,university_program_id',
            'program_id'           => 'required_without:program_student_id|integer|exists:adm_mst_program,program_id',
        ];

        $validator = Validator::make($requestData, $validationRules);

        if ($validator->fails()) {
            return [
                'success' => false,
                'error' => 'Invalid input data.',
                'errors' => $validator->errors(),
                'http_status' => 422
            ];
        }

        DB::beginTransaction();
        try {
            // 🔹 CASE 1: Use program_student_id
            if (!empty($requestData['program_student_id'])) {
                $programStudent = DB::table('adm_tran_program_student')
                    ->where('program_student_id', (int)$requestData['program_student_id'])
                    ->where('is_active', 'y')
                    ->first();
            } 
            // 🔹 CASE 2: Use (user_id, term_id, university_program_id, program_id)
            else {
                $programStudent = DB::table('adm_tran_program_student')
                    ->where('user_id', $requestData['user_id'])
                    ->where('term_id', $requestData['term_id'])
                    ->where('university_program_id', $requestData['university_program_id'])
                    ->where('program_id', $requestData['program_id'])
                    ->where('is_active', 'y')
                    ->first();
            }

            if (!$programStudent) {
                DB::rollBack();
                return [
                    'success' => false,
                    'error' => 'Program student record not found or already inactive.',
                    'http_status' => 404
                ];
            }

            // 🔹 Get related details
            $user = DB::table('users')->where('id', $programStudent->user_id)->first();
            $userFullName = $user ? $user->full_name : 'Unknown User';

            $universityProgram = DB::table('adm_mst_university_program')
                ->where('university_program_id', $programStudent->university_program_id)
                ->first();

            $universityProgramName = $universityProgram ? $universityProgram->name : 'Unknown Program';

            // 🔹 Fetch courses before deactivating them
            $courses = DB::table('adm_tran_course_student as acs')
                ->join('adm_mst_courses as mc', 'acs.course_id', '=', 'mc.mst_courses_id')
                ->select('acs.course_student_id', 'acs.course_id', 'mc.title as course_name')
                ->where('acs.user_id', $programStudent->user_id)
                ->where('acs.term_id', $programStudent->term_id)
                ->where('acs.university_program_id', $programStudent->university_program_id)
                ->where('acs.is_active', 'y')
                ->get();

            // Convert courses to array, or show "No Courses" if empty
            $courseList = $courses->isEmpty() 
                ? ['No Courses'] 
                : $courses->map(function($course) {
                    return [
                        'course_student_id' => $course->course_student_id,
                        'course_id' => $course->course_id,
                        'course_name' => $course->course_name,
                    ];
                })->toArray();

            // 🔹 Soft delete program student record
            $updated = DB::table('adm_tran_program_student')
                ->where('program_student_id', $programStudent->program_student_id)
                ->update([
                    'is_active' => 'n',
                    'is_delete' => 'y',
                    'updated_at' => now(),
                    'updated_by' => $currentUserId
                ]);

            if (!$updated) {
                DB::rollBack();
                return [
                    'success' => false,
                    'error' => 'Failed to delete program student record.',
                    'http_status' => 500
                ];
            }

            // 🔹 Deactivate related courses
            DB::table('adm_tran_course_student')
                ->where('user_id', $programStudent->user_id)
                ->where('term_id', $programStudent->term_id)
                ->where('university_program_id', $programStudent->university_program_id)
                ->where('is_active', 'y')
                ->update([
                    'is_active' => 'n',
                    'updated_at' => now(),
                    'updated_by' => $currentUserId
                ]);

            DB::commit();

            $courseNames = [];
            if (!empty($courseList) && $courseList[0] !== 'No Courses') {
                foreach ($courseList as $course) {
                    $courseNames[] = $course['course_name'];
                }
            }

            $successMessage = "Academic information deleted successfully for {$userFullName}.\n";
            $successMessage .= "Program: {$universityProgramName}\n";
            if (!empty($courseNames)) {
                $successMessage .= "Deactivated Courses: " . implode(', ', $courseNames);
            } else {
                $successMessage .= "No courses were enrolled.";
            }

            return [
                'success' => true,
                'message' => "Academic information deleted successfully for {$userFullName}.",
                'success_details' => $successMessage, // Now it's a string, not an object
                'details_object' => [  // Keep the original object data if needed elsewhere
                    'program_student_id' => $programStudent->program_student_id,
                    'university_program_id' => $programStudent->university_program_id,
                    'university_program_name' => $universityProgramName,
                    'term_id' => $programStudent->term_id,
                    'program_id' => $programStudent->program_id,
                    'deactivated_courses' => $courseList
                ],
                'http_status' => 200
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'error' => 'Delete operation failed: ' . $e->getMessage(),
                'http_status' => 500
            ];
        }
    }

}