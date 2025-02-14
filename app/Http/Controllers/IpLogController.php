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
use Illuminate\Support\Facades\Http;

class IpLogController extends Controller
{
  public function index(Request $request)
  {
      if ($request->ajax()) {
          try {
              $iplog = ActivityLog::join('users', 'activity_log.created_by', '=', 'users.id')
                  ->select('activity_log.*', 'users.full_name')
                  ->get();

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
          return view(theme_admin . '.ip_logs.index');
      }
  }

}
