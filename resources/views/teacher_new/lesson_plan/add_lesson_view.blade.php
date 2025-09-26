<div class="offcanvas-header">
  <h5 id="offcanvasEndLabel" class="offcanvas-title">
    <b>{{ $lesson_plan->module_title }}</b>
  </h5>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>

<div class="offcanvas-body mx-0 flex-grow-0 mt-sm-n5">
  <small class="text-muted mt-xxl-n4">    
    {{ $PopQuizCount }} {{ $PopQuizCount == 1 ? 'Pop Quiz' : 'Pop Quizzes' }} &  
    {{ $assesmentCount }} {{ $assesmentCount == 1 ? 'Assignment' : 'Assignments' }}
  </small>
  @if($lesson_plan_reason)
    <div class="card mb-3 mt-4">
      <div class="card-body d-flex p-2 align-items-center gap-1">
        <img src="{{ asset('images/default/user.png') }}" class="avatar avatar-sm rounded-circle img-fluid">
        <b><small>{{ $lesson_plan_reason->reason }}</small></b>
      </div>
    </div>
  @endif
  <div class="mt-2 mb-4">
    <small class="fw-bold"> LEARNING OUTCOME</small>
  </div>
  <div class="mb-4">
    <p>{{ $lesson_plan->learning_outcome }}</p>
  </div>

  <!-- CLASS OUTCOMES start -->
  @if(isset($lesson_plan_cos) && $lesson_plan_cos->isNotEmpty())
    <div class="mt-2 mb-4">
      <small class="fw-bold">CLASS OUTCOMES</small>
    </div>

    @foreach($lesson_plan_cos as $co)
      <div class="col-md mb-4 mb-md-2">
        <div class="accordion mt-3" id="accordionExample">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="heading{{ $co->co_id }}">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordion{{ $co->co_id }}"
                aria-expanded="false"
                aria-controls="accordion{{ $co->co_id }}">
                <span>{{ $co->name }}  
                  @if(!empty($co->blooms_levels) && $co->blooms_levels->isNotEmpty())
                    - {{ $co->blooms_levels->pluck('name')->implode(', ') }}
                  @endif
                </span>
              </button>
            </h2>
            <div
              id="accordion{{ $co->co_id }}"
              class="accordion-collapse collapse"
              data-bs-parent="#accordionExample">
              <div class="accordion-body">
                <div class="row justify-content-center1">
                  <div class="col-md-12 mb-3">
                    <small>DESCRIPTION</small>
                  </div>
                  <div class="col-md-12 mb-3">
                    <small >{{ $co->description }}</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div> 
    @endforeach
  @endif

  <!-- CLASS OUTCOMES end -->

  <!-- BLOOMS TAXONOMY LEVELS -->
  @if(!$lesson_plan_blooms_taxonomy->isEmpty())
    <div class="mt-4 mb-4">
      <small class="fw-bold"> BLOOMS TAXONOMY LEVELS</small>
    </div>
    <div class="d-flex flex-wrap gap-2 mb-4 mt-2">
      @foreach($lesson_plan_blooms_taxonomy as $bloom)
        <span class="badge rounded-pill bg-label-secondary text-black">
          {{ $bloom->name }}
        </span>
      @endforeach
    </div>
  @endif
  <!-- BLOOMS TAXONOMY LEVELS end -->

  <!-- Units start -->
  <div class="mt-2 mb-3">
    <small class="fw-bold">UNITS</small>
  </div>

  @foreach($lesson_plan_units_blooms as $unit_id => $blooms) 
    <div class="col-md mb-4">
      <div class="accordion mt-3" id="accordionExample">
        <div class="card accordion-item">
          <h2 class="accordion-header" id="heading{{ $unit_id }}">
            <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordion{{ $unit_id }}"
                aria-expanded="false"
                aria-controls="accordion{{ $unit_id }}">
                <span>{{ $blooms->first()->unit_name }}</span>
            </button>
          </h2>
          <div id="accordion{{ $unit_id }}" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <div class="row justify-content-center1">
                @if($blooms->isNotEmpty())
                  <div class="d-flex flex-wrap gap-2 mb-4 mt-2">
                    @foreach($blooms as $bloom)
                      @if(!empty($bloom->blooms_taxonomy_level_name)) 
                        <span class="badge rounded-pill bg-label-secondary text-black">
                          {{ $bloom->blooms_taxonomy_level_name }}
                        </span>
                      @endif
                    @endforeach
                  </div>
                @endif
                <div class="col-md-12 mb-3">
                  <small>LEARNING OUTCOME</small>
                </div>
                <div class="col-md-12 mb-3">
                  <small >
                    {{ $bloom->description }}
                  </small>
                </div>
                @if(!empty($bloom->desc))
                  <div class="col-md-12 mb-3">
                    <small>DESCRIPTION</small>
                    <small>
                      {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($bloom->desc) !!}
                    </small>
                  </div>
                @endif
              </div> 
            </div>
          </div>
        </div>
      </div>
    </div>
  @endforeach
  <!-- Units end -->

  <div class="mt-2 mb-4">
    <small class="fw-bold">RESOURCE</small>
  </div>

  <div class="col-md mb-4 mb-md-2">
    <div class="accordion mt-3" id="accordionExample">
      <div class="card accordion-item">
        <h2 class="accordion-header" id="heading">
          <button
            type="button"
            class="accordion-button collapsed"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwo"
            aria-expanded="false"
            aria-controls="accordionTwo">
            <span>DESCRIPTION</span>
          </button>
        </h2>
        <div
          id="accordionTwo"
          class="accordion-collapse collapse"
          data-bs-parent="#accordionExample">
          <div class="accordion-body">
            <div class="row justify-content-center1">
              <div class="col-md-12 mb-3">
                <small>
                  {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($lesson_plan->resource) !!}
                </small>              
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div> 

  @if(!$assesment->isEmpty())
    <div class="mb-2 mt-4">
      <small> ASSIGNMENTS</small>
    </div>

    <div class="row">
      @foreach($assesment as $val)
        <div class="col-md-6 col-sm-12 mb-2">
          <div class="card shadow-none border">
            <div class="card-body">
              <div class="d-flex justify-content-between">
                <span class="badge btn bg-label-info mb-2">
                  {{ $val->validity }} 
                  {{ $val->validity == 1 ? ($val->validity_type == 'd' ? 'Day' : 'Hour') : ($val->validity_type == 'd' ? 'Days' : 'Hours') }}
                </span>
              </div>
              <h6 class="card-title">{{$val->name}}</h6>
              <span class="mb-1"><i class="text-primary ti ti-book mb-1"></i> {{$val->total_marks}} marks</span>
              <div class="mt-3">
                <a href="{{ route('myexams.questionPaperTemplate',[$val->examination_id,'woa']) }}" class="btn bg-label-primary btn-sm w-100 shadow-none"><i class="ti ti-eye"></i>  {{ __('adminstaticword.Detail') }}</a>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @endif
  
  @if(!$PopQuiz->isEmpty())
    <div class="">
      <small>POP QUIZZES</small>
    </div>

    <div class="row mt-3">
      @foreach($PopQuiz as $quiz)
        <div class="col-md-6 col-sm-12 mb-2">
          <div class="card shadow-none border">
            <div class="card-body">
              <div class="d-flex justify-content-between">
                <span class="badge btn bg-label-info mb-2">
                  {{ $quiz->validity ?? 0 }} 
                  {{ $quiz->validity == 1 ? 'min' : 'mins' }}
                </span>
              </div>
              <h6 class="card-title">{{ $quiz->name}}</h6>
              <span class="mb-1"><i class="text-primary ti ti-book mb-1"></i> {{ $quiz->total_questions }} questions</span>
              <!-- <div class="mt-3">
                <a href="{{ route('myexams.questionPaperTemplate',[$quiz->examination_id,'woa']) }}" class="btn bg-label-primary btn-sm w-100 shadow-none">
                {{ __('adminstaticword.View') }} <i class="ti ti-eye"></i>
                </a>
              </div> -->
              <div class="mt-3">
                @if($quiz->total_questions > 0)
                  <a href="{{ route('myexams.questionPaperTemplate',[$quiz->examination_id,'woa']) }}" class="btn bg-label-primary btn-sm w-100 shadow-none">
                    {{ __('adminstaticword.View') }} <i class="ti ti-eye"></i>
                  </a>
                @else
                  <button class="bg-secondary border btn btn-sm shadow-none text-white w-100 waves-effect waves-light" disabled>
                    {{ __('adminstaticword.View') }} <i class="ti ti-eye"></i>
                  </button>
                @endif
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>