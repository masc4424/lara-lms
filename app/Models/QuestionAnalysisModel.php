<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class QuestionAnalysisModel extends Model
{
    use HasFactory;

    protected $table = 'questions';
    protected $fillable = [
        'question_text',
        'question_type',
        'topic_id',
        'co_count',
        'bt_level',
        'difficulty_level',
        'created_by'
    ];

    public static function getQuestionAnalysisData($examination_id = null, $course_id)
    {
        // If no examination_id is provided, get it from the request
        if ($examination_id === null) {
            $examination_id = request('assessment_id', 0);
        }
        
        // Execute the query to get real examination data
        $results = DB::select("
            SELECT 
                t1.examination_id,
                t1.question_id,
                t1.topic,
                t1.question_txt as question,
                t1.question_type,
                t1.co_count,
                t1.btl_count as bt_count,
                t1.weightage,
                sum(t1.weightage) as total_weightage,
                sum(if(t1.student_answered='a',1,0)) as student_answered,
                sum(if(t1.student_answered='na',1,0)) as not_student_answered,
                sum(t1.get_weightage) as get_weightage,
                sum(t1.get_marks) as get_marks,
                sum(t1.giv_correct) as giv_correct,
                sum(t1.incorrect_question) as incorrect_question,
                sum(t1.pertialy_correct) as pertialy_correct,
                t1.total_student 
            FROM(
                SELECT
                    e.examination_id,
                    eq.question_id,
                    GROUP_CONCAT(DISTINCT cs.title) as topic,
                    q.question_txt,
                    qt_type.name AS question_type,
                    eq.weightage,
                    qco.co_count,
                    qbtl.btl_count,
                    IF(
                        sef.is_student_answered = 'y' OR rd.weightage > 0,
                        'a',
                        'na'
                    ) AS student_answered,
                    rd.weightage AS get_weightage,
                    rd.negative_marks,
                    rd.weightage - rd.negative_marks AS get_marks,
                    IF(
                        eq.weightage = rd.weightage,
                        1,
                        0
                    ) AS giv_correct,
                    CASE WHEN rd.weightage < 0 THEN 1 WHEN sef.is_student_answered = 'y' AND rd.weightage = 0 THEN 1 ELSE 0
                END AS incorrect_question,
                IF(
                    eq.weightage > rd.weightage AND rd.weightage > 0,
                    1,
                    0
                ) AS pertialy_correct,
                t_student.total_student
                FROM
                    `adm_tran_examination` AS e
                JOIN(
                    SELECT e_.examination_id,COUNT(aes_.assign_exam_student_id) as total_student
                    FROM
                        adm_tran_examination AS e_
                    JOIN adm_tran_assign_exam_student AS aes_
                    ON
                        aes_.examination_id = e_.examination_id
                        JOIN users u ON u.id = aes_.student_id AND u.user_type = 's'
                    WHERE e_.examination_id = ?
                ) AS t_student
                ON
                    t_student.examination_id = e.examination_id
                JOIN adm_tran_examination_question AS eq
                ON
                    eq.examination_id = e.examination_id
                JOIN adm_tran_question as q on q.question_id = eq.question_id
                LEFT JOIN (
                    SELECT question_id, COUNT(DISTINCT co_id) AS co_count
                    FROM adm_tran_question_co_tagging
                    WHERE courses_id = ?
                    GROUP BY question_id
                ) AS qco ON qco.question_id = q.question_id

                LEFT JOIN (
                    SELECT question_id, COUNT(DISTINCT blooms_taxonomy_level_id) AS btl_count
                    FROM adm_tran_question_btl_tagging
                    WHERE courses_id = ?
                    GROUP BY question_id
                ) AS qbtl ON qbtl.question_id = q.question_id
                JOIN adm_mst_question_type AS qt_type ON qt_type.question_type_id = q.question_type_id
                JOIN adm_tran_question_tagging as qt on qt.question_id = q.question_id
                JOIN adm_tran_assign_exam_student AS aes
                ON
                    aes.examination_id = eq.examination_id
                LEFT JOIN adm_tran_course_structure as cs on case 
                    WHEN qt.`label-1` is null then cs.course_structure_id = qt.`label-0`
                    WHEN qt.`label-2` is null then cs.course_structure_id = qt.`label-1`
                    WHEN qt.`label-3` is null then cs.course_structure_id = qt.`label-2`
                    else cs.course_structure_id = qt.`label-3` END
                LEFT JOIN adm_tran_student_examination_final AS sef
                ON
                    sef.assign_exam_student_id = aes.assign_exam_student_id AND eq.question_id = sef.question_id
                LEFT JOIN adm_tran_result_details AS rd
                ON
                    rd.assign_exam_student_id = sef.assign_exam_student_id AND rd.question_id = sef.question_id
                WHERE
                    e.`examination_id` = ?
                GROUP BY aes.assign_exam_student_id, eq.question_id   
                ORDER BY
                    sef.assign_exam_student_id,
                    sef.question_id
            ) as t1
            GROUP by t1.question_id
        ", [ $examination_id, $course_id, $course_id, $examination_id ]);
    
        // Format the data for the DataTable
        $formattedData = [];
        $counter = 1;
    
        foreach ($results as $row) {
            // Get CO tags using a separate query
            $coLabels = DB::table('adm_tran_question_co_tagging as qct')
                ->join('adm_mst_co as co', 'co.co_id', '=', 'qct.co_id')
                ->where('qct.question_id', $row->question_id) // Replace with your actual variable
                ->where('qct.courses_id', $course_id)         // Replace with your actual variable
                ->orderBy('co.co_order', 'asc')
                ->select(DB::raw("concat('CO-', co.co_order) as name"))
                ->pluck('name')
                ->implode(', ');
                // dd($coLabels);

            $co_description = DB::table('adm_tran_question_co_tagging as qct')
                ->join('adm_mst_co as co', 'co.co_id', '=', 'qct.co_id')
                ->where('qct.question_id', $row->question_id)
                ->where('qct.courses_id', $course_id)
                ->orderBy('co.co_order')   
                ->select(
                    DB::raw("CONCAT('CO-', co.co_order) as name"),
                    'co.description'
                )
                ->get();
    
            // Get BT tags using a separate query
            $btLabels = DB::table('adm_tran_question_btl_tagging as qbt')
                ->join('adm_mst_blooms_taxonomy_level as bt', 'bt.blooms_taxonomy_level_id', '=', 'qbt.blooms_taxonomy_level_id')
                ->where('qbt.question_id', $row->question_id)
                ->where('qbt.courses_id', $course_id)  
                ->pluck('bt.name')
                ->implode(', ');
    
            // Calculate metrics
            $attempted = $row->student_answered;
            $correct = $row->giv_correct;
            $incorrect = $row->incorrect_question;
            $partiallyCorrect = $row->pertialy_correct;
            $skipped = $row->not_student_answered;
            $totalStudents = $row->total_student;
            
            // Calculate accuracy
            $accuracy = ($attempted > 0) ? round(($correct / $attempted) * 100, 2) : 0;
            
            // Calculate average score 
            $avgScore = ($totalStudents > 0) 
                ? round($row->get_marks / $totalStudents, 2) . '/' . intval($row->weightage)
                : '0/' . intval($row->weightage);
            
            // Format the attempted, correct, etc. counts as "X/Total"
            $attemptedDisplay = $attempted . '/' . $totalStudents;
            $correctDisplay = $correct . '/' . $totalStudents;
            $incorrectDisplay = $incorrect . '/' . $totalStudents;
            $skippedDisplay = $skipped . '/' . $totalStudents;
            
            // Build the formatted row
            $formattedData[] = [
                'sr_no' => $counter++,
                'question_id' => $row->question_id,
                'question' => $row->question,
                'question_type' => $row->question_type,
                'co_labels' => $coLabels,
                'co_descriptions' => $co_description,
                'bt_labels' => $btLabels,
                'co_count' => $row->co_count ?? 0,
                'bt_count' => $row->bt_count ?? 0,
                'avg_score' => $avgScore,
                'accuracy' => $accuracy,
                'topic' => $row->topic ?? 'Not Specified',
                'attempted' => $attemptedDisplay,
                'correct' => $correctDisplay,
                'incorrect' => $incorrectDisplay,
                'skipped' => $skippedDisplay,
                'difficulty_level' => self::getDifficultyLevel($accuracy),
                'total_students' => $totalStudents
            ];
        }
    
        return $formattedData;
    }
    

    public static function getChartSummaryData($assessmentId)
    {
        $query = "
        SELECT
            t3.examination_id,
            t3.assign_num_student,
            SUM(
                IF(
                    t3.ind_get_marks >= t3.pass_marks,
                    1,
                    0
                )
            ) AS num_pass_student,
            SUM(
                IF(
                    t3.ind_get_marks < t3.pass_marks,
                    1,
                    0
                )
            ) AS num_fail_student,
            t3.total_marks AS full_marks,
            SUM(t3.total_marks) AS all_total_marks,
            SUM(t3.ind_get_marks) AS get_all_marks
        FROM
            (
            SELECT
                t1.examination_id,
                t1.assign_exam_student_id,
                SUM(COALESCE(t1.get_marks,0)) AS ind_get_marks,
                t2.total_marks,
                t2.pass_marks,
                t2.assign_num_student
            FROM
                (
                SELECT
                    e.examination_id,
                    aes.assign_exam_student_id,
                    eq.question_id,
                    eq.weightage,
                    rd.weightage AS get_weightage,
                    rd.negative_marks,
                    rd.weightage - rd.negative_marks AS get_marks
                FROM
                    `adm_tran_examination` AS e
                JOIN adm_tran_examination_question AS eq
                ON
                    eq.examination_id = e.examination_id
                JOIN adm_tran_assign_exam_student AS aes
                ON
                    aes.examination_id = eq.examination_id
                JOIN users u
                ON 
                    u.id = aes.student_id AND u.user_type = 's'
                LEFT JOIN adm_tran_result_details AS rd
                ON
                    rd.assign_exam_student_id = aes.assign_exam_student_id AND eq.question_id = rd.question_id
                WHERE
                    e.`examination_id` = ?
                ORDER BY
                    rd.assign_exam_student_id,
                    rd.question_id
            ) AS t1
        JOIN(
            SELECT
                e.examination_id,
                ec.total_marks,
                SUM(ecd.pass_marks) AS pass_marks,
                aes_.assign_num_student
            FROM
                `adm_tran_examination` AS e
            JOIN adm_mst_examination_configuration AS ec
            ON
                ec.examination_configuration_id = e.exam_configuration_id
            JOIN adm_mst_examination_configuration_details AS ecd
            ON
                ecd.examination_configuration_id = ec.examination_configuration_id
            JOIN(
                SELECT
                    aes.examination_id,
                    COUNT(aes.assign_exam_student_id) AS assign_num_student
                FROM
                    adm_tran_assign_exam_student AS aes
                JOIN users u
                ON 
                    u.id = aes.student_id AND u.user_type = 's'
                WHERE
                    aes.examination_id = ?
            ) AS aes_
        ON
            aes_.examination_id = e.examination_id
        WHERE
            e.examination_id = ?
        ) AS t2
        ON
            t2.examination_id = t1.examination_id
        GROUP BY
            t1.assign_exam_student_id
        ) AS t3";
        
        // dd($query);
        // Execute the query with the assessment ID parameter
        $results = DB::select($query, [$assessmentId, $assessmentId, $assessmentId]);
        
        // Process the results
        $totalStudents = 0;
        $passStudents = 0;
        $failStudents = 0;
        $fullMarks = 0;
        $earnedMarks = 0;
        
        if (!empty($results)) {
            $row = $results[0];
            $totalStudents = $row->assign_num_student;
            $passStudents = $row->num_pass_student;
            $failStudents = $row->num_fail_student;
            $fullMarks = $row->full_marks; // This is from t3.total_marks AS full_marks
            $earnedMarks = $row->get_all_marks;
        }
        
        // Calculate average performance percentage
        $averagePerformance = 0;
        if ($fullMarks > 0) {
            $averagePerformance = round(($earnedMarks / $totalStudents));
            $averagePerformancePercentage = round(($averagePerformance / $fullMarks) * 100, 2);
        }
        
        // dd($earnedMarks . '/' . $totalStudents);
        // Get the full marks from the first result
        // Format the data for return

        // Calculate percentages (default to 0 if totalStudents is 0)
        $passPercentage = $totalStudents > 0 ? round(($passStudents / $totalStudents) * 100, 2) : 0;
        $failPercentage = $totalStudents > 0 ? round(($failStudents / $totalStudents) * 100, 2) : 0;

        $passFailData = [
            'pass' => $passPercentage,
            'fail' => $failPercentage,
            'total_students' => (int)$totalStudents,
            'pass_count' => (int)$passStudents,
            'fail_count' => (int)$failStudents
        ];
        // dd($passFailData);
        
        $performanceData = [
            'actual' => (int)$averagePerformance,
            'total' => (int)$fullMarks,
            'percentage' => (float)$averagePerformancePercentage
        ];
        // dd($performanceData);
        
        return [
            'pass_fail' => $passFailData,
            'average_performance' => $performanceData
        ];
    }

    public static function getQuestionDetails($question_id)
    {
        // First try to find the question in our generated data
        $allQuestions = self::getQuestionAnalysisData();
        $questionData = null;
        foreach ($allQuestions as $question) {
            if ($question['question_id'] === $question_id) {
                $questionData = $question;
                break;
            }
        }
        // If we found the question in our data, use that information
        if ($questionData) {
            // Parse the attempted, correct, incorrect, skipped values
            list($attempted, $totalStudents) = explode('/', $questionData['attempted']);
            list($correct, $_) = explode('/', $questionData['correct']);
            list($incorrect, $_) = explode('/', $questionData['incorrect']);
            list($skipped, $_) = explode('/', $questionData['skipped']);
            // Generate mock options based on question type
            $options = [];
            if ($questionData['question_type'] === 'MCQ') {
                $options = [
                    ['option' => 'Option A', 'selection_percentage' => rand(10, 30)],
                    ['option' => 'Option B', 'selection_percentage' => rand(35, 50)],
                    ['option' => 'Option C', 'selection_percentage' => rand(10, 25)],
                    ['option' => 'Option D', 'selection_percentage' => rand(5, 15)],
                ];
            } elseif ($questionData['question_type'] === 'TF') {
                $options = [
                    ['option' => 'True', 'selection_percentage' => rand(40, 60)],
                    ['option' => 'False', 'selection_percentage' => rand(40, 60)],
                ];
            } else {
                $options = [
                    ['option' => 'Response 1', 'selection_percentage' => rand(20, 40)],
                    ['option' => 'Response 2', 'selection_percentage' => rand(30, 50)],
                    ['option' => 'Response 3', 'selection_percentage' => rand(10, 30)],
                ];
            }
            return [
                'id' => $question_id,
                'question_text' => $questionData['question'],
                'question_type' => $questionData['question_type'],
                'topic' => $questionData['topic'],
                'co_count' => $questionData['co_count'],
                'bt_level' => $questionData['bt_level'],
                'difficulty_level' => $questionData['difficulty_level'],
                'created_at' => date('Y-m-d'),
                'options' => $options,
                'correct_option' => 'Option B', // Mock data
                'statistics' => [
                    'attempted' => $attempted,
                    'correct' => $correct,
                    'incorrect' => $incorrect,
                    'skipped' => $skipped,
                    'accuracy' => $questionData['accuracy'],
                    'avg_time_taken' => rand(30, 60) . ' seconds',
                    'avg_score' => $questionData['avg_score'],
                    'total_students' => $totalStudents
                ],
                'section_performance' => [
                    'section_a' => rand(60, 85),
                    'section_b' => rand(55, 80),
                    'section_c' => rand(50, 75)
                ]
            ];
        }
        // If we didn't find the question or for some reason couldn't parse the data,
        // fall back to generic mock data
        $totalStudents = 102;
        $totalAttempted = 250;
        $totalCorrect = 120;
        $totalIncorrect = 100;
        $totalSkipped = 30;
     
        $attempted = round($totalAttempted / $totalStudents, 2);
        $correct = round($totalCorrect / $totalStudents, 2);
        $incorrect = round($totalIncorrect / $totalStudents, 2);
        $skipped = round($totalSkipped / $totalStudents, 2);
        $accuracy = round(($totalCorrect / $totalAttempted) * 100);
     
        return [
            'id' => $question_id,
            'question_text' => "This is a detailed view of question #{$question_id}",
            'question_type' => 'MCQ',
            'topic' => 'Mathematics',
            'co_count' => 3,
            'bt_level' => 2,
            'difficulty_level' => 'Medium',
            'created_at' => '2023-05-10',
            'options' => [
                ['option' => 'Option A', 'selection_percentage' => 25],
                ['option' => 'Option B', 'selection_percentage' => 45],
                ['option' => 'Option C', 'selection_percentage' => 20],
                ['option' => 'Option D', 'selection_percentage' => 10],
            ],
            'correct_option' => 'Option B',
            'statistics' => [
                'attempted' => $attempted,
                'correct' => $correct,
                'incorrect' => $incorrect,
                'skipped' => $skipped,
                'accuracy' => $accuracy,
                'avg_time_taken' => '45 seconds',
                'avg_score' => '3.2/5',
                'total_students' => $totalStudents
            ],
            'section_performance' => [
                'section_a' => 80,
                'section_b' => 65,
                'section_c' => 70
            ]
        ];
    }

    public static function getChartData($assessmentId, $courseId)
    {
        $questions = self::getQuestionAnalysisData($assessmentId, $courseId);
    
        $labels = [];
        $accuracyData = [];
    
        foreach ($questions as $index => $question) {
            $labels[] = 'Q' . ($index + 1);
            $accuracyData[] = $question['accuracy']; // Adjust according to your actual data structure
        }
    
        return [
            'labels' => $labels,
            'data' => $accuracyData
        ];
    }

    private static function getDifficultyLevel($accuracy)
    {
        if ($accuracy >= 80) return 'Easy';
        if ($accuracy >= 50) return 'Medium';
        return 'Hard';
    }

    private static function generateQuestion($topic)
    {
        $questionBank = [
            'Mathematics' => [
                'What is the solution to the equation 2x + 5 = 15?',
                'Calculate the area of a circle with radius 7cm.',
                'Solve for x: log₂(x) = 3',
                'What is the derivative of f(x) = x³ + 2x² - 5x + 3?',
                'Find the mean of the following data set: 4, 5, 9, 12.'
            ],
            'Science' => [
                'What is the chemical formula for water?',
                'Define Newton\'s Third Law of Motion.',
                'What is the atomic number of Oxygen?',
                'Explain the process of photosynthesis.',
                'What is the main function of mitochondria in a cell?'
            ],
            'English' => [
                'What is the difference between "affect" and "effect"?',
                'Identify the correct use of apostrophes in the following sentences.',
                'Explain the literary device of foreshadowing with examples.',
                'Identify the protagonist in the novel "To Kill a Mockingbird".',
                'Analyze the theme of revenge in Shakespeare\'s Hamlet.'
            ],
            'History' => [
                'When did World War II end?',
                'Who was the first President of the United States?',
                'What was the significance of the Industrial Revolution?',
                'Describe the causes of the French Revolution.',
                'Who discovered America in 1492?'
            ],
            'Geography' => [
                'What is the capital of France?',
                'Name the largest ocean on Earth.',
                'Describe the formation of a volcano.',
                'What are the main causes of climate change?',
                'Identify the seven continents of the world.'
            ],
            'Computer Science' => [
                'What is the difference between RAM and ROM?',
                'Explain the concept of object-oriented programming.',
                'What is the function of an operating system?',
                'Define the term "algorithm" in computing.',
                'What is the purpose of a firewall in network security?'
            ],
            'Economics' => [
                'What is the law of supply and demand?',
                'Define GDP and explain its importance.',
                'What is inflation and what causes it?',
                'Explain the concept of opportunity cost.',
                'What is the difference between microeconomics and macroeconomics?'
            ],
            'Chemistry' => [
                'What is the periodic table of elements?',
                'Define the term "mole" in chemistry.',
                'What is the pH value of a neutral substance?',
                'Describe the structure of an atom.',
                'What is a chemical reaction?'
            ],
            'Physics' => [
                'What is Newton\'s Second Law of Motion?',
                'Define the unit of force.',
                'What is the speed of light in a vacuum?',
                'Explain the concept of inertia.',
                'What is kinetic energy?'
            ],
            'Biology' => [
                'What is the function of the human heart?',
                'Define DNA and its role in inheritance.',
                'What are the five kingdoms of living organisms?',
                'Explain osmosis in cells.',
                'What is the role of enzymes in digestion?'
            ]
        ];

        if (isset($questionBank[$topic])) {
            return $questionBank[$topic][array_rand($questionBank[$topic])];
        }

        return "Sample question on {$topic}?";
    }
}
