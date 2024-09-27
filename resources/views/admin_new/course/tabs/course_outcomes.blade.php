@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Curriculum')}}</a>
</li>
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{'Course Master'}}</a>
</li>
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{'course_name'}}</a>
</li>
@endsection

@section('title', __('adminstaticword.CourseOutcomes'))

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

<div class="chatify-d-flex chatify-justify-content-between chatify-align-items-center mb-2">
  <a href="{{route('course-mst.index')}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
</div>

{{--<div class="card text-center mb-3">
  <div class="card-body">
    <div class="d-flex flex-column align-items-center justify-content-center vh-50">
      <img src="{{ asset('images/default/no_co.png') }}" alt="No Courses Assigned" class="img-fluid w-20 mb-4">
      <h5 class="card-text mb-3">Looks like no course outcomes have been added yet! <br> Ready to add some now?</h5>
    </div>
    
    <a href="" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('course.co.co_create',$course_id)}}" data-bs-toggle="modal"> 
      <i class="ti ti-plus me-1"></i> CO 
    </a>
  </div>
</div>!--}} 

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.CourseOutcomes')}} (CO)</h5>
      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('course.co.co_create',$course_id)}}"  data-bs-toggle="modal">
        <i class="ti ti-plus me-1"></i> CO
      </a>
    </div>
  </div>
</div>

{{--<div class="row g-2 mb-2">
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
            <div class="col-md-4 mb-4">
              <input type="text" name="term_name" id="term_name" value="" placeholder="Name" class="form-control" maxlength="15">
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
  </div>
</div>!--}}

<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="" data-page="Course Outcomes (CO)">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          <th>co Number</th>
          <th>Details</th>
          <th>{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>


@endsection
@section('scripts')
<script>
var ajaxUpdateStatusUrl = "{{route('course.co.change_status_co')}}";
</script>
<script src='{{asset(theme."assets/page/course_outcomes.js?v=".time())}}'></script>
@endsection