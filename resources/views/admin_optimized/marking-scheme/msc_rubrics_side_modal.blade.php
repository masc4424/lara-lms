<div class="offcanvas-header">
  <h4 id="offcanvasEndLabel" class="offcanvas-title">
    <i class="tf-icons ti ti-settings mt-2 ms-1"></i>
    @if(isset($singleMscDetails) && !empty($singleMscDetails->exam_type_mame))
      {{$singleMscDetails->exam_type_mame}}
    @elseif(isset($singleMscDetails->nevigate_type) && $singleMscDetails->nevigate_type == "c")
      {{$singleMscDetails->custom_name}}
    @else
      {{$singleMscDetails->nevigate_type}}
    @endif
  </h4>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>

<div class="offcanvas-body mx-0 flex-grow-0">
  <p class="fs-tiny">RUBRIC DESCRIPTION</p> 
  @if($rubrics->isEmpty())
    <div class="alert alert-info"></div>
  @else
    <div class="accordion mt-3" id="accordionExample">
        @foreach($rubrics as $rubric)
            <div class="card accordion-item">
                <h2 class="accordion-header" id="heading{{ $rubric->rubric_id }}">
                    <button type="button" class="accordion-button collapsed" 
                            data-bs-toggle="collapse" 
                            data-bs-target="#accordion{{ $rubric->rubric_id }}" 
                            aria-expanded="false" 
                            aria-controls="accordion{{ $rubric->rubric_id }}">
                        {{ $rubric->name }}
                        <span class="badge badge-dot bg-success m-2 bg-gradient-dark"></span>
                        {{ $rubric->points }} Points
                    </button>
                </h2>

                <div id="accordion{{ $rubric->rubric_id }}" 
                      class="accordion-collapse collapse" 
                      data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <p class="fw-bold mb-2">DESCRIPTION</p>
                        <div class="rubric-description">
                            {{ $rubric->description }}
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
  @endif
</div>