<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Auth;
use DB;
use Image;
use DataTables;
use Session;
use Validator;

use App\AnnouncementModel;
use App\ProgramModel;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\Course;
use App\CommonModel;
use App\SectionModel;
use App\Models\ActivityLog;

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

        ->where('c.id', '=', $id)
        ->select(
            'up.university_program_id',
            'up.academic_struct_id',
            'up.name as program_name',
            'c.id as course_id',
            'mc.mst_courses_id',
            'c.title as course_title',
           // 'pop.po_order as po_name',
           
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

        $this->data['title'] = __('adminstaticword.copo');
        $this->data['custom_js'] = 'course_pages.js';
        $this->data['tab_content'] = view(view_teacher.'.course.tabs.co-po', $this->data)->render();

        return view(view_teacher.'.course.form', $this->data);
    }

    public function co_po_edit(Request $request, $id, $university_program_id)
    {

        $this->data['row'] = Course::find($id);
        $this->data['id'] = $id;



        if($request->isMethod('post'))
        {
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
                        ->where('co.co_order', str_replace('CO', '', $co_name))->where('co.client_id', Auth::User()->client_id)->select('co.*')->first();
                        $co_id = $co->co_id;

                        foreach($pos as $po_name => $points)
                        {
                          if(strpos($po_name, 'po') !== false)
                          {
                              $po = DB::table('adm_mst_po')
                             ->join('adm_mst_po_program as pop',function($join) use($university_program_id){
                              $join->on('adm_mst_po.po_id','pop.po_id')
                              ->where('pop.university_program_id',$university_program_id);

                             })
                             ->where('pop.po_order', str_replace('po', '', $po_name))->where('adm_mst_po.client_id', Auth::User()->client_id)->select('adm_mst_po.*','pop.po_program_id')->first();
                             $po_id = $po->po_id;
                          }
                          else
                          {
                              $po = DB::table('adm_mst_po')
                             ->join('adm_mst_po_program as pop',function($join) use($university_program_id){
                              $join->on('adm_mst_po.po_id','pop.po_id')
                              ->where('pop.university_program_id',$university_program_id);

                             })
                             ->where('pop.po_order', str_replace('pso', '', $po_name))->where('adm_mst_po.client_id', Auth::User()->client_id)->select('adm_mst_po.*','pop.po_program_id')->first();
                             $po_id = $po->po_id;
                          }


                           // $po = DB::table('adm_mst_po')
                           // ->join('adm_mst_po_program as pop',function($join) use($university_program_id){
                           //  $join->on('adm_mst_po.po_id','pop.po_id')
                           //  ->where('pop.university_program_id',$university_program_id);

                           // })
                           // ->where('pop.po_order', str_replace('po', '', $po_name))->where('adm_mst_po.client_id', Auth::User()->client_id)->select('adm_mst_po.*','pop.po_program_id')->first();
                           // $po_id = $po->po_id;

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

                                              $coPoModify = DB::table('adm_mst_co_po_delete_modify')
                                              ->where('co_id', $co_id)
                                              ->where('co_po_id', $coPo->co_po_id)
                                              ->where('po_program_id', $po_program_id)
                                              ->where('client_id', Auth::User()->client_id)
                                              ->first();

                                              if(isset($coPoModify))
                                              {
                                                DB::table('adm_mst_co_po_delete_modify')
                                                  ->where('co_id', $co_id)
                                                  ->where('co_po_id', $coPo->co_po_id)
                                                  ->where('po_program_id', $po_program_id)
                                                  ->where('client_id', Auth::User()->client_id)
                                                  ->update(['points' => $points]);
                                              }
                                              else
                                              {
                                                $insertModifyId = DB::table('adm_mst_co_po_delete_modify')->insertGetId([
                                                  'co_po_id' => $coPo->co_po_id,
                                                  'course_id' => $id,
                                                  'co_id' => $co_id,
                                                  'po_program_id' => $po_program_id,
                                                  'points' => $points,
                                                  'client_id' =>  Auth::User()->client_id,
                                                  'created_by' =>  Auth::User()->id
                                                ]);
                                              }



                                          ActivityLog::create_activity_log('update', 'CO PO', $coPo->co_po_id);
                                        $updateCount++;
                                    }
                                    else
                                    {
                                        
                                        if(isset($points) && $points!="")
                                        {
                                          $insertId = DB::table('adm_mst_co_po')->insertGetId([
                                            'co_id' => $co_id,
                                            'po_program_id' => $po_program_id,
                                            //'po_id' => $po_id,
                                            'points' => $points,
                                            'client_id' =>  Auth::User()->client_id,
                                            'created_by' =>  Auth::User()->id
                                        ]);

                                        if(isset($insertId))
                                        {
                                          $coPoModify = DB::table('adm_mst_co_po_delete_modify')->where('co_id', $co_id)
                                              ->where('po_program_id', $po_program_id)
                                              ->where('client_id', Auth::User()->client_id)
                                              ->where('co_po_id', $insertId)
                                              ->first();
                                          if(!$coPoModify)
                                          {
                                             $insertModifyId = DB::table('adm_mst_co_po_delete_modify')->insertGetId([
                                                  'co_po_id' => $insertId,
                                                  'course_id' => $id,
                                                  'co_id' => $co_id,
                                                  'po_program_id' => $po_program_id,
                                                  'points' => $points,
                                                  'client_id' =>  Auth::User()->client_id,
                                                  'created_by' =>  Auth::User()->id
                                              ]);
                                          }
                                        }


                                        ActivityLog::create_activity_log('create', 'CO PO', $insertId);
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
                
                //session()->flash('success_details', $message);

                Session::flash('success',trans('flash.Updated',['module'=>'CO-PO']));
                Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$message]));
            }
            //return redirect()->route('course.copo',$id);
            
            return redirect()->route('teacher.course.copo',$id);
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
            'pop.po_order as po_name',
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
       // ->orderBy('po.po_id', 'asc')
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

        $this->data['title'] = __('adminstaticword.copo');
        $this->data['custom_js'] = 'course_pages.js';
        $this->data['tab_content'] = view(view_teacher.'.course.tabs.co_po_edit', $this->data)->render();

        return view(view_teacher.'.course.form', $this->data);
    }
    public function active_course_copo_add(Request $request, $id)
    {
        $course = Course::find($id);
        $CO_query = DB::table('adm_mst_co')->selectRaw('COUNT(co_id) as total_co,MAX(co_order) as last_co_index')->where('mst_courses_id',$course->mst_courses_id);
        $this->data['total_co'] = 0;
        $this->data['last_co_index'] = 0;
        if($CO_query->exists())
        {
          $CO_result = $CO_query->first();
          $this->data['total_co'] = $CO_result->total_co;
          $this->data['last_co_index'] = $CO_result->last_co_index;
        }
        if($request->ajax())
        {
          if($request->isMethod('post')) {
            $rule  =  array(
              'description' => 'required'
            );
            $validator = Validator::make($request->all(),$rule);
            if($validator->fails()) {
              return \Response::json(['errors'=>$validator->errors()]);
            } else {
              DB::beginTransaction();
              try {
                $co_input = [
                  'mst_courses_id' => $course->mst_courses_id,
                //  'name'  => 'CO'.($this->data['last_co_index']+1),
                  'co_order' => ($this->data['last_co_index']+1),
                  'description' => $request->description,
                  'client_id' => Auth::User()->client_id,
                  'created_by' => Auth::User()->id
                ];
                $insertId = DB::table('adm_mst_co')->insertGetId($co_input);
                if(!empty($request->co_blooms_taxonomy))
                {
                  $co_blooms_inputs = [];
                  foreach($request->co_blooms_taxonomy as $co_blooms_taxonomy)
                  {
                    $co_blooms_inputs[] = [
                      'co_id' => $insertId,
                      'blooms_taxonomy_level_id' => $co_blooms_taxonomy,
                      'client_id' => Auth::User()->client_id,
                      'created_by' => Auth::User()->id
                    ];
                  }
                  if(count($co_blooms_inputs)>0) {
                    DB::table('adm_mst_co_blooms_taxonomy')->insert($co_blooms_inputs);
                  }
                }
                ActivityLog::create_activity_log('create', 'CO', $insertId);
                DB::commit();
                return \Response::json(['status' => 'true', 'redirect_url' => route('teacher.course.active_course_copo_add',$id), 'success'=> trans('flash.Added',['module'=> 'CO']), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'CO'.($this->data['last_co_index']+1)])]);
              }
              catch(Exception $e) {
                DB::rollback(); 
                return back();
              }
            }
          } else {
            $this->data['blooms_taxonomy_levels'] = DB::table('adm_mst_blooms_taxonomy_level')->where('client_id',Auth::User()->client_id)->get(['blooms_taxonomy_level_id','name']);
            $formHtml = view(view_teacher.'.course.tabs.form_co',$this->data)->render();
            return \Response::json(['html'=>$formHtml, 'action'=>route('teacher.course.active_course_copo_add',$id)]);
          }
        }
        else
        {
          $this->data['row'] = $course;
          $this->data['id'] = $id;
          $this->data['title'] = 'New COs';
          $this->data['route_list'] = route('teacher.course.copo',$id);
          $this->data['course_cos'] = DB::table('adm_mst_co as co')
                                       ->leftJoin('adm_mst_co_blooms_taxonomy as co_blooms','co_blooms.co_id','co.co_id')
                                       ->leftJoin('adm_mst_blooms_taxonomy_level as blooms','blooms.blooms_taxonomy_level_id','co_blooms.blooms_taxonomy_level_id')
                                       ->where('co.client_id',Auth::User()->client_id)
                                       ->where('co.mst_courses_id',$course->mst_courses_id)
                                       ->groupBy('co.co_id')
                                       ->orderBy('co.co_order', 'asc')
                                       ->selectRaw("
                                          co.co_id,
                                          co.name,
                                          co.co_order,
                                          co.description,
                                          GROUP_CONCAT(CONCAT('<span class=\"badge bg-label-info\">', blooms.name, '</span>') SEPARATOR ' ') AS blooms_taxonomy
                                       ")
                                       ->get();
          $this->data['custom_js'] = 'active_course_co_add.js';
          $this->data['tab_content'] = view(view_teacher.'.course.tabs.active_course_copo_add', $this->data)->render();
          return view(view_teacher.'.course.form', $this->data);
        }
    }
    public function active_course_copo_edit(Request $request, $id, $co_id)
    {
      $course = Course::find($id);
      if($request->ajax())
      {
        if($request->isMethod('post')) {
          $rule  =  array(
            'description' => 'required'
          );
          $validator = Validator::make($request->all(),$rule);
          if($validator->fails()) {
            return \Response::json(['errors'=>$validator->errors()]);
          } else {
            DB::beginTransaction();
            try {
              $co_input = [
                'description' => $request->description,
                'client_id' => Auth::User()->client_id,
                'updated_by' => Auth::User()->id
              ];
              DB::table('adm_mst_co')->where('mst_courses_id',$course->mst_courses_id)->where('co_id',$co_id)->update($co_input);
              $co_blooms_taxonomy = $request->input('co_blooms_taxonomy', []); // Get selected checkboxes

              // Step 1: Insert or update selected degrees
              $upsertData = [];
              foreach ($co_blooms_taxonomy as $co_blooms_taxonom) {
                $upsertData[] = [
                  'co_id' => $co_id,
                  'blooms_taxonomy_level_id' => $co_blooms_taxonom,
                  'client_id' => Auth::User()->client_id,
                  'created_by' => Auth::User()->id,
                  'updated_by' => Auth::User()->id
                ];
              }
              // Use upsert to insert or update records
              DB::table('adm_mst_co_blooms_taxonomy')->upsert($upsertData, ['client_id', 'co_id', 'blooms_taxonomy_level_id'],['updated_by']);

              // Step 2: Delete degrees that were unchecked
              DB::table('adm_mst_co_blooms_taxonomy')->where('client_id', Auth::User()->client_id)->where('co_id', $co_id)->whereNotIn('blooms_taxonomy_level_id', $co_blooms_taxonomy)->delete();
              
              ActivityLog::create_activity_log('update', 'CO', $co_id);
              DB::commit();
              return \Response::json(['status' => 'true', 'redirect_url' => route('teacher.course.active_course_copo_add',$id), 'success'=> trans('flash.Updated',['module'=> 'CO']), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=> $request->name])]);
            }
            catch(Exception $e) {
              DB::rollback(); 
              return back();
            }
          }
        } else {
          $this->data['course_co'] = DB::table('adm_mst_co as co')
                                       ->leftJoin('adm_mst_co_blooms_taxonomy as co_blooms','co_blooms.co_id','co.co_id')
                                       ->where('co.client_id',Auth::User()->client_id)
                                       ->where('co.co_id',$co_id)
                                       ->groupBy('co.co_id')
                                       ->selectRaw("
                                          co.co_id,
                                          co.name,
                                          co.co_order,
                                          co.description,
                                          GROUP_CONCAT(co_blooms.blooms_taxonomy_level_id SEPARATOR ',') AS blooms_taxonomy
                                       ")
                                       ->first();
          //dd($this->data['course_co']);
          $this->data['blooms_taxonomy_levels'] = DB::table('adm_mst_blooms_taxonomy_level')->where('client_id',Auth::User()->client_id)->get(['blooms_taxonomy_level_id','name']);
          $formHtml = view(view_teacher.'.course.tabs.form_co',$this->data)->render();
          return \Response::json(['html'=>$formHtml, 'action'=>route('teacher.course.active_course_copo_edit',[$id,$co_id])]);
        }
      }
    }
    // public function getCoOnLoad(Request $request)
    // {   
    //     $course_id = $request->id;
    //     $this->data['getCo'] = DB::table('adm_mst_co As co')
    //                             ->join('courses as c', 'co.mst_courses_id', '=', 'c.mst_courses_id')
    //                             ->where('c.id',$course_id)->get();
    //     $this->data['course_id'] = $course_id;

    //     $this->data['blooms_taxonomy_levels'] = DB::table('adm_mst_blooms_taxonomy_level')->where('client_id',Auth::User()->client_id)->get(['blooms_taxonomy_level_id','name']);

    //     $formHtml = view(view_teacher.'.course.tabs.get_co',$this->data)->render();
    //     return \Response::json(['html'=>$formHtml, 'action'=>'']);
    // }
    // public function getCoRow(Request $request)
    // {
    //      $i = $request->input('i');
    //         $new_qua = '';
        

    //                 $new_qua .= '<div class="card mt-2">
    //                               <div class="card-body">
    //                                   <div class="col-md-12">
    //                                       <div class="d-flex align-items-md-start align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                                            

    //                                         <div class="wrapper-counter-status">
    //                                         <span class="badge bg-label-info counter-de">CO'.$i.'</span>
                                                      
    //                                         </div>


    //                                         <div class="create-button" id="add_button_master_setup_degree_type">
    //                                             <a type="button" name="btn_rem" href="javascript:void(0)" class="btn btn-close btn_rem_del waves-effect waves-light"><i class="ti ti-x ti-xs"></i></a>
    //                                         </div>
    //                                       </div>
    //                                   </div>
    //                                   <div class="col-md-12">
    //                                     <div class="form-group mb-3">
    //                                       <label class="form-label" for="detail">Description <span class="text-danger">*</span></label>
    //                                       <textarea rows="2" class="form-control required" id="description" placeholder="Start writing here..." name="description[]" required></textarea>
    //                                     </div>
    //                                   </div>
    //                               </div>
    //                             </div>';

    //         //echo $new_qua;
    //         return \Response::json(['html'=>$new_qua]);
    // }
    public function delete_co(Request $request, $id, $course_id)
    {
      if($request->ajax()) {
        DB::beginTransaction();
        try {
          $data = DB::table('adm_mst_co as c')->where('c.co_id',$request->id)->first();
          $old_data = $data;
          DB::table('adm_mst_co_blooms_taxonomy')->where('co_id', $request->id)->delete();
          DB::table('adm_mst_co')->where('co_id', $request->id)->delete();
          $deleteId = $old_data->co_id;
          ActivityLog::create_activity_log('delete', 'CO', $deleteId);
          DB::commit();
          DB::beginTransaction();
          $result = DB::table('adm_mst_co as co')          
          ->join('courses as c','c.mst_courses_id','co.mst_courses_id')
          ->where('c.id',$course_id)
          ->select('co.co_order','co.co_id','co.mst_courses_id')
          ->orderBy('co.co_id','asc')
          ->get();

          if(isset($result) && (count($result)>0))
          {
            foreach($result as $ind => $co_val)
            {
                if(isset($co_val->co_id))
                {
                    $newind = $ind + 1;
                    $re = DB::table('adm_mst_co as co')
                      ->where('co.co_id', $co_val->co_id)
                      ->where('co.client_id', Auth::User()->client_id)
                      ->where('co.mst_courses_id', $co_val->mst_courses_id)
                      ->update(['name' => 'CO'.$newind, 'co_order' => $newind]);
                }
            }
          }
          DB::commit();

          return \Response::json(['status' => 'true', 'redirect_url' => route('teacher.course.active_course_copo_add',$course_id), 'success'=> trans('flash.Deleted',['module'=>'CO']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>'COs'])]);
              }   
              catch(Exception $e) {   
                      DB::rollback(); 
                      return back();
              }
      }
    }


}