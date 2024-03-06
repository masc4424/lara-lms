<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use DB;

class ExaminationResultDetailsModel extends Model
{
	protected $table = 'adm_tran_result_details';

	public Static function prepare_student_exam_result($assign_exam_student_id)
	{
		DB::statement("INSERT INTO `adm_tran_result_details`(
			`assign_exam_student_id`,
			`examination_id`,
			`exam_configuration_id`,
			`examination_configuration_details_id`,
			`student_id`,
			`question_id`,
			`question_type_id`,
			`answer_status`,
			`weightage`,
			`negative_marks`
	)
	SELECT
		pre_result.*
	FROM
		(
			SELECT
				ae.assign_exam_student_id,
				e.examination_id,
				e.exam_configuration_id,
				se.examination_configuration_details_id,
				se.student_id,
				q.question_id,
				q.question_type_id,
				CASE WHEN CONVERT(CAST(ans1 as BINARY) USING utf8) IS NOT NULL 
                THEN 
				CASE WHEN(
						q.question_type_id IN(5, 7) AND FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_option_value as BINARY) USING utf8))
				) THEN 'c' WHEN(
						q.question_type_id = 2 AND(
								FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) and FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
						)
				) THEN 'c' 

				WHEN(
						q.question_type_id = 2 AND(
								NOT FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) and FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
						)
				) THEN 'p' 
				WHEN(
						q.question_type_id = 2 AND(
								 FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) and NOT FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
						)
				) THEN 'p' 

				WHEN(
						q.question_type_id = 1 AND FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
				) THEN 'c' WHEN(
						q.question_type_id = 3 AND mtch_ans.is_correct = 1
				) THEN 'c' WHEN(
						q.question_type_id = 6 AND aetsm.question_id IS NOT NULL
				) THEN 'c' ELSE 'i'
                END
                ELSE NULL                
				END AS answer_status,
				CASE WHEN(
						q.question_type_id IN(5, 7) AND FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8) ,CONVERT(CAST(correct_option_value as BINARY) USING utf8) )
				) THEN qpq.weightage WHEN(
						q.question_type_id = 2 AND(
								FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) OR FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
						)
				) THEN IF(
						FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) AND FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)),
						qpq.weightage,
						IF(
								ecd.partial_marks IS NOT NULL,
								(
										qpq.weightage *(ecd.partial_marks / 100)
								),
								qpq.weightage
						)
				) WHEN(
						q.question_type_id = 1 AND FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
				) THEN qpq.weightage WHEN(
						q.question_type_id = 3 AND mtch_ans.is_correct = 1
				) THEN qpq.weightage WHEN(
						q.question_type_id = 6 AND aetsm.question_id IS NOT NULL
				) THEN aetsm.marks ELSE 0
				END AS weightage,
				CASE WHEN(
						q.question_type_id IN(5, 7) AND ! FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_option_value as BINARY) USING utf8))
				) THEN IF(
						ecd.negative_marks IS NOT NULL,
						qpq.weightage *(ecd.negative_marks / 100),
						0
				) WHEN(
						q.question_type_id = 2 AND(
								! FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) AND ! FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
						)
				) THEN IF(
						ecd.negative_marks IS NOT NULL,
						qpq.weightage *(ecd.negative_marks / 100),
						0
				) WHEN(
						q.question_type_id = 1 AND ! FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
				) THEN IF(
						ecd.negative_marks IS NOT NULL,
						qpq.weightage *(ecd.negative_marks / 100),
						0
				) WHEN(
						q.question_type_id = 3 AND mtch_ans.is_correct = 0
				) THEN IF(
						ecd.negative_marks IS NOT NULL,
						qpq.weightage *(ecd.negative_marks / 100),
						0
				) WHEN(q.question_type_id = 6) THEN 0 ELSE 0
				END AS negative_marks
			FROM
				`adm_tran_student_examination` AS se
				JOIN adm_tran_question AS q ON q.question_id = se.question_id
				LEFT JOIN(
					SELECT
							question_id,
							GROUP_CONCAT(question_option_id) AS correct_ans_id,
							GROUP_CONCAT(option_value) AS correct_option_value
					FROM
							`adm_tran_question_option`
					WHERE
							is_correct = 'on'
					GROUP BY
							question_id
			) AS qo
			ON se.question_id = qo.question_id
			JOIN adm_tran_assign_exam_student AS ae ON ae.assign_exam_student_id = se.assign_exam_student_id
			JOIN adm_tran_examination AS e ON e.examination_id = ae.examination_id
			JOIN adm_tran_examination_question AS qpq ON qpq.examination_id = e.examination_id AND qpq.question_id = se.question_id
			LEFT JOIN(
				SELECT
						`question_id`,
						`student_id`,
						`assign_exam_student_id`,
						IF(
								MAX(
										IF(
												left_ans_option_id != right_ans_option_id,
												1,
												0
										)
								) = 1,
								0,
								1
						) AS is_correct
				FROM
					`adm_tran_student_examination_matching_option`
				GROUP BY
					`question_id`,
					`student_id`,
					`assign_exam_student_id`
				) AS mtch_ans
				ON
						mtch_ans.`question_id` = se.question_id AND se.student_id = mtch_ans.student_id AND mtch_ans.assign_exam_student_id = se.assign_exam_student_id
				LEFT JOIN adm_mst_examination_configuration_details AS ecd
				ON
						ecd.examination_configuration_details_id = se.examination_configuration_details_id
				LEFT JOIN adm_tran_assign_exam_teacher_student AS aets
				ON
						aets.assign_exam_student_id = se.assign_exam_student_id
				LEFT JOIN adm_tran_assign_exam_teacher_student_marks AS aetsm
				ON
						aetsm.assign_exam_teacher_student_id = aets.assign_exam_teacher_student_id AND aetsm.question_id = se.question_id
				WHERE
						ae.assign_exam_student_id = $assign_exam_student_id
				) AS pre_result
				LEFT JOIN adm_tran_result_details AS rd
				ON
						rd.examination_id = pre_result.examination_id AND rd.exam_configuration_id = pre_result.exam_configuration_id AND rd.examination_configuration_details_id = pre_result.examination_configuration_details_id AND rd.student_id = pre_result.student_id AND rd.question_id = pre_result.question_id
				WHERE
		rd.result_details_id IS NULL");	
	}





	/*Prepare Exam Result*/

	public Static function prepare_exam_result($examination_id)
	{
		DB::statement("INSERT INTO `adm_tran_result_details`(
			`assign_exam_student_id`,
			`examination_id`,
			`exam_configuration_id`,
			`examination_configuration_details_id`,
			`student_id`,
			`question_id`,
			`question_type_id`,
			`answer_status`,
			`weightage`,
			`negative_marks`
	)
	SELECT
		pre_result.*
	FROM
		(
			SELECT
				ae.assign_exam_student_id,
				e.examination_id,
				e.exam_configuration_id,
				se.examination_configuration_details_id,
				se.student_id,
				q.question_id,
				q.question_type_id,
				CASE WHEN CONVERT(CAST(ans1 as BINARY) USING utf8) IS NOT NULL 
                THEN 
				CASE WHEN(
						q.question_type_id IN(5, 7) AND FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_option_value as BINARY) USING utf8))
				) THEN 'c' WHEN(
						q.question_type_id = 2 AND(
								FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) and FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
						)
				) THEN 'c' 

				WHEN(
						q.question_type_id = 2 AND(
								NOT FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) and FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
						)
				) THEN 'p' 
				WHEN(
						q.question_type_id = 2 AND(
								 FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) and NOT FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
						)
				) THEN 'p' 

				WHEN(
						q.question_type_id = 1 AND FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
				) THEN 'c' WHEN(
						q.question_type_id = 3 AND mtch_ans.is_correct = 1
				) THEN 'c' WHEN(
						q.question_type_id = 6 AND aetsm.question_id IS NOT NULL
				) THEN 'c' ELSE 'i'
                END
                ELSE NULL                
				END AS answer_status,
				CASE WHEN(
						q.question_type_id IN(5, 7) AND FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8) ,CONVERT(CAST(correct_option_value as BINARY) USING utf8) )
				) THEN qpq.weightage WHEN(
						q.question_type_id = 2 AND(
								FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) OR FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
						)
				) THEN IF(
						FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) AND FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)),
						qpq.weightage,
						IF(
								ecd.partial_marks IS NOT NULL,
								(
										qpq.weightage *(ecd.partial_marks / 100)
								),
								qpq.weightage
						)
				) WHEN(
						q.question_type_id = 1 AND FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
				) THEN qpq.weightage WHEN(
						q.question_type_id = 3 AND mtch_ans.is_correct = 1
				) THEN qpq.weightage WHEN(
						q.question_type_id = 6 AND aetsm.question_id IS NOT NULL
				) THEN aetsm.marks ELSE 0
				END AS weightage,
				CASE WHEN(
						q.question_type_id IN(5, 7) AND ! FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_option_value as BINARY) USING utf8))
				) THEN IF(
						ecd.negative_marks IS NOT NULL,
						qpq.weightage *(ecd.negative_marks / 100),
						0
				) WHEN(
						q.question_type_id = 2 AND(
								! FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8)) AND ! FIND_IN_SET(CONVERT(CAST(ans2 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
						)
				) THEN IF(
						ecd.negative_marks IS NOT NULL,
						qpq.weightage *(ecd.negative_marks / 100),
						0
				) WHEN(
						q.question_type_id = 1 AND ! FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_ans_id as BINARY) USING utf8))
				) THEN IF(
						ecd.negative_marks IS NOT NULL,
						qpq.weightage *(ecd.negative_marks / 100),
						0
				) WHEN(
						q.question_type_id = 3 AND mtch_ans.is_correct = 0
				) THEN IF(
						ecd.negative_marks IS NOT NULL,
						qpq.weightage *(ecd.negative_marks / 100),
						0
				) WHEN(q.question_type_id = 6) THEN 0 ELSE 0
				END AS negative_marks
			FROM
				`adm_tran_student_examination` AS se
				JOIN adm_tran_question AS q ON q.question_id = se.question_id
				LEFT JOIN(
					SELECT
							question_id,
							GROUP_CONCAT(question_option_id) AS correct_ans_id,
							GROUP_CONCAT(option_value) AS correct_option_value
					FROM
							`adm_tran_question_option`
					WHERE
							is_correct = 'on'
					GROUP BY
							question_id
			) AS qo
			ON se.question_id = qo.question_id
			JOIN adm_tran_assign_exam_student AS ae ON ae.assign_exam_student_id = se.assign_exam_student_id
			JOIN adm_tran_examination AS e ON e.examination_id = ae.examination_id
			JOIN adm_tran_examination_question AS qpq ON qpq.examination_id = e.examination_id AND qpq.question_id = se.question_id
			LEFT JOIN(
				SELECT
						`question_id`,
						`student_id`,
						`assign_exam_student_id`,
						IF(
								MAX(
										IF(
												left_ans_option_id != right_ans_option_id,
												1,
												0
										)
								) = 1,
								0,
								1
						) AS is_correct
				FROM
					`adm_tran_student_examination_matching_option`
				GROUP BY
					`question_id`,
					`student_id`,
					`assign_exam_student_id`
				) AS mtch_ans
				ON
						mtch_ans.`question_id` = se.question_id AND se.student_id = mtch_ans.student_id AND mtch_ans.assign_exam_student_id = se.assign_exam_student_id
				LEFT JOIN adm_mst_examination_configuration_details AS ecd
				ON
						ecd.examination_configuration_details_id = se.examination_configuration_details_id
				LEFT JOIN adm_tran_assign_exam_teacher_student AS aets
				ON
						aets.assign_exam_student_id = se.assign_exam_student_id
				LEFT JOIN adm_tran_assign_exam_teacher_student_marks AS aetsm
				ON
						aetsm.assign_exam_teacher_student_id = aets.assign_exam_teacher_student_id AND aetsm.question_id = se.question_id
				WHERE
						ae.examination_id = $examination_id
				) AS pre_result
				LEFT JOIN adm_tran_result_details AS rd
				ON
						rd.examination_id = pre_result.examination_id AND rd.exam_configuration_id = pre_result.exam_configuration_id AND rd.examination_configuration_details_id = pre_result.examination_configuration_details_id AND rd.student_id = pre_result.student_id AND rd.question_id = pre_result.question_id
				WHERE
		rd.result_details_id IS NULL");

		DB::statement("update adm_tran_assign_exam_student as aes  set aes.is_result_publish = 'y' WHERE  aes.examination_id ='".$examination_id."'");

		DB::statement("update  adm_tran_examination  set result_process_status = 'c' WHERE  examination_id ='".$examination_id."'");

		//DB::statement("update  adm_tran_examination  set result_process_status = 'c' WHERE  examination_id ='".$examination_id."'");	
	}


}