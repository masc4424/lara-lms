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
        <a href="{{route('teacher.custom-marks.assessment', ['cid' => $cid, 'mshid' => $mshid, 'sid' => $sid, 'up_id' => $up_id])}}">
          <i class="fa fa-arrow-left my-2 text-muted"></i> 
        </a>
        <div class="">
          <h4 class="mb-0">{{ $custom_name }}</h4>
          <small class="text-muted">{{$course_title}}</small>
        </div>
      </div>
    </div>
    <div class="d-flex gap-3">
        <div>
          @if(!empty($active_section->section_id))
          <select id="course_section" class="form-select select2" data-allow-clear="false" data-placeholder="">
            @foreach($course_sections as $key => $course_user)
            <option 
              value="{{route('teacher.custom-marks.rubric_assessment_student', [$cid, $mshid, $msid, $course_user->section_id, $course_user->university_program_id])}}" 
              @if($active_section->section_id == $course_user->section_id && $active_section->university_program_id == $course_user->university_program_id) 
                selected      
              @endif>
              {{$course_user->name}} - {{$course_user->section_name}} ({{(int)$course_user->total_student}})
            </option>
            @endforeach
          </select>
          @endif
        </div>
      @if(permissionCheck(['teacher_custom_marks_bulk_upload','All Permission']))
        <a href="javascript:(0)" class="btn btn-primary waves-effect waves-light h-75"><i class="ti ti-upload me-1"></i> {{ __('adminstaticword.Bulk') }} upload marks</a>
      @endif
    </div>
  </div>
</div>

<div class="card">
    <div class="card-body">
        
        <div class="table-responsive border">
            <table class="table text-center align-middle datatables-basic" id="customTable">
                <thead class="text-center">
                    <tr>
                        <th class="text-center">Student</th>
                        @foreach($rubrics as $rubric)
                        <th class="text-center">
                            <a href="javascript:void(0)"
                            class="rubric-heading side_modal_open" 
                            data-action="{{route('teacher.rubric_details', ['cid' => $cid, 'mshid' => $mshid, 'msid' => $msid])}}"
                            data-rubric-id="{{ $rubric->rubric_id }}" 
                            data-marking-scheme-id="{{ $msid }}" 
                            data-course-title="{{ $course_title }}"
                            data-custom-name="{{ $custom_name }}">
                                {{ $rubric->name }} ({{ formatNumber($rubric->points) }})
                            </a>
                        </th>
                        @endforeach
                        <th class="text-center">Score</th>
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
        
    </div>
</div>

<form action="{{ route('teacher.custom-marks.submit_rubric_assessment', ['cid' => $cid, 'mshid' => $mshid, 'msid' => $msid, 'sid' => $sid, 'up_id' => $up_id]) }}" method="POST" id="rubric-final-submit-form">
  @csrf
  <input type="hidden" name="form_type" id="form_type" value="submit">

  <div class="d-flex justify-content-end align-items-center mt-3">
      <div>
          <input type="hidden" name="section_id" value="{{ $selectedSectionId }}">
          <input type="hidden" name="university_program_id" value="{{ $selectedUniversityProgramId }}">
          <button class="btn btn-label-danger" type="button" id="cancel-rubric-btn">Clear</button>
          @if(permissionCheck(['teacher_custom_marks_publish','All Permission']))
            <button class="btn btn-primary" type="submit">Publish</button>
          @endif
      </div>
  </div>
</form>



@endsection
@push('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush
@section('scripts')
<script>
    var ajaxUrl = "{{ route('teacher.custom-marks.rubric_assessment_student', ['cid' => $cid, 'mshid' => $mshid, 'msid' => $msid, 'sid' => $sid, 'up_id' => $up_id]) }}";
    var submitUrl = "{{ route('teacher.custom-marks.submit_rubric_assessment', ['cid' => $cid, 'mshid' => $mshid, 'msid' => $msid, 'sid' => $sid, 'up_id' => $up_id]) }}"
</script>
<script src='{{asset(theme."assets/page/teacher/rubric_assessment_student.js")}}'></script>

@endsection