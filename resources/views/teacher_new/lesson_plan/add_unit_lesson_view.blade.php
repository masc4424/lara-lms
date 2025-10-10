<div class="offcanvas-header">
  <h5 id="offcanvasEndLabel" class="offcanvas-title">
    <b>{{ $lesson_plan->module_title }}</b>
  </h5>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>

<form id="applyRoutineForm" action="{{ route('teacher.course.add_unit_lesson_modal', [$tlpc_id, $lesson_plan_id, $routine_id]) }}" method="POST">
  @csrf
  <div class="offcanvas-body mx-0 flex-grow-0 mt-sm-n5">
    <small class="text-muted mt-xxl-n4"> {{ __('adminstaticword.Select') }} {{ __('adminstaticword.Units') }}</small>

    <input type="hidden" name="teacher_lesson_plan_course_session_id" value="{{ $tlpc_id }}">
    <input type="hidden" name="routine_id" value="{{ $routine_id }}">

    <!-- Units start -->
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
                
                @php
                  $isApplied = in_array($unit_id, $existingUnitIds);
                @endphp

                <input 
                  type="checkbox" 
                  class="form-check-input ms-2 me-2"
                  name="unit_checkbox[]" 
                  value="{{ $unit_id }}"
                  onclick="event.stopPropagation();"
                  {{ $isApplied ? 'checked disabled' : '' }}>
                    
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

    <div class="col-12">
      <button type="submit" class="btn btn-primary mt-3 float-end">
        Apply to Routine
      </button>
      <button type="button" class="btn btn-label-secondary mt-3 me-2 float-end" data-bs-dismiss="offcanvas">Back</button>
    </div>
  </div>
</form>