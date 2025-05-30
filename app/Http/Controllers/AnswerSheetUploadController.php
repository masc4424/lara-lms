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

Use App\OfflineQuestionLebel;
Use App\OfflineQuestionSerial;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use App\RoleModel;
use App\User;
use Carbon\Carbon;
use App\Helpers\ImageHelper;



class AnswerSheetUploadController extends Controller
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

                                    return redirect()->route('answer_sheet.answersheet_view', ['assign_exam_student_id' => $assign_exam_details1_array['assign_exam_student_id']]);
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
            return view(view_admin.'.answer_sheet_upload.answer_sheet_login',$this->data);
        }
    }
    public function answersheet_view(Request $request,$assign_exam_student_id)
    {
        $assign_exam_student_details = AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->first();
        
        $examination_id = $assign_exam_student_details->examination_id;
        $exam_info = DB::table('adm_tran_examination_lesson_plan_schedule')->where('examination_id',$examination_id)->first();

        if (!Auth::check()) {
            return redirect()->route('answer_sheet.login',base64_encode($examination_id));
        }

        $examination_group = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_configuration_details as ecd','ecd.examination_configuration_id','ec.examination_configuration_id')
            ->where('adm_tran_examination.examination_id',$examination_id)
            ->select('ecd.group_name','ecd.examination_configuration_details_id','ecd.examination_configuration_id')->get();

        


        if($request->isMethod('post')) {

            DB::table('adm_tran_assign_exam_student')->where('assign_exam_student_id',$assign_exam_student_id)->update(['is_answer_sheet_upload'=>'y']);


            $uploadedFiles = [];
            if($request->has('file')) {
                $documentOrders = $request->input('document_order');
                foreach($request->file('file') as $groupId => $fileArray) {
                    foreach ($fileArray as $index => $file) {
                         if (is_file($file) && $file->isValid()) {
                                $path = ImageHelper::file_upload_with_prefix($file,'student_exam_answer_sheet_individual_upload',uniqid());
                                $uploadedFiles[$groupId][] = $path;

                                    $order = $documentOrders[$groupId][$index] ?? 0;

                                    DB::table('adm_tran_student_exam_answer_sheet_individual_upload')->insert([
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
            if(count($uploadedFiles) > 0)
            {
              Auth::logout(); // Log out the user
              $request->session()->invalidate();
              $request->session()->regenerateToken();
              return redirect()->route('login')->with('status', 'Files uploaded successfully.');
            }
            else
            {
              Auth::logout(); // Log out the user
              $request->session()->invalidate();
              $request->session()->regenerateToken();
              return redirect()->route('login')->with('status', 'Files uploaded successfully.');
            }
            
        }
        else
        {
          $assign_exam_student_data = AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->first();
          $answer_sheet_page_remaining_seconds = $assign_exam_student_data->answer_sheet_page_remaining_seconds;

          if($assign_exam_student_data->is_answer_sheet_upload == 'y') {
            Auth::logout(); // Log out the user
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors(['email' => 'You have already uploaded your answer sheets']);
          }

          if(!is_null($answer_sheet_page_remaining_seconds)) {
            if($answer_sheet_page_remaining_seconds == 0) {
              Auth::logout(); // Log out the user
              $request->session()->invalidate();
              $request->session()->regenerateToken();
              return redirect()->route('login')->withErrors(['email' => 'Answer Sheet uploading time expires']);
            }
            $max_answer_sheet_upload_time = $answer_sheet_page_remaining_seconds;
          } else {
            $max_answer_sheet_upload_time = ($exam_info->max_answer_sheet_upload_time) ?  (int)$exam_info->max_answer_sheet_upload_time*60 : 300;
            $update_data = array(
              'answer_sheet_page_remaining_seconds' => $max_answer_sheet_upload_time
            );
            AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->update($update_data);
          }
          $ins_duration = formatSecondsToMinutesSeconds($max_answer_sheet_upload_time);
          $this->data['examination_group'] = $examination_group;
          $this->data['assign_exam_student_id'] = $assign_exam_student_id;
          $this->data['ins_duration'] = $ins_duration;
          return view(view_admin . '.answer_sheet_upload.result_view',$this->data); 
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
}
