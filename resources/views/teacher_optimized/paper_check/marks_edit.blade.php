@if(isset($student_data) && $student_data)
<form id="marksEditForm" method="POST">
  @csrf
  <input type="hidden" name="assign_exam_student_id" value="{{$student_data->assign_exam_student_id}}">
  <input type="hidden" name="examination_id" value="{{$student_data->examination_id}}">
  <input type="hidden" name="exam_configuration_id" value="{{$student_data->exam_configuration_id}}">
  <input type="hidden" name="student_id" value="{{$student_data->student_id}}">
  
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Edit Marks</h5>
    <div class="d-flex align-items-center gap-3 text-muted small">
      <div class="text-dark">Calculated Marks - <span class="text-dark">80/90</span></div>
      <span class="text-dark">Total Marks</span>
      <div class="border rounded px-3 py-1 d-inline-flex align-items-center">
        <span class="fw-semibold me-1 text-dark">74</span>
        <span class="text-muted">/80</span>
      </div>
    </div>
  </div>

  @if(isset($questions_by_section) && $questions_by_section->count() > 0)
    @php $global_question_counter = 1; @endphp
    @foreach($questions_by_section as $section_name => $questions)
    <div class="border border-bottom-0">    
      <div class="row g-0 border-0 border-bottom">
        <div class="col-12 text-center text-uppercase fw-semibold py-2 border-end border-start">
          {{$section_name}}
        </div>
      </div>

      @php 
        $questions_array = $questions->toArray();
        $chunks = array_chunk($questions_array, 5);
      @endphp
      
      @foreach($chunks as $chunk)
      <div class="row g-0">
        @foreach($chunk as $index => $question)
        <div class="align-items-center border border-top-0 col d-flex p-2">
          <span class="me-2 text-dark">Q{{$global_question_counter}}</span>
          <div class="input-group input-group-sm flex-fill">
            <input type="number" 
                   class="form-control text-center" 
                   name="questions[{{$question['question_id']}}]"
                   value="{{$question['marks_obtain'] ?? 0}}"
                   min="0" 
                   max="{{$question['question_weightage']}}">
            <span class="input-group-text">/{{$question['question_weightage']}}</span>
          </div>
          
          <!-- Hidden fields for question data -->
          <input type="hidden" name="question_data[{{$question['question_id']}}][weightage]" value="{{$question['question_weightage']}}">
          <input type="hidden" name="question_data[{{$question['question_id']}}][examination_configuration_details_id]" value="{{$question['examination_configuration_details_id']}}">
          <input type="hidden" name="question_data[{{$question['question_id']}}][question_type_id]" value="{{$question['question_type_id']}}">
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