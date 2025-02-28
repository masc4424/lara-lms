<?php
namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Validator;
use Auth;
use DB;
use Carbon\Carbon;
use App\User;
use App\common\Utils;
use DateTime;
use DataTables;


class LessionPlanController extends Controller
{
    public function index(Request $request)
    {
      return view(view_teacher.'.lession_plan.index'); 
          
    }


}