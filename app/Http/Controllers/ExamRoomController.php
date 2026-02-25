<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
Use Auth;
use Redirect;
use DB;
use Validator;
use Session;
use DataTables;

use App\Models\ExamScheduleDetailsModel;
use App\Models\VenueModel;
use App\Models\ExamScheduleRoomAllocationModel;
use App\Models\ExamScheduleRoomAllotedStudentModel;
use App\Models\ExamScheduleModel;
use App\MstCourse;

class ExamRoomController extends Controller
{

  public function index(Request $request)
  {
    if ($request->ajax()) {
      try
      {
        sleep(1);
        $examination_schedule_id = $request->examination_schedule_id ?? -1;
        $results =  ExamScheduleDetailsModel::from('adm_tran_examination_schedule_details as esd')
                      ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','esd.examination_schedule_id')
                      ->join('adm_mst_courses as mc','mc.mst_courses_id','esd.mst_courses_id')
                      ->join('adm_tran_exam_schedule_student as esst', function($join) {
                          $join->on('esst.examination_schedule_id', '=', 'esd.examination_schedule_id')
                              ->where(function ($q) {
                                  for ($i = 1; $i <= 20; $i++) {
                                      $column = "esst.sub_$i";
                                      $q->orWhereColumn($column, 'esd.mst_courses_id');
                                  }
                              });
                      })
                      ->join('adm_tran_schedule_admit_card as sac', function($join) {
                          $join->on('sac.examination_schedule_id','esd.examination_schedule_id')
                               ->on('sac.exam_schedule_student_id','esst.exam_schedule_student_id');
                      })
                      ->leftJoin('adm_tran_examination_schedule_slot as ess','ess.examination_schedule_details_id','esd.examination_schedule_details_id')
                      ->leftJoin('adm_tran_exam_schedule_room_allocation as esra','esra.examination_schedule_details_id','esd.examination_schedule_details_id')
                      ->leftJoin('adm_tran_exam_schedule_room_alloted_student as esras', function($join) {
                          $join->on('esras.examination_schedule_details_id','esd.examination_schedule_details_id')
                               ->on('esras.venue_id','esra.venue_id')
                               ->on('esras.admit_card_number','sac.admit_card_number');
                      })
                      ->where('es.examination_schedule_id',$request->examination_schedule_id)
                      ->where('es.client_id', Auth::user()->client_id);              
                      if($request->mst_courses_id)
                      {
                        $results =$results->where('mc.mst_courses_id',$request->mst_courses_id);
                      }
                      $results= $results->selectRaw("
                          esd.examination_schedule_details_id,
                          es.schedule_title,
                          mc.course_name,
                          mc.course_code,
                          IF(ess.date IS NOT NULL, DATE_FORMAT(ess.date, '%d-%m-%Y'), '') as exam_date,
                          IF(ess.start_time IS NOT NULL, DATE_FORMAT(ess.start_time, '%h:%i %p'), '') as exam_time,
                          COUNT(DISTINCT sac.schedule_admit_card_id) as total_students,
                          COUNT(DISTINCT esra.exam_schedule_room_allocation_id) as total_alloted_room,
                          COUNT(DISTINCT esras.exam_schedule_room_alloted_student_id) AS total_allocated_students,
                          COUNT(DISTINCT
                              CASE
                                  WHEN esra.examiner_1 IS NULL
                                  AND esra.examiner_2 IS NULL
                                  AND esra.examiner_3 IS NULL
                                  AND esra.examiner_4 IS NULL
                                  AND esra.examiner_5 IS NULL
                                  THEN esra.exam_schedule_room_allocation_id
                              END
                          ) as total_nonallocated_examiner
                    ")
                    ->groupBy('esd.examination_schedule_details_id');
                    if(permissionCheck(['venue_update','All Permission'])) {
                      $venue_update = true;
                    } else{
                      $venue_update = false;
                    }
                    if(permissionCheck(['venue_delete','All Permission'])) {
                      $venue_delete = true;
                    } else{
                      $venue_delete = false;
                    }
        return DataTables::of($results)
                      ->addColumn('course_name', function($row){
                        return '<div class="d-flex justify-content-start align-items-center user-name">
                                  <div class="d-flex flex-column">
                                    <span class="emp_name text-truncate">'.$row->course_name.' ('.$row->course_code.')</span>
                                    <small class="emp_post text-truncate text-muted">'.$row->schedule_title.'</small>
                                  </div>
                                </div>';
                      })
                      ->addColumn('total_nonallocated_students', function($row){
                        return (int)$row->total_students - (int)$row->total_allocated_students;
                      })
                      ->addColumn('action', function($row) use($venue_update, $venue_delete){
                        $btn = '';
                        if($venue_update || $venue_delete) {
                        $btn = '<div class="d-inline-block dropstart position-static">
                                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                                  <div class="dropdown-menu dropdown-menu-end m-0">';
                                  $btn .= '<a href="javascript:;" class="dropdown-item form-open" data-title="Allot Exam Room for '.$row->course_name.' ('.$row->course_code.')" data-action="'.route('exam_room.add',$row->examination_schedule_details_id).'">Allot Room</a>';
                                  $btn .= '<div class="dropdown-divider"></div>';
                                  $btn .= '<a href="'.route('exam_room.view',$row->examination_schedule_details_id).'" class="dropdown-item">View Allotment</a>';
                                  $btn.= '</div>
                                </div>';
                        }
                        return $btn;
                      })
                      ->rawColumns(['course_name','total_nonallocated_students','action'])
                      ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {
      $this->data['schedules'] = ExamScheduleModel::where('client_id', Auth::user()->client_id)->get();
      $this->data['courses'] = MstCourse::where('client_id', Auth::user()->client_id)->get();
      $this->data['title'] = __('adminstaticword.Examination').' '.__('adminstaticword.Room');
      return view(theme_admin.'.exam_room.index',$this->data);
    }  
  }

  public function add(Request $request,$id)
	{
		if($request->isMethod('post')) {
			$rule  =  array(
				'venue_id' => 'required',
				'total_students' => 'required'
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
        $venue = VenueModel::find($request->venue_id);
        if($venue->total_capacity && $venue->total_capacity < $request->total_students) {
          return \Response::json(['errors'=>['total_students'=>['Total students exceed venue capacity of '.$venue->total_capacity.'.']]]);
        }
        //One venue id apply with one exam schedule details id
        $examRoomAllocation = ExamScheduleRoomAllocationModel::where('examination_schedule_details_id',$id)
                                  ->where('venue_id',$request->venue_id)
                                  ->first();
        if($examRoomAllocation) {
          return \Response::json(['errors'=>['venue_id'=>['This venue is already allocated for the selected exam schedule.']]]);
        }

        //insert data
        $examRoomAllocation = new ExamScheduleRoomAllocationModel();
        $examRoomAllocation->examination_schedule_details_id = $id;
        $examRoomAllocation->venue_id = $request->venue_id;
        $examRoomAllocation->total_students = $request->total_students;
        $examRoomAllocation->examiner_1 = (isset($request->examiner_id[0]) && $request->examiner_id[0]) ? $request->examiner_id[0] : NULL;
        $examRoomAllocation->examiner_2 = (isset($request->examiner_id[1]) && $request->examiner_id[1]) ? $request->examiner_id[1] : NULL;
        $examRoomAllocation->examiner_3 = (isset($request->examiner_id[2]) && $request->examiner_id[2]) ? $request->examiner_id[2] : NULL;
        $examRoomAllocation->examiner_4 = (isset($request->examiner_id[3]) && $request->examiner_id[3]) ? $request->examiner_id[3] : NULL;
        $examRoomAllocation->examiner_5 = (isset($request->examiner_id[4]) && $request->examiner_id[4]) ? $request->examiner_id[4] : NULL;
        $examRoomAllocation->client_id = Auth::user()->client_id;
        $examRoomAllocation->created_by = Auth::user()->id;
        $examRoomAllocation->save();

        $examScheduleDetails = ExamScheduleDetailsModel::find($id);

        //allocate students
        DB::select('call student_waise_room_allotment('.$examScheduleDetails->examination_schedule_id.')');
        return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Venue')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$venue->name])]);
			}
		} else {
      $this->data['examiners'] = ExamScheduleDetailsModel::from('adm_tran_examination_schedule_details as esd')
                              ->join('courses as c','c.mst_courses_id','esd.mst_courses_id')
                              ->join('adm_trn_course_user as cu','cu.course_id','c.id')
                              ->join('users as u','u.id','cu.user_id')
                              ->groupBy('cu.user_id')
                              ->select('u.id', 'u.full_name as examiner_name')
                              ->get();
      $this->data['venues'] = VenueModel::from('adm_tran_venue as v')
                                        ->join('adm_mst_venue_type as vt', function($join) {
                                                  $join->on('vt.venue_type_id','v.venue_type_id')
                                                      ->where('vt.is_room','=','y');
                                              })
                                        ->where('v.client_id',Auth::user()->client_id)
                                        ->select('v.venue_id','v.name','v.total_capacity')
                                        ->get();
			$formHtml = view(theme_admin.'.exam_room.form', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('exam_room.add',$id)]);
		}
	}

  public function update(Request $request,$id, $rid)
	{
		if($request->isMethod('post')) {
			$examRoomAllocation = ExamScheduleRoomAllocationModel::find($rid);
      $venue = VenueModel::find($examRoomAllocation->venue_id);
      $examRoomAllocation->examiner_1 = (isset($request->examiner_id[0]) && $request->examiner_id[0]) ? $request->examiner_id[0] : NULL;
      $examRoomAllocation->examiner_2 = (isset($request->examiner_id[1]) && $request->examiner_id[1]) ? $request->examiner_id[1] : NULL;
      $examRoomAllocation->examiner_3 = (isset($request->examiner_id[2]) && $request->examiner_id[2]) ? $request->examiner_id[2] : NULL;
      $examRoomAllocation->examiner_4 = (isset($request->examiner_id[3]) && $request->examiner_id[3]) ? $request->examiner_id[3] : NULL;
      $examRoomAllocation->examiner_5 = (isset($request->examiner_id[4]) && $request->examiner_id[4]) ? $request->examiner_id[4] : NULL;
      $examRoomAllocation->updated_by = Auth::user()->id;
      $examRoomAllocation->save();
      Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Venue')]));
      Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$venue->name]));
      return redirect()->route('exam_room.view', $id);
		}
	}

  public function view(Request $request, $id)
  {
    $this->data['title'] = 'View Alloted Exam Room';
    $this->data['exam_summary'] =  ExamScheduleDetailsModel::from('adm_tran_examination_schedule_details as esd')
                      ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','esd.examination_schedule_id')
                      ->join('adm_mst_courses as mc','mc.mst_courses_id','esd.mst_courses_id')
                      ->leftJoin('adm_tran_examination_schedule_slot as ess','ess.examination_schedule_details_id','esd.examination_schedule_details_id')
                      ->selectRaw(
                        "esd.examination_schedule_details_id,
                        es.schedule_title,
                        CONCAT(mc.course_name, ' (', mc.course_code, ')') AS course_name,
                        IF(ess.date IS NOT NULL, DATE_FORMAT(ess.date, '%d-%m-%Y'), '') as exam_date,
                        IF(ess.start_time IS NOT NULL, DATE_FORMAT(ess.start_time, '%h:%i %p'), '') as exam_time"
                      )
                      ->where('esd.examination_schedule_details_id',$id)
                      ->first();
    //dd($this->data['exam_summary']->toArray());
    $this->data['allocatedRooms'] = ExamScheduleRoomAllocationModel::from('adm_tran_exam_schedule_room_allocation as esra')
                                        ->join('adm_tran_examination_schedule_details as esd','esd.examination_schedule_details_id','esra.examination_schedule_details_id')
                                        ->join('adm_tran_exam_schedule_student as esst', function($join) {
                                            $join->on('esst.examination_schedule_id', '=', 'esd.examination_schedule_id')
                                                ->where(function ($q) {
                                                    for ($i = 1; $i <= 20; $i++) {
                                                        $column = "esst.sub_$i";
                                                        $q->orWhereColumn($column, 'esd.mst_courses_id');
                                                    }
                                                });
                                        })
                                        ->join('adm_tran_schedule_admit_card as sac', function($join) {
                                            $join->on('sac.examination_schedule_id','esd.examination_schedule_id')
                                                ->on('sac.exam_schedule_student_id','esst.exam_schedule_student_id');
                                        })
                                        ->join('adm_tran_venue as v','v.venue_id','esra.venue_id')
                                        ->leftJoin('adm_tran_exam_schedule_room_alloted_student as esras', function($join) {
                                            $join->on('esras.examination_schedule_details_id','esd.examination_schedule_details_id')
                                                ->on('esras.venue_id','esra.venue_id')
                                                ->on('esras.admit_card_number','sac.admit_card_number');
                                        })
                                        ->leftJoin('users as u1','u1.id','esra.examiner_1')
                                        ->leftJoin('users as u2','u2.id','esra.examiner_2')
                                        ->leftJoin('users as u3','u3.id','esra.examiner_3')
                                        ->leftJoin('users as u4','u4.id','esra.examiner_4')
                                        ->leftJoin('users as u5','u5.id','esra.examiner_5')
                                        ->groupBy('esra.exam_schedule_room_allocation_id')
                                        ->where('esra.examination_schedule_details_id',$id)
                                        ->select(
                                          'esra.*',
                                          DB::raw('COUNT(esras.exam_schedule_room_alloted_student_id) as allocated_students'),
                                          DB::raw('MIN(esras.admit_card_number) as first_admit_card_number'),
                                          DB::raw('MAX(esras.admit_card_number) as last_admit_card_number'),
                                          DB::raw('
                                            (
                                                (CASE WHEN esra.examiner_1 IS NOT NULL THEN 1 ELSE 0 END) +
                                                (CASE WHEN esra.examiner_2 IS NOT NULL THEN 1 ELSE 0 END) +
                                                (CASE WHEN esra.examiner_3 IS NOT NULL THEN 1 ELSE 0 END) +
                                                (CASE WHEN esra.examiner_4 IS NOT NULL THEN 1 ELSE 0 END) +
                                                (CASE WHEN esra.examiner_5 IS NOT NULL THEN 1 ELSE 0 END)
                                            ) as total_examiners
                                          '),
                                          'v.name as venue_name'
                                        )
                                        ->get();
    //dd($this->data['allocatedRooms']->toArray());

    return view(theme_admin.'.exam_room.view',$this->data);
  }

  public function delete(Request $request, $id)
  {
    // Session::flash('errors',trans('flash.NotFound',['module'=>__('adminstaticword.Venue')]));
    //     return redirect()->route('exam_room.view', $id);
    if($request->isMethod('post')) {
      if(ExamScheduleRoomAllocationModel::where('exam_schedule_room_allocation_id', $request->room_allocation_id)->exists()) {
        //dd(1);
        $examScheduleRoomAllocationDetail = ExamScheduleRoomAllocationModel::find($request->room_allocation_id);
        $examScheduleRoomAllotedStudent = ExamScheduleRoomAllotedStudentModel::where('examination_schedule_details_id',$examScheduleRoomAllocationDetail->examination_schedule_details_id)
                                                                             ->where('venue_id',$examScheduleRoomAllocationDetail->venue_id);
        if($examScheduleRoomAllotedStudent->exists()) {
          $examScheduleRoomAllotedStudent->delete();
        }
        ExamScheduleRoomAllocationModel::where('exam_schedule_room_allocation_id', $request->room_allocation_id)->delete();
        Session::flash('success',trans('flash.Deleted',['module'=>__('adminstaticword.Venue')]));
        Session::flash('success_details',trans('flash.DeletedSuccessfully',['title'=>$request->venue_name]));
        return redirect()->route('exam_room.view', $id);
      } else {
        Session::flash('errors',trans('flash.NotFound',['module'=>__('adminstaticword.Venue')]));
        return redirect()->route('exam_room.view', $id);
      }
      
    }
  }

  public function view_individual(Request $request, $id, $rid)
  {
    $this->data['title'] = 'View Alloted Individual Exam Room';
    $this->data['exam_summary'] =  ExamScheduleRoomAllocationModel::from('adm_tran_exam_schedule_room_allocation as esra')
                                                                  //->join('adm_tran_exam_schedule_room_alloted_student as esras','esras.exam_schedule_room_allocation_id','esra.exam_schedule_room_allocation_id')
                                                                  ->join('adm_tran_examination_schedule_details as esd','esd.examination_schedule_details_id','esra.examination_schedule_details_id')
                                                                  ->join('adm_tran_exam_schedule_room_alloted_student as esras', function($join) {
                                                                      $join->on('esras.examination_schedule_details_id','esd.examination_schedule_details_id')
                                                                          ->on('esras.venue_id','esra.venue_id');
                                                                  })
                                                                  ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','esd.examination_schedule_id')
                                                                  ->join('adm_mst_courses as mc','mc.mst_courses_id','esd.mst_courses_id')
                                                                  ->join('adm_tran_venue as v','v.venue_id','esra.venue_id')
                                                                  ->leftJoin('adm_tran_examination_schedule_slot as ess','ess.examination_schedule_details_id','esd.examination_schedule_details_id')
                                                                  ->selectRaw(
                                                                    "esra.exam_schedule_room_allocation_id,
                                                                    esra.venue_id,
                                                                    esra.from_roll_number,
                                                                    esra.total_students,
                                                                    COUNT(esras.exam_schedule_room_alloted_student_id) as allocated_students,
                                                                    esra.examiner_1,
                                                                    esra.examiner_2,
                                                                    esra.examiner_3,
                                                                    esra.examiner_4,
                                                                    esra.examiner_5,
                                                                    esd.examination_schedule_details_id,
                                                                    es.schedule_title,
                                                                    CONCAT(mc.course_name, ' (', mc.course_code, ')') AS course_name,
                                                                    v.name as venue_name,
                                                                    IF(ess.date IS NOT NULL, DATE_FORMAT(ess.date, '%d-%m-%Y'), '') as exam_date,
                                                                    IF(ess.start_time IS NOT NULL, DATE_FORMAT(ess.start_time, '%h:%i %p'), '') as exam_time,
                                                                    MIN(esras.admit_card_number) as first_registration_no,
                                                                    MAX(esras.admit_card_number) as last_registration_no"
                                                                  )
                                                                  ->where('esra.exam_schedule_room_allocation_id',$rid)
                                                                  ->first();
                                                                  
    $this->data['examiners'] = ExamScheduleDetailsModel::from('adm_tran_examination_schedule_details as esd')
                                                      ->join('courses as c','c.mst_courses_id','esd.mst_courses_id')
                                                      ->join('adm_trn_course_user as cu','cu.course_id','c.id')
                                                      ->join('users as u','u.id','cu.user_id')
                                                      ->groupBy('cu.user_id')
                                                      ->select('u.id', 'u.full_name as examiner_name')
                                                      ->get();
      $this->data['venues'] = VenueModel::from('adm_tran_venue as v')
                                        ->join('adm_mst_venue_type as vt', function($join) {
                                                  $join->on('vt.venue_type_id','v.venue_type_id')
                                                      ->where('vt.is_room','=','y');
                                              })
                                        ->where('v.client_id',Auth::user()->client_id)
                                        ->select('v.venue_id','v.name','v.total_capacity')
                                        ->get();
   

    $this->data['allocatedStudents'] = ExamScheduleRoomAllotedStudentModel::from('adm_tran_exam_schedule_room_alloted_student as esras')
                                        ->join('adm_tran_examination_schedule_details as esd','esd.examination_schedule_details_id','esras.examination_schedule_details_id')
                                        ->join('adm_tran_exam_schedule_student as esst', function($join) {
                                            $join->on('esst.examination_schedule_id', '=', 'esd.examination_schedule_id')
                                                ->where(function ($q) {
                                                    for ($i = 1; $i <= 20; $i++) {
                                                        $column = "esst.sub_$i";
                                                        $q->orWhereColumn($column, 'esd.mst_courses_id');
                                                    }
                                                });
                                        })
                                        ->join('adm_tran_schedule_admit_card as sac', function($join) {
                                                  $join->on('sac.examination_schedule_id','esd.examination_schedule_id')
                                                      ->on('sac.exam_schedule_student_id','esst.exam_schedule_student_id');
                                              })
                                        ->join('adm_tran_exam_schedule_room_allocation as esra', function($join) {
                                            $join->on('esras.examination_schedule_details_id','esd.examination_schedule_details_id')
                                                ->on('esras.venue_id','esra.venue_id')
                                                ->on('esras.admit_card_number','sac.admit_card_number');
                                        })
                                        //->join('adm_tran_exam_schedule_room_allocation as esra','esra.exam_schedule_room_allocation_id','esras.exam_schedule_room_allocation_id')
                                        // ->leftJoin('adm_tran_examination_schedule_application as esa', function($join) {
                                        //     $join->on('esras.admit_card_number','esa.registration_no');
                                        //         //->on('esra.examination_schedule_application_id','esa.examination_schedule_application_id');
                                        // })
                                        //->join('users as u','u.id','esa.student_id')
                                        ->where('esra.exam_schedule_room_allocation_id',$rid)
                                        ->select(
                                          'esst.full_name as student_name',
                                          //'u.email as student_email',
                                          'esras.admit_card_number'
                                        )
                                        ->get();
    //dd($this->data['allocatedStudents']->toArray());
    return view(theme_admin.'.exam_room.view_individual',$this->data);
  }
    


}
