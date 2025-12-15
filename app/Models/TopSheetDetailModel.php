<?php

namespace App\Models;
use DB;

use Illuminate\Database\Eloquent\Model;

class TopSheetDetailModel extends Model
{
    protected $table = 'adm_tran_top_sheet_details';
    protected $primaryKey = 'top_sheet_details_id';
    protected $fillable = [
        'exam_schedule_foil_id',
        'number_of_student',
        'absent_student',
        'foil_packet_date',
        'evaluator',
        'evaluator_recept_date',
        'evaluator_expected_submition_date',
        'evaluator_submition_date',
        'evaluator_reback_date',
        'evaluator_reback_reason',
        'evaluation_status',
        'scrutinizer',
        'scrutinizer_recept_date',
        'scrutinizer_expected_submition_date',
        'scrutinizer_submition_date',
        'scrutinizer_reback_date',
        'scrutinizer_reback_reason',
        'scrutinizer_status',
        'head_examiner',
        'head_examiner_recept_date',
        'head_examiner_expected_submition_date',
        'head_examiner_submition_date',
        'head_examiner_reback_date',
        'head_examiner_reback_reason',
        'head_examiner_status',
        'is_active',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
    ];

    public static function copyResultData($exam_schedule_foil_id, $from_user_id, $to_user_id, $role_id)
    {
        $exam = DB::table('adm_tran_exam_schedule_foil as esf')
            ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
            ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
            ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
            ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
            ->where('esf.exam_schedule_foil_id', $exam_schedule_foil_id)
            ->select('e.examination_id')
            ->first();

        if (!$exam) {
            return false;
        }

        // Get previous evaluator's records and their results
        $previousResults = DB::table('adm_tran_assign_exam_teacher as aet')
            ->join('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_teacher__id', '=', 'aet.assign_exam_teacher_id')
            ->join('adm_tran_result_details_tab_entry as rdte', 'rdte.assign_exam_teacher_student_id', '=', 'aets.assign_exam_teacher_student_id')
            ->where('aet.exam_schedule_foil_id', $exam_schedule_foil_id)
            ->where('aet.teacher_id', $from_user_id)
            ->where('aet.role_id', $role_id)
            ->select('rdte.*', 'aets.assign_exam_student_id')
            ->get();

        if ($previousResults->count() > 0) {
            foreach ($previousResults as $prevResult) {
                $newTeacherStudent = DB::table('adm_tran_assign_exam_teacher_student as aets')
                    ->join('adm_tran_assign_exam_teacher as aet', 'aet.assign_exam_teacher_id', '=', 'aets.assign_exam_teacher__id')
                    ->where('aet.exam_schedule_foil_id', $exam_schedule_foil_id)
                    ->where('aet.teacher_id', $to_user_id)
                    ->where('aet.role_id', $role_id)
                    ->where('aets.assign_exam_student_id', $prevResult->assign_exam_student_id)
                    ->select('aets.*')
                    ->first();

                if ($newTeacherStudent) {
                    // Check if result entry already exists
                    $existingResult = DB::table('adm_tran_result_details_tab_entry')
                        ->where('assign_exam_teacher_student_id', $newTeacherStudent->assign_exam_teacher_student_id)
                        ->where('result_details_tab_entry_id', $prevResult->result_details_tab_entry_id)
                        ->first();

                    if (!$existingResult) {
                        DB::table('adm_tran_result_details_tab_entry')->insert([
                            'assign_exam_teacher_student_id'        => $newTeacherStudent->assign_exam_teacher_student_id,
                            'assign_exam_student_id'                => $prevResult->assign_exam_student_id,
                            'examination_id'                        => $exam->examination_id,
                            'exam_configuration_id'                 => $prevResult->exam_configuration_id,
                            'examination_configuration_details_id'  => $prevResult->examination_configuration_details_id,
                            'student_id'                            => $prevResult->student_id,
                            'question_id'                           => $prevResult->question_id,
                            'examination_question_id'               => $prevResult->examination_question_id,
                            'question_type_id'                      => $prevResult->question_type_id,
                            'answer_status'                         => $prevResult->answer_status,
                            'weightage'                             => $prevResult->weightage,
                            'negative_marks'                        => $prevResult->negative_marks,
                            'status'                                => $prevResult->status,
                            'created_by'                            => $to_user_id
                        ]);
                    }
                }
            }
        }

        return true;
    }
}
