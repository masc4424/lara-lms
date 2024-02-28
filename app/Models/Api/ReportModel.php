<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use DB;

use App\AssignExamStudentModel;

class ReportModel extends Model
{
    public static function getExaminationReport($examId,$studentId)
    {
        $data = [];
        $examInfoQuery = DB::select("SELECT c.examination_id,IF(c.exam_type = 'e','Examination',IF(c.exam_type = 'q','Quiz', 'Assignment')) AS exam_type,
                                c.start_time,c.end_at,c.name,
                                if(ec.schedule_type='nt','No timer',if(ec.schedule_type='npt' ,'No Pause Time','Pause Time')) as schedule_type,
                                if(ec.exam_template_type='ns','Non-Sectional',if(ec.exam_template_type='st' ,'Sectional With Time','Sectional with out time')) as exam_template_type,
                                ec.duration,sum(cd.pass_marks) as pass_marks,sum(cd.total_marks) as total_marks,sum(cd.max_attempt_question) as max_attempt_question,sum(cd.total_number_question) as total_number_question 
                                FROM
                                adm_tran_examination AS c
                                JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
                                JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id
                                LEFT JOIN courses as c1 on c1.id = cd.course_id
                                LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id
                                WHERE c.examination_id = ".$examId."  group by c.examination_id having c.examination_id is not null Limit 1");
        $checkStudentAttentExam = AssignExamStudentModel::where('examination_id',$examId)->where('student_id',$studentId)->whereNotNull('start_time')->count();
        if(count($examInfoQuery) &&  $checkStudentAttentExam) {
            $data['examInfo'] = $examInfoQuery[0];
            $rankListQuery = DB::Select("SELECT t1.*,ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
                                  FROM(
                                    SELECT u.id ,u.fname ,u.mname ,u.lname ,u.full_name,u.email,u.user_img,ecd.group_name,ec.configuration_name,
                                    sum(COALESCE(rd.weightage)) as get_marks_,sum(COALESCE(rd.negative_marks)) as negative_marks,
                                    sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,
                                    if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
                                    sum(if(rd.answer_status='c',1,0)) as get_correct,sum(if(rd.answer_status='p',1,0))  as get_pertial_incorrect,
                                    sum(if(rd.answer_status in('c','p','i'),1,0)) as attempted,ecd.max_attempt_question as total_question,
                                    sum(if(rd.answer_status='i',1,0))  as get_incorrect,ecd.pass_marks,rd.examination_configuration_details_id,rd.examination_id
                                    FROM `adm_tran_result_details` AS rd
                                    JOIN adm_mst_examination_configuration_details AS ecd ON ecd.examination_configuration_details_id = rd.examination_configuration_details_id
                                    JOIN adm_mst_examination_configuration ec ON ec.examination_configuration_id = ecd.examination_configuration_id
                                    JOIN adm_tran_examination_question AS eq ON eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
                                    JOIN adm_tran_student_examination AS se ON se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
                                    JOIN users as u on u.id=rd.student_id WHERE rd.examination_id = ".$examId."
                                    GROUP BY rd.student_id ORDER BY get_marks DESC) 
                                  as t1");
            if(count($rankListQuery))
            {
                $data['totalRank'] = count($rankListQuery);
                $data['rankLists'] = $rankListQuery;
                $data['highestRank'] = $rankListQuery[0];
                $myRankQuery = DB::Select("SELECT t2.* 
                                          FROM(
                                            SELECT t1.*,ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
                                            FROM(
                                                SELECT u.id ,u.fname ,u.mname ,u.lname ,u.email,ecd.group_name,ec.configuration_name,
                                                sum(COALESCE(rd.weightage)) as get_marks_,sum(COALESCE(rd.negative_marks)) as negative_marks,
                                                sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,
                                                if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
                                                sum(if(rd.answer_status='c',1,0)) as get_correct,sum(if(rd.answer_status='p',1,0)) as get_pertial_correct,
                                                sum(if(rd.answer_status in('c','p','i'),1,0)) as attempted,ecd.max_attempt_question as total_question,
                                                sum(if(rd.answer_status='i',1,0))  as get_incorrect,ecd.pass_marks,rd.examination_configuration_details_id,rd.examination_id
                                                FROM `adm_tran_result_details` AS rd
                                                JOIN adm_mst_examination_configuration_details AS ecd ON ecd.examination_configuration_details_id = rd.examination_configuration_details_id
                                                JOIN adm_mst_examination_configuration ec ON ec.examination_configuration_id = ecd.examination_configuration_id
                                                JOIN adm_tran_examination_question AS eq ON eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
                                                JOIN adm_tran_student_examination AS se ON se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
                                                JOIN users as u on u.id=rd.student_id
                                                WHERE rd.examination_id = ".$examId."
                                                GROUP BY rd.student_id ORDER BY get_marks DESC)
                                            as t1) 
                                          as t2 where t2.id =".$studentId

                );
                if(count($myRankQuery))
                {
                    $data['myRank'] = $myRankQuery[0];
                }
            }
        }
        return $data;
    }



}
