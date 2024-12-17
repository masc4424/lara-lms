<div class="d-flex justify-content-center justify-content-center gap-3 mb-3">
  <div>
    Marks
    <span class="badge bg-label-info bg-glow"><span class="studentMarks">{{$exam_summary->student_score}}</span> / {{(int)$exam_summary->total_marks}}</span>
  </div>
  <div class="d-flex align-items-start card-widget-2">
    <div class="pe-3">
      Checked
      <span class="badge bg-label-info bg-glow"><span class="questionChecked">{{$exam_summary->total_checked}}</span> / {{$exam_summary->total_question}}</span>
    </div>
  </div>
</div>

<div class="d-flex justify-content-center gap-4 mb-3">
  <div>
    <button type="button" class="btn rounded-pill btn-icon btn-primary waves-effect waves-light w-px-20 h-px-20"></button>
    Present
  </div>
  <div>
    <button type="button" class="btn rounded-pill btn-icon btn-outline-secondary waves-effect waves-light w-px-20 h-px-20"></button>
    Not Visited
  </div>
  <div>
    <button type="button" class="btn rounded-pill btn-icon btn-label-success waves-effect waves-light w-px-20 h-px-20"></button>
    Marked
  </div>
  <div>
  <button type="button" class="btn rounded-pill btn-icon btn-outline-primary waves-effect waves-light w-px-20 h-px-20"></button>
    Unmarked
  </div>
</div>

<div class="card shadow-none bg-transparent border border-label-secondary mx-4">
  <div class="card-body" style="overflow-y: auto; height: 280px">
    <input type="hidden" name="action_type" value="c">
    <input type="hidden" name="assign_exam_student_id" value="{{$exam_summary->assign_exam_student_id}}">
    <input type="hidden" name="examination_id" value="{{$exam_summary->examination_id}}">
    <input type="hidden" name="exam_configuration_id" value="{{$exam_summary->exam_configuration_id}}">
    <input type="hidden" name="registration_no" value="{{$exam_summary->registration_no}}">
    <input type="hidden" name="examination_schedule_details_id" value="{{$exam_summary->examination_schedule_details_id}}">
    <div class="modal-view">
      @php $qc = 0; @endphp
        @foreach($questions as $key => $question)
        @php $qc++; @endphp
        <div class="align-items-baseline d-flex justify-content-between mb-2">
          <div style="width:30%">
            <button type="button" class="btn rounded-pill btn-icon @if($question->question_checked==1) btn-label-success @else @endif btn-outline-secondary waves-effect waves-light w-px-75 h-px-30 btn-question" data-question-id="{{$question->question_id}}">{{$question->label_text}}</button>
          </div>
          <div class="d-flex justify-content-between">
            <input type="hidden" name="questions[{{$key}}][question_id]" value="{{$question->question_id}}">
            <input type="hidden" name="questions[{{$key}}][question_type]" value="{{$question->question_type_id}}">
            <input type="hidden" name="questions[{{$key}}][examination_configuration_details_id]" value="{{$question->examination_configuration_details_id}}">
            <input type="hidden" name="questions[{{$key}}][weightage]" value="{{$question->weightage}}">
            <div class="input-group">
              <input type="number" class="form-control student-marks" data-question-id="{{$question->question_id}}" name="questions[{{$key}}][question_marks]" value="{{$question->student_score}}" step="any" min="0" max="{{$question->weightage}}" placeholder="Enter Marks" required>
              <span class="input-group-text" id="basic-addon13">Out of {{$question->weightage}}</span>
            </div>
          </div>  
        </div>
        @endforeach
    </div>
  </div>
</div>