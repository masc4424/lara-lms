@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.ExamTemplate'))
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
      <h5 class="card-header">{{__('adminstaticword.ExamTemplate')}} </h5>

      <a href="{{route('exam_template.create')}}" class="btn btn-primary waves-effect waves-light">
        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Template") }}
      </a>
      
    </div>
  </div>
</div>

<form class="row g-2 mb-2" id="validation-form" method="get" action="{{route('reports.examinations')}}" enctype="multipart/form-data">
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
            <div class="col-md-3 mb-3">
              <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="" data-allow-clear="true" data-placeholder="Term">
                <option value="">Term</option>
               
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="" data-allow-clear="true" data-placeholder="Programme">
                <option value="">Programme</option>
               
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="course_id" name="course_id" class="form-select select2" data-allow-clear="true" data-placeholder="Course" style="width:100%">
                <option value="">Course</option>
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="exam_type" name="exam_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="Exam Type">
                <option value="">Exam Type</option>
                
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="status" name="status" class="form-select select2" data-allow-clear="true" data-placeholder="Status">
                <option value="">Status</option>
                <option value="1">Running</option>
                <option value="2">Upcoming</option>
                <option value="3">Completed</option>
              </select>
            </div>
          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="javascript:void(0);" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Search</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th><input type="checkbox" name=""></th>
          <th>{{ __('adminstaticword.ExamTemplate') }} {{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
     
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>


@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.ExamTemplate')}}",
    ajaxUrl = "{{route('exam_template')}}",
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/exam_template_new.js")}}'></script>
@endsection