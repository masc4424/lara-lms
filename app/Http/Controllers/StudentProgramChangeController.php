<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;

use DataTables;
use Validator;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Avatar;



use App\CourseInclude;
use App\WhatLearn;
use App\CourseChapter;
use App\RelatedCourse;
use App\CourseClass;
use App\Categories;
use App\User;
use App\Wishlist;
use App\ReviewRating;
use App\Question;
use App\Announcement;
use App\Order;
use App\Answer;
use App\Cart;
use App\ReportReview;
use App\SubCategory;
use App\QuizTopic;
use App\Quiz;
use App\BundleCourse;
use App\CourseProgress;
use App\Adsense;
use App\Assignment;
use App\Appointment;
use App\BBL;
use App\Meeting;
use App\Currency;
use App\PlanSubscribe;
use App\Setting;
use App\Googlemeet;
use App\JitsiMeeting;
use App\RefundPolicy;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\CourseTemplateHeaderModel;
use App\CourseTemplateModel;
use App\CourseStructureModel;
use App\CourseContentModel;
use App\CourseStructureContentSessionModel;
use App\SectionModel;
use App\CourseUser;
use App\CoursePageModel;
use App\MediaTypeModel;
use App\CourseStudentModel;
use App\Course;
use App\MstCourse;
use App\UniversityProgramModel;
use App\ProgramModel;
use App\Terms;

use App\CourseTypeModel;
use App\AwardModel;
use App\ProgramStudentModel;
use App\TempStudentRegistrationModel;
use App\Models\ActivityLog;
use App\Models\TempStudentProgramSwap;

class StudentProgramChangeController extends Controller
{
    
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */

  public function index(Request $request)
  {
    if ($request->ajax()) {
      try
      {
        $university_program_id= $request->university_program_id;
        $term_id= $request->term_id;
        $program_id= $request->program_id;
        $client_id = Auth::user()->client_id;

        $student_result = ProgramStudentModel::from('adm_tran_program_student as ps')->join('users as u', 'u.id', '=', 'ps.user_id')
                ->where(['ps.university_program_id' => $university_program_id, 'ps.term_id' => $term_id,'ps.program_id' => $program_id, 'u.status' => 1, 'ps.client_id' => $client_id])
                ->select('ps.user_id','u.full_name',  'u.email', 'ps.program_student_id');
        
       
        if($request->input('search.value')){
          $student_result = $student_result->get();
        }
        return DataTables::of($student_result)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
              $btn = ''; 
              $btn = '<button data-id="'.$row->program_student_id.'"  class="st_unregister  btn btn-label-primary waves-effect st_unregister">Reomve</button>';
              return $btn;
            })

            ->addColumn('full_name', function($row){
              $btn = '';                
              $btn.= '<div>'.$row->full_name.'</div>';
              return $btn;                
            })

            ->rawColumns(['action','full_name'])
            ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {
      if(!permissionCheck(['student_program_swapping','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      
      $this->data['terms'] =  Terms::getUserTerms(Auth::User()->user_type);
      $this->data['sections'] = SectionModel::getClientSection();

      //dd($this->data['sections']);
      
      return view(theme_admin.'.student_program_swap.index',$this->data);
    }
  }


  


  public function studentProgramChange(Request $request)
  { 


    if ($request->post()) {
      try
      {  
        if($request->to_university_program_id == $request->university_program_id){
           return redirect()->back()->with('error', 'From Program and To Program should not be the same!');
        }
        $client_id = Auth::user()->client_id;     
        $created_by = Auth::user()->id;     
        $ps_student_id = $request->user_id;
        //dd($ps_student_id);
        $term_id = $request->to_term_id;
        $university_program_id = $request->to_university_program_id;
        $program_id = $request->to_program_id;
        $section_id = $request->to_section_id;


        
        if(!empty($ps_student_id)){
          foreach($ps_student_id as $key => $value){

              $insert_data[$key]['university_program_id'] = $university_program_id;
              $insert_data[$key]['term_id'] = $term_id;
              $insert_data[$key]['program_id'] = $program_id;
              $insert_data[$key]['section_id'] = $section_id;
              $insert_data[$key]['program_student_id'] = $value;
              $insert_data[$key]['client_id'] = $client_id;
              $insert_data[$key]['created_at'] = date('Y-m-d H:i:s');
              $insert_data[$key]['created_by'] = $created_by;          

          }

          $deleteExistingData = TempStudentProgramSwap::where(['created_by' => $created_by, 'client_id' => $client_id])->delete();
          $insertTermTable = TempStudentProgramSwap::insert($insert_data);

          if($insertTermTable){
            // Program Change //
             ProgramStudentModel::insertUsing(
                [
                  'academic_struct_id',
                  'university_program_id',
                  'user_id',
                  'term_id',
                  'program_id',
                  'section_id',
                  'client_id',
                  'created_by',
                ],
                ProgramStudentModel::from('adm_tran_program_student as ps')
                    ->join('adm_trn_temp_student_program_swap as sps', function ($join) {
                    $join->on('sps.program_student_id', '=', 'ps.program_student_id')
                    ->whereColumn('sps.university_program_id', '!=', 'ps.university_program_id');
                })
                ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'sps.university_program_id')
                ->where('sps.created_by', $created_by)
                ->select(
                    'up.academic_struct_id',
                    'sps.university_program_id',
                    'ps.user_id',
                    'sps.term_id',
                    'sps.program_id',
                    'sps.section_id',
                    'ps.client_id',
                    'sps.created_by'
                )
            );

          }

          return redirect()->route('student-program-swapping.index')->with('success', 'Student moved one program to another program successfully.');
          
        } else {

          return redirect()->back()->with('error', 'Please select atleast one student.');
        }       
        }
        catch(Exception $e)
        {  
         //dd($e);      
          return redirect()->back()->with('error', 'Some error occurred!');
        }        
      } else {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
  }



    

}
