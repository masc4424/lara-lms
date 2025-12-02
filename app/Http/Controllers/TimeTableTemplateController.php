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
use App\Models\ActivityLog;


class TimeTableTemplateController extends Controller
{
  
    	public function index(Request $request)
	{

    
      return view(theme_admin.'.time_table_template.index');
    
		
	}
    public function create(Request $request)
	{

    
      return view(theme_admin.'.time_table_template.create');
    
		
	}
                                    


}

