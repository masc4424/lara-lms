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
		rd.result_details_id IS NULL;








		INSERT INTO `adm_tran_student_examination_final`(
   `examination_configuration_details_id`, `assign_exam_student_id`, `student_id`, `sequence_number`, `question_id`, `is_student_answered`, `ans1`, `ans2`, `ans3`, `ans4`, `ans5`, `desc_ans1`, `desc_ans2`, `doc_ans1`, `doc_ans2`, `student_remark`, `teacher_remark`, `created_by`, `created_at`, `updated_by`, `updated_at`)
SELECT 

se.`examination_configuration_details_id`, se.`assign_exam_student_id`, se.`student_id`, se.`sequence_number`, se.`question_id`, se.`is_student_answered`, se.`ans1`, se.`ans2`, se.`ans3`, se.`ans4`, se.`ans5`, se.`desc_ans1`, se.`desc_ans2`, se.`doc_ans1`, se.`doc_ans2`, se.`student_remark`, se.`teacher_remark`, se.`created_by`, se.`created_at`, se.`updated_by`, se.`updated_at`

FROM
	adm_tran_student_examination as se
    JOIN `adm_tran_assign_exam_student` as aes on se.assign_exam_student_id = aes.assign_exam_student_id and  aes.`assign_exam_student_id` = $assign_exam_student_id;
    
 DELETE
   se.*
FROM
	adm_tran_student_examination as se
    JOIN `adm_tran_assign_exam_student` as aes on se.assign_exam_student_id = aes.assign_exam_student_id and  aes.`assign_exam_student_id` = $assign_exam_student_id;


INSERT INTO `adm_tran_student_examination_option_final`(
  `assign_exam_student_id`,`student_id`,`sequence_number`,`question_id`,`question_option_id`,`created_by`,`created_at`,`updated_by`,`updated_at`)

select
   se.`assign_exam_student_id`, se.`student_id`, se.`sequence_number`, se.`question_id`, se.`question_option_id`, se.`created_by`, se.`created_at`, se.`updated_by`, se.`updated_at`
   
FROM
	adm_tran_student_examination_option as se
    JOIN `adm_tran_assign_exam_student` as aes on se.assign_exam_student_id = aes.assign_exam_student_id and  aes.`assign_exam_student_id` = $assign_exam_student_id;
    
 DELETE
   se.*
FROM
	adm_tran_student_examination_option as se
    JOIN `adm_tran_assign_exam_student` as aes on se.assign_exam_student_id = aes.assign_exam_student_id and  aes.`assign_exam_student_id` = $assign_exam_student_id;




		");

		DB::statement("update adm_tran_assign_exam_student as aes  set aes.is_result_publish = 'y' WHERE  aes.assign_exam_student_id ='".$assign_exam_student_id."'");

		//DB::statement("update  adm_tran_examination  set result_process_status = 'c' WHERE  assign_exam_student_id ='".$assign_exam_student_id."'");

		//DB::statement("update  adm_tran_examination  set result_process_status = 'c' WHERE  examination_id ='".$examination_id."'");	
		//dd(1234);
		DB::statement("DELETE
							    igb.*
							FROM
							    adm_tran_ind_grade_book AS igb
							JOIN(
							    SELECT
							        rd.`examination_id`,
							        rd.assign_exam_student_id,
							        aes.student_id,
							        ec.integrated_course_id,
							        ec.total_marks,
							        SUM(rd.weightage) AS get_score,
							        ec.client_id,
							        ec.client_id AS created_by
							    FROM
							        `adm_tran_result_details` AS rd
							    JOIN adm_mst_examination_configuration AS ec
							    ON
							        ec.examination_configuration_id = rd.exam_configuration_id
							    JOIN adm_tran_assign_exam_student AS aes
							    ON
							        aes.assign_exam_student_id = rd.assign_exam_student_id
							    WHERE
							        rd.assign_exam_student_id = $assign_exam_student_id
							    GROUP BY
							        rd.assign_exam_student_id
							) AS t1
							ON
							    t1.examination_id = igb.examination_id AND t1.student_id = igb.student_id AND t1.integrated_course_id = igb.course_id;
							INSERT INTO `adm_tran_ind_grade_book`(
							    `examination_id`,
							    `student_id`,
							    `course_id`,
							    `total_marks`,
							    `get_score`,
							    `client_id`,
							    `created_by`
							)
							SELECT
							    rd.`examination_id`,
							    aes.student_id,
							    ec.integrated_course_id,
							    ec.total_marks,
							    SUM(rd.weightage) AS get_score,
							    ec.client_id,
							    ec.client_id
							FROM
							    `adm_tran_result_details` AS rd
							JOIN adm_mst_examination_configuration AS ec
							ON
							    ec.examination_configuration_id = rd.exam_configuration_id
							JOIN adm_tran_assign_exam_student AS aes
							ON
							    aes.assign_exam_student_id = rd.assign_exam_student_id
							WHERE
							    rd.assign_exam_student_id = $assign_exam_student_id
							GROUP BY
							    rd.assign_exam_student_id











		");	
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
		rd.result_details_id IS NULL;




		INSERT INTO `adm_tran_student_examination_final`(
   `examination_configuration_details_id`, `assign_exam_student_id`, `student_id`, `sequence_number`, `question_id`, `is_student_answered`, `ans1`, `ans2`, `ans3`, `ans4`, `ans5`, `desc_ans1`, `desc_ans2`, `doc_ans1`, `doc_ans2`, `student_remark`, `teacher_remark`, `created_by`, `created_at`, `updated_by`, `updated_at`)
SELECT 

se.`examination_configuration_details_id`, se.`assign_exam_student_id`, se.`student_id`, se.`sequence_number`, se.`question_id`, se.`is_student_answered`, se.`ans1`, se.`ans2`, se.`ans3`, se.`ans4`, se.`ans5`, se.`desc_ans1`, se.`desc_ans2`, se.`doc_ans1`, se.`doc_ans2`, se.`student_remark`, se.`teacher_remark`, se.`created_by`, se.`created_at`, se.`updated_by`, se.`updated_at`

FROM
	adm_tran_student_examination as se
    JOIN `adm_tran_assign_exam_student` as aes on se.assign_exam_student_id = aes.assign_exam_student_id and  aes.`examination_id` = $examination_id;
    
 DELETE
   se.*
FROM
	adm_tran_student_examination as se
    JOIN `adm_tran_assign_exam_student` as aes on se.assign_exam_student_id = aes.assign_exam_student_id and  aes.`examination_id` = $examination_id;


INSERT INTO `adm_tran_student_examination_option_final`(
  `assign_exam_student_id`,`student_id`,`sequence_number`,`question_id`,`question_option_id`,`created_by`,`created_at`,`updated_by`,`updated_at`)

select
   se.`assign_exam_student_id`, se.`student_id`, se.`sequence_number`, se.`question_id`, se.`question_option_id`, se.`created_by`, se.`created_at`, se.`updated_by`, se.`updated_at`
   
FROM
	adm_tran_student_examination_option as se
    JOIN `adm_tran_assign_exam_student` as aes on se.assign_exam_student_id = aes.assign_exam_student_id and  aes.`examination_id` = $examination_id;
    
 DELETE
   se.*
FROM
	adm_tran_student_examination_option as se
    JOIN `adm_tran_assign_exam_student` as aes on se.assign_exam_student_id = aes.assign_exam_student_id and  aes.`examination_id` = $examination_id;




		");

		DB::statement("update adm_tran_assign_exam_student as aes  set aes.is_result_publish = 'y' WHERE  aes.examination_id ='".$examination_id."'");

		DB::statement("update  adm_tran_examination  set result_process_status = 'c' WHERE  examination_id ='".$examination_id."'");

		//DB::statement("update  adm_tran_examination  set result_process_status = 'c' WHERE  examination_id ='".$examination_id."'");	
	
		DB::statement("DELETE
							    igb.*
							FROM
							    adm_tran_ind_grade_book AS igb
							JOIN(
							    SELECT
							        rd.`examination_id`,
							        aes.student_id,
							        ec.integrated_course_id,
							        ec.total_marks,
							        SUM(rd.weightage) AS get_score,
							        ec.client_id,
							        ec.client_id AS created_by
							    FROM
							        `adm_tran_result_details` AS rd
							    JOIN adm_mst_examination_configuration AS ec
							    ON
							        ec.examination_configuration_id = rd.exam_configuration_id
							    JOIN adm_tran_assign_exam_student AS aes
							    ON
							        aes.assign_exam_student_id = rd.assign_exam_student_id
							    WHERE
							        rd.examination_id = $examination_id
							    GROUP BY
							        rd.assign_exam_student_id
							) AS t1
							ON
							    t1.examination_id = igb.examination_id AND t1.student_id = igb.student_id AND t1.integrated_course_id = igb.course_id;
							INSERT INTO `adm_tran_ind_grade_book`(
							    `examination_id`,
							    `student_id`,
							    `course_id`,
							    `total_marks`,
							    `get_score`,
							    `client_id`,
							    `created_by`
							)
							SELECT
							    rd.`examination_id`,
							    aes.student_id,
							    ec.integrated_course_id,
							    ec.total_marks,
							    SUM(rd.weightage) AS get_score,
							    ec.client_id,
							    ec.client_id
							FROM
							    `adm_tran_result_details` AS rd
							JOIN adm_mst_examination_configuration AS ec
							ON
							    ec.examination_configuration_id = rd.exam_configuration_id
							JOIN adm_tran_assign_exam_student AS aes
							ON
							    aes.assign_exam_student_id = rd.assign_exam_student_id
							WHERE
							    rd.examination_id = $examination_id
							GROUP BY
							    rd.assign_exam_student_id");
	}

	public Static function re_process_prepare_exam_result($examination_id)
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
				`adm_tran_student_examination_final` AS se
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
					`adm_tran_student_examination_matching_option_final`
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
		rd.result_details_id IS NULL;


		");

		DB::statement("update adm_tran_assign_exam_student as aes  set aes.is_result_publish = 'y' WHERE  aes.examination_id ='".$examination_id."'");

		DB::statement("update  adm_tran_examination  set result_process_status = 'c' WHERE  examination_id ='".$examination_id."'");

		//DB::statement("update  adm_tran_examination  set result_process_status = 'c' WHERE  examination_id ='".$examination_id."'");

		DB::statement("DELETE
							    igb.*
							FROM
							    adm_tran_ind_grade_book AS igb
							JOIN(
							    SELECT
							        rd.`examination_id`,
							        aes.student_id,
							        ec.integrated_course_id,
							        ec.total_marks,
							        SUM(rd.weightage) AS get_score,
							        ec.client_id,
							        ec.client_id AS created_by
							    FROM
							        `adm_tran_result_details` AS rd
							    JOIN adm_mst_examination_configuration AS ec
							    ON
							        ec.examination_configuration_id = rd.exam_configuration_id
							    JOIN adm_tran_assign_exam_student AS aes
							    ON
							        aes.assign_exam_student_id = rd.assign_exam_student_id
							    WHERE
							        rd.examination_id = $examination_id
							    GROUP BY
							        rd.assign_exam_student_id
							) AS t1
							ON
							    t1.examination_id = igb.examination_id AND t1.student_id = igb.student_id AND t1.integrated_course_id = igb.course_id;
							INSERT INTO `adm_tran_ind_grade_book`(
							    `examination_id`,
							    `student_id`,
							    `course_id`,
							    `total_marks`,
							    `get_score`,
							    `client_id`,
							    `created_by`
							)
							SELECT
							    rd.`examination_id`,
							    aes.student_id,
							    ec.integrated_course_id,
							    ec.total_marks,
							    SUM(rd.weightage) AS get_score,
							    ec.client_id,
							    ec.client_id
							FROM
							    `adm_tran_result_details` AS rd
							JOIN adm_mst_examination_configuration AS ec
							ON
							    ec.examination_configuration_id = rd.exam_configuration_id
							JOIN adm_tran_assign_exam_student AS aes
							ON
							    aes.assign_exam_student_id = rd.assign_exam_student_id
							WHERE
							    rd.examination_id = $examination_id
							GROUP BY
							    rd.assign_exam_student_id");
		
	}


}

