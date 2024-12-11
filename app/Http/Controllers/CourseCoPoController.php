<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;

use DataTables;
use Validator;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;

use App\CoursePageModel;
use App\Course;
use App\Terms;
use Carbon\Carbon;


class CourseCoPoController extends Controller
{
    public function index(Request $request, $id)
    {



        $this->data['row'] = Course::find($id);
        $this->data['id'] = $id;
         

        $sql_result = DB::table('courses as c')
        ->join('adm_mst_courses as mc', 'c.mst_courses_id', '=', 'mc.mst_courses_id')
        ->join('adm_mst_university_program_course as upc', function ($join) {
            $join->on('upc.mst_courses_id', '=', 'mc.mst_courses_id')
                ->where('upc.is_active', '=', 'y');
        })
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')


        ->join('adm_mst_po_program as pop', function ($join) {
            $join->on('pop.university_program_id', '=', 'up.university_program_id')
                ->where('pop.is_deleted', '=', 'n');
        })

        ->join('adm_mst_po as po', function ($join) {
            $join->on('po.po_id', '=', 'pop.po_id')
                ->where('po.is_active', '=', 'y');
        })


        ->Join('adm_mst_po_account as poa', function($join){
            $join->on('poa.po_id','po.po_id');
        })



       
      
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



        ->where('c.id', '=', $id)
        ->select(
            'up.university_program_id',
            'up.academic_struct_id',
            'up.name as program_name',
            'c.id as course_id',
            'mc.mst_courses_id',
            'c.title as course_title',
            'po.name as po_name',
            'co.name as co_name',
            'co.co_id',
            'pop.po_program_id',
            'co_po.points',
            'co.description as co_description',
            'po.description as po_description'
        )
        ->orderBy('po.is_pso', 'asc')
        ->orderBy('po.po_id', 'asc')
        ->get();

     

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
        $this->data['result']=$result;

       

        // echo "<pre>";
        // print_r($result1);
        // echo "</pre>";
        // echo "<pre>";
        // print_r($result);
        // echo "</pre>";

        // dd('123');

        //dd($this->data['result']);

        $this->data['title'] = __('adminstaticword.copo'). ' Mapping Program wise';
        $this->data['custom_js'] = 'course_pages.js';
        $this->data['tab_content'] = view(theme_admin.'.course.tabs.co-po', $this->data)->render();

        return view(theme_admin.'.course.form', $this->data);
    }

    public function co_po_edit(Request $request, $id, $university_program_id)
    {

        $this->data['row'] = Course::find($id);
        $this->data['id'] = $id;



        if($request->isMethod('post'))
        {

            //dd($request->input());
            $co_po_array = $request->co_po;
            if(isset($co_po_array))
            {
                $insertCount = 0;
                $updateCount = 0;
                foreach($co_po_array as $university_program_id => $cos)
                {
                    

                    foreach ($cos as $co_name => $pos)
                    {
                        $co = DB::table('adm_mst_co as co')->join('adm_mst_courses as mc','mc.mst_courses_id','co.mst_courses_id')
                        ->join('courses as c',function($join) use($id){
                            $join->on('c.mst_courses_id','mc.mst_courses_id')
                            ->where('c.id',$id);
                        })
                        ->where('co.name', $co_name)->where('co.client_id', Auth::User()->client_id)->select('co.*')->first();
                        $co_id = $co->co_id;

                        foreach($pos as $po_name => $points)
                        {
                           $po = DB::table('adm_mst_po')
                           ->join('adm_mst_po_program as pop',function($join) use($university_program_id){
                            $join->on('adm_mst_po.po_id','pop.po_id')
                            ->where('pop.university_program_id',$university_program_id);

                           })
                           ->where('adm_mst_po.name', $po_name)->where('adm_mst_po.client_id', Auth::User()->client_id)->select('adm_mst_po.*','pop.po_program_id')->first();
                           $po_id = $po->po_id;

                           

                           /*$po_program = DB::table('adm_mst_po_program')->where('university_program_id', $university_program_id)->where('client_id', Auth::User()->client_id)
                                        ->where('po_id', $po_id)->first();*/
                                     


                            $po_program_id = $po->po_program_id;

                           $coPo = DB::table('adm_mst_co_po')->where('co_id', $co_id)
                                     ->where('po_program_id', $po_program_id)
                                     ->where('client_id', Auth::User()->client_id)
                                     //->where('po_id', $po_id)
                                     ->first();
                                    if($coPo)
                                    {
                                        //$coPo->points = $points;
                                        //$coPo->save();
                                        DB::table('adm_mst_co_po')
                                          ->where('co_po_id', $coPo->co_po_id)
                                          ->where('client_id', Auth::User()->client_id)
                                          ->update(['points' => $points]);

                                        $updateCount++;
                                    }
                                    else
                                    {
                                        
                                        if(isset($points) && $points!="")
                                        {
                                            DB::table('adm_mst_co_po')->insert([
                                                'co_id' => $co_id,
                                                'po_program_id' => $po_program_id,
                                                //'po_id' => $po_id,
                                                'points' => $points,
                                                'client_id' =>  Auth::User()->client_id,
                                                'created_by' =>  Auth::User()->id
                                            ]);
                                            $insertCount++;
                                        }
                                    }
                        }
                    }
                }
                $message = '';
                // if ($insertCount > 0) {
                //     $message .= "{$insertCount} record(s) inserted. ";
                // }
                // if ($updateCount > 0) {
                //     $message .= "{$updateCount} record(s) updated.";
                // }

                if(($insertCount > 0) || ($updateCount > 0))
                {
                    $message .= "CO-PO";
                }

                //dd($message);
                //session()->flash('success_details', $message);

                Session::flash('success',trans('flash.Updated',['module'=>'CO-PO']));
                Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$message]));
            }
            //return redirect()->route('course.copo',$id);
            
            return redirect()->route('course.copo',$id);
        }

         

        $sql_result = DB::table('courses as c')
        ->join('adm_mst_courses as mc', 'c.mst_courses_id', '=', 'mc.mst_courses_id')
        ->join('adm_mst_university_program_course as upc', function ($join) {
            $join->on('upc.mst_courses_id', '=', 'mc.mst_courses_id')
                ->where('upc.is_active', '=', 'y');
        })
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')


        ->join('adm_mst_po_program as pop', function ($join) {
            $join->on('pop.university_program_id', '=', 'up.university_program_id')
                ->where('pop.is_deleted', '=', 'n');
        })

        ->join('adm_mst_po as po', function ($join) {
            $join->on('po.po_id', '=', 'pop.po_id')
                ->where('po.is_active', '=', 'y');
        })


        ->Join('adm_mst_po_account as poa', function($join){
            $join->on('poa.po_id','po.po_id');
        })



       
      
        ->join('adm_mst_co as co', function ($join){
            $join->on('co.mst_courses_id', '=', 'c.mst_courses_id')
                ->where('co.is_active', '=', 'y');
        })
        ->leftJoin('adm_mst_co_po as co_po', function ($join) {
            $join->on('co_po.co_id', '=', 'co.co_id')
                ->on('co_po.po_program_id', '=', 'pop.po_program_id');
        })
        ->where('pop.university_program_id', $university_program_id)
        ->where('c.client_id', '=', Auth::User()->client_id)

        ->where('po.client_id', '=', Auth::User()->client_id)

        
        ->where('c.id', '=', $id)


        ->select(
            'up.university_program_id',
            'up.academic_struct_id',
            'up.name as program_name',
            'c.id as course_id',
            'mc.mst_courses_id',
            'c.title as course_title',
            'po.name as po_name',
            'co.name as co_name',
            'co.co_id',
            'pop.po_program_id',
            'co_po.points',
            'co.description as co_description',
            'po.description as po_description'
        )
        ->orderBy('po.is_pso', 'asc')
        ->orderBy('po.po_id', 'asc')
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
          $result[$value->university_program_id]['co_description'][]=$value->co_description;
          $result[$value->university_program_id]['po_description'][]=$value->po_description;
        }
        foreach($result as $key=>$value)
        {
          
          $result1[$key]['program'] = array_unique($result[$key]['program']);
          $result1[$key]['po'] = array_unique($result[$key]['po']);
          $result1[$key]['co'] = array_unique($result[$key]['co']);
          $result1[$key]['co_description'] = array_unique($result[$key]['co_description']);
          $result1[$key]['po_description'] = array_unique($result[$key]['po_description']);
          
        }


        $this->data['result1']=$result1;
        //dd($this->data['result1']);
        $this->data['result']=$result;

        $this->data['university_program_id'] = $university_program_id;

        $this->data['title'] = __('adminstaticword.copo'). ' Mapping Program wise';
        $this->data['custom_js'] = 'course_pages.js';
        $this->data['tab_content'] = view(theme_admin.'.course.tabs.co_po_edit', $this->data)->render();

        return view(theme_admin.'.course.form', $this->data);
    }
}