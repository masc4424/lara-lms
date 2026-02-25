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
use App\ProgramModel;

use App\EmailSmsEvents;

use App\common\Utils;


class EmailManagementController extends Controller
{
	public function __construct()
	{
	}
	public function list_automated_notification(Request $request)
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
        	return view(view_admin.'.email_management.list_automated_notification', $this->data);
    	}
  	}

  	public function add_automated_notification(Request $request)
  	{
  		$this->data['title'] = __('adminstaticword.New'). ' ' . __('adminstaticword.Email'). ' ' . __('adminstaticword.Notification');
        return view(view_admin.'.email_management.add_automated_notification', $this->data);
  	}
  	public function add_sms_notification(Request $request)
  	{
  		$this->data['title'] = __('adminstaticword.New'). ' ' . __('adminstaticword.Sms'). ' ' . __('adminstaticword.Notification');
        return view(view_admin.'.email_management.add_sms_notification', $this->data);
  	}
  	public function add_push_notification(Request $request)
  	{
  		$this->data['title'] = __('adminstaticword.New'). ' ' . __('adminstaticword.Push'). ' ' . __('adminstaticword.Notification');
        return view(view_admin.'.email_management.add_push_notification', $this->data);
  	}

  	public function list_manual_notification(Request $request)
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
        	$this->data['title'] = __('adminstaticword.Manual'). '' . __('adminstaticword.Notifications');
        	return view(view_admin.'.email_management.list_manual_notification', $this->data);
    	}
  	}
  	public function add_email_manual_notification(Request $request)
  	{
  		$this->data['title'] = __('adminstaticword.New'). ' ' . __('adminstaticword.Email');
        return view(view_admin.'.email_management.add_email_manual_notification', $this->data);
  	}

  	public function specific_users(Request $request)
  	{
  		$this->data['program_list'] = ProgramModel::getClientProgram();
  		$this->data['type'] = $request->filter_users_by_type;
  		$this->data['title'] = __('adminstaticword.New'). ' ' . __('adminstaticword.Email');
        return view(view_admin.'.email_management.user_specific_template', $this->data);
  	}

  	public function add_sms_manual_notification(Request $request)
  	{
  		$this->data['title'] = __('adminstaticword.New'). ' ' . __('adminstaticword.Sms');
        return view(view_admin.'.email_management.add_sms_manual_notification', $this->data);
  	}

  	public function add_announcement_manual_notification(Request $request)
  	{
  		$this->data['title'] = __('adminstaticword.New'). ' ' . __('adminstaticword.Announcement');
        return view(view_admin.'.email_management.add_announcement_manual_notification', $this->data);
  	}
  	public function specific_users_filter_dd(Request $request)
  	{
  		$this->data['type'] = $request->filter_users_by_type;
  		$this->data['title'] = __('adminstaticword.New'). ' ' . __('adminstaticword.Email');
        return view(view_admin.'.email_management.specific_users_filter_dd', $this->data);
  	}
}