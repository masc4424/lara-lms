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
use App\RubricModel;
use App\Models\GcMarkingSchemeCustomMarksIndicators;
use App\CoModel;
use App\CourseUser;
use App\Models\IndStudentCustomMarkingSchemeVal;
use App\Models\GcIndiMarkingSchemeCustomMarksIndicator;
use App\Models\GcMarkingSchemeIndTotalCustomMarks;
use App\Models\TermCalendar;
use App\CourseStudentModel;
use App\Models\MarkingSchemeCourse;
use App\Models\MarkingSchemeCourseMaster;

class CustomMarksController extends Controller
{
  public function index(Request $request)
  {
    if ($request->ajax()) 
    {
      $courses = Course::join('adm_trn_course_user as cu', 'cu.course_id', 'courses.id')
        ->join('users as u', 'cu.user_id', 'u.id')
        ->join('adm_gc_marking_scheme_mst_course as msc', 'msc.mst_course_id', '=', 'courses.mst_courses_id')

        // ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'courses.mst_courses_id')
        ->join('adm_mst_university_program_course as upc', function($join) {
        $join->on('upc.mst_courses_id', '=', 'courses.mst_courses_id')
        ->whereRaw('IF(cu.university_program_id, cu.university_program_id = upc.university_program_id, 1=1)');
        })
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
        ->select(
            'courses.id as course_id',
            'courses.title',
            'courses.course_code',
            'msc.gc_marking_scheme_mst_course_id as gc_marking_scheme_course_id',  
            'msc.gc_marking_scheme_header_id',
            'cu.is_marking_scheme_final_submit',
            'up.university_program_id',
            'cu.section_id'
        )
        ->where('cu.user_id', Auth::User()->id)
        ->where('courses.client_id', '=', Auth::User()->client_id);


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
        if($request->name) {
            $courses = $courses->where('courses.title', 'like', '%'.$request->name.'%');
        } 
        if($request->code) {
            $courses = $courses->where('courses.course_code', 'like', '%'.$request->code.'%');
        }
        
        $courses = $courses->groupBy('courses.id');

        if($request->input('search.value')){
          $courses = $courses->get();
        }

        if(permissionCheck(['teacher_custom_marks_view', 'All Permission'])) {
            $teacher_custom_marks_view = true;
           } else {
            $teacher_custom_marks_view = false;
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
        
        ->addColumn('action', function ($row) use($teacher_custom_marks_view) {
            $btn = '';
            if($teacher_custom_marks_view){ 
                // $btn = '<a href="'.route('teacher.custom-marks.assessment', ['cid' => $row->course_id, 'mshid' => $row->gc_marking_scheme_header_id]).'" class="btn btn-primary btn-sm me-2">View</a>';
                $btn = '<a href="'.route('teacher.custom-marks.assessment', [
                            'cid' => $row->course_id, 
                            'mshid' => $row->gc_marking_scheme_header_id,
                            'sid' => $row->section_id,
                            'up_id' => $row->university_program_id
                        ]).'" class="btn btn-primary btn-sm me-2">View</a>';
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
      $this->data['programs'] = UniversityProgramModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      return view(view_teacher.'.custom_marks.index', $this->data);
    }
  }

    public function assessment(Request $request, $cid = null, $mshid = null, $sid = null, $up_id = null)
    {
        if ($request->ajax()) {
            $section_id = $sid; 
            $university_program_id = $up_id; 

            $sectionCreateMethod = DB::table('adm_client_settings_value')
                ->where('client_id', Auth::user()->client_id)
                ->value('section_create_method');

            $programCondition = '';

            if ($sectionCreateMethod === 'by_program_with_section' && !empty($up_id)) {
                $programCondition = " AND upc.university_program_id = {$up_id} ";
            }



            $courses = MarkingScheme::join('adm_gc_marking_scheme_mst_course as msc', function ($join) {
                $join->on('msc.gc_marking_scheme_header_id', '=', 'adm_tran_gc_marking_scheme.gc_marking_scheme_header_id');
            })
            ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'msc.mst_course_id')
            ->join('courses as cc', 'cc.mst_courses_id', '=', 'mc.mst_courses_id')
            
            ->join('adm_tran_course_student as cs', 'cs.course_id', '=', 'cc.id')
            ->join('users as u', 'u.id', '=', 'cs.user_id')
            ->leftJoin('adm_mst_ind_student_custom_marking_scheme_val as scmsv', function ($join) {
                $join->on('scmsv.tran_gc_marking_scheme_id', '=', 'adm_tran_gc_marking_scheme.tran_gc_marking_scheme_id')
                    ->on('u.id', '=', 'scmsv.student_id')
                    ->on('scmsv.mst_courses_id', 'cc.mst_courses_id');
            })
            ->leftJoin(DB::raw("(
                SELECT 
                    adm_tran_gc_marking_scheme.tran_gc_marking_scheme_id
                FROM 
                    adm_tran_gc_marking_scheme
                INNER JOIN adm_gc_marking_scheme_mst_course AS msc 
                    ON msc.gc_marking_scheme_header_id = adm_tran_gc_marking_scheme.gc_marking_scheme_header_id
                INNER JOIN adm_mst_courses AS mc
                    ON mc.mst_courses_id = msc.mst_course_id
                INNER JOIN courses AS cc 
                    ON cc.mst_courses_id = mc.mst_courses_id
                    AND cc.id = $cid
                JOIN adm_mst_university_program_course AS upc 
                    ON upc.mst_courses_id = mc.mst_courses_id
                JOIN adm_mst_university_program_course_semester AS upcs 
                    ON upcs.university_program_course_id = upc.university_program_course_id
                JOIN adm_tran_term_calender AS tc 
                    ON tc.term_id = cc.term_id
                    AND tc.category_calender_activity_id = adm_tran_gc_marking_scheme.category_calender_activity_id
                    AND NOW() BETWEEN tc.start_time AND tc.end_time
                    AND tc.program_id = upcs.program_id 
                JOIN adm_tran_term_calender_program AS tcp 
                    ON tcp.term_calender_id = tc.term_calender_id
                    AND upc.university_program_id = tcp.university_program_id
                WHERE 
                    adm_tran_gc_marking_scheme.gc_marking_scheme_header_id = $mshid
                    AND adm_tran_gc_marking_scheme.nevigate_type = 'c'
                    AND adm_tran_gc_marking_scheme.is_active = 'y'
                    {$programCondition}
                GROUP BY adm_tran_gc_marking_scheme.tran_gc_marking_scheme_id
                ) as t"), 't.tran_gc_marking_scheme_id', '=', 'adm_tran_gc_marking_scheme.tran_gc_marking_scheme_id')
            ->where('cc.id', $cid)
            ->where('adm_tran_gc_marking_scheme.gc_marking_scheme_header_id', $mshid)
            ->where('adm_tran_gc_marking_scheme.nevigate_type', 'c')
            ->where('u.status', 1)
            ->where('adm_tran_gc_marking_scheme.is_active', 'y')
            ->where('cs.section_id', $sid)
            ->when(
                    $sectionCreateMethod === 'by_program_with_section' && $up_id,
                    function ($q) use ($up_id) {
                        $q->where('cs.university_program_id', $up_id);
                    }
                )

            ->groupBy('adm_tran_gc_marking_scheme.tran_gc_marking_scheme_id')
            ->select(
                'adm_tran_gc_marking_scheme.*',
                'mc.mst_courses_id',
                DB::raw('COUNT(u.id) AS num_user'),
                'cs.university_program_id',
                DB::raw('COUNT(scmsv.ind_student_custom_marking_scheme_val_id) AS num_give_mark'),
                DB::raw("IF(t.tran_gc_marking_scheme_id, 'y', 'n') AS is_marks_entry_open"),
                DB::raw("MIN(scmsv.is_show_for_student) AS is_show_for_student")
            )
            ->get();

            if (permissionCheck(['teacher_custom_marks_course_view','All Permission'])) { 
                $teacher_custom_marks_course_view = true;
            }
            else{
                $teacher_custom_marks_course_view = false;
            }
            return DataTables::of($courses)
                ->addIndexColumn()
                ->addColumn('assessment_name', function ($row) {
                    return $row->custom_name;
                })
                ->addColumn('status', function ($row) {
                    return $row->num_give_mark . '/' . $row->num_user;
                })
                ->addColumn('action', function ($row) use ($cid, $mshid, $sid, $up_id, $teacher_custom_marks_course_view, $sectionCreateMethod) {
                    $btn = '';
                    $routeName = null;
                    $routeName_view = 'teacher.custom-marks.assesment_student_view';

                    if ($teacher_custom_marks_course_view) { 
                        $rubricExists = RubricModel::where('tran_gc_marking_scheme_id', $row->tran_gc_marking_scheme_id)
                            ->exists();

                        $customMarkExists = IndStudentCustomMarkingSchemeVal::from('adm_mst_ind_student_custom_marking_scheme_val as scmsv')
                            // ->join('adm_tran_course_student as cs', function ($join) {
                            //     $join->on('scmsv.student_id', '=', 'cs.user_id')
                            //         ->on('scmsv.course_id', '=', 'cs.course_id');
                            // })
                            ->join('adm_tran_course_student as cs', function ($join) {
                                    $join->on('scmsv.student_id', '=', 'cs.user_id');
                                })
                                ->join('courses as c', function ($join) {
                                    $join->on('c.id', '=', 'cs.course_id')
                                        ->on('c.mst_courses_id', '=', 'scmsv.mst_courses_id');
                                })
                            ->where('scmsv.tran_gc_marking_scheme_id', $row->tran_gc_marking_scheme_id)
                            ->where( 'c.id',$cid)
                           ->when(
                                    $sectionCreateMethod === 'by_program_with_section' && $up_id,
                                    function ($q) use ($up_id) {
                                        $q->where('cs.university_program_id', $up_id);
                                    }
                                )

                            ->where('cs.section_id', $sid)
                            ->exists();

                        if ($rubricExists && $customMarkExists) {
                            $routeName = 'teacher.custom-marks.after_submit_fetch_data';
                        } elseif ($rubricExists) {
                            $routeName = 'teacher.custom-marks.rubric_assessment_student';
                        } else {
                            if($row->is_marks_entry_open=='y')
                            {
                            $routeName = 'teacher.custom-marks.assesment_student';  
                            }
                            else
                            {
                            $routeName_view = 'teacher.custom-marks.assesment_student_view'; 
                            }
                            
                            
                        }

                        $viewBtn = '';
                        if($row->is_marks_entry_open=='y' && $routeName)
                        { 
                        

                            $marksEntryBtn = '<a href="'.route($routeName, [
                            'cid' => $cid, 
                            'mshid' => $mshid, 
                            'msid' => $row->tran_gc_marking_scheme_id,
                            'sid' => $sid,
                            'up_id' => $up_id
                            ]).'" class="btn btn-primary btn-sm me-2">Marks Entry</a>';  
                        }
                        else
                        {
                            $marksEntryBtn = '<a href="'.route($routeName_view, [
                                'cid' => $cid, 
                                'mshid' => $mshid, 
                                'msid' => $row->tran_gc_marking_scheme_id,
                                'sid' => $sid,
                                'up_id' => $up_id
                            ]).'" class="btn btn-info btn-sm me-2">View</a>';

                        }

                        $disabled = (
                            $row->is_show_for_student == 'y' ||
                            $row->num_give_mark < $row->num_user
                        ) ? 'disabled' : '';

                        $submitBtn = '<button class="btn btn-primary btn-sm submit-marks-btn"
                                '.$disabled.'
                            data-course="'.$row->mst_courses_id.'"
                            data-msid="'.$row->tran_gc_marking_scheme_id.'"
                            data-mshid="'.$mshid.'"
                        >Marks Submit</button>';

                        // $btn = '<div class="d-flex gap-1">' . $viewBtn . $marksEntryBtn . $submitBtn . '</div>';

                         // $btn = '<div class="d-flex gap-1">' . $submitBtn . '</div>';
                        $btn = '<div class="d-flex gap-1">'.$submitBtn.' '. $marksEntryBtn . '</div>';

                    }

                    return $btn;
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        } else {
            $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
            $course = Course::find($cid);
            $this->data['cid'] = $cid;
            $this->data['mshid'] = $mshid;
            $this->data['sid'] = $sid;
            $this->data['up_id'] = $up_id;
            $this->data['course_title'] = $course->title . ' (' . $course->course_code . ')';
            $teacherid = Auth::user()->id;

            $course_sections = CourseUser::from('adm_trn_course_user as cu')
                ->select([
                    'up.university_program_id',
                    'up.name',
                    'cu.course_user_id',
                    'cu.section_id',
                    'sec.name as section_name',
                    'users.role',
                    DB::raw("GROUP_CONCAT(CONCAT(users.fname, ' ', users.lname) SEPARATOR ', ') AS teachers"),
                    't1.total_student',
                ])
                ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
                    $join->on('cu.section_id', '=', 'sec.section_id');
                    if(!empty($parentChildAccount)) {
                        $join->where(function($con) use($parentChildAccount) {
                            $con->whereIn('sec.academic_struct_id', $parentChildAccount)
                                ->orWhereNull('sec.academic_struct_id');
                        });
                    }
                })
                ->leftJoin('users', 'users.id', '=', 'cu.user_id')
                ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'cu.university_program_id')
                ->leftJoin(DB::raw("(
                    SELECT
                        cs.course_id,
                        cs.section_id,
                        cs.university_program_id,
                        COUNT(cs.course_student_id) AS total_student
                    FROM adm_tran_course_student AS cs
                    JOIN users ON users.id = cs.user_id
                    GROUP BY cs.section_id, cs.university_program_id, cs.course_id
                ) AS t1"), function($join) {
                    $join->on('t1.section_id', '=', 'cu.section_id')
                        ->on('t1.course_id', '=', 'cu.course_id')
                        ->where(function($q) {
                                $q->whereNull('cu.university_program_id')
                                ->orWhereColumn('t1.university_program_id', 'cu.university_program_id');
                        });
                })
                ->where('cu.client_id', Auth::user()->client_id)
                ->where('cu.course_id', $cid)
                ->where(function($q) {
                    $q->where('users.status', 1)
                    ->orWhereNull('cu.user_id');
                })
                ->groupBy('cu.section_id', 'cu.university_program_id')
                ->get();

            $this->data['course_sections'] = $course_sections;
            $sectionCreateMethod = DB::table('adm_client_settings_value')
                ->where('client_id', Auth::user()->client_id)
                ->value('section_create_method');

            $selectedSectionId = $sid;
            $selectedUniversityProgramId = $up_id;

            if (!$selectedSectionId && !empty($course_sections)) {
                $firstSection = $course_sections->first();
                $selectedSectionId = $firstSection->section_id ?? 0;
                $selectedUniversityProgramId = $firstSection->university_program_id ?? null;
            }

         
            if ($sectionCreateMethod === 'by_program_with_section') {

                $active_section = $course_sections
                    ->where('section_id', $selectedSectionId)
                    ->where('university_program_id', $selectedUniversityProgramId)
                    ->first();

            } else {

                $active_section = $course_sections
                    ->where('section_id', $selectedSectionId)
                    ->first();
            }

            $this->data['active_section'] = $active_section;
            $this->data['selectedSectionId'] = $selectedSectionId;
            $this->data['selectedUniversityProgramId'] = $selectedUniversityProgramId;

            return view(view_teacher.'.custom_marks.assessment', $this->data);
        }
    }




public function assessment_student(Request $request, $cid = null, $mshid = null, $msid = null, $sid = null, $up_id = null)
{
    $sectionCreateMethod = DB::table('adm_client_settings_value')
        ->where('client_id', Auth::user()->client_id)
        ->value('section_create_method');

    if (
        !$sid ||
        ($sectionCreateMethod === 'by_program_with_section' && !$up_id)
    ) {
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        
        $firstSection = CourseUser::from('adm_trn_course_user as cu')
            ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
                $join->on('cu.section_id', '=', 'sec.section_id');
                if(!empty($parentChildAccount)) {
                    $join->where(function($con) use($parentChildAccount) {
                        $con->whereIn('sec.academic_struct_id', $parentChildAccount)
                            ->orWhereNull('sec.academic_struct_id');
                    });
                }
            })
            ->where('cu.client_id', Auth::user()->client_id)
            ->where('cu.course_id', $cid)
            ->whereNotNull('cu.university_program_id')
            ->whereNotNull('cu.section_id')
            ->first();

        if ($firstSection) {
            return redirect()->route('teacher.custom-marks.assesment_student', [
                'cid' => $cid,
                'mshid' => $mshid,
                'msid' => $msid,
                'sid' => $sid ?: $firstSection->section_id,
                'up_id' => $up_id ?: $firstSection->university_program_id
            ]);
        }
    }

    $teacherid = Auth::user()->id;
    $course = Course::find($cid);
    $marking_scheme = MarkingScheme::where('tran_gc_marking_scheme_id', $msid)
        ->first();
    
    $now = \Carbon\Carbon::now();

    $termCalender = TermCalendar::from('adm_tran_term_calender as tc')
        ->join('courses as c', 'c.term_id', '=', 'tc.term_id')
        ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
        ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
        ->where('c.id', $cid)
        ->when(
                $sectionCreateMethod === 'by_program_with_section' && $up_id,
                function ($q) use ($up_id) {
                    $q->where('upc.university_program_id', $up_id);
                }
            )

        ->where('tc.category_calender_activity_id', $marking_scheme->category_calender_activity_id ?? null)
        ->first(['tc.start_time','tc.end_time']);

    if ($termCalender) {
        $start = \Carbon\Carbon::parse($termCalender->start_time);
        $end   = \Carbon\Carbon::parse($termCalender->end_time);

        if (!($now->between($start, $end))) {
            return redirect()
            ->route('teacher.custom-marks.assessment', [
                'cid' => $cid,
                'mshid' => $mshid,
                'sid' => $sid,
                'up_id' => $up_id
                ])->with('error', "Schedule time for marks entry has been expired. Please contact to the administrator.");

            }
        }

    $this->data['cid'] = $cid;
    $this->data['mshid'] = $mshid;
    $this->data['msid'] = $msid;
    $this->data['sid'] = $sid;
    $this->data['up_id'] = $up_id;
    $this->data['marking_scheme'] = $marking_scheme;

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    $course_sections = CourseUser::from('adm_trn_course_user as cu')
        ->select([
            'up.university_program_id',
            'up.name',
            'cu.course_user_id',
            'cu.section_id',
            'sec.name as section_name',
            'users.role',
            DB::raw("GROUP_CONCAT(CONCAT(users.fname, ' ', users.lname) SEPARATOR ', ') AS teachers"),
            't1.total_student',
        ])
        ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
            $join->on('cu.section_id', '=', 'sec.section_id');
            if(!empty($parentChildAccount)) {
                $join->where(function($con) use($parentChildAccount) {
                    $con->whereIn('sec.academic_struct_id', $parentChildAccount)
                        ->orWhereNull('sec.academic_struct_id');
                });
            }
        })
        ->leftJoin('users', 'users.id', '=', 'cu.user_id')
        ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'cu.university_program_id')
        ->leftJoin(DB::raw("(
            SELECT
                cs.course_id,
                cs.section_id,
                cs.university_program_id,
                COUNT(cs.course_student_id) AS total_student
            FROM adm_tran_course_student AS cs
            JOIN users ON users.id = cs.user_id
            GROUP BY cs.section_id, cs.university_program_id, cs.course_id
        ) AS t1"), function($join) {
            $join->on('t1.section_id', '=', 'cu.section_id')
                 ->on('t1.course_id', '=', 'cu.course_id')
                //  ->where(function($q) {
                //      $q->on('t1.university_program_id', '=', 'cu.university_program_id')
                //        ->orWhereNull('t1.university_program_id');
                //  });
                ->where(function($q) {
                        $q->whereNull('cu.university_program_id')
                        ->orWhereColumn('t1.university_program_id', 'cu.university_program_id');
                });
        })
        ->where('cu.client_id', Auth::user()->client_id)
        ->where('cu.course_id', $cid)
        ->where(function($q) {
            $q->where('users.status', 1)
              ->orWhereNull('cu.user_id');
        })
        ->groupBy('cu.section_id', 'cu.university_program_id')
        ->get();

    $this->data['course_sections'] = $course_sections;

    if ($sectionCreateMethod === 'by_program_with_section') {
        $active_section = $course_sections
            ->where('section_id', $sid)
            ->where('university_program_id', $up_id)
            ->first();
    } else {
        $active_section = $course_sections
            ->where('section_id', $sid)
            ->first();
    }


    $this->data['active_section'] = $active_section;
    $this->data['selectedSectionId'] = $sid;
    $this->data['selectedUniversityProgramId'] = $up_id;

    $students = CourseStudentModel::from('adm_tran_course_student as cs')
        ->join('courses as c', 'c.id', 'cs.course_id')
        ->join('users as u', 'u.id', 'cs.user_id')
        ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
            $join->on('cs.section_id', 'sec.section_id');
            if(!empty($parentChildAccount)) {
                $join->where(function($con) use($parentChildAccount) {
                    $con->whereIn('sec.academic_struct_id', $parentChildAccount)
                        ->orWhereNull('sec.academic_struct_id');
                });
            }
        })
     
        ->leftJoin('adm_mst_ind_student_custom_marking_scheme_val as icsv', function($join) use($msid, $cid) {
            $join->on('icsv.student_id', '=', 'cs.user_id')
                ->on('icsv.mst_courses_id', 'c.mst_courses_id')
                ->where('icsv.tran_gc_marking_scheme_id', $msid);
                
        })

    
        ->leftJoin('adm_tran_program_student as ps', function($join) {
            $join->on('ps.user_id', 'cs.user_id')
                 ->on('c.term_id', 'ps.term_id');
        })
        ->where('cs.client_id', Auth::User()->client_id)
        ->where('cs.course_id', $cid)
        ->where('cs.section_id', $sid) 
        ->when(
            $sectionCreateMethod === 'by_program_with_section' && $up_id,
            function ($query) use ($up_id) {
                $query->where('cs.university_program_id', $up_id);
            }
        )

        ->where('u.status', 1)
        ->groupBy('cs.user_id')
        ->select(['cs.course_student_id', 'cs.course_id', 'cs.section_id', 'u.email', 'u.identification_number', 'u.id', 'icsv.get_score'])
        ->selectRaw("u.full_name AS student_name")
        ->get();

    $this->data['gd_student_list'] = $students;
    $this->data['course_title'] = $course->title . ' (' . $course->course_code . ')';
    $this->data['custom_name'] = $marking_scheme->custom_name;

    return view(view_teacher.'.custom_marks.assessment_student', $this->data);
}

public function assesment_student_view(Request $request, $cid = null, $mshid = null, $msid = null, $sid = null, $up_id = null)
{
    $sectionCreateMethod = DB::table('adm_client_settings_value')
        ->where('client_id', Auth::user()->client_id)
        ->value('section_create_method');

    if (
        !$sid ||
        ($sectionCreateMethod === 'by_program_with_section' && !$up_id)
    ) {

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        
        $firstSection = CourseUser::from('adm_trn_course_user as cu')
            ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
                $join->on('cu.section_id', '=', 'sec.section_id');
                if(!empty($parentChildAccount)) {
                    $join->where(function($con) use($parentChildAccount) {
                        $con->whereIn('sec.academic_struct_id', $parentChildAccount)
                            ->orWhereNull('sec.academic_struct_id');
                    });
                }
            })
            ->where('cu.client_id', Auth::user()->client_id)
            ->where('cu.course_id', $cid)
            ->when(
                $sectionCreateMethod === 'by_program_with_section',
                function ($q) {
                    $q->whereNotNull('cu.university_program_id');
                }
            )

            ->whereNotNull('cu.section_id')
            ->first();

        if ($firstSection) {
            return redirect()->route('teacher.custom-marks.assesment_student', [
                'cid' => $cid,
                'mshid' => $mshid,
                'msid' => $msid,
                'sid' => $sid ?: $firstSection->section_id,
                'up_id' => $sectionCreateMethod === 'by_program_with_section'
                    ? ($up_id ?: $firstSection->university_program_id)
                    : null

            ]);
        }
    }

    $teacherid = Auth::user()->id;
    $course = Course::find($cid);
    $marking_scheme = MarkingScheme::where('tran_gc_marking_scheme_id', $msid)
        ->first();

    $this->data['cid'] = $cid;
    $this->data['mshid'] = $mshid;
    $this->data['msid'] = $msid;
    $this->data['sid'] = $sid;
    $this->data['up_id'] = $up_id;
    $this->data['marking_scheme'] = $marking_scheme;

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    $course_sections = CourseUser::from('adm_trn_course_user as cu')
        ->select([
            'up.university_program_id',
            'up.name',
            'cu.course_user_id',
            'cu.section_id',
            'sec.name as section_name',
            'users.role',
            DB::raw("GROUP_CONCAT(CONCAT(users.fname, ' ', users.lname) SEPARATOR ', ') AS teachers"),
            't1.total_student',
        ])
        ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
            $join->on('cu.section_id', '=', 'sec.section_id');
            if(!empty($parentChildAccount)) {
                $join->where(function($con) use($parentChildAccount) {
                    $con->whereIn('sec.academic_struct_id', $parentChildAccount)
                        ->orWhereNull('sec.academic_struct_id');
                });
            }
        })
        ->leftJoin('users', 'users.id', '=', 'cu.user_id')
        ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'cu.university_program_id')
        ->leftJoin(DB::raw("(
            SELECT
                cs.course_id,
                cs.section_id,
                cs.university_program_id,
                COUNT(cs.course_student_id) AS total_student
            FROM adm_tran_course_student AS cs
            JOIN users ON users.id = cs.user_id
            GROUP BY cs.section_id, cs.university_program_id, cs.course_id
        ) AS t1"), function($join) {
            $join->on('t1.section_id', '=', 'cu.section_id')
                 ->on('t1.course_id', '=', 'cu.course_id')
                 ->where(function($q) {
                     $q->on('t1.university_program_id', '=', 'cu.university_program_id')
                       ->orWhereNull('t1.university_program_id');
                 });
        })
        ->where('cu.client_id', Auth::user()->client_id)
        ->where('cu.course_id', $cid)
        ->where(function($q) {
            $q->where('users.status', 1)
              ->orWhereNull('cu.user_id');
        })
        ->groupBy('cu.section_id', 'cu.university_program_id')
        ->get();

    $this->data['course_sections'] = $course_sections;

    if ($sectionCreateMethod === 'by_program_with_section' && $up_id) {
        $active_section = $course_sections->where('section_id', $sid)
                                        ->where('university_program_id', $up_id)
                                        ->first();
    } else {
        $active_section = $course_sections->where('section_id', $sid)->first();
    }

    $this->data['active_section'] = $active_section;
    $this->data['selectedSectionId'] = $sid;
    $this->data['selectedUniversityProgramId'] = $up_id;

    $students = CourseStudentModel::from('adm_tran_course_student as cs')
        ->join('courses as c', 'c.id', 'cs.course_id')
        ->join('users as u', 'u.id', 'cs.user_id')
        ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
            $join->on('cs.section_id', 'sec.section_id');
            if(!empty($parentChildAccount)) {
                $join->where(function($con) use($parentChildAccount) {
                    $con->whereIn('sec.academic_struct_id', $parentChildAccount)
                        ->orWhereNull('sec.academic_struct_id');
                });
            }
        })
        // ->leftJoin('adm_mst_ind_student_custom_marking_scheme_val as icsv', function($join) use($msid) {
        //     $join->on('icsv.student_id', 'cs.user_id')
        //          ->where('icsv.tran_gc_marking_scheme_id', $msid);
                
        // })
        ->leftJoin('adm_mst_ind_student_custom_marking_scheme_val as icsv', function($join) use($msid, $cid) {
            $join->on('icsv.student_id', 'cs.user_id')
                ->on('icsv.mst_courses_id', 'c.mst_courses_id')
                 ->where('icsv.tran_gc_marking_scheme_id', $msid);
                 
        })
        ->leftJoin('adm_tran_program_student as ps', function($join) {
            $join->on('ps.user_id', 'cs.user_id')
                 ->on('c.term_id', 'ps.term_id');
        })
        ->where('cs.client_id', Auth::User()->client_id)
        ->where('cs.course_id', $cid)
        ->where('cs.section_id', $sid) // Use route parameter
        ->when(
            $sectionCreateMethod === 'by_program_with_section' && $up_id,
            function ($query) use ($up_id) {
                $query->where('cs.university_program_id', $up_id);
            }
        )

        ->where('u.status', 1)
        ->groupBy('cs.user_id')
        ->select(['cs.course_student_id', 'cs.course_id', 'cs.section_id', 'u.email', 'u.identification_number', 'u.id', 'icsv.get_score'])
        ->selectRaw("u.full_name AS student_name")
        ->get();

    $this->data['gd_student_list'] = $students;
    $this->data['course_title'] = $course->title . ' (' . $course->course_code . ')';
    $this->data['custom_name'] = $marking_scheme->custom_name;

    return view(view_teacher.'.custom_marks.assessment_student_view', $this->data);
}

  public function individualMarksUpdate(Request $request){
    try { 
        if($request->isMethod('post'))
        { 
            $custom_score = $request->custom_score;
            $course_id = $request->course_id;
            $gc_marking_scheme_header_id = $request->gc_marking_scheme_header_id;
            
            $sid = $request->section_id;
            $up_id = $request->university_program_id;
            
            $client_id = Auth::user()->client_id; 
            $user_id = Auth::user()->id;
            $hasValidData = false;
            $mst_courses_id = Course::where('id', $course_id)
                ->value('mst_courses_id');
            


            if(isset($custom_score) && !empty($custom_score)){
                foreach($custom_score as $key => $value){
                    foreach($value as $key1 => $val){
                        if (isset($val[0]) && $val[0] !== null && $val[0] !== '') {
                            $hasValidData = true;
                            break 2; 
                        }
                    }
                }
            }

            if($hasValidData) {
                DB::beginTransaction();
                
                $gd_data_set = array();
                foreach($custom_score as $key => $value){
                    $student_id = $key;
                    foreach($value as $key1 => $val){
                        if(!isset($val[0]) || $val[0] === null || $val[0] === '') {
                            continue; 
                        }
                        // if(!isset($val[0]) || $val[0] === null || $val[0] === '') {
                        //     $get_score = 0; 
                        // } else {
                        //     $get_score = $val[0];
                        // }


                        $get_score = $val[0];

                        $gd_data_set['student_id'] = $student_id;
                        $gd_data_set['tran_gc_marking_scheme_id'] = $key1;
                        $gd_data_set['get_score'] = $get_score;
                        $gd_data_set['mst_courses_id'] = $mst_courses_id;
                        // $gd_data_set['data_origin'] = 'm';
                        $gd_data_set['client_id'] = $client_id;   
                        $gd_data_set['created_by'] = $user_id;             

                        $checkDuplicate = IndStudentCustomMarkingSchemeVal::where([
                                'student_id' => $student_id, 
                                'tran_gc_marking_scheme_id' => $key1, 
                                'mst_courses_id' => $mst_courses_id 
                            ])->exists();

                        if($checkDuplicate) {
                            IndStudentCustomMarkingSchemeVal::where([
                                    'student_id' => $student_id, 
                                    'tran_gc_marking_scheme_id' => $key1, 
                                    'mst_courses_id' => $mst_courses_id 
                                ])
                                ->update([
                                    'get_score' => $get_score,
                                    'updated_by' => $user_id,
                                    'updated_at' => now()
                                ]);
                        } else { 
                            $gd_data_set['updated_by'] = null;
                            $gd_data_set['updated_at'] = null;
                            IndStudentCustomMarkingSchemeVal::create($gd_data_set);
                        }
                        
                    }
                }
                
                DB::commit();
            }
            
            return \Response::json([
                'status' => 'true', 
                'redirect_url' => route('teacher.custom-marks.assessment', [
                    'cid' => $course_id, 
                    'mshid' => $gc_marking_scheme_header_id, 
                    'sid' => $sid, 
                    'up_id' => $up_id
                ]), 
                'success' => trans('flash.Updated', ['module' => 'Marks']), 
                'success_details' => trans('flash.UpdatedSuccessfully', ['title' => 'Marks'])
            ]);
        } 

    } catch (\Throwable $e) {   
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        dd($e);
        return response()->json(['errors' => "Some error occurred!"]);
    }
}

 


    

    public function rubric_assessment_student(Request $request, $cid, $mshid, $msid, $sid, $up_id = null)
    {   $sectionCreateMethod = DB::table('adm_client_settings_value')
            ->where('client_id', Auth::user()->client_id)
            ->value('section_create_method');

        if ($request->ajax()) {
            if ($request->isMethod('post')) {
                $rule = [
                    'student_id' => 'required|integer',
                    'rubric_id' => 'required|integer',
                    'gc_marking_scheme_custom_marks_indicators_id' => 'required|integer',
                ];

                $validator = Validator::make($request->all(), $rule);
                $course = Course::where('id', $cid)->first();
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()]);
                } else {
                    DB::beginTransaction();
                    try {
                        $data = [
                            'student_id' => $request->student_id,
                            'rubric_id' => $request->rubric_id,
                            'gc_marking_scheme_custom_marks_indicators_id' => $request->gc_marking_scheme_custom_marks_indicators_id,
                            'mst_courses_id' => $course->mst_courses_id,
                            'client_id' => Auth::user()->client_id,
                            'erp_id' => Auth::user()->erp_id ?? null,
                            'is_active' => 'y',
                            'created_by' => Auth::user()->id,
                            'updated_by' => Auth::user()->id,
                            'created_at' => now(),
                            'updated_at' => now()
                        ];

                        GcIndiMarkingSchemeCustomMarksIndicator::updateOrCreate(
                            [
                                'student_id' => $request->student_id,
                                'rubric_id' => $request->rubric_id,
                                'mst_courses_id' => $course->mst_courses_id,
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
        $course = Course::where('id', $cid)->first();
        $marking_scheme = MarkingScheme::where('tran_gc_marking_scheme_id', $msid)
            ->first();

        $gc_course = MarkingSchemeCourseMaster::where('gc_marking_scheme_header_id', $mshid)
            ->where('mst_course_id', $course->mst_courses_id)
            ->where('is_active', 'y')
            ->first();

        $gc_marking_scheme_mst_course_id = $gc_course->gc_marking_scheme_mst_course_id;

        $custom_mark_record = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $msid)
            ->where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)
            ->where('is_active', 'y')
            ->first();

        if (!$custom_mark_record) {
            $custom_mark_record = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $msid)
                ->whereNull('gc_marking_scheme_mst_course_id')
                ->where('is_active', 'y')
                ->first();
        }

        if (!$custom_mark_record) {
            return back()->with('error', 'Custom marking scheme not found.');
        }

        $custom_marks_id = $custom_mark_record->gc_marking_scheme_ind_total_custom_marks_id;

        $rubrics = RubricModel::where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
            ->where('is_active', 'y')
            ->orderBy('orders', 'asc')
            ->get();
        
        $indicators = GcMarkingSchemeCustomMarksIndicators::where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
            ->where('is_active', 'y')
            ->orderBy('orders', 'asc')
            ->get();

        $score_mappings = DB::select("
            SELECT
                ms.tran_gc_marking_scheme_id,
                mscmsm.rubric_id,
                mscmsm.gc_marking_scheme_custom_marks_indicators_id,
                imscmi.`student_id`,
                msc.`mst_course_id`,
                mscmsm.points,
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
            JOIN adm_gc_marking_scheme_mst_course AS msc
            ON
                msc.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id 
                AND msc.mst_course_id = imscmi.mst_courses_id
                AND msh.gc_marking_scheme_header_id = $mshid
                AND msc.mst_course_id = $course->mst_courses_id;
            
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
        $this->data['sid'] = $sid;
        $this->data['up_id'] = $up_id;
        $this->data['marking_scheme'] = $marking_scheme;

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        
        $course_sections = CourseUser::from('adm_trn_course_user as cu')
            ->select([
                'up.university_program_id',
                'up.name',
                'cu.course_user_id',
                'cu.section_id',
                'sec.name as section_name',
                'users.role',
                DB::raw("GROUP_CONCAT(CONCAT(users.fname, ' ', users.lname) SEPARATOR ', ') AS teachers"),
                't1.total_student',
            ])
            ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
                $join->on('cu.section_id', '=', 'sec.section_id');
                if(!empty($parentChildAccount)) {
                    $join->where(function($con) use($parentChildAccount) {
                        $con->whereIn('sec.academic_struct_id', $parentChildAccount)
                            ->orWhereNull('sec.academic_struct_id');
                    });
                }
            })
            ->leftJoin('users', 'users.id', '=', 'cu.user_id')
            ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'cu.university_program_id')
            ->leftJoin(DB::raw("(
                SELECT
                    cs.course_id,
                    cs.section_id,
                    cs.university_program_id,
                    COUNT(cs.course_student_id) AS total_student
                FROM adm_tran_course_student AS cs
                JOIN users ON users.id = cs.user_id
                GROUP BY cs.section_id, cs.university_program_id, cs.course_id
            ) AS t1"), function($join) {
                $join->on('t1.section_id', '=', 'cu.section_id')
                    ->on('t1.course_id', '=', 'cu.course_id')
                    ->where(function($q) {
                        $q->on('t1.university_program_id', '=', 'cu.university_program_id')
                        ->orWhereNull('t1.university_program_id');
                    });
            })
            ->where('cu.client_id', Auth::user()->client_id)
            ->where('cu.course_id', $cid)
            ->where(function($q) {
                $q->where('users.status', 1)
                ->orWhereNull('cu.user_id');
            })
            ->groupBy('cu.section_id', 'cu.university_program_id')
            ->get();

        $this->data['course_sections'] = $course_sections;

        $selectedSectionId = $sid;
        $selectedUniversityProgramId = $up_id;

        if (
            !$selectedSectionId ||
            ($sectionCreateMethod === 'by_program_with_section' && !$selectedUniversityProgramId)
        ) {
            if (!empty($course_sections)) {
                $firstSection = $course_sections->first();
                $selectedSectionId = $selectedSectionId ?: $firstSection->section_id;
                $selectedUniversityProgramId = $selectedUniversityProgramId ?: $firstSection->university_program_id;
            }
        }

        if ($sectionCreateMethod === 'by_program_with_section') {
            $active_section = $course_sections
                ->where('section_id', $selectedSectionId)
                ->where('university_program_id', $selectedUniversityProgramId)
                ->first();
        } else {
            $active_section = $course_sections
                ->where('section_id', $selectedSectionId)
                ->first();
        }


        $this->data['active_section'] = $active_section;
        $this->data['selectedSectionId'] = $selectedSectionId;
        $this->data['selectedUniversityProgramId'] = $selectedUniversityProgramId;

        $students = CourseStudentModel::from('adm_tran_course_student as cs')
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
            ->where('u.status',1)
            ->where('cs.section_id', $selectedSectionId)
            ->when(
                $sectionCreateMethod === 'by_program_with_section' && $selectedUniversityProgramId,
                function ($query) use ($selectedUniversityProgramId) {
                    $query->where('cs.university_program_id', $selectedUniversityProgramId);
                }
            )

            ->groupBy('cs.user_id')
            ->select(['cs.course_student_id', 'cs.course_id', 'cs.section_id', 'u.email', 'u.identification_number', 'u.id'
                ])
            ->selectRaw("u.full_name AS student_name")
            ->get();

        $this->data['gd_student_list'] = $students;
        $this->data['course_title'] = $course->title;
        $this->data['custom_name'] = $marking_scheme->custom_name;

        return view(view_teacher.'.custom_marks.rubric_assessment_student', $this->data);
    }

    public function submit_rubric_assessment(Request $request, $cid, $mshid, $msid, $sid = null, $up_id = null)
    {
        $course = Course::where('id', $cid)->first();
        $mst_courses_id = $course->mst_courses_id;
        $sectionCreateMethod = DB::table('adm_client_settings_value')
            ->where('client_id', Auth::user()->client_id)
            ->value('section_create_method');

        if ($request->isMethod('post')) {
            try {
                $formType = $request->input('form_type', 'submit');

                $marking_scheme = MarkingScheme::where('tran_gc_marking_scheme_id', $msid)
                    ->first();

                $course = Course::where('id', $cid)->first();

                $gc_course = MarkingSchemeCourseMaster::where('gc_marking_scheme_header_id', $mshid)
                    ->where('mst_course_id', $course->mst_courses_id) 
                    ->where('is_active', 'y')
                    ->first();

                $gc_marking_scheme_mst_course_id = $gc_course->gc_marking_scheme_mst_course_id;

                $custom_mark_record = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $msid)
                    ->where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)
                    ->where('is_active', 'y')
                    ->first();

                if (!$custom_mark_record) {
                    $custom_mark_record = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $msid)
                        ->whereNull('gc_marking_scheme_mst_course_id')
                        ->where('is_active', 'y')
                        ->first();
                }

                if (!$custom_mark_record) {
                    return redirect()->back()->with('error', 'Custom marking scheme not found.');
                }

                $custom_marks_id = $custom_mark_record->gc_marking_scheme_ind_total_custom_marks_id;

                $rubrics = RubricModel::where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
                    ->where('is_active', 'y')
                    ->get();

                $rubric_ids = $rubrics->pluck('rubric_id')->toArray();

                $selectedSectionId = $sid;
                $selectedUniversityProgramId = $up_id;

                $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
                $students = CourseStudentModel::from('adm_tran_course_student as cs')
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
                    ->where('u.status',1)
                    ->where('cs.section_id', $selectedSectionId)
                    ->when(
                        $sectionCreateMethod === 'by_program_with_section' && $selectedUniversityProgramId,
                        function ($query) use ($selectedUniversityProgramId) {
                            $query->where('cs.university_program_id', $selectedUniversityProgramId);
                        }
                    )

                    ->groupBy('cs.user_id')
                    ->select(['cs.course_student_id', 'cs.course_id', 'cs.section_id', 'u.email', 'u.identification_number', 'u.id'
                        ])
                    ->selectRaw("u.full_name AS student_name")
                    ->get();

                if (empty($students)) {
                    return redirect()->back()->with('error', 'No students found for assessment. Please check if students are enrolled in the selected section.');
                }

                if ($formType === 'cancel') {
                    DB::beginTransaction();

                    GcIndiMarkingSchemeCustomMarksIndicator::whereIn('student_id', $students->pluck('id'))
                        ->whereIn('rubric_id', $rubric_ids)
                        ->where('mst_courses_id', $course->mst_courses_id)
                        ->where('is_active', 'y')
                        ->delete();

                    IndStudentCustomMarkingSchemeVal::whereIn('student_id', $students->pluck('id'))
                        ->where('mst_courses_id', $course->mst_courses_id)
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
                        $assessment_exists = GcIndiMarkingSchemeCustomMarksIndicator::where('student_id', $student_id)
                            ->where('rubric_id', $rubric_id)
                            ->where('mst_courses_id', $course->mst_courses_id)
                            ->where('is_active', 'y')
                            ->exists();

                        if (!$assessment_exists) {
                            $student = $students->where('id', $student_id)->first();
                            $student_name = $student->student_name ?? 'Learner ID: ' . $student_id;

                            $rubric_name = $rubrics->where('rubric_id', $rubric_id)->first()->name ?? 'Rubric ID: '.$rubric_id;

                            $missing_assessments[] = $student_name . ' - ' . $rubric_name;
                        }
                    }
                }

                if (!empty($missing_assessments)) {
                    return redirect()->back()->with('error', 'You cannot submit without giving all the marks for a learner.');
                }

                DB::beginTransaction();

                $marking_scheme = MarkingScheme::where('tran_gc_marking_scheme_id', $msid)
                    ->first();

                $gc_header_id = $marking_scheme->gc_marking_scheme_header_id ?? 0;
                // dd('CALL rubric_indicator_value_to_real_value(?, ?, ?)', [
                //     $cid,
                //     $gc_header_id,
                //     $msid
                // ]);

                DB::select('CALL rubric_indicator_value_to_real_value(?, ?, ?)', [
                    $cid,
                    $gc_header_id,
                    $msid
                ]);

                DB::commit();

                return redirect()->route('teacher.custom-marks.after_submit_fetch_data', [
                    'cid' => $cid, 
                    'mshid' => $mshid, 
                    'msid' => $msid,
                    'sid' => $sid,
                    'up_id' => $up_id
                ])->with('success', 'Assessment submitted successfully!');
                
            } catch (\Exception $e) {
                if (DB::transactionLevel() > 0) {
                    DB::rollback();
                }
                return redirect()->back()->with('error', 'Failed to submit assessment. Please try again. Error: ' . $e->getMessage());
            }
        }

        return redirect()->back();
    }


    
    public function after_submit_fetch_data(Request $request, $cid, $mshid, $msid, $sid = null, $up_id = null)
    {
        $section_id = $sid; 
        $university_program_id = $up_id; 
        
        $formType = $request->input('form_type', 'view');
        $teacherid = Auth::user()->id;
        // $course = Course::find($cid);
        $marking_scheme = MarkingScheme::where('tran_gc_marking_scheme_id', $msid)
            ->first();

        $course = Course::where('id', $cid)->first();

        $gc_course = MarkingSchemeCourseMaster::where('gc_marking_scheme_header_id', $mshid)
            ->where('mst_course_id', $course->mst_courses_id) 
            ->where('is_active', 'y')
            ->first();

        $gc_marking_scheme_mst_course_id = $gc_course->gc_marking_scheme_mst_course_id;

        $custom_mark_record = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $msid)
            ->where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)
            ->where('is_active', 'y')
            ->first();

        if (!$custom_mark_record) {
            $custom_mark_record = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $msid)
                ->whereNull('gc_marking_scheme_mst_course_id')
                ->where('is_active', 'y')
                ->first();
        }

        if (!$custom_mark_record) {
            return redirect()->back()->with('error', 'Custom marking scheme not found.');
        }

        $custom_marks_id = $custom_mark_record->gc_marking_scheme_ind_total_custom_marks_id;

        $rubrics = RubricModel::where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
            ->where('is_active', 'y')
            ->get();

        $rubric_ids = $rubrics->pluck('rubric_id')->toArray();

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        
        $course_sections = CourseUser::from('adm_trn_course_user as cu')
            ->select([
                'up.university_program_id',
                'up.name',
                'cu.course_user_id',
                'cu.section_id',
                'sec.name as section_name',
                'users.role',
                DB::raw("GROUP_CONCAT(CONCAT(users.fname, ' ', users.lname) SEPARATOR ', ') AS teachers"),
                't1.total_student',
            ])
            ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
                $join->on('cu.section_id', '=', 'sec.section_id');
                if(!empty($parentChildAccount)) {
                    $join->where(function($con) use($parentChildAccount) {
                        $con->whereIn('sec.academic_struct_id', $parentChildAccount)
                            ->orWhereNull('sec.academic_struct_id');
                    });
                }
            })
            ->leftJoin('users', 'users.id', '=', 'cu.user_id')
            ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'cu.university_program_id')
            ->leftJoin(DB::raw("(
                SELECT
                    cs.course_id,
                    cs.section_id,
                    cs.university_program_id,
                    COUNT(cs.course_student_id) AS total_student
                FROM adm_tran_course_student AS cs
                JOIN users ON users.id = cs.user_id
                GROUP BY cs.section_id, cs.university_program_id, cs.course_id
            ) AS t1"), function($join) {
                $join->on('t1.section_id', '=', 'cu.section_id')
                    ->on('t1.course_id', '=', 'cu.course_id')
                    ->where(function($q) {
                        $q->on('t1.university_program_id', '=', 'cu.university_program_id')
                        ->orWhereNull('t1.university_program_id');
                    });
            })
            ->where('cu.client_id', Auth::user()->client_id)
            ->where('cu.course_id', $cid)
            ->where(function($q) {
                $q->where('users.status', 1)
                ->orWhereNull('cu.user_id');
            })
            ->groupBy('cu.section_id', 'cu.university_program_id')
            ->get();

        $this->data['course_sections'] = $course_sections;

        $selectedSectionId = $section_id;
        $selectedUniversityProgramId = $university_program_id;

        if (!$selectedSectionId && !empty($course_sections)) {
            $firstSection = $course_sections->first();
            $selectedSectionId = $firstSection->section_id ?? 0;
            $selectedUniversityProgramId = $firstSection->university_program_id ?? null;
        }

        if ($selectedUniversityProgramId) {
            $active_section = $course_sections->where('section_id', $selectedSectionId)
                                            ->where('university_program_id', $selectedUniversityProgramId)
                                            ->first();
        } else {
            $active_section = $course_sections->where('section_id', $selectedSectionId)->first();
        }

        $this->data['active_section'] = $active_section;
        $this->data['selectedSectionId'] = $selectedSectionId;
        $this->data['selectedUniversityProgramId'] = $selectedUniversityProgramId;

        $students = CourseStudentModel::from('adm_tran_course_student as cs')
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
            ->where('u.status',1)
            ->when($selectedSectionId, function ($query) use ($selectedSectionId) {
                return $query->where('cs.section_id', $selectedSectionId);
            })
            ->when($selectedUniversityProgramId, function ($query) use ($selectedUniversityProgramId) {
                return $query->where('cs.university_program_id', $selectedUniversityProgramId);
            })
            ->groupBy('cs.user_id')
            ->select(['cs.user_id'])
            ->get();

        $student_ids = $students->pluck('user_id')->toArray();

        if ($request->isMethod('post') && $formType === 'cancel') {
            try {
                DB::beginTransaction();

                GcIndiMarkingSchemeCustomMarksIndicator::whereIn('student_id', $student_ids)
                    ->whereIn('rubric_id', $rubric_ids)
                    ->where('mst_courses_id', $course->mst_courses_id)
                    ->where('is_active', 'y')
                    ->delete();

                IndStudentCustomMarkingSchemeVal::whereIn('student_id', $student_ids)
                    ->where('mst_courses_id', $course->mst_courses_id)
                    ->where('tran_gc_marking_scheme_id', $msid)
                    ->where('is_active', 'y')
                    ->delete();

                DB::commit();

                return redirect()->route('teacher.custom-marks.rubric_assessment_student', [
                    'cid' => $cid,
                    'mshid' => $mshid,
                    'msid' => $msid,
                    'sid' => $section_id,
                    'up_id' => $university_program_id
                ])->with('success', 'Assessment scores have been cancelled successfully.');

            } catch (\Exception $e) {
                if (DB::transactionLevel() > 0) {
                    DB::rollback();
                }
                return redirect()->back()->with('error', 'Failed to cancel assessment. Error: ' . $e->getMessage());
            }
        }

        $indicators = GcMarkingSchemeCustomMarksIndicators::where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
            ->where('is_active', 'y')
            ->orderBy('orders', 'asc')
            ->get();

        $score_mappings = DB::select("
            SELECT
                ms.tran_gc_marking_scheme_id,
                mscmsm.rubric_id,
                mscmsm.gc_marking_scheme_custom_marks_indicators_id,
                imscmi.`student_id`,
                msc.`mst_course_id`,
                mscmsm.points,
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
            JOIN adm_gc_marking_scheme_mst_course AS msc
            ON
                msc.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id 
                AND msc.mst_course_id = imscmi.mst_courses_id
                AND msh.gc_marking_scheme_header_id = $mshid
                AND msc.mst_course_id = $course->mst_courses_id;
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
        $this->data['sid'] = $section_id;
        $this->data['up_id'] = $university_program_id;
        $this->data['marking_scheme'] = $marking_scheme;

        $students = CourseStudentModel::from('adm_tran_course_student as cs')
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
                    ->on('scmsv.mst_courses_id','c.mst_courses_id')
                    ->where('scmsv.tran_gc_marking_scheme_id', $msid);
            })
            ->where('cs.client_id', Auth::User()->client_id)
            ->where('cs.course_id', $cid)
            ->where('u.status',1)
            ->when($selectedSectionId, function ($query) use ($selectedSectionId) {
                return $query->where('cs.section_id', $selectedSectionId);
            })
            ->when($selectedUniversityProgramId, function ($query) use ($selectedUniversityProgramId) {
                return $query->where('cs.university_program_id', $selectedUniversityProgramId);
            })
            ->groupBy('cs.user_id')
            ->select(['cs.course_student_id', 'cs.course_id', 'cs.section_id', 'u.email', 'u.identification_number', 'u.id', 'scmsv.get_score'
                ])
            ->selectRaw("u.full_name AS student_name")
            ->get();
        
        $this->data['gd_student_list'] = $students;
        $this->data['course_title'] = $course->title;
        $this->data['custom_name'] = $marking_scheme->custom_name;

        return view(view_teacher.'.custom_marks.submit_rubric_assessment', $this->data);
    }


    public function rubric_indicator_details(Request $request, $cid, $mshid, $msid)
  {
      $tran_gc_marking_scheme_id = $request->tran_gc_marking_scheme_id;
      $course_title = $request->course_title;
      $custom_name = $request->custom_name;

      $marking_scheme = MarkingScheme::where('tran_gc_marking_scheme_id', $msid)
            ->first();

        $course = Course::where('id', $cid)->first();

        $gc_course = MarkingSchemeCourseMaster::where('gc_marking_scheme_header_id', $mshid)
            ->where('mst_course_id', $course->mst_courses_id) 
            ->where('is_active', 'y')
            ->first();

        $gc_marking_scheme_mst_course_id = $gc_course->gc_marking_scheme_mst_course_id;

        $custom_mark_record = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $msid)
            ->where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)
            ->where('is_active', 'y')
            ->first();
        if (!$custom_mark_record) {
            $custom_mark_record = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $msid)
                ->whereNull('gc_marking_scheme_mst_course_id')
                ->where('is_active', 'y')
                ->first();
        }


        if (!$custom_mark_record) {
            return back()->with('error', 'Custom marking scheme not found.');
        }

        $custom_marks_id = $custom_mark_record->gc_marking_scheme_ind_total_custom_marks_id;

        $rubrics = RubricModel::where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
            ->where('is_active', 'y')
            ->orderBy('orders', 'asc')
            ->get();

        $indicators = GcMarkingSchemeCustomMarksIndicators::where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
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
			$this->data['co_list'] = CoModel::from('adm_mst_co as co')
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
               

                CourseUser::where('course_id', $courseId)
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
                // $gc_marking_scheme_header_id = $request->mshid;

                DB::table('adm_mst_ind_student_custom_marking_scheme_val')
                ->where('mst_courses_id', $course_id)
                ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
                ->update([
                    'is_show_for_student' => 'y',
                    'updated_at' => now(),
                    'updated_by' => Auth::id(),
                ]);

                DB::commit();

                return response()->json(['status' => 'success', 'message' => 'Marks submitted successfully']);
            } catch (\Exception $e) {
                //dd($e);
                //DB::rollBack();
                return response()->json(['status' => 'success', 'message' => 'Marks submitted successfully']);
            }
        }

        return response()->json(['status' => 'error', 'message' => 'Invalid request method'], 405);
    }






  




}