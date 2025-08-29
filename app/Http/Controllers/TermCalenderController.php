<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use App\Terms;
use App\AcademicGroupModel;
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
class TermCalenderController extends Controller
{
	public function index(Request $request)
{
    if($request->ajax()) {
        try {
            sleep(1);

            $termCalendar = DB::table('adm_tran_term_calender as ttc')
                ->leftJoin('adm_mst_category_calender_activity as ca', 'ca.category_calender_activity_id', '=', 'ttc.category_calender_activity_id')
                ->leftJoin('adm_tran_term_calender_program as tcp', 'tcp.term_calender_id', '=', 'ttc.term_calender_id')
                ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'tcp.university_program_id')
                ->where('ttc.client_id', '=', Auth::User()->client_id)
                ->where('ttc.is_active', '=', 'y')
                ->select([
                    'ttc.term_calender_id',
                    'ttc.term_id',
                    'ca.name as activity_name',
                    'ttc.start_time',
                    'ttc.end_time',
                    DB::raw('GROUP_CONCAT(DISTINCT up.name SEPARATOR ", ") as programs')
                ])
                ->groupBy(['ttc.term_calender_id', 'ttc.term_id', 'ca.name', 'ttc.start_time', 'ttc.end_time'])
                ->orderBy('ttc.start_time', 'desc');

            if($request->term_id){
                $termCalendar->where('ttc.term_id', $request->term_id);
            }

            if($request->university_program_id){
                $termCalendar->where('tcp.university_program_id', $request->university_program_id);
            }

            if($request->program_id){
                $termCalendar->where('ttc.program_id', $request->program_id);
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
                ->rawColumns(['activity'])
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
    $this->data['terms'] = Terms::getClientTerms();

    $this->data['categories'] = DB::table('adm_mst_category_calender_activity')
          ->where('client_id', auth()->user()->client_id)
          ->where('is_active', 'y')
          ->get();
    $this->data['programs'] = ProgramModel::getActiveTermProgram();
    // $this->data['programs'] = ProgramModel::where('client_id',Auth::User()->client_id)->where('is_active','y')->get(['program_id','name']);
    if ($request->ajax()) {
        try {
            sleep(1); // Following your sample format
            
            $query = DB::table('adm_mst_university_program')
                       ->where('client_id', auth()->user()->client_id)
                       ->where('is_active', 'y');

            if ($request->has('term_id') && !empty($request->term_id)) {
                // $query = $query->where('term_id', $request->term_id);
            }

            if ($request->has('category_calender_activity_id') && !empty($request->category_calender_activity_id)) {
                // $query = $query->where('category_id', $request->category_calender_activity_id);
            }

            if ($request->has('program_id') && !empty($request->program_id)) {
                // $query = $query->where('program_id', $request->program_id);
            }

            if ($request->has('search') && !empty($request->search['value'])) {
                $searchValue = $request->search['value'];
                $query = $query->where(function($q) use ($searchValue) {
                    $q->where('name', 'like', '%' . $searchValue . '%')
                      ->orWhere('code', 'like', '%' . $searchValue . '%')
                      ->orWhere('duration', 'like', '%' . $searchValue . '%')
                      ->orWhere('description', 'like', '%' . $searchValue . '%');
                });
            }

            $query = $query->select([
                'university_program_id',
                'name',
                
            ]);

            $programs = $query->get();

            return DataTables::of($programs)
                ->addIndexColumn()
                ->addColumn('checkbox', function($row) {
                    return '<input type="checkbox" name="selected_programs[]" value="' . $row->university_program_id . '" class="form-check-input program-checkbox dt-checkboxes">';
                })
                
                ->rawColumns(['checkbox'])
                ->make(true);

        } catch(Exception $e) {
            return response()->json(['error' => 'Failed to load data'], 500);
        }

    }
    return view(theme_admin.'.term_calender.create',$this->data);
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
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $userId = Auth::id();
            $clientId = Auth::user()->client_id;

            foreach ($request->program_ids as $programId) {


                $termCalenderId = DB::table('adm_tran_term_calender')->insertGetId([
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
                $ins_calender_program = 0;

                // 2. Insert into adm_tran_term_calender_program
                foreach ($request->university_programs as $uniProgId) {

                    $has_data_exit =  DB::table('adm_tran_term_calender_program')
                        ->join('adm_tran_term_calender as tc','tc.term_calender_id','adm_tran_term_calender_program.term_calender_id')
                        ->where('tc.term_id',$request->term_id)
                        ->where('tc.program_id',$programId)
                        ->where('tc.category_calender_activity_id',$request->category_calender_activity_id)
                        ->where('adm_tran_term_calender_program.university_program_id',$uniProgId)
                        ->where('adm_tran_term_calender.is_active','y');

                    if($has_data_exit->count() > 0)
                    {
                        $calender_program = DB::table('adm_tran_term_calender_program')->insertGetId([
                        'term_calender_id' => $termCalenderId,
                        'university_program_id' => $uniProgId,
                        'client_id' => $clientId,
                        'is_active' => 'y',
                        'created_by' => $userId,
                        'created_at' => now()
                        ]);  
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





}
