<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
 
use DataTables;
use DB;
use Auth;
use Validator;
use App\common\Utils;
use App\CommonModel;
use App\Models\ActivityLog;
use App\Terms;
use App\User;
 
class MentorController extends Controller
{
  public function index(Request $request)
  {
    if ($request->ajax()) {
      try {
        $mentor = User::where(['client_id' => Auth::User()->client_id])->where('user_type','t')->get();
 
        return DataTables::of($mentor)
            ->addIndexColumn()
            ->addColumn('user_id', function($row) {
                return $row->id;
            })
            ->addColumn('teacher_name', function($row) {
                return '
                  <div class="d-flex justify-content-start align-items-center user-name">
                    <div class="d-flex flex-column">
                      <span class="text-truncate">Aisha Singh Rajput</span>
                      <small class="text-muted">192UD8E</small>
                    </div>
                  </div>';
            })
            ->addColumn('department_name', function($row) {
                return 'Electronics & Communication';
            })
            ->addColumn('total_students', function($row) {
                return 30;
            })
            ->addColumn('action', function($row){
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
 
                $btn .= '<a href="'.route("mentors.assign_student", $row->id).'" class="btn btn-sm btn-icon btn-label-primary"><i class="text-primary ti ti-arrow-right"></i></a>';
 
                return $btn;
              })
            ->rawColumns(['action', 'teacher_name'])
            ->make(true);
      } catch (Exception $e) {
          return null;
      }
    } else {
        $this->data['mentor'] = User::where(['client_id' => Auth::User()->client_id])->count();
        return view(theme_admin.'.mentor.mentor_index', $this->data);
    }
  }
 
  public function mentor_add(Request $request)
  {
    if ($request->ajax()) {
      try {
        $users =  User::join('model_has_roles as mhr','mhr.model_id','users.id')
                    ->join('roles as r',function($join){
                    $join->on('r.id','mhr.role_id')
                    ->where('is_teacher_spacific','y');
                    })
                    ->join('adm_trn_academic_structure_user_role as asur',function($join){
                    $join->on('asur.user_id','users.id')
                    ->on('r.id','asur.role_id');
                    })
                    ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                    ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
                    ->where('users.client_id',Auth::User()->client_id)
                    ->where('users.is_deleted','n')
                    ->orderBy('users.id', 'desc');
 
        $users =$users->groupBy('users.id')
          ->select('users.*')
          ->selectRaw("ast.name as account_name")
          ->selectRaw("GROUP_CONCAT(cr.role_name SEPARATOR ', ') as role_name");
 
        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('full_name', function($row){
            return '<div class="d-flex justify-content-start align-items-center user-name">
                      <div class="d-flex flex-column">
                        <a href="'.route('user.profile',$row->id).'"><span class="emp_name text-truncate">'.$row->full_name.'</span></a>
                        <small class="emp_post text-truncate text-muted">ID: '.(($row->employee_id) ? $row->employee_id : 'N/A').'</small>
                      </div>
                    </div>';
            })
            // ->addColumn('role_name', function($row){
            //   return $row->role_name;
            // })
            ->addColumn('email', function($row){
              return '<a href="'.route('user.profile',$row->id).'">'.$row->email.'</a>';
            })
            ->rawColumns(['full_name', 'email'])
            ->make(true);
      } catch (Exception $e) {
          return null;
      }
    } else {
        return view(theme_admin.'.mentor.mentor_add');
    }
  }
 
  public function assign_student(Request $request, $mentor_id)
  {
    if ($request->ajax()) {
      try {
        $mentee = User::where('id', $mentor_id)->where(['client_id' => Auth::User()->client_id]);
 
        return DataTables::of($mentee)
            ->addIndexColumn()
            ->addColumn('student_name', function($row) {
                return '
                  <div class="d-flex justify-content-start align-items-center user-name">
                    <div class="d-flex flex-column">
                      <span class="text-truncate">Aisha Singh Rajput</span>
                      <small class="text-muted">192UD8E</small>
                    </div>
                  </div>';
            })
            ->addColumn('program_name', function($row) {
                return 'Electronics & Communication';
            })
            ->addColumn('semester_name', function($row) {
                return '4';
            })
            ->addColumn('total_session', function($row) {
                return 2;
            })
            ->addColumn('action', function($row) use ($mentor_id) {
              $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                          <i class="text-primary ti ti-dots-vertical"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                          <a href="javascript:void(0);" class="dropdown-item form-change-mentor"
                            data-action="'.route("mentors.change_mentor").'"
                            data-title="'.__('adminstaticword.Change').' '.__('adminstaticword.Mentor').'">
                            <i class="text-primary ti ti-pencil me-1"></i>'.__('adminstaticword.Change').' '.__('adminstaticword.Mentor').'</a>
                        </div>
                      </div>';
 
              $btn .= '<a href="'.route("mentors.student_details", $mentor_id).'" class="btn btn-sm btn-icon btn-label-primary"><i class="text-primary ti ti-arrow-right"></i></a>';
 
              return $btn;
            })
 
            ->rawColumns(['action', 'student_name'])
            ->make(true);
      } catch (Exception $e) {
          return null;
      }
    } else {
        $this->data['mentor_id'] = $mentor_id;
        $this->data['assign_student'] = Terms::where(['client_id' => Auth::User()->client_id])->count();
        return view(theme_admin.'.mentor.mentor_assign_student', $this->data);
    }
  }
 
  public function student_add(Request $request)
  {
    if ($request->ajax()) {
      try {
        $users = User::join('model_has_roles as mhr','mhr.model_id','users.id')
          ->join('roles as r','r.id','mhr.role_id')
          ->join('adm_tran_program_student as ps',function($join) {
              $join->on('ps.user_id','users.id')->where('ps.is_active','y');
          })
          ->join('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
          ->leftJoin('adm_mst_program as p','ps.program_id','p.program_id')
          ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','ps.academic_struct_id')
          ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
          ->where('users.is_deleted','n')
          ->where('users.client_id', Auth::user()->client_id)
          ->orderBy('users.id', 'desc');
 
          $users = $users->select('users.*')
            ->selectRaw("GROUP_CONCAT(DISTINCT up.name SEPARATOR ',') as account_name")
            ->selectRaw("GROUP_CONCAT(if(r.system_create='y',r.name,cr.role_name) SEPARATOR ',') as role_name")
            ->groupBy('users.id');
 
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
      } catch (Exception $e) {
          return null;
      }
    } else {
        return view(theme_admin.'.mentor.mentor_add_student');
    }
  }
 
  public function student_details(Request $request, $student_id)
  {
    $this->data['student'] = User::where('id', $student_id)->where('client_id', Auth::user()->client_id)->firstOrFail();
    $this->data['student_profile_data'] =
    [
      'full_name' => 'John Doe',
      'short_name' => 'JD',
      'dob' => '05-Dec-2005',
      'phone' => '9007263541',
      'email' => 'johndoe@stuarivoo.com',
      'department' => 'Electronics & Communication',
      'semester' => 'Semester II',
      'user_img' => null,
    ];
    $this->data['mentorship_sessions'] =
    [
      [
        'title' => 'Session 2',
        'date' => '15/07/2025',
        'agenda' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.',
        'solution' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. It has survived...'
      ],
      [
        'title' => 'Session 1',
        'date' => '25/10/2024',
        'agenda' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.',
        'solution' => 'Lorem Ipsum is simply dummy text. It has survived...'
      ]
    ];
    return view(theme_admin.'.mentor.mentor_student_details', $this->data);
  }
 
  public function change_mentor(Request $request)
  {
    if($request->isMethod('post')) {
     
    } else {
      $this->data['mentor_list'] = User::where(['client_id' => Auth::User()->client_id])->where('user_type','t')->get();
      $formHtml = view(theme_admin.'.mentor.form_change_mentor', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('mentors.change_mentor')]);
    }
  }
 
  public function change_mentor_with_reason(Request $request)
  {
    if($request->isMethod('post')) {
     
    } else {
      $this->data['mentor_list'] = User::where(['client_id' => Auth::User()->client_id])->where('user_type','t')->get();
      $formHtml = view(theme_admin.'.mentor.form_change_mentor_with_reason', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('mentors.change_mentor_with_reason')]);
    }
  }
 
  public function changeMentorRequest(Request $request)
  {
    if($request->ajax()) {
      try {
   
        return DataTables::of($terms)
          ->addIndexColumn()
          ->addColumn('action', function($row){
              $btn .= '<a href="'.route("mentors.student_details", $mentor_id).'" class="btn btn-sm btn-icon btn-label-primary"><i class="text-primary ti ti-arrow-right"></i></a>';
 
            return $btn;
          })
          ->rawColumns(['action','term_name'])
          ->make(true);
 
      }
      catch(Exception $e) {
        return null;
      }
    } else {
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
  }
 
  public function pendingStudentRequestAjax(Request $request)
  {
    if($request->ajax()) {
      $pending_list = Terms::where(['client_id' => Auth::User()->client_id])->get();
      return DataTables::of($pending_list)
        ->addIndexColumn()
        ->addColumn('mentee_name', function($row) {
            return '
              <div class="d-flex justify-content-start align-items-center user-name">
                <div class="d-flex flex-column">
                  <span class="text-truncate">Aisha Singh Rajput</span>
                  <small class="text-muted">192UD8E</small>
                </div>
              </div>';
        })
        ->addColumn('current_mentor', function($row) {
            return '
              <div class="d-flex justify-content-start align-items-center user-name">
                <div class="d-flex flex-column">
                  <span class="text-truncate">John Doe</span>
                  <small class="text-muted">UD8E192</small>
                </div>
              </div>';
        })
        ->addColumn('date_time', function($row) {
            return '12:00 PM<br><small class="text-muted">on 10-Oct-2025</small>';
        })
        ->addColumn('action', function($row) {
          $btn = '<a href="javascript:void(0);"
                      data-action="'.route("mentors.change_mentor_with_reason").'" data-title="'.__('adminstaticword.Change').' '.__('adminstaticword.Mentor').'"
                      class="btn btn-sm btn-icon btn-label-primary form-change-mentor">
                      <i class="text-primary ti ti-arrow-right"></i>
                    </a>';
 
          return $btn;
      })
      ->rawColumns(['action', 'mentee_name', 'current_mentor', 'date_time'])
      ->make(true);
    }
  }
 
  public function reviewStudentListAjax(Request $request)
  {
    if($request->ajax()) {
      $review_list = Terms::where(['client_id' => Auth::User()->client_id])->get();
      return DataTables::of($review_list)
        ->addIndexColumn()
        ->addColumn('mentee_name', function($row) {
            return '
              <div class="d-flex justify-content-start align-items-center user-name">
                <div class="d-flex flex-column">
                  <span class="text-truncate">Aisha Singh Rajput</span>
                  <small class="text-muted">192UD8E</small>
                </div>
              </div>';
        })
        ->addColumn('current_mentor', function($row) {
            return '
              <div class="d-flex justify-content-start align-items-center user-name">
                <div class="d-flex flex-column">
                  <span class="text-truncate">John Doe</span>
                  <small class="text-muted">UD8E192</small>
                </div>
              </div>';
        })
        ->addColumn('date_time', function($row) {
            return '12:00 PM<br><small class="text-muted">on 10-Oct-2025</small>';
        })
        ->rawColumns(['mentee_name', 'current_mentor', 'date_time'])
        ->make(true);
    }
  }
 
  public function delete(Request $request, $id)
  {
    if($request->ajax()) {
      DB::beginTransaction();
      try {
          $data = User::findOrFail($id);
          $old_data = $data;
          $data->delete();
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