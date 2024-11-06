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
  
  
class PIStudentController extends Controller
{
  public function student(Request $request, $ra_scdtls_id = null)
  {
    $this->data['sessions'] = User::all();

    return view(view_admin. '.testGuard.personal_interviews.student_bkp', $this->data);
  }
}
  