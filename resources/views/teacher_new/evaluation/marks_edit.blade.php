@if(isset($student_data) && $student_data)
@php
  $calc_total = 0;
  
  if(isset($questions_by_section) && $questions_by_section->count() > 0) {
    /*foreach($questions_by_section as $questions) {
      $arr = $questions->toArray();
      $max = $arr[0]['max_attempt_question'] ?? 0;
      
      usort($arr, fn($a, $b) => $b['question_weightage'] <=> $a['question_weightage']);
      
      foreach(array_slice($arr, 0, $max) as $q) {
        $calc_total += $q['question_weightage'];
      }
    }*/
    foreach($questions_by_section as $questions) {
      $arr = $questions->toArray();
      foreach($arr as $q) {
        $calc_total += $q['question_weightage'];
      }
    }
  }
  
  $display_total_marks = $student_data->total_marks ?: $calc_total;
@endphp
<form id="marksEditForm" method="POST">
  @csrf
  <input type="hidden" name="assign_exam_student_id" value="{{$student_data->assign_exam_student_id}}">
  <input type="hidden" name="examination_id" value="{{$student_data->examination_id}}">
  <input type="hidden" name="exam_configuration_id" value="{{$student_data->exam_configuration_id}}">
  <input type="hidden" name="examination_schedule_details_id" value="{{$student_data->examination_schedule_details_id ?? 0}}">
  <input type="hidden" name="registration_no" value="{{$student_data->registration_no ?? ''}}">
  <input type="hidden" name="action_type" value="c">
  <input type="hidden" name="assign_exam_teacher_student_id" value="{{$assign_exam_teacher_student_id}}">
  <input type="hidden" name="current_role_id" value="{{$current_role_id}}">
  
  <!-- <div class="d-flex justify-content-between align-items-center mb-3">
    <p>Registration No.: {{$student_data->registration_no ?? ''}}</p>
    <h5 class="fw-bold mb-0">Edit Marks</h5>
    <div class="d-flex align-items-center gap-3 text-muted small">
      <div class="text-dark">Calculated Marks - <span class="text-dark" id="calculatedMarks" data-expected-score="{{ $student_data->student_score ?? 0 }}">{{ (int)$student_data->student_score ?? 0 }}</span>/<span id="totalMarks">{{ (int)$display_total_marks }}</span></div>
    </div>
  </div> -->
  
  @if(isset($questions_by_section) && $questions_by_section->count() > 0)
    @php $global_question_counter = 0; @endphp
    @foreach($questions_by_section as $section_name => $questions)
    @php
      $questions_array = $questions->toArray();
      $max_attempt = !empty($questions_array) ? $questions_array[0]['max_attempt_question'] : 0;
    @endphp
    
    <div class="border mb-4" data-section="{{$section_name}}" data-max-attempt="{{$max_attempt}}">
      <div class="border-bottom p-2 text-center fw-bold text-uppercase">
        {{$section_name}}
        <small class="text-muted d-block">
          (Maximum {{$max_attempt}} questions to be evaluated)
        </small>
        <div class="validation-message text-danger small" style="display: none;"></div>
      </div>
      
      @php
        $chunks = array_chunk($questions_array, 5);
      @endphp

      @foreach($chunks as $chunk)
      <div class="row row-cols-5 g-0">
        @foreach($chunk as $index => $question)
        @php
          $question_index = $global_question_counter;
          $display_number = $global_question_counter + 1;
        @endphp
        <div class="col border p-3 text-center d-flex flex-column justify-content-center align-items-center @if($question['marks_obtain'] !== null) border-primary bg-light @endif">
          <div class="d-flex align-items-center justify-content-center mb-2">
            <strong class="me-2">Q{{$display_number}}</strong>
            <input type="number"
                  class="form-control text-center marks-input w-px-75"
                  name="questions[{{$question_index}}][question_marks]"
                  value="{{ $question['marks_obtain'] !== null ? intval($question['marks_obtain']) : '' }}"
                  placeholder=""
                  min="0"
                  max="{{ $question['question_weightage'] }}"
                  step="1"
                  data-section="{{ $section_name }}"
                  data-max-marks="{{ $question['question_weightage'] }}">
            <span class="ms-1">/{{ number_format($question['question_weightage'], 0) }}</span>
          </div>

          <!-- Hidden fields for question {{$question_index}} -->
          <input type="hidden" name="questions[{{$question_index}}][question_id]" value="{{ $question['question_id'] }}">
          <input type="hidden" name="questions[{{$question_index}}][weightage]" value="{{ $question['question_weightage'] }}">
          <input type="hidden" name="questions[{{$question_index}}][examination_configuration_details_id]" value="{{ $question['examination_configuration_details_id'] }}">
          <input type="hidden" name="questions[{{$question_index}}][question_type]" value="{{ $question['question_type_id'] }}">
          <input type="hidden" name="questions[{{$question_index}}][examination_question_id]" value="{{ $question['examination_question_id'] ?? '' }}">
        </div>
        @php $global_question_counter++; @endphp
        @endforeach
      </div>
      @endforeach
    </div>
    @endforeach
  @else
    <div class="alert alert-info">No questions found for this student.</div>
  @endif
</form>

@else
<div class="alert alert-danger">Student data not found.</div>
@endif