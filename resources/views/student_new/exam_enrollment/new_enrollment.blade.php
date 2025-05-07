@extends(view_student.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Exam Enrollment</a>
</li>
@endsection
@section('title',  'New Exam Enrollment')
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
          <h4 class="card-header">New Exam Enrollment</h4>
      </div>
  </div>
</div>
<div class="row g-2 mb-2">
  <div class="card">
    <div class="card-body">
      <div class="row">
        <div class="col-md-3">
          <span class="text-secondary">Exam Type</span>
          <span>Unit Test 5</span>
        </div>
        <div class="col-md-3">
          <span class="text-secondary">Term</span>
          <span>Mid Term</span>
        </div>
        <div class="col-md-3">
          <span class="text-secondary">Start Date</span>
          <span>04/25/2018</span>
        </div>
        <div class="col-md-3">
          <span class="text-secondary">End Date</span>
          <span>04/25/2018</span>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="row g-2 mb-2">
  <div class="col">
    <form name="validation-form" id="validation-form" action="" method="">
      <div class="accordion" id="accordionExample">
        <div class="card accordion-item">
          <h6 class="accordion-header" id="headingTwo">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
              <div>
                <div>
                  <h5 id="accordionHeaderText">Course Subjects (8)</h5>
                </div>
                <div>
                  <span class="text-secondary">You have to select All Subjects</span>
                </div>
              </div>
            </button>
          </h6>
          <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
              <div class="accordion-body">
                  <div class="row justify-content-center1">
                    <div class="col-md-12 mb-2">
                      <div class="card">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Name
                              </small>
                              <div>
                                <h6>English</h6>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Code
                              </small>
                              <div>
                                <h6>ABC 4567</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Exam Credit
                              </small>
                              <div>
                                <h6>20</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Attendance
                              </small>
                              <div>
                                <h6>75%</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <button class="btn btn-primary">Selected</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12 mb-2">
                      <div class="card">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Name
                              </small>
                              <div>
                                <h6>English</h6>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Code
                              </small>
                              <div>
                                <h6>ABC 4567</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Exam Credit
                              </small>
                              <div>
                                <h6>20</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Attendance
                              </small>
                              <div>
                                <h6>75%</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <button class="btn btn-outline-primary">Select</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12 mb-2">
                      <div class="card">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Name
                              </small>
                              <div>
                                <h6>English</h6>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Code
                              </small>
                              <div>
                                <h6>ABC 4567</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Exam Credit
                              </small>
                              <div>
                                <h6>20</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Attendance
                              </small>
                              <div>
                                <h6>75%</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <button class="btn btn-outline-primary">Select</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12 mb-2">
                      <div class="card bg-label-danger">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Name
                              </small>
                              <div>
                                <h6>English</h6>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Code
                              </small>
                              <div>
                                <h6>ABC 4567</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Exam Credit
                              </small>
                              <div>
                                <h6>20</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Attendance
                              </small>
                              <div>
                                <h6>75%</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <button class="btn btn-outline-primary disabled">Select</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12 mb-2">
                      <div class="card">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Name
                              </small>
                              <div>
                                <h6>English</h6>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Code
                              </small>
                              <div>
                                <h6>ABC 4567</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Exam Credit
                              </small>
                              <div>
                                <h6>20</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Attendance
                              </small>
                              <div>
                                <h6>75%</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <button class="btn btn-outline-primary">Select</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12 mb-2">
                      <div class="card">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Name
                              </small>
                              <div>
                                <h6>English</h6>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Code
                              </small>
                              <div>
                                <h6>ABC 4567</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Exam Credit
                              </small>
                              <div>
                                <h6>20</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Attendance
                              </small>
                              <div>
                                <h6>75%</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <button class="btn btn-outline-primary">Select</button>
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
    </form>
  </div>
</div>
<div class="row g-2 mb-2">
  <div class="col">
    <form name="validation-form" id="validation-form" action="" method="">
      <div class="accordion" id="accordionExample">
        <div class="card accordion-item">
          <h6 class="accordion-header" id="headingTwo">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
              <div>
                <div>
                  <h5 id="accordionHeaderText">Backlog Subjects (8)</h5>
                </div>
                <div>
                  <span class="text-secondary">You have to select All Subjects</span>
                </div>
              </div>
            </button>
          </h6>
          <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
              <div class="accordion-body">
                  <div class="row justify-content-center1">
                    <div class="col-md-12 mb-2">
                      <div class="card">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Name
                              </small>
                              <div>
                                <h6>English</h6>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Code
                              </small>
                              <div>
                                <h6>ABC 4567</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Exam Credit
                              </small>
                              <div>
                                <h6>20</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Attendance
                              </small>
                              <div>
                                <h6>75%</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <button class="btn btn-primary">Selected</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12 mb-2">
                      <div class="card">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Name
                              </small>
                              <div>
                                <h6>English</h6>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Code
                              </small>
                              <div>
                                <h6>ABC 4567</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Exam Credit
                              </small>
                              <div>
                                <h6>20</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Attendance
                              </small>
                              <div>
                                <h6>75%</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <button class="btn btn-outline-primary">Select</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12 mb-2">
                      <div class="card">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Name
                              </small>
                              <div>
                                <h6>English</h6>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Code
                              </small>
                              <div>
                                <h6>ABC 4567</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Exam Credit
                              </small>
                              <div>
                                <h6>20</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Attendance
                              </small>
                              <div>
                                <h6>75%</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <button class="btn btn-outline-primary">Select</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12 mb-2">
                      <div class="card bg-label-danger">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Name
                              </small>
                              <div>
                                <h6>English</h6>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Code
                              </small>
                              <div>
                                <h6>ABC 4567</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Exam Credit
                              </small>
                              <div>
                                <h6>20</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Attendance
                              </small>
                              <div>
                                <h6>75%</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <button class="btn btn-outline-primary disabled">Select</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12 mb-2">
                      <div class="card">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Name
                              </small>
                              <div>
                                <h6>English</h6>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Code
                              </small>
                              <div>
                                <h6>ABC 4567</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Exam Credit
                              </small>
                              <div>
                                <h6>20</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Attendance
                              </small>
                              <div>
                                <h6>75%</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <button class="btn btn-outline-primary">Select</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12 mb-2">
                      <div class="card">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Name
                              </small>
                              <div>
                                <h6>English</h6>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <small class="text-secondary">
                                Course Code
                              </small>
                              <div>
                                <h6>ABC 4567</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Exam Credit
                              </small>
                              <div>
                                <h6>20</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <small class="text-secondary">
                                Attendance
                              </small>
                              <div>
                                <h6>75%</h6>
                              </div>
                            </div>
                            <div class="col-md-2">
                              <button class="btn btn-outline-primary">Select</button>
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
    </form>
  </div>
</div>
<div class="d-flex float-end mt-2">
  <button class="btn btn-label-primary me-2">Clear All</button>
  <a aria-controls="offcanvasEnd" class="side_modal_open" data-action="{{route('student.exam-enrollment.student_details')}}">
    <span class="btn btn-primary">Next</span>
  </a>
</div>
{{-- @endif --}}
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/student/exam_enrollment.js?v=".RELEASE_VERSION)}}'></script>
@endsection