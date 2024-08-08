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

use App\User;
use App\Course;
use App\SectionModel;
use App\CourseUser;
use App\CommonModel;


class CourseSectionController extends Controller
{
  
  public function section(Request $request, $id)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'section_id' => 'required',
        //'teacher_id' => 'required|array',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      } else {
        DB::beginTransaction();
        try {
          $request_teacher_id = (isset($request->teacher_id) && $request->teacher_id) ? $request->teacher_id : [];
          $data = SectionModel::findOrFail($request->section_id);
          $course = Course::find($id);
          $input = array();
          if(isset($request->mode) && $request->mode=='edit')
          {
            $course_sections = CourseUser::whereClientId(Auth::user()->client_id)->whereCourseId($id)->whereSectionId($request->section_id)->get(['user_id']);
            $availableTeachers = $course_sections->pluck('user_id')->toArray();
            foreach($availableTeachers as $availableTeacher)
            {
              if(!in_array($availableTeacher, $request_teacher_id)) {
                CourseUser::whereClientId(Auth::user()->client_id)->whereCourseId($id)->whereSectionId($request->section_id)->whereUserId($availableTeacher)->delete();
              }
            }


            if($request->teacher_id)
            {


              foreach($request->teacher_id as $teacher_id)
              {
                if(!CourseUser::whereClientId(Auth::user()->client_id)->whereCourseId($id)->whereSectionId($request->section_id)->whereUserId($teacher_id)->exists())
                {
                  $input[] = array(
                    'course_id'   => $id,
                    'section_id'  => $request->section_id,
                    'term_id'     => $course->term_id,
                    'user_id'     => $teacher_id,
                    'created_by'  => Auth::User()->id,
                    'client_id'   => Auth::User()->client_id
                  );
                }
              }
            }
            else
            {


                if(!CourseUser::whereClientId(Auth::user()->client_id)->whereCourseId($id)->whereSectionId($request->section_id)->whereUserId($teacher_id)->exists())
                {
                  $input[] = array(
                    'course_id'   => $id,
                    'section_id'  => $request->section_id,
                    'term_id'     => null,
                    'user_id'     => $teacher_id,
                    'created_by'  => Auth::User()->id,
                    'client_id'   => Auth::User()->client_id
                  );
                }
              
            }
            if($input) CourseUser::insert($input);
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Course').' '.__('adminstaticword.Section')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$data->name]));
          } else {
            if(!CourseUser::whereClientId(Auth::user()->client_id)->whereCourseId($id)->whereSectionId($request->section_id)->exists())
            {

              if($request->teacher_id)
              {


                foreach($request->teacher_id as $teacher_id)
                {
                  $input[] = array(
                    'course_id'   => $id,
                    'section_id'  => $request->section_id,
                    'term_id'     => $course->term_id,
                    'user_id'     => $teacher_id,
                    'created_by'  => Auth::User()->id,
                    'client_id'   => Auth::User()->client_id
                  );
                }
              }
              else
              {
                $input[] = array(
                  'course_id'   => $id,
                  'section_id'  => $request->section_id,
                  'term_id'     => $course->term_id,
                  'user_id'     => $request->teacher_id,
                  'created_by'  => Auth::User()->id,
                  'client_id'   => Auth::User()->client_id
                );
              }
              CourseUser::insert($input);
              Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Course').' '.__('adminstaticword.Section')]));
              Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$data->name]));
            }
          }
          DB::commit();
          return redirect()->route('course.section', $id);
        }
        catch(Exception $e) {

          dd($e);
          DB::rollback(); 
          return back();
        }
      }
    } else {

      $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);


      $this->data['row'] = Course::find($id);
      if(Auth::User()->client_id == 29)
      {
        $this->data['teachers'] = User::getUser(Auth::User()->client_id);
      }
      else
      {
        $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
      }

     

      $section_list = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y');

      if(!empty($parentChildAccount))
      {
        $section_list = $section_list->where(function($con) use($parentChildAccount){
        $con->whereIn('academic_struct_id',$parentChildAccount)
        ->orWhereNull('academic_struct_id');
        });
      } 



      $section_list = $section_list->get();
      
      $this->data['sections'] = $section_list;

      $this->data['course_users'] = DB::table('adm_trn_course_user as cu')

        ->join('adm_mst_section as sec',function($join) use($parentChildAccount){
        $join->on('cu.section_id','sec.section_id');
        if(!empty($parentChildAccount))
        {
          $join->where(function($con) use($parentChildAccount){
          $con->whereIn('sec.academic_struct_id',$parentChildAccount)
          ->orWhereNull('sec.academic_struct_id');
          });
        }  
        })

        ->leftJoin('users','users.id','cu.user_id')
        ->where('cu.client_id',Auth::user()->client_id)
        ->where('cu.course_id',$id)
        ->groupBy('cu.section_id')
        ->select(['cu.course_user_id','cu.section_id'])
        ->selectRaw("GROUP_CONCAT(cu.user_id SEPARATOR ',') as teacher_id")->get();

      $this->data['title'] = __('adminstaticword.Sections');
      $this->data['custom_js'] = 'course_sections.js';
      $this->data['tab_content'] = view(view_admin.'.course.tabs.sections', $this->data)->render();
      return view(view_admin.'.course.form', $this->data);
    }
  }
 
  public function create_section(Request $request, $id)
  {
    $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);
    
    $this->data['id'] = $id;
    $this->data['row'] = $request->row;
    if(Auth::User()->client_id == 29)
    {
      $this->data['teachers'] = User::getUser(Auth::User()->client_id);
    }
    else
    {
      $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
    }
    
    $section_list = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y');

      if(!empty($parentChildAccount))
      {
        $section_list = $section_list->where(function($con) use($parentChildAccount){
        $con->whereIn('academic_struct_id',$parentChildAccount)
        ->orWhereNull('academic_struct_id');
        });
      } 



      $section_list = $section_list->get();
      
      $this->data['sections'] = $section_list;

    $formHtml = view(view_admin.'.course.tabs.form_section', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('course.create')]);
  }

  public function delete_section(Request $request, $id)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'section_id' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      } else {
        DB::beginTransaction();
        try {
          $data = SectionModel::findOrFail($request->section_id);
          if(CourseUser::where('client_id',Auth::user()->client_id)->where('section_id',$request->section_id)->exists())
          {
            DB::table('adm_tran_announcements')->where('client_id',Auth::user()->client_id)->where('course_id',$id)->where('section_id',$request->section_id)->delete();
            DB::table('adm_tran_course_student')->where('client_id',Auth::user()->client_id)->where('course_id',$id)->where('section_id',$request->section_id)->delete();
            CourseUser::where('client_id',Auth::user()->client_id)->where('section_id',$request->section_id)->delete();
          }
          Session::flash('success',trans('flash.Deleted',['module'=>__('adminstaticword.Course').' '.__('adminstaticword.Section')]));
          Session::flash('success_details',trans('flash.DeletedSuccessfully',['title'=>$data->name]));
          DB::commit();
          return redirect()->route('course.section', $id);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    }
  }

}
