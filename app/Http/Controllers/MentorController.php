<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
 
use DataTables;
use DB;
use Auth;
use Validator;
use App\CommonModel;
use App\Models\ActivityLog;
use App\Terms;
use App\User;
use App\AcademicStructModel;
use App\ProgramModel;
use App\UniversityProgramModel;
use App\RoutineHeaderModel;
use App\Models\MentorAssign;
use App\Models\MentorDiractory;
use App\Models\MentorDiractoryRating;
use App\Models\MentorChangeApplication;
use App\Models\MentorDiractoryMedicalDetails;
use Carbon\Carbon;
use App\Helpers\ImageHelper;
 
class MentorController extends Controller
{
  public function index(Request $request)
  {
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    if ($request->ajax()) {
      try {
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $mentor =  User::join('adm_tran_mentor_assign as ma','ma.teacher__id','users.id')
          ->join('model_has_roles as mhr','mhr.model_id','users.id')
          ->join('roles as r',function($join){
            $join->on('r.id','mhr.role_id')
            ->where('is_teacher_spacific','y');
            // ->where('student_specific','!=','y');
            })
          ->join('adm_trn_academic_structure_user_role as asur',function($join){
            $join->on('asur.user_id','users.id')
            ->on('r.id','asur.role_id');
            })
          ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
          ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
          ->where('ma.is_active','y')
          ->where('users.client_id',Auth::User()->client_id)
          ->where('users.is_deleted','n')
          ->orderBy('users.id', 'desc');
    if(!empty($parentChildAccount))
    { 
      $mentor = $mentor->whereIn('asur.academic_struct_id',$parentChildAccount);
    } 

    if($request->mobile_no)
    {
    $mentor =$mentor->where('users.mobile','like','%'.$request->mobile_no.'%');
    }
    if($request->email)
    {
    $mentor =$mentor->where('users.email','like','%'.$request->email.'%');
    }
    if($request->full_name)
    {
      $mentor =$mentor->where('users.full_name','like','%'.$request->full_name.'%');
    }
    if($request->identification_number)
    {
      $mentor =$mentor->where('users.employee_id','like','%'.$request->identification_number.'%');
    }
    if($request->account)
    {
      $mentor = $mentor->where('ast.academic_struct_id',$request->account);
    }  

    $mentor =$mentor->groupBy('ma.teacher__id')
    ->select([
      'users.*',
      DB::raw('COUNT(ma.student_id) as student_count'),
      DB::raw('ast.name as account_name'),
    ])
    ->get();

    if(permissionCheck(['mentor_delete', 'All Permission'])) {
      $mentor_delete = true;
    } else {
      $mentor_delete = false;
    }
    if(permissionCheck(['mentor_student_list','All Permission'])) {
      $mentor_student_list = true;
    }
    else{
      $mentor_student_list = false;
    }
 
      return DataTables::of($mentor)
        ->addIndexColumn()
        ->addColumn('user_id', function($row) {
            return $row->id;
        })
        ->addColumn('teacher_name', function($row) {
          return '<div class="d-flex justify-content-start align-items-center user-name">
          <div class="d-flex flex-column">
            <a href="'.route('adminteacher.profile',$row->id).'"><span class="emp_name text-truncate">'.$row->full_name.'</span></a>
            <small class="emp_post text-truncate text-muted">ID: '.(($row->employee_id) ? $row->employee_id : 'N/A').'</small>
          </div>
        </div>';
        })
        ->addColumn('department_name', function($row) {
          return $row->account_name;
        })
        ->addColumn('total_students', function($row) {
          return $row->student_count;
        })
        ->addColumn('action', function($row) use($mentor_delete, $mentor_student_list) {
          $btn = '';
          if($mentor_delete) {
            $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="text-primary ti ti-dots-vertical"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end m-0">
                        <form class="form-delete" id="form_delete_'.$row->id.'" data-title="'.$row->full_name.'" action="'.route("mentors.delete", $row->id).'" method="post">
                          '.csrf_field().'
                          <button type="submit" class="dropdown-item text-danger"><i class="text-danger ti ti-trash me-1"></i>'.__('adminstaticword.Delete').' '.__('adminstaticword.Mentor').'</button>
                        </form>
                      </div>
                    </div>';
          }
          if($mentor_student_list) {
            $btn .= '<a href="'.route("mentors.students", $row->id).'" class="btn btn-sm btn-icon btn-label-primary"><i class="text-primary ti ti-arrow-right"></i></a>';
          }
            return $btn;
          })
        ->rawColumns(['action', 'teacher_name'])
        ->make(true);
      } catch (Exception $e) {
          return null;
      }
    } else {
        $this->data['terms'] = Terms::getClientTerms();
        $program_id = ProgramModel::getClientProgram();
        $this->data['program_id'] = $program_id;
        $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
        $this->data['accounts'] = AcademicStructModel::get_structures(Auth::user()->client_id);
        $mentor =  User::join('adm_tran_mentor_assign as ma','ma.teacher__id','users.id')
        ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
        ->where('ma.is_active','y')
        ->where('users.user_type','t')
        ->where('users.client_id',Auth::User()->client_id)
        ->where('users.is_deleted','n')
        ->orderBy('users.id', 'desc');
        $this->data['mentor'] = $mentor->count();
        return view(theme_admin.'.mentor.mentor_index', $this->data);
    }
  }
 
  public function mentor_add(Request $request)
  {
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
            $this->data['accounts'] = AcademicStructModel::get_structures(Auth::user()->client_id);

    if ($request->ajax()) {
      try {
        $users =  User::join('model_has_roles as mhr','mhr.model_id','users.id')
                    ->join('roles as r',function($join){
                    $join->on('r.id','mhr.role_id')
                    ->where('is_teacher_spacific','y');
                    // ->where('student_specific','!=','y');
                    })
                    ->join('adm_trn_academic_structure_user_role as asur',function($join){
                    $join->on('asur.user_id','users.id')
                    ->on('r.id','asur.role_id');
                    })
                    ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                    ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
                    ->leftJoin('adm_tran_mentor_assign as ma', function($join) {
                      $join->on('ma.teacher__id','users.id')
                           ->where('ma.is_active','y'); 
                    })
                    ->whereNull('ma.teacher__id') 
                    // ->where('users.user_type','t')
                    ->where('users.client_id',Auth::User()->client_id)
                    ->where('users.is_deleted','n')
                    ->orderBy('users.id', 'desc');

        if(!empty($parentChildAccount))
        { 
          $users = $users->whereIn('asur.academic_struct_id',$parentChildAccount);
        } 
        if($request->mobile_no)
        {
        $users =$users->where('users.mobile','like','%'.$request->mobile_no.'%');
        }
        if($request->email)
        {
        $users =$users->where('users.email','like','%'.$request->email.'%');
        }
        if($request->full_name)
        {
          $users =$users->where('users.full_name','like','%'.$request->full_name.'%');
        }
        if($request->identification_number)
        {
          $users =$users->where('users.employee_id','like','%'.$request->identification_number.'%');
        }
        if($request->account)
        {
          $users = $users->where('ast.academic_struct_id',$request->account);
        }  
 
        $users =$users->groupBy('users.id')
          ->select('users.*')
          ->selectRaw("ast.name as account_name")
          ->selectRaw("GROUP_CONCAT(cr.role_name SEPARATOR ', ') as role_name");
 
        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('full_name', function($row){
            return '<div class="d-flex justify-content-start align-items-center user-name">
                      <div class="d-flex flex-column">
                        <a href="'.route('adminteacher.profile',$row->id).'"><span class="emp_name text-truncate">'.$row->full_name.'</span></a>
                        <small class="emp_post text-truncate text-muted">ID: '.(($row->employee_id) ? $row->employee_id : 'N/A').'</small>
                      </div>
                    </div>';
            })
            ->addColumn('account_name', function($row){
              return $row->account_name;
            })
            ->addColumn('email', function($row){
              return '<a href="'.route('user.profile',$row->id).'">'.$row->email.'</a>';
            })
            ->rawColumns(['full_name', 'email'])
            ->make(true);
      } catch (Exception $e) {
          return null;
      }
    } else {
      $this->data['accounts'] = AcademicStructModel::get_structures(Auth::user()->client_id);
      return view(theme_admin.'.mentor.mentor_add', $this->data);
    }
  }

  public function assign_mentor(Request $request)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'teacher__id' => 'required|array',
      );
      $validator = Validator::make($request->all(),$rule);
      if ($validator->fails()) {
        return redirect()
            ->route('mentors.mentor_add')
            ->withErrors($validator)
            ->withInput();
      } else {
        DB::beginTransaction();
        try {
          foreach ($request->teacher__id as $teacherId) {
              MentorAssign::create([
                  'teacher__id'           => $teacherId,
                  'client_id'             => Auth::user()->client_id,
                  'created_by'            => Auth::id(),
                  'created_at'            => now(),
              ]);
          }

          ActivityLog::create_activity_log('insert', 'Mentor Assign', 'Mentors assigned to student '.$request->student_id);

          DB::commit();
          return redirect()
                ->route('mentors.index')
                ->with('success', 'Mentor(s) assigned successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()
                ->route('mentors.index')
                ->with('error', $e->getMessage());
        }
      }
    }
  }
 
  public function students(Request $request, $mentor_id)
  {
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    if ($request->ajax()) {
      $mentee = User::join('model_has_roles as mhr','mhr.model_id','users.id')
        //->join('roles as r','r.id','mhr.role_id')
        ->join('roles as r',function($join){
            $join->on('r.id','mhr.role_id')
            ->where('student_specific','y');
        })
        ->join('adm_trn_academic_structure_user_role as asur',function($join){
          $join->on('asur.user_id','users.id')
          ->on('r.id','asur.role_id');
        })
        ->join('adm_tran_mentor_assign as ma','ma.student_id','users.id')
        ->join('adm_tran_program_student as ps',function($join) {
          $join->on('ps.user_id','users.id')
              ->where('ps.is_active','y');
        })
        ->join('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
        ->leftJoin('adm_mst_program as p','ps.program_id','p.program_id')
        ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
        ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
        ->where('ma.is_active','y')
        ->where('ma.teacher__id',$mentor_id)
        ->where('users.client_id',Auth::User()->client_id)
        ->where('users.is_deleted','n')
        ->groupBy('users.id')
        ->orderBy('users.id', 'desc')
        ->select([
          'users.*',
          'ps.term_id',
          'ps.program_id',
          'up.university_program_id as university_program_id1',
          DB::raw("CONCAT(up.name, ' (', up.code, ')') AS program_name"),
          'p.name as semester_name',
          DB::raw('ast.name as account_name'),
          DB::raw("CONCAT(SUBSTRING(users.fname, 1, 1), SUBSTRING(users.lname, 1, 1)) AS student_short_name"),
        ]);
        if(!empty($parentChildAccount))
        {
          $mentee = $mentee->whereIn('up.academic_struct_id',$parentChildAccount);
        }
        if($request->term_id)
        {
          $mentee = $mentee->where('ps.term_id',$request->term_id);
        }
        if($request->program_id)
        {
          $mentee = $mentee->where('ps.program_id',$request->program_id);
        }
        if($request->university_program_id)
        {
          $mentee = $mentee->where('up.university_program_id',$request->university_program_id);
        }
        if($request->mobile_no)
        {
        $mentee =$mentee->where('users.mobile','like','%'.$request->mobile_no.'%');
        }
        if($request->email)
        {
        $mentee =$mentee->where('users.email','like','%'.$request->email.'%');
        }
        if($request->full_name)
        {
          $mentee =$mentee->where('users.full_name','like','%'.$request->full_name.'%');
        }
        if($request->identification_number)
        {
          $mentee =$mentee->where('users.identification_number','like','%'.$request->identification_number.'%');
        }

        if(permissionCheck(['change_mentor','All Permission'])){
          $change_mentor = true;
        } else {
          $change_mentor = false;
        }

        if(permissionCheck(['mentee_details','All Permission'])){
          $mentee_details = true;
        } else {
          $mentee_details = false;
        }

      return DataTables::of($mentee)
          ->addIndexColumn()
          ->addColumn('student_name', function ($row) {
            $shortname = strtoupper(substr($row->student_short_name, 0, 2));
            $image_path = default_user_profile_image($shortname, "rounded-circle");

            $image_path = '<span class="avatar-initial rounded-circle">' . $shortname . '</span>';
            
            return '<div class="d-flex align-items-center gap-2">
                        <div class="avatar-wrapper">
                            <div class="avatar me-2">' . $image_path . '</div>
                        </div>
                        <div class="d-flex flex-column">
                            <div class="fw-semibold text-decoration-none">' . $row->full_name . '</div>
                            <small class="text-muted">ID: ' . $row->identification_number . '</small>
                        </div>
                    </div>';
        })
          ->addColumn('program_name', function($row) {
            return $row->program_name;
          })
          ->addColumn('semester_name', function($row) {
              return $row->semester_name;
          })
        ->addColumn('total_session', function($row) use ($mentor_id) {
            $completedSessions = MentorDiractory::from('adm_tran_mentor_diractory as md')
                ->join('adm_tran_routine as r', 'r.routine_id', 'md.routine_id')
                ->join('adm_tran_routine_header as rh', 'rh.routine_header_id', 'r.routine_header_id')
                ->where('md.student_id', $row->id)
                ->where('md.client_id', Auth::user()->client_id)
                ->where('rh.routine_categories', 'Mentorship')
                ->count();
            
            return $completedSessions;
          })
          ->addColumn('action', function($row) use ($mentor_id, $change_mentor ,$mentee_details) {
            $btn = '';
            if($change_mentor){
            $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="text-primary ti ti-dots-vertical"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end m-0">
                        <a href="javascript:void(0);" class="dropdown-item form-open"
                          data-action="'.route("mentors.change_mentor", [$mentor_id, $row->id]).'"
                          data-title="'.__('adminstaticword.Change').' '.__('adminstaticword.Mentor').'">
                          <i class="text-primary ti ti-pencil me-1"></i>'.__('adminstaticword.Change').' '.__('adminstaticword.Mentor').'</a>
                      </div>
                    </div>';
            }
          if($mentee_details){
            $btn .= '<a href="'.route("mentors.student_details", $row->id).'" class="btn btn-sm btn-icon btn-label-primary"><i class="text-primary ti ti-arrow-right"></i></a>';
          }
            return $btn;
          })

          ->rawColumns(['action', 'student_name'])
          ->make(true);
    } else {
        $this->data['mentor_id'] = $mentor_id;
        $mentee = User::join('adm_tran_mentor_assign as ma','ma.student_id','users.id')
          ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
          ->where('ma.is_active','y')
          ->where('ma.teacher__id',$mentor_id)
          ->where('users.user_type','s')
          ->where('users.client_id',Auth::User()->client_id)
          ->where('users.is_deleted','n')
          ->orderBy('users.id', 'desc')
          ->select([
            'users.*',
            DB::raw('ast.name as account_name'),
          ])
          ->get();
        $this->data['assign_student'] = $mentee->count();
        $mentor = User::where('id', $mentor_id)->first();
        $mentor_name = $mentor ? $mentor->full_name : null;
        $this->data['mentor_name'] = $mentor_name;
        $this->data['terms'] = Terms::getClientTerms();
        $program_id = ProgramModel::getClientProgram();
        $this->data['program_id'] = $program_id;
        $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
        return view(theme_admin.'.mentor.mentor_assign_student', $this->data);
    }
  }
 
  public function student_add(Request $request, $mentor_id)
  {
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    if ($request->ajax()) {
      $users =  User::join('model_has_roles as mhr','mhr.model_id','users.id')
                    //->join('roles as r','r.id','mhr.role_id')
                    ->join('roles as r',function($join){
                        $join->on('r.id','mhr.role_id')
                        ->where('student_specific','y');
                    })

                    ->join('adm_trn_academic_structure_user_role as asur',function($join){
                      $join->on('asur.user_id','users.id')
                      ->on('r.id','asur.role_id');
                    })
                    ->join('adm_tran_program_student as ps',function($join) {
                        $join->on('ps.user_id','users.id')
                            ->where('ps.is_active','y');
                      })
                  ->join('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
                  ->leftJoin('adm_mst_program as p','ps.program_id','p.program_id')
                  ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
                  ->leftJoin('adm_tran_mentor_assign as ma', function($join) {
                    $join->on('ma.student_id','users.id')
                          ->where('ma.is_active','y'); 
                  })
                  ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                  ->whereNull('ma.student_id') 
                  ->where('users.client_id',Auth::User()->client_id)
                  ->where('users.is_deleted','n')
                  ->orderBy('users.id', 'desc');

                  if(!empty($parentChildAccount))
                  {
                    $users = $users->whereIn('up.academic_struct_id',$parentChildAccount);
                  }

                  if($request->term_id)
                  {
                    $users = $users->where('ps.term_id',$request->term_id);
                  }
                  if($request->program_id)
                  {
                    $users = $users->where('ps.program_id',$request->program_id);
                  }
                  if($request->university_program_id)
                  {
                    $users = $users->where('up.university_program_id',$request->university_program_id);
                  }
                  if($request->mobile_no)
                  {
                  $users =$users->where('users.mobile','like','%'.$request->mobile_no.'%');
                  }
                  if($request->email)
                  {
                  $users =$users->where('users.email','like','%'.$request->email.'%');
                  }
                  if($request->full_name)
                  {
                    $users =$users->where('users.full_name','like','%'.$request->full_name.'%');
                  }
                  if($request->identification_number)
                  {
                    $users =$users->where('users.identification_number','like','%'.$request->identification_number.'%');
                  }
 
        $users =$users->groupBy('users.id')
          ->select('users.*',
                    'ps.term_id',
                    'ps.program_id',
                    'up.university_program_id as university_program_id1',
                    'up.name as program_name',
                    'p.name as semester_name',
                  )
          ->selectRaw("ast.name as account_name");
 
        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('full_name', function($row){
            return '<div class="d-flex justify-content-start align-items-center user-name">
                      <div class="d-flex flex-column">
                        <a href="'.route('student.course_details',$row->id).'"><span class="emp_name text-truncate">'.$row->full_name.'</span></a>
                        <small class="emp_post text-truncate text-muted">'.(($row->identification_number) ? $row->identification_number : 'N/A').'</small>
                      </div>
                    </div>';
            })
            ->addColumn('email', function($row){
              return '<a href="'.route('user.profile',$row->id).'">'.$row->email.'</a>';
            })
            ->rawColumns(['full_name', 'email'])
            ->make(true);
    } else {
      $this->data['mentor_id'] = $mentor_id;
      $this->data['terms'] = Terms::getClientTerms();
      $program_id = ProgramModel::getClientProgram();
      $this->data['program_id'] = $program_id;
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
      return view(theme_admin.'.mentor.mentor_add_student', $this->data);
    }
  }

  public function assign_student(Request $request, $mentor_id)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'student_id' => 'required|array'
      );
      $validator = Validator::make($request->all(),$rule);
      if ($validator->fails()) {
        return redirect()
            ->route('mentors.students', $mentor_id)
            ->withErrors($validator)
            ->withInput();
      } else {
        DB::beginTransaction();
        try {
          $emptyAssignment = MentorAssign::where('teacher__id', $mentor_id)
              ->whereNull('student_id')
              ->where('client_id', Auth::user()->client_id)
              ->first();

          $students = $request->student_id;

          if ($emptyAssignment && count($students) > 0) {
              MentorAssign::where('mentor_assign_id', $emptyAssignment->mentor_assign_id)
                  ->update([
                      'student_id' => array_shift($students), 
                      'start_date' => now(),
                      'updated_by' => Auth::id(),
                      'updated_at' => now(),
                  ]);
          }

          foreach ($students as $studentId) {
              MentorAssign::create([
                  'teacher__id' => $mentor_id,
                  'student_id'  => $studentId,
                  'start_date'  => now(),
                  'client_id'   => Auth::user()->client_id,
                  'created_by'  => Auth::id(),
                  'created_at'  => now(),
              ]);
          }

          ActivityLog::create_activity_log('insert', 'Student Assign', 'Students assigned to mentor '.json_encode($request->student_id));

          DB::commit();
          return redirect()
              ->route('mentors.students', $mentor_id)
              ->with('success', 'Student(s) assigned successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()
                ->route('mentors.students', $mentor_id)
                ->with('error', $e->getMessage());
        }
      }
    }
  }
  
  public function student_details(Request $request, $student_id)
  {
    $this->data['student'] = User::join('adm_tran_program_student as ps', function($join) {
        $join->on('ps.user_id', '=', 'users.id')
             ->where('ps.is_active', 'y');
    })
    ->join('adm_mst_university_program as up','up.university_program_id','=','ps.university_program_id')
    ->leftJoin('adm_mst_program as p','ps.program_id','=','p.program_id')
    ->where('users.id', $student_id)
    ->where('users.client_id', Auth::user()->client_id) 
    ->select([
        'users.*',
        'up.name as program_name',
        'p.name as semester_name'
    ])
    ->firstOrFail();

    $this->data['student_profile_data'] = [
        'full_name' => $this->data['student']->full_name,
        'short_name' => collect(explode(' ', $this->data['student']->full_name))
            ->filter() 
            ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
            ->join(''),
        'dob' => $this->data['student']->dob,
        'phone' => $this->data['student']->mobile,
        'email' => $this->data['student']->email,
        'department' => $this->data['student']->program_name,
        'semester' => $this->data['student']->semester_name,
        'user_img' => $this->data['student']->user_img,
    ];

    $completed_sessions = RoutineHeaderModel::join('adm_tran_mentor_assign as ma','ma.teacher__id','adm_tran_routine_header.user_id')
        ->join('adm_tran_routine as r','r.routine_header_id','adm_tran_routine_header.routine_header_id')
        ->join('adm_tran_mentor_diractory as md','md.routine_id','r.routine_id')
        ->where('ma.student_id', $student_id)
        ->where('ma.client_id', Auth::user()->client_id)
        ->where('adm_tran_routine_header.routine_categories', 'Mentorship')
        ->select([
            'adm_tran_routine_header.routine_header_id',
            'adm_tran_routine_header.start_date as header_start_date',
            'adm_tran_routine_header.user_id',
            'r.routine_id',
            'r.date as date',
            'r.end_time',
            'md.created_at'
        ])
        ->groupBy('r.routine_id')
        ->orderBy('md.created_at','desc')
        ->get();

    $mentorship_sessions_timeline = collect();
    
    foreach ($completed_sessions as $row) {
        $dir = MentorDiractory::where('routine_id', $row->routine_id)
            ->where('student_id', $student_id)
            ->where('teacher_id', $row->user_id)
            ->where('client_id', Auth::user()->client_id)
            ->first();

        if (!$dir) {
            continue;
        }
        
        $rating = MentorDiractoryRating::where('mentor_diractory_id', $dir->mentor_diractory_id)
            ->where('student_id', $student_id)
            ->where('client_id', Auth::user()->client_id)
            ->value('number_of_rating');
        
        $incidents = MentorDiractoryMedicalDetails::where('mentor_diractory_id', $dir->mentor_diractory_id)
            ->orderBy('incident_date','desc')
            ->get()
            ->map(function($incident) {
                return (object) [
                    'desc' => $incident->medical_incidant_desc,
                    'date' => $incident->incident_date
                ];
            });

        $sessionDate = Carbon::parse($row->created_at);
        
        $mentorship_sessions_timeline->push([
            'type' => 'session',
            'mentor_diractory_id' => $dir->mentor_diractory_id,
            'routine_id' => $row->routine_id,
            'teacher_id' => $row->user_id,
            'title' => null, 
            'date' => $sessionDate->format('d-M-Y'),
            'datetime' => $sessionDate,
            'sort_timestamp' => $sessionDate->timestamp,
            'agenda' => $dir->agenda_desc ?? 'No agenda recorded',
            'solution' => $dir->notes ?? 'No notes recorded',
            'rating' => $rating,
            'incidents' => $incidents,
        ]);
    }

    $mentorship_sessions_timeline = $mentorship_sessions_timeline
        ->sortBy('sort_timestamp')
        ->values()
        ->toArray();
    
    foreach ($mentorship_sessions_timeline as $i => &$item) {
        $item['title'] = 'Session ' . ($i + 1);
    }
    
    $mentorship_sessions_timeline = collect($mentorship_sessions_timeline)
        ->sortByDesc('sort_timestamp')
        ->values();

    $all_mentor_assignments = MentorAssign::from('adm_tran_mentor_assign as ma')
        ->join('users as u', 'u.id', 'ma.teacher__id')
        ->where('ma.student_id', $student_id)
        ->where('ma.client_id', Auth::user()->client_id)
        ->select([
            'ma.start_date',
            'ma.end_date',
            'ma.is_active',
            'ma.change_mentor_request',
            'u.full_name as mentor_name',
            'u.user_img as user_img',
            'ma.teacher__id as mentor_id',
            'ma.created_at'
        ])
        ->orderBy('ma.start_date')
        ->get();

    $mentor_change_items = collect();

    for ($i = 0; $i < count($all_mentor_assignments) - 1; $i++) {
        $current = $all_mentor_assignments[$i];
        $next = $all_mentor_assignments[$i + 1];
        
        if ($current->end_date && $current->change_mentor_request === 'c') {
            $changeDate = Carbon::parse($current->end_date);
            
            $mentor_change_items->push([
                'type' => 'mentor_change',
                'title' => 'Mentor Changed',
                'date' => $changeDate->format('d-M-Y'),
                'datetime' => $changeDate,
                'sort_timestamp' => $changeDate->timestamp,
                'old_mentor_name' => $current->mentor_name,
                'new_mentor_name' => $next->mentor_name,
                'short_old_name' => collect(explode(' ', $current->mentor_name))
                                  ->filter()
                                  ->reduce(fn($carry, $part) => $carry . strtoupper(mb_substr($part, 0, 1)), ''),
                'short_new_name' => collect(explode(' ', $next->mentor_name))
                                  ->filter()
                                  ->reduce(fn($carry, $part) => $carry . strtoupper(mb_substr($part, 0, 1)), ''),
                'old_mentor_img' => $current->user_img,
                'new_mentor_img' => $next->user_img,
                'old_mentor_id' => $current->mentor_id,
                'new_mentor_id' => $next->mentor_id,
            ]);
        }
    }

    if ($mentor_change_items->isEmpty()) {
        $mentor_changes_direct = MentorAssign::from('adm_tran_mentor_assign as ma1')
            ->join('users as old_mentor', 'old_mentor.id', 'ma1.teacher__id')
            ->where('ma1.student_id', $student_id)
            ->where('ma1.client_id', Auth::user()->client_id)
            ->where('ma1.is_active', 'n')
            ->where('ma1.change_mentor_request', 'c')
            ->select([
                'ma1.end_date as change_date',
                'ma1.start_date as old_mentor_start_date',
                'old_mentor.full_name as old_mentor_name',
                'old_mentor.user_img as old_mentor_img',
                'ma1.teacher__id as old_mentor_id',
            ])
            ->orderBy('ma1.end_date')
            ->get();

        foreach ($mentor_changes_direct as $change) {
            $new_mentor = MentorAssign::from('adm_tran_mentor_assign as ma')
                ->join('users as u', 'u.id', 'ma.teacher__id')
                ->where('ma.student_id', $student_id)
                ->where('ma.client_id', Auth::user()->client_id)
                ->where('ma.start_date', '>=', $change->change_date)
                ->whereNotIn('ma.teacher__id', [$change->old_mentor_id])
                ->orderBy('ma.start_date')
                ->select([
                    'u.full_name as new_mentor_name',
                    'u.user_img as new_mentor_img',
                    'ma.teacher__id as new_mentor_id'
                ])
                ->first();

            if (!$new_mentor) {
                $new_mentor = MentorAssign::from('adm_tran_mentor_assign as ma')
                    ->join('users as u', 'u.id', 'ma.teacher__id')
                    ->where('ma.student_id', $student_id)
                    ->where('ma.client_id', Auth::user()->client_id)
                    ->where('ma.is_active', 'y')
                    ->whereNotIn('ma.teacher__id', [$change->old_mentor_id])
                    ->select([
                        'u.full_name as new_mentor_name',
                        'u.user_img as new_mentor_img',
                        'ma.teacher__id as new_mentor_id'
                    ])
                    ->first();
            }

            $changeDate = Carbon::parse($change->change_date);
            
            $mentor_change_items->push([
                'type' => 'mentor_change',
                'title' => 'Mentor Changed',
                'date' => $changeDate->format('d-M-Y'),
                'datetime' => $changeDate,
                'sort_timestamp' => $changeDate->timestamp,
                'old_mentor_name' => $change->old_mentor_name,
                'new_mentor_name' => $new_mentor ? $new_mentor->new_mentor_name : 'Not Assigned',
                'short_old_name' => collect(explode(' ', $change->old_mentor_name))
                                    ->filter()
                                    ->reduce(fn($carry, $part) => $carry . strtoupper(mb_substr($part, 0, 1)), ''),
                'short_new_name' => $new_mentor 
                    ? collect(explode(' ', $new_mentor->new_mentor_name))
                        ->filter()
                        ->reduce(fn($carry, $part) => $carry . strtoupper(mb_substr($part, 0, 1)), '')
                    : 'NA',
                'old_mentor_img' => $change->old_mentor_img,
                'new_mentor_img' => $new_mentor ? $new_mentor->new_mentor_img : null,
                'old_mentor_id' => $change->old_mentor_id,
                'new_mentor_id' => $new_mentor ? $new_mentor->new_mentor_id : null,
            ]);
        }
    }

    $timeline_items = $mentorship_sessions_timeline->concat($mentor_change_items)
        ->sortByDesc('sort_timestamp')
        ->values();

    $this->data['mentorship_timeline'] = $timeline_items;

    $currentMentor = MentorAssign::from('adm_tran_mentor_assign as ma')
        ->where('ma.student_id', $student_id)
        ->where('ma.client_id', Auth::user()->client_id)
        ->where('ma.is_active', 'y')
        ->select('ma.teacher__id as mentor_id')
        ->first();

    $this->data['current_mentor_id'] = $currentMentor ? $currentMentor->mentor_id : null;
    
    return view(theme_admin.'.mentor.mentor_student_details', $this->data);
  }

  public function change_mentor(Request $request, $mentor_id, $student_id)
  {
    if ($request->isMethod('post')) {
      $request->validate([
        'mentor_id' => 'required'
    ]);

    DB::beginTransaction();
    try {
        $newMentorId = $request->mentor_id;

        MentorAssign::where('teacher__id', $mentor_id)
            ->where('student_id', $student_id)
            ->where('is_active', 'y')
            ->where('client_id',Auth::user()->client_id)
            ->update([
                'is_active' => 'n',
                'end_date'  => now(),
                'change_mentor_request' => 'c',
                'updated_at'=> now(),
                'updated_by'=> Auth::id()
            ]);

        $nullSlot = MentorAssign::where('client_id',Auth::user()->client_id)
            ->where('teacher__id', $newMentorId)
            ->whereNull('student_id')
            ->where('is_active', 'y')
            ->first();

        if ($nullSlot) {
            MentorAssign::where('mentor_assign_id', $nullSlot->mentor_assign_id)
                ->update([
                    'student_id' => $student_id,
                    'start_date' => now(),
                    'updated_at' => now(),
                    'updated_by' => Auth::id()
                ]);
        } else {
            MentorAssign::create([
                'teacher__id'   => $newMentorId,
                'student_id'    => $student_id,
                'start_date'    => now(),
                'is_active'     => 'y',
                'client_id'     => Auth::user()->client_id,
                'created_by'    => Auth::id(),
                'created_at'    => now(),
            ]);
        }

        ActivityLog::create_activity_log(
            'update',
            'Change Mentor',
            "Student ID $student_id reassigned from Mentor $mentor_id to Mentor $newMentorId"
        );

        DB::commit();
        return \Response::json([
          'status'       => 'true',
          'redirect_url' => route('mentors.students', $mentor_id),
          'success'      => trans('flash.Updated', [
              'module'          => 'Mentor',
              'success_details' => trans('flash.UpdatedSuccessfully', [
                  'title' => 'Mentor'
              ])
          ])
      ]);      
      } catch (\Exception $e) {
          DB::rollback();
          return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
      }
      
    } else {
        $this->data['mentor_list'] = User::join('adm_tran_mentor_assign as ma','ma.teacher__id','users.id')
          ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
          ->where('ma.is_active','y')
          ->where('users.user_type','t')
          ->where('users.client_id', Auth::User()->client_id)
          ->where('users.is_deleted','n')
          ->where('ma.teacher__id','!=',$mentor_id)
          ->orderBy('users.id', 'desc')
          ->groupBy('ma.teacher__id')
          ->select([
              'users.*',
              DB::raw('COUNT(ma.student_id) as student_count'),
              DB::raw('ast.name as account_name'),
          ])
          ->get();

          $this->data['student'] = User::join('adm_tran_program_student as ps', function($join) {
            $join->on('ps.user_id', '=', 'users.id')
                 ->where('ps.is_active', 'y');
          })
          ->join('adm_mst_university_program as up','up.university_program_id','=','ps.university_program_id')
          ->leftJoin('adm_mst_program as p','ps.program_id','=','p.program_id')
          ->where('users.id', $student_id)
          ->where('users.client_id', Auth::user()->client_id) 
          ->select([
              'users.*',
              'up.name as program_name',
              'p.name as semester_name'
          ])
          ->firstOrFail();
      
          $this->data['student_profile_data'] =
          [
            'full_name' => $this->data['student']->full_name,
            'short_name' => collect(explode(' ', $this->data['student']->full_name))
            ->filter() 
            ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
            ->join(''),
            'dob' => $this->data['student']->dob,
            'phone' => $this->data['student']->mobile,
            'email' => $this->data['student']->email,
            'department' => $this->data['student']->program_name,
            'semester' => $this->data['student']->semester_name,
            'user_img' => $this->data['student']->user_img,
          ];

          $this->data['mentor'] = User::where('users.id', $mentor_id)
          ->where('users.client_id', Auth::user()->client_id) 
          ->select([
              'users.*'
          ])
          ->firstOrFail();
      
          $this->data['mentor_data'] =
          [
            'full_name' => $this->data['mentor']->full_name,
            'short_name' => collect(explode(' ', $this->data['mentor']->full_name))
            ->filter() 
            ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
            ->join(''),
            'user_img' => $this->data['mentor']->user_img,
          ];

        $formHtml = view(theme_admin.'.mentor.form_change_mentor', $this->data)->render();

        return \Response::json([
            'html'   => $formHtml,
            'action' => route('mentors.change_mentor', [$mentor_id, $student_id])
        ]);
    }
  }
  
  public function change_mentor_with_reason(Request $request, $mentor_id, $student_id)
  {
    if ($request->isMethod('post')) {
        $actionType = $request->input('action_type', 'approve'); 

        DB::beginTransaction();
        try {
          $this->data['mentor_info'] = MentorAssign::where('teacher__id', $mentor_id)
              ->where('student_id', $student_id)
              ->where('is_active','y')
              ->where('client_id', Auth::user()->client_id)
              ->first();

              $mentor_assign_id = $this->data['mentor_info']->mentor_assign_id;

            if ($actionType === 'reject') {
                $rejectionReason = $request->rejection_reason;
                MentorChangeApplication::where('mentor_assign_id', $mentor_assign_id)
                    ->where('change_mentor_request','a')
                    ->where('is_active','y')
                    ->update([
                        'change_mentor_request' => 'r',
                        'rejection_reason' => $rejectionReason,
                        'updated_at' => now(),
                        'is_active' => 'n',
                        'updated_by' => Auth::id()
                    ]);

                MentorAssign::where('mentor_assign_id', $mentor_assign_id)
                    ->update([
                        'change_mentor_request' => 'r',
                        'updated_at' => now(),
                        'updated_by' => Auth::id()
                    ]);

                DB::commit();
                return \Response::json([
                          'status'       => 'true',
                          'redirect_url' => route('mentors.change_mentor_request'),
                          'success'      => trans('flash.Rejected', [
                              'module'          => 'Mentor Change Request',
                          ])
                      ]); 
            }


            $newMentorId = $request->mentor_id;

            MentorAssign::where('teacher__id', $mentor_id)
                ->where('student_id', $student_id)
                ->where('is_active', 'y')
                ->where('client_id',Auth::user()->client_id)
                ->update([
                    'is_active'             => 'n',
                    'end_date'              => now(),
                    'change_mentor_request' => 'c',
                    'updated_at'            => now(),
                    'updated_by'            => Auth::id()
                ]);

           MentorChangeApplication::where('mentor_assign_id', $mentor_assign_id)
                ->where('change_mentor_request','a')
                ->where('is_active','y')
                ->update([
                    'is_active'             => 'n',
                    'change_mentor_request' => 'c',
                    'updated_at'            => now(),
                    'updated_by'            => Auth::id()
                ]);

            $nullSlot = MentorAssign::where('teacher__id', $newMentorId)
                ->whereNull('student_id')
                ->where('is_active', 'y')
                ->first();

            if ($nullSlot) {
                MentorAssign::where('mentor_assign_id', $nullSlot->mentor_assign_id)
                    ->update([
                        'student_id' => $student_id,
                        'start_date' => now(),
                        'updated_at' => now(),
                        'updated_by' => Auth::id()
                    ]);
            } else {
                MentorAssign::create([
                    'teacher__id'   => $newMentorId,
                    'student_id'    => $student_id,
                    'start_date'    => now(),
                    'is_active'     => 'y',
                    'client_id'     => Auth::user()->client_id,
                    'created_by'    => Auth::id(),
                    'created_at'    => now(),
                ]);
            }

            DB::commit();
            return \Response::json([
              'status'       => 'true',
              'redirect_url' => route('mentors.change_mentor_request'),
              'success'      => trans('flash.Updated', [
                  'module'          => 'Mentor',
                  'success_details' => trans('flash.UpdatedSuccessfully', [
                      'title' => 'Mentor Change Request Approved Successfully'
                  ])
              ])
          ]); 
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }

    } else {
        $this->data['mentor_info'] = MentorAssign::where('teacher__id', $mentor_id)
            ->where('student_id', $student_id)
            ->where('is_active','y')
            ->where('client_id', Auth::user()->client_id)
            ->first();
        
            $this->data['mentor_list'] = User::join('adm_tran_mentor_assign as ma','ma.teacher__id','users.id')
            ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
            ->where('ma.is_active','y')
            ->where('users.user_type','t')
            ->where('users.client_id', Auth::User()->client_id)
            ->where('users.is_deleted','n')
            ->where('ma.teacher__id','!=',$mentor_id)
            ->orderBy('users.id', 'desc')
            ->groupBy('ma.teacher__id')
            ->select([
                'users.*',
                DB::raw('COUNT(ma.student_id) as student_count'),
                DB::raw('ast.name as account_name'),
            ])
            ->get();
  
            $this->data['student'] = User::join('adm_tran_program_student as ps', function($join) {
              $join->on('ps.user_id', '=', 'users.id')
                   ->where('ps.is_active', 'y');
            })
            ->join('adm_mst_university_program as up','up.university_program_id','=','ps.university_program_id')
            ->leftJoin('adm_mst_program as p','ps.program_id','=','p.program_id')
            ->where('users.id', $student_id)
            ->where('users.client_id', Auth::user()->client_id) 
            ->select([
                'users.*',
                'up.name as program_name',
                'p.name as semester_name'
            ])
            ->firstOrFail();
        
            $this->data['student_profile_data'] =
            [
              'full_name' => $this->data['student']->full_name,
              'short_name' => collect(explode(' ', $this->data['student']->full_name))
              ->filter() 
              ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
              ->join(''),
              'dob' => $this->data['student']->dob,
              'phone' => $this->data['student']->mobile,
              'email' => $this->data['student']->email,
              'department' => $this->data['student']->program_name,
              'semester' => $this->data['student']->semester_name,
              'user_img' => $this->data['student']->user_img,
            ];
  
            $this->data['mentor'] = User::where('users.id', $mentor_id)
            ->where('users.client_id', Auth::user()->client_id) 
            ->select([
                'users.*'
            ])
            ->firstOrFail();
        
            $this->data['mentor_data'] =
            [
              'full_name' => $this->data['mentor']->full_name,
              'short_name' => collect(explode(' ', $this->data['mentor']->full_name))
              ->filter() 
              ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
              ->join(''),
              'user_img' => $this->data['mentor']->user_img,
            ];

        $formHtml = view(theme_admin.'.mentor.form_change_mentor_with_reason', $this->data)->render();
        return \Response::json([
            'html'=>$formHtml, 
            'action'=>route('mentors.change_mentor_with_reason', [$mentor_id, $student_id])
        ]);
    }
  }

  public function add_mentor(Request $request, $student_id)
  {
    if ($request->isMethod('post')) {
        $actionType = $request->input('action_type', 'approve'); 

        DB::beginTransaction();
        try {

            if ($actionType === 'reject') {
              $rejectionReason = $request->rejection_reason;

              MentorChangeApplication::where('created_by', $student_id)
                  ->where('change_mentor_request','a')
                  ->where('is_active','y')
                  ->update([
                      'change_mentor_request' => 'r',
                      'rejection_reason' => $rejectionReason,
                      'updated_at' => now(),
                      'is_active' => 'n',
                      'updated_by' => Auth::id()
                  ]);

                DB::commit();
                return \Response::json([
                          'status'       => 'true',
                          'redirect_url' => route('mentors.change_mentor_request'),
                          'success'      => trans('flash.Rejected', [
                          'module'   => 'Mentor Request',
                          ])
                      ]); 
            }


            $newMentorId = $request->mentor_id;

            $nullSlot = MentorAssign::where('teacher__id', $newMentorId)
                ->whereNull('student_id')
                ->where('is_active', 'y')
                ->first();

                $mentor_assign_id = '';

            if ($nullSlot) {
                $mentor_assign_id = $nullSlot->mentor_assign_id;
                MentorAssign::where('mentor_assign_id', $nullSlot->mentor_assign_id)
                    ->update([
                        'student_id' => $student_id,
                        'start_date' => now(),
                        'updated_at' => now(),
                        'updated_by' => Auth::id()
                    ]);
            } else {
              $mentor_assign_id = MentorAssign::insertGetId([
                    'teacher__id'   => $newMentorId,
                    'student_id'    => $student_id,
                    'start_date'    => now(),
                    'is_active'     => 'y',
                    'client_id'     => Auth::user()->client_id,
                    'created_by'    => Auth::id(),
                    'created_at'    => now(),
                ]);
            }

            MentorChangeApplication::where('created_by', $student_id)
                ->where('change_mentor_request','a')
                ->where('is_active','y')
                ->update([
                    'is_active'             => 'n',
                    'change_mentor_request' => 'c',
                    'updated_at'            => now(),
                    'updated_by'            => Auth::id()
                ]);

            DB::commit();
            return \Response::json([
              'status'       => 'true',
              'redirect_url' => route('mentors.change_mentor_request'),
              'success'      => trans('flash.Updated', [
                  'module'          => 'Mentor',
                  'success_details' => trans('flash.UpdatedSuccessfully', [
                      'title' => 'Mentor Request Approved Successfully'
                  ])
              ])
          ]); 
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }

    } else {
        
            $this->data['mentor_list'] = User::join('adm_tran_mentor_assign as ma','ma.teacher__id','users.id')
            ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
            ->where('ma.is_active','y')
            ->where('users.user_type','t')
            ->where('users.client_id', Auth::User()->client_id)
            ->where('users.is_deleted','n')
            ->orderBy('users.id', 'desc')
            ->groupBy('ma.teacher__id')
            ->select([
                'users.*',
                DB::raw('COUNT(ma.student_id) as student_count'),
                DB::raw('ast.name as account_name'),
            ])
            ->get();
  
            $this->data['student'] = User::join('adm_tran_program_student as ps', function($join) {
              $join->on('ps.user_id', '=', 'users.id')
                   ->where('ps.is_active', 'y');
            })
            ->join('adm_mst_university_program as up','up.university_program_id','=','ps.university_program_id')
            ->leftJoin('adm_mst_program as p','ps.program_id','=','p.program_id')
            ->where('users.id', $student_id)
            ->where('users.client_id', Auth::user()->client_id) 
            ->select([
                'users.*',
                'up.name as program_name',
                'p.name as semester_name'
            ])
            ->firstOrFail();
        
            $this->data['student_profile_data'] =
            [
              'full_name' => $this->data['student']->full_name,
              'short_name' => collect(explode(' ', $this->data['student']->full_name))
              ->filter() 
              ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
              ->join(''),
              'dob' => $this->data['student']->dob,
              'phone' => $this->data['student']->mobile,
              'email' => $this->data['student']->email,
              'department' => $this->data['student']->program_name,
              'semester' => $this->data['student']->semester_name,
              'user_img' => $this->data['student']->user_img,
            ];

        $formHtml = view(theme_admin.'.mentor.form_add_mentor', $this->data)->render();
        return \Response::json([
            'html'=>$formHtml, 
            'action'=>route('mentors.add_mentor', [$student_id])
        ]);
    }
  }

  public function changeMentorRequest(Request $request)
  {
      $this->data['dt_ajax_url_pending'] = route('mentors.pendingStudentRequestAjax');
      $this->data['dt_ajax_url_review'] = route('mentors.reviewStudentListAjax');
    
      $type = $request->query('type');

      if ($type === 'reviewed') {
          $this->data['is_new'] = 'reviewed';
      } else {
          $this->data['is_new'] = 'pending';
      }
      
      return view(theme_admin.'.mentor.change_request_list', $this->data);      
  }
 
  public function pendingStudentRequestAjax(Request $request)
  {
    if($request->ajax()) {
        $pending_list = User::join('adm_tran_mentor_change_application as mca', 'mca.created_by', '=', 'users.id')
            ->leftJoin('adm_tran_mentor_assign as ma', 'ma.mentor_assign_id', '=', 'mca.mentor_assign_id')
            ->leftJoin('users as teacher', 'teacher.id', '=', 'ma.teacher__id')
            ->where('mca.change_mentor_request', 'a')
            ->where('mca.is_active', 'y')
            ->where('users.client_id', Auth::user()->client_id)
            ->where(function($query) {
                $query->whereNull('mca.mentor_assign_id')
                      ->orWhere(function($subQuery) {
                          $subQuery->whereNotNull('mca.mentor_assign_id')
                                   ->where('ma.is_active', 'y')
                                   ->where('ma.change_mentor_request', 'a')
                                   ->where('ma.client_id', Auth::user()->client_id);
                      });
            })
            ->select([
                'users.*',                        
                'teacher.full_name as teacher_name',   
                'teacher.employee_id as employee_id',
                'teacher.id as teacher_id',
                'ma.*',                           
                'mca.created_at as date_time',
                'mca.mentor_assign_id',
                'mca.change_mentor_reason',
            ])
            ->get();

            if(permissionCheck(['change_mentor','All Permission'])){
              $change_mentor = true;
            } else {
              $change_mentor = false;
            }

        return DataTables::of($pending_list)
            ->addIndexColumn()
            ->addColumn('mentee_name', function($row) {
                return '<div class="d-flex justify-content-start align-items-center user-name">
                    <div class="d-flex flex-column">
                        <span class="emp_name text-truncate">'.$row->full_name.'</span>
                        <small class="emp_post text-truncate text-muted">ID: '.(($row->identification_number) ? $row->identification_number : 'N/A').'</small>
                    </div>
                </div>';
            })
            ->addColumn('current_mentor', function($row) {
                if ($row->mentor_assign_id && $row->teacher_id) {
                    return '<div class="d-flex justify-content-start align-items-center user-name">
                        <div class="d-flex flex-column">
                            <span class="emp_name text-truncate">'.$row->teacher_name.'</span>
                            <small class="emp_post text-truncate text-muted">ID: '.$row->employee_id.'</small>
                        </div>
                    </div>';
                } else {
                    return '<div class="d-flex justify-content-start align-items-center user-name">
                        <div class="d-flex flex-column">
                            <span class="emp_name text-truncate">N/A</span>
                        </div>
                    </div>';
                }
            })
            ->addColumn('date_time', function($row) {
                if (!empty($row->date_time)) {
                    $dt = Carbon::parse($row->date_time);
                    return $dt->format('h:i A') . '<br><small class="text-muted">on ' . $dt->format('d-M-Y') . '</small>';
                }
                return '';
            })
            ->addColumn('action', function($row) use($change_mentor) {
                $btn = '';
                if($change_mentor){
                    if ($row->mentor_assign_id && $row->teacher_id) {
                        $btn = '<a href="javascript:void(0);"
                                    data-action="'.route("mentors.change_mentor_with_reason",[$row->teacher_id, $row->id]).'" 
                                    data-title="'.__('adminstaticword.Change').' '.__('adminstaticword.Mentor').'"
                                    class="btn btn-sm btn-icon btn-label-primary form-open">
                                    <i class="text-primary ti ti-arrow-right"></i>
                                </a>';
                    } else {
                        $btn = '<a href="javascript:void(0);"
                                    data-action="'.route("mentors.add_mentor",[$row->id]).'" 
                                    data-title="'.__('adminstaticword.Assign').' '.__('adminstaticword.Mentor').'"
                                    class="btn btn-sm btn-icon btn-label-primary form-open">
                                    <i class="text-primary ti ti-arrow-right"></i>
                                </a>';
                    }
                }
                return $btn;
            })
            ->rawColumns(['action', 'mentee_name', 'current_mentor', 'date_time'])
            ->make(true);
    }
  }
  
  public function reviewStudentListAjax(Request $request)
  {
      if($request->ajax()) {
          $review_list = User::join('adm_tran_mentor_assign as ma', 'ma.student_id', '=', 'users.id')
          ->leftJoin('users as teacher', 'teacher.id', '=', 'ma.teacher__id')
          ->join('adm_tran_mentor_change_application as mca', function($join) {
              $join->on('mca.mentor_assign_id', '=', 'ma.mentor_assign_id')
                  ->on('mca.created_by', '=', 'ma.student_id');
          })
          ->where('ma.client_id',Auth::user()->client_id)
          ->whereIn('ma.change_mentor_request', ['c','r'])
        ->whereIn('mca.change_mentor_request', ['c','r'])
          //->groupBy('ma.student_id')
          ->select([
              'users.*',                        
              'teacher.full_name as teacher_name',   
              'teacher.employee_id as employee_id',
              'teacher.id as teacher_id',
              'ma.*',   
              'mca.change_mentor_request as status',                        
              'mca.created_at as date_time',    
          ])
          ->get();

          return DataTables::of($review_list)
              ->addIndexColumn()
              ->addColumn('mentee_name', function($row) {
                return '<div class="d-flex justify-content-start align-items-center user-name">
                <div class="d-flex flex-column">
                  <a href="'.route('user.profile',$row->id).'"><span class="emp_name text-truncate">'.$row->full_name.'</span></a>
                  <small class="emp_post text-truncate text-muted">ID: '.(($row->identification_number) ? $row->identification_number : 'N/A').'</small>
                </div>
              </div>';
              })
              ->addColumn('current_mentor', function($row) {
                return '
                  <div class="d-flex justify-content-start align-items-center user-name">
                    <div class="d-flex flex-column">
                      <a href="'.route('user.profile',$row->teacher_id).'"><span class="emp_name text-truncate">'.$row->teacher_name.'</span></a>
                      <small class="emp_post text-truncate text-muted">ID: '.(($row->employee_id) ? $row->employee_id : 'N/A').'</small>
                    </div>
                  </div>';
              })
              ->addColumn('date_time', function($row) {
                if (!empty($row->date_time)) {
                  $dt = Carbon::parse($row->date_time);
                  return $dt->format('h:i A') . '<br><small class="text-muted">on ' . $dt->format('d-M-Y') . '</small>';
                }
                return '';
              })
              ->addColumn('status', function($row) {
                if ($row->status === 'c') {
                    return '<span class="badge bg-label-success">Approved</span>';
                } elseif ($row->status === 'r') {
                    return '<span class="badge bg-label-danger">Rejected</span>';
                }
              })
              ->rawColumns(['mentee_name', 'current_mentor', 'date_time', 'status'])
              ->make(true);
      }
  }
 
  public function delete(Request $request, $id)
  {
    if($request->ajax()) {
      DB::beginTransaction();
      try {
          $old_data = User::findOrFail($id);
    
          MentorAssign::where('teacher__id', $id)
          ->where('client_id',Auth::user()->client_id)
          ->update(['is_active' => 'n']);

          ActivityLog::create_activity_log('delete', 'Mentor', $id);
          DB::commit();

          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Mentor')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->full_name])]);
      }  
      catch(Exception $e) {  
          DB::rollback();
          return back();
      }
    }
  }
}