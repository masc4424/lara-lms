<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\CourseStudentModel;
use App\RoutineModel;
use App\StudentAttendenceModel;
use App\Models\ActivityLog;
use App\ClientSettingsValueModel;
use Hash;
use Session;
use Image;
use Auth;
use DB;
use Validator;
use DateTime;



class TeacherRoutineAttandanceController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function attandance(Request $request,$routine_id)
    {

      $client_attendance_grace_period = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->select('attendance_grace_period_for_teacher')->first();
          $max_grace_period = $client_attendance_grace_period->attendance_grace_period_for_teacher + 1;

      

      $this->data['routine_details']=$routine_details = RoutineModel::join('courses as c','c.id','adm_tran_routine.course_id')
      ->join('adm_tran_routine_header as routine_head','adm_tran_routine.routine_header_id','routine_head.routine_header_id')
      ->join('adm_tran_routine_header_section as rhs','rhs.routine_header_id','routine_head.routine_header_id')
      ->join('adm_mst_section as se','se.section_id','rhs.section_id')
      ->leftjoin('adm_tran_routine_header_group as rhg','rhg.routine_header_id','routine_head.routine_header_id')
      ->leftjoin('adm_mst_groups as g','g.group_id','rhg.group_id')
      //->select('adm_tran_routine.*','c.title',DB::raw('GROUP_CONCAT(DISTINCT se.name) as se_name'), 'g.name as group_name')
      ->select('adm_tran_routine.*','c.title',DB::raw('GROUP_CONCAT(DISTINCT se.name) as se_name'), DB::raw('GROUP_CONCAT(DISTINCT g.name) as group_name'))
      ->groupBy('adm_tran_routine.routine_header_id')

      ->find($routine_id);

      $total_grace_priod = $this->data['routine_details'];


      $now = new DateTime();

      // Combine date and end time
      $routineEndDateTime = new DateTime($total_grace_priod['date']);

      // Add days to the original date
      $routineDatePlusgraceDays = new DateTime($total_grace_priod['date']);
      $routineDatePlusgraceDays->modify('+'.$max_grace_period.' days');

      if ($now > $routineDatePlusgraceDays) {
          return redirect()
              ->route('teacher.routine.index')
              ->with('error', 'You are no longer allowed to mark attendance. The attendance period has ended.');
      }



      
      if($request->isMethod('post')) {
        $data = [
        'attendance.*' => 'required',
        ];
        $validator = Validator::make($request->all(),$data, []);

        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          //Class Conducted
          RoutineModel::where('routine_id', $routine_id)->update(['is_conducted'=>'y']);
          $saveData = array();
          $is_insert = 0;
          foreach($request->input('attendance') as $key=>$value)
          {


            $saveData[] = [
              'student_id' =>$key,
              'routine_id'=>$routine_id,
              'attendence_type'=>$value,
              'teacher_id'=>Auth::user()->id,
              'client_id'=>Auth::user()->client_id,
              'created_by'=>Auth::user()->id, 
            ];



          }
          StudentAttendenceModel::where('routine_id',$routine_id)->delete();
          ActivityLog::create_activity_log('delete', 'Student Attendance', '-100');
          if(!empty($saveData))
          {
            $is_insert = StudentAttendenceModel::insert($saveData);
          }
          if($is_insert)
          {
            //StudentAttendenceModel::syncAttendanceDataToUMS($routine_id);
            DB::commit();
            Session::flash('success', 'Attendance have been marked');

            // if($request->query('route') == 'myclass-completed') {
            //   return redirect()->route('teacher.myclass.completed.index');
            // }
            // elseif($request->query('route') == 'myclass-schedule'){
            //   return redirect()->route('teacher.myclass.scheduled.index');
            // }

            //return redirect()->route('admin.index',$routine_id);
            return redirect()->route('teacher.routine.index',$routine_id);
          }
          else
          {
            Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
            return redirect()->route('teacher.routine.attandance',$routine_id);
          }
        }
        catch(Exception $e) {


          Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
          
          DB::rollback(); 
          return back();
        }
         
        }

      else{
        $course_student_list = RoutineModel::from('adm_tran_routine as r')
                            ->join('adm_tran_routine_header as routine_head','r.routine_header_id','routine_head.routine_header_id')
                            ->join('adm_tran_routine_header_section as rhs','rhs.routine_header_id','routine_head.routine_header_id')
                            
                            ->Join('courses','r.course_id','courses.id')
                            ->Join('adm_mst_section as section','rhs.section_id','section.section_id')



                            ->leftjoin('adm_tran_routine_header_group as rhg','rhg.routine_header_id','routine_head.routine_header_id')
                            ->join('adm_tran_course_student', function($join) use ($routine_id) {
                                  $join->on('r.course_id', '=', 'adm_tran_course_student.course_id')
                                      ->on('rhs.section_id', '=', 'adm_tran_course_student.section_id')
                                      ->where('r.routine_id', $routine_id)
                                      ->where(function($q) {
                                          $q->whereColumn('rhs.university_program_id', 'adm_tran_course_student.university_program_id')
                                            ->orWhereNull('rhs.university_program_id')
                                            ->orWhereNull('adm_tran_course_student.university_program_id');
                                      })
                                      ->whereRaw('(rhg.group_id IS NULL OR adm_tran_course_student.group_id = rhg.group_id)');
                                      
                                      /*->where(function ($query) {
                                          $query->on('adm_tran_course_student.group_id', '=', 'rhg.group_id')
                                                ->orWhereNull('adm_tran_course_student.group_id');
                                                //->orWhereNull('rhg.group_id');
                                      });*/

                              })

                            // ->join('adm_tran_course_student',function($join) use($routine_id){
                            //   $join->on('r.course_id','adm_tran_course_student.course_id')
                            //   ->on('rhs.section_id','adm_tran_course_student.section_id')
                            //   ->where('r.routine_id',$routine_id);
                            // })



                            ->join('users as u','u.id','adm_tran_course_student.user_id')

        
        ->leftJoin('adm_trn_student_attendence as sa',function($join) use($routine_id){
          $join->on('sa.student_id','adm_tran_course_student.user_id')
          ->where('sa.routine_id',$routine_id);

        })
      
        
        ->leftJoin('adm_tran_program_student as ps',function($join){
        $join->on('ps.user_id','adm_tran_course_student.user_id')
        ->on('ps.term_id','courses.term_id');
        })
        ->groupBy('adm_tran_course_student.user_id')
        ->select('adm_tran_course_student.*')
        ->selectRaw('u.fname,u.mname,u.lname,u.full_name,u.identification_number,ps.roll_no,sa.attendence_type,courses.title');
        $this->data['routine_id'] = $routine_id;
        $this->data['course_student_list'] = $course_student_list->get();
        $this->data['present_count'] = $this->data['course_student_list']->where('attendence_type', 1)->count();

        return view(view_teacher.'.attandance.teacher_set_attendence',$this->data);
      }

     
    }

    public function attandance_clear(Request $request,$routine_id)
    {
      StudentAttendenceModel::where('routine_id',$routine_id)->delete();
      Session::flash('success', 'Data Clear Successfully');
      return redirect()->route('teacher.routine.attandance',$routine_id);
    }

}