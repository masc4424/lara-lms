@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
@endsection

@section('title', $title)
@section('stylesheets')
<style>
.switch .switch-input:checked ~ .switch-toggle-slider::after {
    left: 3.15rem;
}
</style>
@endsection


@section('body')



@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif


  <div class="col-3">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header title">Assign {{__('adminstaticword.Students')}} To Venue</h5>
    </div>
  </div>
  <div class="col-12 mb-4">
    <div class="card">
      <div class="card-header">
        <div class="row">

          <div class="col-3">
            <div class="mb-3">
              <label class="form-label" for="basic-default-fullname">{{__('adminstaticword.Schedule')}}</label>
                <select id="examination_schedule" class="form-select select2 filter_data" name="examination_schedule_id" data-next-id="university_program" data-next-url="{{route('ajax.getUnivProgrambyExamSchedule')}}" data-next-value="" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Schedule')}}">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Schedule')}}</option>
                  @foreach($schedule_list as $schedule)
                  <option value="{{$schedule->examination_schedule_id }}">{{$schedule->schedule_title}}</option>
                  @endforeach
              </select>
            </div>
          </div>

          <div class="col-3">
            <div class="mb-3">
              <label class="form-label" for="university_program">{{__('adminstaticword.Program')}}</label>
              <select id="university_program" class="form-select select2 filter_multi" 
                      data-allow-clear="true"
                      name="university_program_id" 
                      data-next-id="examination_schedule_details" 
                      data-next-url="{{route('ajax.course_by_univ_programterm')}}" 
                      data-success-next-id="examination_schedule_venue"
                      data-success-next-url="{{route('ajax.getVenueByUniversityProgram')}}"
                      data-next-value="" 
                      data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Program')}}">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Program')}}</option>
              </select>
            </div>
          </div>
          <div class="col-3">
            <div class="mb-3">
              <label class="form-label" for="basic-default-fullname">Select Course</label>
                <select id="examination_schedule_details" class="form-select select2 filter_data" name="examination_schedule_details_id" data-next-id="examination_schedule_venue" data-next-url="{{route('ajax.examScheduleVenueByexamScheduleDetails')}}" data-next-value=""  data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Courses')}}">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Course')}}</option>
              </select>
            </div>
          </div>
          <div class="col-3">
            <div class="mb-3">
              <label class="form-label" for="basic-default-country">{{__('adminstaticword.Venue')}}</label>
              <select class="form-select select2" id="examination_schedule_venue" name="examination_schedule_venue"  data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Venues')}}">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Venue')}}</option>
              </select>
            </div>
          </div>
        </div>

        <div class="justify-content-center mt-3 text-center">
          <a href="" class="btn btn-label-primary waves-effect">
            Reset
          </a>
          <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
        </div>
      </div>
    </div>
  </div>
  
  <div class="row search-data">
    <div class="col">
      <div class="card mb-3">
        <div class="card-header pt-2">
          <ul class="nav nav-tabs nav-fill" role="tablist">
            <li class="nav-item">
              <button
                class="nav-link active"
                data-bs-toggle="tab"
                data-bs-target="#form-tabs-personal"
                data-type="unallocated"
                role="tab"
                aria-selected="true">
                Unallocated Student
              </button>
            </li>
            <li class="nav-item">
              <button
                class="nav-link"
                data-bs-toggle="tab"
                data-bs-target="#form-tabs-account"
                data-type="allocated"
                role="tab"
                aria-selected="false">
                Allocated Student
              </button>
            </li>
          </ul>
        </div>
        <div class="tab-content">
          <div class="tab-pane fade active show" id="form-tabs-personal" role="tabpanel">

            <form id="validation-form" method="post" action="{{route('student_venue.unallocatedStudents')}}">

              {{ csrf_field() }}



              <input type="hidden" id="examination_schedule_add" name="examination_schedule_id_add">
               
              <input type="hidden" id="examination_schedule_details_add" name="examination_schedule_details_id_add">
               
              <input type="hidden"  id="examination_schedule_venue_add" name="examination_schedule_venue_add">
          
              <input type="hidden" id="university_program_add" name="university_program_id_add">
      



              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="mb-1 col-lg-12 col-xl-12 col-12 mb-0">
                        <div class="card-datatable table-responsive">
                          <table class="datatables-ajax-unallocated table" data-ajax-url="{{route('student_venue.unallocatedStudents')}}" data-page="Unallocated Student">
                            <thead>
                              <tr>
                                <th></th>
                                <th>Registration No.</th>
                                <th>{{ __('adminstaticword.Name') }}</th>
                                <th>{{ __('adminstaticword.District') }}</th>
                                <th>{{ __('adminstaticword.Pin') }} {{ __('adminstaticword.Code') }}</th>
                              </tr>
                            </thead>
                          </table>
                        </div>
                      </div>
                      <div class="mb-3">
                        <label class="form-check mt-4">
                          <input type="checkbox" class="form-check-input" name="is_same_value_op"/>
                          <span class="form-check-label" >Auto allocation student in same venue for other paper.</span>
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12">
              <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
                  Save
              </button>
              <a href="{{route('student_venue.index')}}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
              </div>

            </form>


          </div>
          <div class="tab-pane fade" id="form-tabs-account" role="tabpanel">


            <form id="validation-form" method="post" action="{{route('student_venue.allocatedStudents')}}">



              {{ csrf_field() }}

              <input type="hidden" id="examination_schedule_remove" name="examination_schedule_id_remove">
               
              <input type="hidden" id="examination_schedule_details_remove" name="examination_schedule_details_id_remove">
               
              <input type="hidden"  id="examination_schedule_venue_remove" name="examination_schedule_venue_remove">

              <input type="hidden" id="university_program_remove" name="university_program_id_remove">


              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="mb-1 col-lg-12 col-xl-12 col-12 mb-0">
                        <div class="card-datatable table-responsive">
                          <table class="datatables-ajax-allocated table" data-ajax-url="{{route('student_venue.allocatedStudents')}}" data-page="allocated Student">
                            <thead>
                              <tr>
                                <th></th>
                                <th>Registration No.</th>
                                <th>{{ __('adminstaticword.Name') }}</th>
                                <th>{{ __('adminstaticword.District') }}</th>
                                <th>{{ __('adminstaticword.Pin') }} {{ __('adminstaticword.Code') }}</th>
                              </tr>
                            </thead>
                          </table>
                        </div>
                      </div>
                      <div class="mb-3">
                        <label class="form-check mt-4">
                          <input type="checkbox" class="form-check-input" name="is_same_value_op"/>
                          <span class="form-check-label">Auto unallocation student in same venue for other paper.</span>
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-12">
                <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
                  Remove
                </button>
                <a href="{{route('student_venue.index')}}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
              </div>

            </form>


          </div>     
        </div>
      </div>
    </div>
  </div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/assign_student_venue.js?v=".time())}}'></script>
@endsection