<?php

namespace App\Http\Controllers;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use DataTables;
use App\Setting;
use App\RoutineTemplateHeaderModel;
use App\RoutineTemplateDetailsModel;
use App\ClientSettingsValueModel;
use Carbon\Carbon;

use App\common\Utils;
use App\Models\ActivityLog;


class TimeTableTemplateController extends Controller
{
  
	public function index(Request $request)
	{
			if ($request->ajax()) {
					$data = RoutineTemplateHeaderModel::select(
									'adm_tran_routine_tamplate_header.*',
									DB::raw('COUNT(rtd.routine_tamplate_details_id) as slots')
							)
							->leftJoin('adm_tran_routine_tamplate_details as rtd', function($join) {
									$join->on('rtd.routine_tamplate_header_id', '=', 'adm_tran_routine_tamplate_header.routine_tamplate_header_id');
							})
							->where('adm_tran_routine_tamplate_header.client_id', Auth::user()->client_id)
							->groupBy('adm_tran_routine_tamplate_header.routine_tamplate_header_id');
					
					return DataTables::of($data)
							->addColumn('working_days', function($row) {
									$workingDays = 0;
									$days = ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'];
									
									foreach ($days as $day) {
											if ($row->$day == 'y') {
													$workingDays++;
											}
									}
									return $workingDays;
							})
							->editColumn('status', function ($row) {
									if ($row->is_active == 'y') {
											return '<span class="badge bg-label-success">Active</span>';
									} else {
											return '<span class="badge bg-label-danger">Inactive</span>';
									}
							})
							->addColumn('action', function ($row) {
									$statusAction = $row->is_active == 1 
											? '<a class="dropdown-item text-danger change-status" href="javascript:void(0);" data-id="' . $row->routine_tamplate_header_id . '" data-status="0">
													<i class="ti ti-toggle-left me-2"></i>
													<span>Deactivate</span>
											</a>'
											: '<a class="dropdown-item text-success change-status" href="javascript:void(0);" data-id="' . $row->routine_tamplate_header_id . '" data-status="1">
													<i class="ti ti-toggle-right me-2"></i>
													<span>Activate</span>
											</a>';
									
									return '
									<div class="d-flex align-items-center justify-content-center">
											<div class="dropdown">
													<button type="button" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
															<i class="ti ti-dots-vertical text-primary"></i>
													</button>
													<div class="dropdown-menu dropdown-menu-end">
															<a class="dropdown-item edit-record" href="" data-id="' . $row->routine_tamplate_header_id . '">
																	<i class="ti ti-pencil me-2"></i>
																	<span>Edit</span>
															</a>
															' . $statusAction . '
															<div class="dropdown-divider"></div>
															<a class="dropdown-item text-danger delete-record" href="javascript:void(0);" data-id="' . $row->routine_tamplate_header_id . '">
																	<i class="ti ti-trash me-2"></i>
																	<span>Delete</span>
															</a>
													</div>
											</div>
											<a href="" class="btn btn-sm" data-bs-toggle="tooltip" title="Edit">
													<i class="ti ti-pencil text-primary"></i>
											</a>
									</div>
									';
							})
							->rawColumns(['status', 'action'])
							->make(true);
			}

			$this->data['count'] = RoutineTemplateHeaderModel::select(
									'adm_tran_routine_tamplate_header.*',
									DB::raw('COUNT(rtd.routine_tamplate_details_id) as slots')
							)
							->leftJoin('adm_tran_routine_tamplate_details as rtd', function($join) {
									$join->on('rtd.routine_tamplate_header_id', '=', 'adm_tran_routine_tamplate_header.routine_tamplate_header_id');
							})
							->where('adm_tran_routine_tamplate_header.client_id', Auth::user()->client_id)
							->groupBy('adm_tran_routine_tamplate_header.routine_tamplate_header_id')->count();

			return view(theme_admin . '.time_table_template.index', $this->data);
	}

	public function create(Request $request)
	{
    $this->data['weekdays'] = ['mon','tue','wed','thu','fri','sat','sun'];
    if($request->isMethod('post')){
        $data = [
            'name'=>'required',
            'period_name' => 'required|array|min:1',
            'period_name.*' => 'required|string|max:100',
            'start_time' => 'required|array|min:1',
            'start_time.*' => 'required',
            'duration' => 'required|array|min:1',
            'duration.*' => 'required',
        ];
        $validator = Validator::make($request->all(), $data, []);

        $periodNames = $request->input('period_name', []);
        if (count($periodNames) !== count(array_unique($periodNames))) {
            $duplicates = array_diff_assoc($periodNames, array_unique($periodNames));
            foreach ($duplicates as $index => $duplicate) {
                $validator->after(function ($validator) use ($index, $duplicate) {
                    $validator->errors()->add('period_name.' . $index, 
                            'Slot name "' . $duplicate . '" already exists in this template. Please use unique names for each slot.');
                });
            }
        }
        
        $startTimes = $request->input('start_time', []);
        $durations = $request->input('duration', []);

        $timeSlots = [];
        foreach($startTimes as $index => $startTime) {
            if(isset($durations[$index])) {
                $startCarbon = Carbon::parse($startTime);
                $duration = intval($durations[$index]); 
                $endCarbon = $startCarbon->copy()->addMinutes($duration);
                
                if($endCarbon->day != $startCarbon->day) {
                    $validator->after(function ($validator) use ($index) {
                        $validator->errors()->add('duration.' . $index, 
                            'Routine cannot end on the next day. Please adjust the time or duration for slot ' . ($index + 1));
                    });
                }
                
                $timeSlots[$index] = [
                    'start' => $startCarbon,
                    'end' => $endCarbon,
                    'duration' => $duration
                ];
            }
        }
        
        foreach($timeSlots as $i => $slot1) {
            foreach($timeSlots as $j => $slot2) {
                if($i < $j) { 
                    if($slot1['start'] < $slot2['end'] && $slot2['start'] < $slot1['end']) {
                        $validator->after(function ($validator) use ($i, $j) {
                            $validator->errors()->add('start_time.' . $i, 
                                'Time slot ' . ($i + 1) . ' conflicts with time slot ' . ($j + 1) . '. Please adjust the timing.');
                            $validator->errors()->add('start_time.' . $j, 
                                'Time slot ' . ($j + 1) . ' conflicts with time slot ' . ($i + 1) . '. Please adjust the timing.');
                        });
                    }
                }
            }
        }

        $clientSettings = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->first();
        if($clientSettings && $clientSettings->routine_start_time && $clientSettings->routine_end_time) {
            foreach($startTimes as $index => $startTime) {
                if(!isset($durations[$index])) {
                    continue;
                }
                
                $routineStartTime = strtotime($startTime);
                $duration = intval($durations[$index]); 
                $routineEndTime = strtotime('+' . $duration . ' minutes', $routineStartTime);
                $allowedStartTime = strtotime($clientSettings->routine_start_time);
                $allowedEndTime = strtotime($clientSettings->routine_end_time);
                
                if($routineStartTime < $allowedStartTime) {
                    $validator->after(function ($validator) use ($index, $allowedStartTime) {
                        $validator->errors()->add('start_time.' . $index, 
                        'Start time must be after ' . date('h:i A', $allowedStartTime) . 
                        ' for slot ' . ($index + 1));
                    });
                }
                
                if ($routineEndTime > $allowedEndTime) {
                    $validator->after(function ($validator) use ($index, $allowedEndTime) {
                        $validator->errors()->add('duration.' . $index, 
                        'End time exceeds the allowed limit of ' . date('h:i A', $allowedEndTime) . 
                        ' for slot ' . ($index + 1) . '. Please reduce the duration.');
                    });
                }
            }
        }

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction(); 
        try {
            $saveData = [
                'name' => $request->name, 
                'sun' => $request->input('sun') == 'y' ? 'y' : 'n',
                'mon' => $request->input('mon') == 'y' ? 'y' : 'n',
                'tue' => $request->input('tue') == 'y' ? 'y' : 'n',
                'wed' => $request->input('wed') == 'y' ? 'y' : 'n',
                'thu' => $request->input('thu') == 'y' ? 'y' : 'n',
                'fri' => $request->input('fri') == 'y' ? 'y' : 'n',
                'sat' => $request->input('sat') == 'y' ? 'y' : 'n',
                'client_id' => Auth::User()->client_id,
                'created_by' => Auth::User()->id,
            ];

            $routineTemplateInsertId = RoutineTemplateHeaderModel::insertGetId($saveData);

            if ($routineTemplateInsertId) {
                $routineTemplateDetailsData = [];
                $periodNames = $request->input('period_name', []);
                $startTimes = $request->input('start_time', []);
                $durations = $request->input('duration', []);

                foreach ($periodNames as $index => $periodName) {
                    if (!isset($startTimes[$index]) || !isset($durations[$index])) {
                        continue;
                    }

                    $startTimestamp = strtotime($startTimes[$index]);
                    $duration = intval($durations[$index]);

                    $startTimeFormatted = date("H:i:s", strtotime('+1 seconds', $startTimestamp));

                    $endTime = date("H:i:s", strtotime('+' . $duration . ' minutes -1 seconds', $startTimestamp));

                    $routineTemplateDetailsData[] = [
                        'routine_tamplate_header_id' => $routineTemplateInsertId,
                        'period_name' => $periodName,
                        'start_time' => $startTimeFormatted,
                        'duration' => $duration,
                        'end_time' => $endTime,
                        'client_id' => Auth::User()->client_id,
                        'is_active' => 'y',
                        'created_by' => Auth::User()->id,
                    ];
                }

                if (!empty($routineTemplateDetailsData)) {
                    RoutineTemplateDetailsModel::insert($routineTemplateDetailsData);
                    
                    ActivityLog::create_activity_log('create', 'Routine Template Details', '-100');
                }

                DB::commit();
                
                ActivityLog::create_activity_log('create', 'Routine Template Header', $routineTemplateInsertId);
                
                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Timetable template created successfully!',
                        'redirect' => route('time_table_template.index')
                    ]);
                }
                
                return redirect()->route('time_table_template.index')
                    ->with('success', 'Timetable template created successfully!');
                    
            } else {
                if($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => trans('flash.NotCreatedSuccessfully')
                    ], 422);
                }
                Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
                DB::rollBack();
                return back()
                    ->withInput();
            }
            
        } catch (\Exception $e) {
            DB::rollBack();                    
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error creating timetable template: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Error creating timetable template: ' . $e->getMessage())
                ->withInput();
        }
    }
    return view(theme_admin.'.time_table_template.create',$this->data);
	}
        
	public function slotCreate(Request $request)
	{
		$this->data['index'] = $request->index;
		return response()->json([
			'html' => view(theme_admin.'.time_table_template.slot_create', $this->data)->render()
		]);
	}
}