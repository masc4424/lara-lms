@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Exam</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Exam Form</a>
</li>
@endsection
@section('title',  'Student Details')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' /> 
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
@endsection
@section('body')
@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<style type="text/css">
.text-truncate
{
  vertical-align: top;
}
.remov_buttom_line {
    border-bottom: 1px;
}
.scroll-y-course-details
{
  overflow-x: auto;
}
</style>
@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
<div class="row">
  <!-- User-detail Sidebar -->
  <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
    {!! $profile_leftbar !!}
  </div>
  <!--/ User Sidebar -->
  <!-- User Content -->
  <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
    <div class="row g-2 mb-2">
      <div class="col">
        <form name="validation-form" id="validation-form" action="" method="">
          <div class="accordion" id="accordionExample">
            <div class="card accordion-item">
              <h6 class="accordion-header" id="headingTwo">
                <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
                  <div>
                    <div>
                      <h5 id="accordionHeaderText">Course Subjects ({{$count}})</h5>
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
                        @foreach($courses as $course)
                          <div class="col-md-12 mb-2">
                            <div class="card">
                              <div class="card-body">
                                <div class="row">
                                  <div class="col-md-3">
                                    <small class="text-secondary">
                                      Course Name
                                    </small>
                                    <div>
                                      <h6>{{ $course->course_name }}</h6>
                                    </div>
                                  </div>
                                  <div class="col-md-3">
                                    <small class="text-secondary">
                                      Course Code
                                    </small>
                                    <div>
                                      <h6>{{ $course->course_code }}</h6>
                                    </div>
                                  </div>
                                  <div class="col-md-2">
                                    <small class="text-secondary">
                                      Exam Credit
                                    </small>
                                    <div>
                                      <h6>{{ $course->course_credits }}</h6>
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
                                    @if($course->selected)
                                      <a href="javascript:void(0);" class="btn-sm btn-icon text-danger">
                                        <i class="ti ti-trash"></i>
                                      </a>
                                    @else                                  
                                      <button type="button" class="btn btn-outline-primary select-btn" data-id="{{ $course->mst_courses_id }}">
                                        Select
                                      </button>
                                    @endif
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        @endforeach
                        {{-- <div class="col-md-12 mb-2">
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
                                  <a href="javascript:void(0);" class="btn-sm btn-icon text-danger">
                                    <i class="ti ti-trash"></i>
                                  </a>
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
                                  <a href="javascript:void(0);" class="btn-sm btn-icon text-danger">
                                    <i class="ti ti-trash"></i>
                                  </a>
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
                        </div> --}}
                      </div>
                  </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
    {{-- <div class="row g-2 mb-2">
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
    </div> --}}
  </div>
</div>
<div class="d-flex float-end mt-2">
  <button class="btn btn-label-primary me-2">Cancel</button>
  <button class="btn btn-primary">Approve</button>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
  <script src='{{asset(theme."assets/page/user.js?v=".RELEASE_VERSION)}}'></script>
@endsection