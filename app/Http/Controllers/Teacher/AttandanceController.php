<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\CourseStudentModel;
use App\RoutineModel;
use App\StudentAttendenceModel;
use Hash;
use Session;
use Image;
use Auth;
use DB;
use Validator;



class AttandanceController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function attandance(Request $request,$routine_id)
    {

      $this->data['routine_details']=$routine_details = RoutineModel::join('courses as c','c.id','adm_tran_routine.course_id')
      ->join('adm_mst_section as se','se.section_id','adm_tran_routine.section_id')
      ->select('adm_tran_routine.*','c.title','se.name as se_name')
      ->find($routine_id);



      if($request->isMethod('post')) {

        

        //dd($routine_details);

        //dd($request->post());


        $data = [
        'attendance.*' => 'required',
        ];
        $validator = Validator::make($request->all(),$data, []);

        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {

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

          //dd($saveData);

          /*Delete previous recode*/

          StudentAttendenceModel::where('routine_id',$routine_id)->delete();

          if(!empty($saveData))
          {
            $is_insert = StudentAttendenceModel::insert($saveData);

          }
          if($is_insert)
          {


            DB::commit();



            Session::flash('success', 'Attendance have been marked');
            return redirect()->route('admin.index',$routine_id);
            
          }
          else
          {
            Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
            return redirect()->route('teacher.attandance',$routine_id);
          }
        }
        catch(Exception $e) {


          Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
          
          DB::rollback(); 
          return back();
        }
         
        }

      else{



        $course_student_list = CourseStudentModel::join('adm_tran_routine as r',function($join) use($routine_id){
        $join->on('r.course_id','adm_tran_course_student.course_id')
        ->on('r.section_id','adm_tran_course_student.section_id')
        ->where('r.routine_id',$routine_id);
        })
        ->leftJoin('adm_trn_student_attendence as sa',function($join) use($routine_id){
          $join->on('sa.student_id','adm_tran_course_student.user_id')
          ->where('sa.routine_id',$routine_id);

        })
        ->join('courses as c','c.id','r.course_id')
        ->join('users as u','u.id','adm_tran_course_student.user_id')
        ->leftJoin('adm_tran_program_student as ps',function($join){
        $join->on('ps.user_id','adm_tran_course_student.user_id')
        ->on('ps.term_id','c.term_id');
        })
        ->select('adm_tran_course_student.*')
        ->selectRaw('u.fname,u.mname,u.lname,ps.roll_no,sa.attendence_type,c.title');


        $this->data['routine_id'] = $routine_id;

        $this->data['course_student_count'] = $course_student_list->count();

        $this->data['course_student_list'] = $course_student_list->get();



      





        return view(view_teacher.'.attandance.set_attendence',$this->data);



      }

     
    }

    public function attandance_clear(Request $request,$routine_id)
    {
      StudentAttendenceModel::where('routine_id',$routine_id)->delete();
      Session::flash('success', 'Data Clear Successfully');
      return redirect()->route('admin.index',$routine_id);
    }

}