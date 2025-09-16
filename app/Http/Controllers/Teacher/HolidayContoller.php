<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;



use Auth;
use DB;
use Image;
use DataTables;

use Illuminate\Http\Request;

use App\Course;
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

      if(!permissionCheck(['holiday_list','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }

      if ($request->ajax()) {
        $pages = HolyDayCalendar::from('adm_tran_holy_day_calendar as ca')
        ->join('adm_mst_holy_day_type as u','u.holy_type_id','ca.holy_type_id')
        ->select('ca.*','u.name as type')

        ->where('ca.client_id', Auth::User()->client_id)
        ->where('ca.is_active', 'y');
        
        if ($request->sort_by) {
          if ($request->sort_by == 'date_asc') {
            $pages = $pages->orderBy('ca.start_day', 'asc');
          } else {
            $pages = $pages->orderBy('ca.start_day', 'desc');
          }
        }

         if(isset($request->holiday_name) && !empty($request->holiday_name)) {
          $pages->where('ca.name', 'like', $request->holiday_name.'%');
        }
                     
        if ($request->input('search.value')) {
          $pages = $pages->get();
        }

      //dd($pages);
      return DataTables::of($pages)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '';
               
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
      } 
      else {
       
        $this->data['title'] = __('adminstaticword.Holidays');


        return view(view_teacher.'.holiday.index', $this->data);
      }
    }

}