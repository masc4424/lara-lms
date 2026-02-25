@extends(view_admin.'/layouts.master')
@section('title', $title)
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
@section('body')
@section('stylesheets')
@endsection

<div class="row">
  <div class="col-md-12">

    {{-- Back Button + Institute Name --}}
    <div class="mb-3 d-flex align-items-center">
      <a href="{{ route('reports.user_count_report') }}" class="me-4 text-decoration-none text-reset">
        <i class="ti ti-arrow-left"></i>
      </a>
      @if(isset($report_count['institute']['info']) && $report_count['institute']['info'])
        <b><h4 class="mb-0">{{$report_count['institute']['info']->name}}</h4></b>
      @else
        <h4 class="mb-0">No Data Available</h4>
      @endif
    </div>

    <div class="row g-3">
      @if(isset($report_count['institute']['count']))
        @foreach($report_count['institute']['count'] as $key=>$value) 
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                <div>
                  <h4 class="mb-2">{{$value->number_role_user}}</h4>
                  <p class="mb-0 fw-medium text-body">{{$value->role_name}}</p>
                </div>
                <span class="avatar pe-none cursor-default">
                  <span class="avatar-initial bg-label-primary rounded-pill">
                    @if($value->role_name == 'Student')
                      <i class="fa-solid fa-user-graduate"></i>
                    @elseif($value->role_name == 'Teacher')
                      <i class="fa-solid fa-chalkboard-user"></i>
                    @elseif($value->role_name == 'Admin')
                      <i class="fa-solid fa-user-gear"></i>
                    @elseif($value->role_name == 'Program Manager')
                      <i class="fa-solid fa-users-rays"></i>
                    @else
                      <i class="fa-solid fa-chalkboard-user"></i>
                    @endif
                  </span>
                </span>
              </div>
            </div>
          </div>
        </div>
        @endforeach
      @else
        <div class="col-12">
          <div class="alert alert-info">
              No user data found for this institute.
          </div>
        </div>
      @endif
    </div>

    <div class="row mt-3">
      {{-- Student Engagement Chart --}}
      <div class="col-12 col-lg-8">
        <div class="card card-daterangepickr h-100" style="min-width: 600px;">
          <div class="card-header d-flex justify-content-between align-items-center">
            <div class="flex-grow-1">
              <h5 class="card-title mb-0">{{ __('adminstaticword.Student_Engagement_in_LMS') }}</h5>
            </div>
            <div class="d-sm-flex d-none align-items-center ms-3">
              <div class="w-auto" style="min-width: 250px;">
                <input type="text" id="bs-rangepicker-engagement" class="form-control daterangepickr bg-label-secondary">
              </div>
            </div>
          </div>
          <div class="card-body">
            <div id="lineChart"></div>
          </div>
        </div>
      </div>

      {{-- Course Stats Card --}}
      <div class="col-12 col-lg-4">
        <div class="card h-100 p-3">
          
          {{-- Header with arrows + course image + title --}}
          <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="javascript:void(0)" class="text-dark">
              <i class="ti ti-chevron-left fs-4"></i>
            </a>

            <div class="d-flex align-items-center flex-grow-1 justify-content-center">
              <div id="courseImageContainer" class="me-2">
                {{-- Image will be loaded via AJAX --}}
              </div>
              <h6 class="mb-0 text-center" id="courseTitle">--</h6>
            </div>

            <a href="javascript:void(0)" class="text-dark">
              <i class="ti ti-chevron-right fs-4"></i>
            </a>
          </div>

          {{-- Stats List --}}
          <ul class="list-unstyled mb-0">
            <li class="d-flex align-items-center mb-4">
              <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                <div>
                  <h6 class="mb-0">Student Count</h6>
                  <small class="text-muted">Count</small>
                </div>
                <div><small class="text-dark fw-bold" id="studentCount">--</small></div>
              </div>
            </li>

            <li class="d-flex align-items-center mb-4">
              <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                <div>
                  <h6 class="mb-0">Classes Taken</h6>
                  <small class="text-muted">Count</small>
                </div>
                <div><small class="text-dark fw-bold" id="classesTaken">--</small></div>
              </div>
            </li>

            <li class="d-flex align-items-center mb-4">
              <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                <div>
                  <h6 class="mb-0">Attendance</h6>
                  <small class="text-muted">Percentage</small>
                </div>
                <div class="d-flex align-items-center gap-1">
                  <div class="user-progress">
                    <p class="text-primary fw-medium mb-0 d-flex align-items-center gap-1" id="attendancePercentage">
                      --
                    </p>
                  </div>
                  {{-- Circular Chart --}}
                  <div class="chart-progress" 
                      data-color="primary" 
                      data-series="54" 
                      data-progress_variant="false">
                  </div>
                </div>
              </div>
            </li>

            <li class="d-flex align-items-center mb-4">
              <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                <div>
                  <h6 class="mb-0">Content Completion</h6>
                  <small class="text-muted">Percentage</small>
                </div>
                <div><small class="text-dark fw-bold" id="courseCompletion">--</small></div>
              </div>
            </li>

            <li class="d-flex align-items-center">
              <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                <div>
                  <h6 class="mb-0">Quiz Assigned</h6>
                  <small class="text-muted">Count</small>
                </div>
                <div><small class="text-dark fw-bold" id="quizAssigned">--</small></div>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <div class="row mt-3">
      {{-- Attendance card --}}
      <div class="col-12 col-lg-8">
        <div class="card attendance-bar-chart-card h-100">
          <div class="card-header d-flex justify-content-between align-items-center">
            <div class="flex-grow-1">
              <h5 class="card-title mb-0">{{ __('adminstaticword.Attendance') }}</h5>
              <p class="card-text text-muted mb-0">Last 7 classes</p>
            </div>
            {{-- <div class="d-sm-flex d-none align-items-center ms-3">
              <div class="w-auto" style="min-width: 250px;">
                <input type="text" id="bs-rangepicker-attendance" class="form-control daterangepickr bg-label-secondary">
              </div>
            </div> --}}
            <div class="d-sm-flex d-none align-items-center ms-3">
              <div>
                <a href="#" id="viewAllAttendance" class="">View All</a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <div id="attendanceBarChart"></div>
          </div>
        </div>
      </div>

      {{-- Teachers Activity card --}}
      <div class="col-12 col-lg-4">
          <div class="card h-100">
              <div class="card-header d-flex justify-content-between align-items-center">
                  <div class="flex-grow-1">
                      <h5 class="card-title mb-0">Teachers Activity</h5>
                      <p class="card-text text-muted mb-0">Today</p>
                  </div>
                  {{-- <div>
                      <a href="#" class="text-primary text-decoration-none small">View All</a>
                  </div> --}}
              </div>
              <div class="card-body p-0">
                  <div id="teacher-activity-list" style="max-height: 400px; overflow-y: auto;">
                      <!-- Initial loading state -->
                      <div id="loading-state" class="d-flex justify-content-center align-items-center" style="height: 200px;">
                          <div class="spinner-border text-primary" role="status">
                              <span class="visually-hidden">Loading...</span>
                          </div>
                      </div>
                      
                      <!-- Empty state (hidden initially) -->
                      <div id="empty-state" class="d-none d-flex flex-column align-items-center justify-content-center text-center p-5">
                          <div class="mb-3">
                              <i class="fas fa-user-friends fs-1 text-muted opacity-50"></i>
                          </div>
                          <p class="text-muted mb-0">No teacher activity found for today</p>
                      </div>
                      
                      <!-- Error state (hidden initially) -->
                      <div id="error-state" class="d-none d-flex flex-column align-items-center justify-content-center text-center p-5">
                          <div class="mb-3">
                              <i class="fas fa-exclamation-triangle fs-1 text-warning"></i>
                          </div>
                          <p class="text-muted mb-3">Error loading teacher activity</p>
                          <button class="btn btn-sm btn-outline-primary" onclick="loadTeacherActivity()">Retry</button>
                      </div>
                      
                      <!-- Teacher item template (hidden, used for cloning) -->
                      <div id="teacher-template" class="d-none">
                          <div class="teacher-item d-flex align-items-center p-3">
                              <div class="teacher-avatar d-flex align-items-center justify-content-center rounded-circle bg-light text-muted fw-bold me-3" style="width: 40px; height: 40px;">
                                  <span class="teacher-initials"></span>
                                  <img class="teacher-image rounded-circle d-none" style="width: 40px; height: 40px; object-fit: cover;" alt="">
                              </div>
                              <div class="flex-grow-1">
                                  <div class="teacher-name fw-semibold text-dark mb-0" style="font-size: 14px;"></div>
                                  <small class="teacher-classes text-muted"></small>
                              </div>
                          </div>
                      </div>
                      
                      <!-- Teachers list (hidden initially) -->
                      <div id="teachers-list" class="d-none">
                          <!-- Teachers will be populated here -->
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
<script>
  var student_engagement_by_structure = "{{route('reports.student.engagement.by.structure', $academic_struct_id)}}" ;
  var course_by_structure = "{{route('reports.course.by.structure', $academic_struct_id)}}" ;
  var attendance_bar_chart_url = "{{route('reports.course.structure.attendance', $academic_struct_id)}}";
  var teacher_activity_by_structure = "{{route('reports.teacherActivity.structure', $academic_struct_id)}}"
  var student_activity_attendance_base_url = "{{route('reports.student_activity_attandance')}}";
  // console.log('url: ', student_engagement_by_structure);
</script>
<script src='{{asset(theme."assets/page/user_structure_count.js")}}'></script>
@endsection