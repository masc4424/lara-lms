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
use App\CoModel;
use App\PoModel;
use App\Models\CoPo;
use App\Models\ActivityLog;
use Carbon\Carbon;


class CourseCoPoController extends Controller
{
    public function index(Request $request, $id)
    {



        $this->data['row'] = Course::find($id);
        $this->data['id'] = $id;
        $this->data['row']->title = $this->data['row']->title . ' (' . $this->data['row']->course_code . ')';


        $sql_result = Course::from('courses as c')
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
            DB::raw("CONCAT(up.name, ' (', up.code, ')') AS program_name"),
            'c.id as course_id',
            'mc.mst_courses_id',
            'c.title as course_title',
       //     'co.name as co_name',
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
                        $co = CoModel::from('adm_mst_co as co')->join('adm_mst_courses as mc','mc.mst_courses_id','co.mst_courses_id')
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
                              $po = PoModel::from('adm_mst_po')
                             ->join('adm_mst_po_program as pop',function($join) use($university_program_id){
                              $join->on('adm_mst_po.po_id','pop.po_id')
                              ->where('pop.university_program_id',$university_program_id);

                             })
                             ->where('pop.po_order', str_replace('po', '', $po_name))->where('adm_mst_po.client_id', Auth::User()->client_id)->select('adm_mst_po.*','pop.po_program_id')->first();
                             $po_id = $po->po_id;
                          }
                          else
                          {
                              $po = PoModel::from('adm_mst_po')
                             ->join('adm_mst_po_program as pop',function($join) use($university_program_id){
                              $join->on('adm_mst_po.po_id','pop.po_id')
                              ->where('pop.university_program_id',$university_program_id);

                             })
                             ->where('pop.po_order', str_replace('pso', '', $po_name))->where('adm_mst_po.client_id', Auth::User()->client_id)->select('adm_mst_po.*','pop.po_program_id')->first();
                             $po_id = $po->po_id;
                          }


                         // dd($po_name);
                           

                           

                           /*$po_program = DB::table('adm_mst_po_program')->where('university_program_id', $university_program_id)->where('client_id', Auth::User()->client_id)
                                        ->where('po_id', $po_id)->first();*/
                                     


                            $po_program_id = $po->po_program_id;

                           $coPo = CoPo::where('co_id', $co_id)
                                     ->where('po_program_id', $po_program_id)
                                     ->where('client_id', Auth::User()->client_id)
                                     //->where('po_id', $po_id)
                                     ->first();
                                    if($coPo)
                                    {
                                        //$coPo->points = $points;
                                        //$coPo->save();
                                        CoPo::where('co_po_id', $coPo->co_po_id)
                                          ->where('client_id', Auth::User()->client_id)
                                          ->update(['points' => $points]);

                                          ActivityLog::create_activity_log('update', 'CO PO', $coPo->co_po_id);

                                        $updateCount++;
                                    }
                                    else
                                    {
                                        
                                        if(isset($points) && $points!="")
                                        {
                                          $insertId = CoPo::insertGetId([
                                              'co_id' => $co_id,
                                              'po_program_id' => $po_program_id,
                                              //'po_id' => $po_id,
                                              'points' => $points,
                                              'client_id' =>  Auth::User()->client_id,
                                              'created_by' =>  Auth::User()->id
                                          ]);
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

                //dd($message);
                //session()->flash('success_details', $message);

                Session::flash('success',trans('flash.Updated',['module'=>'CO-PO']));
                Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$message]));
            }
            //return redirect()->route('course.copo',$id);
            
            return redirect()->route('course.copo',$id);
        }

         

        $sql_result = Course::from('courses as c')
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
            DB::raw("CONCAT(up.name, ' (', up.code, ')') AS program_name"),
            'c.id as course_id',
            'mc.mst_courses_id',
            'c.title as course_title',
            
          //  'co.name as co_name',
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

    public function active_course_copo_add(Request $request, $id)
    {
        $this->data['row'] = Course::find($id);
        $this->data['id'] = $id;

        if($request->ajax())
        {
          $rule = array(
            'description' => 'required'
          );
          $validator = validator::make($request->all(),$rule);
          if($validator->fails())
          {
            Return \Response::json(['errors'=>$validator->errors()]);
          }
          else
          {
            DB::beginTransaction();
            try{

                $course = Course::find($id);

              $co_id = $request->input('co_id');
              $description = $request->input('description');
              $sequence_number_match = 0;
              foreach($description as $index => $description_val)
              {
                $sequence_number_match +=1;

                if(isset($co_id[$index]) && (CoModel::where('co_id',$co_id[$index])->where('client_id',Auth::User()->client_id)->where('mst_courses_id',$course->mst_courses_id)->count() > 0))
                {
                    $updateData = [
                    'co_order' => $sequence_number_match,
                    'description' => $request->description[$index],
                    'created_by' => Auth::User()->id,
                  ];
                  CoModel::where('co_id',$co_id[$index])->where('client_id',Auth::User()->client_id)->where('mst_courses_id',$course->mst_courses_id)->update($updateData); 
                  ActivityLog::create_activity_log('update', 'CO', $co_id[$index]);

                }
                else
                {

                    $results = CoModel::from('adm_mst_co AS amco')       
                                ->where('amco.client_id', '=' , Auth::User()->client_id)
                                ->where('amco.mst_courses_id', '=' , $course->mst_courses_id)
                                ->orderBy('amco.co_order','desc')->limit(1)->first();


                            if((isset($results->co_order)) && ($results->co_order > 0))
                            {
                            $ore = $results->co_order;
                            }
                            else
                            {
                            $ore = 0;
                            }
                            $po_new_order = ($ore + 1);
                            $new_name = 'CO' . $po_new_order;

                            $forAddData = [
                            'mst_courses_id' => $course->mst_courses_id,
                            'co_order' => $po_new_order,
                            'description' => $request->description[$index],
                            'client_id' => Auth::User()->client_id,
                            'created_by' => Auth::User()->id,
                            'name' => $new_name,
                            ];
                                if(!empty($forAddData))
                                {              
                                    $isPoInsert = CoModel::insertGetId($forAddData);   
                                    ActivityLog::create_activity_log('create', 'CO', $isPoInsert);
                                }
                }
              }

              DB::commit();
               

              if($sequence_number_match > 0)
              {
                  return response()->json([
                    'success' => 'CO', 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>"CO"]), 'sourse_from_url'=>route("course.copo",$id)
                  ]);
              }
            }
            catch(Exception $e){
              DB::rollback();
              return back();
            }
          }
        }
        else
        {

            $this->data['title'] = 'New COs';
            $this->data['route_list'] = route('course.copo',$id);
            $this->data['custom_js'] = 'active_course_co_add.js';
            $this->data['tab_content'] = view(theme_admin.'.course.tabs.active_course_copo_add', $this->data)->render();

            return view(theme_admin.'.course.form', $this->data);
        }
    }

    public function getCoOnLoad(Request $request)
    {
        $course_id = $request->course_id;
        $this->data['getCo'] = CoModel::from('adm_mst_co As co')
                                ->join('courses as c', 'co.mst_courses_id', '=', 'c.mst_courses_id')
                                ->where('c.id',$course_id)->get();
        $formHtml = view(theme_admin.'.course.tabs.get_co',$this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>'']);
    }
    public function getCoRow(Request $request)
    {
         $i = $request->input('i');
            $new_qua = '';
        

                    $new_qua .= '<div class="card mt-2">
                                  <div class="card-body">
                                      <div class="col-md-12">
                                          <div class="d-flex align-items-md-start align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                                            

                                            <div class="wrapper-counter-status">
                                            <span class="badge bg-label-info counter-de">'.$i.'</span>
                                                      
                                            </div>


                                            <div class="create-button" id="add_button_master_setup_degree_type">
                                                <a type="button" name="btn_rem" href="javascript:void(0)" class="btn btn-close btn_rem_del waves-effect waves-light"><i class="ti ti-x ti-xs"></i></a>
                                            </div>
                                          </div>
                                      </div>
                                      <div class="col-md-12">
                                        <div class="form-group mb-3">
                                          <label class="form-label" for="detail">Description <span class="text-danger">*</span></label>
                                          <textarea rows="2" class="form-control " id="description" placeholder="Start writing here..." name="description[]" required></textarea>
                                        </div>
                                      </div>
                                  </div>
                                </div>';

            //echo $new_qua;
            return \Response::json(['html'=>$new_qua]);
    }
    public function delete_co(Request $request, $id)
    {
      if($request->ajax()) {
        DB::beginTransaction();
              try {
          $header_code = $request->header_code;
          
          $data = CoModel::from('adm_mst_co as c')->where('c.co_id',$request->id)->first();
          $old_data = $data;
          CoModel::where('co_id', $request->id)->delete();
          $deleteId = $old_data->co_id;
          ActivityLog::create_activity_log('delete', 'CO', $deleteId);

          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>'CO']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>'CO'])]);
              }   
              catch(Exception $e) {   
                      DB::rollback(); 
                      return back();
              }
      }
    } 
}