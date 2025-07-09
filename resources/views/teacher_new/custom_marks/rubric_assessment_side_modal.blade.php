<div class="offcanvas-header pb-0">
  <h5 id="offcanvasEndLabel" class="offcanvas-title">Evaluation Summary</h5>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="px-4 mb-3">
  <h5 class="mb-0">{{ $custom_name }}</h5>
  <small class="text-muted">{{ $course_title }}</small>
</div>

<div class="offcanvas-body">
  <h6 class="mb-3">Evaluation Criteria</h6>
  <div class="accordion" id="rubricAccordion">
    @foreach($rubrics as $rubric)
      <div class="accordion-item card mb-3">
        <h2 class="accordion-header" id="heading{{ $rubric->rubric_id }}">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $rubric->rubric_id }}" aria-expanded="false" aria-controls="collapse{{ $rubric->rubric_id }}">
            <b>{{ $rubric->name }} - {{ formatNumber($rubric->points) }} Points</b>
          </button>
        </h2>
        <div id="collapse{{ $rubric->rubric_id }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $rubric->rubric_id }}" data-bs-parent="#rubricAccordion">
          <div class="accordion-body">
            {{ $rubric->description }}
          </div>
        </div>
      </div>
    @endforeach
  </div>



  <h6 class="mb-3 mt-3"><b>Indicator</b></h6>
  <table class="table border">
    <thead>
      <tr>
        <th>PERFORMANCE</th>
        <th>DESCRIPTION</th>
      </tr>
    </thead>
    <tbody>
      @foreach($indicators as $indicator)
        <tr>
          <td>{{ $indicator->name }}</td>
          <td>{{ $indicator->description }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>

 