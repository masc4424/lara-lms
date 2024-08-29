<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Carbon;
use Session;
use DB;
use Auth;
use DataTables;
use App\ProgramModel;
use App\Models\ExamScheduleModel;


use App\Terms;

////// AMIT SHEE ====
class ExamEnrolmentController extends Controller
{
    /**
     * List of all types of assigned exams
     * 
     * @return array                                                                                        
     */
    public function index(Request $request)
    {
        
        $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
        $data = array();
        if ($request->ajax()) 
        { 
            $scheduleData = ExamScheduleModel::join('adm_trn_term as term', 'term.term_id', 'adm_tran_examination_schedule.term_id');
            
            $scheduleData = $scheduleData->select('adm_tran_examination_schedule.*', 'term.term_name')->selectRaw('"B.Tech" as degree')->where('adm_tran_examination_schedule.client_id', Auth::user()->client_id)->get();
            //dd($scheduleData);

            return DataTables::of($scheduleData)
                ->addIndexColumn()

                ->addColumn('start_date', function($row){               
                    $start_date = date('d-m-Y', strtotime($row->start_date));
                    return $start_date;
                })
                ->addColumn('end_date', function($row){               
                    $end_date = date('d-m-Y', strtotime($row->end_date));
                    return $end_date;
                })

                ->addColumn('action', function($row){
                    $action = '';
                    if (permissionCheck(['student_exam_enrollment_action_button','All Permission'])) {
                        $action = 'N/A';
                    
                        $action = '<a class="btn btn-primary" href="'.Route('examenrolment.examEnrolmentForm', ['id' => $row->examination_schedule_id]).'">
                            Enrollment Form
                        </a>';

                    }

                    return $action;
                })

                
                ->rawColumns(['action','start_date','end_date'])
                ->make(true);
        } else {            
            return view(view_student.'.exam_enrolment.index',$data);
        }
    }


    public function examEnrolmentForm(Request $request, $id){
        $data = [];
        return view(view_student.'.exam_enrolment.create',$data);
    }

    

  

}