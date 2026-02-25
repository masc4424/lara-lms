@extends(view_admin.'/layouts.master')
@section('body')
@section('stylesheets')
@endsection


<div class="row">
  <div class="col-md-12">
    <!-- Term Dropdown Section -->
    {{-- <div class="row align-items-center mb-3">
      <div class="col-md-4 ms-auto">
        <label for="term_id" class="form-label">{{ __('adminstaticword.Session') }}</label>
        <select id="term_id" name="term_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Session') }}" required>
          <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Session') }}</option>
          @foreach($terms as $key => $value)
          <option value="{{ $value->term_id }}">{{ $value->term_name }}</option>
          @endforeach
        </select>
      </div>
    </div> --}}
    <div class="card">
      <div class="card-body">
        @if(isset($report_count['country']['info']) && $report_count['country']['info'])
          <h6 class="mb-2">Overview ({{$report_count['country']['info']->name}})</h6>
        @else
          <h4>No Country Data Available</h4>
        @endif
        <div class="row g-4">
          @foreach($report_count['country']['count'] as $key=>$value)
          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 @if(!$loop->last) border-end @endif">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <h4 class="mb-1">{{$value->number_role_user}}</h4>
                <small class="text-muted">{{$value->role_name}}</small>
              </div>
              <div class="ms-3">
                <div class="avatar">
                  <span class="avatar-initial rounded-pill bg-label-primary">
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
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>

    <div class="row g-3 mt-3">
      <!-- Card 1: Attendance -->
      <div class="col-lg-4 col-md-4 col-sm-12">
        <div class="card h-100">
          <div class="card-body py-2 px-3 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start">
              <div class="d-flex flex-column flex-grow-1">
                <h6 class="mb-1">Attendance</h6>
                <small class="text-muted">Last Week Report</small>
                <h3 class="mb-0 mt-2">{{$last_week_attendance->num_prasent_student}}<span class="text-muted fs-6">/{{$last_week_attendance->num_student}}</span></h3>
              </div>
              <div id="attendanceChart"></div>
            </div>
            <small class="mt-auto {{ (int)$last_week_attendance->percentage_of_present - (int)$last_2week_attendance->percentage_of_present >= 0 ? 'text-success' : 'text-danger' }}">
              <i class="ti {{ (int)$last_week_attendance->percentage_of_present - (int)$last_2week_attendance->percentage_of_present >= 0 ? 'ti-chevron-up' : 'ti-chevron-down' }}"></i> 
              {{ abs((int)$last_week_attendance->percentage_of_present - (int)$last_2week_attendance->percentage_of_present) }}%
            </small>
          </div>
        </div>
      </div>

      <!-- Card 2: Course Completion -->
       <div class="col-lg-4 col-md-4 col-sm-12">
          <div class="card h-100">
              <div class="card-body py-2 px-3 d-flex flex-column">
                  <div class="d-flex justify-content-between align-items-center w-100">
                      <h6 class="mb-1">Course Completion</h6>
                    @if(permissionCheck(['reports.course_completion','All Permission']))
                      <a href="{{route('reports.course_completion')}}" 
                        class="text-primary fw-semibold" 
                        style="white-space: nowrap;">
                          View All <i class="fa-solid fa-angle-right"></i>
                      </a>
                    @endif
                  </div>
                  <small class="text-muted">
                      {{ !empty($lest_term_details) ? $lest_term_details->term_name : '' }}
                  </small>
                  <div class="d-flex justify-content-end mt-1">
                      <div id="courseCompletionChart"></div>
                  </div>
                  <small class="text-success mt-auto">
                      <i class="fa-solid fa-angle-up"></i>
                      {{ number_format($last_week_course_completion[0]->total_conducted_percentage ?? 0, 0) }}%
                  </small>
              </div>
          </div>
      </div>

      <!-- Card 3: Certificate Issued -->
      <div class="col-lg-4 col-md-4 col-sm-12">
        <div class="card h-100">
          <div class="card-body py-2 px-3 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start">
              <div class="d-flex flex-column flex-grow-1">
                <h6 class="mb-1">Certificate Issued</h6>
                <small class="text-muted">Total Count</small>
                <h3 class="mb-0 mt-2">{{$certificate_issued}}</h3>
              </div>
              <div id="certificateIssuedChart"></div>
            </div>
            <small class="text-success mt-auto">+{{$last_week_certificate_issued}}</small>
          </div>
        </div>
      </div>
    </div>
   
    <div class="mb-2">
      @foreach($report_count['state'] as $report_count_key => $states_data)
      <div class="mt-3">
        <div class="row g-1">
          <!-- Left Card: User Counts -->
          <div class="col-md-6">
            <div class="card h-100">
              <!-- Left Section Header -->
              <div class="card-header">
                <h5 class="card-title mb-0">{{$report_count_key}}</h5>
              </div>
              
              <!-- Left Section Content -->
              <div class="card-body">
                <div class="row">
                  <!-- First Row: Admin, Program Manager, Teacher -->
                  @foreach($states_data['count'] as $state_count_key=>$state_count_val)
                    @if($state_count_val->role_name == 'Admin')
                    <div class="col-md-4 pe-none cursor-default">
                      <div class="d-flex align-items-start card-widget-1 pb-3">
                        <span class="btn btn-group-sm btn-label-danger mt-0 me-3">
                          <span>
                            <i class="fa fa-user-gear mt-1 mb-1 fa-5 me-lg-n2 ms-lg-n1"></i>
                          </span>
                        </span>
                        <div>
                          <p class="mb-0 fw-medium text-body">{{ $state_count_val->role_name }}</p>
                          <h4 class="mb-2">{{ $state_count_val->number_role_user }}</h4>
                        </div>
                      </div>
                    </div>
                    @endif
                  @endforeach
                  
                  @foreach($states_data['count'] as $state_count_key=>$state_count_val)
                    @if($state_count_val->role_name == 'Program Manager')
                    <div class="col-md-4 pe-none cursor-default">
                      <div class="d-flex align-items-start card-widget-1 pb-3">
                        <span class="btn btn-group-sm btn-label-success mt-0 me-3">
                          <span>
                            <i class="fa fa-users-rays mt-1 mb-1 fa-5 me-lg-n2 ms-lg-n1"></i>
                          </span>
                        </span>
                        <div>
                          <p class="mb-0 fw-medium text-body">{{ $state_count_val->role_name }}</p>
                          <h4 class="mb-2">{{ $state_count_val->number_role_user }}</h4>
                        </div>
                      </div>
                    </div>
                    @endif
                  @endforeach
                  
                  @foreach($states_data['count'] as $state_count_key=>$state_count_val)
                    @if($state_count_val->role_name == 'Teacher')
                    <div class="col-md-4 pe-none cursor-default">
                      <div class="d-flex align-items-start card-widget-1 pb-3">
                        <span class="btn btn-group-sm btn-label-info mt-0 me-3">
                          <span>
                            <i class="fa fa-chalkboard-user mt-1 mb-1 fa-5 me-lg-n1 ms-lg-n2"></i>
                          </span>
                        </span>
                        <div>
                          <p class="mb-0 fw-medium text-body">{{ $state_count_val->role_name }}</p>
                          <h4 class="mb-2">{{ $state_count_val->number_role_user }}</h4>
                        </div>
                      </div>
                    </div>
                    @endif
                  @endforeach
                  
                  <!-- Second Row: Student, Certificates -->
                  @foreach($states_data['count'] as $state_count_key=>$state_count_val)
                    @if($state_count_val->role_name == 'Student')
                    <div class="col-md-4 pe-none cursor-default">
                      <div class="d-flex align-items-start card-widget-1 pb-3">
                        <span class="btn btn-group-sm btn-label-primary mt-0 me-3">
                          <span>
                            <i class="fa fa-user-graduate mt-1 mb-1 fa-5 me-lg-n1 ms-lg-n1"></i>
                          </span>
                        </span>
                        <div>
                          <p class="mb-0 fw-medium text-body">{{ $state_count_val->role_name }}</p>
                          <h4 class="mb-2">{{ $state_count_val->number_role_user }}</h4>
                        </div>
                      </div>
                    </div>
                    @endif
                  @endforeach
                  
                  <!-- Static Certificates Card -->
                  @if(isset($states_data['count'][0]->certificate_issue_count))
                  <div class="col-md-4 pe-none cursor-default">
                    <div class="d-flex align-items-start card-widget-1 pb-3">
                      <span class="btn btn-group-sm btn-label-warning mt-0 me-3">
                        <span class="d-flex align-items-center justify-content-center">
                          <i class="ti ti-file-certificate mt-1 mb-1 fa-5 me-lg-n1 ms-lg-n1"></i>
                        </span>
                      </span>
                      <div>
                        <p class="mb-0 fw-medium text-body">Certificates</p>
                        <h4 class="mb-2">{{ $states_data['count'][0]->certificate_issue_count }}</h4>
                      </div>
                    </div>
                  </div>
                  @endif
                </div>
              </div>
            </div>
          </div>

          <!-- Right Card: Additional Metrics -->

          <div class="col-md-6">
            <div class="card h-100" style="background-color: #f8f9fa;">
              @if($states_data['corse_performance'])

              <!-- Navigation Header -->
              <div class="card-header" style="background-color: #f8f9fa;">
                <div class="d-flex justify-content-between align-items-center">
                  <!-- Left Arrow -->
                  <!-- <a href="javascript:void(0);" class="text-body">
                    <i class="fa-solid fa-chevron-left"></i>
                  </a> -->
                  
                  <!-- Center: Circle Avatar and Name -->
                  <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-2">
                      <span class="avatar-initial rounded-circle bg-label-secondary">
                        <i class="fa-solid fa-building"></i>
                      </span>
                    </div>
                    <h6 class="mb-0 text-dark">
                      {{$states_data['corse_performance']->title}}@if(!empty($states_data['corse_performance']->course_code))({{$states_data['corse_performance']->course_code}})@endif
                    </h6>
                  </div>
                  
                  <!-- Right Arrow -->
                  <!-- <a href="javascript:void(0);" class="text-body">
                    <i class="fa-solid fa-chevron-right"></i>
                  </a> -->
                </div>
              </div>

              <!-- Metrics Content -->
              <div class="card-body">
                <!-- Course Completion -->
                <div class="mb-4">
                  <div class="row align-items-center mb-2">
                    <div class="col-5">
                      <h6 class="m-0">Course Completion</h6>
                      <p class="mb-0 text-muted small">Percentage</p>
                    </div>
                    <div class="col-7">
                      <div class="d-flex align-items-center">
                        <div class="progress flex-grow-1 me-3" style="height: 6px;">
                          <div class="progress-bar bg-danger" role="progressbar" style="width: {{round($states_data['corse_performance']->total_conducted_percentage)}}%" aria-valuenow="{{round($states_data['corse_performance']->total_conducted_percentage)}}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <h5 class="mb-0">{{round($states_data['corse_performance']->total_conducted_percentage)}}%</h5>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Attendance -->
                <div class="mb-4">
                  <div class="row align-items-center mb-2">
                    <div class="col-5">
                      <h6 class="m-0">Attendance</h6>
                      <p class="mb-0 text-muted small">Percentage</p>
                    </div>
                    <div class="col-7">
                      <div class="d-flex align-items-center">
                        <div class="progress flex-grow-1 me-3" style="height: 6px;">
                          <div class="progress-bar bg-primary" role="progressbar" style="width: {{round($states_data['corse_performance']->number_present_persentage)}}%" aria-valuenow="{{round($states_data['corse_performance']->number_present_persentage)}}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <h5 class="mb-0">{{round($states_data['corse_performance']->number_present_persentage)}}%</h5>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Certificate Issued -->
                {{-- 
                <div>
                  <div class="row align-items-center mb-2">
                    <div class="col-5">
                      <h6 class="m-0">Certificate Issued</h6>
                      <p class="mb-0 text-muted small">Count</p>
                    </div>
                    <div class="col-7">
                      <h5 class="mb-0">{{round($states_data['corse_performance']->issue_certificate)}}</h5>
                    </div>
                  </div>
                </div>
                --}}
              </div>
              @endif
            </div>
          </div>




        </div>
      </div>
      @endforeach
    </div>








    
    <!-- City Filter Buttons and Institute Table in Same Card -->
    <div class="card mb-2">
      <!-- City Filter Buttons -->
      <div class="card-body py-2 mt-2">
        <div class="d-flex flex-wrap align-items-center gap-2">
          @foreach($report_count['state'] as $report_count_key => $states_data)
            @foreach($states_data['city_list'] as $city_data_key => $city_data)
              <a href="{{route('admin.index', [
                  'city_id' => $city_data->academic_struct_id
                ]) . '?' . http_build_query(['term_id' => $term_id ?? request()->get('term_id')])
              }}" 
              class="btn btn-sm rounded-pill waves-effect waves-light city_button {{ 
                $city_id_param == $city_data->academic_struct_id ? 'btn-primary first-active-button' 
                : 'btn-outline-primary' 
              }}" data-city-name="{{$city_data->name}}">
                <small>{{$city_data->name}}</small>
              </a>
            @endforeach
          @endforeach
        </div>
      </div>

      <!-- Institute Table -->
      <div class="card-datatable table-responsive">
        <table class="datatables-basic table">
          <thead>
            <tr>
              <th>Institute</th>
              <th>Students</th>
              <th>Teachers</th>
              <th>P.M</th>
              <th>Admins</th>
              <th>Certificate</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($report_count['center_details'] as $institute_value)
            <tr>
              <td>{{$institute_value->center_name}}</td>
              <td>{{$institute_value->Student}}</td>
              <td>{{$institute_value->Teacher}}</td>
              <td>{{$institute_value->pm}}</td>
              <td>{{$institute_value->Admin}}</td>
              <td>{{$institute_value->institute_certificate_issued}}</td>
              <td>
                <a href="{{ route('reports.user_structure_count_report', ['academic_struct_id' => $institute_value->academic_struct_id, 'term_id' => $term_id ?? null]) }}" class="btn btn-label-primary">
                  <i class="ti ti-arrow-right"></i>
                </a>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>


@endsection

@section('scripts')
<script>
var page = "{{$title}}",
    ajaxUrl = "{{route('reports.cityDetailsView')}}",
    center_details_count  = "{{count($report_count['center_details'])}}";
</script>
<script>
  var title = 'Institute Report';
  var chartData = JSON.parse('{!!$chartData!!}');
  var columns = [0,1,2,3,4];
</script>
<script src='{{asset(theme."assets/page/pi_square_dashboard.js")}}'></script>
@endsection