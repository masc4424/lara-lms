<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;

use Auth;
use Session;
use DB;
use DataTables;

use App\ProgramModel;
use App\Course;
use App\ProgramCourseModel;
use App\Terms;
use App\MstCourse;
use App\courseStudentTempModel;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\DegreeTypeModel;
use App\SpecializationModel;
use App\Models\ExamScheduleModel;

use App\CourseTemplateHeaderModel;
use App\CourseTemplateModel;

use App\User;

use App\State;
use App\City;
use App\Country;

use App\Models\VenueModel;
use App\CameraModel;
use App\RfidModel;
use App\Models\ActivityLog;
use App\VenueTypeModel;
class VenueController extends Controller
{
  public function index(Request $request)
  {
    if ($request->ajax()) {
      try
      {
        sleep(1);
          $venue = VenueModel::leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','adm_tran_venue.account_struct_id')
          ->leftJoin('adm_mst_venue_type as vt', 'vt.venue_type_id','adm_tran_venue.venue_type_id')
          ->where('adm_tran_venue.client_id','=',Auth::User()->client_id)
          ->select(['adm_tran_venue.*','as.name as academic_struct','vt.name as venue_type_name'])
          ->orderBy('adm_tran_venue.venue_id', 'desc');
          
          if(permissionCheck(['venue_update','All Permission'])) {
            $venue_update = true;
          } else{
            $venue_update = false;
          }

          if(permissionCheck(['venue_delete','All Permission'])) {
            $venue_delete = true;
          } else{
            $venue_delete = false;
          }

          return DataTables::of($venue)
          ->addIndexColumn()
          ->addColumn('center', function($row){
                $name = ''.$row->academic_struct.'';
                return $name;
              })
          ->addColumn('default_status', function($row){
              if ($row->is_default_venue === 'y') {
                  return '<span class="badge bg-label-success">Yes</span>';
              } else {
                  return '<span class="badge bg-label-secondary">No</span>';
              }
          })
          ->rawColumns(['default_status'])
          ->addColumn('action', function($row) use($venue_update, $venue_delete){
            $btn = '';
            if($venue_update || $venue_update) {
            $btn = '<div class="d-inline-block dropstart position-static">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                      <div class="dropdown-menu dropdown-menu-end m-0">';
                      if($venue_update) {
                        $btn .= '<a href="'.route('venue.edit_venue',$row['venue_id']).'" class="dropdown-item change-status" data-action=>'."Edit Venue".'</a>
                        <div class="dropdown-divider"></div>';
                        
                        // Default venue actions
                        if($row->is_default_venue == 'y') {
                          $btn .= '<a class="dropdown-item change-default-status" href="javascript:void(0);" data-id="'.$row->venue_id.'" data-status="n" data-action="remove">
                                    </i>Remove Default
                                  </a>';
                        } else {
                          $btn .= '<a class="dropdown-item change-default-status" href="javascript:void(0);" data-id="'.$row->venue_id.'" data-status="y" data-action="set">
                                    </i>Set as Default
                                  </a>';
                        }
                        $btn .= '<div class="dropdown-divider"></div>';

                        $btn .= '<a href="javascript:;" class="dropdown-item change-exam-venue" data-id="'.$row->venue_id.'" data-action="'.route('venue.change_exam_venue').'" data-inverse-status="'.($row->is_exam_venue=='n' ? "y" : "n").'">'.($row->is_exam_venue=='n' ? "Set as Exam Venue" : "Remove Exam Venue").'</a>';
                        $btn .= '<div class="dropdown-divider"></div>';
                      }
                      if($venue_delete) {
                      $btn.= '<form class="form-delete" id="form_delete_'.$row['venue_id'].'" data-title="'.$row->name.'" action="'.route("venue.delete",$row['venue_id']).'" method="post">
                      '.csrf_field().'
                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                      </form>';
                      }
                      $btn.= '</div>
                    </div>';
            }
            return $btn;
          })
          ->rawColumns(['action','center','default_status'])
          ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {
      if(!permissionCheck(['venue_list', 'All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }
      return view(theme_admin.'.venue.index');
    }
  }

  // Add this new method for changing default status
  public function changeDefaultStatus(Request $request)
  {
    try {
      $venueId = $request->id;
      $status = $request->status;
      
      if($status == 'y') {
        // First, remove default status from all other venues for this client
        VenueModel::where('client_id', Auth::User()->client_id)
                  ->update(['is_default_venue' => 'n']);
      }
      
      // Update the selected venue
      $venue = VenueModel::where('venue_id', $venueId)
                        ->where('client_id', Auth::User()->client_id)
                        ->first();
      
      if($venue) {
        $venue->is_default_venue = $status;
        $venue->save();
        
        $message = $status == 'y' ? 'Venue set as default successfully' : 'Default status removed successfully';
        
        return response()->json([
          'success' => $message,
          'success_details' => 'The venue default status has been updated.'
        ]);
      } else {
        return response()->json(['error' => 'Venue not found']);
      }
      
    } catch(Exception $e) {
      return response()->json(['error' => 'Something went wrong! Please try again.']);
    }
  }

  public function changeExamVenue(Request $request)
  {
    if ($request->ajax()) 
    {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);

      if ($validator->fails()) {
        return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
            $venue = VenueModel::findOrFail($request->id);
            $venue->is_exam_venue = $request->status;
            $venue->save();
            ActivityLog::create_activity_log('change default exam venue', 'Venue', $venue->venue_id);
            DB::commit();

            $msg = ($venue->is_exam_venue == 'y') ? $venue->name . ' is set as an exam venue.' : $venue->name . ' is exam venue removed.';
            return response()->json(['success' => $msg]);

          } catch (Exception $e) {
              DB::rollback();
              return response()->json(['error' => 'Something went wrong! Please try again.']);
          }
        }
    }
  }

  /**
   * Delete
   * @param Request
   * @return JSON [success]
   */
  public function delete(Request $request, $venue_id)
  {
    // if(!permissionCheck(['venue_delete','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->ajax()) {
      DB::beginTransaction();
      try {
          $data = VenueModel::findOrFail($venue_id);
          $old_data = $data;
          $data->delete();
          ActivityLog::create_activity_log('delete', 'Venue', $venue_id);          
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Venue')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }
  }

  public function add_venue(Request $request)
  {
    if(!permissionCheck(['venue_create', 'All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
      if($request->isMethod('post'))
      {
        $data = [
          'account_struct_id' => 'required',
          'venue_name' => 'required',
          // 'code' => 'required',
          
          'venue_type_id' => 'required',
        //  'pin' => 'required|digits:6|regex:/^[0-9]{6}$/',
          
       //   'phone' => 'required|regex:/^[0-9]{10}$/',
       //   'email' => 'required|email',
       //   'altenative_phone' => 'nullable|regex:/^[0-9]{10}$/',
       //   'camera_id' => 'nullable',
        //  'rfid_id' => 'nullable',
        ];
        $venueType = VenueTypeModel::find($request->venue_type_id);
        if ($venueType && $venueType->is_room === 'y') {
            $data['parent_venue_id'] = 'required';
        }
        $validator = Validator::make($request->all(),$data, [
          'pin.required' => 'The pin code is required.',
          'pin.digits' => 'The pin code must be exactly 6 digits.',
          'pin.regex' => 'The pin code must contain only numbers.',
        ]);
        if($validator->fails()) {
           return back()->withErrors($validator)->withInput();
        }
        else
        {
          DB::beginTransaction();
          try {

            $request = $request->all();




            $data = new VenueModel();
            $data->name = $request['venue_name'];
            $data->code = $request['code'];
            $data->code_numeric = isset($request['code_numeric']) ? $request['code_numeric'] : '';
            $data->total_capacity = $request['total_capacity'];
            $data->actual_capacity = $request['actual_capacity'];
            $data->contact_person = isset($request['contact_person']) ? $request['contact_person'] : '';
            $data->phone = isset($request['phone']) ? $request['phone'] : '';
            $data->altenative_phone = isset($request['altenative_phone']) ? $request['altenative_phone'] : '';
            $data->email = isset($request['email']) ? $request['email'] : '';
            $data->alternative_email = isset($request['alternative_email']) ? $request['alternative_email'] : '';
            $data->country = isset($request['country_id']) ? $request['country_id'] : '';
            $data->state_id = isset($request['state_id']) ? $request['state_id'] : '';
            $data->city = isset($request['city_id']) ? $request['city_id'] : '';
            $data->pincode = isset($request['pin']) ? $request['pin'] : '';
            $data->address_1 = isset($request['address']) ? $request['address'] : '';
            $data->is_active = isset($request['is_active']) ? $request['is_active'] : '';

            $data->camera_id = isset($request['camera_id']) ? $request['camera_id'] : '';
            $data->rfid_id = isset($request['rfid_id']) ? $request['rfid_id'] : '';

            $data->account_struct_id = $request['account_struct_id'];
            $data->venue_type_id = $request['venue_type_id'];
            if ($venueType && $venueType->is_room === 'y') {
                $data->parent_venue_id = $request['parent_venue_id'];
            }

            $data->client_id = Auth::User()->client_id;

            $data->created_by = Auth::User()->id;
            $data->save();


            $insertId = $data->venue_id;
            $insertedVenueName = $data->name;
            
            DB::commit();

           
            if($insertId)
                {
                  ActivityLog::create_activity_log('create', 'Venue', $insertId);          
                  DB::commit();
                  Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Venue')]));
                  Session::flash('success_details',trans('flash.AddedSuccessfully',['title' => $insertedVenueName]));
                  return redirect()->route('venue.index');
                  //return redirect()->route('student.assigned_program',$data->id);
                }
                else
                {
                  Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
                  DB::rollback();
                  return back()->withInput();
                }
        
          }
          catch(Exception $e) {
            DB::rollback(); 
            return back();
          }
        }
      }
      else
      {
          $this->data['school'] = AcademicStructModel::where(['academic_type_id' => 1, 'client_id' => Auth::user()->client_id, 'is_active' => 'y'])->select(['academic_type_id','name as school_name', 'code','academic_struct_id as school_id'])->get();
        
          $this->data['camera_data'] = CameraModel::where('client_id',Auth::User()->client_id)->get();
          $this->data['rfid_data'] = RfidModel::where('client_id',Auth::User()->client_id)->get();
          $this->data['cities'] = City::all();
          $this->data['states'] = State::all();
          $this->data['countries'] = Country::all();
          $this->data['venue_type_list'] = VenueTypeModel::where('client_id',Auth::User()->client_id)->where('is_active', 'y')->get();
          $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Venue');
          $this->data['route_list'] = route('venue.index');
          return view(theme_admin.'.venue.add_venue', $this->data);
      }
  }

  public function edit_venue(Request $request ,$id )
  {
    if(!permissionCheck(['venue_update', 'All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    if($request->isMethod('post')) {
      $data = [
        'account_struct_id' => 'required',
          'venue_name' => 'required',
       
          'venue_type_id' => 'required',
      /*  'venue_name' => 'required',
        'pin' => 'required|digits:6|regex:/^[0-9]{6}$/',
        'total_capacity' => 'required|numeric|digits_between:1,6',
        'phone' => 'required|regex:/^[0-9]{10}$/',
        'email' => 'required|email',
        'altenative_phone' => 'nullable|regex:/^[0-9]{10}$/',*/
      ];
      $venueType = VenueTypeModel::find($request->venue_type_id);
      if ($venueType && $venueType->is_room === 'y') {
          $data['parent_venue_id'] = 'required';
      }
      $validator = Validator::make($request->all(),$data, [
        'pin.required' => 'The pin code is required.',
        'pin.digits' => 'The pin code must be exactly 6 digits.',
        'pin.regex' => 'The pin code must contain only numbers.',
      ]);
    
      if ($validator->fails()) {
          return back()->withErrors($validator)->withInput();
      }
        //dd($id);

        $adm_tran_venue = VenueModel::where('venue_id', $id)->first();
     
        DB::beginTransaction();
        try {

          $data = [
            // 'venue_name' => 'required',
            // 'phone' => 'required|regex:/^[0-9]{10}$/',
            // 'altenative_phone' => 'nullable|regex:/^[0-9]{10}$/',
            'account_struct_id' => 'required',
          'venue_name' => 'required',
        
          ];

          $validator = Validator::make($request->all(), $data, []);

          if($validator->fails()) {
              return back()->withErrors($validator)->withInput();
          }

          $input = $request->all();
          $insertData['name'] = $request->venue_name;
          $insertData['code'] = $request->code;
          $insertData['code_numeric'] = $request->code_numeric;
          $insertData['total_capacity'] = $request->total_capacity;
          $insertData['actual_capacity'] = $request->actual_capacity;
          $insertData['contact_person'] = $request->contact_person;
          $insertData['phone'] = $request->phone;
          $insertData['altenative_phone'] = $request->altenative_phone;
          $insertData['email'] = $request->email;
          $insertData['alternative_email'] = $request->alternative_email;

          $insertData['country'] = $request->country_id;
          $insertData['state_id'] = $request->state_id;
          $insertData['city'] = $request->city_id;
          $insertData['pincode'] = $request->pin;
          $insertData['address_1'] = $request->address;
          $insertData['is_active'] = $request->is_active;
          $insertData['updated_by'] = Auth::User()->id;

          $insertData['account_struct_id'] = $request->account_struct_id;
          $insertData['venue_type_id'] = $request->venue_type_id;
          if ($venueType && $venueType->is_room === 'y') {
              $insertData['parent_venue_id'] = $request->parent_venue_id;
          }

          $insertData['camera_id'] = $request->camera_id;
          $insertData['rfid_id'] = $request->rfid_id;
          $insertData['client_id'] = Auth::User()->client_id;


       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $adm_tran_venue->where('venue_id',$id)->update($insertData);

        //  $isUpdate = DB::table('adm_tran_bulk_import_details')->where('bulk_import_details_id',$id)->update($insertData);

          


          if($isUpdate)
          {
            ActivityLog::create_activity_log('update', 'Venue', $id);          
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Venue')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->venue_name]));
           // $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('venue.index');
          }
          else
          {
            Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
            DB::rollback();
            return back()->withInput();
          }

        }
        catch(Exception $e) {
        
          DB::rollback(); 
          return back();
        }
      } 
      else 
      {
         $this->data['school'] = AcademicStructModel::where(['academic_type_id' => 1, 'client_id' => Auth::user()->client_id, 'is_active' => 'y'])->select(['academic_type_id','name as school_name', 'code','academic_struct_id as school_id'])->get();

        $this->data['row'] = VenueModel::where('venue_id',$id)->first();

        $this->data['camera_data'] = CameraModel::where('client_id',Auth::User()->client_id)->get();
        $this->data['rfid_data'] = RfidModel::where('client_id',Auth::User()->client_id)->get();

        $this->data['cities'] = City::all();
        $this->data['states'] = State::all();
        $this->data['countries'] = Country::all();
        $this->data['venue_type_list'] = VenueTypeModel::where('client_id',Auth::User()->client_id)->where('is_active', 'y')->get();
        $this->data['title'] = $this->data['row']->name;
        $this->data['parent_title'] = __('adminstaticword.Venue');
        $this->data['route_list'] = route('venue.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        $row = $this->data['row'];
        $venueType = VenueTypeModel::find($row->venue_type_id);

        if ($venueType && $venueType->is_room == 'y') {
            $this->data['venue_types'] = VenueTypeModel::where([
                'is_room' => 'n',
                'client_id' => Auth::user()->client_id,
                'is_active' => 'y'
            ])->get(['venue_type_id', 'name']);

            $this->data['parent_venue_html'] = view(theme_admin . '.venue.room_type', [
                'venue_types' => $this->data['venue_types'],
                'selected_parent_id' => $row->parent_venue_id
            ])->render();
        } else {
            $this->data['parent_venue_html'] = '';
        }

        return view(theme_admin.'.venue.edit_venue',$this->data);
      }
  }

  public function room_type(Request $request)
{
    $venueType = VenueTypeModel::where('venue_type_id', $request->venue_type_id)
        ->where('client_id', Auth::user()->client_id)
        ->first();

    if ($venueType && $venueType->is_room == 'y') {
        $this->data['venue_types'] = VenueTypeModel::where([
            'is_room' => 'n',
            'client_id' => Auth::user()->client_id,
            'is_active' => 'y'
        ])->get(['venue_type_id', 'name']);

        return view(theme_admin . '.venue.room_type', $this->data);
    }

    return ''; 
}


  

}
