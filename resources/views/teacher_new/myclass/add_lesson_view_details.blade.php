<div class="offcanvas-header">
  <h5 id="offcanvasEndLabel" class="offcanvas-title">
    <b>{{ $lesson_details->examination_name }}</b>
  </h5>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<h6 class="mx-4 mt-xl-n3 fw-light">
  {{ $lesson_details->total_questions }} Questions &bull;
  {{-- Valid for --}}
  {{ $lesson_details->validity }} {{ $lesson_details->validity_type }} &bull;
  {{ $lesson_details->marks }} marks
</h6>

<div class="offcanvas-body mx-0 flex-grow-0 mt-xl-n4">
  <div>
    <div class="mt-2 mb-4">
      <small> QUESTIONS</small>
    </div>
    
    @foreach($lesson_details->questions as $index => $question)
      <div class="mb-4">
        <p>{{ $index + 1 }}. {{ $question['question_text'] }}</p>
      </div>

      <div class="d-flex flex-wrap gap-2 mb-4 mt-2">
        @foreach($question['blooms_levels'] as $level)
          <span class="badge rounded-pill bg-label-secondary text-black">
            {{ $level['blooms_level_name'] }} - {{ $level['blooms_level_code'] }}
          </span>
        @endforeach
      </div>

      @foreach($question['cos'] as $co)
        <div class="col-md mb-5 mb-md-2">
          <div class="accordion mt-3" id="accordionExample{{ $co['co_code'] }}">
            <div class="card accordion-item">
              <h2 class="accordion-header" id="heading{{ $co['co_code'] }}">
                <button
                  type="button"
                  class="accordion-button collapsed"
                  data-bs-toggle="collapse"
                  data-bs-target="#accordion{{ $co['co_code'] }}"
                  aria-expanded="true"
                  aria-controls="accordion{{ $co['co_code'] }}">
                  <span>{{ $co['co_code'] }}</span>
                </button>
              </h2>

              <div
                id="accordion{{ $co['co_code'] }}"
                class="accordion-collapse collapse"
                data-bs-parent="#accordionExample{{ $co['co_code'] }}">
                <div class="accordion-body">
                  <div class="row justify-content-center1">
                    <div class="col-md-12 mb-3">
                      <small class="text-muted">DESCRIPTION</small>
                    </div>
                    <div class="col-md-12 mb-3">
                      <small class="text-muted">{{ $co['description'] }}</small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    @endforeach
  </div>
</div>
