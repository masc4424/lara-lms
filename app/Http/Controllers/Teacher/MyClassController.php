<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Auth;
use DB;
use Validator;
use Image;
use DataTables;
use Illuminate\Http\Request;
use App\RoutineModel;
use App\RoutineHeaderModel;
use Carbon\Carbon;
use App\Course;
use App\OmpTransactionModel;
use App\OmpAttendanceModel;
use App\UniversityProgramModel;
use App\ProgramModel;
use App\User;

use App\Helpers\ImageHelper;
use App\OMPRoutineModel;
use App\Terms;


class MyClassController extends Controller
{
  public function schedule_index(Request $request)
  {
    $this->data['segment'] = request()->segment(2);

   //dd(13123123);

    if ($request->ajax()) 
    {
      
      $search_param['term_id'] = $request->input('term_id');
      $search_param['course_id'] = $request->input('course_id');
      $search_param['section_id'] = $request->input('section_id');
      $search_param['start_on'] = $request->input('start_on');
      $search_param['end_at'] = $request->input('end_at');
      $search_param['type'] = $request->input('type');

      $schedule_class = RoutineModel::getMyClass($is_scheduled = true, $search_param);
      //dd($schedule_class);
  
      return DataTables::of(collect($schedule_class))
          ->addIndexColumn()
          
          ->addColumn('class_name', function($row) {
            $btn = '<div>'.$row->title.'</div>';
            return $btn;
          })
          ->addColumn('program', function($row) {
            $btn = '<div>'.$row->p_name.'</div>';
            return $btn;
          })

          ->addColumn('status', function($row){
            $current_time = str_replace(':','',date("H:i:s"));
            $start_time = str_replace(':','',$row->start_time);
            $end_time = str_replace(':','',$row->end_time);

            if(($current_time > $start_time)&&($current_time < $end_time)){
            $btn = '<span class="badge bg-label-danger me-1">Started</span>';
            } elseif(($current_time > $end_time)){
              $btn = '<span class="badge bg-label-success me-1">Finished</span>';
            } elseif(($current_time < $start_time)){
              $btn = '<span class="badge bg-label-warning me-1">Upcoming</span>';
            } else {
              $btn = '<span class="badge bg-label-info me-1">--</span>';
            }
            return $btn;
          })

          // ->addColumn('action', function($row) {
            
          //   $current_time = str_replace(':','',date("H:i:s"));
          //   $start_time = str_replace(':','',$row->start_time);
          //   $end_time = str_replace(':','',$row->end_time);

          //   if($row->routine_type == 'on')
          //   {
          //     if(($current_time > $start_time)&&($current_time < $end_time) && $row->date==date('Y-m-d') )
          //     {
          //       $btn = '<a href="'.route('teacher.routine.join_online_class',$row->routine_id).'" class="btn btn-danger p-2" data-id="" >Join Now</a>';   
          //     } 
          //     else 
          //     {
          //       $btn = '<a href="javascript:void(0);" class="btn btn-secondary" data-id="" >Join Now</a>';
          //     }
          //     $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
          //                 <i class="text-primary ti ti-dots-vertical"></i>
          //              </a>
          //              <div class="dropdown-menu dropdown-menu-end m-0">';
                  
          //     $btn .= '<a href="' . route("teacher.attandance", $row->routine_id) . '" class="dropdown-item">Edit Attendance</a>';
          //   } 
          //   else 
          //   {
          //     // $btn = '<a href="javascript:void(0)" class="btn btn-primary form-open p-2" data-action="'.route('teacher.myclass.scheduled.view_location', $row->routine_header_id).'" data-title="'.$row->title.'">View Location</a>';

          //     $btn = '<div class="d-inline-block">
          //           <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow " data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
          //           <div class="dropdown-menu dropdown-menu-end m-0">
          //           <a href="'.route("teacher.attandance", $row->routine_id).'" class="dropdown-item">Edit Attendance</a>

          //           <a href="javascript:void(0)" class="dropdown-item form-open" data-action="'.route('teacher.myclass.scheduled.view_location', $row->routine_header_id).'" data-title="'.$row->title.'">View Location</a>

          //           </div>
          //         </div>';
          //   }
          //   return $btn;
          // })

          ->addColumn('action', function($row) {
            $current_time = str_replace(':','',date("H:i:s"));
            $start_time = str_replace(':','',$row->start_time);
            $end_time = str_replace(':','',$row->end_time);
        
            $btn = '<div class="d-flex align-items-center">';
        
            if ($row->routine_type == 'on') {
                if (($current_time > $start_time) && ($current_time < $end_time) && $row->date == date('Y-m-d')) {
                    $btn .= '<a href="' . route('teacher.routine.join_online_class', $row->routine_id) . '" class="btn btn-danger p-2 me-2" data-id="">Join Now</a>';
                } else {
                    $btn .= '<a href="javascript:void(0);" class="btn btn-secondary me-2" data-id="">Join Now</a>';
                }
        
                $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="text-primary ti ti-dots-vertical"></i>
                         </a>
                         <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="' . route("teacher.attandance", $row->routine_id) . '" class="dropdown-item">Edit Attendance</a>';
            } else {
                $btn .= '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="text-primary ti ti-dots-vertical"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end m-0">
                                <a href="' . route("teacher.attandance", $row->routine_id) . '" class="dropdown-item">Edit Attendance</a>
                                <a href="javascript:void(0)" class="dropdown-item form-open" data-action="' . route('teacher.myclass.scheduled.view_location', $row->routine_header_id) . '" data-title="' . $row->title . '">View Location</a>
                            </div>
                          </div>';
            }
        
            $btn .= '</div>';
        
            return $btn;
        })
        

          ->addColumn('time', function($row) {
            $btn = '<div>'.date("h:i A", strtotime($row->start_time)).'</div>';
            return $btn;
          })

          ->addColumn('class_type', function($row) {
            $btn = $row->routine_type == "on" ? 'Online' : 'Offline';
            return $btn;
          })

          ->addColumn('schedule', function($row) {
            $btn = '<div>'.date('d-m-Y', strtotime($row->date)).'</div>
                    <small class="text-muted">'.date("h:i A", strtotime($row->start_time)).'</small>
                  ';
            return $btn;
          })          
          ->rawColumns(['class_name','status','action','time','schedule','class_type','program'])
          ->make(true);
    } 
    else 
    {
      $this->data['courses'] = Course::getClientCourse();
      //$this->data['programs'] = UniversityProgramModel::getClientProgram();
      $this->data['semester'] = ProgramModel::getClientProgram();
      $this->data['terms'] = Terms::getClientTerms();
      return view(view_teacher.'.myclass.index', $this->data);

    }
  }

  public function schedule_form(Request $request, $routine_header_id = null)
  {
    $this->data['routin_data'] = RoutineModel::getOfflineRoutineData($routine_header_id);

    $formHtml = view(view_teacher . '.myclass.view_location_form', $this->data)->render();
    return response()->json(['html' => $formHtml, 'action' => route('teacher.myclass.scheduled.view_location',$routine_header_id)]);
  }

  public function upload_recording(Request $request, $routine_id = null)
  {
  
      $ompRutinedtls = OMPRoutineModel::where('routine_id', $routine_id)->first();
      if($request->ajax()) {
        //dd(123);
          // $rules = [
          //     'recording_file' => 'required',
          // ];

          // $validator = Validator::make($request->all(), $rules);

          // if ($validator->fails()) {
          //     return response()->json(['errors' => $validator->errors()]);
          // } else {
              DB::beginTransaction();

              try {
                  $routineData = RoutineModel::getOnlineRoutineData($routine_id);
                  //dd($routineData);
                  if (!$routineData) {
                      return response()->json(['error' => trans('flash.RoutineNotFound')], 404);
                  }

                  $fileName = '';
                  //if ($request->file('recording_file')) {
                      $uploadedFile = $request->file('recording_file');
                      dd($uploadedFile);
                      $fileName = ImageHelper::file_upload($uploadedFile, 'zoom_recordings', $routineData->recording_file);
                  //}

                  //dd($fileName);
                  $recording = new OmpTransactionModel();
                  $recording->omp_routine_id = $ompRutinedtls->omp_routine_id;
                  if ($fileName) {
                      $recording->recording_file = $fileName; 
                  }
                  $recording->created_by = auth()->id();
                  $recording->save();

                  DB::commit();

                  return response()->json([
                      'status' => true,
                      'message' => trans('flash.UploadedSuccessfully'),
                      'redirect_url' => route('teacher.myclass.completed.index'),
                  ]);
              } catch (Exception $e) {
                  DB::rollback();
                  return response()->json(['error' => trans('flash.UploadFailed')], 500);
              }
          //}
      } else {
        dd(44444);
          $routineData = RoutineModel::getOnlineRoutineData($routine_id);

          if (!$routineData) {
              return response()->json(['error' => trans('flash.RoutineNotFound')], 404);
          }

          $this->data['routin_data'] = $routineData;
          $formHtml = view(view_teacher . '.myclass.upload_recording_form', $this->data)->render();

          return response()->json([
              'html' => $formHtml,
              'action' => route('teacher.myclass.completed.upload_recording', $routine_id),
          ]);
      }
  }

  // public function upload_recording(Request $request, $routine_id = null)
  // {
  //     // Find the OMP routine details
  //     $ompRutinedtls = OMPRoutineModel::where('routine_id', $routine_id)->first();
  
  //     // Handle POST request for file upload
  //     if ($request->isMethod('post')) {
  //         // Validate the incoming request
  //         $validator = Validator::make($request->all(), [
  //             'recording_file' => [
  //                 'required',
  //                 'file',
  //                 'mimes:mp4,avi,mov,wmv', // Allowed video file types
  //                 'max:500000', // Maximum file size (500MB)
  //             ],
  //         ], [
  //             'recording_file.required' => 'Please select a video file to upload.',
  //             'recording_file.file' => 'The uploaded file is not valid.',
  //             'recording_file.mimes' => 'Only MP4, AVI, MOV, and WMV files are allowed.',
  //             'recording_file.max' => 'The video file must be less than 500MB.',
  //         ]);
  
  //         // Check if validation fails
  //         if ($validator->fails()) {
  //             return response()->json([
  //                 'status' => false,
  //                 'errors' => $validator->errors(),
  //             ], 400);
  //         }
  
  //         // Begin database transaction
  //         DB::beginTransaction();
  
  //         try {
  //             // Fetch routine data
  //             $routineData = RoutineModel::getOnlineRoutineData($routine_id);
  
  //             // Check if routine exists
  //             if (!$routineData) {
  //                 return response()->json([
  //                     'status' => false,
  //                     'error' => trans('flash.RoutineNotFound'),
  //                 ], 404);
  //             }
  
  //             // Ensure a file was actually uploaded
  //             if (!$request->hasFile('recording_file')) {
  //                 return response()->json([
  //                     'status' => false,
  //                     'error' => 'No file was uploaded.',
  //                 ], 400);
  //             }
  
  //             // Get the uploaded file
  //             $uploadedFile = $request->file('recording_file');
  
  //             // Debug: Check before calling ImageHelper
  //             \Log::info('Calling ImageHelper::file_upload', [
  //                 'file_name' => $uploadedFile->getClientOriginalName(),
  //                 'folder' => 'zoom_recordings',
  //                 'existing_file' => $routineData->recording_file,
  //             ]);
  
  //             // Upload the file using ImageHelper
  //             $fileName = ImageHelper::file_upload(
  //                 $uploadedFile,
  //                 'zoom_recordings',
  //                 $routineData->recording_file // Pass existing filename to delete if needed
  //             );
  
  //             // Debug: Confirm successful upload
  //             \Log::info('File uploaded successfully', ['file_name' => $fileName]);
  
  //             // Create new recording entry
  //             $recording = new OmpTransactionModel();
  //             $recording->omp_routine_id = $ompRutinedtls->omp_routine_id;
  //             $recording->recording_file = $fileName;
  //             $recording->created_by = auth()->id();
  //             $recording->save();
  
  //             // Commit the transaction
  //             DB::commit();
  
  //             // Return success response
  //             return response()->json([
  //                 'status' => true,
  //                 'message' => trans('flash.UploadedSuccessfully'),
  //                 'redirect_url' => route('teacher.myclass.completed.index'),
  //             ]);
  //         } catch (\Exception $e) {
  //             // Rollback the transaction
  //             DB::rollback();
  
  //             // Log the error
  //             \Log::error('Recording Upload Error: ' . $e->getMessage());
  
  //             // Return error response
  //             return response()->json([
  //                 'status' => false,
  //                 'error' => trans('flash.UploadFailed'),
  //                 'details' => env('APP_DEBUG') ? $e->getMessage() : null,
  //             ], 500);
  //         }
  //     } else {
  //         // Handle GET request to show upload form
  //         $routineData = RoutineModel::getOnlineRoutineData($routine_id);
  
  //         if (!$routineData) {
  //             return response()->json([
  //                 'status' => false,
  //                 'error' => trans('flash.RoutineNotFound'),
  //             ], 404);
  //         }
  
  //         $this->data['routin_data'] = $routineData;
  
  //         // Render the upload form
  //         $formHtml = view(view_teacher . '.myclass.upload_recording_form', $this->data)->render();
  
  //         return response()->json([
  //             'html' => $formHtml,
  //             'action' => route('teacher.myclass.completed.upload_recording', $routine_id),
  //         ]);
  //     }
  // }
  

  public function attendanceLog(Request $request, $routine_id)
  {
      if ($request->ajax()) {

            // Query to fetch attendance log details
            $attendances = OmpAttendanceModel::join('adm_tran_omp_routine as or', function ($join) use ($routine_id) {
                  $join->on('adm_tran_omp_attendances.omp_routine_id', 'or.omp_routine_id')
                      ->where('or.routine_id', $routine_id);
              })

              ->select([
                  'adm_tran_omp_attendances.name',
                  'adm_tran_omp_attendances.join_time',
                  'adm_tran_omp_attendances.leave_time',
                  'adm_tran_omp_attendances.duration',
              ]); //->groupBy('adm_tran_omp_attendances.zoom_user_id');

          return DataTables::of($attendances)
              ->addIndexColumn()

              ->addColumn('name', function($row) {
                return $row->name ? $row->name : '-';
            })

              ->addColumn('join_time', function($row) {
                  return $row->join_time ? Carbon::parse($row->join_time)->format('H:i:s') : '-';
              })

              ->addColumn('leave_time', function($row) {
                  return $row->leave_time ? Carbon::parse($row->leave_time)->format('H:i:s') : '-';
              })

              ->addColumn('duration', function($row) {
                  return $row->duration ? $row->duration.' Sec' : '-';
              })

              // Add action column if required
              // ->addColumn('action', function($row) {
              //     $btn = '<div class="d-inline-block">
              //             <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
              //             <div class="dropdown-menu dropdown-menu-end m-0">
              //                 <form class="form-delete" id="form_delete_'.$row->omp_attendance_id.'" data-title="'.$row->name.'" action="'.route("attendance.delete",[$row->omp_attendance_id]).'" method="post">
              //                 '.csrf_field().'
              //                 <button type="submit" class="dropdown-item text-danger">Delete</button>
              //                 </form>
              //             </div>
              //             </div>';
              //     return $btn;
              // })
              // ->rawColumns(['action'])
              ->rawColumns(['name','join_time','leave_time','duration'])
              ->make(true);

      } else {

          $this->data['routine_details'] = RoutineModel::find($routine_id);
          return view(view_teacher.'.myclass.attendance_log', $this->data);
      }
  }


  public function attendance(Request $request)
  {
    if ($request->ajax()) {
      $staticData = [
          [
            'name' => 'Aman Verma',
          ]
      ];
  
      return DataTables::of(collect($staticData))
          ->addIndexColumn()
          
          ->addColumn('action', function($row){        
            $btn = '<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                    <input type="radio" class="btn-check mark_attendance" name="question_navigation" id="question_navigation" value="p" data-examfoil="" data-foil="" checked>
                    <label class="btn btn-outline-primary btn-sm waves-effect" for="question_navigation">Present</label>
                    <input type="radio" class="btn-check mark_attendance" name="question_navigation" id="question_navigation1" value="a" data-examfoil="" data-foil="">
                    <label class="btn btn-outline-primary btn-sm waves-effect" for="question_navigation1">Absent</label>
                  </div>';
            return $btn;
          })
          
          ->rawColumns(['action'])
          ->make(true);
    } else {
      return view(view_teacher.'.myclass.attendance');

    }
  }


  public function completed_index(Request $request)
  {
    $this->data['segment'] = request()->segment(2);

    if ($request->ajax()) {
      //$search_param = $request->all();
      $search_param['term_id'] = $request->input('term_id');
      $search_param['course_id'] = $request->input('course_id');
      $search_param['section_id'] = $request->input('section_id');
      $search_param['start_on'] = $request->input('start_on');
      $search_param['end_at'] = $request->input('end_at');
      $search_param['type'] = $request->input('type');

      $schedule_class = RoutineModel::getMyClass($is_scheduled = false, $search_param);
  
        return DataTables::of(collect($schedule_class))
          ->addIndexColumn()
          
          ->addColumn('class_name', function($row) {
            $btn = '<div>'.$row->title.'</div>';
            return $btn;
          })
          ->addColumn('program', function($row) {
            $btn = '<div>'.$row->p_name.'</div>';
            return $btn;
          })

          ->addColumn('status', function($row){
            if ($row->is_conducted == 'y') {
                $btn = '<span class="badge bg-label-success me-1">Completed</span>';
            } elseif ($row->is_conducted == 'n') {
                $btn = '<span class="badge bg-label-warning me-1">Skipped</span>';
            } else {
                $btn = '<span class="badge bg-label-secondary me-1">Unknown</span>';
            }
            return $btn;
        })

          // ->addColumn('action', function($row) {
          //   $current_time = str_replace(':','',date("H:i:s"));
          //   $start_time = str_replace(':','',$row->start_time);
          //   $end_time = str_replace(':','',$row->end_time);

          //   // if($row->routine_type == 'on')
          //   // {
              
          //   //   $btn = '<div class="d-inline-block">
          //   //       <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
          //   //         <div class="dropdown-menu dropdown-menu-end m-0">';
                    
          //   //         if($row->is_conducted == 'y'){
          //   //           if($row->recording != null){
          //   //             $btn .= '<a href="'.route("teacher.myclass.completed.play_recording", $row->routine_id).'" class="dropdown-item change-status" data-id="" >Play Recording</a>';

          //   //             $btn .= '<a href="javascript:void(0)" class="dropdown-item form-open" data-action="'.route('teacher.myclass.completed.upload_recording', $row->routine_id).'" data-title="'.$row->title.'">Re-Upload Recording</a>';                        

          //   //           } else {
          //   //             $btn .= '<a href="javascript:void(0)" class="dropdown-item form-open" data-action="'.route('teacher.myclass.completed.upload_recording', $row->routine_id).'" data-title="'.$row->title.'">Upload Recording</a>';
          //   //           }


          //   //           $btn .= '<a href="'.route("teacher.attandance", $row->routine_id).'" class="dropdown-item " >Edit Attendance</a>';

          //   //           $btn .= '<a href="'.route("teacher.myclass.completed.attendance_log", $row->routine_id).'" class="dropdown-item " >Attendance Log</a>';

                      
          //   //         } else {                      
          //   //           $btn .= '<a href="javascript:void(0);" class="dropdown-item change-status" data-id="" >--</a>';
          //   //         }                    

          //   //       $btn .= '</div>
          //   //     </div>';                 
          //   // }
          //   if($row->routine_type == 'on') {
          //     $btn = '<div class="d-inline-block">';
          
          //     // Check if recording exists and display the video icon
          //     if($row->is_conducted == 'y' && $row->recording != null) {
          //         $btn .= '<a href="' . route("teacher.myclass.completed.play_recording", $row->routine_id) . '" class="btn btn-sm btn-icon text-primary" title="Play Recording">
          //                   <svg xmlns="http://www.w3.org/2000/svg" height="60" width="60" viewBox="0 0 24 24" fill="currentColor">
          //                     <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/>
          //                   </svg>                           
          //                 </a>';
          //     }
          
          //     $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
          //                 <i class="text-primary ti ti-dots-vertical"></i>
          //              </a>
          //              <div class="dropdown-menu dropdown-menu-end m-0">';
              
          //     if($row->is_conducted == 'y') {
          //         if($row->recording != null) {
          //             $btn .= '<a href="javascript:void(0)" class="dropdown-item form-open" data-action="' . route('teacher.myclass.completed.upload_recording', $row->routine_id) . '" data-title="' . $row->title . '">Re-Upload Recording</a>';
          //         } else {
          //             $btn .= '<a href="javascript:void(0)" class="dropdown-item form-open" data-action="' . route('teacher.myclass.completed.upload_recording', $row->routine_id) . '" data-title="' . $row->title . '">Upload Recording</a>';
          //         }
          
          //         $btn .= '<a href="' . route("teacher.attandance", $row->routine_id) . '" class="dropdown-item">Edit Attendance</a>';
          //         $btn .= '<a href="' . route("teacher.myclass.completed.attendance_log", $row->routine_id) . '" class="dropdown-item">Attendance Log</a>';
          //     } else {
          //         $btn .= '<a href="javascript:void(0);" class="dropdown-item change-status" data-id="">--</a>';
          //     }
          
          //     $btn .= '</div>
          //         </div>';
          //   }
          
          //   else 
          //   {
          //     $btn = '<div class="d-inline-block">
          //           <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow " data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
          //           <div class="dropdown-menu dropdown-menu-end m-0">
          //           <a href="'.route("teacher.attandance", $row->routine_id).'" class="dropdown-item">Edit Attendance</a>

          //           <a href="javascript:void(0)" class="dropdown-item form-open" data-action="'.route('teacher.myclass.scheduled.view_location', $row->routine_header_id).'" data-title="'.$row->title.'">View Location</a>

          //           </div>
          //         </div>';
          //   }           
          //   return $btn;
          // })

          ->addColumn('action', function($row) {
            $current_time = str_replace(':','',date("H:i:s"));
            $start_time = str_replace(':','',$row->start_time);
            $end_time = str_replace(':','',$row->end_time);
            $btn = '<div class="d-inline-block">';
            
            if ($row->routine_type == 'on') {
              if ($row->is_conducted == 'y' && $row->recording != null) {
                  $btn .= '<a href="' . route("teacher.myclass.completed.play_recording", $row->routine_id) . '" class="btn btn-sm btn-icon text-primary" title="Play Recording">
                              <i class="fas fa-play-circle fa-2x"></i>
                           </a>';
              } elseif ($row->is_conducted == 'y' && $row->recording == null) {
                $btn .= '<a href="javascript:void(0)" class="btn btn-sm btn-icon text-primary form-open" data-action="'.route('teacher.myclass.completed.upload_recording', $row->routine_id).'" data-title="'.$row->title.'"><i class="fa-solid fa-circle-arrow-up fa-2x"></i></a>';
              }
      
              $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                          <i class="text-primary ti ti-dots-vertical"></i>
                       </a>
                       <div class="dropdown-menu dropdown-menu-end m-0">';
              
              if ($row->is_conducted == 'y') {
                  if ($row->recording != null) {
                      $btn .= '<a href="javascript:void(0)" class="dropdown-item form-open" data-action="' . route('teacher.myclass.completed.upload_recording', $row->routine_id) . '" data-title="' . $row->title . '">Re-Upload Recording</a>';
                  }
                  
                  $btn .= '<a href="' . route("teacher.attandance", $row->routine_id) . '" class="dropdown-item">Edit Attendance</a>';
                  $btn .= '<a href="' . route("teacher.myclass.completed.attendance_log", $row->routine_id) . '" class="dropdown-item">Attendance Log</a>';
              } else {
                  $btn .= '<a href="javascript:void(0);" class="dropdown-item change-status" data-id="">--</a>';
              }
      
              $btn .= '</div>';
          } 
          else {
              $btn .= '<a href="javascript:void(0)" class="btn btn-sm btn-icon text-primary form-open" title="View Location" data-action="' . route('teacher.myclass.scheduled.view_location', $row->routine_header_id) . '" data-title="' . $row->title . '">
                          <i class="fa-solid fa-location-dot fa-2x"></i>
                       </a>';
      
              $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                          <i class="text-primary ti ti-dots-vertical"></i>
                       </a>
                       <div class="dropdown-menu dropdown-menu-end m-0">
                           <a href="' . route("teacher.attandance", $row->routine_id) . '" class="dropdown-item">Edit Attendance</a>
                       </div>';
          }
        
            $btn .= '</div>';
            return $btn;
        })
        

          ->addColumn('time', function($row) {

            $startTime = Carbon::parse($row->start_time); // Start time
            $endTime = Carbon::parse($row->end_time);  // End time

            // Get duration in various units
            $durationInSeconds = $startTime->diffInSeconds($endTime); // Duration in seconds
            $durationInMinutes = $startTime->diffInMinutes($endTime); // Duration in minutes
            $durationInHours = $startTime->diffInHours($endTime);     // Duration in hours


            $btn = '<div>'.$durationInMinutes.' min</div>';
            return $btn;
          })

          ->addColumn('class_type', function($row) {
            $btn = $row->routine_type == "on" ? 'Online' : 'Offline';
            return $btn;
          })

          ->addColumn('schedule', function($row) {
            $btn = '<div>'.date('d-m-Y', strtotime($row->date)).'</div>
                    <small class="text-muted">'.date("h:i A", strtotime($row->start_time)).'</small>
                  ';
            return $btn;
          })          
          ->rawColumns(['class_name','status','action','time','schedule','class_type','program'])
          ->make(true);


    } else {
        $this->data['courses'] = Course::getClientCourse();
        //$this->data['programs'] = UniversityProgramModel::getClientProgram();
        $this->data['semester'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getClientTerms();
        return view(view_teacher.'.myclass.completed_index', $this->data);

    }
  }

  public function completed_form(Request $request)
  {
    $formHtml = view(view_teacher . '.myclass.completed_view_location_form')->render();
    return response()->json(['html' => $formHtml, 'action' => route('teacher.myclass.completed.view_location')]);
  }


  public function play_recording(Request $request, $routine_id = null, $omp_transaction_id = null)
  {
    $class_data = RoutineModel::getOnlineRoutineData($routine_id);
    $this->data['date'] = date('d M, Y', strtotime($class_data->date));
    $this->data['title'] = $class_data->title;
    $this->data['instructor'] = $class_data->full_name;
    $this->data['media_path'] = '';
    $this->data['omp_transaction_id'] = $omp_transaction_id;

    $startTime = Carbon::parse($class_data->start_time); // Start time
    $endTime = Carbon::parse($class_data->end_time);  // End time
    // Get duration in various units
    $durationInSeconds = $startTime->diffInSeconds($endTime);
    $durationInMinutes = $startTime->diffInMinutes($endTime);
    $durationInHours = $startTime->diffInHours($endTime);
    $this->data['time'] = $durationInMinutes;

    $this->data['recordings'] = OmpTransactionModel::getRecordings($routine_id);
    if($omp_transaction_id != null){
      $recording = OmpTransactionModel::where('omp_transaction_id', $omp_transaction_id)->first('recording_file');
      $this->data['media_path'] = AWS_PATH_SHOW.'/zoom_recordings/'.$recording->recording_file;
    } else {
      if(isset($this->data['recordings']) && !empty($this->data['recordings'])){
        $this->data['media_path'] = AWS_PATH_SHOW.'/zoom_recordings/'.$this->data['recordings'][0]->recording_file;
      }
    }
    return view(view_teacher.'.myclass.play_recording', $this->data);
  }

  
}