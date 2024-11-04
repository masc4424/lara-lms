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
use App\RapaScheduleDetailModel;
use App\RapaScheduleDetailsStudentModel;

use App\Mail\StudentViewSolutionOnboard;
use Illuminate\Support\Facades\Mail;

use App\ClientModel;

use App\Exports\OnlineExamStudentExport;

class OnlineExamStudentListController extends Controller
{

  // public function assignStudentList(Request $request, $ra_pa_schedule_details_id)
  // {
  //   $scheduleDetail = RapaScheduleDetailModel::find($ra_pa_schedule_details_id);

  //   if ($request->ajax()) {
  //       try {            
  //           $users = User::join('model_has_roles as mhr','mhr.model_id','users.id')
  //           ->join('roles as r',function($join){

  //           $join->on('r.id','mhr.role_id')
  //           ->where('r.student_specific','y');
  //           })
  //           ->where('users.client_id', Auth::User()->client_id)
  //               ->select('users.id', 'users.fname', 'users.email', 'users.identification_number')
  //               ->groupBy('users.id');
            
  //           return DataTables::of($users)
  //               ->addIndexColumn()
  //               ->rawColumns([])
  //               ->make(true);
  //       } catch (Exception $e) {
  //           return response()->json(['error' => $e->getMessage()], 500);
  //       }
  //   } else {
  //       $this->data['ra_pa_schedule_details_id'] = $ra_pa_schedule_details_id;
  //       $this->data['is_new'] = AssignExamStudentModel::where('examination_id', $ra_pa_schedule_details_id)->count() ? 'assign' : 'new';
  //       $this->data['course_list'] = ExaminationModel::all();
  //       $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

  //       $section_list = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y');
  //       if(!empty($parentChildAccount))
  //       {
  //         $section_list = $section_list->where(function($con) use($parentChildAccount){
  //         $con->whereIn('academic_struct_id',$parentChildAccount)
  //         ->orWhereNull('academic_struct_id');
  //         });
  //       }
  //       $section_list = $section_list->get();
  //       $this->data['sections'] = $section_list;

  //       return view(view_admin . '.testGuard.exam_series.student_list', $this->data);
  //   }
  // }

  public function assignStudentList(Request $request, $ra_pa_schedule_details_id)
  {
    $scheduleDetail = RapaScheduleDetailModel::find($ra_pa_schedule_details_id);

    if ($request->ajax()) {
        try {
            $users = User::join('model_has_roles as mhr', 'mhr.model_id', 'users.id')
                ->join('roles as r', function ($join) {
                    $join->on('r.id', 'mhr.role_id')
                        ->where('r.student_specific', 'y');
                })
                ->where('users.client_id', Auth::User()->client_id)
                ->select('users.id', 'users.fname', 'users.email', 'users.identification_number')
                ->groupBy('users.id');

            return DataTables::of($users)
                ->addIndexColumn()
                ->rawColumns([])
                ->make(true);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    } else {
        $this->data['ra_pa_schedule_details_id'] = $ra_pa_schedule_details_id;

        $this->data['is_new'] = RapaScheduleDetailsStudentModel::where('ra_pa_schedule_details_id', $ra_pa_schedule_details_id)->count() ? 'assign' : 'new';

        $this->data['schedule_details_info']=RapaScheduleDetailModel::perSheduleDetailsInfo($ra_pa_schedule_details_id);
        

        $this->data['course_list'] = ExaminationModel::all();

        $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

        $section_list = SectionModel::where('client_id', Auth::user()->client_id)->where('is_active', 'y');
        if (!empty($parentChildAccount)) {
            $section_list = $section_list->where(function ($con) use ($parentChildAccount) {
                $con->whereIn('academic_struct_id', $parentChildAccount)
                    ->orWhereNull('academic_struct_id');
            });
        }
        $section_list = $section_list->get();
        $this->data['sections'] = $section_list;

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'student_id' => 'required',
                'rapa_schedule_details_student_id' => 'required_if:is_submit,delete'
            ]);

            if ($validator->fails()) {
                if ($request->ajax()) {
                    return response()->json(['error' => $validator->errors()->all()]);
                } else {
                    return redirect()->back()->withErrors($validator)->withInput();
                }
            }

            DB::beginTransaction();
            try {
                $saveData = [];
                $insertId = 0;
                $is_delete = 0;

                if ($request->input('is_submit') == 'delete') {
                    foreach ($request->input('assign_exam_student_id') as $value) {
                        $deleteData = [
                            'ra_pa_schedule_details_id' => $ra_pa_schedule_details_id,
                            'rapa_schedule_details_student_id' => $value,
                        ];
                        $is_delete = RapaScheduleDetailsStudentModel::where($deleteData)->delete();
                    }
                } else {
                    foreach ($request->input('student_id') as $value) {
                        $saveData[] = [
                            'ra_pa_schedule_details_id' => $ra_pa_schedule_details_id,
                            'student_id' => $value,
                            'client_id' => Auth::User()->client_id,
                            'created_by' => Auth::User()->id
                        ];
                    }

                    if (!empty($saveData)) {
                        $insertId = RapaScheduleDetailsStudentModel::insert($saveData);
                    }
                }

                if ($insertId || $is_delete) {
                    DB::commit();
                    Session::flash('success', $is_delete ? trans('flash.DeletedSuccessfully') : trans('flash.AddedSuccessfully'));
                    // return redirect()->route('testGuard');
                    return redirect()->route('testGuard.exam_series.assignStudentlist', ['id' => $ra_pa_schedule_details_id]);
                } else {
                    DB::rollback();
                    Session::flash('error', trans('flash.AddErorr'));
                    return redirect()->route('testGuard.exam_series.student_list', $ra_pa_schedule_details_id);
                }
            } catch (\Throwable $e) {
                DB::rollback();
                Session::flash('error', trans('flash.AddErorr'));
                return redirect()->route('testGuard.exam_series.student_list', $ra_pa_schedule_details_id);
            }
        }

        return view(view_admin . '.testGuard.exam_series.student_list', $this->data);
    }
  }

  public function addStudentList(Request $request,$ra_pa_schedule_details_id)
  {
    $scheduleDetail = RapaScheduleDetailModel::find($ra_pa_schedule_details_id);

    if ($request->ajax()) {
        try {
            $users = User::all();

            return DataTables::of($users)
                ->addIndexColumn()
                ->rawColumns([])
                ->make(true);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    } else {
        $this->data['ra_pa_schedule_details_id'] = $ra_pa_schedule_details_id;

        $this->data['is_new'] = RapaScheduleDetailsStudentModel::where('ra_pa_schedule_details_id', $ra_pa_schedule_details_id)->count() ? 'assign' : 'new';

        $this->data['schedule_details_info']=RapaScheduleDetailModel::perSheduleDetailsInfo($ra_pa_schedule_details_id);
        

        $this->data['course_list'] = ExaminationModel::all();

        $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

        $section_list = SectionModel::where('client_id', Auth::user()->client_id)->where('is_active', 'y');
        if (!empty($parentChildAccount)) {
            $section_list = $section_list->where(function ($con) use ($parentChildAccount) {
                $con->whereIn('academic_struct_id', $parentChildAccount)
                    ->orWhereNull('academic_struct_id');
            });
        }
        $section_list = $section_list->get();
        $this->data['sections'] = $section_list;

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'student_id' => 'required',
                'rapa_schedule_details_student_id' => 'required_if:is_submit,delete'
            ]);

            if ($validator->fails()) {
                if ($request->ajax()) {
                    return response()->json(['error' => $validator->errors()->all()]);
                } else {
                    return redirect()->back()->withErrors($validator)->withInput();
                }
            }

            DB::beginTransaction();
            try {
                $saveData = [];
                $insertId = 0;
                $is_delete = 0;

                if ($request->input('is_submit') == 'delete') {
                    foreach ($request->input('assign_exam_student_id') as $value) {
                        $deleteData = [
                            'ra_pa_schedule_details_id' => $ra_pa_schedule_details_id,
                            'rapa_schedule_details_student_id' => $value,
                        ];
                        $is_delete = RapaScheduleDetailsStudentModel::where($deleteData)->delete();
                    }
                } else {
                    foreach ($request->input('student_id') as $value) {
                        $saveData[] = [
                            'ra_pa_schedule_details_id' => $ra_pa_schedule_details_id,
                            'student_id' => $value,
                            'client_id' => Auth::User()->client_id,
                            'created_by' => Auth::User()->id
                        ];
                    }

                    if (!empty($saveData)) {
                        $insertId = RapaScheduleDetailsStudentModel::insert($saveData);
                    }
                }

                if ($insertId || $is_delete) {
                    DB::commit();
                    Session::flash('success', $is_delete ? trans('flash.DeletedSuccessfully') : trans('flash.AddedSuccessfully'));
                    // return redirect()->route('testGuard');
                    return redirect()->route('testGuard.exam_series.assignStudentlist', ['id' => $ra_pa_schedule_details_id]);
                } else {
                    DB::rollback();
                    Session::flash('error', trans('flash.AddErorr'));
                    return redirect()->route('testGuard.exam_series.student_list', $ra_pa_schedule_details_id);
                }
            } catch (\Throwable $e) {
                DB::rollback();
                Session::flash('error', trans('flash.AddErorr'));
                return redirect()->route('testGuard.exam_series.student_list', $ra_pa_schedule_details_id);
            }
        }

        return view(view_admin . '.testGuard.exam_series.student_list', $this->data);
    }

  	
  }


  public function bulk_upload_by_section(Request $request) 
  {
    $formHtml = view(view_admin.'.testGuard.exam_series.bulk-assign-student-new-course-form')->render();
		return \Response::json(['html'=>$formHtml,'action' => route('rapa.onlineexam.bulk_upload_by_section')]);
  }

}