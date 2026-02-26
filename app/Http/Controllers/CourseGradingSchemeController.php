<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use DataTables;
use Validator;
use DB;
use Session;
use App\Course;
use App\ResultFormateHeaderModel;
use App\Models\ResultFormateMarksDivision;
use App\Models\ActivityLog;

class CourseGradingSchemeController extends Controller
{
  public function grading_scheme(Request $request, $id)
  {
    $course = Course::from('courses as c')
                    ->join('adm_mst_courses as cm','c.mst_courses_id','cm.mst_courses_id')
                    ->where('c.id',$id)
                    ->first([
                        'c.id',
                        'c.mst_courses_id',
                        DB::raw("CONCAT(c.title, ' (', c.course_code, ')') AS title"),
                        'cm.result_formate_header_id'
                    ]);
    $result_formate_header_id = $course->result_formate_header_id ?? 0;
    if ($request->ajax()) {
			$results = ResultFormateMarksDivision::where('client_id',Auth::User()->client_id)->where('result_formate_header_id',$result_formate_header_id)->orderBy('marks_to','desc')->get();
      // Add a static row at the end
      $staticRow = [
        'result_formate_marks_divition_id' => -1,
        'name' => 'AB',
        'marks_from' => 'Absent',
        'marks_to' => 'Absent',
        'credit'  => 'Absent',
        'description' => 'Absent'
      ];
      $staticRowObject = (object) $staticRow;
      $results = $results->push($staticRowObject);
      if(permissionCheck(['grading_scheme_grade_edit','All Permission'])){ 
        $grading_scheme_grade_edit = true;
      } else{
        $grading_scheme_grade_edit = false;
      }
			return DataTables::of($results)
				->addIndexColumn()
				->addColumn('action', function($row) use($id, $grading_scheme_grade_edit){
          if($grading_scheme_grade_edit){ 
            return '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("course.grading_scheme.update",[$id,$row->result_formate_marks_divition_id]).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Grading_Scheme').'"><i class="text-primary ti ti-pencil"></i></a>';
          }else{
            return '';
          }
				})
				->rawColumns(['action'])
				->make(true);
    } else {

      $this->data['row'] =  $course;
      $this->data['grading_schemes'] = ResultFormateHeaderModel::where('client_id',Auth::User()->client_id)->get();
      $this->data['marks_divisions'] = ResultFormateMarksDivision::where('client_id',Auth::User()->client_id)->where('result_formate_header_id',$result_formate_header_id)->orderBy('marks_to','asc')->get();
      $this->data['title'] = __('adminstaticword.Grading_Scheme');
      $this->data['custom_js'] = 'course_grading_scheme.js?v=1.2';
      $this->data['tab_content'] = view(theme_admin.'.course.tabs.grading_scheme', $this->data)->render();
      return view(theme_admin.'.course.form', $this->data);
    }
  }



  public function update(Request $request, $cid, $id)
	{
		if($request->isMethod('post')) {
			$rule  =  array(
				'name' => 'required',
        'credit' => 'required',
        'description' => 'required'
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return back()->withErrors($validator)->withInput();
			} else {
				DB::beginTransaction();
        $course = Course::find($cid);
				try {
					$input = array(
						'name' 				=> $request->name,
						'credit' 			=> $request->credit,
            'description' => $request->description,
						'client_id'		=> Auth::User()->client_id,
						'updated_by'	=> Auth::User()->id,
					);
					ResultFormateMarksDivision::where('result_formate_marks_divition_id',$id)->update($input);
          ActivityLog::create_activity_log('update', 'Result Format Marks Division', $id);
					DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Grading_Scheme')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Grading_Scheme').' for '.$course->title]));
          return redirect()->route('course.grading_scheme',$cid);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
		} else {
			$this->data['row'] = ResultFormateMarksDivision::findOrFail($id);
			$formHtml = view(view_admin.'.result_formate_marks_division.form', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('course.grading_scheme.update',[$cid, $id])]);
		}
	}

  public function update_scale(Request $request, $cid)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
				'result_formate_marks' => 'required|Array'
			);
			$validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
				return back()->withErrors($validator)->withInput();
			} else {
				DB::beginTransaction();
        $course = Course::find($cid);
        if($request->action == 'delete')
        {
          $success = 'flash.Deleted';
          $success_details = 'flash.DeletedSuccessfully';
          $records = ResultFormateMarksDivision::where('course_id', $cid)->get();
          ResultFormateMarksDivision::where('course_id',$cid)->delete();
          foreach ($records as $record) {
            ActivityLog::create_activity_log('delete', 'Result Format Marks Division', $record->result_formate_marks_divition_id);
          }
        }
        else
        {
          $success = 'flash.Updated';
          $success_details = 'flash.UpdatedSuccessfully';
          foreach($request->result_formate_marks as $result_formate_marks)
          {
            $input = array(
              'marks_from'  => $result_formate_marks['marks_from'],
              'marks_to' 		=> $result_formate_marks['marks_to'],
              'updated_by'	=> Auth::User()->id
            );
            ResultFormateMarksDivision::where('result_formate_marks_divition_id',$result_formate_marks['result_formate_marks_divition_id'])->update($input);
            ActivityLog::create_activity_log('update', 'Result Format Marks Division', $result_formate_marks['result_formate_marks_divition_id']);
          }
        }
        DB::commit();
        Session::flash('success',trans($success,['module'=>__('adminstaticword.Grading_Scheme')]));
        Session::flash('success_details',trans($success_details,['title'=>__('adminstaticword.Grading_Scheme').' for '.$course->title]));
        return redirect()->route('course.grading_scheme',$cid);
      }
    }
  }

  public function apply(Request $request, $cid)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
				'result_formate_header_id' => 'required'
			);
			$validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
				return back()->withErrors($validator)->withInput();
			} else {
				DB::beginTransaction();
        $course = Course::find($cid);
        $query = ResultFormateMarksDivision::applyGradingSchemeToCourse(Auth::User()->id,$cid,$request->result_formate_header_id);
        DB::commit();
        Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Grading_Scheme')]));
        Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Grading_Scheme').' for '.$course->title]));
        return redirect()->route('course.grading_scheme',$cid);
      }
    }
  }
}
