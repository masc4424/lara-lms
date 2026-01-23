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
       {{-- <p class="text-muted mt-1">{{$exam_details->title}} <i class="ti ti-point-filled fs-tiny"></i> {{(int)$exam_details->total_marks}} Marks <i class="ti ti-point-filled fs-tiny"></i> Published {{ \Carbon\Carbon::parse($exam_details->start_time)->diffForHumans() }}</p> --}}
       @if($exam_details->result_process_status == 'c')
          <p class="text-muted mt-1">
              {{$exam_details->title}} 
              <i class="ti ti-point-filled fs-tiny"></i> 
              {{ (int)$exam_details->total_marks }} Marks 
              <i class="ti ti-point-filled fs-tiny"></i> 
              Published {{ \Carbon\Carbon::parse($exam_details->start_time)->diffForHumans() }}
          </p>
      @elseif($exam_details->result_process_status == 'p')
          <p class="text-muted mt-1">In Progress</p>
      @else
          <p class="text-muted mt-1">Not Published</p>
      @endif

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

<div class="btn-group" role="group" aria-label="Basic example">
  <a type="button" class="btn btn-label-primary waves-effect" href="{{route('admin.checkIndividualPaper',[$exam_details->exam_type,$id])}}">Check Papers</a>
  <button type="button" class="btn btn-primary waves-effect">Question Level</button>
</div>

{{-- <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('admin.marks_edit')}}" data-title="">
  POP UP
</a> --}}

<div class="card mt-3">
  <div class="card-datatable table-responsive text-nowrap">
    <table class="datatables-basic table" data-edit-button="{{route('admin.checkEditBulkPapers',[$exam_details->exam_type,$id])}}">
      <thead>
        @if(isset($question_groups) && !empty($question_groups) && count($question_groups) > 0)
        @php $hasValidGroups = false; @endphp
        @foreach($question_groups as $qg)
          @if(!empty($qg->group_name))
            @php $hasValidGroups = true; @endphp
            @break
          @endif
        @endforeach
        @if($hasValidGroups)
        <tr>
          <th class="border-1 border-bottom-0"></th>
          <th class="border-1 border-bottom-0"></th>
          @foreach($question_groups as $qg)
          <th class="border-1 border-bottom-0 text-center" colspan="{{$qg->total_number_question}}"  data-max-attempt-questions="{{$qg->max_attempt_question}}">{{$qg->group_name}}</th>
          @endforeach
        </tr>
        @endif
        @endif
        <tr>
          <th class="border-1 border-bottom-0">STUDENT</th>
          <th class="border-1 border-bottom-0">TOTAL</th>
          @foreach($questions as $key => $question)
          <th class="border-bottom-0 border-1">
            <a href="javascript:void(0);" class="view-question-bulk" data-title="Question {{$key+1}}" data-route="{{route('ajax.getQuestion',$question->question_id)}}" data-route-question="{{route('ajax.getQuestionforevaluation',$question->question_id)}}">Q{{$key+1}}</a>
          </th>
          @endforeach
        </tr>
      </thead>
      <tbody>
        @foreach($students_given_exam as $key => $value)
        <tr>
          <td class="border-1 border-top-0">
            <div class="align-items-center align-items-lg-start d-flex justify-content-between">
              <div class="d-flex align-items-center">
                @if(!empty($value['student_image']) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$value['student_image']))
                  <img src="{{App\Helpers\ImageHelper::file_get_path('profile_img/'.$value['student_image'])}}" alt="user-avatar" class="rounded-circle me-2"  width="32" height="32">
                @else
                <img src="{{ Avatar::create($value['student_name'])->toBase64() }}" alt="user-avatar" class="rounded-circle me-2"  width="32" height="32">
                @endif
                <div>
                  <strong>{{$value['student_name']}}</strong>
                  <br>
                  <small class="text-muted">{{$value['student_id']}}</small>
                </div>
              </div>
                <a href="javascript:void(0);" class="form-open" 
                   data-action="{{route('admin.marks_edit', $value['assign_exam_student_id'])}}" 
                   data-title="Edit Marks - {{$value['student_name']}}"
                   data-exam="{{$exam_details->name}}">
                  <i class="ti ti-edit me-sm-1"></i>
                </a>
            </div>
          </td>
          <td class="border-1 border-top-0">{{formatNumber($value['total_marks_obtain'])}}/{{formatNumber($value['total_question_weightage'])}}</td>
          @foreach($questions as $key => $question)
          @php $marks_obtain = 'marks_obtain_'.$question->question_id; $question_weightage = 'question_weightage_'.$question->question_id; @endphp
          <td class="border-1 border-top-0">{{formatNumber($value[$marks_obtain])}}/{{formatNumber($value[$question_weightage])}}</td>
          @endforeach
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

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
    ajaxUrl = "{{route('admin.assignments.student_summary',$id)}}",
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/admin_check_bulk_papers.js?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/admin_check_bulk_papers_ind_edit.js?v=".time())}}'></script>
@endsection