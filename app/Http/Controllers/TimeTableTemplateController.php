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
		if ($request->ajax()) {

			$staticData = [
				[
					'name' => 'Morning Routine',
					'working_days' => 5,
					'slots' => 4,
					'status' => 'Active',
					'id' => 1
				],
				[
					'name' => 'Evening Routine',
					'working_days' => 6,
					'slots' => 5,
					'status' => 'Inactive',
					'id' => 2
				],
				[
					'name' => 'Weekend Routine',
					'working_days' => 2,
					'slots' => 3,
					'status' => 'Active',
					'id' => 3
				]
			];

			return DataTables::of($staticData)
				->editColumn('status', function ($row) {
					if ($row['status'] == 'Active') {
						return '<span class="badge bg-label-success">Active</span>';
					} else {
						return '<span class="badge bg-label-danger">Inactive</span>';
					}
				})
				->addColumn('action', function ($row) {
					return '
					<div class="d-flex align-items-center justify-content-center">
						
						<div class="dropdown">
							<button type="button" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
								<i class="ti ti-dots-vertical text-primary"></i>
							</button>
							<div class="dropdown-menu dropdown-menu-end">
								<a class="dropdown-item" href="#">
									
									<span>Delete</span>
								</a>
								<a class="dropdown-item" href="#">
									
									<span>Active</span>
								</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item text-danger delete-record" href="javascript:void(0);" >
									
									<span>Deactive</span>
								</a>
							</div>
						</div>
						<a href="#" class="btn btn-sm" data-bs-toggle="tooltip" title="Edit">
							<i class="ti ti-pencil text-primary"></i>
						</a>
					</div>
					';
				})
				->rawColumns(['status', 'action'])
				->make(true);
		}

		return view(theme_admin.'.time_table_template.index');
	}
    public function create(Request $request)
	{

      $this->data['weekdays'] = ['mon','tue','wed','thu','fri','sat','sun'];

      return view(theme_admin.'.time_table_template.create',$this->data);
    
		
	}
        
	 public function slotCreate()
	{
		return response()->view(theme_admin.'.time_table_template.slot_create');
	}

	


}

