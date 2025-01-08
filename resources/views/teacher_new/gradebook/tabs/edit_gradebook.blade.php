<div class="row g-2 mb-2">
    <div class="col-12">

        <div class="d-flex justify-content-between">
            <!-- Section Dropdown -->
                <div id = "sectionDropdown" class="col-md-3 mt-3 mb-3">
                    <label for="selectedSection">Section<span class="text-danger mt-1">*</span></label>
                    <select id="selectedSection" name="selectedSection" class="form-select select2">
                        <option value="">Select Section</option>
                        @foreach($sections as $key=>$value)
                        <option value="{{$value->section_id}}">{{$value->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="card col-md-4 pl-1" style="height: 39px; margin-top: 36px; width: 350px;">
                    <div class="d-flex mt-2">
                        <div class="d-flex justify-content-between gap-2">
                            <label class="switch switch-primary switch-sm me-0">
                                <input type="checkbox" class="switch-input">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="switch-label"></span>
                            </label>
                            <p class="m-0 me-2">Show Percentage</p> |
                            <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd" class="text-primary"><i class="ti ti-scale"></i> Schemes
                            <i class="ti ti-chevron-right"></i></a>
                        </div>
                        
                    </div>
                </div>

                <div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel" aria-modal="true" role="dialog">
                    <div class="offcanvas-header">
                        <h5 id="offcanvasEndLabel" class="offcanvas-title">Schemes</h5>
                        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <p class="m-4 mb-0 mt-xxl-n4 text-muted">Media & Communications 2024-2025</p>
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
                                    <h6>Title Here</h6>
                                    <p class="text-muted"><i class="ti ti-ti ti-clipboard-list"></i>EXAM  <i class="ti ti-ti ti-clock"></i>QUIZZES  <i class="ti ti-ti ti-writing"></i>ASSIGNMENTS</p>
                                    <div class="card-datatable table-responsive" data-ajax-url="">
                                        <table class="datatables-ajax border table display nowrap">
                                            <thead>
                                                <tr>
                                                <th class="w-60">Type</th>
                                                <th>Weightage</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        Mid-Term Examiantion
                                                    </td>
                                                    <td >
                                                        30%
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                    Quizzes
                                                    </td>
                                                    <td >
                                                    15%
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        Assignments
                                                    </td>
                                                    <td >
                                                        40%
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <b>Total</b>
                                                    </td>
                                                    <td class="text-success">
                                                        85%
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <p class="text-muted"><i class="ti ti-ti ti-settings"></i>CUSTOM</p>
                                    <div class="card-datatable table-responsive" data-ajax-url="">
                                        <table class="datatables-ajax border table display nowrap">
                                            <thead>
                                                <tr>
                                                <th class="w-60">Type</th>
                                                <th>Weightage</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        Viva
                                                    </td>
                                                    <td >
                                                        5%
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                    Lab Practicals
                                                    </td>
                                                    <td >
                                                    10%
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <b>Total</b>
                                                    </td>
                                                    <td class="text-success">
                                                        15%
                                                    </td>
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
                                    <table class="datatables-ajax border table display nowrap">
                                      <thead>
                                        <tr>
                                          <th>Grade</th>
                                          <th>Scale</th>
                                          <th>Point</th>
                                          <th>Description</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <tr>
                                            <td>O</td>
                                            <td>95-100</td>
                                            <td>10</td>
                                            <td>Outstanding</td>
                                        </tr>
                                        <tr>
                                            <td>A+</td>
                                            <td>85-94</td>
                                            <td>9</td>
                                            <td>Excellent</td>
                                        </tr>
                                        <tr>
                                            <td>A</td>
                                            <td>75-84</td>
                                            <td>8</td>
                                            <td>Very Good</td>
                                        </tr>
                                        <tr>
                                            <td>B+</td>
                                            <td>65-74</td>
                                            <td>7</td>
                                            <td>Good</td>
                                        </tr>
                                        <tr>
                                            <td>B</td>
                                            <td>55-64</td>
                                            <td>6</td>
                                            <td>Above Average</td>
                                        </tr>
                                        <tr>
                                            <td>C</td>
                                            <td>45-54</td>
                                            <td>5</td>
                                            <td>Average</td>
                                        </tr>
                                        <tr>
                                            <td>P</td>
                                            <td>35-44</td>
                                            <td>4</td>
                                            <td>Pass</td>
                                        </tr>
                                        <tr>
                                            <td>F</td>
                                            <td>&lt;35</td>
                                            <td>3-0</td>
                                            <td>Fail</td>
                                        </tr>
                                        <tr>
                                            <td>Ab</td>
                                            <td>Ab</td>
                                            <td>Absent</td>
                                            <td>Absent</td>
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

        


        <div class="d-flex justify-content-between">
            <div>
                <h5>Student List</h5>
            </div>
            <div>
                <label class="switch switch-primary switch-sm me-0 mt-2">
                                <input type="checkbox" class="switch-input">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <p class="switch-label">Apply grades automatically</p>
                            </label>
                
            </div>
            <div>
                <a href="" class="btn btn-label-primary waves-effect">Cancel</a>
                <button id="get_students" class="btn btn-primary waves-effect waves-light text-white m-1">Save</button>
            </div>
        </div>


        <!-- DataTable Card -->
        <div id="dataTableCard" class="card mt-3">
            <div class="card-datatable-list table-responsive" data-ajax-url="{{route('teacher.gradebook.edit1',$id)}}" data-page="{{__('adminstaticword.Marksheet')}}">
                <table id="studentTable" class="datatables-ajax-list table">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Physics quiz</th>
                            <th>Numericals</th>
                            <th>Mid Term Examiantion</th>
                            <th>Biology quiz</th>
                            <th class="w-60">Viva <i class="ti ti-info-circle"</th>
                            <th class="w-50">Lab Practicals <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd1" aria-controls="offcanvasEnd1" class="text-primary"><i class="ti ti-info-circle text-muted"></i></a></th>
                            <th>Total Percentage</th>
                            <th>Grade</th>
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
                            <td>24/80</td>
                            <td>24/80</td>
                            <td>24/80</td>
                            <td>24/70</td>
                            <td>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="4" />
                                    <span class="input-group-text">/7</span>
                                </div>
                            </td>
                            <td>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="4" />
                                    <span class="input-group-text">/5</span>
                                </div>
                            </td>
                            <td>24</td>
                            <td>
                                <select id="select2Basic" class="select2 form-select">
                                    <option value="">Choose</option>
                                    <option value="1">O</option>
                                    <option value="2">A+</option>
                                    <option value="3">A</option>
                                    <option value="4">B</option>
                                    <option value="5">B+</option>
                                </select>
                            </td>
                        </tr>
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
                            <td>24/80</td>
                            <td>24/80</td>
                            <td>24/80</td>
                            <td>24/70</td>
                            <td>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="4" />
                                    <span class="input-group-text">/7</span>
                                </div>
                            </td>
                            <td>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="0" />
                                    <span class="input-group-text">/5</span>
                                </div>
                            </td>
                            <td>24</td>
                            <td>
                                A+
                            </td>
                        </tr>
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
                            <td>24/80</td>
                            <td>24/80</td>
                            <td>24/80</td>
                            <td>24/70</td>
                            <td>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="4" />
                                    <span class="input-group-text">/7</span>
                                </div>
                            </td>
                            <td>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="2" />
                                    <span class="input-group-text">/5</span>
                                </div>
                            </td>
                            <td>24</td>
                            <td>
                                <select id="select2Basic" class="select2 form-select">
                                    <option value="">Choose</option>
                                    <option value="1">O</option>
                                    <option value="2">A+</option>
                                    <option value="3">A</option>
                                    <option value="4">B</option>
                                    <option value="5">B+</option>
                                </select>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasEnd1" aria-labelledby="offcanvasEndLabel1" aria-modal="true" role="dialog">
                    <div class="offcanvas-header">
                        <h5 id="offcanvasEndLabel" class="offcanvas-title"><i class="ti ti-ti ti-settings"></i>Lab Practicals</h5>
                        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <p class="m-4 mb-0 mt-xxl-n4 text-muted">Media & Communications 2024-2025</p>
                    <div class="offcanvas-body mx-0 flex-grow-0"> 
                        <p class="text-muted">RUBRIC DESCRIPTION</p>                         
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
                                Excellent &bull; 5 Points
                              </button>
                            </h2>
                            <div
                              id="accordionTwo1"
                              class="accordion-collapse collapse"
                              aria-labelledby="headingTwo1"
                              data-bs-parent="#accordionExample1">
                              <div class="accordion-body">
                                <div class="row justify-content-center1">
                                    <p class="text-muted">DESCRIPTION</p>
                                    <p>
                                        Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                        Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                                    </p>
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
                                    Good &bull; 4 Points
                                  </button>
                                </h2>
                                <div
                                  id="accordionTwo2"
                                  class="accordion-collapse collapse"
                                  aria-labelledby="headingTwo2"
                                  data-bs-parent="#accordionExample2">
                                  <div class="accordion-body">
                                    <div class="row justify-content-center1">
                                        <p class="text-muted">DESCRIPTION</p>
                                        <p>
                                            Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                            Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                                        </p>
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
                                    Average &bull; 3 Points
                                  </button>
                                </h2>
                                <div
                                  id="accordionTwo3"
                                  class="accordion-collapse collapse"
                                  aria-labelledby="headingTwo3"
                                  data-bs-parent="#accordionExample3">
                                  <div class="accordion-body">
                                    <div class="row justify-content-center1">
                                        <p class="text-muted">DESCRIPTION</p>
                                        <p>
                                            Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                            Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                                        </p>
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
                                    Below Average &bull; 2 Points
                                  </button>
                                </h2>
                                <div
                                  id="accordionTwo4"
                                  class="accordion-collapse collapse"
                                  aria-labelledby="headingTwo1"
                                  data-bs-parent="#accordionExample4">
                                  <div class="accordion-body">
                                    <div class="row justify-content-center1">
                                        <p class="text-muted">DESCRIPTION</p>
                                        <p>
                                            Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                            Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                                        </p>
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
                                    data-bs-target="#accordionTwo1"
                                    aria-expanded="true"
                                    aria-controls="accordionTwo">
                                    Poor &bull; 1 Point
                                  </button>
                                </h2>
                                <div
                                  id="accordionTwo5"
                                  class="accordion-collapse collapse"
                                  aria-labelledby="headingTwo5"
                                  data-bs-parent="#accordionExample5">
                                  <div class="accordion-body">
                                    <div class="row justify-content-center1">
                                        <p class="text-muted">DESCRIPTION</p>
                                        <p>
                                            Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                            Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                                        </p>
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
                                    Fail &bull; 0 Points
                                  </button>
                                </h2>
                                <div
                                  id="accordionTwo1"
                                  class="accordion-collapse collapse"
                                  aria-labelledby="headingTwo6"
                                  data-bs-parent="#accordionExample6">
                                  <div class="accordion-body">
                                    <div class="row justify-content-center1">
                                        <p class="text-muted">DESCRIPTION</p>
                                        <p>
                                            Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                            Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                                        </p>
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