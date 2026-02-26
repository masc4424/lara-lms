<div class="row mt-2">
  <div class="col-md-4 col-sm-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <span class="badge btn btn-label-danger mb-2">Expiring in 3 days</span>
          <div class="d-flex justify-content-end gap-2">
            <a href="#" class="text-warning"><i class="fa-solid fa-circle-exclamation"></i></a>
          </div>
        </div>
        <h6 class="card-title mb-0">Metempshycosis</h6>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd" class="text-primary fw-semibold">6 Members <i class="ti ti-chevron-right me-1"></i></a>
        <p class="mt-2"><i>No Updates yet!</i></p>
        <div class="mt-3">
          <a href="{{route('student.course.projects.project_upload',$row->id)}}" class="btn btn-primary btn-sm w-100"><i class="ti ti-upload me-1"></i> Upload</a>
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
          <span class="badge btn btn-label-success mb-2">Submitted</span>
          <div class="d-flex justify-content-end gap-2">
            <p class="fw-bold">16/20</p>
          </div>
        </div>
        <h6 class="card-title mb-0">Transmigration</h6>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEndI" aria-controls="offcanvasEnd" class="text-primary fw-semibold">6 Members <i class="ti ti-chevron-right me-1"></i></a>
        <p class="mt-2"><i>No Updates yet!</i></p>
        <div class="mt-3">
          <a href="{{route('student.course.projects.project_performance',$row->id)}}" class="btn btn-label-primary btn-sm w-100">View Performance <i class="ti ti-chevron-right me-1"></i></a>     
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
          <span class="badge btn btn-label-success mb-2">Submitted</span>
          <div class="d-flex justify-content-end gap-2">
            <p class="fw-bold">NA</p>
          </div>
        </div>
        <h6 class="card-title mb-0">Thesis</h6>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEndV" aria-controls="offcanvasEnd" class="text-primary fw-semibold">6 Members <i class="ti ti-chevron-right me-1"></i></a>
        <p class="mt-2"><i>No Updates yet!</i></p>
        <div class="mt-3">
          <a href="" class="btn btn-label-primary btn-sm w-100">View Performance <i class="ti ti-chevron-right me-1"></i></a>          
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


