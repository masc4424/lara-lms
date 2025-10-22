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


class ExamRoomController extends Controller
{

  public function index(Request $request)
  {
    if ($request->ajax()) {
      try
      {
        sleep(1);
        $results =  DB::table('adm_tran_examination_schedule_details as esd')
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
                                  if(permissionCheck(['venue_delete','All Permission'])) {
                                  $btn.= '<form class="form-delete" id="form_delete_'.$row->examination_schedule_details_id.'" data-title="'.$row->course_name.'" action="" method="post">
                                  '.csrf_field().'
                                  <button type="submit" class="dropdown-item text-danger">Delete</button>
                                  </form>';
                                  }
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
      $this->data['title'] = 'Exam Room';
      return view(theme_admin.'.exam_room.index',$this->data);
    }  
  }
}
