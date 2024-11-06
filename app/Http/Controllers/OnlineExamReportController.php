<?php

namespace App\Http\Controllers;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use DataTables;
use App\Setting;

use App\common\Utils;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ChancellorExport;
use App\User;
use Carbon\Carbon;
use App\CommonModel;
use App\RapaScheduleModel;

class OnlineExamReportController extends Controller
{
  public function exam_report_index(Request $request, $examination_id = null)
  {
    return view(view_admin.'.testGuard.exam_series.report.index');
  }

  public function student_exam_report(Request $request)
  {
    return view(view_admin.'.testGuard.exam_series.report.exam');
  }

  public function student_exam_report_files(Request $request)
  {
    return view(view_admin.'.testGuard.exam_series.report.file');
  }
}