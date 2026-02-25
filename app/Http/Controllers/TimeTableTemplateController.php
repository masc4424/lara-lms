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
use App\Models\MasterSetupTableCheck;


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
                        ->addColumn('slots', function($row) {
                            return $row->slots;
                        })
						->editColumn('status', function ($row) {
								if ($row->is_active == 'y') {
										return '<span class="badge bg-label-success">Active</span>';
								} else {
										return '<span class="badge bg-label-danger">Inactive</span>';
								}
						})
						->addColumn('action', function ($row) {
								
								
								return '
								<div class="d-flex align-items-center justify-content-center">
                                    <div class="dropdown">
                                            <button type="button" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical text-primary"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                    <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->routine_tamplate_header_id.'" data-action="'.route('time_table_template.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                                                    <div class="dropdown-divider"></div>
                                                    <form class="form-delete" id="form_delete_'.$row->routine_tamplate_header_id.'" data-title="'.$row->name.'" action="'.route("time_table_template.delete",$row->routine_tamplate_header_id).'" method="post">
                                                            '.csrf_field().'
                                                        <button type="submit" class="dropdown-item text-danger">Delete</button>
                                                    </form>
                                            </div>
                                    </div>
                                    <a href="'.route('time_table_template.edit', $row->routine_tamplate_header_id).'"><i class="ti ti-pencil me-2"></i></a>								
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
                'period_name.*' => 'required|string',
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
                    
                    if($duration <= 0) {
                        $validator->after(function ($validator) use ($index) {
                            $validator->errors()->add('duration.' . $index, 
                                'Duration must be greater than 0 for slot ' . ($index + 1));
                        });
                    }
                    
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
            
            ksort($timeSlots);
            
            foreach($timeSlots as $i => $slot1) {
                foreach($timeSlots as $j => $slot2) {
                    if($i < $j) { 
                        if($slot1['start'] < $slot2['end'] && $slot2['start'] < $slot1['end']) {
                            $validator->after(function ($validator) use ($i, $j) {
                                $validator->errors()->add('start_time.' . $i, 
                                    'Time slot ' . ($i + 1) . ' conflicts with time slot ' . ($j + 1) . '. Please adjust the timing.');
                            });
                        }
                    }
                }
            }

            $clientSettings = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->first();
            if($clientSettings && $clientSettings->routine_start_time && $clientSettings->routine_end_time) {
                foreach($timeSlots as $index => $slot) {
                    $allowedStartTime = strtotime($clientSettings->routine_start_time);
                    $allowedEndTime = strtotime($clientSettings->routine_end_time);
                    $routineStartTime = $slot['start']->timestamp;
                    $routineEndTime = $slot['end']->timestamp;
                    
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
                $errorMessages = [];
                foreach ($validator->errors()->toArray() as $field => $errors) {
                    if (str_contains($field, '.')) {
                        $parts = explode('.', $field);
                        if (is_numeric($parts[1])) {
                            $rowNum = intval($parts[1]) + 1;
                            foreach ($errors as $error) {
                                $errorMessages[] = "Row {$rowNum}: {$error}";
                            }
                        } else {
                            foreach ($errors as $error) {
                                $errorMessages[] = $error;
                            }
                        }
                    } else {
                        foreach ($errors as $error) {
                            $errorMessages[] = $error;
                        }
                    }
                }
                
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Please fix the following errors:',
                        'errors' => $validator->errors(),
                        'error_messages' => $errorMessages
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

    public function edit($id)
    {
        $this->data['weekdays'] = ['mon','tue','wed','thu','fri','sat','sun'];
        
        $template = RoutineTemplateHeaderModel::where('client_id', Auth::User()->client_id)
            ->where('routine_tamplate_header_id', $id)
            ->firstOrFail();
        
        $slots = RoutineTemplateDetailsModel::where('routine_tamplate_header_id', $id)
            ->where('client_id', Auth::User()->client_id)
            ->where('is_active', 'y')
            ->orderBy('start_time', 'asc')
            ->get();
        
        $this->data['template'] = $template;
        $this->data['slots'] = $slots;
        
        return view(theme_admin.'.time_table_template.edit', $this->data);
    }

    public function update(Request $request, $id)
    {
        $this->data['weekdays'] = ['mon','tue','wed','thu','fri','sat','sun'];
        
        $template = RoutineTemplateHeaderModel::where('client_id', Auth::User()->client_id)
            ->where('routine_tamplate_header_id', $id)
            ->firstOrFail();
        
        if($request->isMethod('post')){
            $data = [
                'name' => 'required',
                'period_name' => 'required|array|min:1',
                'period_name.*' => 'required|string',
                'start_time' => 'required|array|min:1',
                'start_time.*' => 'required',
                'duration' => 'required|array|min:1',
                'duration.*' => 'required',
            ];
            
            $existingSlotIds = RoutineTemplateDetailsModel::where('routine_tamplate_header_id', $id)
                ->pluck('routine_tamplate_details_id')->toArray();
                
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
                    
                    if($duration <= 0) {
                        $validator->after(function ($validator) use ($index) {
                            $validator->errors()->add('duration.' . $index, 
                                'Duration must be greater than 0 for slot ' . ($index + 1));
                        });
                    }
                    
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
            
            ksort($timeSlots);
            
            foreach($timeSlots as $i => $slot1) {
                foreach($timeSlots as $j => $slot2) {
                    if($i < $j) { 
                        if($slot1['start'] < $slot2['end'] && $slot2['start'] < $slot1['end']) {
                            $validator->after(function ($validator) use ($i, $j) {
                                $validator->errors()->add('start_time.' . $i, 
                                    'Time slot ' . ($i + 1) . ' conflicts with time slot ' . ($j + 1) . '. Please adjust the timing.');
                            });
                        }
                    }
                }
            }

            $clientSettings = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->first();
            if($clientSettings && $clientSettings->routine_start_time && $clientSettings->routine_end_time) {
                foreach($timeSlots as $index => $slot) {
                    $allowedStartTime = strtotime($clientSettings->routine_start_time);
                    $allowedEndTime = strtotime($clientSettings->routine_end_time);
                    $routineStartTime = $slot['start']->timestamp;
                    $routineEndTime = $slot['end']->timestamp;
                    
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
                $errorMessages = [];
                foreach ($validator->errors()->toArray() as $field => $errors) {
                    if (str_contains($field, '.')) {
                        $parts = explode('.', $field);
                        if (is_numeric($parts[1])) {
                            $rowNum = intval($parts[1]) + 1;
                            foreach ($errors as $error) {
                                $errorMessages[] = "Row {$rowNum}: {$error}";
                            }
                        } else {
                            foreach ($errors as $error) {
                                $errorMessages[] = $error;
                            }
                        }
                    } else {
                        foreach ($errors as $error) {
                            $errorMessages[] = $error;
                        }
                    }
                }
                
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Please fix the following errors:',
                        'errors' => $validator->errors(),
                        'error_messages' => $errorMessages
                    ], 422);
                }
                
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            DB::beginTransaction();
            try {
                $updateData = [
                    'name' => $request->name, 
                    'sun' => $request->input('sun') == 'y' ? 'y' : 'n',
                    'mon' => $request->input('mon') == 'y' ? 'y' : 'n',
                    'tue' => $request->input('tue') == 'y' ? 'y' : 'n',
                    'wed' => $request->input('wed') == 'y' ? 'y' : 'n',
                    'thu' => $request->input('thu') == 'y' ? 'y' : 'n',
                    'fri' => $request->input('fri') == 'y' ? 'y' : 'n',
                    'sat' => $request->input('sat') == 'y' ? 'y' : 'n',
                    'updated_by' => Auth::User()->id,
                    'updated_at' => now(),
                ];

                $templateUpdated = RoutineTemplateHeaderModel::where('routine_tamplate_header_id', $id)
                    ->where('client_id', Auth::User()->client_id)
                    ->update($updateData);

                if ($templateUpdated) {
                    $slotIds = $request->input('slot_id', []);
                    $periodNames = $request->input('period_name', []);
                    $startTimes = $request->input('start_time', []);
                    $durations = $request->input('duration', []);
                    
                    RoutineTemplateDetailsModel::where('routine_tamplate_header_id', $id)
                        ->where('client_id', Auth::User()->client_id)
                        ->update([
                            'is_active' => 'n',
                            'updated_by' => Auth::User()->id,
                            'updated_at' => now()
                        ]);
                    
                    $updatedSlots = [];
                    $newSlots = [];
                    
                    foreach ($periodNames as $index => $periodName) {
                        if (!isset($startTimes[$index]) || !isset($durations[$index])) {
                            continue;
                        }

                        $startTimestamp = strtotime($startTimes[$index]);
                        $duration = intval($durations[$index]);

                        $startTimeFormatted = date("H:i:s", strtotime('+1 seconds', $startTimestamp));
                        $endTime = date("H:i:s", strtotime('+' . $duration . ' minutes -1 seconds', $startTimestamp));
                        
                        $slotData = [
                            'routine_tamplate_header_id' => $id,
                            'period_name' => $periodName,
                            'start_time' => $startTimeFormatted,
                            'duration' => $duration,
                            'end_time' => $endTime,
                            'client_id' => Auth::User()->client_id,
                            'is_active' => 'y',
                            'updated_by' => Auth::User()->id,
                            'updated_at' => now(),
                        ];
                        
                        if (isset($slotIds[$index]) && in_array($slotIds[$index], $existingSlotIds)) {
                            $slotData['created_by'] = null; 
                            RoutineTemplateDetailsModel::where('routine_tamplate_details_id', $slotIds[$index])
                                ->where('routine_tamplate_header_id', $id)
                                ->update($slotData);
                            $updatedSlots[] = $slotIds[$index];
                        } else {
                            $slotData['created_by'] = Auth::User()->id;
                            $slotData['created_at'] = now();
                            RoutineTemplateDetailsModel::insert($slotData);
                        }
                    }
                    
                    if (!empty($updatedSlots)) {
                        RoutineTemplateDetailsModel::where('routine_tamplate_header_id', $id)
                            ->where('client_id', Auth::User()->client_id)
                            ->whereNotIn('routine_tamplate_details_id', $updatedSlots)
                            ->delete();
                    }
                    
                    DB::commit();
                    
                    ActivityLog::create_activity_log('update', 'Routine Template Header', $id);
                    ActivityLog::create_activity_log('update', 'Routine Template Details', '-100');
                    
                    if ($request->ajax()) {
                        return response()->json([
                            'success' => true,
                            'message' => 'Timetable template updated successfully!',
                            'redirect' => route('time_table_template.index')
                        ]);
                    }
                    
                    return redirect()->route('time_table_template.index')
                        ->with('success', 'Timetable template updated successfully!');
                        
                } else {
                    if($request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'message' => trans('flash.NotUpdatedSuccessfully')
                        ], 422);
                    }
                    Session::flash('error', trans('flash.NotUpdatedSuccessfully'));
                    DB::rollBack();
                    return back()
                        ->withInput();
                }
                
            } catch (\Exception $e) {
                DB::rollBack();                    
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Error updating timetable template: ' . $e->getMessage()
                    ], 500);
                }
                
                return redirect()->back()
                    ->with('error', 'Error updating timetable template: ' . $e->getMessage())
                    ->withInput();
            }
        }
        
        return redirect()->route('time_table_template.edit', $id);
    }

    public function change_status(Request $request)
    {
        // if(!permissionCheck(['terms_update','All Permission'])) {
        //   return response()->json(['error' => trans('flash.NoPermission')]);
        // }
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
                    $data = RoutineTemplateHeaderModel::findOrFail($request->id);
                    $data->is_active = $request->status;
                    $data->save();
                    ActivityLog::create_activity_log('change status', 'Terms', $request->id);
                    DB::commit();
                                    $status_change = ['module'=>__('adminstaticword.TimeTable'),'title'=>$data->name];
                    return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
                }   
                catch(Exception $e) {   
                    DB::rollback(); 
                    return back();
                }
            }
        }
    }

    public function delete(Request $request, $id)
    {
        if ($request->ajax()) {

            DB::beginTransaction();
            try {

                $data = RoutineTemplateHeaderModel::findOrFail($id);
                $old_data = $data;

                /**
                 * 🔹 Foreign key check before delete
                 */
                $tableName = 'adm_tran_routine_template_header'; // adjust if table name differs
                $primaryKeyValue = $id;

                $possibleForeignKeys = [
                    'routine_tamplate_header_id',
                    'routine_template_header_id'
                ];

                $foreignKeyReferences = MasterSetupTableCheck::checkForeignKeysWithDescribe(
                    $possibleForeignKeys,
                    $primaryKeyValue,
                    $tableName
                );

                if (!empty($foreignKeyReferences)) {
                    DB::rollback();

                    return \Response::json([
                        'status' => 'false',
                        'error'  => 'This TimeTable Template cannot be deleted because it is already being used elsewhere in the system. Please remove or update its usage first.',
                        'foreign_key_references' => $foreignKeyReferences
                    ]);
                }

                /**
                 * 🔹 Delete child + parent
                 */
                $det_data = RoutineTemplateDetailsModel::where(
                    'routine_tamplate_header_id',
                    $id
                );

                $det_data->delete();
                $data->delete();

                ActivityLog::create_activity_log(
                    'delete',
                    'TimeTable Template',
                    $id
                );

                DB::commit();

                return \Response::json([
                    'status' => 'true',
                    'success' => trans('flash.Deleted', ['module' => 'TimeTable Template']),
                    'success_details' => trans(
                        'flash.DeletedSuccessfully',
                        ['title' => $old_data->name]
                    )
                ]);
            }
            catch (Exception $e) {
                DB::rollback();
                return back();
            }
        }
    }

        
	public function slotCreate(Request $request)
	{
		$this->data['index'] = $request->index;
		return response()->json([
			'html' => view(theme_admin.'.time_table_template.slot_create', $this->data)->render()
		]);
	}
}