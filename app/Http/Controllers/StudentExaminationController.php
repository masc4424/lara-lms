<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Carbon;
use Session;
use DB;
use Auth;
use App\Course;
use App\CourseTemplateModel;
use App\CourseStructureModel;
use App\CourseStructureContentSessionModel;
use App\QuestionPaperQuestionModel;
use App\ExaminationModel;
use App\ExaminationConfigurationDetailsModel;
use App\AssignExamStudentModel;
use App\StudentExaminationModel;
use App\ExaminationResultModel;
use App\ExaminationResultDetailsModel;
use App\ExaminationQuestionModel;
Use App\StudentExaminationOptionModel;
Use App\StudentExaminationMatchingOptionModel;

Use App\OfflineQuestionLebel;
Use App\OfflineQuestionSerial;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use App\RoleModel;

use App\Helpers\ImageHelper;
use App\Models\ActivityLog;
use App\Models\ExamLessonPlan;
class StudentExaminationController extends Controller
{
    /**
     * List of all types of assigned exams
     * 
     * @return array                                                                                        
     */
    public function index()
    {
        if(Auth::user()->role != '2') {
            return redirect()->route('exam_setup');
        }
        $student_id = Auth::user()->id;
        $current_datetime = strtotime(date('Y-m-d H:i:s'));
        $student_exams = StudentExaminationModel::get_student_examination($student_id);
        //dd($student_exams->toArray());
        return view('student.my_exam', compact('current_datetime','student_exams'));
    }

    /**
     * List of all types of assigned exams
     * 
     * @return array                                                                                        
     */
    public function courses()
    {
        if(Auth::user()->role != '2') {
            return redirect()->route('exam_setup');
        }
        $student_id = Auth::user()->id;
        $course = Course::all();
        //dd($course->toArray());
        return view('student.my_course', compact('course'));
    }

    /**
     * List of all types of assigned exams
     * 
     * @return array                                                                                        
     */
    public function view_course($id)
    {
        if(Auth::user()->role != '2') {
            return redirect()->route('exam_setup');
        }
        $course = Course::find($id);
        return view('student.view_course', compact('course'));
    }

    public function show_grid(Request $request)
    {
        $id = $request->input('id');
        $course = Course::find($id);
        $parent_course_template_id = $request->input('template_id');
        $parent_course_structure_id = $request->input('struct_id');
        $template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)->where('course_template_id', '=' ,$parent_course_template_id)->first();
        $parent_template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)->where('parent_course_template_id', '=' ,$parent_course_template_id)->first();
        if($template && $template->is_leaf_node == 'y')
        {
        $html  = '<div class="row">';
        $html .= '  <div class="col-md-12"><h4><i class="fa fa-hand-o-right" aria-hidden="true"></i> '.__('adminstaticword.Content').'</h4></div>';
        $html .= '</div>';
        $contents = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')->where('course_structure_id', '=' ,$parent_course_structure_id)->get();
        $html .= '<ul class="connected-sortable droppable-area1">';
        foreach ($contents as $key => $content) {
            $content_route = (in_array($content->code,['link','video'])) ? $content->media_content : route('mycourse.view_course_content',$content->course_structure_content_session_id);
            $html .= '<li class="draggable-item">
                        <a href="'.$content_route.'" target="_blank"><i class="fa '.$content->icon.'"></i><span class="ml-10">'.$content->media_title.'</span></a>
                    </li>';
        }
        $html .= '</ul>';
        }
        else
        {
        $html  = '<div class="row">';
        $html .= '  <div class="col-md-12"><h4><i class="fa fa-hand-o-right" aria-hidden="true"></i> '.$parent_template->name.'</h4></div>';
        $html .= '</div>';
        $structures = CourseStructureModel::join('adm_tran_course_template', 'adm_tran_course_structure.course_template_id', '=', 'adm_tran_course_template.course_template_id')->where('course_id', '=' ,$course->id)->where('parent_course_structure_id', '=' , $parent_course_structure_id)->get();
        foreach ($structures as $key => $structure) {
            $html .= '<div class="panel box box-custom">
                        <div class="box-header">
                        <h4 class="box-title"><a data-toggle="collapse" data-parent="#accordion" href="#collapse'.$structure->course_structure_id.'" class="radio-course-structure" data-id="courseStructure'.$structure->course_structure_id.'" data-template="'.$structure->course_template_id.'" data-value="'.$structure->course_structure_id.'" data-structure-name="'.$structure->title.'"><i class="fa fa-folder" aria-hidden="true"></i> '.$structure->title.'</a></h4>
                        </div>
                        <div id="collapse'.$structure->course_structure_id.'" class="panel-collapse collapse">
                        <div class="box-body">
                            <div class="course-structure" id="courseStructure'.$structure->course_structure_id.'"></div>
                        </div>
                        </div>
                    </div>';
        }
        }
        
        echo $html;
    }

    public function view_course_content($content_session_id)
    {
        $course_structure_content_session = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                            ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                            ->where('course_structure_content_session_id', '=' ,$content_session_id)
                            ->first(['course_structure_content_session_id','course_structure_id','media_title','media_content','media_path','code']);

        $structure = CourseStructureModel::find($course_structure_content_session->course_structure_id);
        $parent_course_structure_id = $structure->parent_course_structure_id;
        $structure_hierarchy[] = $structure->title;
        while($parent_course_structure_id>0) {
        $temp_structure = CourseStructureModel::find($parent_course_structure_id);
        $parent_course_structure_id = $temp_structure->parent_course_structure_id;
        $structure_hierarchy[] = $temp_structure->title;
        }
        $breadcrumb = array_reverse($structure_hierarchy);
        //dd($breadcrumb);
        $course = Course::find($structure->course_id);
        return view('student.cms_content_view',compact('course','breadcrumb','course_structure_content_session'));
    }

    public function pre_processing_exam(Request $request,$slug,$id)
    {
        $current_datetime = date('Y-m-d H:i:s');
        $student_id = Auth::user()->id;
        $student_role = Auth::user()->role;

        if(Auth::user()->user_type != 's' && Gate::check('myexams.preprocessing')) {
   

            if(AssignExamStudentModel::where('student_id',$student_id)->exists()) {
                AssignExamStudentModel::where('student_id',$student_id)->delete();
                ActivityLog::create_activity_log('delete', 'Assign Exam Student', '-100');
            }
            if(StudentExaminationModel::where('student_id',$student_id)->exists()) {
                StudentExaminationModel::where('student_id',$student_id)->delete();
                ActivityLog::create_activity_log('delete', 'Student Exam', '-100');
            }

            if(StudentExaminationOptionModel::where('student_id',$student_id)->exists()) {
                StudentExaminationOptionModel::where('student_id',$student_id)->delete();
                ActivityLog::create_activity_log('delete', 'Student Exam Option', '-100');
            }

            if(StudentExaminationMatchingOptionModel::where('student_id',$student_id)->exists()) {
                StudentExaminationMatchingOptionModel::where('student_id',$student_id)->delete();
                ActivityLog::create_activity_log('delete', 'Student Exam Matching Option', '-100');
            }

            if(ExaminationResultDetailsModel::where('student_id',$student_id)->exists()) {
                ExaminationResultDetailsModel::where('student_id',$student_id)->delete();
                ActivityLog::create_activity_log('delete', 'Exam Result Details', '-100');
            }
            $assign_exam_data[]=[
                'examination_id'=>$id,
                //'batch_id'=>0,
                'student_id'=>$student_id,
                'client_id'=>1,
                'created_by'=>$student_id
            ];
            AssignExamStudentModel::insert($assign_exam_data);
            ActivityLog::create_activity_log('create', 'Assign Exam Student', '-100');
            $current_exam = StudentExaminationModel::get_student_examination($student_id, $id)->first();
        } else if(Auth::user()->user_type == 's') {

            $current_exam = StudentExaminationModel::get_student_examination($student_id, ['examination_id'=>$id])->first();

        }
        else
        {
            return redirect()->back();
        }
        if(!$current_exam) {
            return redirect()->back();
        }
        //dd($current_exam->toArray());
        $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
        Session::put('exam_session', ['assign_exam_student_id' => $current_exam->assign_exam_student_id, 'examination_id' => $current_exam->examination_id, 'exam_name' => $current_exam->name, 'total_questions' => $total_questions, 'duration' => (int)$current_exam->duration_pending.':00', 'is_paused' => $current_exam->is_paused, 'time_elapsed' => $current_exam->time_elapsed]);
        return redirect()->route('myexams.instruction');
    }

    public function instruction(Request $request)
    {
        $exam_session = Session::get('exam_session');
        if(empty($exam_session)) 
        {
            return redirect()->route('myexams.show');
        }
        return view('front.exam_instruction',compact('exam_session'));
    }

    public function processing_exam(Request $request)
    {
        $exam_session = Session::get('exam_session');


        if(empty($exam_session)) 
        {
            return redirect()->route('myexams.show');
        }
        $student_id = Auth::user()->id;
        StudentExaminationModel::init_student_exam($student_id,$exam_session['examination_id']);
        ActivityLog::create_activity_log('create', 'Student Exam', '-100');

        
        AssignExamStudentModel::where('examination_id',$exam_session['examination_id'])->where('student_id',$student_id)->update(['start_time'=>date('Y-m-d H:i:s')]);
        ActivityLog::create_activity_log('update', 'Assign Exam Student', $exam_session['examination_id']);
        return redirect()->route('myexams.start');
    }

    public function start_exam()
    {
        $current_datetime = date('Y-m-d H:i:s');
        $exam_session = Session::get('exam_session');
        $student_id = Auth::user()->id;
        $student_role = Auth::user()->role;
        $assign_exam_data = AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->first();
        $update_data = array(
            'time_elapsed' => NULL,
            'total_time_elapsed' => $assign_exam_data->total_time_elapsed + $assign_exam_data->time_elapsed,
            'updated_by' => Auth::user()->id
        );
        AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->update($update_data);
        if(Auth::user()->user_type != 's' && Gate::check('myexams.preprocessing')) 
        {
            $current_exam = StudentExaminationModel::get_student_examination($student_id, $exam_session['examination_id'])->first();
        } else if(Auth::user()->user_type == 's') {
            $current_exam = StudentExaminationModel::get_student_examination($student_id, ['examination_id'=>$exam_session['examination_id']])->first();
        }
        if(!$current_exam) {
            return redirect()->back();
        }
        $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
        $exam_session = ['assign_exam_student_id' => $current_exam->assign_exam_student_id, 'examination_id' => $current_exam->examination_id, 'exam_name' => $current_exam->name, 'total_questions' => $total_questions, 'duration' => (int)$current_exam->duration_pending.':00', 'is_paused' => $current_exam->is_paused, 'time_elapsed' => $current_exam->time_elapsed];
        Session::put('exam_session', $exam_session);
        if(empty($exam_session)) {
            return redirect()->route('myexams.show');
        }
        $student_id = Auth::user()->id;
        $exam_session['exam_start_time'] = $current_datetime;
        AssignExamStudentModel::where('examination_id',$exam_session['examination_id'])->where('student_id',$student_id)->update(['start_time'=>$current_datetime]);
        Session::put('exam_session',$exam_session);
        $exam_settings = ExaminationModel::where('examination_id',$exam_session['examination_id'])
                                        ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->first();
       
        //dd($exam_settings->toArray());
        $examination_question_groups = StudentExaminationModel::get_examination_question_group($exam_session['assign_exam_student_id']);
        $examination_questions = StudentExaminationModel::prepare_examination_questions($student_id,$exam_session['assign_exam_student_id']);
        //dd($examination_questions);
        if(empty($examination_questions)) {
            return redirect()->route('myexams.show');
        }
        $all_question_one_file_upload = AssignExamStudentModel::where('examination_id', '=', $exam_session['examination_id'])->where('student_id', '=', $student_id)->first(['all_question_one_file_upload'])->all_question_one_file_upload;
        ////DB::table('adm_tran_assign_exam_student')->where('examination_id', '=', $exam_session['examination_id'])->where('student_id', '=', $student_id)->update(['start_time'=>$current_datetime]);
        if($exam_settings->exam_template_type != 'ns') {
            if($exam_settings->exam_template_type == 'snt')
            {
                foreach($examination_question_groups as $group_key => $examination_question_group) {
                    foreach($examination_questions as $examination_question) {
                        if($examination_question_group->examination_configuration_details_id == $examination_question->examination_configuration_details_id)
                        {
                            $examination_question_groups[$group_key]->examination_questions[] = $examination_question;
                        }
                    }
                }
              
                return view('front.exam_paper_sectional_non_timed_ais',compact('exam_session','exam_settings','examination_question_groups','all_question_one_file_upload'));
            }
            else
            {
                $duration = 0;
                foreach($examination_question_groups as $group_key => $examination_question_group) {
                    foreach($examination_questions as $examination_question) {
                        if($examination_question_group->examination_configuration_details_id == $examination_question->examination_configuration_details_id)
                        {
                            $examination_question_groups[$group_key]->examination_questions[] = $examination_question;
                        }
                    }
                    $duration = $duration+(int)$examination_question_group->duration_in_minutes;
                }
                $exam_session['duration'] = (int)$duration.':00';
                Session::put('exam_session',$exam_session);

           
                return view('front.AIS_exam_paper_sectional_with_timed',compact('exam_session','exam_settings','examination_question_groups','all_question_one_file_upload')); 
            }
        } else {



            //return view('front.exam_paper_no_section',compact('exam_session','exam_settings','examination_questions','all_question_one_file_upload'));
            
            return view('front.exam_paper_no_section_ais',compact('exam_session','exam_settings','examination_questions','all_question_one_file_upload'));
        }
    }

    public function save_answer(Request $request)
    {
        $exam_session = Session::get('exam_session');
        $this->save_time_elapsed($exam_session);
        $student_examination_id = $request->input('student_examination_id');
        $sequence_number = $request->input('sequence_number');
        $question_type = $request->input('question_type');
        $question_group = $request->input('question_group');
        $answer_fields = 'ans';
        $total_fields = 5;
        if($question_type == 6) {
            $answer_fields = 'desc_ans';
            $total_fields = 2;  
        }
        $answer_options = $request->input('answer_option');
        if($exam_session['is_paused']=='y')
        {
            $data['success'] = 1;
            $data['message'] = 'Successfully Paused';
        }
        else
        {
            if(isset($answer_options[$sequence_number]) && $answer_options[$sequence_number] != NULL) {
                $i=1;
                $update_data = [];
                if(is_array($answer_options[$sequence_number])) {
                    foreach($answer_options[$sequence_number] as $ans) {
                        $field_ans =$answer_fields.$i;
                        $update_data[$field_ans] = $ans;
                        $i++;
                    }
                } else {
                    $field_ans = $answer_fields.$i;
                    $update_data[$field_ans] = $answer_options[$sequence_number];
                }
                $max_attempt_question = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id', '=', $question_group)->first(['max_attempt_question'])->max_attempt_question;
                $total_grouped_question_answered = StudentExaminationModel::where('assign_exam_student_id', '=', $exam_session['assign_exam_student_id'])->where('examination_configuration_details_id', '=', $question_group)->where('is_student_answered', '=', 'y')->count();
                $already_answered = StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)->first(['is_student_answered'])->is_student_answered;
                if($total_grouped_question_answered < $max_attempt_question || $already_answered == 'y')
                {
                    $data['success'] = 1;
                    $data['message'] = 'Successfully Answered';
                    $update_data['is_student_answered'] = 'y';
                    StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)->update($update_data);
                    ActivityLog::create_activity_log('update', 'Student Exam', $student_examination_id);
                }
                else
                {
                    $data['success'] = 0;
                    $data['message'] = 'You cannot answer more than '.$max_attempt_question.' questions';
                } 
            } else {
                $update_data = [];
                for($i=1; $i<=$total_fields; $i++) {
                    $field_ans =$answer_fields.$i;
                    $update_data[$field_ans] = NULL;
                }
                $update_data['is_student_answered'] = 'n';
                StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)->update($update_data);
                ActivityLog::create_activity_log('update', 'Student Exam', $student_examination_id);
                $data['success'] = 2;
                $data['message'] = 'Successfully Cleared Answered';
            }
        }
        return Response::json($data);
    }

    public function pause_exam(Request $request)
    {
        $exam_session = Session::get('exam_session');
        $student_id = Auth::user()->id;
        $examination_id = $request->input('examination_id');
        $update_data = array(
            'is_paused' => 'y',
            'updated_by' => Auth::user()->id
        );
        AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->update($update_data);
        $current_exam = StudentExaminationModel::get_student_examination($student_id, $examination_id)->first();
        if(!$current_exam) {
            return redirect()->back();
        }
        $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
        Session::put('exam_session', ['assign_exam_student_id' => $current_exam->assign_exam_student_id, 'examination_id' => $current_exam->examination_id, 'exam_name' => $current_exam->name, 'total_questions' => $total_questions, 'duration' => (int)$current_exam->duration_pending.':00', 'is_paused' => $current_exam->is_paused, 'time_elapsed' => $current_exam->time_elapsed]);
        $data['success'] = 1;
        $data['message'] = 'Successfully Paused';
        return Response::json($data);
    }

    public function resume_exam(Request $request,$slug,$id)
    {
        $student_id = Auth::user()->id;
        if(Auth::user()->user_type != 's' && Gate::check('myexams.preprocessing')) {
            $current_exam = StudentExaminationModel::get_student_examination($student_id, $id)->first();
        } else {
            $current_exam = StudentExaminationModel::get_student_examination($student_id, ['examination_id'=>$id])->first();
        }
        $update_data = array(
            'is_paused' => 'n',
            'updated_by' => Auth::user()->id
        );
        if(!$current_exam) {
            return redirect()->back();
        }
        AssignExamStudentModel::where('assign_exam_student_id', $current_exam->assign_exam_student_id)->update($update_data);
        ActivityLog::create_activity_log('update', 'Assign Exam Student', $current_exam->assign_exam_student_id);
        $current_exam = StudentExaminationModel::get_student_examination($student_id, ['examination_id'=>$id])->first();
        $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
        Session::put('exam_session', ['assign_exam_student_id' => $current_exam->assign_exam_student_id, 'examination_id' => $current_exam->examination_id, 'exam_name' => $current_exam->name, 'total_questions' => $total_questions, 'duration' => (int)$current_exam->duration_pending.':00', 'is_paused' => $current_exam->is_paused, 'time_elapsed' => $current_exam->time_elapsed]);
        return redirect()->route('myexams.start');
    }

    protected function save_time_elapsed($exam_session)
    {
        $current_datetime = date('Y-m-d H:i:s');
        $to_time = strtotime($current_datetime);
        $assign_exam_data = AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->first();
        $from_time = strtotime($assign_exam_data->start_time); 
        $time_elapsed = round(abs($to_time - $from_time) / 60);
        $time_elapsed = ($time_elapsed==0) ? 1 : $time_elapsed;
        $update_data = array(
            'time_elapsed' => $time_elapsed,
            'updated_by' => Auth::user()->id
        );
        AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->update($update_data);
        ActivityLog::create_activity_log('update', 'Assign Exam Student', $exam_session['assign_exam_student_id']);
    }

    public function save_answer_file(Request $request)
    {
        $exam_session = Session::get('exam_session');
        $examination_id = $exam_session['examination_id'];
        $student_id = Auth::user()->id;
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:jpg,jpeg,pdf,doc|max:5120'
        ]);
        if ($validator->fails()) {
            $data['success'] = 0;
            $data['message'] = $validator->errors()->first('file');// Error response
        } else {
            if($request->file('file')) {
                $all_question_one_file_upload = AssignExamStudentModel::where('examination_id', '=', $examination_id)->where('student_id', '=', $student_id)->first(['all_question_one_file_upload'])->all_question_one_file_upload;
                $file = $request->file('file');
                
                $filename = ImageHelper::file_upload($file,'student_ans_files',$all_question_one_file_upload);

                //Update DB Data
                $update_data = array(
                    'all_question_one_file_upload' => $filename,
                    'updated_by' => $student_id
                );
                //Update Query
                AssignExamStudentModel::where('examination_id', '=', $examination_id)->where('student_id', '=', $student_id)->update($update_data);
                ActivityLog::create_activity_log('update', 'Assign Exam Student', '-100');
                // Response
                $data['success'] = 1;
                $data['message'] = 'File Uploaded Successfully!';
                $data['filename'] = $filename;
            } else {
                // Response
                $data['success'] = 2;
                $data['message'] = 'File not uploaded.'; 
            }
        }
        return Response::json($data); 
    }

    public function mark_review(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_examination_id' => 'required',
        ]);
        if ($validator->fails()) {
            $data['success'] = 0;
            $data['message'] = $validator->errors()->first('file');// Error response
        } else {
            $student_examination_id = $request->input('student_examination_id');
            $update_data['student_remark'] = $request->input('question_review');
            StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)->update($update_data);
            ActivityLog::create_activity_log('update', 'Student Exam', $student_examination_id);
            $data['success'] = 1;
            $data['message'] = 'Review Submitted Successfully!';
        }
        return Response::json($data);
    }

    public function clear_answer(Request $request)
    {
        $student_examination_id = $request->input('student_examination_id');
        $sequence_number = $request->input('sequence_number');
        $update_data = [];
        for($i=1;$i<=5;$i++) {
            $field_ans = 'ans'.$i;
            $update_data[$field_ans] = NULL;
        }
    }

    public function end_exam(Request $request)
    {
        
        $current_datetime = date('Y-m-d H:i:s');
        $exam_session = Session::get('exam_session');
        $this->save_time_elapsed($exam_session);
        $examination_id = $exam_session['examination_id'];
        $assign_exam_student_id = $exam_session['assign_exam_student_id'];
        AssignExamStudentModel::where('assign_exam_student_id', '=', $assign_exam_student_id)->update(['end_at'=>$current_datetime]);
        ActivityLog::create_activity_log('update', 'Assign Exam Student', $assign_exam_student_id);
        $result_publish_type = ExaminationModel::where('examination_id', '=', $examination_id)->first(['result_publish_type'])->result_publish_type;
        
        
        if($result_publish_type == 'i') {
            ExaminationResultDetailsModel::prepare_student_exam_result($assign_exam_student_id);
            AssignExamStudentModel::where('assign_exam_student_id', '=', $assign_exam_student_id)->update(['is_result_publish'=>'y']);
            ActivityLog::create_activity_log('update', 'Assign Exam Student', $assign_exam_student_id);
            //return redirect()->route('myexams.result',$assign_exam_student_id);
            
            $data['redirect_url'] = route('myexams.result',$assign_exam_student_id);
            $data['publish_type'] = "i";


        } else {

            $data['redirect_url'] = route('myexams.show');
            $data['publish_type'] = "ba";
            $data['message'] = "Please come back once result is published by Admin!";            
        }

        return Response::json($data);
        
    }

    public function exam_result($assign_exam_student_id)
    {

   
        $student_id = Auth::user()->id;



        $this->data['exam_info'] = AssignExamStudentModel::join('adm_tran_examination as e','e.examination_id','adm_tran_assign_exam_student.examination_id')
        ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

            $join->on('elps.examination_id', '=', 'adm_tran_assign_exam_student.examination_id')
    
                 ->orOn('elps.course_structure_content_session_id', '=', 'adm_tran_assign_exam_student.course_structure_content_session_id')
    
                 ->orOn('elps.routine_lesson_plan_session_id', '=', 'adm_tran_assign_exam_student.routine_lesson_plan_session_id')
    
                 ->orOn('elps.course_survey_header_id', '=', 'adm_tran_assign_exam_student.course_survey_header_id');
    
        })
        ->join('adm_mst_examination_name as c','c.examination_name_id','e.examination_name_id')
        ->join('users as u','u.id','adm_tran_assign_exam_student.student_id')

        ->where('adm_tran_assign_exam_student.assign_exam_student_id',$assign_exam_student_id)->select('adm_tran_assign_exam_student.assign_exam_student_id','e.name','elps.start_time','c.name','u.fname','u.lname','u.email','adm_tran_assign_exam_student.is_result_publish')->first();



       

        $this->data['result_summary_details'] = ExaminationModel::getResultSummaryDetails($assign_exam_student_id);
        //dd($this->data['result_summary_details']);
       


        return view('front.exam_result_satyajit',$this->data); 
    }

    public function questionPaperTemplate(Request $request,$examination_id,$type,$question_set=null)
    {

        if($type == 'off')
        {

            
            $this->data['examination_info']=$examination_info = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_name as en','en.examination_name_id','ec.examination_name_id')
            ->where('examination_id',$examination_id)
            ->select('adm_tran_examination.*','en.name as examinamtion_name','ec.total_marks','ec.is_nat_exam_format')->first();

            
            $this->data['examination_question_groups']= $examination_question_groups = StudentExaminationModel::get_examination_question_group_admin($examination_info->examination_id);
           
            $section_details = array();
            $sl_no=array();
            $off_line_question_lebel_id=array();
            $question_details = array();
            // $examination_questions = array();
            if(isset($examination_question_groups) && (count($examination_question_groups) > 0))
            {

                foreach($examination_question_groups as $key => $examination_question_groups_val)
                {
                    
                    $section_details[$key]= $examination_question_groups_val;

                    if(isset($examination_question_groups_val->examination_configuration_details_id))
                    {
                        $examination_configuration_details_id = $examination_question_groups_val->examination_configuration_details_id;


                        if($this->data['examination_info']->is_nat_exam_format == "y")
                        {
                            $ecd_question= StudentExaminationModel::prepare_examination_questions_paper_admin_off_line_saffal($examination_info->examination_id,$examination_configuration_details_id,$question_set);
                        }
                        else
                        {
                            $ecd_question= StudentExaminationModel::prepare_examination_questions_paper_admin_off_line($examination_info->examination_id,$examination_configuration_details_id);
                        }
                        

                        //dd($ecd_question);
                        foreach($ecd_question as $key1=>$row_val)
                        {


                            //dd($row_val);
                            
                            $sl_no[$key][$row_val->off_line_question_sl_id] = [
                            'sl_no'=>$row_val->sl_no,
                            'question_sl_txt'=>$row_val->question_sl_txt,
                            'marks_division'=>$row_val->marks_division,
                            'total_marks'=>$row_val->total_marks,

                            'off_line_question_sl_id' => $row_val->off_line_question_sl_id   
                            ];



                            $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id] = [

                                'lebel_order_no'=>$row_val->lebel_order_no,
                                'lebel_txt'=>$row_val->lebel_txt,
                                'lql_marks_division'=>$row_val->lql_marks_division,
                                'lql_total_marks'=>$row_val->lql_total_marks,
                                'add_on_opt'=>$row_val->add_on_opt,
                                'off_line_question_lebel_id'=>$row_val->off_line_question_lebel_id

                            ];

                            if($row_val->paragraph_contain_id){

                                $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id]['contain'] = $row_val->contain;

                            }
                            else
                            {
                                 $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id]['contain'] = null;
                            }

                            $question_details[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id][] = $row_val;

                        }




                    }
                               
                }
            }
            

            
            $this->data['section_details']=$section_details;
            $this->data['sl_no']=$sl_no;
            $this->data['off_line_question_lebel_id']= $off_line_question_lebel_id;
            $this->data['question_details'] = $question_details;
            //dd($this->data['sl_no']);
            $this->data['paper_question_sl_no']=0;
            
            if($this->data['examination_info']->is_nat_exam_format == "y"){
                return view('front.question_paper_template.offline_paper_amit',$this->data);
            } else {
                return view('front.question_paper_template.offline_paper_avik',$this->data);
            }
            
            
        }
        else if($type == 'doc')
        {


            $this->data['examination_info']=$examination_info = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_name as en','en.examination_name_id','ec.examination_name_id')
            ->where('examination_id',$examination_id)
            ->select('adm_tran_examination.*','en.name as examinamtion_name','ec.total_marks','ec.is_nat_exam_format')->first();






            $this->data['examination_question_groups']= $examination_question_groups = StudentExaminationModel::get_examination_question_group_admin($examination_info->examination_id);


           
            $section_details = array();
            $sl_no=array();
            $off_line_question_lebel_id=array();
            $question_details = array();
            // $examination_questions = array();
            if(isset($examination_question_groups) && (count($examination_question_groups) > 0))
            {

                foreach($examination_question_groups as $key => $examination_question_groups_val)
                {
                    
                    $section_details[$key]= $examination_question_groups_val;

                    if(isset($examination_question_groups_val->examination_configuration_details_id))
                    {
                        $examination_configuration_details_id = $examination_question_groups_val->examination_configuration_details_id;
                     
                        $ecd_question= StudentExaminationModel::prepare_examination_questions_paper_admin_off_line($examination_info->examination_id,$examination_configuration_details_id);

                        //dd($ecd_question);
                        foreach($ecd_question as $key1=>$row_val)
                        {


                            //dd($row_val);
                            
                            $sl_no[$key][$row_val->off_line_question_sl_id] = [
                            'sl_no'=>$row_val->sl_no,
                            'question_sl_txt'=>$row_val->question_sl_txt,
                            'marks_division'=>$row_val->marks_division,
                            'total_marks'=>$row_val->total_marks,

                            'off_line_question_sl_id' => $row_val->off_line_question_sl_id   
                            ];



                            $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id] = [

                                'lebel_order_no'=>$row_val->lebel_order_no,
                                'lebel_txt'=>$row_val->lebel_txt,
                                'lql_marks_division'=>$row_val->lql_marks_division,
                                'lql_total_marks'=>$row_val->lql_total_marks,
                                'add_on_opt'=>$row_val->add_on_opt,
                                'off_line_question_lebel_id'=>$row_val->off_line_question_lebel_id

                            ];

                            if($row_val->paragraph_contain_id){

                                $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id]['contain'] = $row_val->contain;

                            }
                            else
                            {
                                 $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id]['contain'] = null;
                            }

                            $question_details[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id][] = $row_val;

                        }




                    }
                               
                }
            }
            

            
            $this->data['section_details']=$section_details;
            $this->data['sl_no']=$sl_no;
            $this->data['off_line_question_lebel_id']= $off_line_question_lebel_id;
            $this->data['question_details'] = $question_details;

            if($this->data['examination_info']->is_nat_exam_format == "y"){

                return view('front.question_paper_template.offline_paper_word_amit',$this->data);
                
            } else {
                
                return view('front.question_paper_template.offline_paper_word_avik',$this->data);
            }

            //return view('front.question_paper_template.offline_paper_word_satyajit_test',$this->data);
            
        }


        else if($type == 'doc_con_img')
        {


            $this->data['examination_info']=$examination_info = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_name as en','en.examination_name_id','ec.examination_name_id')
            ->where('examination_id',$examination_id)
            ->select('adm_tran_examination.*','en.name as examinamtion_name','ec.total_marks','ec.is_nat_exam_format')->first();






            $this->data['examination_question_groups']= $examination_question_groups = StudentExaminationModel::get_examination_question_group_admin($examination_info->examination_id);


           
            $section_details = array();
            $sl_no=array();
            $off_line_question_lebel_id=array();
            $question_details = array();
            // $examination_questions = array();
            if(isset($examination_question_groups) && (count($examination_question_groups) > 0))
            {

                foreach($examination_question_groups as $key => $examination_question_groups_val)
                {
                    
                    $section_details[$key]= $examination_question_groups_val;

                    if(isset($examination_question_groups_val->examination_configuration_details_id))
                    {
                        $examination_configuration_details_id = $examination_question_groups_val->examination_configuration_details_id;
                     
                       


                        if($this->data['examination_info']->is_nat_exam_format == "y")
                        {
                            $ecd_question= StudentExaminationModel::prepare_examination_questions_paper_admin_off_line_saffal($examination_info->examination_id,$examination_configuration_details_id,$question_set);
                        }
                        else
                        {
                            $ecd_question= StudentExaminationModel::prepare_examination_questions_paper_admin_off_line($examination_info->examination_id,$examination_configuration_details_id);
                        }
                        


                        //dd($ecd_question);
                        foreach($ecd_question as $key1=>$row_val)
                        {


                            //dd($row_val);
                            
                            $sl_no[$key][$row_val->off_line_question_sl_id] = [
                            'sl_no'=>$row_val->sl_no,
                            'question_sl_txt'=>$row_val->question_sl_txt,
                            'marks_division'=>$row_val->marks_division,
                            'total_marks'=>$row_val->total_marks,

                            'off_line_question_sl_id' => $row_val->off_line_question_sl_id   
                            ];



                            $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id] = [

                                'lebel_order_no'=>$row_val->lebel_order_no,
                                'lebel_txt'=>$row_val->lebel_txt,
                                'lql_marks_division'=>$row_val->lql_marks_division,
                                'lql_total_marks'=>$row_val->lql_total_marks,
                                'add_on_opt'=>$row_val->add_on_opt,
                                'off_line_question_lebel_id'=>$row_val->off_line_question_lebel_id

                            ];

                            if($row_val->paragraph_contain_id){

                                $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id]['contain'] = $row_val->contain;

                            }
                            else
                            {
                                 $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id]['contain'] = null;
                            }

                            $question_details[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id][] = $row_val;

                        }




                    }
                               
                }
            }
            

            
            $this->data['section_details']=$section_details;
            $this->data['sl_no']=$sl_no;
            $this->data['off_line_question_lebel_id']= $off_line_question_lebel_id;
            $this->data['question_details'] = $question_details;

            //return view('front.question_paper_template.offline_paper_word',$this->data);


              $this->data['paper_question_sl_no']=0;
            
            if($this->data['examination_info']->is_nat_exam_format == "y"){
                return view('front.question_paper_template.offline_paper_word_satyajit_test_net',$this->data);
            } else {
                return view('front.question_paper_template.offline_paper_word_avik_test',$this->data);
            }


            
            
        }

        else if($type == 'preview')
        {
            

            $this->data['examination_info']=$examination_info = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_name as en','en.examination_name_id','ec.examination_name_id')
            ->where('examination_id',$examination_id)
            ->select('adm_tran_examination.*','en.name as examinamtion_name','ec.total_marks','ec.is_nat_exam_format')->first();

            //dd($this->data['examination_info']);
            $button_disabled = 'n';
            $button_disabled_class = '';
            if(isset($this->data['examination_info']->is_examination_paper_generate) && ($this->data['examination_info']->is_examination_paper_generate == 'on'))
            {
                $button_disabled = 'y';
                $button_disabled_class = 'disabled';
            }
            else
            {
                $button_disabled = 'n';
                $button_disabled_class = '';
            }

            $this->data['button_disabled'] = $button_disabled;
            $this->data['button_disabled_class'] = $button_disabled_class;

            $this->data['examination_question_groups']= $examination_question_groups = StudentExaminationModel::get_examination_question_group_admin($examination_info->examination_id);

            //dd($this->data['examination_question_groups']);


           
            $section_details = array();
            $sl_no=array();
            $off_line_question_lebel_id=array();
            $question_details = array();
            // $examination_questions = array();
            if(isset($examination_question_groups) && (count($examination_question_groups) > 0))
            {


                foreach($examination_question_groups as $key => $examination_question_groups_val)
                {
                

                    $section_details[$key]= $examination_question_groups_val;

                    if(isset($examination_question_groups_val->examination_configuration_details_id))
                    {



                        $examination_configuration_details_id = $examination_question_groups_val->examination_configuration_details_id;

                        //dd($examination_info->examination_id,$examination_configuration_details_id);
                     
                        $ecd_question= StudentExaminationModel::prepare_examination_questions_paper_admin_off_line($examination_info->examination_id,$examination_configuration_details_id);

                        //dd($ecd_question);
                        foreach($ecd_question as $key1=>$row_val)
                        {


                           
                            
                            $sl_no[$key][$row_val->off_line_question_sl_id] = [
                            'sl_no'=>$row_val->sl_no,
                            'question_sl_txt'=>$row_val->question_sl_txt,
                            'marks_division'=>$row_val->marks_division,
                            'total_marks'=>$row_val->total_marks,
                            'option_columns_no' => $row_val->option_columns_no, 
                            'off_line_question_sl_id' => $row_val->off_line_question_sl_id   
                            ];



                            $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id] = [

                                'lebel_order_no'=>$row_val->lebel_order_no,
                                'lebel_txt'=>$row_val->lebel_txt,
                                'lql_marks_division'=>$row_val->lql_marks_division,
                                'lql_total_marks'=>$row_val->lql_total_marks,
                                'add_on_opt'=>$row_val->add_on_opt,
                                'off_line_question_lebel_id'=>$row_val->off_line_question_lebel_id

                            ];

                            if($row_val->paragraph_contain_id){

                                $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id]['contain'] = $row_val->contain;

                            }
                            else
                            {
                                 $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id]['contain'] = null;
                            }

                            $question_details[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id][] = $row_val;

                        }

                    }
                               
                }
            }
            

            $this->data['section_details']=$section_details;
            $this->data['sl_no']=$sl_no;

            //dd($this->data['sl_no']);
            $this->data['off_line_question_lebel_id']= $off_line_question_lebel_id;
            $this->data['question_details'] = $question_details;


            $this->data['loginrole'] = RoleModel::where('name',Auth::user()->last_login_role)->first();
            $this->data['next_action_role'] = RoleModel::where('dependent_role_id',$this->data['loginrole']->id)->first();
            //dd($this->data['next_action_role']);
            if($this->data['examination_info']->is_nat_exam_format == "y"){
                return view('front.question_paper_template.offline_paper_pre_view_amit',$this->data);
            } else {
                return view('front.question_paper_template.offline_paper_pre_view_avik',$this->data);
            }
            
        }

        else
        {
            $examination_info = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_name as en','en.examination_name_id','ec.examination_name_id')
            ->where('examination_id',$examination_id)
            ->select('adm_tran_examination.*','en.name as examinamtion_name','ec.total_marks','ec.is_nat_exam_format')
            ->first();

            $scheduleDetail = DB::table('adm_tran_examination_lesson_plan_schedule')
            ->where('examination_id', $examination_id)
            ->first();
        
            $this->data['scheduleDetail'] = $scheduleDetail;


            $total_questions = ExaminationQuestionModel::where('examination_id', '=', $examination_info->examination_id)->count();
         
            
            $exam_session = [
            
            'examination_id' => $examination_info->examination_id, 
            'exam_name' => $examination_info->name,
            'exam_instruction' => $examination_info->instruction,
            'exam_date' => date('d-m-Y',strtotime($examination_info->start_time)),
            'exam_meridiem' => (date('H',strtotime($examination_info->start_time))>12) ? 'Second Half' : 'First Half',
            'total_questions' => $total_questions, 
            'duration' => $examination_info->duration,
            'full_marks' => $examination_info->total_marks
            ];

            $examination_question_groups = StudentExaminationModel::get_examination_question_group_admin($examination_info->examination_id);


           // $examination_questions = array();
            if(isset($examination_question_groups) && (count($examination_question_groups) > 0))
            {

                foreach($examination_question_groups as $key => $examination_question_groups_val)
                {
                    if(isset($examination_question_groups_val->examination_configuration_details_id))
                    {
                        $examination_configuration_details_id = $examination_question_groups_val->examination_configuration_details_id;
                        $examination_question_groups[$key]->examination_questions = StudentExaminationModel::prepare_examination_questions_paper_admin($examination_info->examination_id,$examination_configuration_details_id);
                    }
                    else
                    {
                        $examination_question_groups[$key]->examination_questions = '';
                    }              
                }
            }
            /*else
            {
                $examination_question_groups[$key]->examination_questions = ''; // Commented error code
            }*/
            
            
            if ($examination_question_groups->isEmpty()) {
                // Session::flash('error', "Question Not found");
                return redirect()->back()->with('error', 'Question Not found');
            }

            $checkIsLessonPlanExam = ExamLessonPlan::where('examination_id', $examination_id)->count();
            if($checkIsLessonPlanExam >= 1){
                return view('front.question_paper_template.lesson_plan_question',compact('exam_session','examination_question_groups','examination_info','type', 'scheduleDetail'));
            } else {
                return view('front.question_paper_template.t1',compact('exam_session','examination_question_groups','examination_info','type', 'scheduleDetail'));
            }        
            
        }        
    }


    public function export_doex(Request $request)
    {


        $phpWord = new PhpWord();

        // Create a new section
        $section = $phpWord->addSection();

        // Your HTML content from Laravel Blade view
        $htmlContent = '<b>Hello</b>, this is content from your Laravel Blade view.';

        // Convert HTML entities to characters
        $decodedHtml = html_entity_decode($htmlContent);

        // Add the decoded HTML content to the section
        $section->addText($decodedHtml);

        // Save the document
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save(storage_path('document.docx'));

        //header('Content-Type: application/octet-stream');

        //return response()->download(storage_path('document.docx'));
    





            /* $phpWord = new PhpWord();

        // Create a new section
        $section = $phpWord->addSection();

        // Add content to the section

       $content =  view('front.question_paper_template.offline_paper_export')->render();
       //return $content;


        //$section->addHtml($content);

        $section->addText('<b>Hello<b>, this is content from your Laravel Blade view.');

        // Save the document
        $filename = 'exported_document.docx';
        $phpWord->save(storage_path($filename));

        // Return a response or redirect as needed

         ob_end_clean();
        ob_start();
        return response()->download(storage_path($filename))->deleteFileAfterSend(true);*/
    



       /* $phpWord = new PhpWord();

        // Create a new section
        $section = $phpWord->addSection();

        // Render the Blade view content
        $content = view('front.question_paper_template.offline_paper_export')->render();

        // Add content to the section
        $section->addText($content);

        // Save the document
        $filename = 'exported_document.docx';
        $phpWord->save(storage_path($filename));
        ob_end_clean();
        ob_start();
        return response()->download(storage_path($filename), 'exported_document.docx', [
    'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
])->deleteFileAfterSend(true);
*/
    

    }




    public function adminResult(Request $request,$examination_id,$type=null)
    {




        $this->data['examination_info'] = $examination_info = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
        ->join('adm_mst_examination_name as en','en.examination_name_id','ec.examination_name_id')
        ->where('examination_id',$examination_id)
        ->select('adm_tran_examination.*','en.name as examinamtion_name','ec.total_marks')->first();
        // dd($examination_info);
        $scheduleDetail = DB::table('adm_tran_examination_lesson_plan_schedule')
            ->where('examination_id', $examination_id)
            ->first();
        
        $this->data['scheduleDetail'] = $scheduleDetail;
        // dd($this->data['scheduleDetail']);


        $this->data['configeration_details_info'] =ExaminationConfigurationDetailsModel::where('examination_configuration_id',$examination_info->exam_configuration_id)->get();




        $basic_export_array = [0,1,2,3,4,5];
       
        //dd($this->data['export_table_array']);


        $this->data['result_details'] = ExaminationModel::getAdminResult($examination_id);

        //dd($this->data['result_details'][0]['result_details']);

        


        if($type == 'ind')
        {
            return view('front.question_paper_template.admin_full_result_ind',$this->data);
        }
        else if($type == 'excel')
        {
           
            return view('front.question_paper_template.admin_full_result_excel',$this->data);
        }
        else if($type == 'ais_section_wise_details_exam')
        {
           
            return view('front.question_paper_template.admin_full_result_ais_excel',$this->data);
        }
        else if($type == 'excel_section')
        {
            $ins_val = 5;

            foreach($this->data['configeration_details_info'] as $key=>$value)
            {
                $basic_export_array[] = ++$ins_val;
            }

            $basic_export_array[] = ++$ins_val;
            $basic_export_array[] = ++$ins_val;
            $basic_export_array[] = ++$ins_val;
           
           


            

            $this->data['export_table_array'] = json_encode($basic_export_array);
           
            return view('front.question_paper_template.admin_full_result_excel_section',$this->data);
        }
        else
        {
            return view('front.question_paper_template.admin_full_result',$this->data);
        }

        
      

        
       
    }


    public function questionPaperTemplateSlEdit(Request $request,$off_line_question_sl_id = null)
    {

        if($request->isMethod('post')) {

          $rule  =  array(
            
          );
          $validator = Validator::make($request->all(),$rule);
          if($validator->fails()) {
            return response()->json(['status'=>0, 'message'=>$validator->errors()]);
          } else {
            DB::beginTransaction();
            try {
              $data = OfflineQuestionSerial::where('off_line_question_sl_id',$off_line_question_sl_id)->first();

               $inputLableData = [
         
           'sl_no'=> $request->sl_no,
            'question_sl_txt'=> $request->question_sl_txt,
            'marks_division'=> $request->marks_division,
            'total_marks'=> $request->total_marks,
           
            'updated_by' => Auth::User()->id
          ];

          //dd($inputLableData);
              
              OfflineQuestionSerial::where('off_line_question_sl_id',$off_line_question_sl_id)->update($inputLableData);
              ActivityLog::create_activity_log('update', 'Offline Question Serial', $off_line_question_sl_id);
              
              DB::commit();


              return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Semester')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$request->name])]);
            }
            catch(Exception $e) {
                dd($e);
              DB::rollback(); 
              return back();
            }
          }
        } else {
          $this->data['title'] = __('adminstaticword.Update').' lebel of question';
          $this->data['row'] = OfflineQuestionSerial::where('off_line_question_sl_id',$off_line_question_sl_id)->first();
          $formHtml = view('front.question_paper_template.lebele_of_sl_edit', $this->data)->render();
          return \Response::json(['html'=>$formHtml, 'action'=>route('myexams.questionPaperTemplateSlEdit',$off_line_question_sl_id)]);


        }
    }

    public function questionPaperTemplateLabelEdit(Request $request,$off_line_question_lebel_id=null)
    {


        if($request->isMethod('post')) {

          $rule  =  array(
            
          );
          $validator = Validator::make($request->all(),$rule);
          if($validator->fails()) {
            return response()->json(['status'=>0, 'message'=>$validator->errors()]);
          } else {
            DB::beginTransaction();
            try {
              $data = OfflineQuestionLebel::where('off_line_question_lebel_id',$off_line_question_lebel_id)->first();

               $inputLableData = [
         
           'lebel_order_no' => $request->lebel_order_no,
            'lebel_txt' => $request->lebel_txt,
            'marks_division' =>$request->lable_marks_division,
           'total_marks' => $request->lable_total_marks,
            'updated_by' => Auth::User()->id
          ];

          //dd($inputLableData);
              
              OfflineQuestionLebel::where('off_line_question_lebel_id',$off_line_question_lebel_id)->update($inputLableData);
              ActivityLog::create_activity_log('update', 'Offline Question Lebel', $off_line_question_lebel_id);
              
              DB::commit();


              return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Semester')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$request->name])]);
            }
            catch(Exception $e) {
                dd($e);
              DB::rollback(); 
              return back();
            }
          }
        } else {
          $this->data['title'] = __('adminstaticword.Update').' lebel of question';
          $this->data['row'] = OfflineQuestionLebel::where('off_line_question_lebel_id',$off_line_question_lebel_id)->first();
          $formHtml = view('front.question_paper_template.lebele_of_question_edit', $this->data)->render();
          return \Response::json(['html'=>$formHtml, 'action'=>route('myexams.questionPaperTemplateLabelEdit',$off_line_question_lebel_id)]);


        }

    
    }

    public function questionPaperTemplateNumberEdit(Request $request,$examination_question_id=null)
    {


        if($request->isMethod('post')) {

          $rule  =  array(
            
          );
          $validator = Validator::make($request->all(),$rule);
          if($validator->fails()) {
            return response()->json(['status'=>0, 'message'=>$validator->errors()]);
          } else {
            DB::beginTransaction();
            try {
              $data = ExaminationQuestionModel::where('examination_question_id',$examination_question_id)->first();

               $inputLableData = [
         
           'off_line_question_sl' => $request->off_line_question_sl,
           'position_order' => $request->position_order,
           'option_columns_no' => $request->option_columns_no
          ];

          //dd($inputLableData);
              
              ExaminationQuestionModel::where('examination_question_id',$examination_question_id)->update($inputLableData);
              ActivityLog::create_activity_log('update', 'Exam Question', $examination_question_id);
              
              DB::commit();


              return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.question').' '.__('adminstaticword.number')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$request->name])]);
            }
            catch(Exception $e) {
                dd($e);
              DB::rollback(); 
              return back();
            }
          }
        } else {
          $this->data['title'] = __('adminstaticword.Update').' number of question';
          $this->data['row'] = ExaminationQuestionModel::where('examination_question_id',$examination_question_id)->first();//dd($this->data['row']);
          $formHtml = view('front.question_paper_template.number_of_question_edit', $this->data)->render();
          return \Response::json(['html'=>$formHtml, 'action'=>route('myexams.questionPaperTemplateNumberEdit',$examination_question_id)]);


        }

    
    }

}