<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Query\Builder;

use DB;
use DataTables;
use Auth;

use App\Course;
use App\CoursePageModel;
use Avatar;
use App\UniversityProgramModel;
use App\ProgramModel;
use App\Models\UniversityProgramCourseModel;
use App\CoModel;





class CourseOutcomesController extends Controller
{
    
  public function course_outcomes(Request $request, $id)
  {
    $this->data['row'] = Course::find($id);
        $this->data['id'] = $id;
         

          $sql_result = Course::from('courses as c')
        ->join('adm_mst_courses as mc', 'c.mst_courses_id', '=', 'mc.mst_courses_id')
        ->join('adm_mst_university_program_course as upc', function ($join) {
            $join->on('upc.mst_courses_id', '=', 'mc.mst_courses_id')
                ->where('upc.is_active', '=', 'y');
        })
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')

        ->join('adm_tran_program_student as ps', 'ps.university_program_id', '=', 'up.university_program_id')

        ->join('adm_mst_po_program as pop', function ($join) {
            $join->on('pop.university_program_id', '=', 'up.university_program_id')
                ->where('pop.is_deleted', '=', 'n')
                ->where('pop.is_active', '=', 'y');
        })

        ->join('adm_mst_po as po', function ($join) {
            $join->on('po.po_id', '=', 'pop.po_id')
                ->where('po.is_active', '=', 'y');
        })


        // ->Join('adm_mst_po_account as poa', function($join){
        //     $join->on('poa.po_id','po.po_id');
        // })



       
      
        ->join('adm_mst_co as co', function ($join){
            $join->on('co.mst_courses_id', '=', 'c.mst_courses_id')
                ->where('co.is_active', '=', 'y');
        })
        ->leftJoin('adm_mst_co_po as co_po', function ($join) {
            $join->on('co_po.co_id', '=', 'co.co_id')
                ->on('co_po.po_program_id', '=', 'pop.po_program_id');
        })

        ->where('c.client_id', '=', Auth::User()->client_id)

        ->where('po.client_id', '=', Auth::User()->client_id)

        //->where('poa.client_id', '=', Auth::User()->client_id)

        //->where('poa.client_id', '=', Auth::User()->client_id)

        ->where('ps.user_id',Auth::User()->id)

        ->where('c.id', '=', $id)
        ->select(
            'up.university_program_id',
            'up.academic_struct_id',
            'up.name as program_name',
            'c.id as course_id',
            'mc.mst_courses_id',
            'c.title as course_title',
           // 'po.name as po_name',
           // 'co.name as co_name',
            'co.co_id',
            'pop.po_program_id',
            'co_po.points',
            'co.description as co_description',
            'po.description as po_description',
            'po.is_pso'
        )
        //->selectRaw('CONCAT("po",pop.po_order) as po_name')
        ->selectRaw('
            CASE 
                WHEN po.is_pso = "y" THEN CONCAT("pso", pop.po_order)
                ELSE CONCAT("po", pop.po_order)
            END as po_name
        ')
        ->selectRaw('CONCAT("CO",co.co_order) as co_name')
        //->orderBy('po.is_pso', 'asc')
        //->orderBy('po.po_id', 'asc')
        ->orderBy('pop.po_order', 'asc')
        ->orderBy('co.co_order', 'asc')
        ->get();

        //dd($sql_result);

        $result = array();
        $result1 = array();

        foreach($sql_result as $key=>$value)
        {
          $result[$value->university_program_id]['program'][]=$value->program_name;
          $result[$value->university_program_id]['po'][]=$value->po_name;
          $result[$value->university_program_id]['co'][]=$value->co_name;
          $result[$value->university_program_id]['co_po'][$value->co_name][$value->po_name]=$value->points;

          $result[$value->university_program_id]['evarage'][$value->po_name]= isset($result[$value->university_program_id]['evarage'][$value->po_name]) ? $result[$value->university_program_id]['evarage'][$value->po_name] + $value->points : 0 + $value->points;

          $result[$value->university_program_id]['total_row'][$value->po_name]= isset($result[$value->university_program_id]['total_row'][$value->po_name]) ? $result[$value->university_program_id]['total_row'][$value->po_name] + 1 : 0 + 1;

          $result[$value->university_program_id]['co_description'][]=$value->co_description;
          $result[$value->university_program_id]['po_description'][]=$value->po_description;
        }
        foreach($result as $key=>$value)
        {
          //dd($value);
          $result1[$key]['program'] = array_unique($result[$key]['program']);
          $result1[$key]['po'] = array_unique($result[$key]['po']);
          $result1[$key]['co'] = array_unique($result[$key]['co']);

          $result1[$key]['evarage'] = $result[$key]['evarage'];

          $result1[$key]['total_row'] = $result[$key]['total_row'];

          $result1[$key]['co_description'] = array_unique($result[$key]['co_description']);
          $result1[$key]['po_description'] = array_unique($result[$key]['po_description']);

        }
        $this->data['result1']=$result1;
        //dd($this->data['result1']);
        $this->data['result']=$result;
    
      //$this->data['row'] = Course::find($id);
      $this->data['title'] = __('adminstaticword.copo');
      $this->data['custom_js'] = 'course_pages.js';
      $this->data['tab_content'] = view(view_student.'.course.tabs.co_po', $this->data)->render();
      return view(view_student.'.course.form', $this->data);
    
  }
  public function course_outcomes_details(Request $request, $id)
  {
    $this->data['row'] = Course::find($id);
        $this->data['id'] = $id;
         
        $sql_result = CoModel::from('adm_mst_co as co')
            ->join('adm_mst_courses as mc', 'co.mst_courses_id', '=', 'mc.mst_courses_id')
            ->join('courses as c', 'c.mst_courses_id', '=', 'mc.mst_courses_id')
            ->where('c.client_id', '=', Auth::User()->client_id)
            ->where('co.client_id', '=', Auth::User()->client_id)
            ->where('c.id', '=', $id)
            ->select(            
           // 'co.name as co_name',
            'co.co_id',
            'co.description'
            )
            ->selectRaw('CONCAT("CO",co.co_order) as co_name')
           // ->orderBy('pop.po_order', 'asc')
            ->orderBy('co.co_order', 'asc')
            ->get();

          
        $this->data['result']=$sql_result;
    
      $this->data['title'] = __('adminstaticword.copo');
      $this->data['custom_js'] = 'course_pages.js';
      $this->data['tab_content'] = view(view_student.'.course.tabs.co_po_details', $this->data)->render();
      return view(view_student.'.course.form', $this->data);
    
  }

}