@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Routine Management</a>
</li>
@endsection
@section('title','Routine')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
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
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Routine</h5>
      @if(permissionCheck(['route_schedule.create']))
      <a href="{{route('routine.create')}}" class="btn btn-primary waves-effect waves-light" >
        <i class="ti ti-plus me-1"></i>Create Routine
      </a>
      @endif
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
            <div class="col-md-3 mb-3">
              <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="" data-allow-clear="true" data-placeholder="All Terms">
                <option value="">All Terms</option>
                @foreach($term_list as $value)
                  <option value="{{$value->term_id}}" @if($value->term_id == $lest_term_id) selected @endif>{{$value->term_name}} @if($value->is_admission=='y') - Current @endif</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-next-id="course_id"  data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="" data-allow-clear="true" data-placeholder="All {{ __('adminstaticword.Semester') }}">
                <option value="">All {{ __('adminstaticword.Semester') }}</option>
                @foreach($programs as $value)
                  <option value="{{$value->program_id}}">{{$value->name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="course_id" data-id="course" name="course_id" class="form-select select2 filter_data" data-next-id="teacher"  data-next-url="{{route('ajax.getTeacherByCourse')}}" data-allow-clear="true" data-placeholder="All Courses" style="width:100%">
                <option value="">All Courses</option>
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <div class="form-group">
                  <select id="teacher" name="teacher" class="form-select select2" data-allow-clear="true" data-placeholder="All Teachers">
                      <option value="">All Teachers</option>
                      @foreach($teachers as $teacher)
                      <option value="{{ $teacher->id }}">{{ $teacher->full_name }}</option>
                      @endforeach
                  </select>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="form-group">
                  <select id="category_id" name="category_id" class="form-select select2" data-allow-clear="true" data-placeholder="All Categories">
                      <option value="">Category</option>
                      @foreach($categories as $category)
                      <option value="{{ $category->category_id }}">{{ $category->name }}</option>
                      @endforeach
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
  </div>
</div>
<div class="d-flex mt-3">
  <i class="fa fa-info-circle"> </i>
  <p class="px-1" style="font-size: 12px;">Routine titles are automatically generated after course name</p>
</div>
<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('routine.route_schedule')}}" data-page="{{__('adminstaticword.Routine')}} {{__('adminstaticword.Schedule')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.SlNo') }}</th>
          <th>Category</th>
          <th>{{ __('adminstaticword.Term') }} {{ __('adminstaticword.Title') }}</th>
          <th>{{ __('adminstaticword.Semester') }}</th>
          <th>{{ __('adminstaticword.Title') }}</th>
          <th>{{ __('adminstaticword.Time')}}</th>
          <th>{{ __('adminstaticword.Date_from')}}</th>
          <th>{{ __('adminstaticword.Date_to')}}</th>
          <th>{{ __('adminstaticword.Schedule')}}</th>
          <th>{{ __('adminstaticword.Teacher')}}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th>{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  var AWS_PATH_SHOW = "{{ $AWS_PATH_SHOW }}";
  var AWS_PATH = "{{ $AWS_PATH }}";
</script>
<script src='{{asset(theme."assets/page/shedule.js?v=".RELEASE_VERSION)}}'></script>
@endsection