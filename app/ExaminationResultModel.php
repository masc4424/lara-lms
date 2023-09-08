<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use DB;

class ExaminationResultModel extends Model
{
	protected $table = 'adm_tran_examination_result';

	public Static function prepare_student_exam_result($student_id,$examination_id)
	{
		DB::statement("INSERT INTO adm_tran_examination_result(
			examination_id,
			student_id,
			total_question,
			total_correct_ans,
			total_weightage,
			client_id,
			created_by
		)
		SELECT 
			t1.examination_id,
			t1.student_id,
			count(t1.question_id) AS total_question,
			sum(t1.answer_status) AS total_correct_ans,
			sum(t1.weightage) AS total_weightage,
			'1' AS client_id,
			'1' AS created_by
		FROM
		 (
			SELECT
				e.examination_id,
				e.exam_configuration_id,
				se.student_id,qo.question_id,
				q.question_type_id,
				CASE WHEN (q.question_type_id=5 AND find_in_set(ans1,correct_option_value)) THEN 1
        WHEN (q.question_type_id=2 AND (find_in_set(ans1,correct_ans_id) OR find_in_set(ans2,correct_ans_id))) THEN 1
				WHEN (q.question_type_id=1 AND find_in_set(ans1,correct_ans_id) ) THEN 1
        else 0
				END AS answer_status,
				CASE WHEN (q.question_type_id=5 AND find_in_set(ans1,correct_option_value) ) THEN qpq.weightage
        WHEN (q.question_type_id=2 AND (find_in_set(ans1,correct_ans_id) OR find_in_set(ans2,correct_ans_id)) ) THEN qpq.weightage
        WHEN (q.question_type_id=1 AND find_in_set(ans1,correct_ans_id) )  THEN  qpq.weightage
        else 0
    		END AS weightage
			FROM
				`adm_tran_student_examination` AS se
				JOIN adm_tran_question AS q ON q.question_id = se.question_id
				JOIN (
					SELECT 
						question_id,
						group_concat(question_option_id) AS correct_ans_id,
						group_concat(option_value) AS correct_option_value
					FROM
						`adm_tran_question_option`
					WHERE is_correct  = 'on'
          GROUP BY question_id
        ) AS qo ON se.question_id = qo.question_id 
    		JOIN adm_tran_assign_exam_student AS ae ON ae.assign_exam_student_id = se.assign_exam_student_id
    		JOIN adm_tran_examination AS e ON e.examination_id = ae.examination_id
    		JOIN adm_tran_examination_question AS qpq ON qpq.examination_id =e.examination_id AND qpq.question_id = se.question_id
		) AS t1
		WHERE t1.student_id = $student_id AND t1.examination_id = $examination_id
		GROUP BY t1.student_id");	
	}





}