<?php

namespace App\Http\Controllers;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use DataTables;
use App\CommonModel;
use App\AcademicStructModel;
use App\ExaminationModel;
use App\TestGuardExamCentreModel;
use Exception;
use App\Models\ActivityLog;


class TestGuardcentreController extends Controller
{
  
	/*
	* Display a listing of the resource.
	*
	* @return \Illuminate\Http\Response
	*/

	public function index(Request $request, $exam_config_id = null)
    {
        if ($request->ajax()) {
            try {
                $testguard_centre = TestGuardExamCentreModel::select(
                    'adm_test_gurd_exam_center.*',
                    'adm_tran_examination.name as exam_name',
                    'adm_tran_academic_struct.name as academic_name'
                )
                ->join('adm_tran_examination', 'adm_test_gurd_exam_center.examination_id', '=', 'adm_tran_examination.examination_id')
                ->join('adm_tran_academic_struct', 'adm_test_gurd_exam_center.academic_struct_id', '=', 'adm_tran_academic_struct.academic_struct_id')
                ->where('adm_tran_examination.exam_configuration_id', $exam_config_id)
                ->get();

                return DataTables::of($testguard_centre)
                    ->addIndexColumn()
                    ->addColumn('sr_no', function($row) {
                        return '';
                    })
                    ->addColumn('name', function($row) {
                        return $row->academic_name;
                    })
                    ->addColumn('slot', function($row) {
                        return $row->exam_name;
                    })
                    ->addColumn('action', function($row) {
                        $btn = '<form class="form-delete" id="form_delete_' . $row->gurd_exam_center_id . '" data-title="' . $row->name . '" action="' . route("testGuard.tabs.centre.delete", $row->gurd_exam_center_id) . '" method="post">
                                ' . csrf_field() . '
                                <button type="submit" class="btn btn-sm btn-icon"><i class="text-primary ti ti-trash"></i></button>
                                </form>';

                        $editUrl = route('testGuard.tabs.centre.update', $row->gurd_exam_center_id);
                        $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="' . $editUrl . '" data-title="' . __('adminstaticword.Edit') . ' ' . __('adminstaticword.slot') . '"><i class="text-primary ti ti-pencil"></i></a>';
                        return $btn;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            } catch (Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        } else {
            $this->data['exam_config_id'] = $exam_config_id;
            return view(view_admin . '.testGuard.tabs.centre_index', $this->data);
        }
    }

    public function create(Request $request, $exam_config_id = null)
    {
        $this->data['exam_config_id'] = $exam_config_id;
            if ($request->isMethod('post')) {
                $validator = Validator::make($request->all(), [
                    'academic_struct_id' => 'required',
                ]);
            
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()]);
                } else {
                    DB::beginTransaction();
                    try {  
                            $centre_data = [];
                            $examination_id = $request->examination_id;
                            foreach($examination_id as $val){
                                $centre_data[] = array(
                                    'academic_struct_id' => $request->academic_struct_id,
                                    'examination_id' => $val,
                                    'client_id' => Auth::user()->client_id,
                                    'created_by' => Auth::user()->id
                                );
                            }

                            if(!empty($centre_data)){
                                TestGuardExamCentreModel::insert($centre_data);
                                ActivityLog::create_activity_log('create', 'TestGuard Exam Centre', '-100');
                                DB::commit();
                            }                  
                            
                            return response()->json([
                                'status' => 'true',
                                'success' => trans('flash.Added', ['module' => __('adminstaticword.centres')]),
                                'success_details' => trans('flash.AddedSuccessfully',['title'=>$request->exam_name]),
                            ]);

                    } catch (Exception $e) {
                    DB::rollback();
                    \Log::error('Creation error: ' . $e->getMessage());
                    return response()->json(['error' => $e->getMessage()], 500);
                }
            }
        } else {
            $this->data['academic_structure'] = collect(AcademicStructModel::get_acccount_structure());
            $this->data['slots'] = collect(ExaminationModel::getSlotList($exam_config_id));
            $formHtml = view(view_admin.'.testGuard.tabs.centre_form', $this->data)->render();
            return response()->json(['html' => $formHtml, 'action' => route('testGuard.tabs.centre.create')]);
        }
    }


    public function update(Request $request, $gurd_exam_center_id = null)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'academic_struct_id' => 'required|integer',
                'examination_id' => 'required|array',
                'examination_id.*' => 'integer',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()]);
            }

            DB::beginTransaction();
            try {
                $examination_ids = $request->examination_id;
                $academic_struct_id = $request->academic_struct_id;
                $client_id = Auth::user()->client_id;
                $updated_by = Auth::user()->id;

                $existingRecords = TestGuardExamCentreModel::where('gurd_exam_center_id', $gurd_exam_center_id)->get();
                if ($existingRecords->isEmpty()) {
                    throw new Exception("Record with gurd_exam_center_id: {$gurd_exam_center_id} not found.");
                }

                foreach ($examination_ids as $val) {
                    $updatedRows = TestGuardExamCentreModel::where('gurd_exam_center_id', $gurd_exam_center_id)
                        ->where('gurd_exam_center_id', $val)
                        ->update([
                            'academic_struct_id' => $academic_struct_id,
                            'client_id' => $client_id,
                            'updated_by' => $updated_by,
                            'updated_at' => now(),
                        ]);
                        ActivityLog::create_activity_log('update', 'TestGuard Exam Centre', $val);
                }

                DB::commit();

                return response()->json([
                    'status' => 'true',
                    'success' => trans('flash.Updated', ['module' => __('adminstaticword.centres')]),
                    'success_details' => trans('flash.UpdatedSuccessfully', ['title' => $request->exam_name]),
                ]);

            } catch (Exception $e) {
                DB::rollback();
                \Log::error('Update error: ' . $e->getMessage());
                return response()->json(['error' => $e->getMessage()], 500);
            }
        } else {
            $this->data['row'] = TestGuardExamCentreModel::where('gurd_exam_center_id', $gurd_exam_center_id)->first();
            $this->data['academic_structure'] = collect(AcademicStructModel::get_acccount_structure());
            $this->data['slots'] = collect(ExaminationModel::getSlotList($gurd_exam_center_id));
            $formHtml = view(view_admin . '.testGuard.tabs.centre_form', $this->data)->render();
            return response()->json(['html' => $formHtml, 'action' => route('testGuard.tabs.centre.update', $gurd_exam_center_id)]);
            
        }
    }

    public function delete(Request $request, $exam_config_id = null)
    {
      if ($request->ajax()) {
          DB::beginTransaction();
          try {
              $data = TestGuardExamCentreModel::where('gurd_exam_center_id', $exam_config_id);
              $old_data = $data;
              $data->delete();
              ActivityLog::create_activity_log('delete', 'TestGuard Exam Centre', $exam_config_id);
              DB::commit();
              return \Response::json(['status' => 'true', 'success' => trans('flash.Deleted', ['module' => __('adminstaticword.slot')]), 'success_details' => trans('flash.DeletedSuccessfully')]);
          } catch (Exception $e) {
              DB::rollback();
              return back();
          }
      }
    }
}