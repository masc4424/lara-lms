<?php

namespace App\Http\Controllers;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use DataTables;
use App\Setting;

use App\common\Utils;

use App\ChapterModel;
use App\ModuleModel;
use App\SubjectModel;
use App\TopicModel;
use App\QuestionDifficultyModel;
use App\QuestionTypeModel;

use App\QuestionModel;
use App\QuestionOptionModel;
use App\MatchingOptionModel;
use App\ParagraphContainModel;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ChancellorExport;
use App\QuestionPaperMasterModel;
use App\Batch;
use App\User;

use App\ExaminationModel;
use App\ExaminationConfigurationModel;
use App\ExaminationConfigurationDetailsModel;
use App\AssignExamStudentModel;
use App\AssignExamTeacherModel;
use App\AssignExamTeacherStudentModel;
use App\ExaminationQuestionModel;
use App\ExaminationResultDetailsModel;
use App\LibraryModel;
use App\ExaminationNameModel;
use Carbon\Carbon;
use App\SectionModel;
use App\OfflineQuestionLebel;
use App\OfflineQuestionSerial;

use App\Terms;
use App\ProgramModel;
use App\UniversityProgramModel;
use App\RemarkSearchKeyModel;
use App\Models\ExamScheduleModel;
use App\Models\ExamScheduleDetailsModel;
use App\ClientRoleModel;
use App\RoleModel;
use App\AcademicStructModel;
use App\StudentExaminationModel;
use App\ProctoringActionValueModel;
use App\ProctoringResponseValueModel;
use App\CommonModel;




class testGuardslotController extends Controller
{
  
	/*
	* Display a listing of the resource.
	*
	* @return \Illuminate\Http\Response
	*/

	public function index(Request $request)
	{
    
    return view(view_admin.'.testGuard.tabs.slot_index');		
	}

  public function create(Request $request)
  {
      
      if ($request->isMethod('post')) {
          $rules = [
              
          ];

          $validator = Validator::make($request->all(), $rules);
          if ($validator->fails()) {
              // dd(123);
              return response()->json(['errors' => $validator->errors()]);
          } else {
              DB::beginTransaction();
              try {
                  
                  
                  DB::commit();

                  return response()->json([
                      'status' => 'true',
                      'redirect' => route('testGuard.tabs.slot.create'),
                      'success' => trans('flash.Added', ['module' => __('adminstaticword.slots')]),
                      'success_details' => trans('flash.AddedSuccessfully'),
                  ]);

              } catch (Exception $e) {
                  dd($e);
                  DB::rollback();
                  \Log::error('Creation error: ' . $e->getMessage());
                  return response()->json(['error' => $e->getMessage()], 500);
              }
          }
      } else {
          $formHtml = view(view_admin.'.testGuard.tabs.slot_form')->render();
          return response()->json(['html' => $formHtml, 'action' => route('testGuard.tabs.slot.create')]);
      }
  }
}