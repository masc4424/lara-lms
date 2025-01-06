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

  public function course_apply(Request $request, $mch_id = null, $type=null)
  {
      $this->data['remark_search_key_list'] = RemarkSearchKeyModel::where('client_id',Auth::user()->client_id)->get();

      if($request->ajax()) {
        if($type == 'new')
        {
          // $examination_configuration_details = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();
          // $marks = $examination_configuration_details->question_marks ? $examination_configuration_details->question_marks : 100;
          //$marks = $examination_configuration_details->question_marks ? $examination_configuration_details->question_marks : null;
          $courses = new Course;
          
          $courses = $courses->join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
                            ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                            ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                            ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                            ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
                            ->leftJoin('users as u','cu.user_id','u.id')
                            
                            ->where('courses.client_id', '=' , Auth::User()->client_id)
                            ->where('adm_trn_term.is_active','y');
          
          if($request->input('term_id'))
          {
            $courses = new Course;
            
            $courses = $courses->join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
                              ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                              ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                              ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                              ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
                              ->leftJoin('users as u','cu.user_id','u.id')
                              
                              ->where('courses.client_id', '=' , Auth::User()->client_id)
                              ->where('adm_trn_term.is_active','y');
            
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
            
            $programs = $courses->selectRaw('courses.course_code as code, courses.title as name, up.name as university_program,p.name as semester');
            return DataTables::of($programs)
                      // ->addColumn('marks', function($row){
                      //     $btn = '<input type="text" class="form-control" name="weightage['.$row->question_id.']" value="'.$row->marks.'">';
    
    
                          
                      //     return $btn;
                      // })
                    //  ->addColumn('question', function($row){
                    //       $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db)).'</div>';
                          
                    //       return $btn;
                    //   })
                    // ->addColumn('action', function($row){
                    //     $btn = '<div class="d-inline-block">
                    //               <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                    //               <div class="dropdown-menu dropdown-menu-end m-0">
                    //                 <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->question_id.'" </a>
                    //                 <div class="dropdown-divider"></div>
    
                    //                 <a href="javascript:void(0);" class="dropdown-item form-open_question_show" data-action="'.route("ajax.viewQuestion",$row->question_id).'" data-title="'.__('adminstaticword.View').' '.__('adminstaticword.Question').'"><i class="text-primary ti ti-eye"></i> view Question</a>
    
                                  
                    //               </div>
                    //             </div>';
                        
                    //     return $btn;
                    // })
                  //  ->addColumn('question', function($row){
                  //       $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db)).'</div>';
                        
                  //       return $btn;
                  //   })
                  // ->addColumn('action', function($row){
                  //     $btn = '<div class="d-inline-block">
                  //               <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                  //               <div class="dropdown-menu dropdown-menu-end m-0">
                  //                 <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->question_id.'" </a>
                  //                 <div class="dropdown-divider"></div>
  
                  //                 <a href="javascript:void(0);" class="dropdown-item form-open_question_show" data-action="'.route("ajax.viewQuestion",$row->question_id).'" data-title="'.__('adminstaticword.View').' '.__('adminstaticword.Question').'"><i class="text-primary ti ti-eye"></i> view Question</a>
  
                                
                  //               </div>
                  //             </div>';
                      
                  //     return $btn;
                  // })
                  // ->rawColumns(['action','question','marks'])
                  ->make(true);
        }
        else
        {
  
  
  
  
        $examination_configuration_details = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();
  
  
  
  
        $questions = new QuestionModel;
        if($request->input('library_id'))
        {
          $library_id = $request->input('library_id');
          $questions = $questions->join('adm_trn_library_integrate_question as liq',function($join) use ($library_id){
            $join->on('liq.question_id','adm_tran_question.question_id')->where('liq.library_id',$library_id);
  
          });
        }
        $questions = $questions->Join('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id');
  
        $examination_configuration_id = $examination_configuration_details->examination_configuration_id;
        /*
        $questions = $questions->Join('adm_mst_examination_configuration as ec',function($join) use($examination_configuration_id){
          $join->on('ec.examination_name_id','tqt.examination_name_id')
          ->where('ec.examination_configuration_id',$examination_configuration_id);
        });
        */
  
      
  
        $questions = $questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id');
  
  
  
        $questions = $questions->leftJoin('adm_tran_examination_question as eq',function($join) use ($examination_id){
        $join->on('eq.question_id','adm_tran_question.question_id')->where('eq.examination_id',$examination_id);
        });
  
  
  
  
  
        $questions = $questions->whereNotNull('eq.question_id');
  
        $questions = $questions->where('eq.examination_configuration_details_id',$examination_configuration_details_id);
  
  
        if($request->input('question_difficulty_id'))
        {
          $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
        }
  
        if($request->input('course_id'))
        {
  
          $questions = $questions->where('tqt.courses_id',$request->input('course_id'));
        }
  
  
  
        if($request->input('question_type_id'))
        {
          $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
        }
  
  
        /*question label checking*/
        if($request->input('label0'))
        {
          $questions =$questions->where('tqt.label-0',$request->input('label0'));
        }
        if($request->input('label1'))
        {
          $questions =$questions->where('tqt.label-1',$request->input('label1'));
        }
        if($request->input('label2'))
        {
          $questions =$questions->where('tqt.label-2',$request->input('label2'));
        }
        if($request->input('label3'))
        {
          $questions =$questions->where('tqt.label-3',$request->input('label3'));
        }
        if($request->input('label4'))
        {
          $questions =$questions->where('tqt.label-4',$request->input('label4'));
        }
        if($request->input('label5'))
        {
          $questions =$questions->where('tqt.label-5',$request->input('label5'));
        }
        if($request->input('label6'))
        {
          $questions =$questions->where('tqt.label-6',$request->input('label6'));
        }
        if($request->input('label7'))
        {
          $questions =$questions->where('tqt.label-7',$request->input('label7'));
        }
  
  
        $programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,if(eq.weightage,eq.weightage,tqt.marks) as marks,eq.examination_question_id');
  
  
  
        
  
        return DataTables::of($programs)
                  ->addIndexColumn()
                  ->addColumn('checkbox', function($row){
                        $btn = '<input type="checkbox" class="form-check-input all_select" name="question_id['.$row->question_id.']" value="'.$row->question_id.'">';
  
  
                        
                        return $btn;
                    })
  
                  
                    ->addColumn('question', function($row){
                        $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db)).'</div>';
                        
                        return $btn;
                    })
                  ->addColumn('action', function($row){
                      $btn = '<div class="d-inline-block">
                                <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                                <div class="dropdown-menu dropdown-menu-end m-0">
                                  <a href="javascript:void(0);" class="dropdown-item form-open_question_show" data-action="'.route("ajax.viewQuestion",$row->question_id).'" data-title="'.__('adminstaticword.View').' '.__('adminstaticword.Question').'"><i class="text-primary ti ti-eye"></i> View Question</a>
                                  <div class="dropdown-divider"></div>
                                  <form class="form-delete" id="form_delete_'.$row->examination_question_id.'" data-title="" action="'.route('exam_setup.removeExamQuestion',$row->examination_question_id).'" method="post">
                                  '.csrf_field().'
                                  <button type="submit" class="dropdown-item text-danger">Delete</button>
                                  </form>
                                </div>
                              </div>';
  
                      
                      return $btn;
                  })
                  ->rawColumns(['action','checkbox','question'])
                  ->make(true);
  
  
        }        
  
  
        return response()->json($records);
      }
      // Fetch data for DataTables
      // $courses =  Course::join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
      //                   ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
      //                   ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
      //                   ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
      //                   ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
      //                   ->leftJoin('users as u','cu.user_id','u.id')
                        
      //                   ->where('courses.client_id', '=' , Auth::User()->client_id)
      //                   ->where('adm_trn_term.is_active','y');

      // if(!empty($parentChildAccount))
      // {
      //   $courses = $courses->whereIn('up.academic_struct_id',$parentChildAccount);
      // }                  
      // if($request->name)
      // {
      //   $courses =$courses->where('courses.title','like','%'.$request->name.'%');
      // }

      // if($request->code)
      // {
      //   $courses =$courses->where('courses.course_code','like','%'.$request->code.'%');
      // }

      // if($request->university_program_id)
      // {
      //   $courses =$courses->where('up.university_program_id',$request->university_program_id);
      // }

      // if($request->program_id)
      // {
      //   $courses =$courses->where('courses.program_id',$request->program_id);
      // }

      // return DataTables::of($courses)
      //     ->addIndexColumn()
      //     // ->addColumn('checkbox', function ($row) {
      //     //     return '<input type="checkbox" class="form-check-input all_select" name="" value="' . $row->assign_exam_student_id . '">';
      //     // })
      //     // ->rawColumns()
      //     ->make(true);

      $this->data['dt_ajax_url'] = route('grading-certificate.marking-scheme.course_apply',['assing']);
      $this->data['dt_ajax_url_new'] = route('grading-certificate.marking-scheme.course_apply',['new']);

      // $this->data['is_new'] = AssignExamStudentModel::all()->count() ? 'assign' : 'new';
      $courseCount = DB::table('adm_gc_marking_scheme_course')
      ->where('is_active', 'y') // Filter for active courses
        ->count();

      $this->data['active'] = $courseCount ? 'assing' : 'new';$this->data['is_new'] = AssignExamStudentModel::all()->count() ? 'assign' : 'new';
      // $this->data['active'] = $this->data['is_new'];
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
