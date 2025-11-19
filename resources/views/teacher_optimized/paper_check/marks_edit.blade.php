@if(isset($student_data) && $student_data)
<form id="marksEditForm" method="POST">
  @csrf
  <input type="hidden" name="assign_exam_student_id" value="{{$student_data->assign_exam_student_id}}">
  <input type="hidden" name="examination_id" value="{{$student_data->examination_id}}">
  <input type="hidden" name="exam_configuration_id" value="{{$student_data->exam_configuration_id}}">
  <input type="hidden" name="examination_schedule_details_id" value="{{$student_data->examination_schedule_details_id ?? 0}}">
  <input type="hidden" name="registration_no" value="{{$student_data->identification_number ?? ''}}">
  <input type="hidden" name="action_type" value="c">
  
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Edit Marks</h5>
    <div class="d-flex align-items-center gap-3 text-muted small">
      <div class="text-dark">Calculated Marks - <span class="text-dark" id="calculatedMarks" data-expected-score="{{ $student_data->student_score ?? 0 }}">{{ (int)$student_data->student_score ?? 0 }}</span>/<span id="totalMarks">{{(int)$student_data->total_marks}}</span></div>
      @if($student_data->exam_method !== 'on')
      <span class="text-dark">Total Marks</span>
      <div class="d-inline-flex align-items-center">
        <input type="number" 
               class="form-control form-control-sm text-center fw-semibold" 
               id="totalMarksInput" 
               name="total_marks_input" 
               value="{{ (int)$student_data->student_score ?? 0 }}" 
               min="0" 
               max="{{(int)$student_data->total_marks}}"
               step="1"
               data-expected-score="{{ $student_data->student_score ?? 0 }}">
        <span class="text-muted">/{{(int)$student_data->total_marks}}</span>
      </div>
      @endif
    </div>
  </div>
  
  @if(isset($questions_by_section) && $questions_by_section->count() > 0)
    @php $global_question_counter = 1; @endphp
    @foreach($questions_by_section as $section_name => $questions)
    @php
      // Convert collection to array
      $questions_array = $questions->toArray();
      
      // Get max_attempt_question from first question in the group
      $max_attempt = !empty($questions_array) ? ($questions_array[0]['max_attempt_question'] ?? 0) : 0;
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
        <div class="col border p-3 text-center d-flex flex-column justify-content-center align-items-center">
          <div class="d-flex align-items-center justify-content-center mb-2">
            <strong class="me-2">Q{{$global_question_counter}}</strong>
            <input type="number"
                  class="form-control text-center marks-input w-px-75"
                  name="questions[{{$global_question_counter - 1}}][question_marks]"
                  value="{{ isset($question['marks_obtain']) && $question['marks_obtain'] !== null ? intval($question['marks_obtain']) : '' }}"
                  placeholder=""
                  min="0"
                  max="{{ $question['question_weightage'] ?? 0 }}"
                  step="1"
                  data-section="{{ $section_name }}"
                  data-max-marks="{{ $question['question_weightage'] ?? 0 }}">
            <span class="ms-1">/{{ number_format($question['question_weightage'] ?? 0, 0) }}</span>
          </div>

          <!-- Hidden fields -->
          <input type="hidden" name="questions[{{$global_question_counter - 1}}][question_id]" value="{{ $question['question_id'] ?? '' }}">
          <input type="hidden" name="questions[{{$global_question_counter - 1}}][weightage]" value="{{ $question['question_weightage'] ?? 0 }}">
          <input type="hidden" name="questions[{{$global_question_counter - 1}}][examination_configuration_details_id]" value="{{ $question['examination_configuration_details_id'] ?? '' }}">
          <input type="hidden" name="questions[{{$global_question_counter - 1}}][question_type]" value="{{ $question['question_type_id'] ?? '' }}">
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