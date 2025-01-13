<div class="card d-flex align-items-center justify-content-center mb-2 mt-3">
    <div class="text-center mb-1 mt-2">      
        <img class="mt-3" src="{{ asset('images/default/book.png') }}" alt="">
    </div>
    <h5 class="text-center mb-2 mt-4">
      No projects created yet !  
    </h5>
    <p class="text-center mb-4 mt-2">
      <a href="{{route('teacher.course.projects.create',$row->id)}}" class="btn btn-primary waves-effect waves-light">
        <i class="ti ti-plus me-1"></i>Create
      </a>
    </p>
</div>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <h5 class="card-header">Projects</h5>
      <div class="create-button">
        <a href="{{route('teacher.course.projects.create',$row->id)}}" class="btn btn-primary waves-effect waves-light">
          <i class="ti ti-plus me-1"></i>Create
        </a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-4 col-sm-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <span class="badge btn btn-label-danger mb-2">Expiring in 3 days</span>
          <div class="d-flex justify-content-end gap-2">
            <a href="#" class="text-muted"><i class="ti ti-pencil"></i></a>
            <a href="#" class="text-muted"><i class="ti ti-trash"></i></a>
          </div>
        </div>
        <h6 class="card-title">Group Project II</h6>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd" class="text-primary fw-semibold">2 Sections <i class="ti ti-chevron-right me-1"></i></a>
        <div class="mt-3">
          <a href="{{route('teacher.course.project_submissions',$row->id)}}" class="btn btn-primary btn-sm w-100">View Submissions <i class="ti ti-chevron-right me-1"></i></a>
        </div>
      </div>
      
    </div>
  </div>

  <div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel" aria-modal="true" role="dialog">
    <div class="offcanvas-header">
      <h5 id="offcanvasEndLabel" class="offcanvas-title">Group Project II</h5>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="me-2 mx-4 my-xxl-n4 mb-2">
      <h6>2 Sections</h6>
    </div>
    <div class="offcanvas-body mx-0 flex-grow-0">
        <h6>Section A</h6>
        <div class="accordion mt-2" id="accordionExample1">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo1">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo1"
                aria-expanded="true"
                aria-controls="accordionTwo">
                Group 1
              </button>
            </h2>
            <div
              id="accordionTwo1"
              class="accordion-collapse collapse"
              aria-labelledby="headingTwo1"
              data-bs-parent="#accordionExample1">
              <div class="accordion-body">
                <div class="row justify-content-center1">
                  <div class="card-datatable table-responsive" data-ajax-url="">
                    <table class="datatables-ajax border table display nowrap">
                      <thead>
                        <tr>
                          <th class="w-60">Student Name</th>
                          <th>Email</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Theresa Webb" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Theresa Webb</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">theresa.webb@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Leslie Alexander" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Leslie Alexander</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            leslie.alexander@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Eleanor Pena" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Eleanor Pena</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">eleanor.pena@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Marvin McKinney" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Marvin McKinney</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">marvin.mckinney@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Floyd Miles" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Floyd Miles</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            floyd.miled@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Kristin Watson" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Kristin Watson</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">kristin.watson@organization.com</td>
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
                Group 2
              </button>
            </h2>
            <div
              id="accordionTwo2"
              class="accordion-collapse collapse"
              aria-labelledby="headingTwo2"
              data-bs-parent="#accordionExample2">
              <div class="accordion-body">
                <div class="row justify-content-center1">
                  <div class="card-datatable table-responsive" data-ajax-url="">
                    <table class="datatables-ajax border table display nowrap">
                      <thead>
                        <tr>
                          <th class="w-60">Student Name</th>
                          <th>Email</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Theresa Webb" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Theresa Webb</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">theresa.webb@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Leslie Alexander" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Leslie Alexander</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            leslie.alexander@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Eleanor Pena" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Eleanor Pena</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">eleanor.pena@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Marvin McKinney" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Marvin McKinney</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">marvin.mckinney@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Floyd Miles" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Floyd Miles</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            floyd.miled@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Kristin Watson" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Kristin Watson</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">kristin.watson@organization.com</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion mt-2" id="accordionExample3">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo3">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo3"
                aria-expanded="true"
                aria-controls="accordionTwo">
                Group 3
              </button>
            </h2>
            <div
              id="accordionTwo3"
              class="accordion-collapse collapse"
              aria-labelledby="headingTwo1"
              data-bs-parent="#accordionExample3">
              <div class="accordion-body">
                <div class="row justify-content-center1">
                  <div class="card-datatable table-responsive" data-ajax-url="">
                    <table class="datatables-ajax border table display nowrap">
                      <thead>
                        <tr>
                          <th class="w-60">Student Name</th>
                          <th>Email</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Theresa Webb" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Theresa Webb</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">theresa.webb@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Leslie Alexander" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Leslie Alexander</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            leslie.alexander@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Eleanor Pena" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Eleanor Pena</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">eleanor.pena@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Marvin McKinney" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Marvin McKinney</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">marvin.mckinney@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Floyd Miles" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Floyd Miles</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            floyd.miled@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Kristin Watson" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Kristin Watson</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">kristin.watson@organization.com</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion mt-2" id="accordionExample4">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo4">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo4"
                aria-expanded="true"
                aria-controls="accordionTwo">
                Group 4
              </button>
            </h2>
            <div
              id="accordionTwo4"
              class="accordion-collapse collapse"
              aria-labelledby="headingTwo4"
              data-bs-parent="#accordionExample4">
              <div class="accordion-body">
                <div class="row justify-content-center1">
                  <div class="card-datatable table-responsive" data-ajax-url="">
                    <table class="datatables-ajax border table display nowrap">
                      <thead>
                        <tr>
                          <th class="w-60">Student Name</th>
                          <th>Email</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Theresa Webb" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Theresa Webb</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">theresa.webb@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Leslie Alexander" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Leslie Alexander</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            leslie.alexander@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Eleanor Pena" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Eleanor Pena</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">eleanor.pena@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Marvin McKinney" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Marvin McKinney</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">marvin.mckinney@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Floyd Miles" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Floyd Miles</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            floyd.miled@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Kristin Watson" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Kristin Watson</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">kristin.watson@organization.com</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion mt-2" id="accordionExample5">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo5">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo5"
                aria-expanded="true"
                aria-controls="accordionTwo">
                Group 5
              </button>
            </h2>
            <div
              id="accordionTwo5"
              class="accordion-collapse collapse"
              aria-labelledby="headingTwo5"
              data-bs-parent="#accordionExample5">
              <div class="accordion-body">
                <div class="row justify-content-center1">
                  <div class="card-datatable table-responsive" data-ajax-url="">
                    <table class="datatables-ajax border table display nowrap">
                      <thead>
                        <tr>
                          <th class="w-60">Student Name</th>
                          <th>Email</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Theresa Webb" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Theresa Webb</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">theresa.webb@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Leslie Alexander" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Leslie Alexander</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            leslie.alexander@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Eleanor Pena" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Eleanor Pena</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">eleanor.pena@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Marvin McKinney" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Marvin McKinney</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">marvin.mckinney@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Floyd Miles" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Floyd Miles</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            floyd.miled@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Kristin Watson" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Kristin Watson</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">kristin.watson@organization.com</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion mt-2" id="accordionExample6">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo6">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo6"
                aria-expanded="true"
                aria-controls="accordionTwo">
                Group 6
              </button>
            </h2>
            <div
              id="accordionTwo6"
              class="accordion-collapse collapse"
              aria-labelledby="headingTwo1"
              data-bs-parent="#accordionExample6">
              <div class="accordion-body">
                <div class="row justify-content-center1">
                  <div class="card-datatable table-responsive" data-ajax-url="">
                    <table class="datatables-ajax border table display nowrap">
                      <thead>
                        <tr>
                          <th class="w-60">Student Name</th>
                          <th>Email</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Theresa Webb" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Theresa Webb</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">theresa.webb@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Leslie Alexander" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Leslie Alexander</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            leslie.alexander@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Eleanor Pena" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Eleanor Pena</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">eleanor.pena@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Marvin McKinney" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Marvin McKinney</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">marvin.mckinney@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Floyd Miles" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Floyd Miles</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            floyd.miled@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Kristin Watson" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Kristin Watson</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">kristin.watson@organization.com</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion mt-2" id="accordionExample7">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo7">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo7"
                aria-expanded="true"
                aria-controls="accordionTwo">
                Group 7
              </button>
            </h2>
            <div
              id="accordionTwo7"
              class="accordion-collapse collapse"
              aria-labelledby="headingTwo7"
              data-bs-parent="#accordionExample7">
              <div class="accordion-body">
                <div class="row justify-content-center1">
                  <div class="card-datatable table-responsive" data-ajax-url="">
                    <table class="datatables-ajax border table display nowrap">
                      <thead>
                        <tr>
                          <th class="w-60">Student Name</th>
                          <th>Email</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Theresa Webb" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Theresa Webb</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">theresa.webb@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Leslie Alexander" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Leslie Alexander</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            leslie.alexander@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Eleanor Pena" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Eleanor Pena</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">eleanor.pena@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Marvin McKinney" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Marvin McKinney</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">marvin.mckinney@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Floyd Miles" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Floyd Miles</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            floyd.miled@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Kristin Watson" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Kristin Watson</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">kristin.watson@organization.com</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion mt-2 mb-4" id="accordionExample8">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo8">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo8"
                aria-expanded="true"
                aria-controls="accordionTwo">
                Group 8
              </button>
            </h2>
            <div
              id="accordionTwo8"
              class="accordion-collapse collapse"
              aria-labelledby="headingTwo8"
              data-bs-parent="#accordionExample8">
              <div class="accordion-body">
                <div class="row justify-content-center1">
                  <div class="card-datatable table-responsive" data-ajax-url="">
                    <table class="datatables-ajax border table display nowrap">
                      <thead>
                        <tr>
                          <th class="w-60">Student Name</th>
                          <th>Email</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Theresa Webb" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Theresa Webb</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">theresa.webb@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Leslie Alexander" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Leslie Alexander</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            leslie.alexander@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Eleanor Pena" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Eleanor Pena</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">eleanor.pena@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Marvin McKinney" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Marvin McKinney</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">marvin.mckinney@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Floyd Miles" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Floyd Miles</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            floyd.miled@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Kristin Watson" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Kristin Watson</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">kristin.watson@organization.com</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <h6>Section B</h6>

        <div class="accordion mt-2" id="accordionExample1">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo1">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo1"
                aria-expanded="true"
                aria-controls="accordionTwo">
                Group 1
              </button>
            </h2>
            <div
              id="accordionTwo1"
              class="accordion-collapse collapse"
              aria-labelledby="headingTwo1"
              data-bs-parent="#accordionExample1">
              <div class="accordion-body">
                <div class="row justify-content-center1">
                  <div class="card-datatable table-responsive" data-ajax-url="">
                    <table class="datatables-ajax border table display nowrap">
                      <thead>
                        <tr>
                          <th class="w-60">Student Name</th>
                          <th>Email</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Theresa Webb" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Theresa Webb</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">theresa.webb@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Leslie Alexander" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Leslie Alexander</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            leslie.alexander@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Eleanor Pena" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Eleanor Pena</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">eleanor.pena@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Marvin McKinney" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Marvin McKinney</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">marvin.mckinney@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Floyd Miles" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Floyd Miles</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            floyd.miled@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Kristin Watson" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Kristin Watson</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">kristin.watson@organization.com</td>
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
                Group 2
              </button>
            </h2>
            <div
              id="accordionTwo2"
              class="accordion-collapse collapse"
              aria-labelledby="headingTwo2"
              data-bs-parent="#accordionExample2">
              <div class="accordion-body">
                <div class="row justify-content-center1">
                  <div class="card-datatable table-responsive" data-ajax-url="">
                    <table class="datatables-ajax border table display nowrap">
                      <thead>
                        <tr>
                          <th class="w-60">Student Name</th>
                          <th>Email</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Theresa Webb" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Theresa Webb</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">theresa.webb@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Leslie Alexander" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Leslie Alexander</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            leslie.alexander@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Eleanor Pena" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Eleanor Pena</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">eleanor.pena@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Marvin McKinney" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Marvin McKinney</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">marvin.mckinney@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Floyd Miles" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Floyd Miles</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            floyd.miled@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Kristin Watson" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Kristin Watson</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">kristin.watson@organization.com</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion mt-2" id="accordionExample3">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo3">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo3"
                aria-expanded="true"
                aria-controls="accordionTwo">
                Group 3
              </button>
            </h2>
            <div
              id="accordionTwo3"
              class="accordion-collapse collapse"
              aria-labelledby="headingTwo1"
              data-bs-parent="#accordionExample3">
              <div class="accordion-body">
                <div class="row justify-content-center1">
                  <div class="card-datatable table-responsive" data-ajax-url="">
                    <table class="datatables-ajax border table display nowrap">
                      <thead>
                        <tr>
                          <th class="w-60">Student Name</th>
                          <th>Email</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Theresa Webb" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Theresa Webb</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">theresa.webb@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Leslie Alexander" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Leslie Alexander</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            leslie.alexander@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Eleanor Pena" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Eleanor Pena</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">eleanor.pena@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Marvin McKinney" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Marvin McKinney</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">marvin.mckinney@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Floyd Miles" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Floyd Miles</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            floyd.miled@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Kristin Watson" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Kristin Watson</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">kristin.watson@organization.com</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion mt-2" id="accordionExample4">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo4">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo4"
                aria-expanded="true"
                aria-controls="accordionTwo">
                Group 4
              </button>
            </h2>
            <div
              id="accordionTwo4"
              class="accordion-collapse collapse"
              aria-labelledby="headingTwo4"
              data-bs-parent="#accordionExample4">
              <div class="accordion-body">
                <div class="row justify-content-center1">
                  <div class="card-datatable table-responsive" data-ajax-url="">
                    <table class="datatables-ajax border table display nowrap">
                      <thead>
                        <tr>
                          <th class="w-60">Student Name</th>
                          <th>Email</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Theresa Webb" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Theresa Webb</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">theresa.webb@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Leslie Alexander" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Leslie Alexander</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            leslie.alexander@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Eleanor Pena" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Eleanor Pena</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">eleanor.pena@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Marvin McKinney" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Marvin McKinney</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">marvin.mckinney@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Floyd Miles" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Floyd Miles</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            floyd.miled@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Kristin Watson" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Kristin Watson</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">kristin.watson@organization.com</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion mt-2" id="accordionExample5">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo5">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo5"
                aria-expanded="true"
                aria-controls="accordionTwo">
                Group 5
              </button>
            </h2>
            <div
              id="accordionTwo5"
              class="accordion-collapse collapse"
              aria-labelledby="headingTwo5"
              data-bs-parent="#accordionExample5">
              <div class="accordion-body">
                <div class="row justify-content-center1">
                  <div class="card-datatable table-responsive" data-ajax-url="">
                    <table class="datatables-ajax border table display nowrap">
                      <thead>
                        <tr>
                          <th class="w-60">Student Name</th>
                          <th>Email</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Theresa Webb" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Theresa Webb</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">theresa.webb@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Leslie Alexander" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Leslie Alexander</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            leslie.alexander@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Eleanor Pena" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Eleanor Pena</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">eleanor.pena@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Marvin McKinney" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Marvin McKinney</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">marvin.mckinney@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Floyd Miles" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Floyd Miles</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            floyd.miled@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Kristin Watson" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Kristin Watson</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">kristin.watson@organization.com</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion mt-2" id="accordionExample6">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo6">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo6"
                aria-expanded="true"
                aria-controls="accordionTwo">
                Group 6
              </button>
            </h2>
            <div
              id="accordionTwo6"
              class="accordion-collapse collapse"
              aria-labelledby="headingTwo1"
              data-bs-parent="#accordionExample6">
              <div class="accordion-body">
                <div class="row justify-content-center1">
                  <div class="card-datatable table-responsive" data-ajax-url="">
                    <table class="datatables-ajax border table display nowrap">
                      <thead>
                        <tr>
                          <th class="w-60">Student Name</th>
                          <th>Email</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Theresa Webb" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Theresa Webb</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">theresa.webb@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Leslie Alexander" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Leslie Alexander</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            leslie.alexander@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Eleanor Pena" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Eleanor Pena</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">eleanor.pena@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Marvin McKinney" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Marvin McKinney</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">marvin.mckinney@organization.com</td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Floyd Miles" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Floyd Miles</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">
                            floyd.miled@organization.com
                          </td>
                        </tr>
                        <tr>
                          <td class="d-flex align-items-center">
                            <img 
                              src="{{ asset('images/default/user.png') }}" 
                              alt="Kristin Watson" 
                              class="rounded-circle me-3" 
                              style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                              <div>Kristin Watson</div>
                              <small class="text-muted">KHD7S6</small>
                            </div>
                          </td>
                          <td class="text-primary">kristin.watson@organization.com</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
  </div> 

  <div class="col-md-4 col-sm-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <span class="badge btn btn-label-danger mb-2">Expiring in 2 weeks</span>
          <div class="d-flex justify-content-end gap-2">
            <a href="#" class="text-muted"><i class="ti ti-pencil"></i></a>
            <a href="#" class="text-muted"><i class="ti ti-trash"></i></a>
          </div>
        </div>
        <h6 class="card-title">Group Project I</h6>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEndI" aria-controls="offcanvasEndI" class="text-primary fw-semibold">4 Sections <i class="ti ti-chevron-right me-1"></i></a>
        <div class="mt-3">
          <a href="{{route('teacher.course.project_submissions',$row->id)}}" class="btn btn-primary btn-sm w-100">View Submissions <i class="ti ti-chevron-right me-1"></i></a>
          
        </div>

        <div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasEndI" aria-labelledby="offcanvasEndLabelI" aria-modal="true" role="dialog">
          <div class="offcanvas-header">
            <h5 id="offcanvasEndLabel" class="offcanvas-title">Group Project I</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
          </div>
          <div class="me-2 mx-4 my-xxl-n4 mb-2">
            <h6>4 Sections</h6>
          </div>
          <div class="offcanvas-body mx-0 flex-grow-0">
              <h6>Section A</h6>
              <div class="accordion mt-2" id="accordionExample1">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo1">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo1"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 1
                    </button>
                  </h2>
                  <div
                    id="accordionTwo1"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample1">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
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
                      Group 2
                    </button>
                  </h2>
                  <div
                    id="accordionTwo2"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo2"
                    data-bs-parent="#accordionExample2">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample3">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo3">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo3"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 3
                    </button>
                  </h2>
                  <div
                    id="accordionTwo3"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample3">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample4">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo4">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo4"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 4
                    </button>
                  </h2>
                  <div
                    id="accordionTwo4"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo4"
                    data-bs-parent="#accordionExample4">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample5">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo5">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo5"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 5
                    </button>
                  </h2>
                  <div
                    id="accordionTwo5"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo5"
                    data-bs-parent="#accordionExample5">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample6">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo6">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo6"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 6
                    </button>
                  </h2>
                  <div
                    id="accordionTwo6"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample6">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample7">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo7">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo7"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 7
                    </button>
                  </h2>
                  <div
                    id="accordionTwo7"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo7"
                    data-bs-parent="#accordionExample7">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2 mb-4" id="accordionExample8">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo8">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo8"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 8
                    </button>
                  </h2>
                  <div
                    id="accordionTwo8"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo8"
                    data-bs-parent="#accordionExample8">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <h6>Section B</h6>
      
              <div class="accordion mt-2" id="accordionExample1">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo1">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo1"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 1
                    </button>
                  </h2>
                  <div
                    id="accordionTwo1"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample1">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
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
                      Group 2
                    </button>
                  </h2>
                  <div
                    id="accordionTwo2"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo2"
                    data-bs-parent="#accordionExample2">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample3">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo3">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo3"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 3
                    </button>
                  </h2>
                  <div
                    id="accordionTwo3"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample3">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample4">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo4">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo4"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 4
                    </button>
                  </h2>
                  <div
                    id="accordionTwo4"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo4"
                    data-bs-parent="#accordionExample4">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample5">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo5">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo5"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 5
                    </button>
                  </h2>
                  <div
                    id="accordionTwo5"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo5"
                    data-bs-parent="#accordionExample5">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2 mb-4" id="accordionExample6">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo6">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo6"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 6
                    </button>
                  </h2>
                  <div
                    id="accordionTwo6"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample6">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <h6>Section C</h6>
              <div class="accordion mt-2" id="accordionExample1">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo1">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo1"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 1
                    </button>
                  </h2>
                  <div
                    id="accordionTwo1"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample1">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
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
                      Group 2
                    </button>
                  </h2>
                  <div
                    id="accordionTwo2"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo2"
                    data-bs-parent="#accordionExample2">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample3">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo3">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo3"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 3
                    </button>
                  </h2>
                  <div
                    id="accordionTwo3"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample3">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample4">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo4">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo4"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 4
                    </button>
                  </h2>
                  <div
                    id="accordionTwo4"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo4"
                    data-bs-parent="#accordionExample4">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample5">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo5">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo5"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 5
                    </button>
                  </h2>
                  <div
                    id="accordionTwo5"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo5"
                    data-bs-parent="#accordionExample5">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample6">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo6">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo6"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 6
                    </button>
                  </h2>
                  <div
                    id="accordionTwo6"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample6">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample7">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo7">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo7"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 7
                    </button>
                  </h2>
                  <div
                    id="accordionTwo7"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo7"
                    data-bs-parent="#accordionExample7">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2 mb-4" id="accordionExample8">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo8">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo8"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 8
                    </button>
                  </h2>
                  <div
                    id="accordionTwo8"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo8"
                    data-bs-parent="#accordionExample8">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <h6>Section D</h6>
      
              <div class="accordion mt-2" id="accordionExample1">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo1">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo1"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 1
                    </button>
                  </h2>
                  <div
                    id="accordionTwo1"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample1">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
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
                      Group 2
                    </button>
                  </h2>
                  <div
                    id="accordionTwo2"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo2"
                    data-bs-parent="#accordionExample2">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample3">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo3">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo3"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 3
                    </button>
                  </h2>
                  <div
                    id="accordionTwo3"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample3">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample4">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo4">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo4"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 4
                    </button>
                  </h2>
                  <div
                    id="accordionTwo4"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo4"
                    data-bs-parent="#accordionExample4">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample5">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo5">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo5"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 5
                    </button>
                  </h2>
                  <div
                    id="accordionTwo5"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo5"
                    data-bs-parent="#accordionExample5">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample6">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo6">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo6"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 6
                    </button>
                  </h2>
                  <div
                    id="accordionTwo6"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample6">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
          </div>
        </div> 

      </div>
    </div>
  </div>

  <div class="col-md-4 col-sm-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <span class="badge btn btn-label-danger mb-2">Expiring in 1 month</span>
          <div class="d-flex justify-content-end gap-2">
            <a href="#" class="text-muted"><i class="ti ti-pencil"></i></a>
            <a href="#" class="text-muted"><i class="ti ti-trash"></i></a>
          </div>
        </div>
        <h6 class="card-title">Group Project V</h6>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEndV" aria-controls="offcanvasEndV" class="text-primary fw-semibold">4 Sections <i class="ti ti-chevron-right me-1"></i></a>
        <div class="mt-3">
          <a href="{{route('teacher.course.project_submissions',$row->id)}}" class="btn btn-primary btn-sm w-100">View Submissions <i class="ti ti-chevron-right me-1"></i></a>
          
        </div>

        <div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasEndV" aria-labelledby="offcanvasEndLabelV" aria-modal="true" role="dialog">
          <div class="offcanvas-header">
            <h5 id="offcanvasEndLabel" class="offcanvas-title">Group Project V</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
          </div>
          <div class="me-2 mx-4 my-xxl-n4 mb-2">
            <h6>4 Sections</h6>
          </div>
          <div class="offcanvas-body mx-0 flex-grow-0">
              <h6>Section A</h6>
              <div class="accordion mt-2" id="accordionExample1">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo1">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo1"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 1
                    </button>
                  </h2>
                  <div
                    id="accordionTwo1"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample1">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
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
                      Group 2
                    </button>
                  </h2>
                  <div
                    id="accordionTwo2"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo2"
                    data-bs-parent="#accordionExample2">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample3">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo3">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo3"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 3
                    </button>
                  </h2>
                  <div
                    id="accordionTwo3"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample3">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample4">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo4">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo4"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 4
                    </button>
                  </h2>
                  <div
                    id="accordionTwo4"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo4"
                    data-bs-parent="#accordionExample4">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample5">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo5">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo5"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 5
                    </button>
                  </h2>
                  <div
                    id="accordionTwo5"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo5"
                    data-bs-parent="#accordionExample5">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample6">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo6">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo6"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 6
                    </button>
                  </h2>
                  <div
                    id="accordionTwo6"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample6">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample7">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo7">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo7"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 7
                    </button>
                  </h2>
                  <div
                    id="accordionTwo7"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo7"
                    data-bs-parent="#accordionExample7">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2 mb-4" id="accordionExample8">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo8">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo8"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 8
                    </button>
                  </h2>
                  <div
                    id="accordionTwo8"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo8"
                    data-bs-parent="#accordionExample8">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <h6>Section B</h6>
      
              <div class="accordion mt-2" id="accordionExample1">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo1">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo1"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 1
                    </button>
                  </h2>
                  <div
                    id="accordionTwo1"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample1">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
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
                      Group 2
                    </button>
                  </h2>
                  <div
                    id="accordionTwo2"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo2"
                    data-bs-parent="#accordionExample2">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample3">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo3">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo3"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 3
                    </button>
                  </h2>
                  <div
                    id="accordionTwo3"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample3">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample4">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo4">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo4"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 4
                    </button>
                  </h2>
                  <div
                    id="accordionTwo4"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo4"
                    data-bs-parent="#accordionExample4">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample5">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo5">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo5"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 5
                    </button>
                  </h2>
                  <div
                    id="accordionTwo5"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo5"
                    data-bs-parent="#accordionExample5">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2 mb-4" id="accordionExample6">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo6">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo6"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 6
                    </button>
                  </h2>
                  <div
                    id="accordionTwo6"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample6">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <h6>Section C</h6>
              <div class="accordion mt-2" id="accordionExample1">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo1">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo1"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 1
                    </button>
                  </h2>
                  <div
                    id="accordionTwo1"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample1">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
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
                      Group 2
                    </button>
                  </h2>
                  <div
                    id="accordionTwo2"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo2"
                    data-bs-parent="#accordionExample2">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample3">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo3">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo3"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 3
                    </button>
                  </h2>
                  <div
                    id="accordionTwo3"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample3">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample4">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo4">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo4"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 4
                    </button>
                  </h2>
                  <div
                    id="accordionTwo4"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo4"
                    data-bs-parent="#accordionExample4">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample5">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo5">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo5"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 5
                    </button>
                  </h2>
                  <div
                    id="accordionTwo5"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo5"
                    data-bs-parent="#accordionExample5">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample6">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo6">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo6"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 6
                    </button>
                  </h2>
                  <div
                    id="accordionTwo6"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample6">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample7">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo7">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo7"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 7
                    </button>
                  </h2>
                  <div
                    id="accordionTwo7"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo7"
                    data-bs-parent="#accordionExample7">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2 mb-4" id="accordionExample8">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo8">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo8"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 8
                    </button>
                  </h2>
                  <div
                    id="accordionTwo8"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo8"
                    data-bs-parent="#accordionExample8">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <h6>Section D</h6>
      
              <div class="accordion mt-2" id="accordionExample1">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo1">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo1"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 1
                    </button>
                  </h2>
                  <div
                    id="accordionTwo1"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample1">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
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
                      Group 2
                    </button>
                  </h2>
                  <div
                    id="accordionTwo2"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo2"
                    data-bs-parent="#accordionExample2">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample3">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo3">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo3"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 3
                    </button>
                  </h2>
                  <div
                    id="accordionTwo3"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample3">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample4">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo4">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo4"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 4
                    </button>
                  </h2>
                  <div
                    id="accordionTwo4"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo4"
                    data-bs-parent="#accordionExample4">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample5">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo5">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo5"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 5
                    </button>
                  </h2>
                  <div
                    id="accordionTwo5"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo5"
                    data-bs-parent="#accordionExample5">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class="accordion mt-2" id="accordionExample6">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo6">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo6"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Group 6
                    </button>
                  </h2>
                  <div
                    id="accordionTwo6"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample6">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                        <div class="card-datatable table-responsive" data-ajax-url="">
                          <table class="datatables-ajax border table display nowrap">
                            <thead>
                              <tr>
                                <th class="w-60">Student Name</th>
                                <th>Email</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Theresa Webb" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Theresa Webb</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">theresa.webb@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Leslie Alexander" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Leslie Alexander</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  leslie.alexander@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Eleanor Pena" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Eleanor Pena</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">eleanor.pena@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Marvin McKinney" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Marvin McKinney</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">marvin.mckinney@organization.com</td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Floyd Miles" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Floyd Miles</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">
                                  floyd.miled@organization.com
                                </td>
                              </tr>
                              <tr>
                                <td class="d-flex align-items-center">
                                  <img 
                                    src="{{ asset('images/default/user.png') }}" 
                                    alt="Kristin Watson" 
                                    class="rounded-circle me-3" 
                                    style="width: 20px; height: 20px; object-fit: cover;">
                                  <div>
                                    <div>Kristin Watson</div>
                                    <small class="text-muted">KHD7S6</small>
                                  </div>
                                </td>
                                <td class="text-primary">kristin.watson@organization.com</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
          </div>
        </div> 
      </div>
    </div>
  </div>
</div>
