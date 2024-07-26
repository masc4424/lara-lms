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

class VenueController extends Controller
{
  public function index(Request $request)
  {
    if ($request->ajax()) {
      try
      {
        sleep(1);
          $venue = VenueModel::all();
          return DataTables::of($venue)
          ->addIndexColumn()
          ->addColumn('action', function($row){
            $btn = '';
            if(permissionCheck(['venue_update','venue_delete','All Permission'])) {
            $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                      <div class="dropdown-menu dropdown-menu-end m-0">
                        <a href="'.route('venue.edit_venue',$row['venue_id']).'" class="dropdown-item change-status" data-action=>'."Edit Venue".'</a>



                        <div class="dropdown-divider"></div>
                      <form class="form-delete" id="form_delete_'.$row['venue_id'].'" data-title="'.$row->name.'" action="'.route("venue.delete",$row['venue_id']).'" method="post">
                      '.csrf_field().'
                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                      </form>
                      </div>
                    </div>';
            }
            return $btn;
          })
          ->rawColumns(['action'])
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
      return view(view_admin.'.venue.index');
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
    if($request->isMethod('post')) {
        $data = [
          'venue_name' => 'required',
          'pin' => 'required|digits:6|regex:/^[0-9]{6}$/',
          'total_capacity' => 'required|numeric|digits_between:1,6',
          'phone' => 'required|regex:/^[0-9]{10}$/',
          'email' => 'required|email',
          'altenative_phone' => 'nullable|regex:/^[0-9]{10}$/',
          'camera_id' => 'nullable',
          'rfid_id' => 'nullable',
        ];
        $validator = Validator::make($request->all(),$data, [
          'pin.required' => 'The pin code is required.',
          'pin.digits' => 'The pin code must be exactly 6 digits.',
          'pin.regex' => 'The pin code must contain only numbers.',
        ]);
        /*Check is name is quniue*/
     /*   if(AcademicGroupModel::where('client_id',Auth::User()->client_id)->where('name',$request->name)->count())
        {
          $validator->after(function ($validator){
            $validator->errors()->add('Already exist', 'Name already exist');
          });
        }*/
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
            $data->code_numeric = $request['code_numeric'];
            $data->total_capacity = $request['total_capacity'];
            $data->contact_person = $request['contact_person'];
            $data->phone = $request['phone'];
            $data->altenative_phone = $request['altenative_phone'];
            $data->email = $request['email'];
            $data->alternative_email = $request['alternative_email'];
            $data->country = $request['country_id'];
            $data->state_id = $request['state_id'];
            $data->city = $request['city_id'];
            $data->pincode = $request['pin'];
            $data->address_1 = $request['address'];
            $data->is_active = $request['is_active'];

            $data->camera_id = $request['camera_id'];
            $data->rfid_id = $request['rfid_id'];

            $data->created_by = Auth::User()->id;
            $data->save();


            $insertId = $data->venue_id;
            $insertedVenueName = $data->name;
            
            DB::commit();

           
            if($insertId)
                {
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
          $this->data['camera_data'] = CameraModel::where('client_id',Auth::User()->client_id)->get();
          $this->data['rfid_data'] = RfidModel::where('client_id',Auth::User()->client_id)->get();
          $this->data['cities'] = City::all();
          $this->data['states'] = State::all();
          $this->data['countries'] = Country::all();
          $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Venue');
          $this->data['route_list'] = route('venue.index');
          return view(view_admin.'.venue.add_venue', $this->data);
      }
  }

  public function edit_venue(Request $request ,$id )
  {
    if(!permissionCheck(['venue_update', 'All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    if($request->isMethod('post')) {
      $data = [
        'venue_name' => 'required',
        'pin' => 'required|digits:6|regex:/^[0-9]{6}$/',
        'total_capacity' => 'required|numeric|digits_between:1,6',
        'phone' => 'required|regex:/^[0-9]{10}$/',
        'email' => 'required|email',
        'altenative_phone' => 'nullable|regex:/^[0-9]{10}$/',
      ];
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
            'venue_name' => 'required',
            'phone' => 'required|regex:/^[0-9]{10}$/',
            'altenative_phone' => 'nullable|regex:/^[0-9]{10}$/',
            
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

          $insertData['camera_id'] = $request->camera_id;
          $insertData['rfid_id'] = $request->rfid_id;

          /*$insertData['c11'] = $request->c11;
          $insertData['c12'] = $request->c12;
          $insertData['c13'] = $request->c13;
          $insertData['c14'] = $request->c14;
          $insertData['c15'] = $request->c15;
          $insertData['c16'] = $request->c16;
          $insertData['c17'] = $request->c17;
          $insertData['c18'] = $request->c18;
          $insertData['c19'] = $request->c19;
          $insertData['c20'] = $request->c20;
          $insertData['c21'] = $request->c21;
          $insertData['c22'] = $request->c22;
          $insertData['c23'] = $request->c23;
          $insertData['c24'] = $request->c24;*/

        //  $insertData['email_verified_at'] = \Carbon\Carbon::now()->toDateTimeString();
       //   $insertData['client_id'] = Auth::user()->client_id;
        //  $insertData['role']=null;
       //   $insertData['status'] = isset($request->status) ? 1 : 0;
       //   $insertData['verified'] = isset($request->verified) ? 1 : 0;
       //   $insertData['detail'] = $request->detail;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $adm_tran_venue->where('venue_id',$id)->update($insertData);

        //  $isUpdate = DB::table('adm_tran_bulk_import_details')->where('bulk_import_details_id',$id)->update($insertData);

          


          if($isUpdate)
          {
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

        $this->data['row'] = DB::table('adm_tran_venue as ven')
        ->select('*')
        ->where('ven.venue_id',$id)
        ->first();

        $this->data['camera_data'] = CameraModel::where('client_id',Auth::User()->client_id)->get();
        $this->data['rfid_data'] = RfidModel::where('client_id',Auth::User()->client_id)->get();

        $this->data['cities'] = City::all();
        $this->data['states'] = State::all();
        $this->data['countries'] = Country::all();

        $this->data['title'] = $this->data['row']->name;
        $this->data['parent_title'] = __('adminstaticword.Venue');
        $this->data['route_list'] = route('venue.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(view_admin.'.venue.edit_venue',$this->data);
      }
  }

  

}
