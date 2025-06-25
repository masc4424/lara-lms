<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
Use Auth;
use Redirect;
use DB;
use Validator;
use Session;

use App\User;
use App\ProgramModel;
use App\AcademicGroupModel;
use App\Course;
use App\SectionModel;
use Carbon\Carbon;
use App\RoutineHeaderModel;
use App\Terms;
use App\RoutineModel;
use App\OMPExaminationModel;
use App\HolyDayCalendar;
use App\CommonModel;

use App\Models\ActivityLog;
use App\OMPDetailsModel;

class ProctoringExamController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    // public function join_online_class(Request $request, $examination_id)
    // {
    //     $routine_id = 273;
        
    //     $user_id = Auth::user()->id;
    //     $routine_details = RoutineModel::join('adm_tran_routine_header as rh','rh.routine_header_id','adm_tran_routine.routine_header_id')
    //     ->leftJoin('adm_tran_omp_details as od','od.omp_details_id','rh.omp_details_id')
    //     ->leftJoin('adm_mst_omp as omp','omp.omp_id','od.omp_id')
    //     ->where('adm_tran_routine.routine_id',$routine_id)
    //     ->select('adm_tran_routine.*','od.zoom_account_id','od.zoom_client_id','od.zoom_client_secret','od.omp_id','od.zoom_user_id','od.omp_details_id');
    
    //     if($routine_details->count())
    //     {
    //         $routine_details = $routine_details->first();
            
    //         DB::beginTransaction();
    //         try 
    //         {
    //             DB::table('adm_tran_routine')->where('routine_id', $routine_id)->update(['is_conducted'=>'y']);
                
    //             if($routine_details->online_platform == 3 && !empty($routine_details->class_joining_link))
    //             {
    //                 DB::commit();
    //                 return redirect($routine_details->class_joining_link);
    //             }
    //             else if($routine_details->omp_id == 1)
    //             {
    //                 $existing_meeting = OMPRoutineModel::where('routine_id', $routine_id)->first();
                    
    //                 if (!$existing_meeting) {
    //                     DB::rollback();
    //                     return response()->json(['success' => false, 'message' => "Meeting not found. Please contact administrator to create the meeting."]);
    //                 }
                    
    //                 $ompdetails = OMPDetailsModel::where(['client_id'=>Auth::user()->client_id, 'is_active' => 'y'])->first();
                    
    //                 if (!$ompdetails) {
    //                     DB::rollback();
    //                     return response()->json(['success' => false, 'message' => "OMP configuration not found."]);
    //                 }
                    
    //                 $meetingDetails = [
    //                     'success' => true,
    //                     'sdkKey' => $ompdetails->sdk_key,
    //                     'sdkSecret' => $ompdetails->sdk_secret_key,
    //                     'message' => "Joining existing meeting",
    //                     'meetingId' => $existing_meeting->zoom_id,
    //                     'passWord' => $existing_meeting->zoom_password ?? null,
    //                     'userId' => Auth::user()->id,
    //                     'userName' => Auth::user()->fullname.'|'.Auth::user()->id,
    //                     'role' => 1, 
    //                     'examination_id' => $examination_id, 
    //                 ];
                    
    //                 DB::commit();
    //                 session($meetingDetails);

    //                 return response()->json([
    //                     'success' => true, 
    //                     'message' => 'Meeting session prepared successfully',
    //                     'redirect' => true 
    //                 ]);
    //             }
    //             else
    //             {
    //                 DB::rollback();
    //                 return response()->json(['success' => false, 'message' => "Unsupported platform or configuration issue."]);
    //             }  
    //         }
    //         catch (Exception $e) {
    //             DB::rollback();
    //             return response()->json(['success' => false, 'message' => "Transaction failed: " . $e->getMessage()]);
    //         }
    //     }  
    //     else {
    //         return response()->json(['success' => false, 'message' => "Routine not found with ID: " . $routine_id]);
    //     }    
    // }


    public function join_online_class(Request $request, $examination_id)
    {
        $user_id = Auth::user()->id;
        $assign_teacher_id = $request->input('assign_teacher_id');
        
        DB::beginTransaction();
        try 
        {
            $existing_meeting = OMPExaminationModel::leftJoin('adm_tran_omp_details as od', 'od.omp_details_id', '=', 'adm_tran_omp_examination.omp_details_id')
            ->where('adm_tran_omp_examination.examination_id', $examination_id);

            if (!empty($assign_teacher_id)) {
                $existing_meeting->where('adm_tran_omp_examination.assign_exam_teacher_id', $assign_teacher_id);
            }
            $existing_meeting = $existing_meeting->select('adm_tran_omp_examination.*', 'od.sdk_key', 'od.sdk_secret_key', 'od.omp_id', 'od.zoom_account_id', 'od.zoom_client_id', 'od.zoom_client_secret', 'od.zoom_user_id', 'od.omp_details_id')
            ->first();
            
            // dd($existing_meeting);


            if (!$existing_meeting) {
                DB::rollback();
                return response()->json(['success' => false, 'message' => "Meeting not found. Please contact administrator to create the meeting."]);
            }
            
            if ($existing_meeting->omp_id != 1) {
                DB::rollback();
                return response()->json(['success' => false, 'message' => "Only Zoom meetings are supported for proctoring."]);
            }
            
            $meetingDetails = [
                'success' => true,
                'sdkKey' => $existing_meeting->sdk_key,
                'sdkSecret' => $existing_meeting->sdk_secret_key,
                'message' => "Joining existing meeting",
                'meetingId' => $existing_meeting->zoom_id,
                'passWord' => $existing_meeting->zoom_password ?? null,
                'userId' => Auth::user()->id,
                'userName' => Auth::user()->fullname.'|'.Auth::user()->id,
                'role' => 1, 
                'examination_id' => $examination_id,
                'zoom_start_url' => $existing_meeting->zoom_start_url,
                'zoom_join_url' => $existing_meeting->zoom_join_url,
            ];
            
            DB::commit();
            session($meetingDetails);
        
            return response()->json([
                'success' => true, 
                'message' => 'Meeting session prepared successfully',
                'redirect' => true,
                'meeting_id' => $existing_meeting->zoom_id
            ]);
        }
        catch (Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => "Transaction failed: " . $e->getMessage()]);
        }
    }
}