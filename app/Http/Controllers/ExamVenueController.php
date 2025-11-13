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

use App\CourseTemplateHeaderModel;
use App\CourseTemplateModel;

use App\User;

use App\State;
use App\City;
use App\Country;

use App\Models\VenueModel;
use App\Models\ExamScheduleDetailsModel;
use App\Models\ExamScheduleVenueModel;
use App\Models\ActivityLog;

class ExamVenueController extends Controller
{
  

  public function index(Request $request)
  {
    if($request->ajax())
    {
      try
      {
        sleep(1);
        $result = ExamScheduleModel::from('adm_tran_examination_schedule as es')
        ->select('en.name as exam_name', 'es.schedule_title', 'esd.examination_schedule_details_id', 'c.title as course_name')
        ->selectRaw('GROUP_CONCAT(v.name) as venue_name')
        ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
        ->join('adm_tran_examination_schedule_details as esd', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
        ->join('courses as c',function($join){
             $join->on('esd.mst_courses_id','c.mst_courses_id')
             ->on('es.term_id','c.term_id');
            })
        ->leftJoin('adm_tran_exam_schedule_venue as esv', 'esv.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
        ->leftJoin('adm_tran_venue as v', 'v.venue_id', '=', 'esv.venue_id')
        ->where('es.client_id', Auth::user()->client_id)
        ->groupBy('esd.examination_schedule_details_id')
        ->orderByDesc('esd.examination_schedule_details_id');
        
        if ($request->input('search.value')) {
          $result = $result->get();
        }
        if(permissionCheck(['exam_venue.assign_exam_venue','All Permission'])){
          $assign_exam_venue = true;
        } else{
          $assign_exam_venue = false;
        }
        return DataTables::of($result)
        ->addIndexColumn()
        ->addColumn('action', function($row) use($assign_exam_venue){
          $btn = '';
          if($assign_exam_venue){
            $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>

                      <div class="dropdown-menu dropdown-menu-end m-0">
                        <a href="'.route("exam_venue.assign_exam_venue",$row->examination_schedule_details_id).'" class="dropdown-item change-status" data-action=>'."Add Venue Name".'</a>
                                              

                      </div>
                    </div>';
          }
        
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
      if(!permissionCheck(['venue_list', 'All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }
      $this->data['title'] = __('adminstaticword.Exam').' '.__('adminstaticword.Venue');
      return view(view_admin.'.exam_venue.index', $this->data);
    }
  }
  public function assign_exam_venue(Request $request, $id)
  {

      if($request->ajax())
      {
        try
        {
          sleep(1);
          
          $result = VenueModel::leftJoin('adm_tran_exam_schedule_venue as esv', function ($join) use ($id) {
            $join->on('esv.venue_id', '=', 'adm_tran_venue.venue_id')
                 ->where('esv.examination_schedule_details_id', '=', $id);
          })
        ->whereNull('esv.exam_schedule_venue_id')
        ->where('adm_tran_venue.client_id', Auth::user()->client_id)
        ->select('adm_tran_venue.*')
        ->orderByDesc('adm_tran_venue.venue_id')
        ->get();

            return DataTables::of($result)
            ->addIndexColumn()
            ->make(true);

        }
        catch(Exception $e)
        {
          return null;
        }
      } 
      else
      {
        $this->data['schedule'] = ExamScheduleDetailsModel::join('adm_tran_examination_schedule as ates', 'ates.examination_schedule_id', '=', 'adm_tran_examination_schedule_details.examination_schedule_id')
        ->where('adm_tran_examination_schedule_details.examination_schedule_details_id',$id)
        ->select('ates.schedule_title')
        ->first();

        $this->data['paper'] = ExamScheduleDetailsModel::query()
        ->select('adm_tran_examination_schedule_details.*', 'c.title')
        ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','adm_tran_examination_schedule_details.examination_schedule_id')
        ->join('courses as c',function($join){
             $join->on('adm_tran_examination_schedule_details.mst_courses_id','c.mst_courses_id')
             ->on('es.term_id','c.term_id');
            })
        ->where('adm_tran_examination_schedule_details.examination_schedule_details_id', $id)
        ->get();

        //dd($this->data['paper']);

        $this->data['id'] = $id;
        $this->data['venue'] = VenueModel::where('client_id', Auth::user()->client_id);
        $this->data['title'] = __('adminstaticword.Assign').' '.__('adminstaticword.Venue');
        return view(view_admin.'.exam_venue.assign_exam_venue', $this->data);
      }
  }

  public function assign_exam_venue_update(Request $request,$id)
  {
    if($request->isMethod('post')) {
        $data = [
          'venue_id' => 'required',
        ];
        $validator = Validator::make($request->all(),$data, []);

        if($validator->fails()) {
           return back()->withErrors($validator)->withInput();
        }
        else
        {
          DB::beginTransaction();
          try {

           // $request = $request->all();

            $examination_schedule_details_id = $id;
            $venueIds = $request->input('venue_id');

            foreach ($venueIds as $venueId) {
              $examScheduleVenue = new ExamScheduleVenueModel();

              $examScheduleVenue->examination_schedule_details_id = $examination_schedule_details_id;
              $examScheduleVenue->venue_id = $venueId;
              $examScheduleVenue->created_by = Auth::User()->id;

              $examScheduleVenue->save();
              $insertId = $examScheduleVenue->exam_schedule_venue_id;
              ActivityLog::create_activity_log('create', 'Exam Schedule Venue', $insertId);         
            }

            
            
            DB::commit();

        

            Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Venue')]));
            Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>'Venue']));
            return redirect()->route('exam_venue.index');
           
                
        
          }
          catch(Exception $e) {
            DB::rollback(); 
            return back();
          }
        }
    }
  }

  public function add_exam_venue_by_schedule(Request $request)
  {
    if($request->ajax())
    {
      try
      {
        sleep(1);
        $result = ExamScheduleModel::from('adm_tran_examination_schedule as es')
        ->select('en.name as exam_name', 'es.schedule_title', 'esd.examination_schedule_details_id', 'c.title as course_name')
        ->selectRaw('GROUP_CONCAT(v.name) as venue_name')
        ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
        ->join('adm_tran_examination_schedule_details as esd', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
        ->join('courses as c',function($join){
             $join->on('esd.mst_courses_id','c.mst_courses_id')
             ->on('es.term_id','c.term_id');
            })
        ->leftJoin('adm_tran_exam_schedule_venue as esv', 'esv.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
        ->leftJoin('adm_tran_venue as v', 'v.venue_id', '=', 'esv.venue_id')
        ->where('es.client_id', Auth::user()->client_id)
        ->groupBy('esd.examination_schedule_id')
        ->orderByDesc('esd.examination_schedule_details_id');
        
        if ($request->input('search.value')) {
          $result = $result->get();
        }

        if(permissionCheck(['exam_venue.assign_exam_venue','All Permission'])){
          $assign_exam_venue = true;
        } else{
          $assign_exam_venue = false;
        }

        return DataTables::of($result)
        ->addIndexColumn()
        ->addColumn('action', function($row) use($assign_exam_venue){
          $btn = '';
          if($assign_exam_venue){
            $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>

                      <div class="dropdown-menu dropdown-menu-end m-0">
                        <a href="'.route("exam_venue.assign_exam_venue_by_schedule",$row->examination_schedule_details_id).'" class="dropdown-item change-status" data-action=>'."Add Venue Name".'</a>
                                              

                      </div>
                    </div>';
          }
        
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
      if(!permissionCheck(['venue_list', 'All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }
      $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Exam').' '.__('adminstaticword.Venue');
      return view(view_admin.'.exam_venue.add_exam_venue_by_schedule', $this->data);
    }
  }
  
  public function assign_exam_venue_by_schedule(Request $request, $id)
  {

      if($request->ajax())
      {
        try
        {
          sleep(1);
          
          $result = VenueModel::where('adm_tran_venue.client_id', Auth::user()->client_id)
        ->select('adm_tran_venue.*')
        ->orderByDesc('adm_tran_venue.venue_id')
        ->get();

            return DataTables::of($result)
            ->addIndexColumn()
            ->make(true);

        }
        catch(Exception $e)
        {
          return null;
        }
      } 
      else
      {
        $this->data['schedule'] = ExamScheduleDetailsModel::join('adm_tran_examination_schedule as ates', 'ates.examination_schedule_id', '=', 'adm_tran_examination_schedule_details.examination_schedule_id')
        ->where('adm_tran_examination_schedule_details.examination_schedule_details_id',$id)
        ->select('ates.schedule_title')
        ->first();

        $this->data['paper'] = ExamScheduleDetailsModel::query()
        ->select('adm_tran_examination_schedule_details.*', 'c.title')
        ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','adm_tran_examination_schedule_details.examination_schedule_id')
        ->join('courses as c',function($join){
             $join->on('adm_tran_examination_schedule_details.mst_courses_id','c.mst_courses_id')
             ->on('es.term_id','c.term_id');
            })
        ->where('adm_tran_examination_schedule_details.examination_schedule_details_id', $id)
        ->get();

        //dd($this->data['paper']);

        $this->data['id'] = $id;
        $this->data['venue'] = VenueModel::where('client_id', Auth::user()->client_id);
        $this->data['title'] = __('adminstaticword.Assign').' '.__('adminstaticword.Venue');
        return view(view_admin.'.exam_venue.assign_exam_venue_by_schedule', $this->data);
      }
  }

  public function assign_exam_venue_update_by_schedule(Request $request,$id)
  {
    if($request->isMethod('post')) {
        $data = [
          'venue_id' => 'required',
        ];
        $validator = Validator::make($request->all(),$data, []);

        if($validator->fails()) {
           return back()->withErrors($validator)->withInput();
        }
        else
        {
          DB::beginTransaction();
          try {

           // $request = $request->all();

            $examination_schedule_details_id = $id;
            $venueIds = $request->input('venue_id');

            $examination_schedule_details = ExamScheduleDetailsModel::where('examination_schedule_details_id', $examination_schedule_details_id)->select('*')->first();

            $examination_schedule_all = ExamScheduleDetailsModel::where('examination_schedule_id', $examination_schedule_details->examination_schedule_id)->select('*')->get();
            
            if(isset($examination_schedule_all))
            {
              if($examination_schedule_all->isNotEmpty()) {
                  $detailsIds = $examination_schedule_all->pluck('examination_schedule_details_id')->toArray();
                  ExamScheduleVenueModel::whereIn('examination_schedule_details_id', $detailsIds)->whereIn('venue_id', $venueIds)->delete();
              }
              $flatData = [];
              foreach ($examination_schedule_all as $key =>  $examination_schedule_all_value) {
                foreach ($venueIds as $key1 => $venueId) {
                  $flatData[] = [
                      'examination_schedule_details_id' => $examination_schedule_all_value->examination_schedule_details_id,
                      'venue_id' => $venueId,
                      'created_by' => Auth::User()->id
                  ];
                }
              }
              if(count($flatData) > 0)
              {
                ExamScheduleVenueModel::insert($flatData);
              }
            }

            // foreach ($venueIds as $venueId) {
            //   $examScheduleVenue = new ExamScheduleVenueModel();

            //   $examScheduleVenue->examination_schedule_details_id = $examination_schedule_details_id;
            //   $examScheduleVenue->venue_id = $venueId;
            //   $examScheduleVenue->created_by = Auth::User()->id;

            //   $examScheduleVenue->save();
            //   $insertId = $examScheduleVenue->exam_schedule_venue_id;
            //   ActivityLog::create_activity_log('create', 'Exam Schedule Venue', $insertId);         
            // }

            
            
            DB::commit();

          //dd('123');

            Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Venue')]));
            Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>'Venue']));
            return redirect()->route('exam_venue.index');
           
                
        
          }
          catch(Exception $e) {
            DB::rollback(); 
            return back();
          }
        }
    }
  }
  

}
