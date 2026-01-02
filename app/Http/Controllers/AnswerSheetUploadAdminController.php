<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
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
use App\StudentExaminationFinalModel;
use App\ExaminationResultModel;
use App\ExaminationResultDetailsModel;
use App\ExaminationQuestionModel;
Use App\StudentExaminationOptionModel;
Use App\StudentExaminationMatchingOptionModel;
use App\Models\ExaminationLessonPlanSchedule;
use App\Models\StudentExamAnswerSheetIndividualUpload;
use App\Models\StudentExamAnswerSheet;

Use App\OfflineQuestionLebel;
Use App\OfflineQuestionSerial;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use App\RoleModel;
use App\User;
use Carbon\Carbon;
use App\Helpers\ImageHelper;

use Mpdf\Mpdf;
use Illuminate\Support\Facades\View;

use DateTime;



class AnswerSheetUploadAdminController extends Controller
{
    public function __construct()
    {
        //return $this->middleware('auth');
    }
    public function answersheet_login(Request $request,$exam_id)
    {
        $exam_id = base64_decode($exam_id);
        if($request->isMethod('post')) {
                $rule  =  array(
                    'email' => 'required',
                    'dob' => 'required'
                  );
                $validator = Validator::make($request->all(),$rule);
                  if($validator->fails()) {                               
                    return redirect()->back()->withErrors($validator->errors()->all())->withInput();   
                  } else {
                    DB::beginTransaction();
                    try {
                        $dob = Carbon::createFromFormat('d-m-Y',$request->dob)->format('Y-m-d');
                        $checkuser = User::where('email',$request->email)->where('dob',$dob)->first();

                        if(isset($checkuser))
                        {
                            Auth::login($checkuser);
                            if(isset($exam_id))
                            {
                                $assign_exam_details1 = AssignExamStudentModel::where('examination_id',$exam_id)
                                ->where('student_id',$checkuser['id'])
                                ->first();
                                $assign_exam_details1_array = $assign_exam_details1 ? $assign_exam_details1->toArray() : [];


                                if(($assign_exam_details1_array))
                                {

                                    return redirect()->route('admin.answer_sheet.answersheet_view', ['assign_exam_student_id' => $assign_exam_details1_array['assign_exam_student_id']]);
                                }
                                else {
                                    return redirect('admin.index')->withErrors('Data does not match.')->withInput();
                                }
                            }
                            else {
                                return redirect('admin.index')->withErrors('Examination ID not correct.')->withInput();
                            }
                            
                        } else {
                           return redirect()->back()->withErrors('Data does not match. Please check your credentials.')->withInput();
                        }

                    }
                    catch(Exception $e) {
                      DB::rollback(); 
                      return back();
                    }
                  }
        }
        else
        {
            $this->data['newexam_id'] = base64_encode($exam_id); 
            return view(view_admin.'.answer_sheet_upload_admin.answer_sheet_login',$this->data);
        }
    }
    
    public function answersheet_view(Request $request, $assign_exam_student_id)
    {
        $assign_exam_student_details = AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->first();
        
        $examination_id = $assign_exam_student_details->examination_id;
        $exam_info = ExaminationLessonPlanSchedule::where('examination_id', $examination_id)->first();

        if (!Auth::check()) {
            return redirect()->route('answer_sheet.login', base64_encode($examination_id));
        }

        $examination_group = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', 'ec.examination_configuration_id')
            ->where('adm_tran_examination.examination_id', $examination_id)
            ->select('ecd.group_name', 'ecd.examination_configuration_details_id', 'ecd.examination_configuration_id')->get();

        $exam_and_userdetails = AssignExamStudentModel::join('adm_tran_examination as e', 'adm_tran_assign_exam_student.examination_id', '=', 'e.examination_id')
            ->join('adm_tran_examination_lesson_plan_schedule as elps', 'elps.examination_id', '=', 'e.examination_id')
            ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
            ->join('users as u', 'u.id', '=', 'adm_tran_assign_exam_student.student_id')
            ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
            ->leftJoin('courses as c', 'c.id', '=', 'ecd.course_id')
            ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assign_exam_student_id)
            ->groupBy('e.examination_id', 'e.name', 'u.full_name', 'c.title', 'elps.start_time', 'e.duration')
            ->select(
                'e.name as exam_name',
                'u.full_name',
                'c.title',
                'elps.start_time',
                'e.duration',
                'e.examination_id'
            )
            ->first();
        
        $slot_invigilator_data = AssignExamStudentModel::join('adm_tran_exam_slot_invigilator_student as esis', 'esis.assign_exam_student_id', '=', 'adm_tran_assign_exam_student.assign_exam_student_id')
            ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assign_exam_student_id)
            ->select('esis.exam_slot_invigilator_id')
            ->first();

        $slot_invigilator_id = $slot_invigilator_data ? $slot_invigilator_data->exam_slot_invigilator_id : 1;

        $this->data['exam_and_userdetails'] = $exam_and_userdetails;

        if ($request->isMethod('post')) {

            if ($request->input('individual_img_check')) {
                $uploadedFiles = 0;
                if ($request->has('file')) {
                    $documentOrders = $request->input('document_order');
                    foreach ($request->file('file') as $groupId => $fileArray) {
                        foreach ($fileArray as $index => $file) {
                            if (is_file($file) && $file->isValid()) {
                                // ✅ FIXED: Use file_upload() which respects S3 configuration
                                $path = ImageHelper::file_upload($file, 'student_exam_answer_sheet_individual_upload');

                                $uploadedFiles += 1;

                                $order = $documentOrders[$groupId][$index] ?? 0;

                                StudentExamAnswerSheetIndividualUpload::create([
                                    'assign_exam_student_id' => $assign_exam_student_id,
                                    'examination_configuration_details_id' => $groupId,
                                    'document_name' => $path,
                                    'document_order' => $order,
                                    'client_id' => Auth::user()->client_id,
                                    'created_by' => Auth::user()->id
                                ]);
                                $file = '';
                            }
                        }
                    }
                }
                if ($uploadedFiles > 0) {
                    return redirect()->route('admin.answer_sheet.answersheet_final_view', $assign_exam_student_id);
                } else {
                    return redirect()->route('admin.answer_sheet.answersheet_view', $assign_exam_student_id)->with('error', 'No File Uploaded.');
                }
            } else {
                if (!$request->hasFile('pdf_file')) {
                    return redirect()->route('admin.answer_sheet.answersheet_view', $assign_exam_student_id)->with('error', 'No PDF File Uploaded.');
                }
                
                $pdf_file = $request->file('pdf_file');
                
                // ✅ FIXED: Use file_upload() which respects S3 configuration
                $path = ImageHelper::file_upload($pdf_file, 'student_ans_files');
                
                $assign_exam_student = AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->first();
                if ($assign_exam_student && $assign_exam_student->start_time) {
                    $lesson_plan_schedule = ExaminationLessonPlanSchedule::where('examination_id', $examination_id)
                        ->select('end_time')
                        ->first();
                    $end_date = $lesson_plan_schedule ? $lesson_plan_schedule->end_time : null;
                    
                    AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)
                        ->update(['end_at' => $end_date]);
                }
                
                AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->update([
                    'all_question_one_file_upload' => $path,
                    'is_upload_one_pdf' => 'y',
                    'is_answer_sheet_upload' => 'y',
                    'updated_by' => Auth::user()->id
                ]);

                return redirect()->route('checkIndividualPaper.live', [
                    'exam_type' => 'e', 
                    'id' => $examination_id, 
                    'slot_invigilator_id' => $slot_invigilator_id 
                ])->with('status', 'Files uploaded successfully.');
            }
                
        } else {
            $assign_exam_student_data = AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->first();
            $answer_sheet_page_remaining_seconds = $assign_exam_student_data->answer_sheet_page_remaining_seconds;

            if ($assign_exam_student_data->is_answer_sheet_upload == 'y') {
                if (Auth::user()->user_type != 'admin' && Auth::user()->user_type != 'invigilator') {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    return redirect()->route('login')->withErrors(['email' => 'You have already uploaded your answer sheets']);
                }
                return redirect()->route('checkIndividualPaper.live', [
                    'exam_type' => 'e', 
                    'id' => $examination_id, 
                    'slot_invigilator_id' => $slot_invigilator_id 
                ])->with('info', 'Answer sheet already uploaded for this student.');
            }

            if (!is_null($answer_sheet_page_remaining_seconds) && $answer_sheet_page_remaining_seconds > 0) {
                $max_answer_sheet_upload_time = $answer_sheet_page_remaining_seconds;
            } else {
                $max_answer_sheet_upload_time = ($exam_info->max_answer_sheet_upload_time) ? (int)$exam_info->max_answer_sheet_upload_time * 60 : 300;
                $update_data = array(
                    'answer_sheet_page_remaining_seconds' => $max_answer_sheet_upload_time
                );
                AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->update($update_data);
            }
            $ins_duration = formatSecondsToMinutesSeconds($max_answer_sheet_upload_time);

            StudentExamAnswerSheetIndividualUpload::where('assign_exam_student_id', $assign_exam_student_id)
                ->delete();

            $this->data['examination_group'] = $examination_group;
            $this->data['assign_exam_student_id'] = $assign_exam_student_id;
            $this->data['ins_duration'] = $ins_duration;
            return view(view_admin . '.answer_sheet_upload_admin.result_view', $this->data); 
        }
    }
    
    public function answerSheetTimerSave(Request $request, $assign_exam_student_id)
    {
      $assign_exam_student_data = AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->first();
      $answer_sheet_page_remaining_seconds = $assign_exam_student_data->answer_sheet_page_remaining_seconds;
      $answer_sheet_page_remaining_seconds = $answer_sheet_page_remaining_seconds-INSTRUCT_PAGE_AJAX_INTERVAL;
      if($answer_sheet_page_remaining_seconds>=0) {
        $update_data = array(
          'answer_sheet_page_remaining_seconds' => $answer_sheet_page_remaining_seconds,
          'updated_by' => $assign_exam_student_data->student_id
        );
        AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->update($update_data);
      }
    }

    public function getResultViewRow(Request $request)
    {
        $i = $request->input('i');
        $group_id = $request->input('group_id');

        $new_qua = '
            <tr>
              <td class="text-center border">' . $i . '<input type="hidden" name="document_order['.$group_id.'][]" class="form-control form-control-sm file-input" value="' . $i . '" /></td>
              <td>
                <div class="d-flex justify-content-between input-group file-upload-wrapper">
                  <input type="file" name="file['.$group_id.'][]" class="form-control form-control-sm file-input" />
                  <button type="button" class="btn btn-instruction btn-sm remove-file" title="Remove file" style="display: none;">
                    <i class="fa fa-times"></i>
                  </button>
                </div>
              </td>
              <!-- <td class="text-center">
                <button type="button" class="btn btn-sm btn-primary">
                  <i class="fa fa-eye"></i>
                </button>
              </td> -->
            </tr>
        ';

        return response($new_qua);
    }

    public function create_pdf($assign_exam_student_id = null)
    {
        if($assign_exam_student_id == null)
        {
            return false;
        }
        // assign_exam_student_id of table adm_tran_student_exam_answer_sheet_individual_upload
        $assign_exam_student_id = $assign_exam_student_id;
        //fetch individual upload from adm_tran_student_exam_answer_sheet_individual_upload    
        $individual_upload = StudentExamAnswerSheetIndividualUpload::where('assign_exam_student_id',$assign_exam_student_id)->orderBy('examination_configuration_details_id','asc')->orderBy('document_order','asc')->get();
        $output = [];

        //dd($individual_upload );
        $uploadsList = array();
        $client_id = 0;
        $all_item = [];
        if(isset($individual_upload) && count($individual_upload)>0){
          //collect image category wise
          foreach ($individual_upload as $item) {
              $key = $item->examination_configuration_details_id;
              $file = $item->document_name;
              $client_id = $item->client_id;

              if (!isset($output[$key])) {
                  $output[$key] = [];
              }
              $output[$key][] = $file;
          }

          // If you want comma-separated file names:
          foreach ($output as $key => $files) {
              $output[$key] = implode(',', $files);
          }

            foreach($individual_upload as $allitem){
                $all_item[] = $allitem->document_name;
            }
        }
        else{
          return;
          //no upload data found
        }

        //generate PDF list wise 
        foreach($output as $i => $items){
          $fileName = explode(',',$items);
          $this->generate_pdf($fileName,$assign_exam_student_id,$i,$client_id);
        }
        //echo "PDF GENERATED";
        $this->generate_all_pdf($all_item,$assign_exam_student_id);    
        return true;
    }


    public function generate_pdf($data,$assign_exam_student_id,$cat_id,$client_id){

        $mpdf = new Mpdf();
        $yourData = array();
        $student_upload_path = '../public/lms_media/student_exam_answer_sheet_individual_upload';
        $student_pdf_path = '../public/lms_media/student_exam_answer_sheet';

        $html = View::make('exam-StudentCopy', ['data' => $data, 'path'=>$student_upload_path])->render();
        $mpdf->WriteHTML($html);
        $file_name = time().$assign_exam_student_id.'-'.$cat_id.'.pdf';
        $savePath = storage_path($student_pdf_path.'/'.$file_name);
        // Save the PDF to the specified path
        $mpdf->Output($savePath, 'F');  // 'F' means file

        //insert into table adm_tran_student_exam_answer_sheet
        $subinput = array(
        'assign_exam_student_id' => $assign_exam_student_id,
        'examination_configuration_details_id' => $cat_id,
        'document_name' =>  $file_name,
        'client_id'  => $client_id
        );
        StudentExamAnswerSheet::insert($subinput);
        return true;
    }

    public function generate_all_pdf($data,$assign_exam_student_id){

        $mpdf = new Mpdf();
        $yourData = array();
        $student_upload_path = '../public/lms_media/student_exam_answer_sheet_individual_upload';
        $student_pdf_path = '../public/lms_media/student_ans_files';

        $html = View::make('exam-StudentCopy', ['data' => $data, 'path'=>$student_upload_path])->render();
        $mpdf->WriteHTML($html);
        $file_name = time().'-'.$assign_exam_student_id.'.pdf';
        $savePath = storage_path($student_pdf_path.'/'.$file_name);
        // Save the PDF to the specified path
        $mpdf->Output($savePath, 'F');  // 'F' means file

        //Update into table adm_tran_student_exam_answer_sheet
        $subinput = array(
        'all_question_one_file_upload' => $file_name,
        'is_process_image_to_pdf' => 'y'    
        );
        AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->update($subinput);    
        return true;
    }

    public function answersheet_final_view(Request $request,$assign_exam_student_id)
    {

        $assign_exam_student_details = AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->first();
        
        $examination_id = $assign_exam_student_details->examination_id;
        $exam_info = ExaminationLessonPlanSchedule::where('examination_id',$examination_id)->first();

      
        $section_set = array();
        $examination_group = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_configuration_details as ecd','ecd.examination_configuration_id','ec.examination_configuration_id')
            ->where('adm_tran_examination.examination_id',$examination_id)
            ->select('ecd.group_name','ecd.examination_configuration_details_id','ecd.examination_configuration_id')->get();

            

                    

                     $student_exam_answer_sheet_individual_upload_data = StudentExamAnswerSheetIndividualUpload::from('adm_tran_student_exam_answer_sheet_individual_upload as seasiu')->where('seasiu.assign_exam_student_id',$assign_exam_student_id)->orderBy('document_order','ASC')->get();

                     if ((count($student_exam_answer_sheet_individual_upload_data) == 0) && ($assign_exam_student_details->is_upload_one_pdf == 'n')) {
                        return redirect()->route('admin.answer_sheet.answersheet_view',$assign_exam_student_id);
                    }



                     if($student_exam_answer_sheet_individual_upload_data)
                     {
                         foreach($student_exam_answer_sheet_individual_upload_data as $key => $value)
                         {
                           $section_set[$value->examination_configuration_details_id][] = $value;
                         }
                    }

                     $this->data['section_set'] = $section_set;



        $exam_and_userdetails = AssignExamStudentModel::join('adm_tran_examination as e', 'adm_tran_assign_exam_student.examination_id', '=', 'e.examination_id')
                ->join('adm_tran_examination_lesson_plan_schedule as elps', 'elps.examination_id', '=', 'e.examination_id')
                ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
                ->join('users as u', 'u.id', '=', 'adm_tran_assign_exam_student.student_id')
                ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
                ->leftJoin('courses as c', 'c.id', '=', 'ecd.course_id')
                ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assign_exam_student_id)
                ->groupBy('e.examination_id', 'e.name', 'u.full_name', 'c.title', 'elps.start_time', 'e.duration')
                ->select(
                    'e.name as exam_name',
                    'u.full_name',
                    'c.title',
                    'elps.start_time',
                    'e.duration',
                    'e.examination_id'
                )
                ->first();

        $this->data['exam_and_userdetails'] = $exam_and_userdetails;

        
          $assign_exam_student_data = AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->first();
          $answer_sheet_page_remaining_seconds = $assign_exam_student_data->answer_sheet_page_remaining_seconds;
         
          //$ins_duration = formatSecondsToMinutesSeconds($max_answer_sheet_upload_time);
          $this->data['examination_group'] = $examination_group;
          $this->data['assign_exam_student_id'] = $assign_exam_student_id;
         // $this->data['ins_duration'] = $ins_duration;

          return view(view_admin . '.answer_sheet_upload_admin.result_final_view',$this->data); 
        
    }
    public function answersheet_final_submit(Request $request)
    {
        if($request->isMethod('post')) {
            $assign_exam_student_id = $request->input('assign_exam_student_id');
            
            StudentExamAnswerSheet::where('assign_exam_student_id', $assign_exam_student_id)
            ->delete();

            
            if(isset($assign_exam_student_id) && ($assign_exam_student_id!=""))
            {
                $check_uploaded_data_exist = StudentExamAnswerSheetIndividualUpload::where('seasiu.assign_exam_student_id', $assign_exam_student_id)->count();
                if($check_uploaded_data_exist > 0)
                {
                    AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->update(['is_answer_sheet_upload'=>'y']);

                    //$this->create_pdf($assign_exam_student_id);
                    Auth::logout(); // Log out the user
                  //$request->session()->invalidate();
                  //$request->session()->regenerateToken();
                    return redirect()->route('login')->with('status', 'Files uploaded successfully.');
                }
            }
        }
    }
    public function process_image_to_pdf()
    {
        $datetime = new DateTime();
        $datetime->modify('-6 hours');
        $previous_date_andtime = $datetime->format('Y-m-d H:i:s');

        $assign_exam_student_list = AssignExamStudentModel::from('adm_tran_assign_exam_student as aes')->join('adm_tran_student_exam_answer_sheet_individual_upload as easiu','easiu.assign_exam_student_id','aes.assign_exam_student_id')->where('aes.is_answer_sheet_upload','y')->where('aes.is_process_image_to_pdf','n')->where('aes.is_upload_one_pdf','n')->whereNull('aes.all_question_one_file_upload')->select('aes.assign_exam_student_id')->first();


        //DB::table('adm_tran_assign_exam_student')->where('assign_exam_student_id',$assign_exam_student_list->assign_exam_student_id)->update(['locking_date'=>now()]);


        if(isset($assign_exam_student_list))
        {
          $this->create_pdf($assign_exam_student_list->assign_exam_student_id);
        }

    }

    public function answersheet_paper(Request $request, $assign_exam_student_id)
    {
        $assign_exam_student_details = AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->first();
        $examination_id = $assign_exam_student_details->examination_id;
        

        $exam_method = AssignExamStudentModel::join('adm_tran_examination as e', 'e.examination_id', '=', 'adm_tran_assign_exam_student.examination_id')
            ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assign_exam_student_id)
            ->first('e.exam_method')->exam_method;
    
        $examination_group = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', 'ec.examination_configuration_id')
            ->leftJoin('adm_tran_student_exam_answer_sheet as seas', function($join) use($assign_exam_student_id) {
                $join->on('seas.examination_configuration_details_id', '=', 'ecd.examination_configuration_details_id')
                    ->where('seas.assign_exam_student_id', '=', $assign_exam_student_id)
                    ->where('seas.is_active', '=', 'y');
            })
            ->where('adm_tran_examination.examination_id', $examination_id)
            ->select(
                'ecd.group_name', 
                'ecd.examination_configuration_details_id', 
                'ecd.examination_configuration_id',
                'seas.document_name',
                'seas.student_exam_answer_sheet_id'
            )
            ->get();
    
        if ($exam_method == 'on') {
            $exam_summary = AssignExamStudentModel::select(
                'adm_tran_assign_exam_student.assign_exam_student_id',
                'e.question_paper_uploaded_file',
                'adm_tran_assign_exam_student.all_question_one_file_upload',
                'adm_tran_assign_exam_student.annoted_file',
                'e.examination_id'
            )
            ->join('adm_tran_examination as e', 'e.examination_id', '=', 'adm_tran_assign_exam_student.examination_id')
            ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assign_exam_student_id)
            ->first();

        } else {
            $exam_summary = AssignExamStudentModel::select(
                'adm_tran_assign_exam_student.assign_exam_student_id',
                'e.question_paper_uploaded_file',
                'adm_tran_assign_exam_student.all_question_one_file_upload',
                'adm_tran_assign_exam_student.annoted_file',
                'e.examination_id'
            )
            ->join('adm_tran_examination as e', 'e.examination_id', '=', 'adm_tran_assign_exam_student.examination_id')
            ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assign_exam_student_id)
            ->groupBy('e.examination_id')
            ->first();

        }
    
        $exam_and_userdetails = AssignExamStudentModel::join('adm_tran_examination as e', 'adm_tran_assign_exam_student.examination_id', '=', 'e.examination_id')
            ->join('adm_tran_examination_lesson_plan_schedule as elps', 'elps.examination_id', '=', 'e.examination_id')
            ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
            ->join('users as u', 'u.id', '=', 'adm_tran_assign_exam_student.student_id')
            ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
            ->leftJoin('courses as c', 'c.id', '=', 'ecd.course_id')
            ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assign_exam_student_id)
            ->groupBy('e.examination_id', 'e.name', 'u.full_name', 'c.title', 'elps.start_time', 'e.duration')
            ->select(
                'e.name as exam_name',
                'u.full_name',
                'c.title',
                'elps.start_time',
                'e.duration',
                'e.examination_id'
            )
            ->first();
    
        // Get consolidated answer sheet file
        $consolidated_answer_sheet = AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)
            ->select('all_question_one_file_upload')
            ->first();
    
        // Process consolidated answer sheet
        $consolidated_file_data = [
            'download_url' => '',
            'file_type' => '',
            'file_name' => '',
            'exists' => false
        ];
    
        if (!empty($consolidated_answer_sheet->all_question_one_file_upload)) {
            // Check existence using file_exists_check (same as images)
            if (ImageHelper::file_exists_check('student_ans_files/'.$consolidated_answer_sheet->all_question_one_file_upload)) {
                $filePath = $consolidated_answer_sheet->all_question_one_file_upload;
                $fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                
                // Get path using file_get_path (same as images)
                $consolidated_file_data['download_url'] = ImageHelper::file_get_path('student_ans_files/' . $filePath);
                $consolidated_file_data['file_type'] = $fileExtension;
                $consolidated_file_data['exists'] = true;
                
                // Set appropriate file name based on type
                switch ($fileExtension) {
                    case 'pdf':
                        $consolidated_file_data['file_name'] = 'Complete Answer Sheet (PDF)';
                        break;
                    case 'zip':
                        $consolidated_file_data['file_name'] = 'Complete Answer Sheet (ZIP)';
                        break;
                    case 'docx':
                        $consolidated_file_data['file_name'] = 'Complete Answer Sheet (Word)';
                        break;
                    default:
                        $consolidated_file_data['file_name'] = 'Complete Answer Sheet';
                        break;
                }
            }
        }
    
        // Process each examination group to add file URLs
        foreach($examination_group as $group) {
            $group->download_url = '';
            $group->file_type = '';
            $group->file_name = '';
            
            if (!empty($group->document_name)) {
                if (ImageHelper::file_exists_check('student_exam_answer_sheet/'.$group->document_name)) {
                    $filePath = $group->document_name;
                    $fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                    
                     $group->download_url = ImageHelper::file_get_path('student_exam_answer_sheet/' . $filePath);
                    $group->file_type = $fileExtension;
                    
                    // Set appropriate file name based on type
                    switch ($fileExtension) {
                        case 'pdf':
                            $group->file_name = $group->group_name . ' Answer Sheet (PDF)';
                            break;
                        case 'png':
                        case 'jpg':
                        case 'jpeg':
                        case 'svg':
                            $group->file_name = $group->group_name . ' Answer Sheet (Image)';
                            break;
                        case 'docx':
                            $group->file_name = $group->group_name . ' Answer Sheet (Word)';
                            break;
                        case 'xlsx':
                            $group->file_name = $group->group_name . ' Answer Sheet (Excel)';
                            break;
                        case 'ppt':
                            $group->file_name = $group->group_name . ' Answer Sheet (PowerPoint)';
                            break;
                        default:
                            $group->file_name = $group->group_name . ' Answer Sheet';
                            break;
                    }
                }
            }
        }
    
        $this->data['exam_and_userdetails'] = $exam_and_userdetails;
        $this->data['examination_group'] = $examination_group;
        $this->data['assign_exam_student_id'] = $assign_exam_student_id;
        $this->data['consolidated_file_data'] = $consolidated_file_data;
    
        return view(view_admin . '.answer_sheet_upload_admin.answer_sheet_view', $this->data);
    }
}
