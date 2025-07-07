@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
@endsection
@section('title',$exam_details->name)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
@endsection
@section('body')
<style>
#uploadedAvatar {
    height:20px;
    width:20px;
  }
</style>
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
    <div class="d-flex align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-2">
      <div>
        <h5 class="card-header">{{$exam_details->name}}</h5>
        <p class="text-muted mt-1">{{$exam_details->title}} <i class="ti ti-point-filled fs-tiny"></i> {{(int)$exam_details->total_marks}} Marks <i class="ti ti-point-filled fs-tiny"></i> Published {{ \Carbon\Carbon::parse($exam_details->start_time)->diffForHumans() }}</p>
      </div>
      
      <div><span class="badge bg-label-warning">{{$result_details->total_student_result_publish}}/{{$exam_details->total_student}} Marked</span></div>
      @if($exam_details->result_process_status != 'c' && now() > $exam_details->end_time && $exam_details->total_student_give_exam > 0 && $result_details->total_student_result_publish == $exam_details->total_student_give_exam)
      <div>
        <form method="post" action="{{route('teacher.assignments.publish_result')}}">
          {{csrf_field()}}
          <input type="hidden" name="examination_id" value="{{$exam_details->examination_id}}"/>
          <button type="submit" class="btn btn-success">Publish result</button>
        </form>
      </div>
      @elseif($exam_details->result_process_status != 'c')
      
      <div><button class="btn btn-secondary"><i class="ti ti-info-circle ti-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Ummarked assignments found" data-bs-original-title="Ummarked assignments found"></i> Publish result</button></div>
      @endif
    </div>
  </div>
</div>

<div class="row justify-content-center1">
  <div class="col-md-2 mb-4">
    <select id="sort_by" name="sort_by" class="form-select select2 search-data" data-allow-clear="true" data-placeholder="Sort By" disabled="disabled">
      <option value="">Sort By</option>
      <option value="name_asc">Name -- A to Z</option>
      <option value="name_desc">Name -- Z to A</option>
      <option value="score_asc">Score -- Low to High</option>
      <option value="score_desc">Score -- High to Low</option>
    </select>
  </div>
  <div class="col-md-2 mb-4">
    <select id="section" name="section" class="form-select select2 search-data" data-allow-clear="true" data-placeholder="Section (All)" disabled="disabled">
      <option value="">Section (All)</option>
      @foreach($sections as $section)
      <option value="{{$section->section_id}}">{{$section->name}}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-2 mb-4">
    <select id="status" name="status" class="form-select select2 search-data" data-allow-clear="true" data-placeholder="Status" disabled="disabled">
      <option value="">Status</option>
      <option value="m">Marked</option>
      <option value="um">Unmarked</option>
      <option value="im">In Progress</option>
      <option value="ns">Not Submitted</option>
    </select>
  </div>
</div>

<div class="btn-group" role="group" aria-label="Basic example">
  <a type="button" class="btn btn-label-primary waves-effect" href="{{route('checkIndividualPaper.live',[$exam_details->exam_type,$id,$slot_invigilator_id])}}">Check Papers</a>
  <button type="button" class="btn btn-primary waves-effect">Question Level</button>
</div>

<form id="validation-form-1" class="g-3" method="post" enctype="multipart/form-data" action="{{route('saveBulkPapers.live',[$exam_details->exam_type,$id])}}">
  {{ csrf_field() }}
  <div class="card mt-3">
    <div class="card-datatable">
      <table class="datatables-basic table table-responsive text-nowrap"  data-cancel-button="{{route('checkBulkPapers.live',[$exam_details->exam_type,$id])}}">
        <thead>
          <tr>  
            <th>STUDENT</th>
            <th>TOTAL</th>
            <th>{{ __('adminstaticword.Calculated') }}</th>
            @foreach($questions as $key => $question)
            <th>
              <a href="javascript:void(0);" class="view-question" data-title="Question {{$key+1}}" data-route="{{route('ajax.getQuestion',$question->question_id)}}">Q{{$key+1}}</a>
            </th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @foreach($students_given_exam as $key => $value)
          <tr>
            <td>
              <input type="hidden" name="student_marks[{{$key}}][examination_id]" value="{{$value['examination_id']}}" />
              <input type="hidden" name="student_marks[{{$key}}][assign_exam_student_id]" value="{{$value['assign_exam_student_id']}}" />
              <input type="hidden" name="student_marks[{{$key}}][exam_configuration_id]" value="{{$value['exam_configuration_id']}}" />
              <input type="hidden" name="student_marks[{{$key}}][student_id]" value="{{$value['student_id']}}" />
              <div class="d-flex align-items-center">
                @if(!empty($value['student_image']) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$value['student_image']))
                  <img src="{{AWS_PATH_SHOW}}/profile_img/{{$value['student_image']}}" alt="user-avatar" class="rounded-circle me-2"  width="32" height="32">
                @else
                <img src="{{ Avatar::create($value['student_name'])->toBase64() }}" alt="user-avatar" class="rounded-circle me-2"  width="32" height="32">
                @endif
                <div>
                  <strong>{{$value['student_name']}}</strong><br>
                  <small class="text-muted">{{$value['student_unique_id']}}</small>
                </div>
              </div>
            </td>
            <td>
              <div class="input-group w-px-150">
                <input type="number" class="form-control form-control-sm border-end-0 total-marks-input w-px-75" data-id="{{$value['assign_exam_student_id']}}" value="{{formatNumber($value['total_marks_obtain'])}}"  step="any" min="0" max="{{formatNumber($value['total_question_weightage'])}}" placeholder="0">
                <span class="input-group-text text-black total-marks-input-txt"  data-id="{{$value['assign_exam_student_id']}}">/{{formatNumber($value['total_question_weightage'])}}</span>
              </div>
            </td>
            <td><span class="calculated-marks-input"  data-id="{{$value['assign_exam_student_id']}}">{{formatNumber($value['total_marks_obtain'])}}</span> /{{formatNumber($value['total_question_weightage'])}}</td>
            @foreach($questions as $key2 => $question)
            @php $examination_configuration_details_id = 'examination_configuration_details_id_'.$question->question_id; $marks_obtain = 'marks_obtain_'.$question->question_id; $question_weightage = 'question_weightage_'.$question->question_id; @endphp
            <td>
              <input type="hidden" name="student_marks[{{$key}}][questions][{{$key2}}][examination_configuration_details_id]" value="{{$value[$examination_configuration_details_id]}}" />
              <input type="hidden" name="student_marks[{{$key}}][questions][{{$key2}}][question_id]" value="{{$question->question_id}}" />
              <input type="hidden" name="student_marks[{{$key}}][questions][{{$key2}}][question_type]" value="{{$question->question_type_id}}" />
              <input type="hidden" name="student_marks[{{$key}}][questions][{{$key2}}][question_weightage]" value="{{$value[$question_weightage]}}" />
              <div class="input-group w-px-150">
                <input type="number" class="form-control form-control-sm border-end-0 marks-input w-px-75" name="student_marks[{{$key}}][questions][{{$key2}}][question_marks]" data-id="{{$value['assign_exam_student_id']}}" value="{{formatNumber($value[$marks_obtain])}}" step="any" min="0" max="{{formatNumber($value[$question_weightage])}}" placeholder="0">
                <span class="input-group-text">/{{formatNumber($value[$question_weightage])}}</span>
              </div>
            </td>
            @endforeach
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</form>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/pickr/pickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script>
var page = "{{__('adminstaticword.Examination')}}",
    ajaxUrl = "{{route('teacher.assignments.student_summary',$id)}}",
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/check_bulk_papers_edit_live.js?v=".time())}}'></script>
@endsection