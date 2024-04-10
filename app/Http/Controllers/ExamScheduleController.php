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
use Carbon\Carbon;

use App\ProgramModel;
use App\Course;
use App\Terms;
use App\DegreeTypeModel;
use App\AcademicStructModel;
use App\ExaminationNameModel;
use App\Models\ExamScheduleModel;

class ExamScheduleController extends Controller
{
  /**
   * Program Listing 
   * @param Request
   * return array
   */
  public function index(Request $request)
  {
    if(!permissionCheck(['course.program.index', 'All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    if ($request->ajax()) {
      try
      {
        $exam_schedules = ExamScheduleModel::join('adm_trn_term as term', 'term.term_id', 'adm_tran_examination_schedule.term_id')
                                           ->leftJoin('adm_mst_degree_type as dt', 'dt.degree_type_id','adm_tran_examination_schedule.degree_type_id')
                                           ->where('adm_tran_examination_schedule.client_id', '=' , Auth::User()->client_id)
                                           ->select('adm_tran_examination_schedule.*','term.term_name', 'dt.name as degree');
        return DataTables::of($exam_schedules)
              ->addIndexColumn()
              ->addColumn('schedule_on', function($row){
                $btn = '<div>'.date("d-M-Y",strtotime($row->start_date)).' at '.date("h:i A",strtotime($row->start_date)).'</div><small class="text-muted">Ends on '. ((date("Y-m-d",strtotime($row->start_date)) == date("Y-m-d",strtotime($row->end_date))) ? 'same day' : date("d-M-Y",strtotime($row->end_date))).' at '.date("h:i A",strtotime($row->end_date)).'</small>';
                return $btn;
              })
              ->addColumn('publish_date', function($row){
                $btn = '<div>'.date("d-M-Y",strtotime($row->publish_date)).' at '.date("h:i A",strtotime($row->publish_date)).'</div>';
                return $btn;
              })
              ->addColumn('action', function($row){
                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';
                              
                              if(!permissionCheck(['course.schedule.update','All Permission'])){
                              $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->examination_schedule_id.'" data-action="'.route('exam_schedule.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>
                              <div class="dropdown-divider"></div>';
                              }
                              
                              if(!permissionCheck(['course.schedule.delete','All Permission'])){
                                $btn.= '<form class="form-delete" id="form_delete_'.$row->examination_schedule_id.'" data-title="'.$row->name.'" action="'.route("exam_schedule.delete",$row->examination_schedule_id).'" method="post">
                                '.csrf_field().'
                                <button type="submit" class="dropdown-item text-danger">Delete</button>
                                </form>';
                              }
                            $btn.= '</div>
                          </div>';
                if(!permissionCheck(['course.schedule.update','All Permission'])){
                  $btn.= '<a href="'.route('exam_schedule.details',$row->examination_schedule_id).'" class="btn btn-sm btn-icon item-edit" data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.Program').'"><i class="text-primary ti ti-pencil"></i></a>';
                }
                return $btn;
              })
              ->rawColumns(['action','schedule_on','publish_date'])
              ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {
      return view(view_admin.'.exam_schedule.index');
    }
  }

  /**
   * Schedule Create
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return NULL
   */

  public function create(Request $request)
  {
    if($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'schedule_title' => 'required',
        'start_date' => 'required',
        'end_date' => 'required',
        'term_id' => 'required'
      ]);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        DB::beginTransaction();
        try {
          $academic_group_id = NULL;
          $academic_struct_id = NULL;
          if($request->academic_struct_id)
          {
            $academic_struct = AcademicStructModel::where('academic_struct_id',$request->academic_struct_id)->first();
            $academic_group_id = $academic_struct->academic_group_id;
            $academic_struct_id = $request->academic_struct_id;
          }
          $input = [
            'examination_name_id' => $request->examination_name_id,
            'schedule_title' => $request->schedule_title,
            'start_date' => Carbon::createFromFormat('d-m-Y',$request->start_date)->format('Y-m-d'),
            'end_date' => Carbon::createFromFormat('d-m-Y',$request->end_date)->format('Y-m-d'),
            'term_id' => $request->term_id,
            'degree_type_id' => (($request->degree_type_id) ? $request->degree_type_id : NULL),
            'program_id' => (($request->program_id) ? $request->program_id : NULL),
            'schedule_dec' => (($request->schedule_dec) ? $request->schedule_dec : NULL),
            'publish_date' => (($request->publish_date) ? Carbon::createFromFormat('d-m-Y',$request->publish_date)->format('Y-m-d') : NULL),
            'is_modified_schedule' => $request->is_modified_schedule,
            'modified_schedule_id' => ((isset($request->modified_schedule_id) && $request->is_modified_schedule == 'y') ? $request->modified_schedule_id : NULL),
            'academic_group_id' => $academic_group_id,
            'academic_struct_id' => $academic_struct_id,
            'client_id' => Auth::user()->client_id,
            'created_by' => Auth::user()->id
          ];
          $ExamScheduleId = ExamScheduleModel::insertGetId($input);
          $createExamSheduleDetails = DB::select('call createExamSheduleDetails('.$ExamScheduleId.')');
          if($request->file('schedule_pdf')) {
            $file = $request->file('schedule_pdf');
            // File extension
            $extension = $file->getClientOriginalExtension();
            // File Name
            $filename = time().'.'.$extension;
            // File upload location
            $location = AWS_PATH.'/exam_schedules/';
            // Upload file
            $file->move($location,$filename);
            //Update DB Data
            $update_data = array(
              'schedule_pdf' => $filename,
              'updated_by' => Auth::user()->id
            );
            //Update Query
            ExamScheduleModel::where('examination_schedule_id',$ExamScheduleId)->update($update_data);
          }
          DB::commit();
          Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Schedule')]));
          Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$request->schedule_title]));
          return redirect()->route('exam_schedule.details',$ExamScheduleId);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['title'] = __('adminstaticword.Schedule');
      $this->data['terms'] = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['schedules'] = ExamScheduleModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['schedule_names'] = ExaminationNameModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['degree_types'] = DegreeTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['programs'] = ProgramModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      return view(view_admin.'.exam_schedule.create',$this->data);
    }
  }

  /**
   * Schedule Details
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
   */

   public function details(Request $request, $sid)
   {
     if($request->isMethod('post')) {
     } else {
      $this->data['title'] = __('adminstaticword.Schedule').' '.__('adminstaticword.Details');
      $this->data['exam_schedule'] = ExamScheduleModel::join('adm_mst_examination_name as exam_name', 'exam_name.examination_name_id', 'adm_tran_examination_schedule.examination_name_id')
                                        ->join('adm_trn_term as term', 'term.term_id', 'adm_tran_examination_schedule.term_id')
                                        ->leftJoin('adm_mst_degree_type as dt', 'dt.degree_type_id','adm_tran_examination_schedule.degree_type_id')
                                        ->where('adm_tran_examination_schedule.client_id', Auth::User()->client_id)
                                        ->where('adm_tran_examination_schedule.examination_schedule_id', $sid)
                                        ->select('adm_tran_examination_schedule.*','exam_name.name as examination_name','term.term_name', 'dt.name as degree')
                                        ->first();
      $exam_schedule_details = DB::table('adm_tran_examination_schedule_details as esd')
                                 ->join('adm_tran_academic_struct')
                                 ->join('courses as c','c.id','esd.courses_id')
                                 ->join('adm_mst_program as p','p.program_id','c.program_id')
                                 ->where('esd.examination_schedule_id',$sid)
                                 ->select('p.program_id','p.name as program_name','c.title as course_name','esd.*')
                                 ->get();
      //dd($exam_schedule_details->toArray());
           
      $this->data['exam_schedule_details'] = [
        [
          'degree_type_id' => '1',
          'degree_type_name' => 'Bengali(H)',
          'programs' => [
            [
              'program_id' => '1',
              'program_name' => 'BSC Hons',
              'courses' => [
                [
                  'course_id' => '1',
                  'course_name' => 'Bengali',
                  'is_elective' => 'n'
                ],
                [
                  'course_id' => '1',
                  'course_name' => 'English',
                  'is_elective' => 'y'
                ],
                [
                  'course_id' => '1',
                  'course_name' => 'Political Science',
                  'is_elective' => 'y'
                ]
              ]
            ],
            [
              'program_id' => '2',
              'program_name' => 'BSC Pass',
              'courses' => [
                [
                  'course_id' => '1',
                  'course_name' => 'Bengali',
                  'is_elective' => 'y'
                ],
                [
                  'course_id' => '1',
                  'course_name' => 'English',
                  'is_elective' => 'y'
                ],
                [
                  'course_id' => '1',
                  'course_name' => 'Political Science',
                  'is_elective' => 'y'
                ]
              ]
            ]
          ],
        ]
      ];
      return view(view_admin.'.exam_schedule.details',$this->data);
     }
   }

  /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_status(Request $request)
  {
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $data = ProgramModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Program'),'title'=>$data->name];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

}
