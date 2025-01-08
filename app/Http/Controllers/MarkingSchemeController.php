<?php

namespace App\Http\Controllers;
use App\ExaminationNameModel;
use App\AssignExamStudentModel;
use App\Terms;
use App\UniversityProgramModel;
use App\ProgramModel;
use Auth;
use DB;
use DataTables;
use Route;
use Validator;
use Session;
use App\Course;
use App\CommonModel;
use App\RemarkSearchKeyModel;
use App\Models\MarkingScheme;
use App\Models\MarkingSchemeHeader;
use App\Models\MarkingSchemeCourse;

use Illuminate\Http\Request;

class MarkingSchemeController extends Controller
{
  public function index(Request $request){
      $this->data['marking_schemes'] = MarkingSchemeHeader::getMarkingScheme();
      //dd($this->data['marking_schemes']);
      return view(theme_admin.'.marking-scheme.index', $this->data);
  }

  public function create(Request $request, $id = null)
  {
    if ($request->isMethod('post')) {
      //dd($request->all());
      $validator = Validator::make($request->all(), [
        'name' => 'required',
        'cards' => 'required',
        'cards.*.type' => 'required',
        'cards.*.weightage' => 'required',
        'cards.*.examination_name_id' => 'required_if:cards.*.type,e',
        'cards.*.custom_name' => 'required_if:cards.*.type,c',
      ]);

      // Check if the name already exists for the current client
      $duplicate = MarkingSchemeHeader::where('client_id', Auth::user()->client_id);
      if($request->gc_marking_scheme_header_id){

        $duplicate = $duplicate->where('name', 'like', '%' . $request->name . '%')->where('gc_marking_scheme_header_id','!=', $request->gc_marking_scheme_header_id);
      } else {
        $duplicate = $duplicate->where('name', 'like', '%' . $request->name . '%');
      }
      

      $duplicate = $duplicate->exists();
      //dd($duplicate);

      if ($duplicate) {
          $validator->after(function ($validator) {
              $validator->errors()->add('name', 'Name already exists.');
          });
      }

      if ($validator->fails()) {
        if ($request->ajax()) {
          return response()->json(['errors' => $validator->errors()->all()]);
        } else {
          return redirect()->back()->withErrors($validator)->withInput();
        }
      }

      DB::beginTransaction();
      try {
          // Insert / Update marking scheme header
          if($request->gc_marking_scheme_header_id){
            $markingSchemeHeader = MarkingSchemeHeader::findOrFail($request->gc_marking_scheme_header_id);
            $markingSchemeHeader->update([
                'name' => $request->name,
                'updated_by' => Auth::user()->id,
            ]);

          // Delete existing data //
          $deleteMC = MarkingScheme::where('gc_marking_scheme_header_id', $request->gc_marking_scheme_header_id)->delete();
          } else {
            $markingschemeHeader = MarkingSchemeHeader::create([
              'name' => $request->name,
              'client_id' => Auth::user()->client_id,
              'created_by' => Auth::user()->id,
            ]);
          }
          

          $card_data=json_decode($request->cards);
          // Insert marking scheme details (cards)
          foreach ($card_data as $card) {
            $markingschemeData = [
              'gc_marking_scheme_header_id' => isset($request->gc_marking_scheme_header_id) && $request->gc_marking_scheme_header_id != '' ? $request->gc_marking_scheme_header_id : $markingschemeHeader->gc_marking_scheme_header_id,
              'nevigate_type' => $card->type,
              'weightage' => $card->weightage,
              'client_id' => Auth::user()->client_id,
              'created_by' => Auth::user()->id,
            ];

            if ($card->type === 'e') {
                $markingschemeData['examination_name_id'] = $card->examination_name_id;
            } elseif ($card->type === 'c') {
                $markingschemeData['custom_name'] = $card->custom_name;
            }
            MarkingScheme::create($markingschemeData);
          }

          DB::commit();
          //return redirect()->route('grading-certificate.marking-scheme')->with('success', 'Marking scheme created successfully.');
          if($request->gc_marking_scheme_header_id){
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Grading_Scheme')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$request->name])]);
          }else{
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Grading_Scheme')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->name])]);
          }

      } catch (\Exception $e) {
          DB::rollback();
          return response()->json([
              'status' => false,
              'message' => 'An error occurred: ' . $e->getMessage(),
          ], 500);
      }
    }
    if($id != null){
      $this->data['id'] = $id;
      $this->data['markingSchemeHeader'] = MarkingSchemeHeader::findOrFail($id);
      $this->data['markingScheme'] = MarkingScheme::where('gc_marking_scheme_header_id', $id)->select('adm_tran_gc_marking_scheme.*')->selectRaw('SUM(adm_tran_gc_marking_scheme.weightage) OVER () as total_weightage')->get();
      //dd($this->data['markingScheme']);
    }
    $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();
    return view(theme_admin . '.marking-scheme.create', $this->data);
  }


  public function edit(Request $request, $id)
  {
    if ($request->isMethod('post')) {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'cards' => 'required',
        ]);

        if (MarkingSchemeHeader::where('client_id', Auth::user()->client_id)
            ->where('name', $request->name)
            ->where('gc_marking_scheme_header_id', '!=', $id)
            ->exists()
        ) {
            $validator->after(function ($validator) {
                $validator->errors()->add('name', 'Name already exists.');
            });
        }

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()->all()]);
            } else {
                return redirect()->back()->withErrors($validator)->withInput();
            }
        }

        DB::beginTransaction();
        try {
            // Update marking scheme header
            $markingSchemeHeader = MarkingSchemeHeader::findOrFail($id);
            $markingSchemeHeader->update([
                'name' => $request->name,
                'updated_by' => Auth::user()->id,
            ]);

            // Get existing schemes
            $existingSchemes = MarkingScheme::where('gc_marking_scheme_header_id', $id)->get();
            $cards = json_decode($request->cards);
            
            // Loop through each card (both existing and new)
            foreach ($cards as $card) {
              $markingschemeData = [
                'nevigate_type' => $card->type,
                'weightage' => $card->weightage,
                'gc_marking_scheme_header_id' => $id,
                'client_id' => Auth::user()->client_id,
              ];
          
              if ($card->type === 'e') {
                  $markingschemeData['examination_name_id'] = $card->examination_name_id;
              } elseif ($card->type === 'c') {
                  $markingschemeData['custom_name'] = $card->custom_name;
              }
          
              if (isset($card->id)) {
                  $existingScheme = $existingSchemes->where('tran_gc_marking_scheme_id', $card->id)->first();
                  if ($existingScheme) {
                    $markingschemeData['updated_by'] = Auth::user()->id;
                    MarkingScheme::update($markingschemeData);
                  }
              } else {
                  $markingschemeData['created_by'] = Auth::user()->id;
                  MarkingScheme::create($markingschemeData);
              }
          }
          

            DB::commit();
            return redirect()->route('grading-certificate.marking-scheme')
                ->with('success', 'Marking scheme updated successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }

    // Load edit view with existing data
    $markingSchemeHeader = MarkingSchemeHeader::findOrFail($id);
    $markingScheme = MarkingScheme::where('gc_marking_scheme_header_id', $id)->get();
    $exam_name = ExaminationNameModel::getClientExaminationName();

    return view(theme_admin . '.marking-scheme.edit', [
        'markingSchemeHeader' => $markingSchemeHeader,
        'markingScheme' => $markingScheme,
        'exam_name' => $exam_name,
        'id' => $id,
    ]);
  }

  public function course_apply(Request $request, $mch_id, $type=null)
  {

      $assignedcoursescount = MarkingSchemeCourse::where('gc_marking_scheme_header_id', $mch_id)->count();

      if($request->ajax()) {
        if($type == 'new')
        {
          $courses = new Course;
          
          $courses = $courses->join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
                            ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                            ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                            ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                            ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
                            
                            ->where('courses.client_id', '=' , Auth::User()->client_id)
                            ->where('adm_trn_term.is_active','y')
                            ->whereNotIn('courses.id', function ($query) use ($mch_id) {
                              $query->select('course_id')
                                  ->from('adm_gc_marking_scheme_course')
                                  ->where('gc_marking_scheme_header_id', $mch_id);
                            })                      
                            ->groupBy('courses.id');
            
            if($request->input('term_id'))
            {
              $courses = $courses->where('courses.term_id',$request->input('term_id'));
            }
            if($request->input('university_program_id'))
            {
              $courses = $courses->where('upc.university_program_id',$request->input('university_program_id'));
            }
            if($request->input('program_id'))
            {
              $courses = $courses->where('courses.program_id',$request->input('program_id'));
            }
            
            $programs = $courses->selectRaw('courses.id as id, courses.course_code as code, courses.title as name, up.name as university_program,p.name as semester');
            
            return DataTables::of($programs)
                  ->make(true);
         }
        else
        {
  
          $assignedcourses = new MarkingSchemeCourse;
          
          $assignedcourses = $assignedcourses->join('courses','courses.id','adm_gc_marking_scheme_course.course_id')
                            ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                            ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                            ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                            ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
                            //->leftJoin('users as u','cu.user_id','u.id')
                            
                            ->where('adm_gc_marking_scheme_course.client_id', '=' , Auth::User()->client_id)
                            ->where('adm_gc_marking_scheme_course.gc_marking_scheme_header_id', '=' , $mch_id)
                            ->groupBy('adm_gc_marking_scheme_course.gc_marking_scheme_course_id');
            
            $programs = $assignedcourses->selectRaw('adm_gc_marking_scheme_course.gc_marking_scheme_course_id as id, courses.course_code as code, courses.title as name, up.name as university_program,p.name as semester');
            return DataTables::of($programs)
                  ->make(true);
        }        
  
        return response()->json($records);
      }
      
      $this->data['mc_details'] = MarkingScheme::getMarschemeDetails($mch_id);
      $this->data['dt_ajax_url'] = route('grading-certificate.marking-scheme.course_apply',[$mch_id,'assing']);
      $this->data['dt_ajax_url_new'] = route('grading-certificate.marking-scheme.course_apply',[$mch_id,'new']);

      $courseCount = DB::table('adm_gc_marking_scheme_course')
      ->where('is_active', 'y') // Filter for active courses
        ->count();

      $this->data['active'] = $courseCount ? 'assing' : 'new';
      $this->data['assignedcoursescount'] = $assignedcoursescount;
      $this->data['semester'] = ProgramModel::getClientProgram();
      $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
      $this->data['programs'] = ProgramModel::getClientProgram();
      $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
      $this->data['mch_id'] = $mch_id;

      return view(theme_admin . '.marking-scheme.apply_course', $this->data);
  }

  public function remove_course(Request $request, $mch_id)
  {
    $courses = MarkingSchemeCourse::where('gc_marking_scheme_header_id', $mch_id)
        ->get();
      $formHtml = view(theme_admin.'.marking-scheme.remove-form',
        [
          'mch_id' => $mch_id,
          'courses' => $courses,
          'action' => route('grading-certificate.marking-scheme.course_delete', $mch_id)
        ]
      )->render();

      return response()->json(['html' => $formHtml]);
      // return \Response::json(['html'=>$formHtml, 'action'=>route('grading-certificate.marking-scheme.course_remove')]);
  }

  public function delete_scheme(Request $request)
  {
      $formHtml = view(theme_admin.'.marking-scheme.delete-form')->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('grading-certificate.marking-scheme.delete_scheme')]);
  }

  public function assign_course(Request $request,$mch_id)
  {
    $this->data['mch'] = MarkingSchemeHeader::where('gc_marking_scheme_header_id',$mch_id)->first();
    if($request->isMethod('post')) {
      //dd($request->all());
      $validator = Validator::make($request->all(), [
        'gc_marking_scheme_header_id' => 'required',
        'course_id' => 'required|array|min:1',
      ]);

      $courseIds = $request->course_id ?? [];

      if ($validator->fails()) {
        if($request->ajax())
        {
          return response()->json(['error' => $validator->errors()->all()]);
        }
        else
        {
          return redirect()->back()->withErrors($validator)->withInput();
        }
      }
      DB::beginTransaction();
      try {
        $course_id_array = $request->input('course_id');
        foreach ($course_id_array as $key => $value) {
          $courseSubject[]=[
            'gc_marking_scheme_header_id'=>$request->input('gc_marking_scheme_header_id'),
            'course_id'=>$value,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];
        }
        $MarkingSchemeCourseId = MarkingSchemeCourse::insert($courseSubject);
        if($MarkingSchemeCourseId)
        {
          DB::commit();
          if($request->ajax()) {
            return true;
          }
          else {
            $text_course = count($course_id_array)>1 ? __('adminstaticword.Courses') : __('adminstaticword.Course');
            Session::flash('success',trans('flash.Assigned',['module'=>'Course']));
            Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>count($course_id_array).' '.$text_course]));
            return redirect(Route('grading-certificate.marking-scheme.course_apply',[$mch_id]));
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('grading-certificate.marking-scheme.course_apply',[$mch_id]));
        }
      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('grading-certificate.marking-scheme.course_apply', [$mch_id]));
      }
    }
    else
    {
			return redirect()
			->back();
    }
  }

  // public function delete_courses(Request $request, $mch_id)
  // {
  //   if($request->isMethod('post')) {
  //     $validator = Validator::make($request->all(), [
  //         'course_id' => 'required|array|min:1',
  //     ]);

  //     if ($validator->fails()) {
  //       if($request->ajax())
  //       {
  //         return response()->json(['error' => $validator->errors()->all()]);
  //       }
  //       else
  //       {
  //         return redirect()->back()->withErrors($validator)->withInput();
  //       }
  //     }

  //     DB::beginTransaction();
  //     try {
  //         $deleted = MarkingSchemeCourse::where('gc_marking_scheme_header_id', $mch_id)
  //             ->whereIn('course_id', $request->course_id)
  //             ->delete();

  //         if ($deleted) {
  //           DB::commit();
  //           if($request->ajax()) {
  //             return true;
  //           }   
  //           else {
  //             // $text_course = count($course_id_array)>1 ? __('adminstaticword.Courses') : __('adminstaticword.Course');
  //             Session::flash('success',trans('flash.Assigned',['module'=>'Course']));
  //             Session::flash('success_details',trans('flash.DeletedSuccessfully',['title'=>'Course']));
  //             return redirect(Route('grading-certificate.marking-scheme.course_apply',[$mch_id, 'new']));
  //           }         
  //         } 
  //         else {
  //             // DB::rollBack();
  //             // return response()->json(['success' => false, 'message' => 'Failed to delete courses.']);
  //             Session::flash('error',trans('flash.DeleteErorr'));
  //             return redirect(Route('grading-certificate.marking-scheme.course_apply',[$mch_id, 'new']));
  //         }
  //     } catch (\Throwable $e) {
  //         DB::rollBack();
  //         Session::flash('error',trans('flash.AddErorr'));
  //       return redirect(Route('grading-certificate.marking-scheme.course_apply', [$mch_id, 'new']));
  //         //return response()->json(['success' => false, 'message' => 'An error occurred.']);
  //     }
  //   } 
  //   else
  //   {
	// 		return redirect()
	// 		->back();
  //   }
  // }

  // public function delete_courses(Request $request, $mch_id)
  // {
  //     $validator = Validator::make($request->all(), [
  //         'course_id' => 'required|array|min:1',
  //     ]);

  //     if ($validator->fails()) {
  //         return response()->json(['success' => false, 'message' => $validator->errors()->first()]);
  //     }

  //     DB::beginTransaction();
  //     try {
  //         $deleted = MarkingSchemeCourse::where('gc_marking_scheme_header_id', $mch_id)
  //             ->whereIn('course_id', $request->course_id)
  //             ->delete();
          
  //         if ($deleted) {
  //             DB::commit();
  //             return response()->json(['success' => true, 'message' => 'Selected courses deleted successfully.']);
  //         } else {
  //             DB::rollBack();
  //             return response()->json(['success' => false, 'message' => 'Failed to delete courses.']);
  //         }
  //     } catch (\Throwable $e) {
  //         DB::rollBack();
  //         return response()->json(['success' => false, 'message' => 'An error occurred.']);
  //     }
  // }

//   public function delete_courses(Request $request, $mch_id)
// {
//     // Validate the incoming request
//     $validator = Validator::make($request->all(), [
//         'course_id' => 'required|array|min:1',
//     ]);

//     if ($validator->fails()) {
//         return response()->json([
//             'success' => false,
//             'message' => $validator->errors()->first(),
//         ]);
//     }

//     try {
//         // Use a transaction to ensure data consistency
//         DB::transaction(function () use ($request, $mch_id) {
//             MarkingSchemeCourse::where('gc_marking_scheme_header_id', $mch_id)
//                 ->whereIn('course_id', $request->course_id)
//                 ->delete();
//         });

//         // Return success response
//         return response()->json([
//             'success' => true,
//             'message' => 'Selected courses deleted successfully.',
//         ]);
//     } catch (\Exception $e) {
//         // Handle exceptions and rollback automatically
//         return response()->json([
//             'success' => false,
//             'message' => 'An error occurred while deleting courses: ' . $e->getMessage(),
//         ]);
//     }
// }

  // public function delete_courses(Request $request, $mch_id)
  // {
  //     $validator = Validator::make($request->all(), [
  //         'gc_marking_scheme_course_id' => 'required|array|min:1',
  //     ]);

  //     if ($validator->fails()) {
  //         return response()->json([
  //             'success' => false,
  //             'message' => $validator->errors()->first(),
  //         ]);
  //     }

  //     try {
  //         $coursesToDelete = MarkingSchemeCourse::where('gc_marking_scheme_header_id', $mch_id)
  //             ->whereIn('gc_marking_scheme_course_id', $request->gc_marking_scheme_course_id)
  //             ->get();

  //         if ($coursesToDelete->isEmpty()) {
  //             return response()->json([
  //                 'success' => false,
  //                 'message' => 'No matching courses found to delete.',
  //             ]);
  //         }

  //         // Perform the deletion
  //         MarkingSchemeCourse::where('gc_marking_scheme_header_id', $mch_id)
  //             ->whereIn('gc_marking_scheme_course_id', $request->gc_marking_scheme_course_id)
  //             ->delete();

  //         return response()->json([
  //             'success' => true,
  //             'message' => 'Selected courses deleted successfully.',
  //         ]);
  //     } catch (\Exception $e) {
  //         return response()->json([
  //             'success' => false,
  //             'message' => 'An error occurred: ' . $e->getMessage(),
  //         ]);
  //     }
  // }

  public function delete_courses(Request $request, $mch_id)
{
    // Validate the incoming request
    $validator = Validator::make($request->all(), [
        'gc_marking_scheme_course_id' => 'required|array|min:1',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    DB::beginTransaction();
    try {
        // Fetch courses to delete
        // $coursesToDelete = MarkingSchemeCourse::where('gc_marking_scheme_header_id', $mch_id)
        //     ->whereIn('gc_marking_scheme_course_id', $request->gc_marking_scheme_course_id)
        //     ->get();

        $coursesToDelete = MarkingSchemeCourse::whereIn('gc_marking_scheme_course_id', $request->gc_marking_scheme_course_id) 
                          ->get();

        if ($coursesToDelete->isEmpty()) {
            Session::flash('error', 'No matching courses found to delete.');
            return redirect(Route('grading-certificate.marking-scheme.course_apply', [$mch_id]));
        }

        //dd($coursesToDelete);

        // Perform the deletion
        $deleted = MarkingSchemeCourse::whereIn('gc_marking_scheme_course_id', $request->gc_marking_scheme_course_id)
            ->delete();

        if ($deleted) {
            DB::commit();
            Session::flash('success', 'Selected courses deleted successfully.');
            return redirect(Route('grading-certificate.marking-scheme.course_apply', [$mch_id]));
        } else {
            DB::rollBack();
            Session::flash('error', 'Failed to delete selected courses.');
            return redirect(Route('grading-certificate.marking-scheme.course_apply', [$mch_id]));
        }
    } catch (\Throwable $e) {
      dd($e);
        DB::rollBack();
        Session::flash('error', 'An error occurred: ' . $e->getMessage());
        return redirect(Route('grading-certificate.marking-scheme.course_apply', [$mch_id]));
      }
}


}