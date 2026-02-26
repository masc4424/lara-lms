@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Report & Analytics</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Curriculum</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ route('reports.curriculum_course_details') }}">Course Details</a>
</li>
@endsection
@section('title', 'Student Attendance Report')
{{-- @section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics') --}}
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{ Session::get('success') }}</h5>
    @if(Session::has('success_details'))
      <p class="mb-0 text-black-50">
        {{ Session::get('success_details') }}
      </p>
      @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

{{-- @php
// Get performance data
$performance_data = isset($student_performance_data[0]) ? $student_performance_data[0] : null;
$overall_completion = $performance_data ? $performance_data->overall_completion_percentage : 0;
$attendance_percentage = $performance_data ? $performance_data->attendance_percentage : 0;
$total_classes = $performance_data ? $performance_data->total_classes : 0;
$classes_attended = $performance_data ? $performance_data->classes_attended : 0;
@endphp --}}

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h3 class="card-header d-flex align-items-center">
        <a href="{{ route('reports.curriculum_course_details') }}" class="me-2 text-decoration-none">
          <i class="ti ti-arrow-left"></i>
        </a>
        Student Progress Report
      </h3>
    </div>
  </div>
</div>

<div class="row g-3">
  <!-- Sidebar -->
  <div class="col-md-3">
    <div class="card mb-4">
      <div class="card-body">
        <div class="customer-avatar-section">
          <div class="d-flex align-items-center flex-column">
            {{-- @if(!empty($row->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$row->user_img))
              <img src="{{App\Helpers\ImageHelper::file_get_path('profile_img/'.$row->user_img)}}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar">
            @else --}}
              {!! default_user_profile_image('KS','w-px-100 h-px-100','uploadedAvatar') !!}
            {{-- @endif --}}
            <div class="customer-info text-center">
              {{-- <h4 class="mb-1">{{$row->full_name}}</h4> --}}
              <h4 class="mb-1">Kabir Sahani</h4>
              {{-- <small>
                  {{ ($row->user_type == 's') ? __('adminstaticword.rollNo') : __('adminstaticword.EmployeeId') }} :  
                  {{ ($row->user_type == 's') ? ($row->identification_number ? $row->identification_number : 'N/A') : ($row->employee_id ? $row->employee_id : 'N/A') }}
              </small>         --}}
            </div>
          </div>
        </div>
        <div class="flex-wrap my-4">
          {{-- @if($row->user_type=='s') --}}
          <div class="d-flex align-items-center gap-2 mb-3">
            <div class="avatar">
              <div class="avatar-initial rounded bg-label-primary">
                <i class="ti ti-stack-2 ti-md"></i>
              </div>
            </div>
            <div class="gap-0 d-flex flex-column user-profile-details">
              {{-- <p class="mb-0 fw-medium">{{$row->program_name}}</p>
              <small>{{$row->semester_name}}</small> --}}
              <p class="mb-0 fw-medium">Program Name Here</p>
              <small>Semester II</small>
            </div>
          </div>
          {{-- @endif --}}
          <div class="d-flex align-items-center gap-2 mb-3">
            <div class="avatar">
              <div class="avatar-initial rounded bg-label-primary">
                <i class="ti ti-book ti-md"></i>
              </div>
            </div>
            <div class="gap-0 d-flex flex-column user-profile-details">
              {{-- <p class="mb-0 fw-medium"> {{ ($row->suppot_user_type=='c') ? __('adminstaticword.Client') : $row->account_name}}</p>
              <small>{{ ($row->suppot_user_type=='c') ? __('adminstaticword.Administrator') : $roles}}</small> --}}
              <p class="mb-0 fw-medium"> Course Name</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="col-md-9">
    <div class="row g-3">
      <!-- Course Completion -->
      <div class="col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="flex-grow-1">
                <h6 class="mb-2">Course Completion</h6>
                <p class="text-muted small mb-0">This represents how much of the courses content have you completed.</p>
              </div>
              <div class="flex-shrink-0 ms-3">
                <div id="courseCompletionChart" style="width: 120px; height: 120px;" data-percentage="85"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Attendance -->
      <div class="col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="flex-grow-1">
                <h6 class="mb-2">Attendance</h6>
                <p class="text-muted small mb-0">This represents how many of the classes student have you attended.</p>
                <small class="text-muted">In 36 classes</small>
              </div>
              <div class="flex-shrink-0 ms-3">
                <div id="attendanceChart" style="width: 120px; height: 120px;" data-percentage="78"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Grade Table -->
    <div class="accordion mt-2" id="accordionExample">
      <div class="card accordion-item">
        <h2 class="accordion-header" id="headingTwo1">
          <button
            type="button"
            class="accordion-button collapsed"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwo1"
            aria-expanded="true"
            aria-controls="accordionTwo1">         
              Grade Summary              
          </button>
        </h2>
        <div
          id="accordionTwo1"
          class="accordion-collapse collapse"
          aria-labelledby="headingTwo1"
          data-bs-parent="#accordionExample">
          <div class="accordion-body">
            <div class="row justify-content-center1">
              <div class="table-responsive">
                <table class="table border">
                  <thead>
                    <tr>
                      <th>Assessment Type</th>
                      <th>Weightage(%)</th>
                      <th>Total Marks</th>
                      <th>Weighted Marks</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Quiz</td>
                      <td>30</td>
                      <td>57.5</td>
                      <td>17.25</td>
                    </tr>
                    <tr>
                      <td>Assignment</td>
                      <td>20</td>
                      <td>57.5</td>
                      <td>11.5</td>
                    </tr>
                    <tr>
                      <td>Mid Term Examination</td>
                      <td>40</td>
                      <td>57.5</td>
                      <td>23</td>
                    </tr>
                    <tr>
                      <td><i class="ti ti-info-circle"></i>Viva</td>
                      <td>10</td>
                      <td>NA</td>
                      <td>NA</td>
                    </tr>
                    <tr>
                      <td><b>Total</b></td>
                      <td></td>
                      <td></td>
                      <td>
                        <b>51.75</b><span class="text-muted">(Grade NA)</span>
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
    <!-- Detailed Grades Table -->
    <div class="accordion mt-2" id="accordionExample">
      <div class="card accordion-item">
        <h2 class="accordion-header" id="headingTwo3">
          <button
            type="button"
            class="accordion-button collapsed"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwo3"
            aria-expanded="true"
            aria-controls="accordionTwo3">         
              Detailed Grades              
          </button>
        </h2>
        <div
          id="accordionTwo3"
          class="accordion-collapse collapse"
          aria-labelledby="headingTwo3"
          data-bs-parent="#accordionExample">
          <div class="accordion-body">
            <div class="row justify-content-center1">
              <div class="row mb-2">
                <div class="col-md-12">
                  <div class="text-primary">
                    <u>1. Basic Physics Numericals (0/56)</u>
                  </div>
                  <div>
                    <small class="text-muted">
                      SCORES
                    </small>
                  </div>
                </div>
                <div class="col-md-12">
                  <button class="badge btn btn-secondary text-black disabled">03/10</button>
                  <button class="badge btn btn-secondary text-black disabled">03/10</button>
                  <button class="badge btn btn-secondary text-black disabled">03/10</button>
                  <button class="badge btn btn-secondary text-black disabled">03/10</button>
                  <button class="badge btn btn-secondary text-black disabled">03/10</button>
                  <button class="badge btn btn-secondary text-black disabled">03/10</button>
                  <button class="badge btn btn-secondary text-black disabled">03/10</button>
                  <button class="badge btn btn-secondary text-black disabled">03/10</button>
                  <button class="badge btn btn-secondary text-black disabled">03/10</button>
                  <button class="badge btn btn-secondary text-black disabled">03/10</button>
                  <button class="badge btn btn-secondary text-black disabled">03/10</button>
                  <button class="badge btn btn-secondary text-black disabled">03/10</button>
                </div>
              </div>
              <div class="row mb-2">
                <div class="col-md-12">
                  <div class="text-primary">
                    <u>2. Assignment I (0/60)</u>
                  </div>
                  <div>
                    <small class="text-muted">
                      SCORES
                    </small>
                  </div>
                </div>
                <div class="col-md-12">
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                </div>
              </div>
              <div class="row mb-2">
                <div class="col-md-12">
                  <div class="text-primary">
                    <u>3. Assignment II (0/56)</u>
                  </div>
                  <div>
                    <small class="text-muted">
                      SCORES
                    </small>
                  </div>
                </div>
                <div class="col-md-12">
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                </div>
              </div>
              <div class="row mb-2">
                <div class="col-md-12">
                  <div class="text-primary">
                    <u>4. Quiz VIII (0/56)</u>
                    <button class="badge btn btn-label-warning fs-tiny">Practice</button>
                  </div>
                  <div>
                    <small class="text-muted">
                      SCORES
                    </small>
                  </div>
                </div>
                <div class="col-md-12">
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                </div>
              </div>
              <div class="row mb-2">
                <div class="col-md-12">
                  <div class="text-primary">
                    <u>5. Quiz VI (0/46)</u> 
                    <button class="badge btn btn-label-warning fs-tiny">Practice</button>
                  </div>
                  <div>
                    <small class="text-muted">
                      SCORES
                    </small>
                  </div>
                </div>
                <div class="col-md-12">
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                  <button class="badge btn btn-secondary text-black disabled">06/20</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Attendance Table -->
    <div class="accordion mt-2" id="accordionExample">
      <div class="card accordion-item">
        <h2 class="accordion-header" id="headingTwo2">
          <button
            type="button"
            class="accordion-button collapsed"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwo2"
            aria-expanded="true"
            aria-controls="accordionTwo2">
            <div class="d-flex gap-5 page-container p-1">
              <span>              
                Attendance              
              </span>
              <div class="d-flex align-items-center ms-auto gap-2">
                <small class="text-muted">12/13</small>
              </div>
            </div>
          </button>
        </h2>
        <div
          id="accordionTwo2"
          class="accordion-collapse collapse"
          aria-labelledby="headingTwo2"
          data-bs-parent="#accordionExample">
          <div class="accordion-body">
            <div class="row justify-content-center1">
              <div class="table-responsive">
                <table class="table border">
                  <thead>
                    <tr>
                      <th>Date</th>
                      {{-- <th>Time</th> --}}
                      <th>Attendance</th>
                    </tr>
                  </thead>
                  <tbody>
                    {{-- @if(isset($attendance_list) && count($attendance_list) > 0)
                      @foreach($attendance_list as $attendance) --}}
                        <tr>
                          <td>
                            12/10/2025
                          </td>
                            {{-- {{ \Carbon\Carbon::parse($attendance->date)->format('d/m/Y') }} --}}
                          {{-- </td> --}}
                          {{-- <td>
                            {{ \Carbon\Carbon::parse($attendance->routine_start_time)->format('h:i A') }}
                          </td> --}}
                          {{-- <> --}}
                            {{-- @if($attendance->attendence_type == '1')
                              <span class="badge bg-label-success">Present</span>
                            @elseif($attendance->attendence_type == '0' || $attendance->attendence_type === null)
                              <span class="badge bg-label-danger">Absent</span>
                            @else
                              <span class="badge bg-label-secondary">Not Marked</span>
                            @endif --}}
                          <td>
                            <span class="badge bg-label-success">Present</span>
                          </td>
                        </tr>
                        <tr>
                          <td>
                            13/10/2025
                          </td>
                          <td>
                            <span class="badge bg-label-danger">Absent</span>
                          </td>
                        </tr>
                      {{-- @endforeach
                    @else
                      <tr>
                        <td colspan="3" class="text-muted">No attendance records found</td>
                      </tr>
                    @endif --}}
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

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/report_student_progress_report.js?v=".time())}}'></script>
@endsection