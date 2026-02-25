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
use App\CourseStudentModel;
use App\AnnouncementModel;
use App\UniversityProgramModel;
use App\CourseStructureModel;
use App\CourseSectionUnprogramModel;
use App\ClientSettingsValueModel;
use App\RoutineHeaderModel;
use App\Models\ActivityLog;

class CourseSectionController extends Controller
{
  public function section(Request $request, $id)
  {
    if($request->ajax()) 
    {
      try {
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $course_sections =  CourseUser::from('adm_trn_course_user as cu')
                              ->select(
                                'cu.course_user_id',
                                'cu.section_id',
                                'sec.name as section_name',
                                DB::raw('GROUP_CONCAT(DISTINCT CONCAT(u.fname, " ", u.lname) SEPARATOR ",") AS teacher_names'),
                                DB::raw('GROUP_CONCAT(DISTINCT u.email SEPARATOR ",") AS teacher_emails'),
                                DB::raw('GROUP_CONCAT(DISTINCT CONCAT(up.name, " (", up.code, ")") SEPARATOR ",") as university_program_names')
                              )
                              ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
                                  $join->on('cu.section_id', '=', 'sec.section_id');
                                    if(!empty($parentChildAccount))
                                    {
                                      $join->where(function($con) use($parentChildAccount){
                                        $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                                            ->orWhereNull('sec.academic_struct_id');
                                      });
                                    } 
                              })
                              ->leftJoin('users as u','u.id','cu.user_id')
                              ->leftjoin('adm_mst_university_program as up', function($join) use($parentChildAccount) {
                                  $join->on('up.university_program_id', '=', 'cu.university_program_id');
                      
                                    if(!empty($parentChildAccount))
                                    {
                      
                                      $join->whereIn('up.academic_struct_id',$parentChildAccount);
                      
                                      //$join->where(function($con) use($parentChildAccount){
                                      
                                            //->orWhereNull('cu.university_program_id');
                                      //});
                                    }
                              })
                              ->where('cu.course_id',$id)
                              ->where(function($con){
                                $con->WhereNotNull('up.university_program_id');
                                $con->orWhereNull('cu.university_program_id');
                              })
                              ->groupBy('cu.university_program_id','cu.section_id')
                              ->orderBy('university_program_names')
                              ->get();
        if(permissionCheck(['course_section_delete','All Permission'])){
          $course_section_delete = true;
        } else{
          $course_section_delete = false;
        }

        if(permissionCheck(['course_section_edit','All Permission'])){
          $course_section_edit = true;
        } else{
          $course_section_edit = false;
        }

        return DataTables::of($course_sections)
          ->addIndexColumn()
          ->addColumn('action', function($row) use ($id, $course_section_delete, $course_section_edit) {
							$btn = '';
							if($course_section_delete || $course_section_edit) {
								$btn = '<div class="d-inline-block">
													<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
													<div class="dropdown-menu dropdown-menu-end m-0">';
													if($course_section_delete){
														$btn .= '
																	<form class="form-delete" id="form_delete_'.$row->course_user_id.'" data-title="'.$row->section_name.'" action="'.route("course.delete_section",$id).'" method="post">
																	'.csrf_field().'
                                  <input type="hidden" name="course_user_id" value="'.$row->course_user_id.'">
																	<button type="submit" class="dropdown-item text-danger">Delete</button>
																	</form>';
													}
								$btn .= '</div>
												</div>';
								if($course_section_edit){
									$btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('course.update_section',[$id,$row->course_user_id]).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Course').' '.__('adminstaticword.Section').'"><i class="text-primary ti ti-pencil"></i></a>';
								}
							}
							return $btn;
						})
          ->rawColumns(['action'])
					->make(true);
      }
      catch(Exception $e) {
				return null;
			}
    }
    else 
    {
      $this->data['row'] = Course::find($id);
      $this->data['row']->title = $this->data['row']->title . ' (' . $this->data['row']->course_code . ')';

      $syncSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->first();      
      $this->data['syncSetting'] = $syncSetting;
      $this->data['title'] = __('adminstaticword.Sections');
      $this->data['custom_js'] = 'course_sections.js';
      $this->data['tab_content'] = view(theme_admin.'.course.tabs.sections', $this->data)->render();
      return view(theme_admin.'.course.form', $this->data);
    }
  }
 
  public function create_section(Request $request, $id)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'section_id' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        DB::beginTransaction();
        try {
          $course = Course::find($id);
          $term_id = $course->term_id;
          $program_id = $request->program_id ? $request->program_id : NULL;
          $teacher_ids = $request->teacher_id;
          $program_name = NULL;
          if($program_id) {
            $program = UniversityProgramModel::findOrFail($program_id);
            $program_name = $program->name;
          }

          $data = SectionModel::findOrFail($request->section_id);
          $course_section = CourseUser::where('client_id', Auth::user()->client_id)
                                      ->where('course_id', $id)
                                      ->where('section_id', $request->section_id)
                                      ->when($request->program_id, function ($q) use ($request) {
                                          return $q->where(function ($subQ) use ($request) {
                                              $subQ->where('university_program_id', $request->program_id)
                                                  ->orWhereNull('university_program_id');
                                          });
                                      });
          if(!$course_section->exists()) {
            $input = [];
            if($teacher_ids) {
              foreach($teacher_ids as $teacher_id)
              {
                $input[] = array(
                  'course_id'   => $id,
                  'section_id'  => $request->section_id,
                  'university_program_id' => $program_id,
                  'term_id'     => $term_id,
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
                'university_program_id' => $program_id,
                'term_id'     => $term_id,
                'user_id'     => NULL,
                'created_by'  => Auth::User()->id,
                'client_id'   => Auth::User()->client_id
              );
            }
            if($input) CourseUser::insert($input);
            DB::commit();

            if($request->program_id) {
              return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Section')]), 'success_details'=> $data->name.' Added with Program : '.$program_name]);
            } else {
              return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Section')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->name])]);
            }
          } else {
            if($request->program_id) {
              return \Response::json(['errors'=>$data->name.' already exists or exists with same program.']);
            } else {
              return \Response::json(['errors'=>$data->name.' already exists.']);
            }  
          }
        }
        
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    }
    else {
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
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
      /*university program*/
      $programs = UniversityProgramModel::where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id);
      if(!empty($parentChildAccount))
      {
        $programs = $programs->whereIn('adm_mst_university_program.academic_struct_id',$parentChildAccount);
      }
      
      $this->data['programs_list'] = $programs->select(['adm_mst_university_program.university_program_id','adm_mst_university_program.name', 'adm_mst_university_program.code'])->get();
    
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

      $syncSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->first();  
      // sabir da     
      $this->data['syncSetting'] = $syncSetting;
      $formHtml = view(theme_admin.'.course.tabs.form_section', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('course.create_section',$id)]);
    }    
  }

  public function update_section(Request $request, $id, $course_section_id)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'section_id' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $course_user = CourseUser::find($course_section_id);
          $course = Course::find($course_user->course_id);
          $term_id = $course->term_id;
          $section_id = $course_user->section_id;
          $program_id = $course_user->university_program_id ? $course_user->university_program_id : ($request->program_id ? $request->program_id : NULL);
          $teacher_ids = !empty($request->teacher_id) ? $request->teacher_id : [];
          $program_name = NULL;
          if($program_id) {
            $program = UniversityProgramModel::findOrFail($program_id);
            $program_name = $program->name;
          }
          $data = SectionModel::findOrFail($section_id);
          $input = [];

          //Get All Available Teacher ID to an array
          $availableTeachers = CourseUser::availableTeachersBySectionProgram($id,$section_id,$program_id);
          if(count($teacher_ids)>0)
          {
            //Delete Teachers who are removed while editing
            foreach($availableTeachers as $availableTeacher)
            {
              if(!in_array($availableTeacher, $teacher_ids)) 
              {
                CourseUser::where('client_id', Auth::user()->client_id)
                          ->where('course_id',$id)
                          ->where('section_id',$section_id)
                          ->when($program_id, function ($q) use ($program_id) {
                            return $q->where('university_program_id', $program_id);
                          })
                          ->where('user_id', $availableTeacher)
                          ->delete();
              }
            }
          }
          else
          {
            //Delete All Teachers who are removed while editing
            CourseUser::where('client_id', Auth::user()->client_id)
                          ->where('course_id',$id)
                          ->where('section_id',$section_id)
                          ->when($program_id, function ($q) use ($program_id) {
                            return $q->where('university_program_id', $program_id);
                          })
                          ->delete();
            $input[] = array(
              'course_id'   => $id,
              'section_id'  => $section_id,
              'university_program_id' => $program_id,
              'term_id'     => $term_id,
              'user_id'     => NULL,
              'created_by'  => Auth::User()->id,
              'client_id'   => Auth::User()->client_id
            );
          }
          if($program_id && !$course_user->university_program_id) {
            //Delete All Records who are removed while editing
            CourseUser::where('client_id', Auth::user()->client_id)
                          ->where('course_id',$id)
                          ->where('section_id',$section_id)
                          ->whereNULL('university_program_id')
                          ->delete();
          }

          //Get All Available Teacher ID to an array After Deletion
          $availableTeachers = CourseUser::availableTeachersBySectionProgram($id,$section_id,$program_id);
          if(count($teacher_ids)>0)
          {
            foreach($teacher_ids as $teacher_id)
            {
              if(!in_array($teacher_id, $availableTeachers)) 
              {
                $input[] = array(
                  'course_id'   => $id,
                  'section_id'  => $section_id,
                  'university_program_id' => $program_id,
                  'term_id'     => $term_id,
                  'user_id'     => $teacher_id,
                  'created_by'  => Auth::User()->id,
                  'client_id'   => Auth::User()->client_id
                );
              }
            }
          }
          if($input) CourseUser::insert($input);
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Section')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->name])]);

        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    }
    else {
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $this->data['id'] = $id;
      $this->data['row'] = CourseUser::find($course_section_id);
      $section_id = $this->data['row']->section_id;
      $program_id = $this->data['row']->university_program_id;
      $course_teachers =  CourseUser::where('client_id', Auth::user()->client_id)
                                   ->where('course_id',$id)
                                   ->where('section_id',$section_id)
                                   ->when($program_id, function ($q) use ($program_id) {
                                        return $q->where('university_program_id', $program_id);
                                    })
                                    ->pluck('user_id')->toArray();
      $this->data['course_teachers'] =  $course_teachers;
      if(Auth::User()->client_id == 29)
      {
        $this->data['teachers'] = User::getUser(Auth::User()->client_id);
      }
      else
      {
        $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
      }
      /*university program*/
      $programs = UniversityProgramModel::where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id);
      if(!empty($parentChildAccount))
      {
        $programs = $programs->whereIn('adm_mst_university_program.academic_struct_id',$parentChildAccount);
      }
      
      $this->data['programs_list'] = $programs->select(['adm_mst_university_program.university_program_id','adm_mst_university_program.name'])->get();
    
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

      $syncSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->first();  
      // sabir da     
      $this->data['syncSetting'] = $syncSetting;
      $formHtml = view(theme_admin.'.course.tabs.form_section_update', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('course.update_section',[$id, $course_section_id])]);
    }    
  }

  public function delete_section(Request $request, $id)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'course_user_id' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      } else {
        DB::beginTransaction();
        try {
          $course_user = CourseUser::find($request->course_user_id);
          $section_id = $course_user->section_id;
          $program_id = $course_user->university_program_id ? $course_user->university_program_id : NULL;
          $data = SectionModel::findOrFail($section_id);
          if(CourseUser::where('client_id',Auth::user()->client_id)->where('section_id',$section_id)->where('course_id',$id)->exists()) // deleted code (by sabir) revert back from previous pushed by satyajit - AMIT
          {
            if(CourseStudentModel::where('client_id',Auth::user()->client_id)->where('course_id',$id)->where('section_id',$section_id)->exists())
            {
              return \Response::json(['errors'=>'You cannot delete this section. Students are already aligned']);
            }
            if(CourseStructureModel::where('course_id',$id)->where('section_id',$section_id)->exists())
            {
              return \Response::json(['errors'=>'You cannot delete this section. Course Contents are already mapped']);
            }
            if(RoutineHeaderModel::join('adm_tran_routine_header_section as  rhs','rhs.routine_header_id','adm_tran_routine_header.routine_header_id')
              ->where('adm_tran_routine_header.client_id',Auth::user()->client_id)->where('adm_tran_routine_header.course_id',$id)->where('rhs.section_id',$section_id)
              ->where('adm_tran_routine_header.is_deleted','n')
              ->exists())
            {
              return \Response::json(['errors'=>'You cannot delete this section. Classes are already mapped']);
            }
            AnnouncementModel::where('client_id',Auth::user()->client_id)->where('course_id',$id)->where('section_id',$section_id)->delete();
            //Delete All Teachers who are removed while editing
            CourseUser::where('client_id', Auth::user()->client_id)
                          ->where('course_id',$id)
                          ->where('section_id',$section_id)
                          ->when($program_id, function ($q) use ($program_id) {
                            return $q->where('university_program_id', $program_id);
                          })
                          ->delete(); 
            // deleted code (by sabir) revert back from previous pushed by satyajit - AMIT
          }
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Course').' '.__('adminstaticword.Section')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$data->name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    }
  }

}
