@extends(view_student.'/layouts.master')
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
            <a href="{{ route('student.course.index') }}">
                <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow" class="me-1">
            </a>
            <h4 class="mb-0">Exit survey</h4>
        </span>
 
    </span>  
    {{-- <p class="px-3 ms-4">{{ $course_title }} &bull;  
        @if($show_exit_survey)
            <small class="text-danger">Expires on {{ date('M d, Y', strtotime($end_time)) }}</small>
        @endif
    </p> --}}

    <p class="px-3 ms-4" data-end_time="{{ \Carbon\Carbon::parse($end_time)->timezone(config('app.timezone'))->format('Y-m-d H:i:s') }}">
        {{ $course_title }} &bull;  
        @if(\Carbon\Carbon::parse($end_time)->isPast())
            <small class="text-danger countdown-text">Expired</small>
        @elseif($show_exit_survey)
            <small class="text-danger countdown-text"></small>
        @endif
    </p>

</div>
<form method="POST" action="{{ route('student.course.exit_survey', [$assign_exam_student_id]) }}">
    @csrf
    <div class="card border-1 rounded-3">
        <table class="table text-center align-middle">
            <thead>
                <tr>
                    <th class="text-start">QUESTION</th>
                    @foreach($options as $option)
                        <th>{{ $option->option_value }} ({{ $option->option_sequence }})</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($questions as $index => $question)
                    <tr>
                        <td class="text-start">{!! strip_tags($question->question_txt) !!}</td>
                        @foreach($options as $option)
                        <td>
                            <input type="radio"
                                name="answers[{{ $question->student_examination_id }}]"
                                value="{{ $option->course_survey_answer_id }}"
                            >
                        </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if(!$is_expired)
    <div class="d-flex justify-content-end mt-4">
        <a href="" type="button" class="btn btn-outline-primary me-2">Reset</a>
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
    @endif
</form>
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/student/exit_survey.js")}}'></script>
<script src='{{asset(theme."assets/page/student/exit_survey_reverse_countdown.js")}}'></script>
@endsection
