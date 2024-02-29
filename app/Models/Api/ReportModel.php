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

    public static function getCourseReport($studentId,$programId,$termId,$courseId)
    {
        $data = [];
        $scoreQuery = DB::select("SELECT t2.examination_id,t2.max_weightage,t3.won_weightage,t3.name,cou.id,cou.term_id,cou.program_id,ec.total_marks,
                            if(ec.total_marks,t3.won_weightage*100/ec.total_marks,t3.won_weightage) as marks_percentage,t3.correct_answer,t3.in_correct_answer,
                            ecd.max_attempt_question - sum(ecd.max_attempt_question) as not_attem,sum(ecd.max_attempt_question) as total_number_question
                            FROM (
                                SELECT t1.examination_id,t1.assign_exam_student_id,max(t1.weightage) as max_weightage
                                FROM (
                                    SELECT rd.examination_id,rd.assign_exam_student_id,sum(rd.weightage) as weightage
                                    FROM `adm_tran_result_details` as rd
                                    GROUP BY rd.examination_id,rd.assign_exam_student_id
                                ) as t1
                                GROUP by t1.examination_id
                            ) as t2
                            JOIN (
                                SELECT rd.examination_id,e.name,e.exam_configuration_id,rd.assign_exam_student_id,sum(rd.weightage) as won_weightage,
                                sum(if(rd.answer_status='c',1,0)) as correct_answer,sum(if(rd.answer_status='i',1,0)) as in_correct_answer-- ,sum(if(rd.answer_status,0,1)) as not_attem
                                ,sum(if(rd.answer_status in('c','p','i'),1,0)) as not_attem_pre
                                FROM `adm_tran_result_details` as rd
                                JOIN adm_tran_examination as e on e.examination_id = rd.examination_id
                                -- JOIN adm_mst_examination_configuration_details as ecd on e.exam_configuration_id = ecd.examination_configuration_id
                                WHERE rd.student_id = ".$studentId."
                                GROUP BY rd.examination_id,rd.assign_exam_student_id
                            ) as t3 on t3.examination_id = t2.examination_id
                            JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = t3.exam_configuration_id
                            JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = ec.examination_configuration_id
                            JOIN (
                                SELECT p3.examination_configuration_id,if(count(distinct new_course_id)>1,'1','0') as problem_status
                                FROM
                                    (
                                        SELECT p2.examination_configuration_id,if(p2.course_id is null,-1,p2.course_id) as new_course_id
                                        FROM `adm_mst_examination_configuration_details` as p1
                                        JOIN adm_mst_examination_configuration_details as p2 on p1.examination_configuration_id = p2.examination_configuration_id
                                        WHERE p1.course_id =".$courseId."
                                        GROUP BY p2.examination_configuration_details_id
                                    ) as p3
                                group by p3.examination_configuration_id
                            ) as chk on chk.examination_configuration_id=ecd.examination_configuration_id and problem_status = 0
                            JOIN courses as cou on cou.id = ecd.course_id
                            WHERE cou.id =".$courseId." AND cou.term_id=".$termId." AND cou.program_id = ".$programId."
                            GROUP by t3.examination_id");
        if(count($scoreQuery) > 0)
        {
            $courseExams = [];
            foreach($scoreQuery as $score)
            {
                $courseExams[] = [
                    'examName' => $score->name,
                    'highestMarks' => $score->max_weightage,
                    'myMarks' => $score->won_weightage,
                    'myMarksPercentage' => round($score->marks_percentage)
                ];
            }
            $data['courseExams'] = $courseExams;
            $overallRecordQuery = DB::select("SELECT sum(t4.correct_answer) as correct_answer,sum(t4.in_correct_answer) as in_correct_answer,
                                            sum(t4.not_attem) as not_attem,sum(t4.total_number_question) as total_number_question
                                            FROM (
                                                SELECT t2.examination_id,t2.student_id,t2.max_weightage,t3.won_weightage,t3.name,cou.id,
                                                cou.term_id,cou.program_id,
                                                if(ec.total_marks,t3.won_weightage*100/ec.total_marks,t3.won_weightage) as marks_percentage,
                                                t3.correct_answer,t3.in_correct_answer,t3.not_attem,sum(ecd.max_attempt_question) as total_number_question
                                                FROM (
                                                    SELECT t1.examination_id,t1.assign_exam_student_id,t1.student_id,max(t1.weightage) as max_weightage
                                                    FROM (
                                                        SELECT rd.examination_id,rd.assign_exam_student_id,sum(rd.weightage) as weightage,rd.student_id
                                                        FROM `adm_tran_result_details` as rd
                                                        GROUP BY rd.examination_id,rd.assign_exam_student_id
                                                    ) as t1
                                                    GROUP by t1.examination_id
                                                ) as t2
                                                JOIN (
                                                    SELECT rd.examination_id,e.name,e.exam_configuration_id,rd.assign_exam_student_id,sum(rd.weightage) as won_weightage,
                                                    sum(if(rd.answer_status='c',1,0)) as correct_answer,
                                                    sum(if(rd.answer_status='i',1,0)) as in_correct_answer,
                                                    sum(if(rd.answer_status,0,1)) as not_attem
                                                    FROM `adm_tran_result_details` as rd
                                                    JOIN adm_tran_examination as e on e.examination_id = rd.examination_id
                                                    WHERE rd.student_id = ".$studentId."
                                                    GROUP BY rd.examination_id,rd.assign_exam_student_id
                                                ) as t3 on t3.examination_id = t2.examination_id
                                                JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = t3.exam_configuration_id
                                                JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = ec.examination_configuration_id
                                                JOIN courses as cou on cou.id = ecd.course_id
                                                WHERE cou.id = ".$courseId." AND cou.term_id = ".$termId." AND cou.program_id = ".$programId."
                                                GROUP by t3.examination_id
                                            ) as t4
                                            GROUP by t4.student_id");
            if(count($overallRecordQuery)>0)
            {
                $data['overallRecords'] = $overallRecordQuery[0];
            }

        }
        return $data;
    }

    public static function getExamLeaderboardReport($studentId,$programId,$termId,$courseId)
    {
        $data = [];
        $examLeaderboardQuery = DB::select("SELECT ROW_NUMBER() OVER(ORDER BY t1.weightage desc) student_rank,t1.*
                                            FROM (
                                                SELECT rd.examination_id,rd.assign_exam_student_id,sum(rd.weightage) as weightage,rd.student_id,
                                                u.fname,u.mname,u.lname,u.full_name
                                                FROM `adm_tran_result_details` as rd
                                                JOIN adm_mst_examination_configuration_details as ecd on rd.examination_configuration_details_id = ecd.examination_configuration_details_id
                                                JOIN (
                                                    SELECT p3.examination_configuration_id,if(count(distinct new_course_id)>1,'1','0') as problem_status
                                                    FROM (
                                                        SELECT p2.examination_configuration_id,if(p2.course_id is null,-1,p2.course_id) as new_course_id
                                                        FROM `adm_mst_examination_configuration_details` as p1
                                                        JOIN adm_mst_examination_configuration_details as p2 on p1.examination_configuration_id = p2.examination_configuration_id
                                                        WHERE p1.course_id =".$courseId."
                                                        GROUP BY p2.examination_configuration_details_id
                                                    ) as p3
                                                    GROUP BY p3.examination_configuration_id
                                                ) as chk on chk.examination_configuration_id=ecd.examination_configuration_id and problem_status = 0
                                                JOIN users as u on u.id = rd.student_id
                                                GROUP BY rd.student_id
                                            ) as t1
                                            JOIN adm_tran_examination as e on e.examination_id = t1.examination_id
                                            JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = e.exam_configuration_id
                                            JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = ec.examination_configuration_id
                                            JOIN (
                                                SELECT p3.examination_configuration_id,if(count(distinct new_course_id)>1,'1','0') as problem_status
                                                FROM (
                                                    SELECT p2.examination_configuration_id,if(p2.course_id is null,-1,p2.course_id) as new_course_id
                                                    FROM `adm_mst_examination_configuration_details` as p1
                                                    JOIN adm_mst_examination_configuration_details as p2 on p1.examination_configuration_id = p2.examination_configuration_id
                                                    WHERE p1.course_id =".$courseId."
                                                    GROUP BY p2.examination_configuration_details_id
                                                ) as p3
                                                GROUP BY p3.examination_configuration_id
                                            ) as chk on chk.examination_configuration_id=ec.examination_configuration_id and problem_status = 0
                                            JOIN courses as cou on cou.id = ecd.course_id
                                            WHERE cou.id =".$courseId." AND cou.term_id=".$termId." AND cou.program_id =".$programId."
                                        ORDER BY student_rank");
        if(count($examLeaderboardQuery)>0)
        {
            $data['examLeaderboardList'] = $examLeaderboardQuery;
        }

        $myExamLeaderboardQuery = DB::select("SELECT t2.*,sum(ecd.total_marks) as total_marks
                                              FROM (
                                                SELECT ROW_NUMBER() OVER(ORDER BY t1.weightage desc) student_rank,t1.*,e.exam_configuration_id
                                                FROM (
                                                    SELECT rd.examination_id,sum(rd.weightage) as weightage,rd.student_id,u.fname,u.mname,u.lname
                                                    FROM `adm_tran_result_details` as rd
                                                    JOIN adm_mst_examination_configuration_details as ecd on rd.examination_configuration_details_id = ecd.examination_configuration_details_id
                                                    JOIN (
                                                        SELECT p3.examination_configuration_id,if(count(distinct new_course_id)>1,'1','0') as problem_status
                                                        FROM (
                                                            SELECT p2.examination_configuration_id,if(p2.course_id is null,-1,p2.course_id) as new_course_id
                                                            FROM `adm_mst_examination_configuration_details` as p1
                                                            JOIN adm_mst_examination_configuration_details as p2 on p1.examination_configuration_id = p2.examination_configuration_id
                                                            WHERE p1.course_id =".$courseId."
                                                            group by p2.examination_configuration_details_id
                                                        ) as p3
                                                        group by p3.examination_configuration_id
                                                    ) as chk on chk.examination_configuration_id=ecd.examination_configuration_id and problem_status = 0
                                                    JOIN users as u on u.id = rd.student_id
                                                    GROUP BY rd.student_id
                                                ) as t1
                                                JOIN adm_tran_examination as e on e.examination_id = t1.examination_id
                                                order by student_rank
                                            ) as t2
                                            JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = t2.exam_configuration_id
                                            JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = ec.examination_configuration_id
                                            JOIN courses as cou on cou.id = ecd.course_id
                                            WHERE cou.id =".$courseId." and cou.term_id=".$termId." and cou.program_id =".$programId." AND t2.student_id = ".$studentId);
        if(count($myExamLeaderboardQuery)>0)
        {
            $data['myExamLeaderboard'] = $myExamLeaderboardQuery[0];
        }

        return $data;
    }

    public static function getAttendanceReport($studentId,$programId,$termId)
    {
        $data = [];
        $attendanceQuery = DB::select('SELECT t1.title,t1.course_code,t1.id,t1.attendence_type,count(t1.date) as total_class,
                                    sum(t1.prasent) as prasent,sum(t1.absent) as absent,sum(t1.no_mark) as no_mark
                                    FROM
                                    (
                                        SELECT r.routine_id,c.title,c.course_code,c.id,sa.attendence_type,
                                        IF(COALESCE(sa.attendence_type) = 1,1,0) prasent,
                                        IF(COALESCE(sa.attendence_type) = 0,1,0) absent,
                                        IF(sa.attendence_type,0,1) no_mark,r.date
                                        FROM `adm_tran_routine` as r
                                        JOIN courses as c on c.id=r.course_id
                                        LEFT JOIN adm_trn_student_attendence as sa on sa.routine_id = r.routine_id AND sa.student_id = '.$studentId.'
                                        WHERE NOW() >= r.`date` and c.program_id = '.$programId.' and c.term_id = '.$termId.'
                                    ) as t1
                                    GROUP BY t1.id');
        if(count($attendanceQuery)>0)
        {
            $data['attendanceLists'] = $attendanceQuery;
        }
        $overallAttendanceQuery = DB::select('SELECT t1.title,t1.course_code,t1.id,t1.attendence_type,count(t1.date) as total_class,
                                            sum(t1.prasent) as prasent,sum(t1.absent) as absent,sum(t1.no_mark) as no_mark
                                            FROM (
                                                SELECT r.routine_id,c.title,c.course_code,c.id,sa.attendence_type,
                                                IF(COALESCE(sa.attendence_type) = 1,1,0) prasent,
                                                IF(COALESCE(sa.attendence_type) = 0,1,0) absent,
                                                IF(sa.attendence_type,0,1) no_mark,r.date
                                                FROM `adm_tran_routine` as r
                                                JOIN courses as c on c.id=r.course_id
                                                LEFT JOIN adm_trn_student_attendence as sa on sa.routine_id = r.routine_id
                                                AND sa.student_id = '.$studentId.'
                                                WHERE NOW() >= r.`date` and c.program_id = '.$programId.' and c.term_id = '.$termId.'
                                            ) as t1');
        if(count($overallAttendanceQuery)>0)
        {
            $data['overallAttendance'] = $overallAttendanceQuery[0];
        }
        return $data;
    }


}
