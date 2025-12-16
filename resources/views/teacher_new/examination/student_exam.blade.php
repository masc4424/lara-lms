@extends(view_teacher.'/layouts.master')

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('teacher.examination.index')}}" class="text-black">{{ __('adminstaticword.Examination')}}</a>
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
    <div class="d-flex align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <div>
        <h5 class="card-header">{{$exam_details->name}}</h5>
        <p class="text-muted mt-1">{{$exam_details->title}} <i class="ti ti-point-filled fs-6"></i> {{(int)$exam_details->total_marks}} Marks</p>
      </div>
      <div><span class="badge bg-label-warning">{{$result_details->total_student_result_publish}}/<span id="total-student">{{$exam_details->total_student}}</span> Marked</span></div>
    </div>
  </div>
</div>

@if($exam_details->exam_type != 'e')
  <div class="row g-2 mb-3">
    <div class="accordion mt-2" id="accordionExample">
      <div class="card accordion-item">
        <h2 class="accordion-header" id="headingTwo">
          <button type="button"
            class="accordion-button"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwo"
            aria-expanded="true"
            aria-controls="accordionTwo">
            {{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }}
          </button>
        </h2>
        <div id="accordionTwo"
          class="accordion-collapse collapse show"
          aria-labelledby="headingTwo"
          data-bs-parent="#accordionExample">
          <div class="accordion-body">
            
              <div class="col-md-4 mb-3">
                <div class="form-group">
                  <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Section">
                    <option value="">Section</option>
                    @foreach($section as $val)
                    <option value="{{$val->section_id}}" {{ $section_id ==  $val->section_id ? 'selected' : ''}}>{{$val->name}}</option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="justify-content-center mt-3 text-center">
                <a href="{{route('reports.teacher_activity_course_performance')}}" class="btn btn-label-primary waves-effect">
                  Reset
                </a>
                <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">
                  {{ __('adminstaticword.Search') }}
                </button>
              </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  @endif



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
    //ajaxUrl = "{{route('teacher.examination.student_summary',$id)}}",
    ajaxUrl = "{{$ajaxUrl}}",
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/teacher/teacher_examination_center.js?v=".time())}}'></script>
@endsection