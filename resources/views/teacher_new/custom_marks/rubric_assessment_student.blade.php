@extends(view_teacher.'/layouts.master')
@section('title', __('adminstaticword.custommarks'))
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
@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
 
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif
<div>
  <div class="d-flex justify-content-between gap-4 mb-3">
    <div>
      <div class="d-flex justify-content-start gap-2">
        <a href="{{route('teacher.custom-marks.assessment', ['cid' => $cid, 'mshid' => $mshid])}}">
          <i class="fa fa-arrow-left my-2 text-muted"></i> 
        </a>
        <div class="">
          <h4 class="mb-0">{{ $custom_name }}</h4>
          <small class="text-muted">{{$course_title}}</small>
        </div>
      </div>
    </div>
    <div class="d-flex gap-3">
      @if(permissionCheck(['under_development','All Permission']))
        <div>
          <select id="section_id" name="section_id" class="form-select select2 filter_data" 
                  data-allow-clear="true" 
                  data-placeholder="Select a section" 
                  data-next-url="{{route('ajax.getStudentBySection')}}" 
                  data-next-id="student_id">
              <option value="">Select a section</option>
              @foreach($sections as $section)
                  <option value="{{$section->section_id}}" {{ $selectedSectionId == $section->section_id ? 'selected' : '' }}>
                      {{$section->name}}
                  </option>
              @endforeach
          </select>
        </div>
      @endif
      @if(permissionCheck(['teacher_custom_marks_bulk_upload','All Permission']))
        <a href="javascript:(0)" class="btn btn-primary waves-effect waves-light h-75"><i class="ti ti-upload me-1"></i> {{ __('adminstaticword.Bulk') }} upload marks</a>
      @endif
    </div>
  </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row mb-3 align-items-center justify-content-between">
            <div class="col-md-3">
                <label>
                    Show
                    <select class="form-select form-select-sm w-auto d-inline mx-1" id="customTable_length">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                    entries
                </label>
            </div>
            <div class="col-md-3">
                <input type="search" class="form-control form-control-sm" placeholder="Search students here" id="customTable_search">
            </div>
        </div>
        <div class="table-responsive border">
            <table class="table text-center align-middle" id="customTable">
                <thead class="">
                    <tr>
                        <th>Student</th>
                        @foreach($rubrics as $rubric)
                        <th>
                            <a href="javascript:void(0)"
                            class="rubric-heading side_modal_open" 
                            data-action="{{route('teacher.rubric_details')}}"
                            data-rubric-id="{{ $rubric->rubric_id }}" 
                            data-marking-scheme-id="{{ $msid }}" 
                            data-course-title="{{ $course_title }}"
                            data-custom-name="{{ $custom_name }}">
                                {{ $rubric->name }} ({{ formatNumber($rubric->points) }})
                            </a>
                        </th>
                        @endforeach
                        <th>Score</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($gd_student_list as $user_id => $student_group)
                   
                    <tr>
                        <td>{{ $student_group->student_name }}</td>
                        @foreach($rubrics as $rubric)
                        
                        <td>
                            <select class="form-select form-select-sm rubric-score-select" 
                                    data-student-id="{{ $student_group->id }}" 
                                    data-rubric-id="{{ $rubric->rubric_id }}"
                                    name="rubric_score[{{ $student_group->id }}][{{ $rubric->rubric_id }}]">
                                <option value="">Select Indicator</option>
                                @foreach($indicators as $indicator_key => $indicator_value)
                                <option value="{{$indicator_value->gc_marking_scheme_custom_marks_indicators_id}}"
                                @if(isset($student_rubric_selections[$student_group->id][$rubric->rubric_id]))
                                    {{$student_rubric_selections[$student_group->id][$rubric->rubric_id]->gc_marking_scheme_custom_marks_indicators_id==$indicator_value->gc_marking_scheme_custom_marks_indicators_id ? "selected" : ""}}
                                @endif   
                                    >{{$indicator_value->name}}</option>
                                
                                @endforeach
                            </select>
                        </td>
                        @endforeach
                        <td class="student-total-score" data-student-id="{{ $student_group->id }}">-</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end align-items-center mt-3">
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled"><a class="page-link" href="#"><i class="ti ti-chevron-left"></i></a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#"><i class="ti ti-chevron-right"></i></a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<form action="{{ route('teacher.custom-marks.submit_rubric_assessment', ['cid' => $cid, 'mshid' => $mshid, 'msid' => $msid]) }}" method="POST" id="rubric-final-submit-form">
  @csrf
  <input type="hidden" name="form_type" id="form_type" value="submit">

  <div class="d-flex justify-content-end align-items-center mt-3">
      <div>
          <input type="hidden" name="section_id" value="{{ $selectedSectionId }}">
          <button class="btn btn-label-danger" type="button" id="cancel-rubric-btn">Cancel</button>
          <button class="btn btn-primary" type="submit">Submit</button>
      </div>
  </div>
</form>

@endsection
@push('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush
@section('scripts')
<script>
    var ajaxUrl = "{{ route('teacher.custom-marks.rubric_assessment_student', ['cid' => $cid, 'mshid' => $mshid, 'msid' => $msid]) }}";
    var submitUrl = "{{ route('teacher.custom-marks.submit_rubric_assessment', ['cid' => $cid, 'mshid' => $mshid, 'msid' => $msid]) }}"
</script>
<script src='{{asset(theme."assets/page/teacher/rubric_assessment_student.js")}}'></script>

<!-- <script>
$(document).ready(function() {
    // Calculate total score when rubric score changes
    $('.rubric-score-select').on('change', function() {
        var studentId = $(this).data('student-id');
        var totalScore = 0;
        
        // Calculate total for this student
        $(`select[data-student-id="${studentId}"]`).each(function() {
            var selectedOption = $(this).find('option:selected');
            var points = parseFloat(selectedOption.data('points')) || 0;
            totalScore += points;
        });
        
        // Update total score display
        $(`.student-total-score[data-student-id="${studentId}"]`).text(totalScore.toFixed(2));
    });
});
</script> -->
@endsection