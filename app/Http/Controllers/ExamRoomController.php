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


class ExamRoomController extends Controller
{

  public function index(Request $request)
  {
    if ($request->ajax()) {
      try
      {
        sleep(1);
        $results =  ExamScheduleDetailsModel::from('adm_tran_examination_schedule_details as esd')
                      ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','esd.examination_schedule_id')
                      ->join('adm_mst_courses as mc','mc.mst_courses_id','esd.mst_courses_id')
                      ->leftJoin('adm_tran_examination_schedule_slot as ess','ess.examination_schedule_details_id','esd.examination_schedule_details_id')
                      ->leftJoin('adm_tran_examination_schedule_application as esa', function($join) {
                          $join->on('esa.examination_schedule_id','esd.examination_schedule_id')
                               ->where('esa.application_status','c');
                      })
                      ->leftJoin('adm_tran_exam_schedule_room_allocation as esra','esra.examination_schedule_details_id','esd.examination_schedule_details_id')
                      ->leftJoin('adm_tran_exam_schedule_room_alloted_student as esras', function($join) {
                          $join->on('esras.exam_schedule_room_allocation_id','esra.exam_schedule_room_allocation_id')
                               ->on('esras.examination_schedule_application_id','esa.examination_schedule_application_id');
                      })
                      ->selectRaw(
                        "esd.examination_schedule_details_id,
                        es.schedule_title,
                        mc.course_name,
                        IF(ess.date IS NOT NULL, DATE_FORMAT(ess.date, '%d-%m-%Y'), '') as exam_date,
                        IF(ess.start_time IS NOT NULL, DATE_FORMAT(ess.start_time, '%h:%i %p'), '') as exam_time,
                        COUNT(esa.examination_schedule_application_id) as total_students,
                        COUNT(esra.exam_schedule_room_allocation_id) as total_alloted_room,
                        (COUNT(esa.examination_schedule_application_id) - COUNT(esras.exam_schedule_room_allocation_id)) as total_nonallocated_students,
                        COALESCE(
                            SUM(
                                CASE
                                    WHEN esra.exam_schedule_room_allocation_id IS NOT NULL
                                    AND esra.examiner_1 IS NULL
                                    AND esra.examiner_2 IS NULL
                                    AND esra.examiner_3 IS NULL
                                    AND esra.examiner_4 IS NULL
                                    AND esra.examiner_5 IS NULL
                                    THEN 1 ELSE 0
                                END
                            ), 0
                        ) as total_nonallocated_examiner"
                      )
                      ->groupBy('esd.examination_schedule_details_id');
        return DataTables::of($results)
                      ->addColumn('course_name', function($row){
                        return '<div class="d-flex justify-content-start align-items-center user-name">
                                  <div class="d-flex flex-column">
                                    <span class="emp_name text-truncate">'.$row->course_name.'</span>
                                    <small class="emp_post text-truncate text-muted">'.$row->schedule_title.'</small>
                                  </div>
                                </div>';
                      })
                      ->addColumn('action', function($row){
                        $btn = '';
                        if(permissionCheck(['venue_update','venue_delete','All Permission'])) {
                        $btn = '<div class="d-inline-block dropstart position-static">
                                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                                  <div class="dropdown-menu dropdown-menu-end m-0">';
                                  $btn .= '<a href="javascript:;" class="dropdown-item form-open" data-title="Allot Exam Room" data-action="'.route('exam_room.add',$row->examination_schedule_details_id).'">Allot Room</a>';
                                  $btn .= '<div class="dropdown-divider"></div>';
                                  $btn .= '<a href="'.route('exam_room.view',$row->examination_schedule_details_id).'" class="dropdown-item">View Allotment</a>';
                                  $btn.= '</div>
                                </div>';
                        }
                        return $btn;
                      })
                      ->rawColumns(['course_name','action'])
                      ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {
      $this->data['title'] = __('adminstaticword.Examination').' '.__('adminstaticword.Room');
      return view(theme_admin.'.exam_room.view',$this->data);
    }  
  }

  public function add(Request $request,$id)
	{
		if($request->isMethod('post')) {
			$rule  =  array(
				'venue_id' => 'required',
				'from_roll_number' => 'required',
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

        $preAllocatedStudents = ExamScheduleRoomAllotedStudentModel::getPreAllocateStudents($id, $request->from_roll_number,$request->total_students);

        if($preAllocatedStudents->isEmpty()) {
          return \Response::json(['errors'=>['total_students'=>['No students available for allocation.']]]);
        } else {
          $first = $preAllocatedStudents->first();
          if($first->registration_no != 'S'.str_pad($request->from_roll_number, 4, '0', STR_PAD_LEFT)) {
            return \Response::json(['errors'=>['from_roll_number'=>['From roll number does not match with available students. First available student is '.$first->registration_no.'.']]]);
          }
        }

        //insert data
        $examRoomAllocation = new ExamScheduleRoomAllocationModel();
        $examRoomAllocation->examination_schedule_details_id = $id;
        $examRoomAllocation->venue_id = $request->venue_id;
        $examRoomAllocation->from_roll_number = $request->from_roll_number;
        $examRoomAllocation->total_students = $request->total_students;
        $examRoomAllocation->examiner_1 = (isset($request->examiner_id[0]) && $request->examiner_id[0]) ? $request->examiner_id[0] : NULL;
        $examRoomAllocation->examiner_2 = (isset($request->examiner_id[1]) && $request->examiner_id[1]) ? $request->examiner_id[1] : NULL;
        $examRoomAllocation->examiner_3 = (isset($request->examiner_id[2]) && $request->examiner_id[2]) ? $request->examiner_id[2] : NULL;
        $examRoomAllocation->examiner_4 = (isset($request->examiner_id[3]) && $request->examiner_id[3]) ? $request->examiner_id[3] : NULL;
        $examRoomAllocation->examiner_5 = (isset($request->examiner_id[4]) && $request->examiner_id[4]) ? $request->examiner_id[4] : NULL;
        $examRoomAllocation->client_id = Auth::user()->client_id;
        $examRoomAllocation->created_by = Auth::user()->id;
        $examRoomAllocation->save();

        //allocate students
        ExamScheduleRoomAllotedStudentModel::allocateStudents($id, $examRoomAllocation->exam_schedule_room_allocation_id, $examRoomAllocation->from_roll_number, $examRoomAllocation->total_students, Auth::user()->client_id, Auth::user()->id);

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

  public function view(Request $request, $id)
  {
    $this->data['title'] = 'View Exam Room Allotment';
    $this->data['allocatedRooms'] = ExamScheduleRoomAllocationModel::from('adm_tran_exam_schedule_room_allocation as esra')
                                        ->join('adm_tran_exam_schedule_room_alloted_student as esras','esras.exam_schedule_room_allocation_id','esra.exam_schedule_room_allocation_id')
                                        ->join('adm_tran_examination_schedule_details as esd','esd.examination_schedule_details_id','esra.examination_schedule_details_id')
                                        ->join('adm_tran_venue as v','v.venue_id','esra.venue_id')
                                        ->leftJoin('users as u1','u1.id','esra.examiner_1')
                                        ->leftJoin('users as u2','u2.id','esra.examiner_2')
                                        ->leftJoin('users as u3','u3.id','esra.examiner_3')
                                        ->leftJoin('users as u4','u4.id','esra.examiner_4')
                                        ->leftJoin('users as u5','u5.id','esra.examiner_5')
                                        ->groupBy('esra.exam_schedule_room_allocation_id')
                                        ->where('esra.examination_schedule_details_id',$id)
                                        ->select(
                                          'esra.*',
                                          DB::raw('COUNT(esras.exam_schedule_room_allocation_id) as allocated_students'),
                                          DB::raw('MIN(esras.registration_no) as first_registration_no'),
                                          DB::raw('MAX(esras.registration_no) as last_registration_no'),
                                          'v.name as venue_name',
                                          'u1.full_name as examiner_1_name',
                                          'u2.full_name as examiner_2_name',
                                          'u3.full_name as examiner_3_name',
                                          'u4.full_name as examiner_4_name',
                                          'u5.full_name as examiner_5_name'
                                        )
                                        ->get();
    //dd($this->data['allocated_rooms']->toArray());

    return view(theme_admin.'.exam_room.view',$this->data);
  }

  public function delete(Request $request, $id)
  {
    if($request->isMethod('post')) {
      ExamScheduleRoomAllotedStudentModel::where('exam_schedule_room_allocation_id', $request->room_allocation_id)->delete();
      ExamScheduleRoomAllocationModel::where('exam_schedule_room_allocation_id', $request->room_allocation_id)->delete();
      Session::flash('success',trans('flash.Deleted',['module'=>__('adminstaticword.Venue')]));
      Session::flash('success_details',trans('flash.DeleteSuccessfully',['title'=>$request->venue_name]));
      return redirect()->route('exam_room.view', $id);
    }
    
  }
    


}
