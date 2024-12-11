@extends(view_teacher.'/layouts.master')

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('teacher.assignments')}}" class="text-black">{{ __('adminstaticword.Assignment')}}</a>
</li>
@endsection
@section('title',$exam_details->name)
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
    <div class="d-flex align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-2">
      <div>
        <h5 class="card-header">{{$exam_details->name}}</h5>
        <p class="text-muted mt-1">{{$exam_details->title}} <i class="ti ti-point-filled fs-6"></i> {{(int)$exam_details->total_marks}} Marks <i class="ti ti-point-filled fs-6"></i> Published {{ \Carbon\Carbon::parse($exam_details->start_time)->diffForHumans() }}</p>
      </div>
      <div><span class="badge bg-label-warning">{{$result_details->total_student_result_publish}}/{{$exam_details->total_student}} Marked</span></div>
      @if($exam_details->result_process_status != 'c' && now() > $exam_details->end_at && $exam_details->total_student_give_exam > 0 && $result_details->total_student_result_publish == $exam_details->total_student_give_exam)
      <div>
        <form method="post" action="{{route('teacher.assignments.publish_result')}}">
          {{csrf_field()}}
          <input type="hidden" name="examination_id" value="{{$exam_details->name}}"/>
          <button type="submit" class="btn btn-success">Publish result</button>
        </form>
      </div>
      @else
      <div><button class="btn btn-secondary"><i class="ti ti-info-circle ti-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Ummarked assignments found" data-bs-original-title="Ummarked assignments found"></i> Publish result</button></div>
      @endif
    </div>
  </div>
</div>

<div class="accordion mb-2" id="accordionExample">
  <div class="card accordion-item">
    <h2 class="accordion-header" id="headingTwo">
      <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="false" aria-controls="accordionTwo">
        Advance Search
      </button>
    </h2>
    <div id="accordionTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample" style="">
      <div class="accordion-body">
        <div class="row justify-content-center1">
          <div class="col-md-3 mb-4">
            <select id="is_elective_course" name="is_elective_course" class="form-select select2 select2-hidden-accessible" data-allow-clear="true" data-placeholder="Select Course Type" data-select2-id="is_elective_course" tabindex="-1" aria-hidden="true">
              <option value="" data-select2-id="2">Course Type</option>
              <option value="n">Core</option>
              <option value="y">Elective's</option>
            </select><span class="select2 select2-container select2-container--default" dir="ltr" data-select2-id="1" style="width: auto;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-is_elective_course-container"><span class="select2-selection__rendered" id="select2-is_elective_course-container" role="textbox" aria-readonly="true"><span class="select2-selection__placeholder">Select Course Type</span></span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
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

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Student') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th>{{ __('adminstaticword.Score') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>


@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Examination')}}",
    ajaxUrl = "{{route('teacher.assignments.student_summary',$id)}}",
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/teacher/assignment_student.js")}}'></script>
@endsection