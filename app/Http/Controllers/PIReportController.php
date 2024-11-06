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

class PIReportController extends Controller
{
  public function exam_report_index(Request $request, $examination_id = null)
  {
    $rapa_sc_id = RapaScheduleModel::all();
    $this->data['rapa_sc_id'] = $rapa_sc_id;

    return view(view_admin.'.testGuard.personal_interviews.report.index', $this->data);
  }

  public function student_exam_report(Request $request)
  {
    return view(view_admin.'.testGuard.personal_interviews.report.exam');
  }

  public function student_exam_report_files(Request $request)
  {
    return view(view_admin.'.testGuard.personal_interviews.report.file');
  }
}