<?php

namespace App\Http\Controllers;

use App\ExaminationModel;
use DataTables;
use DB;
use Illuminate\Http\Request;
use Validator;

class TestGuardslotController extends Controller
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
              $testguard_slot = ExaminationModel::where('exam_configuration_id', $exam_config_id)->get();

              return DataTables::of($testguard_slot)
                  ->addIndexColumn()
                  ->addColumn('sr_no', function ($row) {
                      return '';
                  })
                  ->addColumn('name', function ($row) {
                      return $row->name;
                  })
                  ->addColumn('start_time', function ($row) {
                      return date("d-M-Y",strtotime($row->start_time)).' '.date("h:i A",strtotime($row->start_time));

                  })
                  ->addColumn('end_at', function ($row) {
                    return date("d-M-Y",strtotime($row->end_at)).' '.date("h:i A",strtotime($row->end_at));
                  })
                  ->addColumn('action', function ($row) {
                      $btn = '<form class="form-delete" id="form_delete_' . $row->examination_id . '" data-title="' . $row->name . '" action="' . route("testGuard.tabs.slot.delete", $row->examination_id) . '" method="post">
                          ' . csrf_field() . '
                          <button type="submit" class="btn btn-sm btn-icon"><i class="text-primary ti ti-trash"></i></button>
                          </form>';
                      $editUrl = route('testGuard.tabs.slot.update', $row->examination_id);
                      $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="' . $editUrl . '" data-title="' . __('adminstaticword.Edit') . ' ' . __('adminstaticword.slot') . '"><i class="text-primary ti ti-pencil"></i></a>';
                      return $btn;
                  })

                  ->rawColumns(['action'])
                  ->make(true);

          } catch (Exception $e) {
              return null;
          }
      } else {
          $this->data['exam_config_id'] = $exam_config_id;
          return view(view_admin . '.testGuard.tabs.slot_index', $this->data);
      }
  }

  public function create(Request $request, $exam_config_id = null)
  {
      if ($request->isMethod('post')) {

          //dd($request->all());
          $rules = [
              'start_time' => 'required',
              'end_at' => 'required',
          ];

          $validator = Validator::make($request->all(), $rules);
          if ($validator->fails()) {
              // dd(123);
              return response()->json(['errors' => $validator->errors()]);
          } else {
              DB::beginTransaction();
              try {

                  $input = array(
                      'exam_configuration_id' => $exam_config_id,
                      'start_time' => date('Y-m-d H:i:s', strtotime($request->start_time)),
                      'end_at' => date('Y-m-d H:i:s', strtotime($request->end_at)),
                  );

                  $data = ExaminationModel::insertGetId($input);
                  DB::commit();

                  return response()->json([
                      'status' => 'true',
                      'success' => trans('flash.Added', ['module' => __('adminstaticword.slots')]),
                      'success_details' => trans('flash.AddedSuccessfully'),
                  ]);

              } catch (Exception $e) {
                  dd($e);
                  DB::rollback();
                  \Log::error('Creation error: ' . $e->getMessage());
                  return response()->json(['error' => $e->getMessage()], 500);
              }
          }
      } else {
          $formHtml = view(view_admin . '.testGuard.tabs.slot_form')->render();
          return response()->json(['html' => $formHtml, 'action' => route('testGuard.tabs.slot.create', $exam_config_id)]);
      }
  }

  public function update(Request $request, $slot_id = null)
  {
      if ($request->isMethod('post')) {
          $rules = [
              'start_time' => 'required',
              'end_at' => 'required',
          ];

          $validator = Validator::make($request->all(), $rules);

          if ($validator->fails()) {
              return response()->json(['errors' => $validator->errors()]);
          } else {
              DB::beginTransaction();
              try {
                  $input = [
                    'start_time' => date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->start_time))),
                    'end_at' => date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->end_at))),
                  ];

                  $updated = ExaminationModel::where('examination_id', $slot_id)->update($input);

                  DB::commit();

                  return response()->json([
                      'status' => 'true',
                      'success' => trans('flash.Updated', ['module' => __('adminstaticword.slots')]),
                      'success_details' => trans('flash.UpdatedSuccessfully'),
                  ]);

              } catch (\Exception $e) {
                  DB::rollback();
                  \Log::error('Update error: ' . $e->getMessage());
                  return response()->json(['error' => $e->getMessage()], 500);
              }
          }
      } else {
          $this->data['row'] = ExaminationModel::where('examination_id', $slot_id)->first();
          $this->data['exam_config_id'] = $this->data['row']->exam_configuration_id;
          $formHtml = view(view_admin . '.testGuard.tabs.slot_form', $this->data)->render();
          return response()->json(['html' => $formHtml, 'action' => route('testGuard.tabs.slot.update', $this->data['row']->examination_id)]);
      }
  }

  public function delete(Request $request, $slot_id = null)
  {
    if ($request->ajax()) {
        DB::beginTransaction();
        try {
            $data = ExaminationModel::where('examination_id', $slot_id);
            $old_data = $data;
            $data->delete();
            DB::commit();
            return \Response::json(['status' => 'true', 'success' => trans('flash.Deleted', ['module' => __('adminstaticword.slot')]), 'success_details' => trans('flash.DeletedSuccessfully')]);
        } catch (Exception $e) {
            DB::rollback();
            return back();
        }
    }
  }
}
