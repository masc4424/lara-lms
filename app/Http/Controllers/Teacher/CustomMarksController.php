<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Auth;
use DB;
use Validator;
use Image;
use DataTables;
use Illuminate\Http\Request;
use App\RoutineModel;
use App\RoutineHeaderModel;
use Carbon\Carbon;
use App\Course;
use App\OmpTransactionModel;
use App\OmpAttendanceModel;
use App\UniversityProgramModel;
use App\ProgramModel;
use App\User;
use App\CommonModel;

use App\Helpers\ImageHelper;
use App\OMPRoutineModel;
use App\Terms;
use App\SemesterTypeModel;
use App\Models\MarkingScheme;
use App\SectionModel;
use App\Models\IndGradeBook;

class CustomMarksController extends Controller
{
  public function index(Request $request)
  {
    if ($request->ajax()) 
    {
      $courses = Course::Join('adm_trn_course_user as cu','cu.course_id','courses.id')
        ->join('users as u','cu.user_id','u.id')
        ->join('adm_gc_marking_scheme_course as msc', 'msc.course_id', '=', 'courses.id')
        ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'courses.mst_courses_id')
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
        ->select(
            'courses.id as course_id',
            'courses.title',
            'courses.course_code',
            'msc.gc_marking_scheme_course_id',
            'msc.gc_marking_scheme_header_id',
            'cu.is_marking_scheme_final_submit'
        )
        ->where('cu.user_id',Auth::User()->id)
        ->where('courses.client_id', '=' , Auth::User()->client_id);

        if($request->term_id)
        {
          $courses =$courses->where('courses.term_id',$request->term_id);
        }

        if($request->university_program_id)
        {
          $courses =$courses->where('up.university_program_id',$request->university_program_id);
        }
        if($request->program_id)
        {
          $courses =$courses->where('courses.program_id',$request->program_id);
        }
        
        $courses = $courses->groupBy('courses.id');

        if($request->input('search.value')){
          $courses = $courses->get();
        }

        return DataTables::of($courses)
        ->addIndexColumn()
        ->addColumn('code', function ($row) {
            return $row->course_code;
        })
        ->addColumn('course_name', function ($row) {
            return $row->title;
        })
        // ->addColumn('marking_submit_status', function ($row) {
        //     if ($row->is_marking_scheme_final_submit === 'y') {
        //         return '<span class="badge bg-label-success">Yes</span>';
        //     } else {
        //         return '<span class="badge bg-label-danger">No</span>';
        //     }
        // })

        ->addColumn('action', function ($row) {
          $btn = '';
          if(permissionCheck(['teacher_custom_marks_view','All Permission'])){ 
            $btn = '<a href="'.route('teacher.custom-marks.assessment', ['cid' => $row->course_id, 'mshid' => $row->gc_marking_scheme_header_id]).'" class="btn btn-primary btn-sm me-2">View</a>';
          }
        //     if ($row->is_marking_scheme_final_submit !== 'y') {
        //         $btn .= '<button type="button" class="btn btn-primary btn-sm marks-submit-btn" data-course-id="' . $row->course_id . '">Marks Submit</button>';
        //     }
        //   return '<div class="d-flex">' . $btn . '</div>';
            return $btn;
        })
        // ->rawColumns(['action', 'marking_submit_status'])
        ->rawColumns(['action'])
        ->make(true);
    } 
    else 
    {
      $client_id = auth()->user()->client_id;
      $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
      return view(view_teacher.'.custom_marks.index', $this->data);
    }
  }

  public function assessment(Request $request, $cid=Null, $mshid=Null)
  {

    if ($request->ajax()) 
    {
       $section_id = $request->get('section_id');

      $courses = MarkingScheme::join('adm_gc_marking_scheme_course as msc',function($join) use($cid){
        $join->on('msc.gc_marking_scheme_header_id','adm_tran_gc_marking_scheme.gc_marking_scheme_header_id')
        ->where('msc.course_id',$cid);
        })
        ->join('adm_tran_course_student as cs','cs.course_id','msc.course_id')

        ->join('users as u','u.id','cs.user_id')
        ->leftjoin('adm_mst_ind_student_custom_marking_scheme_val as scmsv',function($join){
            $join->on('scmsv.tran_gc_marking_scheme_id','adm_tran_gc_marking_scheme.tran_gc_marking_scheme_id')
            ->on('u.id','scmsv.student_id');
        })

        ->where('adm_tran_gc_marking_scheme.gc_marking_scheme_header_id', $mshid)
        ->where('adm_tran_gc_marking_scheme.nevigate_type', 'c')



        
        ->where('u.status',1)
        ->where('adm_tran_gc_marking_scheme.is_active','y')
        ->when($section_id, function ($query) use ($section_id) {
            return $query->where('cs.section_id', $section_id);
        })

        ->groupBy('adm_tran_gc_marking_scheme.tran_gc_marking_scheme_id')
        ->select('adm_tran_gc_marking_scheme.*')
        ->selectRaw('count(u.id) as num_user,count(scmsv.ind_student_custom_marking_scheme_val_id) as num_give_mark')

        ->get();
      
        return DataTables::of($courses)
        ->addIndexColumn()
        ->addColumn('assessment_name', function ($row) {
            return $row->custom_name;
        })
        ->addColumn('status', function ($row) {
            return $row->num_give_mark.'/'.$row->num_user;
        })
        // ->addColumn('marking_submit_status', function ($row) {
        //     if ($row->is_marking_scheme_final_submit === 'y') {
        //         return '<span class="badge bg-label-success">Yes</span>';
        //     } else {
        //         return '<span class="badge bg-label-danger">No</span>';
        //     }
        // })

        ->addColumn('action', function ($row) use ($cid, $mshid) {
            $btn = '';
            if(permissionCheck(['teacher_custom_marks_course_view','All Permission'])){ 

                $rubricExists = DB::table('adm_tran_rubric')
                    ->where('tran_gc_marking_scheme_id', $row->tran_gc_marking_scheme_id)
                    ->exists();

                $customMarkExists = DB::table('adm_mst_ind_student_custom_marking_scheme_val')
                    ->where('tran_gc_marking_scheme_id', $row->tran_gc_marking_scheme_id)
                    ->exists();

                if ($rubricExists && $customMarkExists) {
                    $routeName = 'teacher.custom-marks.after_submit_fetch_data';
                } elseif ($rubricExists) {
                    $routeName = 'teacher.custom-marks.rubric_assessment_student';
                } else {
                    $routeName = 'teacher.custom-marks.assesment_student';
                }

                $viewBtn = '<a href="'.route($routeName, [
                    'cid' => $cid, 
                    'mshid' => $mshid, 
                    'msid' => $row->tran_gc_marking_scheme_id
                ]).'" class="btn btn-primary btn-sm me-2">View</a>';

                $submitBtn = '<button class="btn btn-primary btn-sm submit-marks-btn"
                    data-course="'.$cid.'"
                    data-msid="'.$row->tran_gc_marking_scheme_id.'"
                    data-mshid="'.$mshid.'"
                >Marks Submit</button>';

                $btn = '<div class="d-flex gap-1">'
                            . $viewBtn .
                            $submitBtn .
                        '</div>';
            }
            return $btn;
        })

        ->rawColumns(['action', 'status'])
        ->make(true);
    
    }
    else 
    {
      $course = Course::find($cid);
      $this->data['cid'] = $cid;
      $this->data['mshid'] = $mshid;
      $this->data['course_title'] = $course->title;
      $teacherid = Auth::user()->id;
      $sections = SectionModel::courseSection($cid);
      $selectedSectionId = $request->input('section_id', 0);
        if (!$selectedSectionId && !empty($sections)) {
            $selectedSectionId = $sections[0]->section_id ?? 0;
        }
      $this->data['selectedSectionId'] = $selectedSectionId;
      $this->data['sections'] = SectionModel::courseSection($cid, $teacherid);

      return view(view_teacher.'.custom_marks.assessment', $this->data);
    }
  }

  public function assessment_student(Request $request, $cid=Null, $mshid=Null, $msid=Null)
  {
    $teacherid = Auth::user()->id;
    // dd($teacherid);
    $course = Course::find($cid);
    $marking_scheme = DB::table('adm_tran_gc_marking_scheme')
      ->where('tran_gc_marking_scheme_id', $msid)
      ->first();

    $this->data['cid'] = $cid;
    $this->data['mshid'] = $mshid;
    $this->data['msid'] = $msid;
    $this->data['marking_scheme'] = $marking_scheme;

    $sections = SectionModel::courseSection($cid);
    
    $selectedSectionId = $request->input('section_id', 0);
    
    if (!$selectedSectionId && !empty($sections) && count($sections) > 0) {
        $selectedSectionId = $sections[0]->section_id ?? 0;
    }
    
    $this->data['selectedSectionId'] = $selectedSectionId;

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    //dd($parentChildAccount);
    $students = DB::table('adm_tran_course_student as cs')
        ->join('courses as c', 'c.id', 'cs.course_id')
        ->join('users as u', 'u.id', 'cs.user_id')
        ->join('adm_mst_section as sec',function($join) use($parentChildAccount){
            $join->on('cs.section_id','sec.section_id');
            
            if(!empty($parentChildAccount)) {
                $join->where(function($con) use($parentChildAccount){
                    $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                        ->orWhereNull('sec.academic_struct_id');
                });
            }
        })
        ->leftJoin('adm_mst_ind_student_custom_marking_scheme_val as icsv', function($join) use($msid) {
            $join->on('icsv.student_id', 'cs.user_id')
                ->where('icsv.tran_gc_marking_scheme_id', $msid);
        })
        ->leftJoin('adm_tran_program_student as ps', function($join) {
            $join->on('ps.user_id', 'cs.user_id')
                ->on('c.term_id', 'ps.term_id');
        })
        ->where('cs.client_id', Auth::User()->client_id)
        ->where('cs.course_id', $cid)
        ->where('cs.section_id',$selectedSectionId)
        ->where('u.status', 1)
        ->groupBy('cs.user_id')
        ->select(['cs.course_student_id', 'cs.course_id', 'cs.section_id', 'u.email', 'u.identification_number', 'u.id', 'icsv.get_score'])
        ->selectRaw("u.full_name AS student_name")
        ->get();



    $this->data['gd_student_list'] = $students;
    $this->data['course_title'] = $course->title;
    $this->data['custom_name'] = $marking_scheme->custom_name;
    $this->data['sections'] = SectionModel::courseSection($cid, $teacherid);

    return view(view_teacher.'.custom_marks.assessment_student', $this->data);
  }

  public function individualMarksUpdate(Request $request){
    try { 
        if($request->isMethod('post'))
        { 
            DB::beginTransaction();
             
            $custom_score = $request->custom_score;
            $course_id = $request->course_id;
            $gc_marking_scheme_header_id = $request->gc_marking_scheme_header_id;
            $client_id = Auth::user()->client_id; $user_id = Auth::user()->id;

            $gd_data_set = array();
            if(isset($custom_score) && !empty($custom_score)){
                foreach($custom_score as $key => $value){
                    $student_id = $key;
                    foreach($value as $key1 => $val){
                        if(!isset($val[0]) || $val[0] === null || $val[0] === '' || $val[0] === '0') {
                            continue; 
                        }

                        $get_score = $val[0];

                        $gd_data_set['student_id'] = $student_id;
                        $gd_data_set['tran_gc_marking_scheme_id'] = $key1;
                        $gd_data_set['get_score'] = $get_score;
                        $gd_data_set['course_id'] = $course_id;
                        // $gd_data_set['data_origin'] = 'm';
                        $gd_data_set['client_id'] = $client_id;   
                        $gd_data_set['created_by'] = $user_id;             

                        $checkDuplicate = DB::table('adm_mst_ind_student_custom_marking_scheme_val')
                            ->where([
                                'student_id' => $student_id, 
                                'tran_gc_marking_scheme_id' => $key1, 
                                'course_id' => $course_id
                            ])->exists();

                        if($checkDuplicate) { // update
                            DB::table('adm_mst_ind_student_custom_marking_scheme_val')
                                ->where([
                                    'student_id' => $student_id, 
                                    'tran_gc_marking_scheme_id' => $key1, 
                                    'course_id' => $course_id
                                ])
                                ->update([
                                    'get_score' => $get_score,
                                    'updated_by' => $user_id,
                                    'updated_at' => now()
                                ]);
                        } else { // insert
                            $gd_data_set['updated_by'] = null;
                            $gd_data_set['updated_at'] = null;
                            DB::table('adm_mst_ind_student_custom_marking_scheme_val')->insert($gd_data_set);
                        }

                    }
                }
            }

            DB::commit();
            
            return \Response::json(['status' => 'true', 'redirect_url' => route('teacher.custom-marks.assessment',['cid' => $course_id, 'mshid'=>$gc_marking_scheme_header_id]), 'success'=> trans('flash.Updated',['module'=>'Marks']), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>'Marks'])]);
        } 

        } catch (\Throwable $e) {   
            dd($e);
            DB::rollBack(); 
            return response()->json(['errors' => "Some error occurred!"]);
        }
  }

 


    public function rubric_assessment_student(Request $request, $cid = null, $mshid = null, $msid = null)
    {
        if ($request->ajax()) {
            if ($request->isMethod('post')) {
                $rule = [
                    'student_id' => 'required|integer',
                    'rubric_id' => 'required|integer',
                    'gc_marking_scheme_custom_marks_indicators_id' => 'required|integer',
                ];

                $validator = Validator::make($request->all(), $rule);

                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()]);
                } else {
                    DB::beginTransaction();
                    try {
                        $data = [
                            'student_id' => $request->student_id,
                            'rubric_id' => $request->rubric_id,
                            'gc_marking_scheme_custom_marks_indicators_id' => $request->gc_marking_scheme_custom_marks_indicators_id,
                            'client_id' => Auth::user()->client_id,
                            'erp_id' => Auth::user()->erp_id ?? null,
                            'is_active' => 'y',
                            'created_by' => Auth::user()->id,
                            'updated_by' => Auth::user()->id,
                            'created_at' => now(),
                            'updated_at' => now()
                        ];

                        DB::table('adm_tran_gc_indi_marking_scheme_custom_marks_indicator')->updateOrInsert(
                            [
                                'student_id' => $request->student_id,
                                'rubric_id' => $request->rubric_id,
                            ],
                            $data
                        );

                        DB::commit();

                        return response()->json([
                            'status' => 'true',
                            'message' => 'Score saved successfully!'
                        ]);
                    } catch (\Exception $e) {
                        DB::rollback();
                        return response()->json([
                            'status' => 'false',
                            'message' => 'Something went wrong. Please try again.'
                        ], 500);
                    }
                }
            }
        }

        $teacherid = Auth::user()->id;
        $course = Course::find($cid);
        $marking_scheme = DB::table('adm_tran_gc_marking_scheme')
            ->where('tran_gc_marking_scheme_id', $msid)
            ->first();

        $gc_course = DB::table('adm_gc_marking_scheme_course')
            ->where('gc_marking_scheme_header_id', $mshid)
            ->where('course_id', $cid)
            ->where('is_active', 'y')
            ->first();

        $gc_marking_scheme_course_id = $gc_course->gc_marking_scheme_course_id;


        $custom_mark_record = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
            ->where('tran_gc_marking_scheme_id', $msid)
            ->where('gc_marking_scheme_course_id', $gc_marking_scheme_course_id)
            ->where('is_active', 'y')
            ->first();

        if (!$custom_mark_record) {
            $custom_mark_record = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
                ->where('tran_gc_marking_scheme_id', $msid)
                ->whereNull('gc_marking_scheme_course_id')
                ->where('is_active', 'y')
                ->first();
        }


        if (!$custom_mark_record) {
            return back()->with('error', 'Custom marking scheme not found.');
        }

        $custom_marks_id = $custom_mark_record->gc_marking_scheme_ind_total_custom_marks_id;

        $rubrics = DB::table('adm_tran_rubric')
            ->where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
            ->where('is_active', 'y')
            ->orderBy('orders', 'asc')
            ->get();
        $indicators = DB::table('adm_tran_gc_marking_scheme_custom_marks_indicators')
            ->where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
            ->where('is_active', 'y')
            ->orderBy('orders', 'asc')
            ->get();

        $score_mappings = DB::select("
            SELECT
                ms.tran_gc_marking_scheme_id,
                mscmsm.rubric_id,
                mscmsm.gc_marking_scheme_custom_marks_indicators_id,
                imscmi.`student_id`,
                msc.`course_id`,
                mscmsm.points,
                -- SUM(mscmsm.points) AS points,
                ms.`client_id`,
                ms.client_id AS `created_by`
            FROM
                    `adm_tran_gc_indi_marking_scheme_custom_marks_indicator` AS imscmi
                JOIN adm_tran_gc_marking_scheme_custom_marks_score_mapping AS mscmsm
                ON
                    mscmsm.rubric_id = imscmi.rubric_id AND mscmsm.gc_marking_scheme_custom_marks_indicators_id = imscmi.gc_marking_scheme_custom_marks_indicators_id
                
            JOIN adm_tran_gc_marking_scheme_custom_marks_indicators AS mscmi
            ON
                mscmsm.gc_marking_scheme_custom_marks_indicators_id = mscmi.gc_marking_scheme_custom_marks_indicators_id
            JOIN adm_tran_rubric AS r
            ON
                r.rubric_id = mscmsm.rubric_id
            JOIN adm_tran_gc_marking_scheme_ind_total_custom_marks AS msitcm
            ON
                msitcm.gc_marking_scheme_ind_total_custom_marks_id = r.gc_marking_scheme_ind_total_custom_marks_id AND msitcm.gc_marking_scheme_ind_total_custom_marks_id = mscmi.gc_marking_scheme_ind_total_custom_marks_id
            JOIN adm_tran_gc_marking_scheme AS ms
            ON
                ms.tran_gc_marking_scheme_id = msitcm.tran_gc_marking_scheme_id AND ms.tran_gc_marking_scheme_id = $msid
            JOIN adm_mst_gc_marking_scheme_header AS msh
            ON
                msh.gc_marking_scheme_header_id = ms.gc_marking_scheme_header_id
            JOIN adm_gc_marking_scheme_course AS msc
            ON
                msc.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id AND msc.course_id = $cid AND msh.gc_marking_scheme_header_id = $mshid;
            
        ");
        $rubric_indicators = [];
        foreach ($score_mappings as $mapping) {
            $rubric_indicators[$mapping->student_id][$mapping->rubric_id] = $mapping;
        }

        $this->data['rubrics'] = $rubrics;
        $this->data['indicators'] = $indicators;
        $this->data['student_rubric_selections'] = $rubric_indicators;
        
        

        


        $this->data['cid'] = $cid;
        $this->data['mshid'] = $mshid;
        $this->data['msid'] = $msid;
        $this->data['marking_scheme'] = $marking_scheme;

        $sections = SectionModel::courseSection($cid);
        $selectedSectionId = $request->input('section_id', 0);
        if (!$selectedSectionId && !empty($sections)) {
            $selectedSectionId = $sections[0]->section_id ?? 0;
        }
        $this->data['selectedSectionId'] = $selectedSectionId;


      
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $students = DB::table('adm_tran_course_student as cs')
              ->join('courses as c', 'c.id', 'cs.course_id')
              ->join('users as u', 'u.id', 'cs.user_id')
              ->join('adm_mst_section as sec',function($join) use($parentChildAccount){
                $join->on('cs.section_id','sec.section_id');
                if(!empty($parentChildAccount))
                {
                  $join->where(function($con) use($parentChildAccount){
                    $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                        ->orWhereNull('sec.academic_struct_id');
                  });
                }  
              })
              ->leftJoin('adm_tran_program_student as ps', function($join) {
                  $join->on('ps.user_id', 'cs.user_id')
                       ->on('c.term_id', 'ps.term_id');
              })
              ->where('cs.client_id', Auth::User()->client_id)
              ->where('cs.course_id', $cid)
              ->where('cs.section_id',$selectedSectionId)
              ->where('u.status',1)
              ->groupBy('cs.user_id')
              ->select(['cs.course_student_id', 'cs.course_id', 'cs.section_id', 'u.email', 'u.identification_number', 'u.id'
                ])
              ->selectRaw("u.full_name AS student_name")
              ->get();
        


        $this->data['gd_student_list'] = $students;
        $this->data['course_title'] = $course->title;
        $this->data['custom_name'] = $marking_scheme->custom_name;
        $this->data['sections'] = SectionModel::courseSection($cid, $teacherid);

        return view(view_teacher.'.custom_marks.rubric_assessment_student', $this->data);
    }



    public function submit_rubric_assessment(Request $request, $cid, $mshid, $msid)
    {
        if ($request->isMethod('post')) {
            try {
                $formType = $request->input('form_type', 'submit');

                $marking_scheme = DB::table('adm_tran_gc_marking_scheme')
                    ->where('tran_gc_marking_scheme_id', $msid)
                    ->first();

                $gc_course = DB::table('adm_gc_marking_scheme_course')
                    ->where('gc_marking_scheme_header_id', $mshid)
                    ->where('course_id', $cid)
                    ->where('is_active', 'y')
                    ->first();

                $gc_marking_scheme_course_id = $gc_course->gc_marking_scheme_course_id;


                $custom_mark_record = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
                    ->where('tran_gc_marking_scheme_id', $msid)
                    ->where('gc_marking_scheme_course_id', $gc_marking_scheme_course_id)
                    ->where('is_active', 'y')
                    ->first();


                if (!$custom_mark_record) {
                    $custom_mark_record = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
                        ->where('tran_gc_marking_scheme_id', $msid)
                        ->whereNull('gc_marking_scheme_course_id')
                        ->where('is_active', 'y')
                        ->first();
                }


                if (!$custom_mark_record) {
                    return redirect()->back()->with('error', 'Custom marking scheme not found.');
                }

                $custom_marks_id = $custom_mark_record->gc_marking_scheme_ind_total_custom_marks_id;

                $rubrics = DB::table('adm_tran_rubric')
                    ->where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
                    ->where('is_active', 'y')
                    ->get();

                $rubric_ids = $rubrics->pluck('rubric_id')->toArray();

                $sections = SectionModel::courseSection($cid);
                $selectedSectionId = $request->input('section_id', 0);
                if (!$selectedSectionId && !empty($sections)) {
                    $selectedSectionId = $sections[0]->section_id ?? 0;
                }
                $this->data['selectedSectionId'] = $selectedSectionId;


            
                $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
                $students = DB::table('adm_tran_course_student as cs')
                    ->join('courses as c', 'c.id', 'cs.course_id')
                    ->join('users as u', 'u.id', 'cs.user_id')
                    ->join('adm_mst_section as sec',function($join) use($parentChildAccount){
                        $join->on('cs.section_id','sec.section_id');
                        if(!empty($parentChildAccount))
                        {
                        $join->where(function($con) use($parentChildAccount){
                            $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                                ->orWhereNull('sec.academic_struct_id');
                        });
                        }  
                    })
                    ->leftJoin('adm_tran_program_student as ps', function($join) {
                        $join->on('ps.user_id', 'cs.user_id')
                            ->on('c.term_id', 'ps.term_id');
                    })
                    ->where('cs.client_id', Auth::User()->client_id)
                    ->where('cs.course_id', $cid)
                    ->where('cs.section_id',$selectedSectionId)
                    ->where('u.status',1)
                    ->groupBy('cs.user_id')
                    ->select(['cs.course_student_id', 'cs.course_id', 'cs.section_id', 'u.email', 'u.identification_number', 'u.id'
                        ])
                    ->selectRaw("u.full_name AS student_name")
                    ->get();


                if (empty($students)) {
                    return redirect()->back()->with('error', 'No students found for assessment. Please check if students are enrolled in the selected section.');
                }

                // $student_ids = collect($grade_student_data)->pluck('user_id')->toArray();

                if ($formType === 'cancel') {
                    DB::beginTransaction();

                   
                      DB::table('adm_tran_gc_indi_marking_scheme_custom_marks_indicator')
                            ->whereIn('student_id', $students->pluck('id'))
                            ->whereIn('rubric_id', $rubric_ids)
                            ->where('is_active', 'y')
                            ->delete();

                      DB::table('adm_mst_ind_student_custom_marking_scheme_val')
                            ->whereIn('student_id', $students->pluck('id'))
                            ->where('course_id', $cid)
                            ->where('tran_gc_marking_scheme_id', $msid)
                            ->where('is_active', 'y')
                            ->delete();

                    DB::commit();
                    return redirect()->back()->with('success', 'All assessment scores have been cancelled.');
                }
                $student_ids = $students->pluck('id')->toArray();

                $missing_assessments = [];

                foreach ($student_ids as $student_id) {
                    foreach ($rubric_ids as $rubric_id) {
                        $assessment_exists = DB::table('adm_tran_gc_indi_marking_scheme_custom_marks_indicator')
                            ->where('student_id', $student_id)
                            ->where('rubric_id', $rubric_id)
                            ->where('is_active', 'y')
                            ->exists();

                        if (!$assessment_exists) {
                            $student = $students->where('id', $student_id)->first();
                            $student_name = $student->student_name ?? 'Student ID: ' . $student_id;

                            $rubric_name = $rubrics->where('rubric_id', $rubric_id)->first()->name ?? 'Rubric ID: '.$rubric_id;

                            $missing_assessments[] = $student_name . ' - ' . $rubric_name;
                        }
                    }
                }

                if (!empty($missing_assessments)) {
                    return redirect()->back()->with('error', 'You cannot submit without giving all the marks for a student.');
                }

                DB::beginTransaction();

                $marking_scheme = DB::table('adm_tran_gc_marking_scheme')
                    ->where('tran_gc_marking_scheme_id', $msid)
                    ->first();

                $gc_header_id = $marking_scheme->gc_marking_scheme_header_id ?? 0;


                DB::select('CALL rubric_indicator_value_to_real_value(?, ?, ?)', [
                    $cid,
                    $gc_header_id,
                    $msid
                ]);

                DB::commit();

                return redirect()->route('teacher.custom-marks.after_submit_fetch_data', ['cid' => $cid, 'mshid' => $mshid, 'msid' => $msid])
                    ->with('success', 'Assessment submitted successfully!');
            } catch (\Exception $e) {
                if (DB::transactionLevel() > 0) {
                    DB::rollback();
                }
                return redirect()->back()->with('error', 'Failed to submit assessment. Please try again. Error: ' . $e->getMessage());
            }
        }

        return redirect()->back();
    }


    public function after_submit_fetch_data(Request $request, $cid, $mshid, $msid)
    {
        
        $formType = $request->input('form_type', 'view');
        $teacherid = Auth::user()->id;
        $course = Course::find($cid);
        $marking_scheme = DB::table('adm_tran_gc_marking_scheme')
            ->where('tran_gc_marking_scheme_id', $msid)
            ->first();

        $gc_course = DB::table('adm_gc_marking_scheme_course')
            ->where('gc_marking_scheme_header_id', $mshid)
            ->where('course_id', $cid)
            ->where('is_active', 'y')
            ->first();

        if (!$gc_course) {
            return redirect()->back()->with('error', 'Marking Scheme Course not found.');
        }
        $gc_marking_scheme_course_id = $gc_course->gc_marking_scheme_course_id;

        $custom_mark_record = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
            ->where('tran_gc_marking_scheme_id', $msid)
            ->where('gc_marking_scheme_course_id', $gc_marking_scheme_course_id)
            ->where('is_active', 'y')
            ->first();

        if (!$custom_mark_record) {
            $custom_mark_record = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
                ->where('tran_gc_marking_scheme_id', $msid)
                ->whereNull('gc_marking_scheme_course_id')
                ->where('is_active', 'y')
                ->first();
        }

        if (!$custom_mark_record) {
            return redirect()->back()->with('error', 'Custom marking scheme not found.');
        }

        $custom_marks_id = $custom_mark_record->gc_marking_scheme_ind_total_custom_marks_id;

        $rubrics = DB::table('adm_tran_rubric')
            ->where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
            ->where('is_active', 'y')
            ->get();

        $rubric_ids = $rubrics->pluck('rubric_id')->toArray();

        $sections = SectionModel::courseSection($cid);
        $selectedSectionId = $request->input('section_id', 0);
        if (!$selectedSectionId && !empty($sections)) {
            $selectedSectionId = $sections[0]->section_id ?? 0;
        }
        $this->data['selectedSectionId'] = $selectedSectionId;

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $students = DB::table('adm_tran_course_student as cs')
            ->join('courses as c', 'c.id', 'cs.course_id')
            ->join('users as u', 'u.id', 'cs.user_id')
            ->join('adm_mst_section as sec', function($join) use ($parentChildAccount) {
                $join->on('cs.section_id', 'sec.section_id');
                if (!empty($parentChildAccount)) {
                    $join->where(function ($con) use ($parentChildAccount) {
                        $con->whereIn('sec.academic_struct_id', $parentChildAccount)
                            ->orWhereNull('sec.academic_struct_id');
                    });
                }
            })
            ->where('cs.client_id', Auth::User()->client_id)
            ->where('cs.course_id', $cid)
            ->where('cs.section_id', $selectedSectionId)
            ->where('u.status',1)
            ->groupBy('cs.user_id')
            ->select(['cs.user_id'])
            ->get();

        $student_ids = $students->pluck('user_id')->toArray();

         if ($request->isMethod('post') && $formType === 'cancel') {
            try {
               

                

                DB::beginTransaction();

                DB::table('adm_tran_gc_indi_marking_scheme_custom_marks_indicator')
                    ->whereIn('student_id', $student_ids)
                    ->whereIn('rubric_id', $rubric_ids)
                    ->where('is_active', 'y')
                    ->delete();

                DB::table('adm_mst_ind_student_custom_marking_scheme_val')
                    ->whereIn('student_id', $student_ids)
                    ->where('course_id', $cid)
                    ->where('tran_gc_marking_scheme_id', $msid)
                    ->where('is_active', 'y')
                    ->delete();

                DB::commit();

                return redirect()->route('teacher.custom-marks.rubric_assessment_student', [
                    'cid' => $cid,
                    'mshid' => $mshid,
                    'msid' => $msid
                ])->with('success', 'Assessment scores have been cancelled successfully.');

            } catch (\Exception $e) {
                if (DB::transactionLevel() > 0) {
                    DB::rollback();
                }
                return redirect()->back()->with('error', 'Failed to cancel assessment. Error: ' . $e->getMessage());
            }
        }
        

        $indicators = DB::table('adm_tran_gc_marking_scheme_custom_marks_indicators')
            ->where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
            ->where('is_active', 'y')
            ->orderBy('orders', 'asc')
            ->get();

        $score_mappings = DB::select("
            SELECT
                ms.tran_gc_marking_scheme_id,
                mscmsm.rubric_id,
                mscmsm.gc_marking_scheme_custom_marks_indicators_id,
                imscmi.`student_id`,
                msc.`course_id`,
                mscmsm.points,
                -- SUM(mscmsm.points) AS points,
                
                ms.`client_id`,
                ms.client_id AS `created_by`

            FROM
                    `adm_tran_gc_indi_marking_scheme_custom_marks_indicator` AS imscmi
                JOIN adm_tran_gc_marking_scheme_custom_marks_score_mapping AS mscmsm
                ON
                    mscmsm.rubric_id = imscmi.rubric_id AND mscmsm.gc_marking_scheme_custom_marks_indicators_id = imscmi.gc_marking_scheme_custom_marks_indicators_id
                
            JOIN adm_tran_gc_marking_scheme_custom_marks_indicators AS mscmi
            ON
                mscmsm.gc_marking_scheme_custom_marks_indicators_id = mscmi.gc_marking_scheme_custom_marks_indicators_id
            JOIN adm_tran_rubric AS r
            ON
                r.rubric_id = mscmsm.rubric_id
            JOIN adm_tran_gc_marking_scheme_ind_total_custom_marks AS msitcm
            ON
                msitcm.gc_marking_scheme_ind_total_custom_marks_id = r.gc_marking_scheme_ind_total_custom_marks_id AND msitcm.gc_marking_scheme_ind_total_custom_marks_id = mscmi.gc_marking_scheme_ind_total_custom_marks_id
            JOIN adm_tran_gc_marking_scheme AS ms
            ON
                ms.tran_gc_marking_scheme_id = msitcm.tran_gc_marking_scheme_id AND ms.tran_gc_marking_scheme_id = $msid
            JOIN adm_mst_gc_marking_scheme_header AS msh
            ON
                msh.gc_marking_scheme_header_id = ms.gc_marking_scheme_header_id
            JOIN adm_gc_marking_scheme_course AS msc
            ON
                msc.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id AND msc.course_id = $cid AND msh.gc_marking_scheme_header_id = $mshid;
            
               ");
        $rubric_indicators = [];
        foreach ($score_mappings as $mapping) {
            $rubric_indicators[$mapping->student_id][$mapping->rubric_id] = $mapping;
        }

        $this->data['rubrics'] = $rubrics;
        $this->data['indicators'] = $indicators;
        $this->data['student_rubric_selections'] = $rubric_indicators;

        $this->data['cid'] = $cid;
        $this->data['mshid'] = $mshid;
        $this->data['msid'] = $msid;
        $this->data['marking_scheme'] = $marking_scheme;
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $students = DB::table('adm_tran_course_student as cs')
              ->join('courses as c', 'c.id', 'cs.course_id')
              ->join('users as u', 'u.id', 'cs.user_id')
              ->join('adm_mst_section as sec',function($join) use($parentChildAccount){
                $join->on('cs.section_id','sec.section_id');
                if(!empty($parentChildAccount))
                {
                  $join->where(function($con) use($parentChildAccount){
                    $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                        ->orWhereNull('sec.academic_struct_id');
                  });
                }  
              })
              ->leftJoin('adm_tran_program_student as ps', function($join) {
                  $join->on('ps.user_id', 'cs.user_id')
                       ->on('c.term_id', 'ps.term_id');
              })
              ->leftJoin('adm_mst_ind_student_custom_marking_scheme_val as scmsv', function($join) use($msid) {
                $join->on('scmsv.student_id', 'cs.user_id')
                    ->on('scmsv.course_id','cs.course_id')
                    ->where('scmsv.tran_gc_marking_scheme_id', $msid);
              })
              ->where('cs.client_id', Auth::User()->client_id)
              ->where('cs.course_id', $cid)
              ->where('cs.section_id',$selectedSectionId)
              ->where('u.status',1)
              ->groupBy('cs.user_id')
              ->select(['cs.course_student_id', 'cs.course_id', 'cs.section_id', 'u.email', 'u.identification_number', 'u.id', 'scmsv.get_score'
                ])
              ->selectRaw("u.full_name AS student_name")
              ->get();
        
        $this->data['gd_student_list'] = $students;
        $this->data['course_title'] = $course->title;
        $this->data['custom_name'] = $marking_scheme->custom_name;
        $this->data['sections'] = SectionModel::courseSection($cid, $teacherid);

        return view(view_teacher.'.custom_marks.submit_rubric_assessment', $this->data);
    }


    public function rubric_indicator_details(Request $request, $cid, $mshid, $msid)
  {
      $tran_gc_marking_scheme_id = $request->tran_gc_marking_scheme_id;
      $course_title = $request->course_title;
      $custom_name = $request->custom_name;

      $marking_scheme = DB::table('adm_tran_gc_marking_scheme')
            ->where('tran_gc_marking_scheme_id', $msid)
            ->first();

        $gc_course = DB::table('adm_gc_marking_scheme_course')
            ->where('gc_marking_scheme_header_id', $mshid)
            ->where('course_id', $cid)
            ->where('is_active', 'y')
            ->first();

        $gc_marking_scheme_course_id = $gc_course->gc_marking_scheme_course_id;


        $custom_mark_record = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
            ->where('tran_gc_marking_scheme_id', $msid)
            ->where('gc_marking_scheme_course_id', $gc_marking_scheme_course_id)
            ->where('is_active', 'y')
            ->first();
        if (!$custom_mark_record) {
            $custom_mark_record = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
                ->where('tran_gc_marking_scheme_id', $msid)
                ->whereNull('gc_marking_scheme_course_id')
                ->where('is_active', 'y')
                ->first();
        }


        if (!$custom_mark_record) {
            return back()->with('error', 'Custom marking scheme not found.');
        }

        $custom_marks_id = $custom_mark_record->gc_marking_scheme_ind_total_custom_marks_id;

        $rubrics = DB::table('adm_tran_rubric')
            ->where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
            ->where('is_active', 'y')
            ->orderBy('orders', 'asc')
            ->get();

        $indicators = DB::table('adm_tran_gc_marking_scheme_custom_marks_indicators')
            ->where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
            ->where('is_active', 'y')
            ->orderBy('orders', 'asc')
            ->get();



    //   $indicators = DB::table('adm_tran_gc_marking_scheme_custom_marks_indicators')
    //       ->where('gc_marking_scheme_ind_total_custom_marks_id', function($query) use ($tran_gc_marking_scheme_id) {
    //           $query->select('gc_marking_scheme_ind_total_custom_marks_id')
    //                 ->from('adm_tran_rubric')
    //                 ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
    //                 ->limit(1);
    //       })
    //       ->where('is_active', 'y')
    //       ->orderBy('orders')
    //       ->get();

      // dd($rubrics);

      $returnHTML = view(view_teacher . '.custom_marks.rubric_assessment_side_modal', [
            'rubrics' => $rubrics,
            'indicators' => $indicators,
            'course_title' => $course_title,
            'custom_name' => $custom_name,
        ])->render();

      return response()->json(['success' => true, 'html' => $returnHTML]);
  }

    public function fetch_co(Request $request, $cid, $mshid, $msid)
	{
		
	    if($request->isMethod('post')) {

      
		} else {
            $course = Course::findOrFail($cid);
            $this->data['course'] = $course;
			$this->data['co_list'] = DB::table('adm_mst_co as co')
                ->where('co.is_active', 'y')
                ->where('co.mst_courses_id', $course->mst_courses_id)
                ->orderBy('co.co_order', 'asc')
                ->selectRaw("
                    co.co_id,
                    co.name,
                    co.description,
                    co.co_order,
                    CONCAT('CO', co.co_order) as co_name
                ")
                ->get();
			$formHtml = view(view_teacher.'.custom_marks.add_co', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('teacher.fetch_co', [$cid, $mshid, $msid])]);
		}
	}

    public function submitFinalMarks(Request $request)
    {
        if ($request->isMethod('post')) {
            try {
                $courseId = $request->course_id;
               

                DB::table('adm_trn_course_user')
                    ->where('course_id', $courseId)
                    ->where('user_id', Auth::id())
                    ->update(['is_marking_scheme_final_submit' => 'y']);

                return response()->json([
                    'status' => true,
                    'message' => 'Marks successfully submitted!',
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'status' => false,
                    'message' => 'Something went wrong while submitting marks.',
                    'error' => $e->getMessage()
                ], 500);
            }
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Invalid request method.',
            ], 405);
        }
    }

    public function submitMarks(Request $request)
    {
        if ($request->isMethod('post')) {
            try {
                DB::beginTransaction();

                $course_id = $request->course_id;
                $tran_gc_marking_scheme_id = $request->msid;
                $gc_marking_scheme_header_id = $request->mshid;

                $courseUser = DB::table('adm_trn_course_user')
                    ->where('course_id', $course_id)
                    ->where('user_id', Auth::id())
                    ->first();

                if (!$courseUser) {
                    return response()->json(['status' => 'error', 'message' => 'Course user not found'], 404);
                }

                $course_user_id = $courseUser->course_user_id;

                DB::statement('CALL sp_process_grade_card_genarate(?, ?, ?, ?, ?, ?, ?)', [
                    $course_id,
                    0,
                    0,
                    0,
                    $course_user_id,
                    $tran_gc_marking_scheme_id,
                    $gc_marking_scheme_header_id
                ]);

                DB::commit();

                return response()->json(['status' => 'success', 'message' => 'Marks submitted successfully']);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['status' => 'error', 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
            }
        }

        return response()->json(['status' => 'error', 'message' => 'Invalid request method'], 405);
    }






  




}