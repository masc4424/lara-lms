@extends(view_admin.'/layouts.master')
@section('title', $title)
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
@section('body')
@section('stylesheets')
@endsection

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header d-flex align-items-start card-widget-1 pb-3 pb-sm-0">
        <span class="avatar me-2">
          <span class="avatar-initial bg-label-primary rounded-pill">
            <img src="{{ asset('images/countries/india.svg') }}" style="height: 50%">
          </span>
        </span>
        <div class="mt-1">
          <a href="{{route('reports.user_count_report',['city_id'=>'null','state_id'=>'null','country_id'=>$report_count->country_id])}}"><b><h4>{{$report_count->country_name}}</h4></b></a>
        </div>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
            <div class="card">
              <div class="card-body">
                {{-- <a href="{{route('student.index')}}" class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0"> --}}
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <h4 class="mb-2">{{$report_count->total_students}}</h4>
                    <p class="mb-0 fw-medium text-body">{{ __('adminstaticword.Students') }}</p>
                  </div>
                  <span class="avatar">
                    <span class="avatar-initial bg-label-primary rounded-pill">
                      <i class="fa-solid fa-user-graduate"></i>
                    </span>
                  </span>
                </div>
                {{-- </a> --}}
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
            <div class="card">
              <div class="card-body">
                {{-- <a href="{{route('adminteacher.index')}}" class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0"> --}}
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <h4 class="mb-2">{{$report_count->total_teachers}}</h4>
                    <p class="mb-0 fw-medium text-body">{{ __('adminstaticword.Teachers') }}</p>
                  </div>
                  <span class="avatar">
                    <span class="avatar-initial bg-label-primary rounded-pill">
                      <i class="fa-solid fa-chalkboard-user"></i>
                    </span>
                  </span>
                </div>
                {{-- </a> --}}
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
            <div class="card">
              <div class="card-body">
                {{-- <a href="{{route('user.index')}}" class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0"> --}}
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <h4 class="mb-2">{{$report_count->total_pm}}</h4>
                    <p class="mb-0 fw-medium text-body">P.M</p>
                  </div>
                  <span class="avatar">
                    <span class="avatar-initial bg-label-primary rounded-pill">
                      <i class="fa-solid fa-users-rays"></i>
                    </span>
                  </span>
                </div>
                {{-- </a> --}}
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
            <div class="card">
              <div class="card-body">
                {{-- <a href="{{route('universityprogram.index')}}" class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0"> --}}
                  <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                    <div>
                      <h4 class="mb-2">{{$report_count->total_admins}}</h4>
                      <p class="mb-0 fw-medium text-body">Admin</p>
                    </div>
                    <span class="avatar">
                      <span class="avatar-initial bg-label-primary rounded-pill">
                        <i class="fa-solid fa-user-gear"></i>
                      </span>
                    </span>
                  </div>
                {{-- </a> --}}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      @if($report_count->states)
      @foreach($report_count->states as $report_count_key => $states_data)
      <div class="col-6 mt-3">
        <div class="card card-daterangepickr">
          <div class="card-header d-flex justify-content-between">
            <div>
              <a href="{{route('reports.user_count_report',['city_id'=>'null','state_id'=>$states_data['state_id'],'country_id'=>$report_count->country_id])}}"><h5 class="card-title mb-0">{{$states_data['state_name']}}</h5></a>
            </div>
            <div class="d-sm-flex d-none align-items-center">
              <div class="col-md-12 col-12 mb-4">
                

                <form method="post" action="{{route('reports.stateReportExport')}}" enctype="multipart/form-data">
                    @csrf
                    <input type="text" name="state_id" value="{{$states_data['state_id']}}" hidden="hidden">
                    <button type="submit" name="Report" class="btn no-bg"><i class="ti ti-download"></i>Report</button>


                </form>

              </div>
            </div>
          </div>
          <div class="card-body">
            <div class="row mb-2">
              <div class="col-md-6">
                <div class="d-flex align-items-start card-widget-1 pb-3 pb-sm-0">
                  <span class="btn btn-icon btn-label-primary mt-2 me-2">
                    <span>
                      <i class="fa-solid fa-user-graduate mt-2 ti-xs"></i>
                    </span>
                  </span>
                  <div>
                    <p class="mb-0 fw-medium text-body">{{ __('adminstaticword.Students') }}</p>
                    <h4 class="mb-2">{{$states_data['students']}}</h4>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="d-flex align-items-start card-widget-1 pb-3 pb-sm-0">
                  <span class="btn btn-icon btn-label-danger mt-2 me-2">
                    <span>
                      <i class="fa-solid fa-user-gear mt-2 ti-xs m-2"></i>
                    </span>
                  </span>
                  <div>
                    <p class="mb-0 fw-medium text-body">Admins</p>
                    <h4 class="mb-2">{{$states_data['admins']}}</h4>
                  </div> 
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="d-flex align-items-start card-widget-1 pb-3 pb-sm-0">
                  <span class="btn btn-icon btn-label-info mt-2 me-2">
                    <span>
                      <i class="fa-solid fa-chalkboard-user mt-2 ti-xs"></i>
                    </span>
                  </span>
                  <div>
                    <p class="mb-0 fw-medium text-body">Teachers</p>
                    <h4 class="mb-2">{{$states_data['teachers']}}</h4>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="d-flex align-items-start card-widget-1 pb-3 pb-sm-0">
                  <span class="btn btn-icon btn-label-success mt-2 me-2">
                    <span>
                      <i class="fa-solid fa-users-rays mt-2 ti-xs"></i>
                    </span>
                  </span>
                  <div>
                    <p class="mb-0 fw-medium text-body">P.M</p>
                    <h4 class="mb-2">{{$states_data['pm']}}</h4>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <hr />
          <div class="d-inline m-4 mt-2 data-table-block-anchor">
            @if($states_data['city'])
            @foreach($states_data['city'] as $states_data_key => $city_data)
            <a href="{{route('reports.user_count_report',['city_id'=>$city_data['city_id'],'state_id'=>$states_data['state_id'],'country_id'=>$report_count->country_id])}}" 
              class="btn rounded-pill {{ 
    ($city_id_param && $city_id_param == $city_data['city_id']) || 
    (!$city_id_param && $states_data_key == 0 && $report_count_key == 0) || 
    ($city_id_param == 'null' && $state_id_param == 'null' && $states_data_key == 0 && $report_count_key == 0)
        ? 'btn-primary first-active-button' 
        : 'btn-outline-primary' 
}}  waves-effect waves-light city_button me-2">

                <small>{{$city_data['city_name']}}</small>
            </a>
            @endforeach
            @endif
          </div>
        </div>
      </div>
      @endforeach
      @endif
    </div>

    <div class="city-table-block"></div>
    <div class="row">
      <div class="col-12 mt-3">
        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
          <h2 class="card-header">Bangalore (17)</h5>
        </div>
      </div>
    </div>
    <div class="card mb-2">
      <div class="card-datatable table-responsive">
          <table class="datatables-basic table">
            <thead>
              <tr>
                <th>Institute</th>
                <th>Students</th>
                <th>Teachers</th>
                <th>PM</th>
                <th>Admins</th>
              </tr>
            </thead>
            <tbody>
              @if($institute_by_city)
              @foreach($institute_by_city as $institute_value)
              <tr>
                <td>{{$institute_value['institute_name']}}</td>
                <td>{{$institute_value['student_count']}}</td>
                <td>{{$institute_value['teacher_count']}}</td>
                <td>{{$institute_value['pm_count']}}</td>
                <td>{{$institute_value['admin_count']}}</td>
              </tr>
              @endforeach
              @endif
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
    ajaxUrl = "{{route('reports.cityDetailsView')}}";
</script>
<script>
  var title = 'Institute Report';
  var columns = [0,1,2,3,4];
</script>
<script src='{{asset(theme."assets/page/report_user_account.js")}}'></script>
@endsection