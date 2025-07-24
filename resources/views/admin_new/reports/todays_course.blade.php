@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Report & Analytics</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Course</a>
</li>
@endsection
@section('title', $title)
@section('body')


<div class="accordion stick-top accordion-bordered" id="courseContent">
  <div class="accordion-item mb-1 {{request()->_token ? 'Active' : ''}}">
    <div class="accordion-header" id="headingTwo">
      <button
        type="button"
        class="bg-lighter rounded-0 accordion-button {{request()->_token ? 'collapsed' : ''}}"
        data-bs-toggle="collapse"
        data-bs-target="#chapterTwo"
        aria-expanded="{{request()->_token ? 'true' : 'false'}}"
        aria-controls="chapterTwo">
        <span class="d-flex flex-column">
          <span class="h5 mb-1">Advance Search</span>
          
        </span>
      </button>
    </div>
    <div id="chapterTwo" class="accordion-collapse {{request()->_token ? 'collapsed show' : 'collapse'}} m-2" data-bs-parent="#courseContent">


    <form action="{{ route('reports.course.todays') }}" method="GET" enctype="multipart/form-data">
    {{ csrf_field() }}

      <div class="row">
        <div class="col-md-3 mb-2">
          <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-next-value="{{$program_id}}" data-success-next-id="course_id" data-success-next-url="{{route('ajax.course_by_programterm_user')}}" data-success-next-value="{{$course_id}}"data-allow-clear="true" data-placeholder="Select Term" style="width:100%">
            <option value="">Select Term</option>
            @foreach($term_list as $key=>$value)
            <option value="{{$value->term_id}}" {{request()->term_id == $value->term_id ? 'selected' : ''}}>{{$value->term_name}}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3 mb-2">
          <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Semester') }}" style="width:100%">
            <option value="">Select {{ __('adminstaticword.Semester') }}</option>
          </select>
        </div>
        <div class="col-md-3 mb-2">
          <select id="course_id" name="course_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select Course" style="width:100%">
            <option value="">Select Course</option>
          </select>
        </div>

          <div class="modal-footer justify-content-center">
            <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Search</button>
            <a href="{{route('reports.course.todays')}}" class="btn btn-label-secondary waves-effect">
              Reset
            </a>
          </div>

        </div>

      </form>


    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead class="bg-body bg-label-primary btn-gray">
        <tr>
          <th>Course Name</th>

          <th>Section</th>

          <th>Start Time</th>
          <th>End Time</th>
          <th>Routine Type</th>

          <th>Location</th>
          <th>Teacher</th>
          <th>Student Attendance</th>
          
        </tr>
      </thead>
      <tbody>

        @foreach($running_exam_list as $key=>$value)
        <tr>
          <td>{{$value->title}}</td>
          <td>{{$value->section }}</td>
          <td>{{$value->start_time}}</td>
          <td>{{$value->end_time}}</td>
          <td>{{$value->routine_type}}</td>

          <td>{{$value->location_name}}</td>
          <td>{{$value->fname}} {{$value->mname}} {{$value->lname}}</td>

          <td>
            @if(permissionCheck(['admin_course_routine_attendance', 'All Permission']))
              <a href="{{route('reports.course.routine_attendance',['routine_id' => $value->routine_id, 'section_id' => $value->section_id])}}" class="btn-info"><i class="ti ti-eye me-1"></i></a>
            @endif
          </td>
         
     
        </tr>
       @endforeach 
       
      </tbody>
    </table>
  </div>
</div>



@endsection

@section('scripts')
<script>
  var title = '{{$title}}';
  var columns = [0,1,2,3,4,5,6];
$('#term_id').change();


</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection