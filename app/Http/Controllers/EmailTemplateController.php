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
use App\EmailTemplateDetails;
use App\EmailTemplateHeader;


class EmailTemplateController extends Controller
{  
  public function index(Request $request)
  {
    $this->data = [];

    $this->data['email_template'] = EmailTemplateHeader::where('is_active','y')->get();

    return view(theme_admin.'.email_template.index', $this->data);
  }
  public function edit_form(Request $request)
  {
  		$this->data = [];

  		$this->data['email_data'] = EmailTemplateDetails::where('client_id',Auth::User()->client_id)->where('code',$request->input('email_template_code'))->first();


        $formHtml = view(theme_admin.'.email_template.email_form', $this->data)->render();
        return \Response::json(['html'=>$formHtml]);
  }
  public function update(Request $request)
  {
  	if($request->isMethod('post')) {
  		$rule  =  array(
          'template_id' => 'required',
          'subject' => 'required',
          'body' => 'required'
        );
        $validator = Validator::make($request->all(),$rule);
        if($validator->fails()) {
          return \Response::json(['errors'=>$validator->errors()]);
        } else {
        	DB::beginTransaction();
        	try {
        		
        		$datacount = EmailTemplateDetails::where('client_id',Auth::User()->client_id)->where('code',$request->input('template_id'))->first();

        		if($datacount) {
				    	$datacount->subject = $request->input('subject');
					    $datacount->body = $request->input('body');
					    $datacount->is_active = $request->input('is_active', 'y');
					    $datacount->updated_by = Auth::user()->id;
					    $datacount->updated_at = now();

					    $datacount->update();

					    DB::commit();


						return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Email').' '.__('adminstaticword.Template')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$request->input('subject')])]);
				} else {
				    $template = new EmailTemplateDetails();
					//$template->email_template_header_id = $request->input('email_template_header_id');
					$template->code = $request->input('template_id');
					$template->client_id = Auth::user()->client_id;
					$template->subject = $request->input('subject');
					$template->body = $request->input('body');
					$template->is_active = 'y';
					$template->created_by = Auth::user()->id;
					$template->updated_by = Auth::user()->id;
					$template->save();

					DB::commit();
            		return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Email').' '.__('adminstaticword.Template')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->input('subject')])]);
				}
        	}
			catch(Exception $e) {
				DB::rollback(); 
				return back();
			}
        }
  	}
  }  
}