@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Report & Analytics</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Exam</a>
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


      <form action="{{ route('reports.exam.running') }}" method="GET" enctype="multipart/form-data">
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
        <div class="col-md-3 mb-2">
          <select id="schedule_type" name="schedule_type" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select Schedule Type" style="width:100%">
            <option value="">Schedule Type</option>
            <option value="npt" {{request()->schedule_type == 'npt' ? 'selected' : ''}} >Time Doesn't Pause</option>
            <option value="pt" {{request()->schedule_type == 'pt' ? 'selected' : ''}} >Time cant be Paused</option>
            <option value="nt" {{request()->schedule_type == 'nt' ? 'selected' : ''}} >No Timer</option>
          </select>
        </div>
        <div class="col-md-3 mb-2">
          <select id="exam_template_type" name="exam_template_type" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select Exam Type" style="width:100%">
            <!-- <option value="">Exam Type</option>
            <option value="ns" {{request()->exam_template_type == 'ns' ? 'selected' : ''}} >Non-Sectional</option>
            <option value="snt" {{request()->exam_template_type == 'snt' ? 'selected' : ''}} >Sectional whith No Time Limit</option>
            <option value="nt" {{request()->exam_template_type == 'nt' ? 'selected' : ''}} >Sectional with Time Limit</option> -->
            <option value="">Select {{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }}</option>
            @foreach($exam_type_name as $name)
            ` <option value="{{$name->examination_name_id }}">{{$name->name}}</option>
            @endforeach
          </select>
        </div>

          <div class="modal-footer justify-content-center">
            <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Search</button>
            <a href="{{route('reports.exam.running')}}" class="btn btn-label-secondary waves-effect">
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
          <th>Exam Name</th>

          <th>Exam TYpe</th>
          <th>{{ __('adminstaticword.logged_in_time') }}</th>
          <th>{{ __('adminstaticword.logged_out_time') }}</th>

          <th>Expected (Student)</th>
          <th>Attending (Student)</th>
          <th>In Progress Exam</th>
          
          <th>completed Exam</th>

          <th>Details</th>
        </tr>
      </thead>
      <tbody>

        @foreach($running_exam_list as $key=>$value)
        <tr>
          <td>{{$value->name}}</td>
          <td>{{$value->exam_type}}</td>
          <td>{{$value->start_time}}</td>
          <td>{{$value->end_at}}</td>

          <td>{{$value->espacted_student}}</td>
          <td>{{$value->attending_student}}</td>
          <td>{{$value->attending_student - $value->complted_student}}</td>
          <td>{{$value->complted_student}}</td>

          <td>
            @if(permissionCheck(['admin_exam_attendance', 'All Permission']))
              <a href="{{route('reports.exam.attendence',$value->examination_id)}}" class="btn-info"><i class="ti ti-eye me-1"></i></a>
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
  var columns = [0,1,2,3,4,5,6,7];
  $('#term_id').change();





</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection