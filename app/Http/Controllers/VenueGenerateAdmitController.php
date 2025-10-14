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

use App\ProgramModel;
use App\Course;
use App\ProgramCourseModel;
use App\Terms;
use App\MstCourse;
use App\courseStudentTempModel;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\DegreeTypeModel;
use App\SpecializationModel;
use App\Models\ExamScheduleModel;
use App\ExaminationNameModel;
use App\CourseTemplateHeaderModel;
use App\CourseTemplateModel;
use App\Models\ScheduleAdmitCard;
use App\Models\ExamScheduleStudent;

use App\User;

use App\State;
use App\City;
use App\Country;

use App\VenueModel;

class VenueGenerateAdmitController extends Controller
{
  public function index(Request $request)
  {      


    $query = ExamScheduleStudent::from('adm_tran_exam_schedule_student AS ess')
    ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'ess.examination_schedule_id')
    ->leftJoin('adm_tran_schedule_admit_card as sac', function($join) {
        $join->on('sac.examination_schedule_id', '=', 'ess.examination_schedule_id')
             ->on('sac.registration_no', '=', 'ess.registration_no');
    })
    ->join('adm_trn_term as t', 'es.term_id', 't.term_id')
    ->select(
        'ess.*',
        'es.schedule_title',
        'es.term_id',
        't.term_name',
        'es.examination_name_id',
        'es.pre_exam_automation_status',
        'es.pre_exam_automation_failure_reason',
        'es.admit_card_generate_status',
        'es.is_generate_admit_card',
        DB::raw('COUNT(DISTINCT ess.exam_schedule_student_id) as count_student'),
        DB::raw('COUNT(DISTINCT sac.schedule_admit_card_id) as gn_admint_card_student'),
        DB::raw('COUNT(DISTINCT CASE WHEN sac.is_dispatch = "y" THEN sac.schedule_admit_card_id END) AS numberof_dispatch'),
        DB::raw('COUNT(DISTINCT CASE WHEN sac.is_print = "y" THEN sac.schedule_admit_card_id END) as numberof_print')
    )
    ->where('es.client_id', Auth::user()->client_id)
    ->groupBy('ess.examination_schedule_id')
    ->orderByDesc('ess.examination_schedule_id');

    if ($request->term_id) {
      $query->where('es.term_id', $request->term_id);
    }

    if ($request->examination_name_id) {
      $query->where('es.examination_name_id', $request->examination_name_id);
    }

    $this->data['schedule_list'] = $query->get();


    // echo "<pre>";
    // print_r($this->data['schedule_list']);
    // echo "</pre>";dd();

    // Get all examination_schedule_ids used in admit cards
    $usedScheduleIds = ScheduleAdmitCard::pluck('examination_schedule_id')
        ->toArray();

    // Check if any schedule is not yet used
    $this->data['has_new_schedule'] = ExamScheduleModel::where('client_id', Auth::user()->client_id)
        ->where('is_active', 'y')
        ->whereNotIn('examination_schedule_id', $usedScheduleIds)
        ->exists();

    $this->data['schedule'] = ExamScheduleModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
    $this->data['examination_name_list'] = ExaminationNameModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
    $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
    $this->data['title'] = __('adminstaticword.Generate').' '.__('adminstaticword.Admin').' '.__('adminstaticword.Card');
    return view(view_admin.'.generate_admit_card.index', $this->data);
  }
  public function generate_new_admit_card(Request $request)
  {

      $this->data['schedule_list'] = ExamScheduleModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

      $this->data['title'] = __('adminstaticword.Generate').' '.__('adminstaticword.Admin').' '.__('adminstaticword.Card');

      $formHtml = view(view_admin.'.generate_admit_card.form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('generate_admit_card.add_new_admit_card')]);
   
  }

  // public function add_new_admit_card(Request $request, $id)
  // {
  //     if($request->isMethod('post'))
  //     {
  //       if($request->input('schedule_id'))
  //       {
  //         $schedule_id = $request->input('schedule_id');
  //       }
  //       else
  //       {
  //         $schedule_id = '';
  //       }
  //       //echo $schedule_id.','.$number_of_student;dd();
  //       $per_formance = DB::select('call AdmitNoGererate('.$id.')');


  //       // Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Staff')]));
  //       //     Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$data->full_name]));
  //           return redirect()->route('generate_admit_card.index');
  //     }
  // }

  public function add_new_admit_card(Request $request, $id)
  {
    // dd($id);
    try {
      $result = DB::select('CALL AdmitNoGererate(?)', [$id]);

      ExamScheduleModel::where('examination_schedule_id', $id)
          ->update([
              'admit_card_generate_status' => 'c',
              'updated_at' => now(),
              'updated_by' => Auth::user()->id,
          ]);

      // dd($result);

      Session::flash('success', trans('flash.Added', ['module' => __('adminstaticword.Admit') . ' ' . __('adminstaticword.Card')]));
      Session::flash('success_details', __('Admit Card generated successfully'));

      return redirect()->route('generate_admit_card.index');
    } catch (\Exception $e) {
        Session::flash('error', 'Failed to generate admit card: ' . $e->getMessage());
        return redirect()->route('generate_admit_card.index');
    }
  }

  public function admit_card_assign_student(Request $request, $id)
  {
      if($request->ajax())
      {

        try
        {
          sleep(1);

          $student = ScheduleAdmitCard::from('adm_tran_schedule_admit_card as sac')
          ->select('ess.registration_no','ess.full_name','ess.pincode','sac.schedule_admit_card_id')
          ->join('adm_tran_exam_schedule_student as ess', function ($join) {
              $join->on(DB::raw('ess.registration_no COLLATE utf8mb4_general_ci'), '=', DB::raw('sac.registration_no COLLATE utf8mb4_general_ci'));
          })  
          ->where('sac.examination_schedule_id', $id)->groupBy('ess.registration_no');

          if($request->input('search.value')){
            $student = $student->get();
          }

            return DataTables::of($student)
            ->addIndexColumn()
            ->addColumn('action', function($row){
              $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>

                        <div class="dropdown-menu dropdown-menu-end m-0">
                          <a href="" class="dropdown-item change-status" data-action=>'."Print".'</a>                

                        </div>
                      </div>';
            
              return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);

        }
        catch(Exception $e)
        {
          return null;
        }
        

      } 
      else
      {



        $this->data['section_details'] = ScheduleAdmitCard::from('adm_tran_schedule_admit_card AS sac')
        ->join('adm_tran_examination_schedule AS es', 'es.examination_schedule_id', '=', 'sac.examination_schedule_id')
        ->select('es.schedule_title')
        ->where('sac.examination_schedule_id', '=', $id)
        ->first();

        //dd($this->data['section_details']);
        
        $this->data['id'] = $id;
        $this->data['title'] = __('adminstaticword.Assign').' '.__('adminstaticword.Students');
        //$this->data['action'] = route('coursetemplate.edit', $id);
        return view(view_admin.'.generate_admit_card.admit_card_assign_student_form', $this->data);
      }
  }

  public function finalize_application(Request $request)
  {
    // if(!permissionCheck(['finalize_application','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->isMethod('post')) {

      $data = [
        'examination_schedule_id'=>'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      DB::select('call pre_exam_automation('.$request->examination_schedule_id.')');
      
      $schedule = ExamScheduleModel::where('examination_schedule_id',$request->examination_schedule_id)->first();
      if($schedule->pre_exam_automation_status == 'c') {
        Session::flash('success','Application Process finalized');
        Session::flash('success_details','Application Process finalized for Schedule : '.$schedule->schedule_title);
        return redirect()->back();
      } else if ($schedule->pre_exam_automation_status == 'f') {
            return back()
                ->withErrors('Application Process failed due to '.$schedule->pre_exam_automation_failure_reason)
                ->withInput();

      } else {
        return redirect()->back();
      }
    }
  }

  public function admit_card_publish(Request $request, $id)
  {
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
        'id' => 'required',
        'is_generate_admit_card' => 'required',
      ]);

      if($validator->fails()) {
        return response()->json(['error' => trans('flash.UpdateError')]);
      }

      DB::beginTransaction();
      try {
        $data = ExamScheduleModel::findOrFail($request->id);
        $data->is_generate_admit_card = $request->is_generate_admit_card;
        $data->save();

        DB::commit();

        $status_change = [
          'module' => __('adminstaticword.Generate').' '.__('adminstaticword.Admit').' '.__('adminstaticword.Card'),
          'title' => $data->schedule_title
        ];

        return response()->json([
          'success' => ($data->is_generate_admit_card == 'y') ? trans('flash.StatusPublished', $status_change) : trans('flash.StatusUnpublished', $status_change)
        ]);
      } catch (Exception $e) {   
          DB::rollback(); 
          return response()->json(['error' => 'Something went wrong.']);
      }
    }
  }

}