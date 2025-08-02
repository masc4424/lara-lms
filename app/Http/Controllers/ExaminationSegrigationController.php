<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;
use Auth;
use Session;
use DB;
use DataTables;
use Avatar;
use App\ExaminationModel;
use App\StudentExaminationModel;
use App\ExaminationConfigurationDetailsModel;
use App\RoleModel;
use App\Models\ActivityLog;
use App\AssignExamTeacherStudentModel;

class ExaminationSegrigationController extends Controller
{
    public function checkBulkPapers(Request $request, $exam_type, $id)
    {
        $this->data['id'] = $id;
        
        if(!DB::table('adm_tran_examination')->where('examination_id',$id)->exists()) {
            return redirect()->route('admin.index')->withErrors('No examination found from this id');
        }
        
        $exam_method = DB::table('adm_tran_examination')->where('examination_id',$id)->first('exam_method')->exam_method;
        // dd($exam_method);

        if($exam_method == 'off')
        {
            // Get teacher_id directly from adm_tran_assign_exam_teacher table
            $assigned_teacher = DB::table('adm_tran_assign_exam_teacher')
                ->where('examination_id', $id)
                ->first(['teacher_id', 'assign_exam_teacher_id']);
                
            if(!$assigned_teacher) {
                return redirect()->route('admin.index')->withErrors('No teacher assigned to this examination');
            }
            
            $teacher_id = $assigned_teacher->teacher_id;
            $assign_exam_teacher_id = $assigned_teacher->assign_exam_teacher_id;
            
            $exam_details = DB::table('adm_tran_examination as e')
                ->selectRaw("
                    e.examination_id,
                    e.name,
                    e.exam_type,
                    e.status,
                    e.exam_configuration_id,
                    e.result_publish_type,
                    e.result_process_status,
                    ec.exam_template_type,
                    ec.total_marks,
                    c.title,
                    COUNT(DISTINCT aes.assign_exam_student_id) AS total_student,
                    COUNT(DISTINCT CASE WHEN aes.end_at IS NOT NULL THEN aes.assign_exam_student_id END) AS total_student_give_exam
                ")
                ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
                ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
                ->leftJoin('courses as c', 'c.id', '=', 'ecd.course_id')
                ->leftJoin('adm_tran_assign_exam_student as aes', 'aes.examination_id', '=', 'e.examination_id')
                ->where('e.exam_type', $exam_type)
                ->where('e.client_id', Auth::user()->client_id)
                ->where('e.examination_id', $id)
                ->groupBy('e.examination_id')
                ->first();
            // dd($exam_details);
            $question_groups = DB::table('adm_mst_examination_configuration_details as ecd')
                ->join('adm_mst_examination_configuration as ec', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
                ->join('adm_tran_examination as e', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
                ->where('e.examination_id',$id)
                ->get(['ecd.examination_configuration_details_id','ecd.group_name','ecd.max_attempt_question','ecd.total_number_question']);

            // Check if this is a foil-based examination
            // $has_foils = DB::table('adm_tran_exam_schedule_foil as esf')
            //     ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
            //     ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
            //     ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.exam_schedule_foil_id', '=', 'esf.exam_schedule_foil_id')
            //     ->join('adm_tran_assign_exam_student as aes', 'aes.foil_registration_question_papper_id', '=', 'frqp.foil_registration_question_papper_id')
            //     ->where('es.client_id', Auth::user()->client_id)
            //     ->where('aes.examination_id', $id)
            //     ->exists();
            $has_foils = DB::table('adm_tran_exam_schedule_foil as esf')
                ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
                ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
                ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.exam_schedule_foil_id', '=', 'esf.exam_schedule_foil_id')
                ->join('adm_tran_assign_exam_student as aes', 'aes.foil_registration_question_papper_id', '=', 'frqp.foil_registration_question_papper_id')
                ->where('es.client_id', Auth::user()->client_id)
                ->where('aes.examination_id', $id)
                ->select(DB::raw('1'))
                ->first(); 

            if ($has_foils) {
                // For foil-based offline exams, fetch with marks from adm_tran_tab2
                $students_given_exam_query = collect(DB::select("
                    SELECT
                        ess.full_name as fname,
                        ess.full_name as lname,
                        ess.registration_no as identification_number,
                        NULL as user_img,
                        aes.examination_id,
                        e.exam_configuration_id,
                        ec.total_marks,
                        aes.assign_exam_student_id,
                        eq.question_id,
                        tab2.tab2_id,
                        MAX(tab2.marks) AS marks_obtain,
                        eq.weightage AS question_weightage,
                        v.name as venue_name,
                        c.title as course_name,
                        esf.foil_no,
                        es.schedule_title,
                        ess.phone_no,
                        e.name as exam_paper,
                        qps.name as paper_set,
                        aets.paper_checking_status as is_marked
                    FROM
                        adm_tran_exam_schedule_foil AS esf
                    JOIN adm_tran_examination_schedule_details AS esd ON esd.examination_schedule_details_id = esf.examination_schedule_details_id
                    JOIN adm_tran_examination_schedule AS es ON es.examination_schedule_id = esd.examination_schedule_id
                    JOIN adm_tran_foil_registration_question_papper AS frqp ON frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
                    JOIN adm_tran_exam_schedule_student AS ess ON ess.registration_no = frqp.registration_no 
                        AND es.examination_schedule_id = ess.examination_schedule_id
                    JOIN adm_tran_assign_exam_student AS aes ON aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
                    JOIN adm_tran_assign_exam_teacher_student AS aets ON aets.examination_id = aes.examination_id 
                        AND aets.assign_exam_student_id = aes.assign_exam_student_id
                    LEFT JOIN adm_tran_assign_exam_teacher AS aet ON aet.examination_id = aets.examination_id 
                        AND aet.assign_exam_teacher_id = aets.assign_exam_teacher__id
                    JOIN courses AS c ON c.mst_courses_id = esd.mst_courses_id
                    JOIN adm_tran_venue AS v ON v.venue_id = esf.venue_id
                    JOIN adm_tran_examination AS e ON e.examination_id = aes.examination_id
                    JOIN adm_mst_examination_configuration AS ec ON ec.examination_configuration_id = e.exam_configuration_id
                    JOIN adm_mst_question_paper_set AS qps ON e.set_name_id = qps.question_paper_set_id
                    JOIN adm_tran_examination_question AS eq ON eq.examination_id = aes.examination_id
                    LEFT JOIN adm_tran_tab2 AS tab2 ON tab2.examination_schedule_details_id = esd.examination_schedule_details_id
                        AND tab2.registration_no = ess.registration_no
                        AND tab2.client_id = :client_id
                    WHERE es.client_id = :client_id
                        AND aes.examination_id = :exam_id
                        AND aes.attendence_status = 'p'
                    GROUP BY
                        aes.assign_exam_student_id,
                        ess.full_name,
                        ess.registration_no,
                        aes.examination_id,
                        e.exam_configuration_id,
                        ec.total_marks,
                        tab2.tab2_id,
                        tab2.marks,
                        eq.weightage,
                        v.name,
                        c.title,
                        esf.foil_no,
                        es.schedule_title,
                        ess.phone_no,
                        e.name,
                        qps.name,
                        aets.paper_checking_status
                ", [
                    'client_id' => Auth::user()->client_id,
                    'exam_id' => $id
                ]));
                // dd($students_given_exam_query);
            } else {
                // For regular offline exams, you'll need to determine how to link with tab2
                // This might need adjustment based on your data structure
                $students_given_exam_query = collect(DB::select("
                    SELECT
                        u.fname,
                        u.lname,
                        u.identification_number,
                        u.user_img,
                        aes.examination_id,
                        e.exam_configuration_id,
                        ec.total_marks,
                        aes.assign_exam_student_id,
                        eq.question_id,
                        tab2.tab2_id,
                        tab2.marks AS marks_obtain,
                        eq.weightage AS question_weightage
                    FROM
                        adm_tran_assign_exam_student AS aes
                    JOIN adm_tran_examination AS e ON e.examination_id = aes.examination_id
                    JOIN adm_mst_examination_configuration AS ec ON ec.examination_configuration_id = e.exam_configuration_id
                    JOIN users AS u ON u.id = aes.student_id AND u.user_type = 's'
                    JOIN adm_tran_examination_question AS eq ON eq.examination_id = aes.examination_id
                    LEFT JOIN adm_tran_tab2 AS tab2 ON tab2.registration_no = u.identification_number
                        AND tab2.client_id = :client_id
                    WHERE aes.examination_id = :exam_id
                ", [
                    'client_id' => Auth::user()->client_id,
                    'exam_id' => $id
                ]));
            }

            // Process the results the same way as online exams
            $students_given_exam = $students_given_exam_query->groupBy('assign_exam_student_id')->map(function ($items) {
                $first = $items->first();
                
                // Handle name display - for foil data, fname contains full_name
                $student_name = isset($first->lname) && !empty($first->lname) && $first->fname !== $first->lname
                    ? $first->fname . ' ' . substr($first->lname, 0, 1)
                    : $first->fname;
                
                // Filter out null marks and check if any valid marks exist
                $validMarks = $items->pluck('marks_obtain')->filter(function($mark) {
                    return !is_null($mark) && $mark !== '';
                });
                
                // Calculate total marks - only if there are valid marks, otherwise null
                $totalMarksObtain = $validMarks->isNotEmpty() ? $validMarks->sum() : null;
                    
                $data = [
                    'assign_exam_student_id' => $first->assign_exam_student_id,
                    'student_id' => $first->identification_number,
                    'registration_no' => $first->identification_number,
                    'student_name' => $student_name,
                    'student_image' => $first->user_img ?? null,
                    'total_question_weightage' => $first->total_marks,
                    'total_marks_obtain' => $totalMarksObtain
                ];
                // dd($data);
                
                // Add foil-specific data if available
                if (isset($first->venue_name)) {
                    $data['venue_name'] = $first->venue_name;
                    $data['course_name'] = $first->course_name;
                    $data['foil_no'] = $first->foil_no;
                    $data['schedule_title'] = $first->schedule_title;
                    $data['phone_no'] = $first->phone_no;
                    $data['exam_paper'] = $first->exam_paper;
                    $data['paper_set'] = $first->paper_set;
                    $data['is_marked'] = $first->is_marked;
                }
                
                // Add question marks
                foreach ($items->values() as $i => $item) {
                    $data["question_weightage_" . $item->question_id] = $item->question_weightage ?? 0;
                    if (!is_null($item->marks_obtain)) {
                        $data["marks_obtain_" . $item->question_id] = $item->marks_obtain;
                    }
                }
                return $data;
            })->values();

            // Get all questions for this exam
            $questions = DB::table('adm_tran_examination_question')->where('examination_id', $id)->get();
        }
        
        $this->data['exam_details'] = $exam_details;
        $this->data['question_groups'] = $question_groups;
        $this->data['questions'] = $questions;
        $this->data['students_given_exam'] = $students_given_exam;
        $this->data['teacher_id'] = $teacher_id;

        $exam_schedule_details_id = DB::table('adm_mst_examination_configuration')
            ->where('examination_configuration_id', $exam_details->exam_configuration_id)
            ->value('examination_schedule_details_id');


        if (!$exam_schedule_details_id) {
            DB::rollBack();
            return redirect()->back()->withErrors('Schedule details not found.');
        }

        $this->data['examination_schedule_details_id'] = $exam_schedule_details_id;
        
        $this->data['sections'] = DB::table('adm_trn_course_user as cu')
                        ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'cu.section_id')
                        ->join('users', 'users.id', '=', 'cu.user_id')
                        ->where('cu.client_id', Auth::user()->client_id)
                        ->whereIn('cu.course_id', function ($query) use ($teacher_id) {
                            $query->select('course_id')
                                    ->from('adm_trn_course_user')
                                    ->where('user_id', $teacher_id)
                                    ->where('client_id', Auth::user()->client_id);
                        })
                        ->whereNotNull('cu.section_id')
                        ->groupBy('cu.section_id', 'sec.name')
                        ->select('cu.section_id', 'sec.name')
                        ->get();
                        
        $this->data['result_details'] = DB::table('adm_tran_assign_exam_teacher_student as aets')
                                ->where('aets.examination_id',$id)
                                ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
                                ->first();
                                
        return view(view_admin.'.evalution_segrigation.segrigation',$this->data);
    }

    public function saveBulkMarks(Request $request, $exam_type, $id)
    {
        $marksInput = $request->input('marks');
        $exam_schedule_details_id = $request->input('examination_schedule_details_id'); // ✅ Use hidden field

        if (!$exam_schedule_details_id) {
            return redirect()->back()->withErrors('Missing schedule details ID.');
        }

        if (!$marksInput || !is_array($marksInput)) {
            return redirect()->back()->withErrors('No marks data provided.');
        }

        // Filter only valid numeric marks
        $validMarks = array_filter($marksInput, function ($mark) {
            return !is_null($mark) && $mark !== '' && trim($mark) !== '' && is_numeric($mark);
        });

        if (empty($validMarks)) {
            return redirect()->back()->withErrors('No valid marks data provided. Please enter at least one mark.');
        }

        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;

        try {
            DB::beginTransaction();

            $successCount = 0;
            $errorStudents = [];

            foreach ($validMarks as $registration_no => $marks) {
                try {
                    if (!$registration_no || !is_numeric($marks) || $marks < 0) {
                        $errorStudents[] = "RegNo: {$registration_no} => " . $e->getMessage();
                        continue;
                    }

                    $existing = DB::table('adm_tran_tab2')->where([
                        'registration_no' => $registration_no,
                        'examination_schedule_details_id' => $exam_schedule_details_id,
                        'client_id' => $client_id,
                        'marks_type' => 't',
                    ])
                    ->select('tab2_id')
                    ->first();

                    // dd($existing);
                    $data = [
                        'marks' => floatval($marks),
                        'is_active' => 'y',
                        'ready_for_result' => 'n',
                        'updated_by' => $user_id,
                        'updated_at' => now(),
                    ];
                    // dd($data);

                    if ($existing) {
                        // dd(123);
                        // Update only marks and updated fields
                        DB::table('adm_tran_tab2')->where('tab2_id', $existing->tab2_id)->update($data);
                    } else {
                        // dd(1234);
                        // Insert new mark entry
                        $data['created_by'] = $user_id;
                        $data['created_at'] = now();

                        DB::table('adm_tran_tab2')->insert(array_merge([
                            'registration_no' => $registration_no,
                            'examination_schedule_details_id' => $exam_schedule_details_id,
                            'client_id' => $client_id,
                            'marks_type' => 't',
                        ], $data));
                    }

                    $successCount++;
                } catch (\Exception $e) {
                    $errorStudents[] = "{$registration_no} - " . $e->getMessage();
                    \Log::error('Error saving marks for ' . $registration_no . ': ' . $e->getMessage());
                }
            }

            DB::commit();

            $successMessage = "Marks saved successfully for {$successCount} student(s).";
            $successDetails = "Segregated marks entry updated.";

            if (!empty($errorStudents)) {
                $successDetails .= " However, the following error(s) occurred:<br><ul>";
                    foreach ($errorStudents as $err) {
                        $successDetails .= "<li>" . e($err) . "</li>";
                    }
                    $successDetails .= "</ul>";
            }

            return redirect()->back()
                ->with('success', $successMessage)
                ->with('success_details', $successDetails);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Bulk marks save error: ' . $e->getMessage());
            return redirect()->back()->withErrors('An error occurred while saving marks.');
        }
    }

}
