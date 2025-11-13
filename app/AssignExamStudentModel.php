<?php

namespace App;

use DB;
use Auth;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class AssignExamStudentModel extends Model
{
	
	
    protected $table = 'adm_tran_assign_exam_student';
    protected $primaryKey = 'assign_exam_student_id';

     protected $fillable = [
        'examination_schedule_details_id',
        'attendence_status',
        'attendence_status_in_centre',
        'gurd_exam_center_id',
        'venue_id',
        'examination_id',
        'student_id',
        'foil_registration_question_papper_id',
        'start_time',
        'end_at',
        'duration',
        'all_question_one_file_upload',
        'annoted_file',
        'all_question_one_comment',
        'is_result_publish',
        'question_paper_checker_id',
        'client_id',
        'erp_id',
        'created_by',
        'updated_by',
        'is_paused',
        'is_sent_mail',
        'time_elapsed',
        'total_time_elapsed',
        'rapa_schedule_details_exam_time_id',
        'routine_lesson_plan_session_id',
        'course_structure_content_session_id',
        'examination_lesson_plan_schedule_id',
        'course_survey_header_id',
        'instruct_page_remaining_seconds',
        'answer_sheet_page_remaining_seconds',
        'is_answer_sheet_upload',
        'is_process_image_to_pdf',
        'is_live_streaming_required',
        'is_photo_verification_required',
        'locking_date',
        'is_apply_for_reupload_answersheet',
        'is_upload_one_pdf',
        'is_excalate',
    ];


    /**
     * Insert missing students for the given exam schedule foil and examination
     *
     * @param int $examScheduleFoilId
     * @param int $examinationId
     * @return int Number of students inserted
     */
    public static function insertMissingStudents($examScheduleFoilId, $examinationId, $clientId = null)
    {
        $clientId = $clientId ?? Auth::user()->client_id;
        
        $existingStudents = DB::table('adm_tran_assign_exam_student as aes')
            ->join('adm_tran_foil_registration_question_papper as frqp', function($join) use ($examScheduleFoilId) {
                $join->on('aes.foil_registration_question_papper_id', '=', 'frqp.foil_registration_question_papper_id')
                    ->where('frqp.exam_schedule_foil_id', '=', $examScheduleFoilId);
            })
            ->where('aes.examination_id', $examinationId)
            ->where('aes.client_id', $clientId)
            ->pluck('aes.student_id');

        $studentsToInsert = DB::table('adm_tran_exam_schedule_foil as esf')
            ->join('adm_tran_examination_schedule_details as esd', 
                'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
            ->join('adm_tran_examination_schedule as es', 
                'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
            ->join('adm_tran_foil_registration_question_papper as frqp', 
                'frqp.exam_schedule_foil_id', '=', 'esf.exam_schedule_foil_id')

            ->join('users as u', function($join) {
                $join->on('u.identification_number', '=', 'frqp.registration_no')
                    ->on('u.client_id', '=', 'es.client_id');
            })
            
            ->where('esf.exam_schedule_foil_id', $examScheduleFoilId)
            ->where('es.client_id', $clientId) // Filter by client
            ->whereNotIn('u.id', $existingStudents->isNotEmpty() ? $existingStudents : [0])
            ->select([
                'esf.examination_schedule_details_id',
                DB::raw("'p' as attendence_status"),
                'esf.venue_id',
                DB::raw($examinationId . ' as examination_id'),
                'u.id as student_id',
                'frqp.foil_registration_question_papper_id',
                'u.client_id',
                'frqp.created_by'
            ])
            ->get();

        // Insert if there are students to insert
        if ($studentsToInsert->isNotEmpty()) {
            $studentsData = $studentsToInsert->map(function($student) {
                return (array) $student;
            })->toArray();
            
            DB::table('adm_tran_assign_exam_student')->insert($studentsData);
            
            return count($studentsData);
        }

        return 0;
    }



}
