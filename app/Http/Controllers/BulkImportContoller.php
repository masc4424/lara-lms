<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use DB;
use Auth;
use Session;
use Validator;
use DataTables;

class BulkImportContoller extends Controller
{
  public function index(Request $request) {
    return view(view_admin.'.bulk_import.index');
  }
}