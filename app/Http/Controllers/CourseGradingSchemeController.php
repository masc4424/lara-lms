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

class CourseGradingSchemeController extends Controller
{
  public function grading_scheme(Request $request, $id)
  {
    if ($request->ajax()) {
			$results = ResultFormateMarksDivision::where('client_id',Auth::User()->client_id)->where('course_id',$id)->orderBy('marks_to','desc')->get();
      // Add a static row at the end
      $staticRow = [
        'result_formate_marks_divition_id' => -1,
        'name' => 'Ab',
        'marks_from' => 'Absent',
        'marks_to' => 'Absent',
        'credit'  => 'Absent',
        'description' => 'Absent'
      ];
      $staticRowObject = (object) $staticRow;
      $results = $results->push($staticRowObject);
			return DataTables::of($results)
				->addIndexColumn()
				->addColumn('action', function($row) use($id){
          return '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("course.grading_scheme.update",[$id,$row->result_formate_marks_divition_id]).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Grading_Scheme').'"><i class="text-primary ti ti-pencil"></i></a>';
				})
				->rawColumns(['action'])
				->make(true);
    } else {
      $this->data['row'] =  DB::table('courses as c')
                              ->join('adm_mst_courses as cm','c.mst_courses_id','cm.mst_courses_id')
                              ->where('c.id',$id)
                              ->first(['c.id','c.mst_courses_id','c.title','cm.result_formate_header_id']);
      $this->data['grading_schemes'] = ResultFormateHeaderModel::where('client_id',Auth::User()->client_id)->get();
      $this->data['marks_divisions'] = ResultFormateMarksDivision::where('client_id',Auth::User()->client_id)->where('course_id',$id)->orderBy('marks_to','asc')->get();
      $this->data['title'] = __('adminstaticword.Grading_Scheme');
      $this->data['custom_js'] = 'course_grading_scheme.js';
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
          ResultFormateMarksDivision::where('course_id',$cid)->delete();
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
        $query = DB::statement("INSERT INTO `adm_mst_result_formate_marks_divition`
                  (
                    `result_formate_header_id`,
                    `course_id`,
                    `marks_from`,
                    `marks_to`,
                    `name`,
                    `credit`,
                    `description`,
                    `client_id`,
                    `is_active`,
                    `created_by`
                  )
                  select t1.* FROM
                  (
                  SELECT
                      ".$request->result_formate_header_id." as result_formate_header_id,
                      ".$cid." as course_id,
                      rfmd.`marks_from`,
                      rfmd.`marks_to`,
                      rfmd.`name`,
                      rfmd.`credit`,
                      rfmd.`description`,
                      rfmd.`client_id`,
                      rfmd.`is_active`,
                      ".Auth::User()->id." as created_by
                  FROM
                    `adm_mst_result_formate_marks_divition` as rfmd

                  WHERE
                    rfmd.`result_formate_header_id` = ".$request->result_formate_header_id." and rfmd.course_id is null
                      ) as t1 
                      LEFT JOIN adm_mst_result_formate_marks_divition as t2 on t2.result_formate_header_id = t1.result_formate_header_id and t2.course_id = t1.course_id and t2.course_id = ".$cid."
                      where t2.result_formate_marks_divition_id is null");
        DB::commit();
        Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Grading_Scheme')]));
        Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Grading_Scheme').' for '.$course->title]));
        return redirect()->route('course.grading_scheme',$cid);
      }
    }
  }
}
