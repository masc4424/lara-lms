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
use Carbon\Carbon;

use App\Models\ExamScheduleModel;
use App\Models\ExamScheduleDetailsModel;

class ScheduleExamSPController extends Controller
{
  /**
   * Program Listing 
   * @param Request
   * return array
   */
  public function runExamScheduleSPs(Request $request)
  {
    if($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'examination_schedule_id' => 'required',
      ]);

      if ($validator->fails()) {
        return response()->json(['status' => 'error', 'message' => $validator->errors()->first()], 422);
      }

      $scheduleId = $request->examination_schedule_id;

      try {
        DB::beginTransaction();

        DB::statement("CALL sheduleStudentIntrigration(?)", [$scheduleId]);
        DB::statement("CALL AutoApplicationScheduleExam(?)", [$scheduleId]);

        DB::commit();

        return response()->json(['status' => 'success', 'message' => 'Executed successfully.']);

      } catch (\Exception $e) {
          DB::rollback();
          return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
      }
    } else {
        return view(view_admin.'.exam_schedule.run_sp');
    }
  }

}
