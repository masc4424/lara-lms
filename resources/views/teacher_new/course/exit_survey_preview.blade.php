@extends(view_teacher.'/layouts.master')
{{-- @section('title', $title) --}}
@section('parent_url', route('teacher.course.index'))
@section('parent_title', __('adminstaticword.Course'))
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

<div class="mb-3">
    <span class="text-body d-flex justify-content-between">
        <span class="d-flex gap-3">
            <a href="{{ route('teacher.course.index') }}">
                <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow" class="">
            </a>
            <h4 class="mb-0">Preview</h4>
        </span>
        <span class="mt-2">
            @if(count($questions) > 0)
                @if(permissionCheck(['teacher_view_exit_survey_response','All Permission'])) 
                    <a href="{{ route('teacher.course.exit_survey_view_response', $course_survey_headerModel->course_survey_header_id) }}" class="bg-label-success p-2 rounded-2 me-3">
                        <i class="ti ti-hand-move me-1"></i><small>View Responses</small>
                    </a>
                @endif
            @endif
            @if(isset($survey) && isset($survey->course_survey_id))
                @if(permissionCheck(['teacher_exit_survey_preview','All Permission'])) 
                    <a href="{{ route('teacher.course.exit_survey_add_question', $course_survey_headerModel->course_survey_header_id) }}" class="bg-label-primary p-2 rounded-2">
                        <i class="ti ti-notes me-1"></i><small>Switch to survey</small>
                    </a>
                @endif
            @endif
        </span>
    </span>  
    <p class="px-4 ms-3"><small>Exit Survey ( {{ $course->title }}  )</small></p>
</div>
@if(count($questions) > 0)
    <div class="card border-1">
            <table class="table text-center align-middle">
                <thead>
                    <tr>
                        <th class="text-start">QUESTION</th>
                        @foreach($answers as $answer)
                            <th>{{ strtoupper($answer->answer ?? $answer->label ?? '') }} ({{ $answer->weightage ?? $answer->value ?? '' }})</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($questions as $index => $question)
                        <tr>
                            <td class="text-start">{{ $question->question }}</td>
                            @foreach($answers as $answer)
                                <td><input type="radio" name="q{{ $index + 1 }}" value="{{ $answer->weightage ?? $answer->value ?? '' }}"></td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
    </div>
@else
     <div class="card rounded-3">
        <div class="p-4 text-danger">
            <p class="mb-0"><b>No questions added yet</b></p>
        </div>
     </div>
@endif

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/teacher/exit_survey_setting.js")}}'></script>
@endsection
