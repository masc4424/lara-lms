@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Result</a>
</li>
@endsection
@section('title',  __('adminstaticword.gradebook'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
@section('body')
<div class="row">
  <div class="col-12">
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
          <h4 class="card-header">{{ __('adminstaticword.gradebook') }}</h4>
      </div>
  </div>
</div>  
@if ($gd_scheme == 0)
<div class="card d-flex align-items-center justify-content-center mb-2">
    
    <h5 class="text-center mb-2 mt-4">
        You can not view gradebook before applying marking scheme to course
    </h5>
    <div class="text-center mb-2 mt-2">      
        <img class="w-75" src="{{ asset('images/default/grading_illustration.png') }}" alt="">
    </div>
    
    <p class="text-center mb-4 mt-2">
      <a href="{{route('grading-certificate.marking-scheme')}}" class="btn btn-primary waves-effect waves-light"><i class="ti ti-plus me-1"></i>Marking Scheme</a>
    </p>
</div> 
@else
<div class="row g-2 mb-2">
  <div class="col">
    <form action="">
      <div class="accordion" id="accordionExample">
          <div class="card accordion-item">
              <h6 class="accordion-header" id="headingTwo">
                  <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
                    <span id="accordionHeaderText">Select the following to get the list of students -</span>
                  </button>
              </h6>
              <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                      <div class="row justify-content-center1">
                          <div class="col-md-6 mb-2">
                              <label for="term_id">Term <span class="text-danger">*</span></label>
                              <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Term" data-next-id="university_program_id" data-next-url="{{route('ajax.getUniversityProgramByTerm')}}">
                                  @foreach($terms as $term)
                                  <option value="{{$term->term_id}}" @if($term->term_id == $lest_term_id) selected @endif>{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                                  @endforeach
                              </select>
                          </div>
                          <div class="col-md-6 mb-2">
                              <label for="university_program_id">Program <span class="text-danger">*</span></label>
                              <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select" data-next-id="course_id" data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}">
                                  <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Programs')}}</option>
                                  
                              </select>
                          </div>
                          <div class="col-md-6 mb-2">
                              <label for="course">Course <span class="text-danger">*</span></label>
                              <select id="course_id" name="course_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select" data-next-id="section_id" data-next-url="{{route('ajax.getSectionListByCourse')}}">
                                  <option value="">Course</option>
                                  
                              </select>
                          </div>
                          <div class="col-md-6 mb-2">
                              <label for="section_id">Section </label>
                              <select id="section_id" name="section_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="All">
                                <option value="">All</option>
                                  
                              </select>
                          </div>
                      </div>
                      <div class="justify-content-center mt-3 text-center">
                          <a href="" class="btn btn-label-primary waves-effect">Reset</a>
                          <button type="submit" id="get_students" class="btn btn-primary waves-effect waves-light text-white m-1">Get Students</button>
                      </div>
                  </div>
              </div>
          </div>
      </div>
    </form>
    <div class="row">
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
            <div class="col-md-2 mt-4 w-auto">
                <div class="d-flex col-md-3 border border-label-light mt-1 rounded-3 border-3 w-px-200 bg-white">
                  <a class="nav-link dropdown-toggle hide-arrow mx-2 mt-2" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar mt-1">
                        {{-- @php
                          $profileImg = $value_t['profile_img'] ?? null;
                          $instructorName = $value_t['teacher_name'] ?? 'User';
                          
                        @endphp --}}

                        {{-- @if($profileImg && ImageHelper::file_exists_check('profile_img/' . $profileImg))
                          @php
                              $imagePath = AWS_PATH_SHOW . '/profile_img/' . $profileImg;
                          @endphp
                          <div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="{{ $instructorName }}" data-bs-original-title="{{ $instructorName }}">
                              <img src="{{ $imagePath }}" alt="Avatar" class="rounded-circle pull-up">
                          </div>
                        @else --}}
                          
                          @php
                            $instructorName = 'Ananya Srivastava';
                              $shortName = strtoupper(substr($instructorName, 0, 1));
                              $imagePath = default_user_profile_image($shortName, "rounded-circle pull-up");
                          @endphp
                          <div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="{{ $instructorName }}" data-bs-original-title="{{ $instructorName }}">
                              {!! $imagePath !!}
                          </div>
                          {{-- <div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="{{ $instructorName }}" data-bs-original-title="{{ $instructorName }}">
                            {!! $imagePath !!}
                        </div> --}}
                      {{-- @endif --}}
                    </div>
                  </a>
                  <p class="mt-3">{{ $instructorName }}</p>
                </div>
            </div>
            <div class="col-md-2 mt-4 w-auto">
                <div class="d-flex col-md-3 border border-label-light mt-1 rounded-3 border-3 w-px-200 bg-white">
                  <a class="nav-link dropdown-toggle hide-arrow mx-2 mt-2" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar mt-1">
                        {{-- @php
                          $profileImg = $value_t['profile_img'] ?? null;
                          $instructorName = $value_t['teacher_name'] ?? 'User';
                          
                        @endphp --}}

                        {{-- @if($profileImg && ImageHelper::file_exists_check('profile_img/' . $profileImg))
                          @php
                              $imagePath = AWS_PATH_SHOW . '/profile_img/' . $profileImg;
                          @endphp
                          <div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="{{ $instructorName }}" data-bs-original-title="{{ $instructorName }}">
                              <img src="{{ $imagePath }}" alt="Avatar" class="rounded-circle pull-up">
                          </div>
                        @else --}}
                          
                          @php
                            $instructorName = 'Ananya Srivastava';
                              $shortName = strtoupper(substr($instructorName, 0, 1));
                              $imagePath = default_user_profile_image($shortName, "rounded-circle pull-up");
                          @endphp
                          <div class="avatar avatar-sm " data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="{{ $instructorName }}" data-bs-original-title="{{ $instructorName }}">
                              {!! $imagePath !!}
                          </div>
                          {{-- <div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="{{ $instructorName }}" data-bs-original-title="{{ $instructorName }}">
                            {!! $imagePath !!}
                        </div> --}}
                      {{-- @endif --}}
                    </div>
                  </a>
                  <p class="mt-3">{{ $instructorName }}</p>
                </div>
            </div>
            <div class="col-md-1"></div>
            <div class="card col-md-4" style="height: 39px; margin-top: 36px; width: 350px;">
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
    </div>

    <div>
      <h5>Student List</h5>
      <!-- DataTable Card -->
      <!-- <div id="dataTableCard" class="card mt-3">
          <div class="card-datatable table-responsive">
              <table id="studentTable" class="datatables-basic table">
                  <thead>
                      <tr>
                          <th>Student Name</th>
                          <th>Physics quiz</th>
                          <th>Numericals</th>
                          <th>Mid Term Examiantion</th>
                          <th>Biology quiz</th>
                          <th class="w-25">Viva <i class="ti ti-info-circle"</th>
                          <th class="w-60">Lab Practicals <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd1" aria-controls="offcanvasEnd1" class="text-primary"><i class="ti ti-info-circle text-muted"></i></a></th>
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
                          <td>-</td>
                          <td>-</td>
                          <td>24</td>
                          <td>-</td>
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
                          <td>-</td>
                          <td>-</td>
                          <td>24</td>
                          <td>-</td>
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
                          <td>-</td>
                          <td>-</td>
                          <td>24</td>
                          <td>-</td>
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
      </div> -->
      <div id="dataTableCard" class="card mt-3">
        <div class="d-flex justify-content-between">
          <div>
              <h5></h5>
          </div>
        </div>
        <div class="card-datatable table-responsive">
            <table id="studentTable" class="datatables-basic table">
                <thead>
                    <tr>
                      @if(isset($header_data) && !empty($header_data))
                      @foreach ($header_data as $header)
                        
                      <!-- @if($msh_details->is_show_in_details == 'y') -->
                        <!-- <th>{{$header->hader_name != null ? $header->hader_name : $header->mc_hader_name }}
                          @if($header->nevigate_type == "c") 
                          <a aria-controls="offcanvasEnd1" class="text-primary side_modal_open"><i class="ti ti-info-circle text-muted"></i></a>
                          @endif 
                        </th> -->
                      <!-- @else -->
                      <th>{{ $header->mc_hader_name }}</th>
                      <!-- @endif -->
                      @endforeach
                      @endif
                    </tr>
                </thead>
                <tbody>
                    @if(isset($gd_student_list) && !empty($gd_student_list))
                    @foreach ($gd_student_list as $students)
                    <tr>
                      
                      @foreach ($students as $value)

                        @if ($value->nevigate_type == 'stu')
                        @php  
                        $studen_info = explode('|', $value->igd_get_score); 
                        
                        @endphp

                        <td class="d-flex align-items-center">
                            <img 
                            src="{{ asset('images/default/user.png') }}" 
                            alt="Theresa Webb" 
                            class="rounded-circle me-3" 
                            style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                            <div>{{$studen_info[0]}}</div>
                            <small class="text-muted">{{$studen_info[1]}}</small>
                            </div>
                        </td>


                        @else
                        <td>{{ $value->igd_get_score != null ? $value->igd_get_score : "--" }}</td>
                        @endif

                      @endforeach

                    </tr>
                    @endforeach
                    @endif
                    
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
</div>
@endif
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<!-- <script>
    document.addEventListener("DOMContentLoaded", function () {
        const termSelect = document.getElementById("term_id");
        const programSelect = document.getElementById("university_program_id");
        const courseSelect = document.getElementById("course_id");
        const accordionHeaderText = document.getElementById("accordionHeaderText");
        const accordionCollapse = document.getElementById("accordionTwo");

        function updateAccordionHeader() {
            // Update only if the accordion is collapsed
            if (!accordionCollapse.classList.contains("show")) {
                const termText = termSelect.options[termSelect.selectedIndex]?.text || "Select a Term";
                const programText = programSelect.options[programSelect.selectedIndex]?.text || "Select a Program";
                const courseText = courseSelect.options[courseSelect.selectedIndex]?.text || "Select a Course";

                accordionHeaderText.innerHTML = `${termText} &bull; ${programText} &bull; ${courseText}`;
            }
        }

        termSelect.addEventListener("change", updateAccordionHeader);
        programSelect.addEventListener("change", updateAccordionHeader);
        courseSelect.addEventListener("change", updateAccordionHeader);

        // Event listener for accordion collapse
        accordionCollapse.addEventListener("hidden.bs.collapse", updateAccordionHeader);

        accordionCollapse.addEventListener("shown.bs.collapse", function () {
            accordionHeaderText.innerHTML = "Select the following to get the list of students -";
        });

        const getStudentsButton = document.getElementById("get_students");
        const sectionDropdown = document.getElementById("sectionDropdown");
        const dataTableCard = document.getElementById("dataTableCard");
        const sectionSelect = document.getElementById("section");
        const selectedSectionDropdown = document.getElementById("selectedSection");

        getStudentsButton.addEventListener("click", function (e) {
            e.preventDefault();

            const bootstrapCollapse = new bootstrap.Collapse(accordionCollapse, {
                toggle: false
            });
            bootstrapCollapse.hide();

            updateAccordionHeader();

            sectionDropdown.classList.remove("d-none");

            selectedSectionDropdown.value = sectionSelect.value;

            dataTableCard.classList.remove("d-none");
        });
    });
</script> -->

<script>
    var columns = [0,1];
    var title = '';
  </script>
<script src='{{asset(theme."assets/page/gradebook_index.js?v=".RELEASE_VERSION)}}'></script>
@endsection