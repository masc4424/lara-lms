<?php

namespace App\Http\Controllers;

use App\ExaminationModel;
use DataTables;
use DB;
use Illuminate\Http\Request;
use Validator;
use App\ExaminationConfigurationModel;
use Auth;
use App\Models\RapaScheduleDetails;
use App\RapaScheduleDetailModel;
use App\Models\ActivityLog;

class RapaslotController extends Controller
{

  /*
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */

  public function slot_index(Request $request, $rapa_schedule_dtls_id = null)
  {
        $exam_config = ExaminationConfigurationModel::where('rapa_schedule_details_id', $rapa_schedule_dtls_id)->first();
        $exam_config_id = $exam_config->examination_configuration_id;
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
                      $btn = '<form class="form-delete" id="form_delete_' . $row->examination_id . '" data-title="' . $row->name . '" action="' . route("testGuard.exam_series.slot.delete", $row->examination_id) . '" method="post">
                          ' . csrf_field() . '
                          <button type="submit" class="btn btn-sm btn-icon"><i class="text-primary ti ti-trash"></i></button>
                          </form>';
                      $editUrl = route('testGuard.exam_series.slot.update', $row->examination_id);
                      $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="' . $editUrl . '" data-title="' . __('adminstaticword.Edit') . ' ' . __('adminstaticword.slot') . '"><i class="text-primary ti ti-pencil"></i></a>';
                      return $btn;
                  })

                ->addColumn('student', function ($row) {
                    return '<a href="'.route('testGuard.exam_series.slot.student', $row->examination_id).'" class="btn btn-primary " data-title="' . __('adminstaticword.view') . ' ' . __('adminstaticword.slot') . '"> <i class="ti ti-eye"></i> Student</a>';
                })


                  ->rawColumns(['action','student'])
                  ->make(true);

          } catch (Exception $e) {
              return null;
          }
        } else {
        $this->data['schedule_detaisl'] = RapaScheduleDetails::getScheduleDtls($rapa_schedule_dtls_id);
        //dd($this->data['schedule_detaisl']);
        $this->data['slot_count'] = $testguard_slot = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')->where('exam_configuration_id', $exam_config_id)->count();
        //dd($this->data['slot_count']);
          $this->data['add_slot_url'] = route('testGuard.exam_series.slot.addmore');
          $this->data['schedule_dtls_id'] = $rapa_schedule_dtls_id;
          return view(view_admin . '.testGuard.exam_series.slot_index', $this->data);
      }
  }

  public function slot_create(Request $request, $rapa_schedule_dtls_id = null)
  {
        $exam_config = ExaminationConfigurationModel::where('rapa_schedule_details_id', $rapa_schedule_dtls_id)->first();
        $exam_config_id = $exam_config->examination_configuration_id;
        if ($request->isMethod('post')) {

          //dd($request->all());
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
                    $exam_config_details = ExaminationConfigurationModel::where('examination_configuration_id', $exam_config_id)->first();

                    $input_start_time = $request->start_time;
                    $input_end_time = $request->end_at;
                    $slots = $request->slot_no;

                    if(isset($input_start_time) && !empty($input_start_time)){
                        foreach($input_start_time as $key => $val)
                        {
                            $start_time = (isset($val) && !empty($val) ? date('Y-m-d H:i:s', strtotime($val)) : null);
                            $end_time = (isset($input_end_time[$key]) && !empty($input_end_time[$key]) ? date('Y-m-d H:i:s', strtotime($input_end_time[$key])) : null);

                            $exam_name = "Slot ". $slots[$key];
                            $set_name_id = $slots[$key];
                            

                            $input[] = array(
                            'exam_configuration_id' => $exam_config_id,
                            'start_time' => $start_time, //date('Y-m-d H:i:s', strtotime($request->start_time)),
                            'end_at' => $end_time, //date('Y-m-d H:i:s', strtotime($request->end_at)),

                            'examination_name_id'=> $exam_config_details->examination_name_id,
                            'name'=> $exam_name,
                            'set_name_id'=> $set_name_id,
                            'have_grace_time'=>$exam_config_details->have_grace_time,
                            'grace_time'=>$exam_config_details->grace_time,
                            'is_fixed_end_time'=>$exam_config_details->is_fixed_end_time,
                            'duration'=>$exam_config_details->duration,

                            'is_end_time_alert'=>$exam_config_details->is_end_time_alert,
                            'endtimealert_duration'=>$exam_config_details->endtimealert_duration,

                            'instruction'=>$exam_config_details->description,
                            'client_id'=>Auth::User()->client_id,
                            'created_by'=>Auth::User()->id

                            );
                        }
                    }

                    
                if(isset($input) && !empty($end_time)){
                    $data = ExaminationModel::insert($input);
                    ActivityLog::create_activity_log('create', 'Exam', '-100');          
                     DB::commit();

                     return response()->json([
                    'status' => 'true',
                    'success' => trans('flash.Added', ['module' => __('adminstaticword.slots')]),
                    'success_details' => trans('flash.AddedSuccessfully'),
                    ]);
                } else {
                    return response()->json([
                    'status' => 'false',
                    'success' => trans('flash.Added', ['module' => __('adminstaticword.slots')]),
                    'success_details' => trans('flash.error'),
                ]);
                }

                

              } catch (Exception $e) {
                  dd($e);
                  DB::rollback();
                  \Log::error('Creation error: ' . $e->getMessage());
                  return response()->json(['error' => $e->getMessage()], 500);
              }
          }
      } else {
        $this->data['slot_count'] = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')->where('exam_configuration_id', $exam_config_id)->count();
        //dd($this->data['slot_count']);
        $formHtml = view(view_admin . '.testGuard.exam_series.slot_form', $this->data)->render();
        return response()->json(['html' => $formHtml, 'tot_slot' => $this->data['slot_count'],'action' => route('testGuard.exam_series.slots.create',$rapa_schedule_dtls_id)]); // config id changed into rapa_sc_dtls

        //$formHtml = view(view_admin . '.testGuard.tabs.slot_form')->render();
        //return response()->json(['html' => $formHtml, 'action' => route('testGuard.tabs.slot.create', $exam_config_id)]);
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
              $start_time= $request->start_time;
              $end_time = $request->end_at;
              try {
                  $input = [
                    'start_time' => date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $start_time[0]))),
                    'end_at' => date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $end_time[0]))),
                  ];

                  $updated = ExaminationModel::where('examination_id', $slot_id)->update($input);
                  ActivityLog::create_activity_log('update', 'Exam', $slot_id);          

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
          //$formHtml = view(view_admin . '.testGuard.tabs.slot_form', $this->data)->render();
          $formHtml = view(view_admin . '.testGuard.exam_series.slot_form',$this->data)->render();
          return response()->json(['html' => $formHtml, 'action' => route('testGuard.exam_series.slot.update', $this->data['row']->examination_id)]);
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
            ActivityLog::create_activity_log('delete', 'Exam', $slot_id);          
            DB::commit();
            return \Response::json(['status' => 'true', 'success' => trans('flash.Deleted', ['module' => __('adminstaticword.slot')]), 'success_details' => trans('flash.DeletedSuccessfully')]);
        } catch (Exception $e) {
            DB::rollback();
            return back();
        }
    }
  }


public function addmore(Request $request)
{
    if ($request->ajax()) {
        $this->data['slot_count'] = $request->slot_count;
        //dd($this->data['slot_count']);
        $html = view(view_admin . '.testGuard.exam_series.addmore_slot_form', $this->data)->render();
        return response()->json(['success' => true, 'html' => $html]);
    }
}

  public function student(Request $request, $examination_id = null)
  {

   $this->data['schedule_dtls_id'] = ExaminationModel::where('examination_id', $examination_id)->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->first('ec.rapa_schedule_details_id');
   
   $student_details_list = RapaScheduleDetailModel::get_schedule_details_student($examination_id);

   $student_count = $student_details_list->count();
   $this->data['student_count'] = $student_count;
   
   $result=array();
   $this->data['panel_details']= $student_details_list->count() == 0 ? array() : $student_details_list[0];

   foreach($student_details_list as $key=>$value)
   {
    $result[$value->rapa_schedule_details_exam_time_id][]=$value;
   }
   $this->data['result']=$result;

   return view(view_admin . '.testGuard.exam_series.student',$this->data);

  }




}
