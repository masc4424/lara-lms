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
use App\Course;
use App\CommonModel;
use Validator;
use App\RemarkSearchKeyModel;
use App\Models\MarkingScheme;
use App\Models\MarkingSchemeHeader;

use Illuminate\Http\Request;

class MarkingSchemeController extends Controller
{
  public function index(Request $request){
      $this->data['marking_schemes'] = MarkingSchemeHeader::getMarkingScheme();
      //dd($this->data['marking_schemes']);
      return view(theme_admin.'.marking-scheme.index', $this->data);
  }

  public function create(Request $request)
  {
    if ($request->isMethod('post')) {
      // dd($request->all());
      $validator = Validator::make($request->all(), [
        'name' => 'required',
        'cards' => 'required',
        'cards.*.type' => 'required',
        'cards.*.weightage' => 'required',
        'cards.*.examination_name_id' => 'required_if:cards.*.type,e',
        'cards.*.custom_name' => 'required_if:cards.*.type,c',
      ]);

      // Check if the name already exists for the current client
      if (MarkingSchemeHeader::where('client_id', Auth::user()->client_id)
          ->where('name', 'like', '%' . $request->name . '%')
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
          // Insert marking scheme header
          $markingschemeHeader = MarkingSchemeHeader::create([
              'name' => $request->name,
              'client_id' => Auth::user()->client_id,
              'created_by' => Auth::user()->id,
          ]);

          $card_data=json_decode($request->cards);
          // Insert marking scheme details (cards)
          foreach ($card_data as $card) {
            $markingschemeData = [
              'gc_marking_scheme_header_id' => $markingschemeHeader->gc_marking_scheme_header_id,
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
          return redirect()->route('grading-certificate.marking-scheme')->with('success', 'Marking scheme created successfully.');
      } catch (\Exception $e) {
        dd($e);
          DB::rollback();
          return response()->json([
              'status' => false,
              'message' => 'An error occurred: ' . $e->getMessage(),
          ], 500);
      }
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

          // Check if the name already exists for the current client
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

              $existingSchemes = MarkingScheme::where('gc_marking_scheme_header_id', $id)->get();
              $cards = json_decode($request->cards);
              
              $updatedSchemeIds = [];
              
              // Update existing records or create new ones
              foreach ($cards as $index => $card) {
                  $markingschemeData = [
                      'nevigate_type' => $card->type,
                      'weightage' => $card->weightage,
                      'updated_by' => Auth::user()->id,
                  ];

                  if ($card->type === 'e') {
                      $markingschemeData['examination_name_id'] = $card->examination_name_id;
                  } elseif ($card->type === 'c') {
                      $markingschemeData['custom_name'] = $card->custom_name;
                  }

                  // If we have an existing scheme at this index, update it
                  if (isset($existingSchemes[$index])) {
                      // Update existing scheme
                      $existingSchemes[$index]->update($markingschemeData);
                      $updatedSchemeIds[] = $existingSchemes[$index]->tran_gc_marking_scheme_id; 
                  } else {
                      // Create new record for additional cards
                      $markingschemeData['gc_marking_scheme_header_id'] = $id;
                      $markingschemeData['client_id'] = Auth::user()->client_id;
                      $markingschemeData['created_by'] = Auth::user()->id;
                      $newScheme = MarkingScheme::create($markingschemeData);
                      $updatedSchemeIds[] = $newScheme->tran_gc_marking_scheme_id; 
                  }
              }

              // Commit transaction
              DB::commit();

              // Return success response
              return redirect()->route('grading-certificate.marking-scheme')
                  ->with('success', 'Marking scheme updated successfully.');
          } catch (\Exception $e) {
              // Rollback transaction if error occurs
              DB::rollback();
              return response()->json([
                  'status' => false,
                  'message' => 'An error occurred: ' . $e->getMessage(),
              ], 500);
          }
      }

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

      if($request->ajax()) {
        if($type == 'new')
        {
          $courses = new Course;
          
          $courses = $courses->join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
                            ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                            ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                            ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                            ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
                            ->leftJoin('users as u','cu.user_id','u.id')
                            
                            ->where('courses.client_id', '=' , Auth::User()->client_id)
                            ->where('adm_trn_term.is_active','y')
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
  
          $assignedcourses = new Course;
          
          $assignedcourses = $assignedcourses->join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
                            ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                            ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                            ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                            ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
                            ->leftJoin('users as u','cu.user_id','u.id')
                            
                            ->where('courses.client_id', '=' , Auth::User()->client_id)
                            ->where('adm_trn_term.is_active','y')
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
  
        return response()->json($records);
      }

      $this->data['dt_ajax_url'] = route('grading-certificate.marking-scheme.course_apply',[$mch_id,'assing']);
      $this->data['dt_ajax_url_new'] = route('grading-certificate.marking-scheme.course_apply',[$mch_id,'new']);

      $courseCount = DB::table('adm_gc_marking_scheme_course')
      ->where('is_active', 'y') // Filter for active courses
        ->count();

      $this->data['active'] = $courseCount ? 'assing' : 'new';
      $this->data['semester'] = ProgramModel::getClientProgram();
      $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
      $this->data['programs'] = ProgramModel::getClientProgram();
      $this->data['terms'] = Terms::getActiveCourseRelatedTerms();

      return view(theme_admin . '.marking-scheme.apply_course', $this->data);
  }
  
  public function remove_course(Request $request)
  {
      $formHtml = view(theme_admin.'.marking-scheme.remove-form')->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('grading-certificate.marking-scheme.course_remove')]);
  }

  public function delete_scheme(Request $request)
  {
      $formHtml = view(theme_admin.'.marking-scheme.delete-form')->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('grading-certificate.marking-scheme.delete_scheme')]);
  }

}
