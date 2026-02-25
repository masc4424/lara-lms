<div class="offcanvas-header">
  <h5 id="offcanvasEndLabel" class="offcanvas-title">
  @if(isset($singleMscDetails) && !empty($singleMscDetails->exam_type_mame))
    <i class="tf-icons ti ti-clipboard-list"></i>
    {{$singleMscDetails->exam_type_mame}} <br>
    @if(isset($show_percentage) && $show_percentage === 'with_percentage_value')
      <button class="btn btn-sm btn-label-success mx-4">{{ $singleMscDetails->weightage }}%</button>
    @else
      <button class="btn btn-sm btn-label-success mx-4">{{$singleMscDetails['weightage']}}</button>
    @endif
  @elseif($singleMscDetails->nevigate_type == "q")
    <i class="tf-icons ti ti-clock"></i> 
    Quizzes <br>
    @if(isset($show_percentage) && $show_percentage === 'with_percentage_value')
      <button class="btn btn-sm btn-label-success mx-4">{{ $singleMscDetails->weightage }}%</button>
    @else
      <button class="btn btn-sm btn-label-success mx-4">{{$singleMscDetails['weightage']}}</button>
    @endif
  @elseif($singleMscDetails->nevigate_type == "a")
    <i class="tf-icons ti ti-writing-sign"></i> 
    Assignment <br>
    @if(isset($show_percentage) && $show_percentage === 'with_percentage_value')
      <button class="btn btn-sm btn-label-success mx-4">{{ $singleMscDetails->weightage }}%</button>
    @else
      <button class="btn btn-sm btn-label-success mx-4">{{$singleMscDetails['weightage']}}</button>
    @endif
  @else
    <i class="tf-icons ti ti-settings"></i> 
    {{$singleMscDetails->custom_name}} <br>
    @if(isset($show_percentage) && $show_percentage === 'with_percentage_value')
      <button class="btn btn-sm btn-label-success mx-4">{{ $singleMscDetails->weightage }}%</button>
    @else
      <button class="btn btn-sm btn-label-success mx-4">{{$singleMscDetails['weightage']}}</button>
    @endif
  @endif
  </h5>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>

@if($singleMscDetails->nevigate_type == "e") {{-- Exam --}}

<div class="offcanvas-body mx-0 flex-grow-0 mt-xl-n4">
  <p class="fs-tiny">DESCRIPTION</p>
  <p><i class="tf-icons ti ti-info-circle"></i> The provided weightage will be calculated on the cumulative score of exams secured by the student.</p>
  <p><i class="tf-icons ti ti-bulb"></i> If the student has scored 90 & 56 out of 100 & 60 respectively in the examinations, then 30% of 90+56 which is 43.8 will be the score considered for generating gradebook & marksheet.</p>
  <div class="d-flex justify-content-center">
    <button type="button" class="btn btn-primary mb-2 d-grid waves-effect waves-light" data-bs-dismiss="offcanvas">Okay, understood</button>
  </div>
</div>

@elseif($singleMscDetails->nevigate_type == "q") {{-- Quiz --}}
<div class="offcanvas-body mx-0 flex-grow-0 mt-xl-n4">
  <p class="fs-tiny">DESCRIPTION</p>
  <p><i class="tf-icons ti ti-info-circle"></i> The provided weightage will be calculated on the cumulative score of quizzes secured by the student.</p>
  <p><i class="tf-icons ti ti-bulb"></i> If the student has scored 90 & 56 out of 100 & 60 respectively in the quizzes, then 15% of 90+56 which is 21.9 will be the score considered for generating gradebook & marksheet.</p>
  <div class="d-flex justify-content-center">
    <button type="button" class="btn btn-primary mb-2 d-grid waves-effect waves-light" data-bs-dismiss="offcanvas">Okay, understood</button>
  </div>
</div>

@elseif($singleMscDetails->nevigate_type == "a") {{-- Assignment --}}

<div class="offcanvas-body mx-0 flex-grow-0 mt-xl-n4">
  <p class="fs-tiny">DESCRIPTION</p>
  <p><i class="tf-icons ti ti-info-circle"></i> The provided weightage will be calculated on the cumulative score of exams secured by the student.</p>
  <p><i class="tf-icons ti ti-bulb"></i> If the student has scored 90 & 56 out of 100 & 60 respectively in the assignments, then 30% of 90+56 which is 43.8 will be the score considered for generating gradebook & marksheet.</p>
  <div class="d-flex justify-content-center">
    <button type="button" class="btn btn-primary mb-2 d-grid waves-effect waves-light" data-bs-dismiss="offcanvas">Okay, understood</button>
  </div>
</div>

@else
<div class="offcanvas-body mx-0 flex-grow-0 mt-xl-n4"> {{-- Custom --}}
  <p class="fs-tiny">DESCRIPTION</p>
  <p><i class="tf-icons ti ti-info-circle"></i>The provided weightage will be calculated on the score secured by the student.</p>
  <p><i class="tf-icons ti ti-bulb"></i> If the student has scored 90 out of 100 in the homework, then 15% of 90 which is 16.6 will be the score considered for generating gradebook & marksheet.</p>
  <div class="d-flex justify-content-center">
    <button type="button" class="btn btn-primary mb-2 d-grid waves-effect waves-light" data-bs-dismiss="offcanvas">Okay, understood</button>
  </div>
</div>

@endif