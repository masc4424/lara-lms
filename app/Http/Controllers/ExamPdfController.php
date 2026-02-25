<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
// use Illuminate\Support\Facades\Gate;

use Auth;
// use Session;
use DB;
// use DataTables;

// use App\ProgramModel;
// use App\Course;
// use App\ProgramCourseModel;
// use App\Terms;
// use App\MstCourse;
// use App\courseStudentTempModel;
// use App\AcademicGroupModel;
// use App\AcademicStructModel;
// use App\DegreeTypeModel;
// use App\SpecializationModel;
// use App\Models\ExamScheduleModel;

// use App\CourseTemplateHeaderModel;
// use App\CourseTemplateModel;

// use App\User;
// use App\State;
// use App\City;
// use App\Country;

// use App\Models\VenueModel;
// use App\Models\ExamScheduleDetailsModel;
// use App\Models\ExamScheduleVenueModel;
// use App\Models\ActivityLog;
use App\AssignExamStudentModel;
use App\Models\StudentExamAnswerSheet;
use App\Models\StudentExamAnswerSheetIndividualUpload;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\View;

class ExamPdfController extends Controller
{
  

  public function create_pdf(Request $request)
  {
    // assign_exam_student_id of table adm_tran_student_exam_answer_sheet_individual_upload
    $assign_exam_student_id = $request->id;
    //fetch individual upload from adm_tran_student_exam_answer_sheet_individual_upload    
    $individual_upload = StudentExamAnswerSheetIndividualUpload::where('assign_exam_student_id',$assign_exam_student_id)->orderBy('examination_configuration_details_id','asc')->orderBy('document_order','asc')->get();
    $output = [];

   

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

    $this->generate_all_pdf($all_item,$assign_exam_student_id);

    echo "PDF GENERATED";    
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
    'all_question_one_file_upload' => $file_name    
    );
    AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->update($subinput);    

  }


}
