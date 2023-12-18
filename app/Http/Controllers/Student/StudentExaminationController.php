<?php

namespace App\Http\Controllers\Student;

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
use DataTables;
use App\ProgramModel;


use App\Terms;

////// AMIT SHEE ====
class StudentExaminationController extends Controller
{
    /**
     * List of all types of assigned exams
     * 
     * @return array                                                                                        
     */
    public function index(Request $request)
    {


        $exams = DB::table('adm_tran_examination as e')
        ->join('adm_mst_examination_configuration_details as ed','ed.examination_configuration_id','e.exam_configuration_id')
        ->join('adm_tran_assign_exam_student as aes','aes.examination_id','e.examination_id')
        ->join('users as u','aes.student_id','u.id')
        //->where('ed.course_id', $id)
        ->where('e.client_id', Auth::User()->client_id)
        ->where('e.is_active', 'y');
        if(Auth::User()->user_type == 's')
        {
            $exams =  $exams->where('aes.student_id', Auth::User()->id);
        } 
        $data['exams'] =  $exams->pluck('e.name','e.examination_id')->all();
        if(Auth::user()->role != '2') {
            return redirect()->route('exam_setup');
        }
        
        // return view(view_student.'.examination.index', compact('current_datetime','student_exams'));
        //dd($data['exams']);

        if ($request->ajax()) 
        {            
            $student_id = Auth::user()->id;
            $current_datetime = strtotime(date('Y-m-d H:i:s')); $search_param = array();
            if(isset($request->examination_id) && !empty($request->examination_id)) {
                $search_param['examination_id'] = $request->examination_id;
            } 
            if(isset($request->exam_type) && !empty($request->exam_type)) {
                $search_param['exam_type'] = $request->exam_type;
            } 
            if(isset($request->exam_status) && !empty($request->exam_status)) {
                $search_param['exam_status'] = $request->exam_status;
            }        
            $student_exams = StudentExaminationModel::get_student_examination($student_id,$search_param);
            
            //dd($student_exams);

            return DataTables::of($student_exams)
                ->addIndexColumn()

                ->addColumn('exam_type', function($row){
                    $exam_type = 'N/A';
                    if($row->exam_type == 'e'){
                        $exam_type = 'Examination';
                    } else if($row->exam_type == 'q'){
                        $exam_type = 'Quiz';
                    } else if($row->exam_type == 'a'){
                        $exam_type = 'Assignment';
                    }
                    

                    return $exam_type;
                })
                ->addColumn('schedule', function($row){
                    $schedule = '<span style="font-size: 13px;">'.date('d M Y h:iA', strtotime($row->start_time)) ."<br>". date('d M Y h:iA', strtotime($row->end_at)).'</span>';                    

                    return $schedule;
                })
                ->addColumn('duration', function($row){               
                    $duration = number_format($row->duration).' Min';
                    return $duration;
                })
                ->addColumn('total_marks', function($row){               
                    $total_marks = number_format($row->total_marks);
                    return $total_marks;
                })

                ->addColumn('action', function($row){
                    $action = 'N/A';
                    if($row->exam_scheduled_status == 'yet_to_start'){
                        $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.preprocessing",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-4 "><button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light">Start Exam</button></div></form>';
                    }
                    else if($row->exam_scheduled_status == 'resume_exam'){
                        $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.resume_exam",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-4 "><button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light">Resume Exam</button></div></form>';
                    }
                    else if($row->exam_scheduled_status == 'expired'){
                        $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="#")">'.csrf_field().'<div class="text-right mt-4 "><button type="button" name="processed_examination" class="btn btn-danger waves-effect waves-light">Expired</button></div></form>';
                    }
                    else if($row->exam_scheduled_status == 'completed'){
                        if($row->result_publish_type == 'i' || $row->result_process_status == 'c'){
                            $action = '<div class="text-right mt-4 ">
                            <a href="'.route("myexams.result",$row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light" title="Show Result"><i class="fa fa-id-card-o"></i> Show Result</a>
                            </div>';
                        } else {
                            $action = '<div class="text-right mt-4 ">
                                <button type="button" class="btn btn-warning waves-effect waves-light">Not yet published</button>
                            </div>';
                        }
                    } else {
                            $action = '<form class="pre-process-examination" name="pre_process_examination" method="post")">'.csrf_field().'<div class="text-right mt-4 "><button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light">Start Exam</button></div></form>';
                    }

                    return $action;
                })

                
                ->rawColumns(['action','exam_type','schedule'])
                ->make(true);
        } else {            
            return view(view_student.'.examination.index',$data);
        }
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
            }
            if(StudentExaminationModel::where('student_id',$student_id)->exists()) {
                StudentExaminationModel::where('student_id',$student_id)->delete();
            }

            if(StudentExaminationOptionModel::where('student_id',$student_id)->exists()) {
                StudentExaminationOptionModel::where('student_id',$student_id)->delete();
            }

            if(StudentExaminationMatchingOptionModel::where('student_id',$student_id)->exists()) {
                StudentExaminationMatchingOptionModel::where('student_id',$student_id)->delete();
            }

            if(ExaminationResultDetailsModel::where('student_id',$student_id)->exists()) {
                ExaminationResultDetailsModel::where('student_id',$student_id)->delete();
            }
            $assign_exam_data[]=[
                'examination_id'=>$id,
                //'batch_id'=>0,
                'student_id'=>$student_id,
                'client_id'=>1,
                'created_by'=>$student_id
            ];
            AssignExamStudentModel::insert($assign_exam_data);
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
        $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
        Session::put('exam_session', ['assign_exam_student_id' => $current_exam->assign_exam_student_id, 'examination_id' => $current_exam->examination_id, 'exam_name' => $current_exam->name, 'total_questions' => $total_questions, 'duration' => (int)$current_exam->duration.':00', 'is_paused' => $current_exam->is_paused, 'time_elapsed' => $current_exam->time_elapsed]);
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
        AssignExamStudentModel::where('examination_id',$exam_session['examination_id'])->where('student_id',$student_id)->update(['start_time'=>date('Y-m-d H:i:s')]);
        return redirect()->route('myexams.start');
    }

    public function start_exam()
    {

        $current_datetime = date('Y-m-d H:i:s');
        $exam_session = Session::get('exam_session');
        if(empty($exam_session)) {
            return redirect()->route('myexams.show');
        }
        $student_id = Auth::user()->id;
        $exam_session['exam_start_time'] = $current_datetime;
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
                return view('front.exam_paper_sectional_non_timed',compact('exam_session','exam_settings','examination_question_groups','all_question_one_file_upload'));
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
            $data['success'] = 2;
            $data['message'] = 'Successfully Cleared Answered';
        } 
        return Response::json($data);
    }

    public function pause_exam(Request $request)
    {
        $exam_session = Session::get('exam_session');
        $student_id = Auth::user()->id;
        $update_data = array(
            'is_paused' => 'y',
            'updated_by' => Auth::user()->id
        );
        AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->update($update_data);
        $current_exam = StudentExaminationModel::get_student_examination($student_id, $exam_session['examination_id'])->first();
        if(!$current_exam) {
            return redirect()->back();
        }
        $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
        Session::put('exam_session', ['assign_exam_student_id' => $current_exam->assign_exam_student_id, 'examination_id' => $current_exam->examination_id, 'exam_name' => $current_exam->name, 'total_questions' => $total_questions, 'duration' => (int)$current_exam->duration.':00', 'is_paused' => $current_exam->is_paused, 'time_elapsed' => $current_exam->time_elapsed]);
        $data['success'] = 1;
        $data['message'] = 'Successfully Paused';
        return Response::json($data);
    }

    public function resume_exam(Request $request)
    {
        $exam_session = Session::get('exam_session');
        $student_id = Auth::user()->id;
        $examination_id = $request->input('examination_id');
        $update_data = array(
            'is_paused' => 'n',
            'updated_by' => Auth::user()->id
        );
        AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->update($update_data);
        $current_exam = StudentExaminationModel::get_student_examination($student_id, $examination_id)->first();
        if(!$current_exam) {
            return redirect()->back();
        }
        $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
        Session::put('exam_session', ['assign_exam_student_id' => $current_exam->assign_exam_student_id, 'examination_id' => $current_exam->examination_id, 'exam_name' => $current_exam->name, 'total_questions' => $total_questions, 'duration' => (int)$current_exam->duration.':00', 'is_paused' => $current_exam->is_paused, 'time_elapsed' => $current_exam->time_elapsed]);
        return redirect()->route('myexams.start');
    }

    protected function save_time_elapsed($exam_session)
    {
        $current_datetime = date('Y-m-d H:i:s');
        $to_time = strtotime($current_datetime);
        $from_time = strtotime($exam_session['exam_start_time']);
        $update_data = array(
            'time_elapsed' => round(abs($to_time - $from_time) / 60),
            'updated_by' => Auth::user()->id
        );
        AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->update($update_data);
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
                // File extension
                $extension = $file->getClientOriginalExtension();
                // File Name
                $filename = 'S'.$student_id.time().'.'.$extension;
                // File upload location
                $location = AWS_PATH.'/'.AWS_PATH_FOLDER.'/';
                // Upload file
                $file->move($location,$filename);
                // Remove if file exist
                if(!empty($all_question_one_file_upload)){
                    if(file_exists(AWS_PATH.'/'.$all_question_one_file_upload)){
                        unlink(AWS_PATH.'/'.$all_question_one_file_upload);
                    }
                }
                //Update DB Data
                $update_data = array(
                    'all_question_one_file_upload' => AWS_PATH_FOLDER.'/'.$filename,
                    'updated_by' => $student_id
                );
                //Update Query
                AssignExamStudentModel::where('examination_id', '=', $examination_id)->where('student_id', '=', $student_id)->update($update_data);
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
            'question_review' => 'required'
        ]);
        if ($validator->fails()) {
            $data['success'] = 0;
            $data['message'] = $validator->errors()->first('file');// Error response
        } else {
            $student_examination_id = $request->input('student_examination_id');
            $update_data['student_remark'] = $request->input('question_review');
            StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)->update($update_data);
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

    public function end_exam()
    {


        $current_datetime = date('Y-m-d H:i:s');
        $exam_session = Session::get('exam_session');
        $examination_id = $exam_session['examination_id'];
        $assign_exam_student_id = $exam_session['assign_exam_student_id'];

        dd($assign_exam_student_id);
        AssignExamStudentModel::where('assign_exam_student_id', '=', $assign_exam_student_id)->update(['end_at'=>$current_datetime]);
        $result_publish_type = ExaminationModel::where('examination_id', '=', $examination_id)->first(['result_publish_type'])->result_publish_type;
        if($result_publish_type == 'i') {
            ExaminationResultDetailsModel::prepare_student_exam_result($assign_exam_student_id);
            AssignExamStudentModel::where('assign_exam_student_id', '=', $assign_exam_student_id)->update(['is_result_publish'=>'y']);
        }
        return redirect()->route('myexams.result',$assign_exam_student_id);
    }

    public function exam_result(Request $request, $assign_exam_student_id)
    {

            // $this->data['program_id'] = 20;
            // $this->data['term_id'] = 21;
            // $this->data['course_id'] = 57;
            // $this->data['exam_id'] = 1;

            // $this->data['programs'] = ProgramModel::getStudentPrograms();
            // $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);
            $chartData = array();

        $student_id = Auth::user()->id;

        $this->data['exam_info'] = AssignExamStudentModel::join('adm_tran_examination as e','e.examination_id','adm_tran_assign_exam_student.examination_id')
        ->join('adm_mst_examination_name as c','c.examination_name_id','e.examination_name_id')
        ->join('users as u','u.id','adm_tran_assign_exam_student.student_id')

        ->where('adm_tran_assign_exam_student.assign_exam_student_id',$assign_exam_student_id)->select('adm_tran_assign_exam_student.assign_exam_student_id','e.name','e.start_time','c.name','u.fname','u.lname','u.email','adm_tran_assign_exam_student.is_result_publish')->first();



       
        $this->data['id'] = $assign_exam_student_id;
        $this->data['result_summary_details'] = ExaminationModel::getResultSummaryDetails($assign_exam_student_id);
        //dd($this->data['result_summary_details']);

        $request->exam_id = 1;

        if($request->exam_id)
        {

            $this->data['Rank_list'][0] = array(
                'id' => 188,
                'fname' => 'DemoStu',
                'mname' => '',
                'lname' => 'one',
                'email' => 'DemoStu1@gmail.com',
                'group_name' => '',
                'configuration_name' => 'Instance result',
                'get_marks' => 3,
                'total_marks' => 5.00,
                'get_correct' => 3,
                'not_attempted' => 1,
                'total_question' => 5,
                'get_incorrect' => 1,
                'pass_marks' => 5,
                'examination_configuration_details_id' => 1,
                'examination_id' => 1,
                'student_rank' => 1
            );

            if(count($this->data['Rank_list'])){


                $my_rank_sql[0]['id'] = 188;
                $my_rank_sql[0]['fname'] = 'DemoStu';
                $my_rank_sql[0]['mname'] = '';
                $my_rank_sql[0]['lname'] = 'one';
                $my_rank_sql[0]['email'] = 'DemoStu1@gmail.com';
                $my_rank_sql[0]['group_name'] = '';
                $my_rank_sql[0]['configuration_name'] = 'Instance result';
                $my_rank_sql[0]['get_marks'] = 3;
                $my_rank_sql[0]['total_marks'] = 5.00;
                $my_rank_sql[0]['get_correct'] = 3;
                $my_rank_sql[0]['not_attempted'] = 1;
                $my_rank_sql[0]['total_question'] = 5;
                $my_rank_sql[0]['get_incorrect'] = 1;
                $my_rank_sql[0]['pass_marks'] = 2;
                $my_rank_sql[0]['examination_configuration_details_id'] = 1;
                $my_rank_sql[0]['examination_id'] = 1;
                $my_rank_sql[0]['student_rank'] = 1;

                $this->data['my_rank'] = $my_rank = (object)$my_rank_sql[0];

                //echo $my_rank->total_marks;dd();

                //dd($this->data['my_rank']); 
                /*Get persentage*/
                $get_persentage = $my_rank->total_marks ? ($my_rank->get_marks / $my_rank->total_marks * 100) : 0; 

                /*Get Accuracy*/
                $get_accuracy = ($my_rank->total_question - $my_rank->not_attempted) ? ($my_rank->get_correct * 100) / ($my_rank->total_question - $my_rank->not_attempted)  : 0; 

                /*Correct Persentage*/
                $correct_persentage = $my_rank->get_correct*100/$my_rank->total_question;



                /*In correct Persentage*/
                $incorrect_persentage = $my_rank->get_incorrect*100/$my_rank->total_question;


                /*Not Attemp*/

                $not_atm_persentage = $my_rank->not_attempted*100/$my_rank->total_question;

                $chartData = array(
                  'analysisChart' => array(
                    'labels' => ['Correct '.$correct_persentage.'%', 'Incorrect '.$incorrect_persentage.'%', 'Not Attempted '.$not_atm_persentage.'%'],
                    'series' => [$correct_persentage, $incorrect_persentage, $not_atm_persentage],
                    'correctValue' => $correct_persentage
                  ),
                  'accuracyChart' => array(
                    'series' => [$get_accuracy],
                  ),

                  
                
                  'percentileChart' => array(
                    'series' => [$get_persentage],
                  )
                );



            




            } 
            else
            {
              $this->data['exam_id'] = null;
            }
         
      }
      $this->data['chartData'] = json_encode($chartData);





        $this->data['title'] = __('adminstaticword.Result');
       
        return view(view_student.'.examination.result',$this->data);

        //return view('front.exam_result_satyajit',$this->data); 
    }

    public function view_exam_paper(Request $request)
    {

        $this->data['title'] = __('adminstaticword.View Exam Paper');
       
        return view(view_student.'.examination.view_exam_paper',$this->data);
    }
    public function print_view_exam_paper(Request $request)
    {

        $this->data['title'] = __('adminstaticword.Print View Exam Paper');
       
        return view(view_student.'.examination.print_view_exam_paper',$this->data);
    }

    public function questionPaperTemplate(Request $request,$examination_id)
    {
     
   
        $student_id = Auth::user()->id;
        if(AssignExamStudentModel::where('student_id',$student_id)->exists()) {
        AssignExamStudentModel::where('student_id',$student_id)->delete();
        }
        if(StudentExaminationModel::where('student_id',$student_id)->exists()) {
            StudentExaminationModel::where('student_id',$student_id)->delete();
        }

        if(StudentExaminationOptionModel::where('student_id',$student_id)->exists()) {
            StudentExaminationOptionModel::where('student_id',$student_id)->delete();
        }

        if(StudentExaminationMatchingOptionModel::where('student_id',$student_id)->exists()) {
            StudentExaminationMatchingOptionModel::where('student_id',$student_id)->delete();
        }

        if(ExaminationResultDetailsModel::where('student_id',$student_id)->exists()) {
            ExaminationResultDetailsModel::where('student_id',$student_id)->delete();
        }
        $assign_exam_data[]=[
        'examination_id'=>$examination_id,
        'student_id'=>$student_id,
        'client_id'=>1,
        'created_by'=>$student_id
        ];
        AssignExamStudentModel::insert($assign_exam_data);
        $current_exam = StudentExaminationModel::get_student_examination($student_id, $examination_id)->first();
        //dd($current_exam->toArray());
        $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
        $duration_hours = floor((int)$current_exam->duration / 60);
        $duration_minutes = ((int)$current_exam->duration % 60);
        $format = '';
        $duration = '';
        if($duration_hours > 0 || $duration_minutes > 0)
        {
            if($duration_minutes > 0) 
            {
                if($duration_hours > 0) {
                    $format .= ($duration_hours>1) ? '%d Hrs ' : '%d Hr ';
                    $format .= ($duration_minutes>1) ? '%d Mins' : '%d Min';
                    $duration = sprintf($format, $duration_hours, $duration_minutes);
                } else {
                    $format .= ($duration_minutes>1) ? '%d Mins' : '%d Min';
                    $duration = sprintf($format, $duration_minutes);
                }
            } else {
                $format .= ($duration_hours>1) ? '%d Hrs' : '%d Hr';
                $duration = sprintf($format, $duration_hours);
            }
        }

        $exam_session = [
        'assign_exam_student_id' => $current_exam->assign_exam_student_id,
        'examination_id' => $current_exam->examination_id, 
        'exam_name' => $current_exam->name,
        'exam_instruction' => $current_exam->instruction,
        'exam_date' => date('d-m-Y',strtotime($current_exam->start_time)),
        'exam_meridiem' => (date('H',strtotime($current_exam->start_time))>12) ? 'Second Half' : 'First Half',
        'total_questions' => $total_questions, 
        'duration' => $duration
        ];

        StudentExaminationModel::init_student_exam($student_id,$exam_session['examination_id']);
        $exam_settings = ExaminationModel::where('examination_id',$exam_session['examination_id'])
        ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->first();
        $examination_question_groups = StudentExaminationModel::get_examination_question_group($exam_session['assign_exam_student_id']);
        $examination_questions = StudentExaminationModel::prepare_examination_questions($student_id,$exam_session['assign_exam_student_id']);


        if(empty($examination_questions)) {
            return redirect()->route('admin.exam_setup');
        }
        $exam_session['total_marks'] = 0;
        foreach($examination_question_groups as $group_key => $examination_question_group) {
            foreach($examination_questions as $examination_question) {
                if($examination_question_group->examination_configuration_details_id == $examination_question->examination_configuration_details_id)
                {
                    $exam_session['total_marks'] = $exam_session['total_marks'] + (int)$examination_question->weightage;
                    $examination_question_groups[$group_key]->examination_questions[] = $examination_question;
                }
            }
        }
        return view('front.question_paper_template.t1',compact('exam_session','examination_question_groups','examination_questions'));
    }

}