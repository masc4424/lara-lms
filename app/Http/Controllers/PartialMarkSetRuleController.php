<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use DataTables;
use DB;
use Auth;
use Validator;
use Session;
use App\Models\PartialMarkRulesDetail;
use App\Models\ActivityLog;


class PartialMarkSetRuleController extends Controller
{
  public function index(Request $request, $id)
  {
    $this->data['id'] = $id;
    
    if ($request->ajax()) {
      try {    
        $rules = PartialMarkRulesDetail::where('client_id', Auth::user()->client_id)->where('partial_mark_rules_id', $id);

        return DataTables::of($rules)
          ->addIndexColumn()
          ->addColumn('action', function ($row) {
              $btn = '<div class="d-inline-block">
                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" 
                  data-bs-toggle="dropdown"><i class="text-primary ti ti-dots-vertical"></i></a>
                  <div class="dropdown-menu dropdown-menu-end m-0">';

              $btn .= '<a href="javascript:void(0);" class="dropdown-item form-open" data-action="' . route("partial_marks_set_rules.update", $row->partial_mark_rules_details_id) . '" data-title="' . __('adminstaticword.Rule') . '">Edit</a>';
              $btn .= '<div class="dropdown-divider"></div>';
              $btn .= '<form class="form-delete" action="' . route("partial_marks_set_rules.delete", $row->partial_mark_rules_details_id) . '" method="post" data-title="' . __('adminstaticword.Rule') . '">
                  ' . csrf_field() . '
                  <button type="submit" class="dropdown-item text-danger">Delete</button>
              </form>';

              $btn .= '</div></div>';
              return $btn;
          })
          ->rawColumns(['action'])
          ->make(true);
      } catch (Exception $e) {
        return null;
      }
    } else {
        $this->data['id'] = $id;
      }
    return view(theme_admin . '.partial_marks_set_rules.partial_marks_set_rule', $this->data);
  }

  public function create(Request $request, $id)
  {
    if ($request->isMethod('post')) {

        $request->validate([
            'num_correct_op' => 'required',
            'indi_current_given_ans' => 'required',
            'indi_incurrent_given_ans' => 'required',
            'weightage' => 'required',
        ]);

        DB::beginTransaction();

        try {
            $lessonPlan = [
                'partial_mark_rules_id' => $id,
                'num_correct_op' => $request->input('num_correct_op'),
                'indi_current_given_ans' => $request->input('indi_current_given_ans'),
                'indi_incurrent_given_ans' => $request->input('indi_incurrent_given_ans'),
                'weightage' => $request->input('weightage'),
                'client_id' => Auth::user()->client_id,
                'created_by' => Auth::user()->id
            ];

            $insertId = PartialMarkRulesDetail::create($lessonPlan)->partial_mark_rules_details_id;

            ActivityLog::create_activity_log('create', 'Partial Mark Rules Detail', $insertId);

            DB::commit();

            return response()->json([
                'status' => 'true',
                'redirect_url' => route('partial_marks_set_rules.index', ['id' => $id]), 
                'success' => trans('flash.Added', ['module' => __('adminstaticword.Rule')]),
                'success_details' => trans('flash.AddedSuccessfully', ['title' => __('adminstaticword.Rule')])
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'false', 'error' => $e->getMessage()], 500);
        }
    } else {
        $this->data['id'] = $id;
        $formHtml = view(theme_admin . '.partial_marks_set_rules.form', $this->data)->render();
        return response()->json([
            'html' => $formHtml, 
            'action' => route('partial_marks_set_rules.create', ['id' => $id])
        ]);
    }
  }

  public function update(Request $request, $id)
  {
    $data = PartialMarkRulesDetail::where('partial_mark_rules_details_id', $id)
        ->where('client_id', Auth::user()->client_id)
        ->firstOrFail();

    if ($request->isMethod('post')) {
        $request->validate([
            'num_correct_op' => 'required',
            'indi_current_given_ans' => 'required',
            'indi_incurrent_given_ans' => 'required',
            'weightage' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $data->update([
                'num_correct_op' => $request->input('num_correct_op'),
                'indi_current_given_ans' => $request->input('indi_current_given_ans'),
                'indi_incurrent_given_ans' => $request->input('indi_incurrent_given_ans'),
                'weightage' => $request->input('weightage'),
                'updated_by' => Auth::user()->id,
            ]);

            ActivityLog::create_activity_log('update', 'Partial Mark Rules Detail', $id);

            DB::commit();
            
            return response()->json([
                'status' => 'true',
                'redirect_url' => route('partial_marks_set_rules.index', ['id' => $data->partial_mark_rules_id]),
                'success' => trans('flash.Updated', ['module' => __('adminstaticword.Rule')]),
                'success_details' => trans('flash.UpdatedSuccessfully', ['title' => __('adminstaticword.Rule')])
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'false', 'error' => $e->getMessage()], 500);
        }
    } else {
        $this->data['data'] = $data;
        $formHtml = view(theme_admin . '.partial_marks_set_rules.form', $this->data)->render();
        return response()->json([
            'html' => $formHtml,
            'action' => route('partial_marks_set_rules.update', ['id' => $id])
        ]);
    }
  }

  public function delete(Request $request, $id)
  {
    if($request->ajax()) {
      DB::beginTransaction();
			try {
          $data = PartialMarkRulesDetail::where('partial_mark_rules_details_id', $id)->firstOrFail();
					$old_data = $data;
					$data->delete();
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Rule')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title' => __('adminstaticword.Rule')])]);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
    }
  }
}