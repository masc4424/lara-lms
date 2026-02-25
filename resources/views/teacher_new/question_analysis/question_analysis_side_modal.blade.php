<div class="offcanvas-header pb-0">
  <h5 id="offcanvasEndLabel" class="offcanvas-title">All Questions</h5>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<p class="mb-0 px-4 text-muted">{{ $assessment_name }}</p>
<div class="offcanvas-body mx-0 flex-grow-0"> 
    <div class="card-datatable table-responsive">
      <div class="accordion" id="questionAnalysisSideModal">
        
        @foreach ($questions as $question)
        <div class="card accordion-item mb-3">
            <h2 class="accordion-header" id="sideModalHeading{{ $question['sr_no'] }}">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidemodalAccordian{{ $question['sr_no'] }}" aria-expanded="false" aria-controls="sidemodalAccordian{{ $question['sr_no'] }}">
                    Q {{ $question['sr_no'] }} - {{ $question['question_type'] }}
                </button>
            </h2>
            <div id="sidemodalAccordian{{ $question['sr_no'] }}" class="accordion-collapse collapse" aria-labelledby="sideModalHeading{{ $question['sr_no'] }}" data-bs-parent="#questionAnalysisSideModal">
                <div class="accordion-body">
                  {{ html_entity_decode(strip_tags($question['question'])) }}
                </div>
            </div>
        </div>
        @endforeach

      </div>
    </div>              
</div>
