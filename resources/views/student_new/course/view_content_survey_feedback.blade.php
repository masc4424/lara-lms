@extends(view_student.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('student.course.index')}}">{{__('adminstaticword.Course')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('student.course.content',$row->id)}}">{{$row->title}}</a>
</li>
@endsection
@section('hasCollapsedMenu', 'layout-menu-collapsed')
@section('title', $title)
@section('body')

@php
  $survey_expiration_info = null;
  if(isset($examData)) {
      $now = \Carbon\Carbon::now();
      
      // Check if survey is completed - don't show anything for completed surveys
      if (!$examData->end_at) {
          
          if ($examData->start_time && $examData->end_time) {
              $start_time = \Carbon\Carbon::parse($examData->start_time);
              $end_time = \Carbon\Carbon::parse($examData->end_time);
              
              if ($start_time->greaterThan($now)) {
                  // Survey hasn't started yet - show "publishing in"
                  $days_left = $now->diffInDays($start_time);
                  $hours_left = $now->diffInHours($start_time) % 24;
                  $minutes_left = $now->diffInMinutes($start_time) % 60;
                  
                  $message = 'Publishing in ';
                  if ($days_left > 0) {
                      $message .= $days_left . 'd:' . $hours_left . 'h:' . $minutes_left . 'm';
                  } elseif ($hours_left > 0) {
                      $message .= $hours_left . 'h:' . $minutes_left . 'm';
                  } else {
                      $message .= $minutes_left . 'm';
                  }
                  
                  $survey_expiration_info = [
                      'status' => 'upcoming',
                      'message' => $message,
                      'class' => 'btn-label-info'
                  ];
              } elseif ($end_time->lessThanOrEqualTo($now)) {
                  // Survey is expired
                  $survey_expiration_info = [
                      'status' => 'expired',
                      'message' => 'Expired',
                      'class' => 'btn-label-danger'
                  ];
              } else {
                  // Survey is ongoing - show "expires in"
                  $days_left = $now->diffInDays($end_time);
                  $hours_left = $now->diffInHours($end_time) % 24;
                  $minutes_left = $now->diffInMinutes($end_time) % 60;
                  
                  $message = 'Expires in ';
                  if ($days_left > 0) {
                      $message .= $days_left . 'd:' . $hours_left . 'h:' . $minutes_left . 'm';
                  } elseif ($hours_left > 0) {
                      $message .= $hours_left . 'h:' . $minutes_left . 'm';
                  } else {
                      $message .= $minutes_left . 'm';
                  }
                  
                  $survey_expiration_info = [
                      'status' => 'active',
                      'message' => $message,
                      'class' => $days_left <= 1 ? 'btn-label-warning' : 'btn-label-primary'
                  ];
              }
          }
      }
  }
@endphp

<div class="row invoice-preview mt-3 scorm-container">
  <div class="col-9 mb-md-0 p-0">
    <div class=" invoice-preview-card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="d-flex">
            <div class="w-px-30"><a href="{{route('student.course.content',$row->id)}}"><i class="ti ti-arrow-left ti-sm me-2"></i></a></div>
            <div><h5>{{$course_structure_content_session->media_title}}
              @if($survey_expiration_info)
                  <span class="btn btn-sm {{$survey_expiration_info['class']}} ms-2">{{$survey_expiration_info['message']}}</span>
              @endif
            </h5></div>
          </div>
          <div style="width:160px; text-align:right">{!!$content_navigation!!}</div>
        </div>
        
        @if(isset($survey_error))
          <div class="alert alert-danger mt-4">
            {{ $survey_error }}
          </div>
        @elseif(isset($is_completed) && $is_completed)
          <div class="card text-center mt-3">
            <div class="card-body d-flex flex-column align-items-center justify-content-center pb-2">
                
                <img src="{{ asset('images/discussion/survey_complete.svg') }}" alt="survey_complete" class="img-fluid mb-4" >
                <h6><img src="{{ asset('images/discussion/done.svg') }}" alt="survey_complete" class="img-fluid me-1" >Your response has been recorded on {{ date('M d, Y', strtotime($assign_exam_student->end_at)) }}</h6>
                <table class="table table-bordered text-center align-middle mt-4 mb-4">
                    <thead>
                        <tr>
                            <th class="text-start">QUESTION</th>
                            @if(isset($options))
                              @foreach($options as $option)
                                  <th>{{ $option->option_value }} ({{ $option->option_sequence }})</th>
                              @endforeach
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($questions))
                          @foreach($questions as $index => $question)
                              <tr>
                                  <td class="text-start">{!! strip_tags($question->question_txt) !!}</td>
                                  @foreach($options as $option)
                                  <td>
                                      <input type="radio"
                                          name="answers[{{ $question->student_examination_id }}]"
                                          value="{{ $option->course_survey_answer_id }}"
                                          {{ $question->course_survey_answer_id == $option->course_survey_answer_id ? 'checked' : '' }}
                                          disabled
                                      >
                                  </td>
                                  @endforeach
                              </tr>
                          @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
          </div>
        @elseif(isset($assign_exam_student_id))
          <form method="POST" action="{{ route('student.course.survey', [$assign_exam_student_id]) }}">
            @csrf

            @if(isset($questions))
              @foreach($questions as $index => $question)
                <div class="card mb-3 p-3 border rounded">
                  <label class="form-label fw-semibold mb-2">
                    {{ $question->question_txt }}
                    @if($question->is_required)
                      <span class="text-danger">*</span>
                    @endif
                  </label>

                  <div class="d-flex flex-wrap gap-3 mb-3">
                    @foreach($options as $option)
                      <div class="form-check">
                        <input class="form-check-input"
                          type="radio"
                          name="answers[{{ $question->student_examination_id }}]"
                          id="q{{ $index }}_opt{{ $option->course_survey_answer_id }}"
                          value="{{ $option->course_survey_answer_id }}"
                          {{ $question->ans1 == $option->question_option_id ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="q{{ $index }}_opt{{ $option->course_survey_answer_id }}">
                          {{ $option->option_value }}
                        </label>
                      </div>
                    @endforeach
                  </div>

                  <div>
                    <label class="form-label text-muted">Comment</label>
                    <textarea class="form-control" name="comment[{{ $question->student_examination_id }}]" rows="2" placeholder="Write your comment" ></textarea>
                  </div>
                </div>
              @endforeach
            @endif

            @if(!$is_expired && !$is_upcoming)
              <div class="d-flex justify-content-end mt-4 gap-2">
                <a href="{{ route('student.course.view_content', [$course->id, $course_structure_content_session_id]) }}" class="btn btn-outline-primary">Clear Form</a>
                <button type="submit" class="btn btn-primary">Submit</button>
              </div>
            @endif
          </form>
        @endif

      </div>
    </div>
   
  </div>
  <div class="col-3">
    <div class="accordion stick-top accordion-bordered course-content-fixed" id="collapse0">
      {!!$structure_hierarchy!!}      
    </div>
  </div>
</div>
@endsection