<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;
use Auth;
use Session;
use DB;
use DataTables;
use Avatar;
use App\ExaminationModel;
use App\StudentExaminationModel;
use App\ExaminationConfigurationDetailsModel;
use App\RoleModel;

class ExaminationEvaluationController extends Controller
{
  public function index(Request $request)
  {
    if(!permissionCheck(['exam_management','All Permission'])){
      //return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    if ($request->ajax()) 
    {
      $teacherId = Auth::User()->id;
      /*$sql = 'SELECT
                adm_tran_exam_schedule_foil.exam_schedule_foil_id,
                count(adm_tran_exam_schedule_foil.exam_schedule_foil_id) as total_foil_student,
                count(aes.assign_exam_student_id) as present_student,
                v.name as venue_name,
                c.title as course_name,
                adm_tran_exam_schedule_foil.foil_no,
                CONCAT(en.name," (",es.schedule_title,")") as name,
                es.start_date as schedule,
                "n" as is_active,
                "" as marks,
                "" as duration
              FROM
                `adm_tran_exam_schedule_foil`
              JOIN `adm_tran_examination_schedule_details` AS `esd`
              ON
                  `esd`.`examination_schedule_details_id` = `adm_tran_exam_schedule_foil`.`examination_schedule_details_id`
              JOIN `adm_tran_examination_schedule` AS `es`
              ON
                  `es`.`examination_schedule_id` = `esd`.`examination_schedule_id`
              JOIN `adm_mst_examination_name` AS `en`
              ON
                  `en`.`examination_name_id` = `es`.`examination_name_id`

              JOIN `adm_tran_foil_registration_question_papper` AS `frqp`
              ON
                  `frqp`.`exam_schedule_foil_id` = `adm_tran_exam_schedule_foil`.`exam_schedule_foil_id`
              JOIN adm_tran_exam_schedule_student as ess ON ess.registration_no = frqp.registration_no and es.examination_schedule_id = ess.examination_schedule_id 
              LEFT JOIN adm_tran_assign_exam_student as aes on aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id and aes.attendence_status ="p"
              JOIN courses as c on c.id = esd.courses_id 
              JOIN adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id
              WHERE `es`.`client_id` = '.Auth::user()->client_id.'
              GROUP by adm_tran_exam_schedule_foil.exam_schedule_foil_id';

      $results = DB::select($sql);*/


        $loginrole = RoleModel::where('name',Auth::user()->last_login_role)->first();

      $results = DB::table('adm_tran_exam_schedule_foil')
      ->select('aet.teacher_id',
          'adm_tran_exam_schedule_foil.exam_schedule_foil_id',
          DB::raw('(SELECT COUNT(ates.assign_exam_student_id) 
              FROM adm_tran_examination ate
              JOIN adm_mst_examination_configuration amec ON ate.exam_configuration_id = amec.examination_configuration_id
              JOIN adm_tran_assign_exam_student ates ON amec.examination_schedule_details_id = ates.examination_schedule_details_id
              WHERE amec.examination_schedule_details_id = esd.examination_schedule_details_id
              AND ates.examination_id = ate.examination_id) as total_foil_student'),
          DB::raw('(SELECT COUNT(DISTINCT ates.assign_exam_student_id) 
              FROM adm_tran_examination ate
              JOIN adm_mst_examination_configuration amec ON ate.exam_configuration_id = amec.examination_configuration_id
              JOIN adm_tran_assign_exam_student ates ON amec.examination_schedule_details_id = ates.examination_schedule_details_id
              WHERE amec.examination_schedule_details_id = esd.examination_schedule_details_id
              AND ates.examination_id = ate.examination_id
              AND ates.attendence_status = "p") as present_student'),
          'v.name as venue_name',
          'c.title as course_name',
          'adm_tran_exam_schedule_foil.foil_no',
          DB::raw('CONCAT(en.name," (",es.schedule_title,")") as name'),
          'es.start_date as schedule',
          // DB::raw('"n" as is_active'),
          DB::raw('"" as marks'),
          DB::raw('"" as duration')
      )
      ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'adm_tran_exam_schedule_foil.examination_schedule_details_id')
      ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
      ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
      ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.exam_schedule_foil_id', '=', 'adm_tran_exam_schedule_foil.exam_schedule_foil_id')


      
      ->join('adm_tran_exam_schedule_student as ess', function ($join) {
          $join->on('ess.registration_no', '=', 'frqp.registration_no')
              ->whereColumn('es.examination_schedule_id', '=', 'ess.examination_schedule_id');
      })

      
      ->join('courses as c',function($join){
        $join->on('c.mst_courses_id', '=', 'esd.mst_courses_id')
        ->on('c.term_id','es.term_id');
      })
      ->join('adm_tran_venue as v', 'v.venue_id', '=', 'adm_tran_exam_schedule_foil.venue_id')


      ->leftJoin('adm_tran_assign_exam_student as aes', function ($join) {
          $join->on('aes.foil_registration_question_papper_id', '=', 'frqp.foil_registration_question_papper_id')
              ->where('aes.attendence_status', '=', 'p');
      })

      ->leftjoin('adm_tran_assign_exam_teacher_student as aets', function($join){
        $join->on('aets.examination_id','=', 'aes.examination_id')
        ->on('aets.assign_exam_student_id','=', 'aes.assign_exam_student_id');
      })

      ->leftjoin('adm_tran_assign_exam_teacher as aet', function($join){
        $join->on('aet.examination_id','=', 'aets.examination_id')
        ->on('aet.assign_exam_teacher_id','=', 'aets.assign_exam_teacher__id');
      })

      ->where('es.client_id', '=', Auth::user()->client_id)
      ->whereNotNull('aes.assign_exam_student_id');

      
      if($loginrole->show_partial_data == 'y')
      {
        $results = $results->where('aet.teacher_id', Auth::user()->id);

      }
    

      $results = $results
        ->groupBy('adm_tran_exam_schedule_foil.exam_schedule_foil_id')
        ->orderBy('adm_tran_exam_schedule_foil.exam_schedule_foil_id', 'desc');

      if($request->sort_by){
        if($request->sort_by == 'date_asc') {
          $results = $results->orderBy('esd.created_at', 'asc');
        } else if($request->sort_by == 'date_dsc') {
          $results = $results->orderBy('esd.created_at', 'desc');
        } else {
          $results = $results->orderBy('esd.created_at', 'desc');
        }
      }
      if($request->input('exam_name')) {
        $results = $results->where('es.schedule_title', 'like', '%' . $request->input('exam_name') . '%');
      }
      if ($request->input('search.value')) {
        $results = $results->get();
      }
      
      return DataTables::of($results)
        ->addIndexColumn()
        ->addColumn('action', function($row){
           if(permissionCheck(['evaluate', 'All Permission'])){
              return ' <a href="'.route("examination.evaluation_details",$row->exam_schedule_foil_id).'">
                        <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Evaluate</button>
                      </a>'; 
          }
        
        })
        ->rawColumns(['action'])
        ->make(true);
    } else {
      $this->data = [];
      return view(view_admin.'.evaluation.index',$this->data);
    } 
  }
  public function evaluation_details(Request $request, $id)
  {
    if(!permissionCheck(['exam_management','All Permission'])){
      //return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $foilId = $id;
    if($request->ajax()) 
    {
      $teacherId = Auth::User()->id;
      /*$sql = 'SELECT
                adm_tran_exam_schedule_foil.exam_schedule_foil_id
                ,v.name as venue_name
                ,c.title as course_name
                ,adm_tran_exam_schedule_foil.foil_no
                ,es.schedule_title
                ,ess.full_name
                ,ess.phone_no
                ,ess.registration_no
                ,ess.exam_schedule_student_id
                ,aes.attendence_status
                ,frqp.foil_registration_question_papper_id
                ,aes.assign_exam_student_id
                ,e.name as exam_paper
                ,qps.name as paper_set
                ,aes.all_question_one_file_upload
                ,"n" as is_marked
              FROM
                  `adm_tran_exam_schedule_foil` 
              JOIN `adm_tran_examination_schedule_details` AS `esd`
              ON
                  `esd`.`examination_schedule_details_id` = `adm_tran_exam_schedule_foil`.`examination_schedule_details_id`
              JOIN `adm_tran_examination_schedule` AS `es`
              ON
                  `es`.`examination_schedule_id` = `esd`.`examination_schedule_id`
              JOIN `adm_tran_foil_registration_question_papper` AS `frqp`
              ON
                  `frqp`.`exam_schedule_foil_id` = `adm_tran_exam_schedule_foil`.`exam_schedule_foil_id`
              JOIN adm_tran_exam_schedule_student as ess ON ess.registration_no = frqp.registration_no and es.examination_schedule_id = ess.examination_schedule_id 
              JOIN adm_tran_assign_exam_student as aes on aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
              JOIN courses as c on c.id = esd.courses_id 
              JOIN adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id
              JOIN adm_tran_examination as e on e.examination_id = aes.examination_id
              JOIN adm_mst_question_paper_set as qps on e.set_name_id = qps.question_paper_set_id
              WHERE `es`.`client_id` = '.Auth::user()->client_id.' AND frqp.exam_schedule_foil_id = '.$foilId.' AND (aes.attendence_status = "p" )';*/

      //$foilId = 1; // Replace this with the actual foil ID

      $results = DB::table('adm_tran_exam_schedule_foil')
      ->select(
          'adm_tran_exam_schedule_foil.exam_schedule_foil_id',
          'v.name as venue_name',
          'c.title as course_name',
          'adm_tran_exam_schedule_foil.foil_no',
          'es.schedule_title',
          'ess.full_name',
          'ess.phone_no',
          'ess.registration_no',
          'ess.exam_schedule_student_id',
          'aes.attendence_status',
          'frqp.foil_registration_question_papper_id',
          'aes.assign_exam_student_id',
          'e.name as exam_paper',
          'qps.name as paper_set',
          'aes.all_question_one_file_upload',
          'aets.paper_checking_status as is_marked'
      )
      ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'adm_tran_exam_schedule_foil.examination_schedule_details_id')
      ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
      ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.exam_schedule_foil_id', '=', 'adm_tran_exam_schedule_foil.exam_schedule_foil_id')
      ->join('adm_tran_exam_schedule_student as ess', function ($join) {
          $join->on('ess.registration_no', '=', 'frqp.registration_no')
              ->whereColumn('es.examination_schedule_id', '=', 'ess.examination_schedule_id');
      })
      ->join('adm_tran_assign_exam_student as aes', 'aes.foil_registration_question_papper_id', '=', 'frqp.foil_registration_question_papper_id')

      ->join('adm_tran_assign_exam_teacher_student as aets', function($join){
        $join->on('aets.examination_id','=', 'aes.examination_id')
        ->on('aets.assign_exam_student_id','=', 'aes.assign_exam_student_id');
      })

       ->leftjoin('adm_tran_assign_exam_teacher as aet', function($join){
        $join->on('aet.examination_id','=', 'aets.examination_id')
        ->on('aet.assign_exam_teacher_id','=', 'aets.assign_exam_teacher__id');
      })

      ->join('courses as c', 'c.mst_courses_id', '=', 'esd.mst_courses_id')
      ->join('adm_tran_venue as v', 'v.venue_id', '=', 'adm_tran_exam_schedule_foil.venue_id')
      ->join('adm_tran_examination as e', 'e.examination_id', '=', 'aes.examination_id')
      ->join('adm_mst_question_paper_set as qps', 'e.set_name_id', '=', 'qps.question_paper_set_id')
      ->where('es.client_id', Auth::user()->client_id)
      ->where('frqp.exam_schedule_foil_id', $foilId)
      ->where('aes.attendence_status', 'p')
      ->whereNotNull('aes.all_question_one_file_upload')
      ->groupBy(
          'adm_tran_exam_schedule_foil.exam_schedule_foil_id',
          'aes.assign_exam_student_id',
          'frqp.foil_registration_question_papper_id'
      );

      $loginrole = RoleModel::where('name',Auth::user()->last_login_role)->first();
      

      //---------------------//
      //dd($loginrole->dependent_role_id);
      if($loginrole->show_partial_data == 'y')
      {
        $results = $results->where('aet.teacher_id', Auth::user()->id);        
        $results = $results->where('aet.role_id',$loginrole->id);
        $dependent_role_id = $loginrole->dependent_role_id;
        $results = $results->where(function($con) use ($dependent_role_id){
          if($dependent_role_id)
          {
           // $con = $con->where('aes.question_paper_checker_id',$dependent_role_id);
          }
          else
          {
            $con = $con->whereNull('aes.question_paper_checker_id');
          }
         
        });

      } 
      if($loginrole->dependent_role_id)
      {
        //$results = $results->where('aes.question_paper_checker_id',$dependent_role_id);
      }
      //----------------//




      $results->get();

      //$results =  DB::select($sql);
      //dd($results);
      return DataTables::of($results)
        ->addIndexColumn()
        ->addColumn('full_name', function($row){
          $shortname = strtoupper(substr($row->full_name, 0, 1));
          $image_path = Avatar::create($shortname)->toBase64();
          return '<div class="d-flex justify-content-start align-items-center user-name">
                          <div class="avatar-wrapper">
                            <div class="avatar me-2">
                              <img src="'.$image_path.'" alt="Avatar" class="rounded-circle">
                            </div>
                          </div>
                          <div class="d-flex flex-column">
                            <span class="emp_name text-truncate">'.$row->full_name.'</span>
                            <small class="emp_post text-truncate text-muted">'.$row->registration_no.'</small>
                          </div>
                        </div>';
        })
        ->addColumn('action', function($row){
          if($row->is_marked !='n'){
            return ' <a href="'.route("examination.evaluation_marking",$row->assign_exam_student_id).'" target="_blank">
                    <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Check Again</button>
                  </a>'; 
          } else{
            return ' <a href="'.route("examination.evaluation_marking",$row->assign_exam_student_id).'" target="_blank">
                      <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                    </a>'; 
          }
        })
        ->rawColumns(['full_name','action'])
        ->make(true);
    } else {
      $this->data['examination_id'] = $foilId;
      $this->data['examination_details'] = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')->join('adm_tran_exam_schedule_foil as esf','esf.examination_schedule_details_id','ec.examination_schedule_details_id')->where('esf.exam_schedule_foil_id',$foilId)->first();
      //dd($this->data['examination_details']);
      return view(view_admin.'.evaluation.details',$this->data);
    } 
  }
}