<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    public static function getQuestionAnalysisData()
    {
        $questions = [];
        $questionTypes = ['MCQ', 'TF', 'SA', 'LA', 'FIB', 'MATCH'];
        $topics = ['Mathematics', 'Science', 'English', 'History', 'Geography', 'Computer Science', 'Economics', 'Chemistry', 'Physics', 'Biology'];
        $btLevels = ['1', '2', '3', '4', '5', '6'];
        $totalStudents = 102;
        $totalMarks = 100;
    
        for ($i = 1; $i <= 20; $i++) {
            $type = $questionTypes[array_rand($questionTypes)];
            $topic = $topics[array_rand($topics)];
            
            // Generate multiple BT levels
            $bt_count = rand(1, 5);
            $btLabels = [];
            for ($j = 1; $j <= $bt_count; $j++) {
                $btLevel = $btLevels[array_rand($btLevels)];
                $btLabels[] = 'Analysis - B' . $btLevel;
            }
            // Remove duplicates if any
            $btLabels = array_unique($btLabels);
            
            // CO labels
            $co_count = rand(1, 5);
            $coLabels = [];
            for ($j = 1; $j <= $co_count; $j++) {
                $coLabels[] = 'CO' . $j;  // Example: CO1, CO2, etc.
            }
    
            $scores = [];
            for ($j = 0; $j < $totalStudents; $j++) {
                $scores[] = rand(0, $totalMarks);
            }
            $totalScore = array_sum($scores);
    
            $totalAttempted = rand(80, 102);
            $totalCorrect = rand(10, $totalAttempted - 10);
            $totalIncorrect = rand(5, $totalAttempted - $totalCorrect);
            $totalSkipped = $totalAttempted - $totalCorrect - $totalIncorrect;
    
            // Calculate per student values (e.g., 20/30)
            $attempted = "$totalAttempted/$totalStudents";
            $correct = "$totalCorrect/$totalStudents";
            $incorrect = "$totalIncorrect/$totalStudents";
            $skipped = "$totalSkipped/$totalStudents";
    
            $accuracy = round(($totalCorrect / $totalAttempted) * 100);
            $avg_score = round(($totalScore / $totalStudents)) . '/' . $totalMarks;
    
            $questionId = uniqid('q_', true); // Generating a unique ID for each question
    
            $questions[] = [
                'question_id' => $questionId,  // Unique question ID
                'sr_no' => $i,
                'question' => self::generateQuestion($topic),
                'question_type' => $type,
                'co_labels' => implode(', ', $coLabels),
                'bt_labels' => implode(', ', $btLabels),
                'co_count' => count($coLabels),
                'bt_count' => count($btLabels),
                'avg_score' => $avg_score,
                'accuracy' => $accuracy,
                'topic' => $topic,
                'attempted' => $attempted,
                'correct' => $correct,
                'incorrect' => $incorrect,
                'skipped' => $skipped,
                'difficulty_level' => self::getDifficultyLevel($accuracy),
                'total_students' => $totalStudents
            ];
        }
    
        return $questions;
    }
    
    

    public static function getChartSummaryData()
    {
        $passFailData = [
            'pass' => 67,
            'fail' => 33,
            'total_students' => 102
        ];

        $averagePerformance = [
            'actual' => 78,
            'total' => 100
        ];


        return [
            'pass_fail' => $passFailData,
            'average_performance' => $averagePerformance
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

    public static function getChartData()
    {
        $questions = self::getQuestionAnalysisData();
    
        $labels = [];
        $accuracyData = [];
    
        foreach ($questions as $index => $question) {
            $labels[] = 'Q' . ($index + 1);
            $accuracyData[] = $question['accuracy']; // dynamically pulled from question data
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
