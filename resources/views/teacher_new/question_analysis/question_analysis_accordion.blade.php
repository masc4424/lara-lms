<div class="accordion" id="questionAnalysisAccordion">
    {{-- Accordion Item #1 - Exam Performance --}}
    <div class="card accordion-item mb-3">
      <h2 class="accordion-header" id="headingOne">
        <button class="accordion-button collapsed" id="firstChart" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne" data-assessment-id="{{ $assessment_id }}">
            Average score<span class="badge bg-label-primary">&nbsp;{{ $chartSummary['average_performance']['actual'] }}/{{ $chartSummary['average_performance']['total'] }}</span>&nbsp; &bull; Pass Ratio&nbsp; <span class="badge bg-label-primary">{{ $chartSummary['pass_fail']['pass'] }}%</span>
        </button>
      </h2>
      <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#questionAnalysisAccordion">
          <div class="accordion-body">
              <div class="row">
                  <div class="col-lg-6 col-12 mb-4">
                      <div class="card">
                          <h5 class="card-header">Student Overall Performance</h5>
                          <div class="card-body">
                              <canvas id="doughnutChart" class="chartjs mb-4" data-height="350"></canvas>
                              <ul class="doughnut-legend d-flex justify-content-around ps-0 mb-2 pt-1">
                                  <li class="ct-series-1 d-flex gap-2">
                                      <span class="badge badge-dot my-2 cursor-pointer  " style="background-color: rgb(40, 208, 148);"></span>
                                      <h5 class="mb-0">Pass</h5>
                                      <div class="">50 %</div>
                                  </li>
                                  <li class="ct-series-2 d-flex gap-2">
                                    <span class="badge badge-dot my-2 cursor-pointer" style="background-color: rgb(253, 172, 52);"></span>
                                      <h5 class="mb-0">Fail</h5>
                                      <div class="">50 %</div>
                                  </li>
                              </ul>
                          </div>
                      </div>
                  </div>
                  <div class="col-lg-6 col-12 mb-4">
                      <div class="card">
                          <h5 class="card-header">Average Score</h5>
                          <div class="card-body">
                            <div class="mt-lg-5 mb-lg-5">
                              <div id="average-perform"></div>
                            </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
    </div>

    {{-- Accordion Item #2 - Individual Question Report --}}
    <div class="card accordion-item mb-3">
        <h2 class="accordion-header" id="headingTwo">
            <button class="accordion-button collapsed" id="SecondChart" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" data-assessment-id="{{ $assessment_id }}" data-course-id="{{ $course_id }}" aria-expanded="false" aria-controls="collapseTwo">
                Individual Question Report
            </button>
        </h2>
        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#questionAnalysisAccordion">
            <div class="accordion-body">
              <div class="card-datatable">
                <div class="table-responsive">
                  <table class="datatables-ajax table" id="individualQuesReport">
                      <thead>
                          <tr>
                              <th>SR. NO.</th>
                              <th>Question</th>
                              <th>Average Score</th>
                              <th>Accuracy</th>
                              <th>Topic</th>
                              <th>Attempted</th>
                              <th>Correct</th>
                              <th>Incorrect</th>
                              <th>Skipped</th>
                          </tr>
                      </thead>
                      <tbody>
  
                      </tbody>
                  </table>
                </div>
              </div>
            </div>
        </div>
    </div>
    

    {{-- Accordion Item #3 - Average score per Question --}}
    <div class="card accordion-item mb-3">
        <h2 class="accordion-header position-relative" id="headingThree">
            <button class="accordion-button collapsed" id="chartThree" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" data-assessment-id="{{ $assessment_id }}" data-course-id="{{ $course_id }}" aria-expanded="false" aria-controls="collapseThree">
                Average score per Question
            </button>
            <!-- Q Button moved outside the accordion button -->
            <button id="qButton" class="btn btn-label-primary btn-sm position-absolute side_modal_open d-none" data-action="{{route('teacher.reports.qa.question_details')}}" data-assessment-id="{{ $assessment_id }}" data-course-id="{{ $course_id }}" style="right: 50px; top: 50%; transform: translateY(-50%); z-index: 1000;">
                <i class="fa-solid fa-q"></i>
            </button>
        </h2>
        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#questionAnalysisAccordion">
            <div class="accordion-body">
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <canvas id="barChart" class="chartjs" data-height="400"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>