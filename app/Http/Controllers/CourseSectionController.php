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
use App\UniversityProgramModel;
use App\CourseSectionUnprogramModel;
use App\Models\ActivityLog;

class CourseSectionController extends Controller
{
  public function section(Request $request, $id)
  {
    if($request->ajax()) 
    {
      try {
        $course_sections =  DB::table('adm_trn_course_user as cu')
                              ->select(
                                'cu.course_user_id',
                                'cu.section_id',
                                'sec.name as section_name',
                                DB::raw('GROUP_CONCAT(DISTINCT CONCAT(u.fname, " ", u.lname) SEPARATOR ",") AS teacher_names'),
                                DB::raw('GROUP_CONCAT(DISTINCT up.name SEPARATOR ",") AS university_program_names')
                              )
                              ->join('adm_mst_section as sec','cu.section_id','sec.section_id')
                              ->leftJoin('users as u','u.id','cu.user_id')
                              ->leftJoin('adm_mst_university_program as up','up.university_program_id','cu.university_program_id')
                              ->where('cu.course_id',$id)
                              ->groupBy('cu.section_id','cu.university_program_id')
                              ->get();
        return DataTables::of($course_sections)
          ->addIndexColumn()
          ->addColumn('action', function($row) use ($id) {
							$btn = '';
							if(permissionCheck(['course_section_edit','course_section_delete','All Permission'])) {
								$btn = '<div class="d-inline-block">
													<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
													<div class="dropdown-menu dropdown-menu-end m-0">';
													if(permissionCheck(['course_section_delete','All Permission'])){
														$btn .= '
																	<form class="form-delete" id="form_delete_'.$row->course_user_id.'" data-title="'.$row->section_id.'" action="'.route("course.delete_section",$id).'" method="post">
																	'.csrf_field().'
                                  <input type="hidden" name="section_id" value="'.$row->section_id.'">
																	<button type="submit" class="dropdown-item text-danger">Delete</button>
																	</form>';
													}
								$btn .= '</div>
												</div>';
								if(permissionCheck(['course_section_edit','All Permission'])){
									$btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Term').'"><i class="text-primary ti ti-pencil"></i></a>';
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
      $syncSetting = DB::table('adm_client_settings_value')->where('client_id', Auth::user()->client_id)->first();      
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
        // try {
        //   $course = Course::find($id); //Get Course Details
        //   $term_id = $course->term_id;
        //   $data = SectionModel::findOrFail($request->section_id); //Get Section Details
          
        //   $course_section =  CourseUser::where('client_id', Auth::user()->client_id)
        //                                 ->where('course_id',$id)
        //                                 ->where('section_id',$request->section_id);

        //   $program_section =  CourseSectionUnprogramModel::join('adm_mst_university_program as up','up.university_program_id','adm_trn_course_section_unprogram.university_program_id')
        //                                 ->where('adm_trn_course_section_unprogram.client_id', Auth::user()->client_id)
        //                                 ->where('adm_trn_course_section_unprogram.course_id',$id)
        //                                 ->where('adm_trn_course_section_unprogram.section_id',$request->section_id); 


        //   $section_as_program =   DB::table('adm_mst_section as s')
        //   ->join('adm_mst_university_program as up', 'up.name', 'LIKE', DB::raw('s.name'))
        //   ->join('adm_trn_course_section_unprogram as csup', function ($join) use($id) {
        //   $join->on('up.university_program_id', '=', 'csup.university_program_id')
        //   ->where('csup.course_id', '=', $id);
        //   })
        //   ->where('s.section_id', $request->section_id)
        //   ->select('s.*');                    

        //   if(!empty($parentChildAccount))
        //   {
        //     $program_section = $program_section->where(function($con) use($parentChildAccount){
        //                       $con->whereIn('up.academic_struct_id',$parentChildAccount)
        //                       ->orWhereNull('up.academic_struct_id');
        //                     });
        //   }                             

        //   if(isset($request->mode) && $request->mode=='edit')
        //   {
        //     //Get All Available Teacher ID to an array
        //     $availableTeachers = $course_section->pluck('user_id')->toArray();

        //     //Delete Teachers who are removed while editing
        //     foreach($availableTeachers as $availableTeacher)
        //     {
        //       if(!in_array($availableTeacher, $request->teacher_id)) 
        //       {
        //         CourseUser::where('client_id', Auth::user()->client_id)->where('course_id',$id)->where('section_id',$request->section_id)->where('user_id', $availableTeacher)->delete();
        //       }
        //     }

           

       
        //     //Get All Available Teacher ID to an array
        //     $availablePrograms = $program_section->pluck('adm_trn_course_section_unprogram.university_program_id')->toArray();

        //     //Delete Teachers who are removed while editing
          

        //       foreach($availablePrograms as $availableProgram)
        //       {
                
        //         if(!empty($request->program_id))
        //         {
        //           if(!in_array($availableProgram, $request->program_id)) 
        //           {
        //             CourseSectionUnprogramModel::where('client_id', Auth::user()->client_id)->where('course_id',$id)->where('section_id',$request->section_id)->where('university_program_id', $availableProgram)->delete();
        //           }
        //         }
        //         else
        //         {
        //           CourseSectionUnprogramModel::where('client_id', Auth::user()->client_id)->where('course_id',$id)->where('section_id',$request->section_id)->where('university_program_id', $availableProgram)->delete();
        //         }
        //       }
        //   }
        //   else
        //   {
        //     if($course_section->exists() || $program_section->exists() || $section_as_program->exists())
        //     {
        //       //Duplicate Section Restriction for same course
        //       return redirect()->back()->withErrors('Section ('.$data->name.') already exists in this course');
        //     }
        //   }
        //   $input = [];
        //   //Get All Available Teacher ID to an array
        //     $availableTeachers = CourseUser::where('client_id', Auth::user()->client_id)
        //                                    ->where('course_id',$id)
        //                                     ->where('section_id',$request->section_id)
        //                                     ->pluck('user_id')->toArray();
        //   foreach($request->teacher_id as $teacher_id)
        //   {
            

        //     //Check Teacher are avaialable into section or not
        //     if(!in_array($teacher_id, $availableTeachers))
        //     {
        //       $input[] = array(
        //         'course_id'   => $id,
        //         'section_id'  => $request->section_id,
        //         'term_id'     => $term_id,
        //         'user_id'     => $teacher_id,
        //         'created_by'  => Auth::User()->id,
        //         'client_id'   => Auth::User()->client_id
        //       );
        //     }
        //   }

        //   if($input) CourseUser::insert($input);

        //   //Get All Available university program ID to an array
        //   $availableTeachers = CourseSectionUnprogramModel::join('adm_mst_university_program as up','up.university_program_id','adm_trn_course_section_unprogram.university_program_id')->where('adm_trn_course_section_unprogram.client_id', Auth::user()->client_id)
        //                                    ->where('adm_trn_course_section_unprogram.course_id',$id)
        //                                     ->where('adm_trn_course_section_unprogram.section_id',$request->section_id);
                                            

        //   if(!empty($parentChildAccount))
        //   {
        //     $availableTeachers = $availableTeachers->where(function($con) use($parentChildAccount){
        //                       $con->whereIn('up.academic_struct_id',$parentChildAccount)
        //                       ->orWhereNull('up.academic_struct_id');
        //                     });
        //   }

        //   $availableTeachers = $availableTeachers->pluck('adm_trn_course_section_unprogram.university_program_id')->toArray();

        //   $pinput = array();
        //   //dd($availableTeachers);                                  
        //   if(!empty($request->program_id))
        //   {

                                        
        //     foreach($request->program_id as $program_id)
        //     {
              

        //       //Check Teacher are avaialable into section or not
        //       if(!in_array($program_id, $availableTeachers))
        //       {


        //         $allreadyDataExisitothersection = CourseSectionUnprogramModel::where('course_id',$id)->where('university_program_id',$program_id);

        //         $section_id = $request->section_id;

        //         $allreadyDatasectionprogram = DB::table('adm_mst_section as s')
        //         ->join('adm_mst_university_program as up', 'up.name', 'LIKE', DB::raw('s.name'))
        //         ->join('adm_trn_course_user as cu', function ($join) use($id,$section_id) {
        //         $join->on('cu.section_id', '=', 's.section_id')
        //         ->where('cu.section_id','!=',$section_id)
        //         ->where('cu.course_id', '=', $id);
        //         })
        //         ->where('up.university_program_id', $program_id)
        //         ->select('s.*');

        //         if($allreadyDataExisitothersection->exists() || $allreadyDatasectionprogram->exists() )
        //         {
        //           //Duplicate Section Restriction for same course
        //           return redirect()->back()->withErrors('Section ('.$data->name.') already exists in this course');
        //         }


        //         $pinput[] = array(
        //           'course_id'   => $id,
        //           'section_id'  => $request->section_id,
        //           'term_id'     => $term_id,
        //           'university_program_id'     => $program_id,
        //           'created_by'  => Auth::User()->id,
        //           'client_id'   => Auth::User()->client_id
        //         );
        //       }
        //     }
        //     ////dd($pinput);
            
        //     if($pinput) CourseSectionUnprogramModel::insert($pinput);
        //     //DB::commit();
        //   }

        //   //dd(123);
        //   if(isset($request->mode) && $request->mode=='edit')
        //   {
        //     Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Section')]));
        //     Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$data->name]));
        //   }
        //   else
        //   {
        //     Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Section')]));
        //     Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$data->name]));
        //   }
        //   DB::commit();
        //   return redirect()->route('course.section', $id);
        // }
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

      $syncSetting = DB::table('adm_client_settings_value')->where('client_id', Auth::user()->client_id)->first();  
      // sabir da     
      $this->data['syncSetting'] = $syncSetting;
      $formHtml = view(theme_admin.'.course.tabs.form_section', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('course.create_section',$id)]);
    }    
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
          if(CourseUser::where('client_id',Auth::user()->client_id)->where('section_id',$request->section_id)->where('course_id',$id)->exists()) // deleted code (by sabir) revert back from previous pushed by satyajit - AMIT
          {
            if(DB::table('adm_tran_course_student')->where('client_id',Auth::user()->client_id)->where('course_id',$id)->where('section_id',$request->section_id)->exists())
            {
              return redirect()->back()->withErrors('You cannot delete this section. Students are already assigned');
            }
            if(DB::table('adm_tran_course_structure')->where('course_id',$id)->where('section_id',$request->section_id)->exists())
            {
              return redirect()->back()->withErrors('You cannot delete this section. Course Contents are already mapped');
            }
            if(DB::table('adm_tran_routine_header')
              ->join('adm_tran_routine_header_section as  rhs','rhs.routine_header_id','adm_tran_routine_header.routine_header_id')
              ->where('adm_tran_routine_header.client_id',Auth::user()->client_id)->where('adm_tran_routine_header.course_id',$id)->where('rhs.section_id',$request->section_id)
              ->where('adm_tran_routine_header.is_deleted','n')
              ->exists())
            {
              return redirect()->back()->withErrors('You cannot delete this section. Classes are already mapped');
            }
            DB::table('adm_tran_announcements')->where('client_id',Auth::user()->client_id)->where('course_id',$id)->where('section_id',$request->section_id)->delete();
            
            //CourseUser::where('client_id',Auth::user()->client_id)->where('section_id',$request->section_id)->delete();

            CourseUser::where('client_id',Auth::user()->client_id)->where('course_id',$id)->where('section_id',$request->section_id)->delete(); // deleted code (by sabir) revert back from previous pushed by satyajit - AMIT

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
