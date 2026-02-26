<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use App\Terms;
use App\AcademicStructModel;

use DataTables;
use DB;
use Auth;
use Validator;
use App\common\Utils;

use App\SectionModel;
use App\SemesterTypeModel;
use Session;
use App\UniversityProgramModel;
use App\ProgramModel;
use App\CommonModel;
use App\Models\ActivityLog;
use App\Models\TermCalendar;
use App\Models\TermCalenderProgram;
use App\Models\CategoryCalenderActivity;

class InstituteLeadController extends Controller
{
	public function index(Request $request)
{
    

    if($request->ajax()) {
        try {
            $institutes = \DB::table('adm_mst_institute_registration_details')
                ->select([
                    'institute_name',
                    'spoc_name',
                    'spoc_email',
                    'spoc_mobile'
                ])
                ->orderBy('created_at', 'desc');

            return DataTables::of($institutes)
                ->addIndexColumn()
                ->make(true);

        } catch(Exception $e) {
            return response()->json(['status'=>'error','message'=>$e->getMessage()]);
        }
    }

     return view(theme_admin.'.institute_lead.index');
}









}
