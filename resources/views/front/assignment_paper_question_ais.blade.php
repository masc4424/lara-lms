<div class="bg-white row">
	@if($question->contain)
	<div class="question_passage col-md-12">
		<h5 class="question-heading text-uppercase">Passage : </h5>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->contain) !!}
	</div>
	@endif
	<div class="question_number col-md-9 col-sm-9">
		<h5 class="question-heading text-uppercase">{{ __('frontstaticword.Question') }} {{ __('frontstaticword.No') }}: {{$sequence_number}}</h5>
		<div class="question">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->question_txt) !!}</div>
	</div>
	<div class="col-md-3 col-sm-3 text-md-right">
		{{ __('frontstaticword.marks') }} <button type="button" class="btn btn-question-number-block btn-question-marks btn-answered">+{{$question->weightage}}</button> &nbsp;
		@php
			$negative_m = ($question->weightage*$nagative_marks)/100;
		@endphp
		@if($negative_m != 0)
		<button type="button" class="btn btn-question-number-block btn-question-marks btn-danger">  
			- {{ number_format($negative_m, 2, '.', ',') }}
		</button>
		@endif
	</div>
</div>
<div class="card-text">
  <input type="hidden" name="student_examination_id[]" value="{{$question->student_examination_id}}">
  <div class="row">
    <div class="col-md-12">
      <h5 class="response-text text-uppercase">{{$question->question_type_desc}}</h5>
      <div class="row">
        <div class="col-md-12">
          <textarea id="answer_option{{$sequence_number}}" name="answer_option[{{$question->student_examination_id}}]" rows="2" class="answer-option form-control editor" placeholder="">{{$question->desc_ans1}}</textarea>
        </div>
      </div>
    </div>
  </div>
</div>