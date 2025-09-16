<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
Use Auth;
use Redirect;
use DB;
use Validator;
use Session;
use DataTables;
use App\HolyDayCalendar;



class HolidayContoller extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {

      

      if ($request->ajax()) {
        $pages = HolyDayCalendar::from('adm_tran_holy_day_calendar as ca')
        ->join('adm_mst_holy_day_type as u','u.holy_type_id','ca.holy_type_id')
        ->select('ca.*','u.name as type')
        ->where('ca.client_id', Auth::User()->client_id)->where('ca.is_active', 'y');

        if(isset($request->holiday_name) && !empty($request->holiday_name)) {
          $pages->where('ca.name', 'like', '%'.$request->holiday_name.'%');
        }
                     
        if($request->input('search.value')){
          $pages = $pages->get();
        }

      //dd($pages);
      return DataTables::of($pages)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '';
               
                return $btn;
            })
            ->addColumn('start_day', function($row){
                    $schedule = date('d-m-Y', strtotime($row->start_day));                    

                    return $schedule;
                })
            ->addColumn('end_day', function($row){
                    $schedule = date('d-m-Y', strtotime($row->end_day));                    

                    return $schedule;
                })
            ->rawColumns(['action','start_day','end_day'])
            ->make(true);
      } 
      else {
       
        $this->data['title'] = __('adminstaticword.Holidays');


        return view(view_student.'.holiday.index', $this->data);
      }
    }

}