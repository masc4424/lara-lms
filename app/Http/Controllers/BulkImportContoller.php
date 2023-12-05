<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use DB;
use Auth;
use Session;
use Validator;
use DataTables;
use App\RoleModel;

class BulkImportContoller extends Controller
{
  public function index(Request $request) {
    return view(view_admin.'.bulk_import.index');
  }

  public function blukImportForm(Request $request, $slug) {
    if($slug == 'staff') {
      $this->data['required_role'] = true;
      $this->data['roles'] = RoleModel::getClientRole(Auth::User()->client_id);
			$formHtml = view(view_admin.'.bulk_import.import-form', $this->data)->render();
			return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff')]);
    }
  }


  public function blukImporStaff(Request $request) {
    dd($request->all());
  }

}