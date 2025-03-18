<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;

use Auth;
use Session;
use DB;
use DataTables;

use App\Models\ActivityLog;
use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class IpLogController extends Controller
{
  public function index(Request $request)
  {
      if ($request->ajax()) {
          try {
              $iplog = ActivityLog::join('users', 'activity_log.created_by', '=', 'users.id')
                ->where('users.client_id', Auth::User()->client_id);
                    if($request->category)
                    {
                    $iplog =$iplog->where('activity_log.category',$request->category);
                    }
                    if($request->user_id)
                    {
                    $iplog =$iplog->where('activity_log.created_by',$request->user_id);
                    }
                    if ($request->created_at) {
                        $Cdate = Carbon::parse($request->created_at)->toDateString();
                        $iplog = $iplog->whereRaw('DATE(activity_log.created_at) = ?', [$Cdate]);
                    }
                    if ($request->updated_at) {
                        $Udate = Carbon::parse($request->updated_at)->toDateString();
                        $iplog = $iplog->whereRaw('DATE(activity_log.updated_at) = ?', [$Udate]);
                    }

                    $iplog = $iplog->select('activity_log.*', 'users.full_name')->get();


              return DataTables::of($iplog)
                  ->addIndexColumn()
                  ->addColumn('user_name', function ($row) {
                      return $row->full_name; // Corrected to fetch the full name
                  })
                  ->addColumn('date_time', function($row){
                    
                    $btn = ($row->created_at) ? '<div>' . date("d-M", strtotime($row->created_at)) . ' ' . date("h:i A", strtotime($row->created_at)) . '</div>' : '';
                    return $btn;
                  })
                  ->rawColumns(['user_name','date_time'])
                  ->make(true);
          } catch (Exception $e) {
              return response()->json(['error' => $e->getMessage()], 500);
          }
      } else {
        $this->data['categories'] = ActivityLog::join('users', 'activity_log.created_by', '=', 'users.id')
                    ->where('users.client_id', Auth::user()->client_id)
                    ->select('activity_log.category')
                    ->groupBy('activity_log.category')
                    ->get();
        $this->data['users'] = ActivityLog::join('users', 'activity_log.created_by', '=', 'users.id')
                    ->where('users.client_id', Auth::user()->client_id)
                    ->select('users.id', 'users.full_name')
                    ->groupBy('users.id')
                    ->get(); 
          return view(theme_admin . '.ip_logs.index', $this->data);
      }
  }

}
