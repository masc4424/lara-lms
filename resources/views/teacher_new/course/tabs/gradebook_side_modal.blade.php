<div class="offcanvas-header">
  <h5 id="offcanvasEndLabel" class="offcanvas-title"><i class="tf-icons ti ti-clipboard-list"></i> Scheme
  </h5>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>

<div class="offcanvas-body mx-0 flex-grow-0">                          
  <div class="accordion" id="accordionExample1">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo1">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo1"
          aria-expanded="true"
          aria-controls="accordionTwo">
          Marking Scheme
        </button>
      </h2>
      <div
        id="accordionTwo1"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo1"
        data-bs-parent="#accordionExample1">
        <div class="accordion-body">
          <div class="row justify-content-center1">
              {{-- <h6>Title Here</h6> --}}
              <p class="text-muted" style="font-size: 11px;"><i class="ti ti-ti ti-clipboard-list"></i>EXAM  <i class="ti ti-ti ti-clock"></i>QUIZZES  <i class="ti ti-ti ti-writing"></i>ASSIGNMENTS</p>
              <div class="card-datatable table-responsive" data-ajax-url="">
                <table class="datatables-ajax border table display nowrap">
                  <thead>
                      <tr>
                          <th class="w-60">Type</th>
                          <th>Weightage</th>
                      </tr>
                  </thead>
                  <tbody>
                      @foreach($examTypes as $type)
                          <tr>
                              <td>{{ $type['name'] }}</td>
                              <td>{{ $type['weightage'] }}%</td>
                          </tr>
                      @endforeach
                      <tr>
                          <td><b>Total</b></td>
                          <td class="text-success">{{ $examTypesTotal }}%</td>
                      </tr>
                  </tbody>
              </table>
              </div>
              <p class="text-muted my-xxl-n1" style="font-size: 11px;"><i class="ti ti-ti ti-settings"></i>CUSTOM</p>
              <div class="card-datatable table-responsive" data-ajax-url="">
                <table class="datatables-ajax border table display nowrap mt-4">
                  <thead>
                      <tr>
                          <th class="w-60">Type</th>
                          <th>Weightage</th>
                      </tr>
                  </thead>
                  <tbody>
                      @foreach($customTypes as $type)
                          <tr>
                              <td>{{ $type['name'] }}</td>
                              <td>{{ $type['weightage'] }}%</td>
                          </tr>
                      @endforeach
                      <tr>
                          <td><b>Total</b></td>
                          <td class="text-success">{{ $customTypesTotal }}%</td>
                      </tr>
                  </tbody>
              </table>
              </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="accordion mt-2" id="accordionExample2">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo2">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo2"
          aria-expanded="true"
          aria-controls="accordionTwo">
          Grading Scheme
        </button>
      </h2>
      <div
        id="accordionTwo2"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo2"
        data-bs-parent="#accordionExample2">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <h6>10 point</h6>
            <div class="card-datatable table-responsive" data-ajax-url="">
              <table class="datatables-ajax border table display nowrap mt-4">
                <thead>
                    <tr>
                        <th>Grade</th>
                        <th>Scale</th>
                        <th>Point</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($gradingData as $grading)
                        <tr>
                            <td>{{ $grading['name'] }}</td>
                            <td>{{ $grading['marks_from'] }}-{{ $grading['marks_to'] }}</td>
                            <td>{{ $grading['credit'] }}</td>
                            <td>{{ $grading['description'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

