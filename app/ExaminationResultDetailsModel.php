<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use DB;

class ExaminationResultDetailsModel extends Model
{
	protected $table = 'adm_tran_result_details';
	protected $primaryKey = 'result_details_id';

	protected $fillable = [
        'assign_exam_student_id',
        'examination_id',
        'exam_configuration_id',
        'examination_configuration_details_id',
        'student_id',
        'question_id',
        'question_type_id',
        'answer_status',
        'weightage',
        'negative_marks',
        'status',
        'created_by',
        'updated_by',
    ];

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
                OR CONVERT(CAST(ans2 as BINARY) USING utf8) IS NOT NULL
                OR CONVERT(CAST(ans3 as BINARY) USING utf8) IS NOT NULL
                OR CONVERT(CAST(ans4 as BINARY) USING utf8) IS NOT NULL
                OR CONVERT(CAST(ans5 as BINARY) USING utf8) IS NOT NULL
                THEN 
				CASE WHEN(
						q.question_type_id IN(5, 7) AND FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_option_value as BINARY) USING utf8))
				) THEN 'c' WHEN(
						 q.question_type_id = 2 AND(

                CONVERT(
                CAST(ans1 AS BINARY) USING utf8mb4
                ) IS NOT NULL
                OR 
                CONVERT(
                CAST(ans2 AS BINARY) USING utf8mb4
                ) IS NOT NULL
                OR
                CONVERT(
                CAST(ans3 AS BINARY) USING utf8mb4
                ) IS NOT NULL
                OR
                CONVERT(
                CAST(ans4 AS BINARY) USING utf8mb4
                ) IS NOT NULL
                OR
                CONVERT(
                CAST(ans5 AS BINARY) USING utf8mb4
                ) IS NOT NULL

             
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





		UPDATE 
 adm_tran_result_details as frd
 JOIN(
SELECT t3.*,pmrd.weightage as pm_weightage,(if( pmrd.weightage>0,t3.weightage * pmrd.weightage/100,0)) as final_get_marks ,(if( pmrd.weightage<0,-1*(t3.weightage * pmrd.weightage/100),0)) as final_get_negetive_marks 
FROM
(

SELECT t2.*
,(t2.num_give_ans - t2.indi_currect_give_ans) as indi_incurrect_give_ans
,case when t2.indi_currect_give_ans = 0 THEN 'i'
 when t2.indi_currect_give_ans = t2.num_correct_op and (t2.num_give_ans - t2.indi_currect_give_ans)  = 0 THEN 'c'
 ELSE 'p' 
end as ans_status

FROM(
SELECT t1.*
,(
   if(t1.ans1 is NOT null AND
    FIND_IN_SET(
            CONVERT(
                CAST(t1.ans1 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(t1.correct_ans_id AS BINARY) USING utf8mb4
            )),1,0
        ) 
      + 
      if(t1.ans2 is NOT null AND
    FIND_IN_SET(
            CONVERT(
                CAST(t1.ans2 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(t1.correct_ans_id AS BINARY) USING utf8mb4
            )),1,0
        )
    +
     if(t1.ans3 is NOT null AND
    FIND_IN_SET(
            CONVERT(
                CAST(t1.ans3 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(t1.correct_ans_id AS BINARY) USING utf8mb4
            )),1,0
        ) 
      + 
     if(t1.ans4 is NOT null AND
    FIND_IN_SET(
            CONVERT(
                CAST(t1.ans4 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(t1.correct_ans_id AS BINARY) USING utf8mb4
            )),1,0
        ) 
      + 
     if(t1.ans5 is NOT null AND
    FIND_IN_SET(
            CONVERT(
                CAST(t1.ans5 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(t1.correct_ans_id AS BINARY) USING utf8mb4
            )),1,0
        ) 
      
         ) as indi_currect_give_ans
      

FROM(

SELECT
    rd.`result_details_id`,
    rd.assign_exam_student_id,
    rd.examination_id,
    rd.exam_configuration_id,
    rd.examination_configuration_details_id,
    ecd.partial_marks,
    eq.weightage,
    se.question_id
    ,count(qo.question_option_id) as num_option
    ,sum(if(qo.is_correct = 'on',1,0)) as num_correct_op
    ,(if(se.ans1 is not null,1,0)+if(se.ans2 is not null,1,0)+if(se.ans3 is not null,1,0)+if(se.ans4 is not null,1,0)+if(se.ans5 is not null,1,0)) as num_give_ans
    ,se.ans1,se.ans2,se.ans3,se.ans4,se.ans5,
    GROUP_CONCAT(IF(qo.is_correct = 'on',question_option_id,NULL)) AS correct_ans_id
    
    
FROM
    `adm_tran_result_details` as rd
    JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_details_id = rd.examination_configuration_details_id
    JOIN adm_tran_student_examination as se on se.assign_exam_student_id = rd.assign_exam_student_id and se.question_id = rd.question_id and se.examination_configuration_details_id = rd.examination_configuration_details_id
    JOIN adm_tran_examination_question as eq on eq.question_id = rd.question_id and eq.examination_id = rd.examination_id and rd.examination_configuration_details_id = eq.examination_configuration_details_id
    JOIN adm_tran_question as q on rd.question_id = q.question_id and q.question_type_id = 2
    JOIN adm_tran_question_option as qo on qo.question_id = q.question_id
WHERE
    rd.`answer_status` = 'p' and rd.assign_exam_student_id=".$assign_exam_student_id."
    GROUP by rd.result_details_id) as t1
    ) as t2
    
    ) as t3
    
    
    JOIN adm_mst_partial_mark_rules_details as pmrd on pmrd.partial_mark_rules_id = t3.partial_marks and 
    CASE when t3.indi_incurrect_give_ans > 0 THEN   pmrd.num_correct_op = t3.num_correct_op and pmrd.indi_current_given_ans =0 
    ELSE
      pmrd.num_correct_op = t3.num_correct_op and pmrd.indi_current_given_ans = t3.indi_currect_give_ans and pmrd.indi_incurrent_given_ans = 0
    END
) as t5 on frd.result_details_id = t5.result_details_id
SET frd.weightage = t5.final_get_marks , frd.negative_marks = t5.final_get_negetive_marks , frd.answer_status = t5.ans_status;    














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

	// Note: result process status will be update examination_lesson_plan_schedule table - (Satyajit)

	public Static function prepare_exam_result($examination_id, $examination_lesson_plan_schedule_id = null)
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
				`created_by`,
				negative_marks
		)
 
			SELECT
					rdte.`assign_exam_student_id`,
					rdte.`examination_id`,
					rdte.`exam_configuration_id`,
					rdte.`examination_configuration_details_id`,
					rdte.`student_id`,
					rdte.`question_id`,
					rdte.`question_type_id`,
					rdte.`answer_status`,
					rdte.`weightage`,
					rdte.`created_by`,
					0 as negative_marks
			FROM
					`adm_tran_result_details_tab_entry` as rdte
					LEFT JOIN adm_tran_result_details as rd on
					rd.assign_exam_student_id=rdte.assign_exam_student_id
				AND rd.question_id=rdte.question_id
					where rdte.examination_id = ".$examination_id." and rd.result_details_id is null;");
		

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
                OR CONVERT(CAST(ans2 as BINARY) USING utf8) IS NOT NULL
                OR CONVERT(CAST(ans3 as BINARY) USING utf8) IS NOT NULL
                OR CONVERT(CAST(ans4 as BINARY) USING utf8) IS NOT NULL
                OR CONVERT(CAST(ans5 as BINARY) USING utf8) IS NOT NULL
                THEN 
				CASE WHEN(
						q.question_type_id IN(5, 7) AND FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_option_value as BINARY) USING utf8))
				) THEN 'c' WHEN(
						           q.question_type_id = 2 AND(

                CONVERT(
                CAST(ans1 AS BINARY) USING utf8mb4
                ) IS NOT NULL
                OR 
                CONVERT(
                CAST(ans2 AS BINARY) USING utf8mb4
                ) IS NOT NULL
                OR
                CONVERT(
                CAST(ans3 AS BINARY) USING utf8mb4
                ) IS NOT NULL
                OR
                CONVERT(
                CAST(ans4 AS BINARY) USING utf8mb4
                ) IS NOT NULL
                OR
                CONVERT(
                CAST(ans5 AS BINARY) USING utf8mb4
                ) IS NOT NULL

             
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




		UPDATE 
 adm_tran_result_details as frd
 JOIN(
SELECT t3.*,pmrd.weightage as pm_weightage,(if( pmrd.weightage>0,t3.weightage * pmrd.weightage/100,0)) as final_get_marks ,(if( pmrd.weightage<0,-1*(t3.weightage * pmrd.weightage/100),0)) as final_get_negetive_marks 
FROM
(

SELECT t2.*
,(t2.num_give_ans - t2.indi_currect_give_ans) as indi_incurrect_give_ans
,case when t2.indi_currect_give_ans = 0 THEN 'i'
 when t2.indi_currect_give_ans = t2.num_correct_op and (t2.num_give_ans - t2.indi_currect_give_ans)  = 0 THEN 'c'
 ELSE 'p' 
end as ans_status

FROM(
SELECT t1.*
,(
   if(t1.ans1 is NOT null AND
    FIND_IN_SET(
            CONVERT(
                CAST(t1.ans1 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(t1.correct_ans_id AS BINARY) USING utf8mb4
            )),1,0
        ) 
      + 
      if(t1.ans2 is NOT null AND
    FIND_IN_SET(
            CONVERT(
                CAST(t1.ans2 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(t1.correct_ans_id AS BINARY) USING utf8mb4
            )),1,0
        )
    +
     if(t1.ans3 is NOT null AND
    FIND_IN_SET(
            CONVERT(
                CAST(t1.ans3 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(t1.correct_ans_id AS BINARY) USING utf8mb4
            )),1,0
        ) 
      + 
     if(t1.ans4 is NOT null AND
    FIND_IN_SET(
            CONVERT(
                CAST(t1.ans4 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(t1.correct_ans_id AS BINARY) USING utf8mb4
            )),1,0
        ) 
      + 
     if(t1.ans5 is NOT null AND
    FIND_IN_SET(
            CONVERT(
                CAST(t1.ans5 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(t1.correct_ans_id AS BINARY) USING utf8mb4
            )),1,0
        ) 
      
         ) as indi_currect_give_ans
      

FROM(

SELECT
    rd.`result_details_id`,
    rd.assign_exam_student_id,
    rd.examination_id,
    rd.exam_configuration_id,
    rd.examination_configuration_details_id,
    ecd.partial_marks,
    eq.weightage,
    se.question_id
    ,count(qo.question_option_id) as num_option
    ,sum(if(qo.is_correct = 'on',1,0)) as num_correct_op
    ,(if(se.ans1 is not null,1,0)+if(se.ans2 is not null,1,0)+if(se.ans3 is not null,1,0)+if(se.ans4 is not null,1,0)+if(se.ans5 is not null,1,0)) as num_give_ans
    ,se.ans1,se.ans2,se.ans3,se.ans4,se.ans5,
    GROUP_CONCAT(IF(qo.is_correct = 'on',question_option_id,NULL)) AS correct_ans_id
    
    
FROM
    `adm_tran_result_details` as rd
    JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_details_id = rd.examination_configuration_details_id
    JOIN adm_tran_student_examination as se on se.assign_exam_student_id = rd.assign_exam_student_id and se.question_id = rd.question_id and se.examination_configuration_details_id = rd.examination_configuration_details_id
    JOIN adm_tran_examination_question as eq on eq.question_id = rd.question_id and eq.examination_id = rd.examination_id and rd.examination_configuration_details_id = eq.examination_configuration_details_id
    JOIN adm_tran_question as q on rd.question_id = q.question_id and q.question_type_id = 2
    JOIN adm_tran_question_option as qo on qo.question_id = q.question_id
WHERE
    rd.`answer_status` = 'p' and rd.examination_id=".$examination_id."
    GROUP by rd.result_details_id) as t1
    ) as t2
    
    ) as t3
    
    
    JOIN adm_mst_partial_mark_rules_details as pmrd on pmrd.partial_mark_rules_id = t3.partial_marks and 
    CASE when t3.indi_incurrect_give_ans > 0 THEN   pmrd.num_correct_op = t3.num_correct_op and pmrd.indi_current_given_ans =0 
    ELSE
      pmrd.num_correct_op = t3.num_correct_op and pmrd.indi_current_given_ans = t3.indi_currect_give_ans and pmrd.indi_incurrent_given_ans = 0
    END
) as t5 on frd.result_details_id = t5.result_details_id
SET frd.weightage = t5.final_get_marks , frd.negative_marks = t5.final_get_negetive_marks , frd.answer_status = t5.ans_status;    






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
		
		DB::statement("update  adm_tran_examination_lesson_plan_schedule  set result_process_status = 'c' WHERE  examination_id ='".$examination_id."'");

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

	// Note: result process status will be update examination_lesson_plan_schedule table - (Satyajit)
	public Static function re_process_prepare_exam_result($examination_id,$examination_lesson_plan_schedule_id = null)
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
                OR CONVERT(CAST(ans2 as BINARY) USING utf8) IS NOT NULL
                OR CONVERT(CAST(ans3 as BINARY) USING utf8) IS NOT NULL
                OR CONVERT(CAST(ans4 as BINARY) USING utf8) IS NOT NULL
                OR CONVERT(CAST(ans5 as BINARY) USING utf8) IS NOT NULL
                THEN 
				CASE WHEN(
						q.question_type_id IN(5, 7) AND FIND_IN_SET(CONVERT(CAST(ans1 as BINARY) USING utf8), CONVERT(CAST(correct_option_value as BINARY) USING utf8))
				) THEN 'c' WHEN(
						q.question_type_id = 2 AND(

                CONVERT(
                CAST(ans1 AS BINARY) USING utf8mb4
                ) IS NOT NULL
                OR 
                CONVERT(
                CAST(ans2 AS BINARY) USING utf8mb4
                ) IS NOT NULL
                OR
                CONVERT(
                CAST(ans3 AS BINARY) USING utf8mb4
                ) IS NOT NULL
                OR
                CONVERT(
                CAST(ans4 AS BINARY) USING utf8mb4
                ) IS NOT NULL
                OR
                CONVERT(
                CAST(ans5 AS BINARY) USING utf8mb4
                ) IS NOT NULL

             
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




		UPDATE 
 adm_tran_result_details as frd
 JOIN(
SELECT t3.*,pmrd.weightage as pm_weightage,(if( pmrd.weightage>0,t3.weightage * pmrd.weightage/100,0)) as final_get_marks ,(if( pmrd.weightage<0,-1*(t3.weightage * pmrd.weightage/100),0)) as final_get_negetive_marks 
FROM
(

SELECT t2.*
,(t2.num_give_ans - t2.indi_currect_give_ans) as indi_incurrect_give_ans
,case when t2.indi_currect_give_ans = 0 THEN 'i'
 when t2.indi_currect_give_ans = t2.num_correct_op and (t2.num_give_ans - t2.indi_currect_give_ans)  = 0 THEN 'c'
 ELSE 'p' 
end as ans_status

FROM(
SELECT t1.*
,(
   if(t1.ans1 is NOT null AND
    FIND_IN_SET(
            CONVERT(
                CAST(t1.ans1 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(t1.correct_ans_id AS BINARY) USING utf8mb4
            )),1,0
        ) 
      + 
      if(t1.ans2 is NOT null AND
    FIND_IN_SET(
            CONVERT(
                CAST(t1.ans2 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(t1.correct_ans_id AS BINARY) USING utf8mb4
            )),1,0
        )
    +
     if(t1.ans3 is NOT null AND
    FIND_IN_SET(
            CONVERT(
                CAST(t1.ans3 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(t1.correct_ans_id AS BINARY) USING utf8mb4
            )),1,0
        ) 
      + 
     if(t1.ans4 is NOT null AND
    FIND_IN_SET(
            CONVERT(
                CAST(t1.ans4 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(t1.correct_ans_id AS BINARY) USING utf8mb4
            )),1,0
        ) 
      + 
     if(t1.ans5 is NOT null AND
    FIND_IN_SET(
            CONVERT(
                CAST(t1.ans5 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(t1.correct_ans_id AS BINARY) USING utf8mb4
            )),1,0
        ) 
      
         ) as indi_currect_give_ans
      

FROM(

SELECT
    rd.`result_details_id`,
    rd.assign_exam_student_id,
    rd.examination_id,
    rd.exam_configuration_id,
    rd.examination_configuration_details_id,
    ecd.partial_marks,
    eq.weightage,
    se.question_id
    ,count(qo.question_option_id) as num_option
    ,sum(if(qo.is_correct = 'on',1,0)) as num_correct_op
    ,(if(se.ans1 is not null,1,0)+if(se.ans2 is not null,1,0)+if(se.ans3 is not null,1,0)+if(se.ans4 is not null,1,0)+if(se.ans5 is not null,1,0)) as num_give_ans
    ,se.ans1,se.ans2,se.ans3,se.ans4,se.ans5,
    GROUP_CONCAT(IF(qo.is_correct = 'on',question_option_id,NULL)) AS correct_ans_id
    
    
FROM
    `adm_tran_result_details` as rd
    JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_details_id = rd.examination_configuration_details_id
    JOIN adm_tran_student_examination_final as se on se.assign_exam_student_id = rd.assign_exam_student_id and se.question_id = rd.question_id and se.examination_configuration_details_id = rd.examination_configuration_details_id
    JOIN adm_tran_examination_question as eq on eq.question_id = rd.question_id and eq.examination_id = rd.examination_id and rd.examination_configuration_details_id = eq.examination_configuration_details_id
    JOIN adm_tran_question as q on rd.question_id = q.question_id and q.question_type_id = 2
    JOIN adm_tran_question_option as qo on qo.question_id = q.question_id
WHERE
    rd.`answer_status` = 'p' and rd.examination_id=".$examination_id."
    GROUP by rd.result_details_id) as t1
    ) as t2
    
    ) as t3
    
    
    JOIN adm_mst_partial_mark_rules_details as pmrd on pmrd.partial_mark_rules_id = t3.partial_marks and 
    CASE when t3.indi_incurrect_give_ans > 0 THEN   pmrd.num_correct_op = t3.num_correct_op and pmrd.indi_current_given_ans =0 
    ELSE
      pmrd.num_correct_op = t3.num_correct_op and pmrd.indi_current_given_ans = t3.indi_currect_give_ans and pmrd.indi_incurrent_given_ans = 0
    END
) as t5 on frd.result_details_id = t5.result_details_id
SET frd.weightage = t5.final_get_marks , frd.negative_marks = t5.final_get_negetive_marks , frd.answer_status = t5.ans_status;    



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

