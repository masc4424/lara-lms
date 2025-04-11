@extends(view_teacher.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
@section('body')
@php
use Carbon\Carbon;
@endphp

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
<div class="d-flex align-items-center justify-content-between">
  <div class="d-flex align-items-center gap-1">
    <a href="{{ route('teacher.routine.completed_lesson_plan', ['routine_id' => $routine_id]) }}" class="text-black">
      <i class="ti ti-arrow-left"></i>
    </a>
    <h5 class="mb-0">
      @if(isset($assesment) && $assesment->isNotEmpty())
        {{ $assesment->first()->name }}
      @endif
    </h5>
  </div>
  <!-- <button class="btn btn-primary" id="send-reminders-btn">
    Send reminders
  </button> -->
</div>

<div class="mx-4 small text-muted">
  {{ \Carbon\Carbon::parse($routine_details->date)->format('d M, Y') }} &bull; 
  @if(isset($assesment) && $assesment->isNotEmpty())
    {{ $assesment->first()->total_marks }} Marks &bull; 
  @endif 
  <span class="text-primary" 
    data-bs-toggle="popover" data-bs-placement="right" data-bs-html="true" 
    data-bs-content="<div style='display: flex; gap: 10px;'>{{ implode('</div><div>', explode(',', $routine_details->section_names)) }}</div>" 
    data-bs-trigger="hover focus">
    <b>{{ $routine_details->section_count }} Sections</b>
  </span>
</div>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-2">
      
      @if($exam_details->result_process_status != 'c' && now() > $exam_details->end_at && $exam_details->total_student_give_exam > 0 && $result_details->total_student_result_publish == $exam_details->total_student_give_exam)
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

<div class="card mt-2">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          {{-- 
          <th>{{ __('adminstaticword.Student') }}</th>
          <th>{{ __('adminstaticword.Assignment') }}</th>
          <th>{{ __('adminstaticword.Score') }}</th>
          <th>{{ __('adminstaticword.Action') }}</th>--}}

          <th>{{ __('adminstaticword.Student') }}</th>
          <th>{{ __('adminstaticword.Assignment') }}</th>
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
    ajaxUrl = "{{ route('teacher.myclass.completed.assignment_result', ['id' => $id, 'routine_id' => $routine_id]) }}";
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/teacher/assignment_result.js")}}'></script>
@endsection