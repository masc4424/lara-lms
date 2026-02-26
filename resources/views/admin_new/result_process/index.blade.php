@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Post-Examination</a>
</li>
@endsection
@section('title', 'Result Process')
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

<div class="nav-align-top mb-2">
  <div class="tab-content px-0 bg-transparent shadow-none">
    <div class="tab-pane fade show active" id="examination_list" role="tabpanel">
      <div class="row">
        <div class="col-12">
          <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
            <h5 class="card-header">Result Process</h5>

            <div class="col-md-6">
            
            </div>
            
          </div>
        </div>
      </div>

{{-- <form action="{{route('student_marksheet_print.individual_marksheet_print')}}" method="post">
  {{csrf_field()}}
      <div class="row g-2 mb-2">
        <!-- <div class="col-md-2 mb-2">
        <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
          <i class="ti ti-eye me-1"></i>Show Report
        </button>
        </div> -->
        <div class="accordion mt-2" id="accordionExample">
        <div class="card accordion-item">
          <h2 class="accordion-header" id="headingTwo">
          <button
            type="button"
            class="accordion-button collapsed"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwo"
            aria-expanded="true"
            aria-controls="accordionTwo">
            Advance Search
          </button>
          </h2>
          <div
          id="accordionTwo"
          class="accordion-collapse collapse"
          aria-labelledby="headingTwo"
          data-bs-parent="#accordionExample">
          <div class="accordion-body">
            <div class="row justify-content-center1">

            
              <div class="col-md-3">
                 <label class="form-label" for="basic-default-fullname">Select {{__('adminstaticword.Schedule')}}</label>
                <select id="examination_schedule" class="form-select select2 filter_data" name="examination_schedule_id" data-next-id="examination_schedule_details" data-next-url="{{route('ajax.examScheduleDetailsByexamSchedule')}}" data-next-value="" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Schedules')}}">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Schedules')}}</option>
                  @foreach($schedule_list as $schedule)
                  <option value="{{$schedule->examination_schedule_id }}">{{$schedule->schedule_title}}</option>
                  @endforeach
              </select>
              </div>

                <div class="col-md-3">
                  <label class="form-label" for="basic-default-fullname">Select Course</label>
                  <select id="examination_schedule_details" class="form-select select2 filter_data" name="examination_schedule_details_id" data-next-id="examination_schedule_venue" data-next-url="{{route('ajax.examScheduleVenueByexamScheduleDetails')}}" data-next-value=""  data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Courses')}}">
                    <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Course')}}</option>
                  </select>
                </div>

          

                <div class="col-md-3 mb-3">
                  <label class="form-label" for="basic-default-country">Select {{__('adminstaticword.Venue')}}</label>
                  <select class="form-select select2" id="examination_schedule_venue" name="examination_schedule_venue"  data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Venues')}}">
                    <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Venues')}}</option>
                  </select>
                </div>

              
            
          
            
            </div>
            <div class="justify-content-center mt-3 text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="submit" name="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
            </div>
          </div>
          </div>
        </div>
        </div>
      </div>
</form> --}}

      <div class="row g-2 mb-2">
        <!-- <div class="col-md-2 mb-2">
        <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
          <i class="ti ti-eye me-1"></i>Show Report
        </button>
        </div> -->
        <div class="accordion mt-2" id="accordionExample">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo">
            <button
              type="button"
              class="accordion-button collapsed"
              data-bs-toggle="collapse"
              data-bs-target="#accordionTwo"
              aria-expanded="true"
              aria-controls="accordionTwo">
              Advance Search
            </button>
            </h2>
            <div
            id="accordionTwo"
            class="accordion-collapse collapse"
            aria-labelledby="headingTwo"
            data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <div class="row justify-content-center1">
                <div class="col-md-6">
                  <label class="form-label" for="basic-default-fullname">Select {{__('adminstaticword.Schedule')}}</label>
                  <select id="examination_schedule" class="form-select select2 filter_data" name="examination_schedule_id" data-next-id="examination_schedule_details" data-next-url="{{route('ajax.examScheduleDetailsByexamSchedule')}}" data-next-value="" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Schedules')}}">
                    <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Schedules')}}</option>
                      @foreach($schedule_list as $schedule)
                      <option value="{{$schedule->examination_schedule_id }}">{{$schedule->schedule_title}}</option>
                      @endforeach
                  </select>
                </div>

                {{-- <div class="col-md-3">
                  <label class="form-label" for="basic-default-fullname">Select Course</label>
                  <select id="examination_schedule_details" class="form-select select2 filter_data" name="examination_schedule_details_id" data-next-id="examination_schedule_venue" data-next-url="{{route('ajax.examScheduleVenueByexamScheduleDetails')}}" data-next-value=""  data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Courses')}}">
                    <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Course')}}</option>
                  </select>
                </div>

                <div class="col-md-3 mb-3">
                  <label class="form-label" for="basic-default-country">Select {{__('adminstaticword.Venue')}}</label>
                  <select class="form-select select2" id="examination_schedule_venue" name="examination_schedule_venue"  data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Venues')}}">
                    <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Venues')}}</option>
                  </select>
                </div> --}}
              </div>
              <div class="justify-content-center mt-3 text-center">
              <a href="" class="btn btn-label-primary waves-effect">
                Reset
              </a>
              <button type="submit" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
              </div>
            </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-datatable table-responsive" data-ajax-url="{{route('result_process.index')}}" data-exam-type="e" data-page="{{ __('adminstaticword.Exam') }} Schedule">
          <table class="datatables-ajax-e table">
            <thead>
              <tr>
                
                <th>{{ __('adminstaticword.schedule') }} </th>
                {{-- <th>{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Student') }}s </th>

                <th>{{ __('adminstaticword.Processed') }} {{ __('adminstaticword.Student') }}s </th>

                <th>In-{{ __('adminstaticword.Processed') }} {{ __('adminstaticword.Student') }}s </th>

                <th>{{ __('adminstaticword.Processed') }} For Failed {{ __('adminstaticword.Student') }}s </th> --}}
                <th>{{ __('adminstaticword.paper') }} Specific {{ __('adminstaticword.Result') }} {{ __('adminstaticword.Process') }}</th>

                <th >{{ __('adminstaticword.schedule') }} Specific {{ __('adminstaticword.Result') }} {{ __('adminstaticword.Process') }}</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>


@endsection
@section('scripts')
<script>
  var scheduleProcess = "{{ route('result_process-schedule-specific') }}";
</script>
<script src='{{asset(theme."assets/page/result_process.js?v=".time())}}'></script>
@endsection  



  

