<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\File;

use DataTables;
use Validator;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Carbon\Carbon;

use App\Allcity;
use App\Allcountry;
use App\Allstate;
use App\GenderModel;
use App\ModelHasRolesModel;
use App\ProgramExistingStudentModel;
use App\ProgramModel;
use App\ProgramStudentModel;
use App\RoleModel;
use App\Terms;
use App\UniversityProgramModel;
use App\User;
// use Auth;
// use DataTables;
// use DB;
// use Validator;

class AdmissionFormController extends Controller
{
    // public function index(Request $request)
    // {
    //     if ($request->ajax()) {
    //         $query = DB::table('adm_tran_program_existing_student as ps')
    //                   ->leftJoin('users as u','u.id','ps.user_id')
    //                   ->leftJoin('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
    //                   ->leftJoin("adm_trn_term as t",'t.term_id','ps.term_id')
    //                   ->leftJoin("adm_mst_program as p",'p.program_id','ps.program_id')

    //                   ->where('ps.client_id', Auth::User()->client_id);
            

    //         if ($request->status != '') {
    //             $query = $query->where('application_status', $request->status);
    //         }

    //         $data = $query->get();

    //         return DataTables::of($data)
    //             ->addColumn('name', function ($row) {
    //                 return $row->user->full_name;
    //             })
    //             ->addColumn('is_teacher', function ($row) {
    //                 return $row->is_teacher;
    //             })
    //             ->addColumn('email', function ($row) {
    //                 return $row->user->email;
    //             })
                
    //             ->addColumn('term', function ($row) {
    //                 return $row->term->term_name;
    //             })
    //             ->addColumn('university_program', function ($row) {
    //                 return $row->universityProgram->name;
    //             })
    //             ->addColumn('program_name', function ($row) {
    //                 return $row->program->name;
    //             })
    //             ->addColumn('application_status', function ($row) {
    //                 return $row->application_status;
    //             })
    //             ->addColumn('action', function ($row) {
    //                 $btn = '<div class="d-inline-block">
    //                           <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
    //                               <i class="text-primary ti ti-dots-vertical"></i>
    //                           </a>
    //                           <div class="dropdown-menu dropdown-menu-end m-0 position-fixed">';

    //                 // if(permissionCheck(['admin_program_admission_delete'])){ 
    //                   $btn .= '
    //                           <button type="submit" class="dropdown-item text-danger">Approve</button>
    //                         ';

    //                   $btn .= '</div></div>';
    //                 // }
    //                 // if(permissionCheck(['admin_program_admission_edit'])){ 
    //                   $btn .= '<a href="' . route('programadmission.view', $row->program_existing_student_id) . '" class="btn btn-sm btn-icon item-view">
    //                             <i class="text-primary ti ti-eye"></i>
    //                         </a>';
    //                 // }
    //                 return $btn;
    //             })
    //             ->rawColumns(['action'])
    //             ->make(true);
    //     }

    //     return view(theme_admin . '.admission_for_program.index');
    // }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                // Build the base query
                $query = ProgramExistingStudentModel::from('adm_tran_program_existing_student as ps')
                        ->leftJoin('users as u', 'u.id', 'ps.user_id')
                        ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', 'ps.university_program_id')
                        ->leftJoin("adm_trn_term as t", 't.term_id', 'ps.term_id')
                        ->leftJoin("adm_mst_program as p", 'p.program_id', 'ps.program_id')
                        ->where('ps.client_id', Auth::User()->client_id);

                // Apply status filter if available
                if ($request->status != '') {
                    $query->where('ps.application_status', $request->status);
                }

                // Fetch data
                $data = $query->select([
                        'ps.program_existing_student_id', 
                        DB::raw("CONCAT(u.fname, ' ', u.lname) AS full_name"), 
                        'u.email', 
                        'ps.is_teacher', 
                        't.term_name', 
                        'up.name as university_program_name', 
                        'p.name as program_name', 
                        'ps.application_status'
                    ])
                    ->get();

                // Return DataTables response
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('name', function ($row) {
                        return $row->full_name;
                    })
                    ->addColumn('is_teacher', function ($row) {
                        return $row->is_teacher === 'y' ? 'Instructor' : 'Learner';
                    })
                    ->addColumn('email', function ($row) {
                        return $row->email;
                    })
                    ->addColumn('term', function ($row) {
                        return $row->term_name;
                    })
                    ->addColumn('university_program', function ($row) {
                        return $row->university_program_name;
                    })
                    ->addColumn('program_name', function ($row) {
                        return $row->program_name;
                    })
                    ->addColumn('application_status', function ($row) {
                        return $row->application_status ;
                    })
                    ->addColumn('action', function ($row) {
                        $btn = '<div class="d-inline-block">
                                <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="text-primary ti ti-dots-vertical"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end m-0 position-fixed">';
                        
                        $btn .= '
                                <button type="button" class="dropdown-item text-success approve-student" data-id="'.$row->program_existing_student_id.'">
                                    Approve
                                </button>';
                        
                        $btn .= '</div></div>';
                        
                        $btn .= '<a href="' . route('programadmission.view', $row->program_existing_student_id) . '" class="btn btn-sm btn-icon item-view">
                                    <i class="text-primary ti ti-eye"></i>
                                </a>';
                        
                        return $btn;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            } catch (Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }

        return view(theme_admin . '.admission_for_program.index');
    }


    public function admissionprogram(Request $request)
    {
        $id = Auth::user()->id;

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'term_id' => 'required',
                'university_program_id' => 'required',
                'program_id' => 'required',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            DB::beginTransaction();
            try {
                $input = $request->all();
                $insertData = [
                    'term_id' => $request->term_id,
                    'university_program_id' => $request->university_program_id,
                    'program_id' => $request->program_id,
                    'user_id' => $id,
                    'client_id' => Auth::user()->client_id,
                    'is_active' => 'y',
                    'created_by' => Auth::user()->id,
                ];

                ProgramExistingStudentModel::create($insertData);

                DB::commit();

                return redirect()->route('programadmission.index')->with('success', 'Admission successfully done.');
            } catch (Exception $e) {
                DB::rollback();
                return back()->with('error', 'Something went wrong: ' . $e->getMessage());
            }
        } else {
            $this->data['countries'] = Allcountry::getAll();
            $this->data['role'] = RoleModel::getClientRole(Auth::user()->client_id, $id);
            $this->data['row'] = User::findOrFail($id);
            $this->data['states'] = Allstate::getAll($this->data['row']->country_id);
            $this->data['cities'] = Allcity::getAll($this->data['row']->state_id);
            $this->data['rstates'] = Allstate::getAll($this->data['row']->rcountry_id);
            $this->data['rcities'] = Allcity::getAll($this->data['row']->rstate_id);
            $this->data['programs'] = ProgramModel::where('client_id', Auth::user()->client_id)->orderBy("name")->get();
            $this->data['program_students'] = ProgramStudentModel::where('client_id', Auth::user()->client_id)
                ->where('user_id', $id)
                ->first();

            $this->data['user_roles'] = ModelHasRolesModel::where('model_type', 'App\User')
                ->where('model_id', $id)
                ->pluck('role_id')
                ->toArray();

            $this->data['gender_list'] = GenderModel::getClientGender();
            $this->data['is_edit'] = "y";
            $this->data['term_list'] = Terms::getClientTerms();
            $this->data['semester'] = ProgramModel::getClientProgram();
            $this->data['programs'] = UniversityProgramModel::join('adm_mst_university_program_course as upc', 'upc.university_program_id', 'adm_mst_university_program.university_program_id')
                ->join('courses', 'courses.mst_courses_id', 'upc.mst_courses_id')
                ->join('adm_trn_term as t', 'courses.term_id', 't.term_id')
                ->where('t.is_admission', 'y')
                ->where('adm_mst_university_program.client_id', Auth::user()->client_id)
                ->where('adm_mst_university_program.is_active', 'y')
                ->select('adm_mst_university_program.*')
                ->groupBy('adm_mst_university_program.university_program_id')
                ->orderBy("adm_mst_university_program.name")
                ->get();

            return view(theme_admin . '.admission_for_program.admission_form', $this->data);
        }
    }

    public function view(Request $request, $program_existing_student_id)
    {
        $userId = Auth::user()->id;

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'term_id' => 'required',
                'university_program_id' => 'required',
                'program_id' => 'required',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            DB::beginTransaction();
            try {
                $existingStudent = ProgramExistingStudentModel::findOrFail($program_existing_student_id);

                $updateData = [
                    'term_id' => $request->term_id,
                    'university_program_id' => $request->university_program_id,
                    'program_id' => $request->program_id,
                    'user_id' => $userId,
                    'client_id' => Auth::user()->client_id,
                    'is_active' => 'y',
                    'updated_by' => $userId,
                ];

                $existingStudent->update($updateData);

                DB::commit();

                return redirect()->route('programadmission.index')->with('success', 'Admission successfully updated.');
            } catch (Exception $e) {
                DB::rollback();
                return back()->with('error', 'Something went wrong: ' . $e->getMessage());
            }
        } else {
            $this->data['existingStudent'] = ProgramExistingStudentModel::findOrFail($program_existing_student_id);

            $this->data['countries'] = Allcountry::getAll();
            $this->data['role'] = RoleModel::getClientRole(Auth::user()->client_id, $userId);
            $this->data['row'] = User::findOrFail($userId);
            $this->data['states'] = Allstate::getAll($this->data['row']->country_id);
            $this->data['cities'] = Allcity::getAll($this->data['row']->state_id);
            $this->data['rstates'] = Allstate::getAll($this->data['row']->rcountry_id);
            $this->data['rcities'] = Allcity::getAll($this->data['row']->rstate_id);
            $this->data['programs'] = ProgramModel::where('client_id', Auth::user()->client_id)->orderBy("name")->get();
            $this->data['program_students'] = ProgramStudentModel::where('client_id', Auth::user()->client_id)
                ->where('user_id', $userId)
                ->first();

            $this->data['user_roles'] = ModelHasRolesModel::where('model_type', 'App\User')
                ->where('model_id', $userId)
                ->pluck('role_id')
                ->toArray();

            $this->data['gender_list'] = GenderModel::getClientGender();
            $this->data['is_edit'] = "y";
            $this->data['term_list'] = Terms::getClientTerms();
            $this->data['semester'] = ProgramModel::getClientProgram();
            $this->data['programs'] = UniversityProgramModel::join('adm_mst_university_program_course as upc', 'upc.university_program_id', 'adm_mst_university_program.university_program_id')
                ->join('courses', 'courses.mst_courses_id', 'upc.mst_courses_id')
                ->join('adm_trn_term as t', 'courses.term_id', 't.term_id')
                ->where('t.is_admission', 'y')
                ->where('adm_mst_university_program.client_id', Auth::user()->client_id)
                ->where('adm_mst_university_program.is_active', 'y')
                ->select('adm_mst_university_program.*')
                ->groupBy('adm_mst_university_program.university_program_id')
                ->orderBy("adm_mst_university_program.name")
                ->get();

            return view(theme_admin . '.admission_for_program.admission_edit_form', $this->data);
        }
    }

    public function delete(Request $request, $program_existing_student_id)
    {
        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $data = ProgramExistingStudentModel::findOrFail($program_existing_student_id);
                $old_data = $data;

                $data->delete();

                DB::commit();

                return response()->json([
                    'status' => 'true',
                    'success' => trans('flash.Deleted', ['module' => __('adminstaticword.programadmission')]),
                    'success_details' => trans('flash.DeletedSuccessfully', ['title' => $old_data->roll_no]), // Change $old_data->name to appropriate field
                ]);
            } catch (Exception $e) {
                DB::rollback();
                return response()->json(['status' => 'false', 'message' => 'Something went wrong.']);
            }
        }
        return response()->json(['status' => 'false', 'message' => 'Invalid request.']);
    }
}