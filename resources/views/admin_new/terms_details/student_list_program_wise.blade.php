@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('terms_details.index')}}">{{__('adminstaticword.Terms')}} {{ __("adminstaticword.details") }}</a>
</li>
<li class="breadcrumb-item">
  <a href="#">{{$program_name->name}}</a>
</li>
@endsection
@section('title', __('adminstaticword.student') . ' ' . __('adminstaticword.list') )
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Success</h5>
    <p class="mb-0 text-black-50">
      {{Session::get('success')}}
    </p>
    
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif


@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Error</h5>    
    <p class="mb-0 text-black-50">
      {{Session::get('error')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{$program_name->name}}</h5>      
    </div>
  </div>
</div>

<div class="row g-2 mb-2">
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
          {{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }}
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">

            

            <div class="col-md-3 mb-2">
              <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Semester" style="width:100%">
                <option value="">Select Semester</option>
              </select>
            </div>

            <div class="col-md-3 mb-4">
              <input type="text" name="mobile_no" id="mobile_no" value="" placeholder="Unique No." class="form-control" maxlength="10">
            </div>

            <div class="col-md-3 mb-4">
              <input type="text" name="email" id="email" value="" placeholder="{{ __('adminstaticword.Email') }}" class="form-control">
            </div>

            <div class="col-md-3 mb-2">
              <select id="course_id" name="course_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Course" style="width:100%">
                <option value="">Select Course</option>
              </select>
            </div>

          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">{{ __('adminstaticword.Search') }}</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead class="bg-body bg-label-primary btn-gray">
        <tr>
          <!-- <th></th> -->
          <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.name') }}</th>
          <th>Student Resignation No.</th>
          <th>Student Mail</th>
          <th>Semester</th>
          <th>Course 1</th>
          <th>Course 2</th>
          <th>Course 3</th>
          <th>Course 4</th>
        </tr>
      </thead>
      <tbody>

        
       
      </tbody>
    </table>
  </div>
</div>
@endsection
@section('scripts')
<script>
  var title = "{{__('adminstaticword.student'). ' ' . __('adminstaticword.list') }}";
  var columns = [0];
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection