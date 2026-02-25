<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class CourseSurvey extends Model
{
    protected $table = 'adm_tran_course_survey';
    protected $primaryKey = 'course_survey_id';

    protected $fillable = [
        'course_id',
        'description',
        'client_id',
        'is_active',
        'created_by',
        'updated_by'

    ];

    public Static function survey_result($id)
    {

        $result = DB::select("

            SELECT
            t.*
            ,t1.q_w_n_st
            ,t2.qo_n_st
            ,COALESCE(100 * COALESCE(t2.qo_n_st,0) / if(t1.q_w_n_st,t1.q_w_n_st,1),0) as qo_percentage
            FROM
            (
            SELECT
            csh.`course_survey_header_id`,
            csh.course_id,
            csh.course_survey_id,
            se.examination_id,
            elps.start_time,
            elps.end_time,
            q.question_id,
            q.question_txt,
            qo.question_option_id,
            qo.option_value

            FROM
            `adm_tran_course_survey_header` AS csh
            JOIN adm_mst_survey_exam AS se
            ON
            se.course_survey_id = csh.course_survey_id
            JOIN adm_tran_examination_lesson_plan_schedule AS elps
            ON
            elps.course_survey_header_id = csh.course_survey_header_id
            JOIN adm_tran_examination_question AS eq
            ON
            eq.examination_id = se.examination_id
            JOIN adm_tran_question_option AS qo
            ON
            qo.question_id = eq.question_id
            JOIN adm_tran_question AS q
            ON
            q.question_id = eq.question_id

            WHERE
            csh.`course_survey_header_id` = ".$id."

            ) as t


            LEFT JOIN(
            SELECT
            aes.assign_exam_student_id,
            csh.`course_survey_header_id`,
            csh.course_id,
            csh.course_survey_id,
            se.examination_id,
            elps.start_time,
            elps.end_time,
            q.question_id,
            q.question_txt,
            COUNT(aes.assign_exam_student_id) AS q_w_n_st
            FROM
            `adm_tran_course_survey_header` AS csh
            JOIN adm_mst_survey_exam AS se
            ON
            se.course_survey_id = csh.course_survey_id
            JOIN adm_tran_examination_lesson_plan_schedule AS elps
            ON
            elps.course_survey_header_id = elps.course_survey_header_id
            JOIN adm_tran_examination_question AS eq
            ON
            eq.examination_id = se.examination_id
            JOIN adm_tran_question_option AS qo
            ON
            qo.question_id = eq.question_id
            JOIN adm_tran_question AS q
            ON
            q.question_id = eq.question_id
            JOIN adm_tran_assign_exam_student AS aes
            ON
            aes.course_survey_header_id = elps.course_survey_header_id
            JOIN adm_tran_student_examination AS st_e
            ON
            st_e.assign_exam_student_id = aes.assign_exam_student_id AND st_e.question_id = qo.question_id AND st_e.ans1 = qo.question_option_id
            WHERE
            csh.`course_survey_header_id` = ".$id."
            GROUP BY
            st_e.question_id
            ) AS t1 on t1.question_id = t.question_id
            LEFT JOIN(
            SELECT
            aes.assign_exam_student_id,
            csh.`course_survey_header_id`,
            csh.course_id,
            csh.course_survey_id,
            se.examination_id,
            elps.start_time,
            elps.end_time,
            q.question_id,
            qo.question_option_id,
            COUNT(st_e.ans1) AS qo_n_st
            FROM
            `adm_tran_course_survey_header` AS csh
            JOIN adm_mst_survey_exam AS se
            ON
            se.course_survey_id = csh.course_survey_id
            JOIN adm_tran_examination_lesson_plan_schedule AS elps
            ON
            elps.course_survey_header_id = csh.course_survey_header_id
            JOIN adm_tran_examination_question AS eq
            ON
            eq.examination_id = se.examination_id
            JOIN adm_tran_question_option AS qo
            ON
            qo.question_id = eq.question_id
            JOIN adm_tran_question AS q
            ON
            q.question_id = eq.question_id
            JOIN adm_tran_assign_exam_student AS aes
            ON
            aes.course_survey_header_id = elps.course_survey_header_id
            JOIN adm_tran_student_examination AS st_e
            ON
            st_e.assign_exam_student_id = aes.assign_exam_student_id AND st_e.question_id = qo.question_id AND st_e.ans1 = qo.question_option_id
            WHERE
            csh.`course_survey_header_id` = ".$id."
            GROUP BY
            st_e.question_id,
            st_e.ans1
            ) AS t2
            ON
            t2.question_id = t.question_id AND t2.question_option_id = t.question_option_id

            ORDER BY
            t.question_id ASC,qo_percentage DESC;

        ");

        $grouped = collect($result) // Assuming $surveyData is your input array
        ->groupBy('question_id')
        ->map(function ($items, $questionId) {
            $values = $items->map(function ($item) {
            return isset($item->qo_percentage) ? round((float)$item->qo_percentage, 3) : null;
        });
        return [
        'id' => 'Q' . $questionId,
        'labels' => $items->pluck('option_value')->toArray(),
        'values' => $values->toArray(),
        'total' => $values->filter()->sum(), // filter out nulls before summing
        'title' => $items->first()->question_txt,
        ];
        })
        ->values() // optional: if you want a clean indexed array
        ->toArray();

       

        $array_result = array(); 
        foreach($grouped as $key=>$value_fin)
        {
           $array_result[]=array(
            'id'=>'Q'.$key+1,
            'labels'=>$value_fin['labels'],
            'values'=>$value_fin['values'],
            'title'=>$value_fin['title'],
            'total'=>$value_fin['total']

           ); 
        }
        //dd($array_result);
        

       // $array_result = array(
       //                      array(
       //                          'id' => 'Q1',
       //                          'labels' => ["Unsure", "Very Weak", "Weak", "Strong"],
       //                          'values' => [30, 40, 20, 10],
       //                          'title' => 'What is the name of the weak zone of the earth’s crust?'
       //                      )
                        //     array(
                        //         'id' => 'Q2',
                        //         'labels' => ["Excellent", "Good", "Average", "Poor"],
                        //         'values' => [10, 40, 40, 10],
                        //         'title' => 'Where was India’s first national Museum opened?'
                        //     ),
                        //     array(
                        //         'id' => 'Q3',
                        //         'labels' => ["Good G", "Excellent E", "Average A", "Poor P"],
                        //         'values' => [25, 25, 25, 25],
                        //         'title' => 'In 2019, Which popular singer was awarded the Bharat Ratna award?'
                        //     ),
                        //     array(
                        //         'id' => 'Q4',
                        //         'labels' => [],
                        //         'values' => [],
                        //         'title' => 'In 2019, Which popular singer was awarded the Bharat Ratna award?1'
                        //     ),
                        //     array(
                        //         'id' => 'Q5',
                        //         'labels' => ["Good G", "Excellent E", "Average A"],
                        //         'values' => [35, 15, 25],
                        //         'title' => 'In 2000, Which popular singer was awarded the Bharat Ratna award?'
                        //     ),
                        //     array(
                        //         'id' => 'Q6',
                        //         'labels' => [],
                        //         'values' => [],
                        //         'title' => 'In 2001, Which popular singer was awarded the Bharat Ratna award?'
                        //     )
                         //);
       //dd($array_result);
        return $array_result;
    }
}

