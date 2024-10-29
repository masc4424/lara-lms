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
  <div class="accordion mt-3" id="accordionExample">
    @php $key=0; @endphp
    @foreach($semester_wise_courses as $semester_wise_course)
    <div class="card accordion-item @if($key==0) active @endif">
      <h2 class="accordion-header" id="heading{{$semester_wise_course['semester_id']}}">
        <button type="button" class="accordion-button  @if($key>0) collapsed @endif" data-bs-toggle="collapse" data-bs-target="#semester{{$semester_wise_course['semester_id']}}" aria-expanded="true" aria-controls="semester{{$semester_wise_course['semester_id']}}">
          {{$semester_wise_course['semester_name']}}
        </button>
      </h2>
      <div id="semester{{$semester_wise_course['semester_id']}}" class="accordion-collapse collapse @if($key==0) show @endif" data-bs-parent="#accordionExample">
        <div class="accordion-body px-0">
          <div class="card-datatable table-responsive">
            <table class="datatables-basic table table-bordered table-responsive display nowrap">
              <thead>
                <tr>
                  <th rowspan="2">Student Name</th>
                  <th rowspan="2">Compulsory</th>
                  <th rowspan="2">Optional</th>
                  <th rowspan="2">Total</th>
                  <th colspan="{{count($semester_wise_course['courses'])}}" class="text-center">{{$semester_wise_course['semester_name']}} - All Courses</th>
                  <th rowspan="2">Remarks</th>
                </tr>
                <tr>
                  @foreach($semester_wise_course['courses'] as $course)
                  <th>{{$course['course_title']}}</th>
                  @endforeach
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Avik Basak</td>
                  <td>5 / 10</td>
                  <td>4 / 5</td>
                  <td>9 / 15</td>
                  @foreach($semester_wise_course['courses'] as $course)
                  <td><span class="badge badge-center rounded-pill bg-success"><i class="ti ti-check"></i></span></td>
                  @endforeach
                  <td>Test Remarks</td>
                </tr>
                <tr>
                  <td>Satyajit Jana</td>
                  <td>5 / 10</td>
                  <td>4 / 5</td>
                  <td>9 / 15</td>
                  @foreach($semester_wise_course['courses'] as $course)
                  <td><span class="badge badge-center rounded-pill bg-danger"><i class="ti ti-x"></i></span></td>
                  @endforeach
                  <td>Test Remarks 1</td>
                </tr>
                <tr>
                  <td>Amit Shee</td>
                  <td>5 / 10</td>
                  <td>4 / 5</td>
                  <td>9 / 15</td>
                  @foreach($semester_wise_course['courses'] as $course)
                  <td><span class="badge badge-center rounded-pill bg-success"><i class="ti ti-check"></i></span></td>
                  @endforeach
                  <td>Test Remarks 2</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    @php $key++ @endphp
    @endforeach
  </div>
</div>

<div class="card">
  
</div>
@endsection
@section('scripts')
<script>
  var title = "{{__('adminstaticword.student'). ' ' . __('adminstaticword.list') }}";
  var columns = [0,1,2,3,4,5,6,7];
</script>
<script src='{{asset(theme."assets/page/student_list_program_wise.js?v=".time())}}'></script>
@endsection