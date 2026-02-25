<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use App\Terms;
use App\AcademicStructModel;

use DataTables;
use DB;
use Auth;
use Validator;
use App\common\Utils;

use App\SectionModel;
use App\SemesterTypeModel;
use Session;
use App\UniversityProgramModel;
use App\ProgramModel;
use App\CommonModel;
use App\Models\ActivityLog;
use App\Models\TermCalendar;
use App\Models\TermCalenderProgram;
use App\Models\CategoryCalenderActivity;

class TermCalenderController extends Controller
{
	public function index(Request $request)
{
    if(!permissionCheck(['term_calendar','All Permission']))
    {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    if($request->ajax()) {
        try {
            sleep(1);

            $termCalendar = TermCalendar::query()
                ->leftJoin('adm_mst_category_calender_activity as ca', 'ca.category_calender_activity_id', '=', 'adm_tran_term_calender.category_calender_activity_id')
                ->leftJoin('adm_tran_term_calender_program as tcp', 'tcp.term_calender_id', '=', 'adm_tran_term_calender.term_calender_id')
                ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'tcp.university_program_id')
                ->join('adm_trn_term as t', 't.term_id', 'adm_tran_term_calender.term_id')
                ->join('adm_mst_program as p', 'p.program_id', 'adm_tran_term_calender.program_id')
                ->where('adm_tran_term_calender.client_id', Auth::user()->client_id)
                ->where('adm_tran_term_calender.is_active', 'y')
                ->select([
                    'adm_tran_term_calender.term_calender_id',
                    'adm_tran_term_calender.term_id',
                    'ca.name as activity_name',
                    'adm_tran_term_calender.start_time',
                    'adm_tran_term_calender.end_time',
                    't.term_name as term',
                    'p.name as program',
                    \DB::raw('GROUP_CONCAT(DISTINCT up.name SEPARATOR ", ") as programs')
                ])
                ->groupBy('adm_tran_term_calender.term_calender_id')
                ->orderBy('adm_tran_term_calender.start_time', 'desc');


            if($request->term_id){
                $termCalendar->where('adm_tran_term_calender.term_id', $request->term_id);
            }

            

            if($request->university_program_id){
                $termCalendar->where('tcp.university_program_id', $request->university_program_id);
            }

            if($request->program_id){
                $termCalendar->where('adm_tran_term_calender.program_id', $request->program_id);
            }


            if($request->activity_name) {
                $termCalendar->where('ca.name', 'like', '%'.$request->activity_name.'%');
            }

            if($request->input('search.value')){
                $search = $request->input('search.value');
                $termCalendar->where(function($q) use ($search){
                    $q->where('ca.name', 'like', "%{$search}%")
                      ->orWhere('up.name', 'like', "%{$search}%");
                });
            }

            if(permissionCheck(['term_calendar_delete','All Permission'])){
                $term_calendar_delete = true;
            } else{
                $term_calendar_delete = false;
            }

            return DataTables::of($termCalendar)
                ->addIndexColumn()
                ->addColumn('activity', function($row){
                    $activity = $row->activity_name;
                    if(!empty($row->programs)) {
                        $activity .= ' (' . $row->programs . ')';
                    }
                    return $activity;
                })
                ->addColumn('start_date', function($row){
                    return $row->start_time ? date('d-m-Y H:i', strtotime($row->start_time)) : '-';
                })
                ->addColumn('end_date', function($row){
                    return $row->end_time ? date('d-m-Y H:i', strtotime($row->end_time)) : '-';
                })
                ->addColumn('action', function($row) use($term_calendar_delete){
                    $btn = '';
                        $btn = '<div class="d-inline-block">
                                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                                            <div class="dropdown-menu dropdown-menu-end m-0">';
                                            
               
                        if($term_calendar_delete){

                        $btn .= '
                                    <form class="form-delete" id="form_delete_'.$row->term_calender_id.'" 
                                        data-title="'.$row->activity_name.'" 
                                        action="'.route("term-calender.deleteTermCalendar",$row->term_calender_id).'" 
                                        method="post">
                                        '.csrf_field().'
                                        <button type="submit" class="dropdown-item text-danger">Delete</button>
                                    </form>';
                        }
                    
                    $btn .= '</div>
                                </div>';
                    
                    
                    return $btn;
                })
                ->rawColumns(['activity','action'])
                ->make(true);

        } catch(Exception $e) {
            return null;
        }
    } else {
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)
            ->where('is_active','y')
            ->orderBy('ordering_key','DESC')
            ->count() 
            ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id 
            : -1;

        $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getClientTerms();

        return view(theme_admin.'.term_calender.index', $this->data);
    }      
}


public function create(Request $request)
{
    if(!permissionCheck(['term_calendar_create','All Permission']))
    {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $this->data['terms'] = Terms::getClientTerms();

    $this->data['categories'] = CategoryCalenderActivity::where('client_id', auth()->user()->client_id)
        ->where('is_active', 'y')
        ->get();

    $this->data['programs'] = ProgramModel::getActiveTermProgram();

    if ($request->ajax() && $request->has('validate_form')) {
        // Validate form data when Next is clicked
        $validator = Validator::make($request->all(), [
            'term_id' => 'required|integer',
            'category_calender_activity_id' => 'required|integer',
            'program_ids' => 'required|array|min:1',
            'program_ids.*' => 'integer',
            'start_on' => 'required|date',
            'end_at' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $termId     = $request->term_id;
            $categoryId = $request->category_calender_activity_id;
            $programIds = $request->program_ids;

            $query = UniversityProgramModel::from('adm_mst_university_program as up')
                ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', '=', 'up.university_program_id')
                ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
                ->leftJoin('adm_tran_term_calender_program as cp', 'cp.university_program_id', '=', 'up.university_program_id')
                ->leftJoin('adm_tran_term_calender as tc', function ($join) use ($termId, $categoryId) {
                    $join->on('tc.term_calender_id', '=', 'cp.term_calender_id')
                         ->on('tc.program_id', '=', 'upcs.program_id');
                    if (!empty($termId)) {
                        $join->where('tc.term_id', '=', $termId);
                    }
                    if (!empty($categoryId)) {
                        $join->where('tc.category_calender_activity_id', '=', $categoryId);
                    }
                });

            if (!empty($programIds)) {
                $query->whereIn('upcs.program_id', $programIds);
            }

            $programs = $query->whereNull('tc.term_calender_id')
                ->groupBy('up.university_program_id')
                ->select(
                    'up.university_program_id',
                    DB::raw("CONCAT(up.name, ' (', up.code, ')') AS name")
                )
                ->get();

            return DataTables::of($programs)
                ->addIndexColumn()
                ->addColumn('checkbox', function($row) {
                    return '<input type="checkbox" name="selected_programs[]" value="' 
                         . $row->university_program_id . 
                         '" class="form-check-input program-checkbox dt-checkboxes">';
                })
                ->rawColumns(['checkbox'])
                ->make(true);

        } catch(\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Failed to load data'
            ], 500);
        }
    }

    return view(theme_admin.'.term_calender.create', $this->data);
}


public function store(Request $request)
{
    if ($request->isMethod('post')) {

        $validator = Validator::make($request->all(), [
            'term_id' => 'required|integer',
            'category_calender_activity_id' => 'required|integer',
            'program_ids' => 'required|array|min:1',
            'program_ids.*' => 'integer',
            'university_programs' => 'required|array|min:1',
            'university_programs.*' => 'integer',
            'start_on' => 'nullable|date',
            'end_at' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
                'message' => 'Validation failed'
            ], 422);
        }

        DB::beginTransaction();
        try {
            $userId   = Auth::id();
            $clientId = Auth::user()->client_id;

            $ins_calender_program = 0;

            foreach ($request->program_ids as $programId) {

                $termCalender = TermCalendar::create([
                    'term_id' => $request->term_id,
                    'program_id' => $programId,
                    'category_calender_activity_id' => $request->category_calender_activity_id,
                    'start_time' => !empty($request->start_on) ? date('Y-m-d H:i:s', strtotime($request->start_on)) : null,
                    'end_time'   => !empty($request->end_at) ? date('Y-m-d H:i:s', strtotime($request->end_at)) : null,
                    'client_id' => $clientId,
                    'is_active' => 'y',
                    'created_by' => $userId,
                    'created_at' => now()
                ]);
                $termCalenderId = $termCalender->term_calender_id;
                

                foreach ($request->university_programs as $uniProgId) {
                    $has_data_exit = TermCalenderProgram::join('adm_tran_term_calender as tc','tc.term_calender_id','adm_tran_term_calender_program.term_calender_id')
                        ->where('tc.term_id',$request->term_id)
                        ->where('tc.program_id',$programId)
                        ->where('tc.category_calender_activity_id',$request->category_calender_activity_id)
                        ->where('adm_tran_term_calender_program.university_program_id',$uniProgId)
                        ->where('tc.is_active','y');

                    if($has_data_exit->count() == 0) {
                        TermCalenderProgram::create([
                            'term_calender_id' => $termCalenderId,
                            'university_program_id' => $uniProgId,
                            'client_id' => $clientId,
                            'is_active' => 'y',
                            'created_by' => $userId,
                            'created_at' => now()
                        ]);
                        $ins_calender_program++;

                    }
                }
            }

            if($ins_calender_program)
            {


                DB::commit();

                session()->flash('success', 'Term Calender saved successfully!');
            }
            else
            {
               session()->flash('error', 'Term Calender data has existing!'); 
            }

            return response()->json([
                'success' => true,
                'redirect_url' => route('term-calender.index')
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors(['error' => 'Transaction failed: '.$e->getMessage()])
                ->withInput();
        }
    }

    return redirect()->back()->withErrors(['error' => 'Invalid request method']);
}

public function deleteTermCalendar(Request $request, $id)
{
    if($request->ajax()) {
        DB::beginTransaction();
        try {
           TermCalenderProgram::where('term_calender_id', $id)
                ->delete();

            TermCalendar::where('term_calender_id', $id)
                ->delete();

            ActivityLog::create_activity_log('delete', 'TermCalendar', $id);

            DB::commit();
            return response()->json([
                'status' => true,
                'success' => trans('flash.Deleted', ['module' => __('adminstaticword.Term') . ' ' . __('adminstaticword.calender')]),
                'success_details' => trans('flash.DeletedSuccessfully', ['title' =>  __('adminstaticword.Term') . ' ' . __('adminstaticword.calender')])
            ]);
        } catch (\Exception $e) {
            dd($e);
            DB::rollback();
            return response()->json(['status' => false, 'error' => $e->getMessage()], 500);
        }
    }
}



}
