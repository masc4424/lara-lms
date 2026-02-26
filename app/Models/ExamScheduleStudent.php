<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class ExamScheduleStudent extends Model
{


	protected $table = 'adm_tran_exam_schedule_student';
	protected $primaryKey = 'exam_schedule_student_id';

  public $timestamps = false; 
  protected $fillable = [
        'examination_schedule_id',
        'registration_no',
        'is_lms_student',
        'migration_name',
        'full_name',
        'father_name',
        'mother_name',
        'phone_no',
        'pincode',
        'state_id',
        'district_id',
        'city_id',
        'university_program_id',
        'program_id',
        'sub_1',
        'sub_2',
        'sub_3',
        'sub_4',
        'sub_5',
        'sub_6',
        'sub_7',
        'sub_8',
        'sub_9',
        'sub_10',
        'student_dob',
        'university_program_name',
        'semester_name',
        'gender',
        'address',
        'student_img',
        'sub_11',
        'sub_12',
        'sub_13',
        'sub_14',
        'sub_15',
        'sub_16',
        'sub_17',
        'sub_18',
        'sub_19',
        'sub_20',
        'is_active',
        'created_by',
    ];

    public static function getAdmitCards($examScheduleId,$examScheduleStudentId=NULL,$university_program_id=NULL,$program_id=NULL)
    {
        $results =  DB::table('view_student_subjects_view as ssv')
                      ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'ssv.examination_schedule_id')
                      ->join('adm_tran_examination_schedule_details as esd', function ($join) {
                          $join->on('esd.examination_schedule_id', '=', 'es.examination_schedule_id')
                              ->on('esd.mst_courses_id', '=', 'ssv.subject_id');
                      })
                      ->join('users as u', 'u.identification_number', '=', 'ssv.registration_no')
                      ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
                      ->join('adm_tran_schedule_admit_card as sac', function ($join) {
                            $join->on('sac.registration_no', '=', 'ssv.registration_no')
                                ->on('sac.examination_schedule_id', '=', 'ssv.examination_schedule_id'); 
                        })
                      ->join('adm_mst_authority as ace', 'ace.authority_id', '=', 'sac.asst_controller_examinations')
                      ->join('adm_mst_authority as ce', 'ce.authority_id', '=', 'sac.controller_examination')
                      ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'ssv.subject_id')
                      ->leftJoin('adm_tran_examination_schedule_slot as ess', 'ess.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
                      ->where('ssv.examination_schedule_id', $examScheduleId)
                      ->when($examScheduleStudentId, function ($query) use ($examScheduleStudentId) {
                          return $query->where('ssv.exam_schedule_student_id', $examScheduleStudentId);
                      })
                      ->when($university_program_id, function ($query) use ($university_program_id) {
                          return $query->where('ssv.university_program_id', $university_program_id);
                      })
                      ->when($program_id, function ($query) use ($program_id) {
                          return $query->where('ssv.program_id', $program_id);
                      })
                      ->orderBy('ess.date')
                      ->select([
                          't.academic_year',
                          'u.identification_number',
                          'u.identification_number_of',
                          'u.full_name',
                          'u.user_img',
                          'u.signature_img',
                          'sac.admit_card_no',
                          'sac.admit_card_number',
                          'ssv.registration_no',
                          'ssv.university_program_name',
                          'ssv.semester_name',
                          'mc.course_code',
                          'mc.course_name',
                          'ace.signature as asst_controller_signature',
                          'ce.signature as controller_examination_signature',
                          'ess.date as exam_date',
                          'ess.start_time as exam_time',
                      ])
                      ->get();

        $mergedData = $results->groupBy('registration_no')->map(function ($admitCard) {
          $first = $admitCard->first();
          return [
            'academic_year' => $first->academic_year,
            'identification_number' => $first->identification_number,
            'identification_number_of' => $first->identification_number_of,
            'full_name' => $first->full_name,
            'user_img' => $first->user_img,
            'signature_img' => $first->signature_img,
            'admit_card_no' => $first->admit_card_no,
            'admit_card_number' => $first->admit_card_number,
            'registration_no' => $first->registration_no,
            'university_program_name' => $first->university_program_name,
            'semester_name' => $first->semester_name,
            'asst_controller_signature' => $first->asst_controller_signature,
            'controller_examination_signature' => $first->controller_examination_signature,
            'papers' => $admitCard->map(function ($subject, $index) {
              return [
                'serial_no' => $index + 1,
                'course_code' => $subject->course_code,
                'course_name' => $subject->course_name,
                'exam_date' => $subject->exam_date,
                'exam_time' => $subject->exam_time,
              ];
            })->values(),
          ];
        })->values();
        if($examScheduleStudentId) {
          return $mergedData->first();
        }
        return $mergedData;
    }
	
}