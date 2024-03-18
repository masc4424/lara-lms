<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use DataTables;
use App\Setting;

use App\EmailSmsEvents;

use App\common\Utils;


class EmailManagementController extends Controller
{
	public function __construct()
	{
	}
	public function index(Request $request)
  	{
  		if ($request->ajax())
  		{
  			try 
		    {
		        sleep(1);
		  			$email_result = EmailSmsEvents::all();
		  			echo "<pre>";
		  			print_r($this->data['email']);
		  			echo "</pre>";
		  			dd();
		  			return DataTables::of($email_result)
                			->addIndexColumn()
                			->addColumn('action', function($row) use ($slug) {

	                    		$btn = '<div class="d-inline-block">
	                              <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
	                              <div class="dropdown-menu dropdown-menu-end m-0">
	                                
	                                                              
	                              </div>
	                            </div>';
                            
			                    return $btn;
			                })
			                ->rawColumns(['action'])
			                ->make(true); 
  			}
		    catch(Exception $e)
		    {
		      return null;
		    }
  		}
  		else
  		{
        	$this->data['title'] = __('adminstaticword.Email'). '' . __('adminstaticword.Management');
        	return view(view_admin.'.email_management.index', $this->data);
    	}
  	}
}