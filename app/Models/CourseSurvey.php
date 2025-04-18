<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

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

       $array_result = array(
                            array(
                                'id' => 'Q1',
                                'labels' => ["Unsure", "Very Weak", "Weak", "Strong"],
                                'values' => [30, 40, 20, 10],
                                'title' => 'What is the name of the weak zone of the earth’s crust?'
                            ),
                            array(
                                'id' => 'Q2',
                                'labels' => ["Excellent", "Good", "Average", "Poor"],
                                'values' => [10, 40, 40, 10],
                                'title' => 'Where was India’s first national Museum opened?'
                            ),
                            array(
                                'id' => 'Q3',
                                'labels' => ["Good G", "Excellent E", "Average A", "Poor P"],
                                'values' => [25, 25, 25, 25],
                                'title' => 'In 2019, Which popular singer was awarded the Bharat Ratna award?'
                            ),
                            array(
                                'id' => 'Q4',
                                'labels' => [],
                                'values' => [],
                                'title' => 'In 2019, Which popular singer was awarded the Bharat Ratna award?1'
                            ),
                            array(
                                'id' => 'Q5',
                                'labels' => ["Good G", "Excellent E", "Average A"],
                                'values' => [35, 15, 25],
                                'title' => 'In 2000, Which popular singer was awarded the Bharat Ratna award?'
                            ),
                            array(
                                'id' => 'Q6',
                                'labels' => [],
                                'values' => [],
                                'title' => 'In 2001, Which popular singer was awarded the Bharat Ratna award?'
                            )
                        );
        return $array_result;
    }
}

