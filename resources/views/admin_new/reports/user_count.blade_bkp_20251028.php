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
        <span class="avatar me-2 pe-none cursor-default">
          <span class="avatar-initial bg-label-primary rounded-pill">
            <img src="{{ asset('images/countries/india.svg') }}" style="height: 55%">
          </span>
        </span>
        <div class="mt-1">
            @if(isset($report_count['country']['info']) && $report_count['country']['info'])
                <a href="{{route('reports.user_count_report',['city_id'=>'null','state_id'=>'null','country_id'=>$report_count['country']['info']->academic_struct_id])}}">
                    <b><h4>{{$report_count['country']['info']->name}}</h4></b>
                </a>
            @else
                <div>
                    <h4>No Country Data Available</h4>
                </div>
            @endif
        </div>
      </div>
      <div class="card-body">
        <div class="row g-3">
         @foreach($report_count['country']['count'] as $key=>$value) 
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


        </div>
      </div>
    </div>

   
    <div class="row">
     
      @foreach($report_count['state'] as $report_count_key => $states_data)
      <div class="col-6 mt-3">
        <div class="card card-daterangepickr">
          <div class="card-header d-flex justify-content-between">
            <div>
              <h5 class="card-title mb-0">{{$report_count_key}}</h5>
            </div>
            
          </div>
           
          <div class="card-body">
            <div class="row mb-2">

              @foreach($states_data['count'] as $state_count_key=>$state_count_val)
              <div class="col-md-6 pe-none cursor-default">
                <div class="d-flex align-items-start card-widget-1 pb-3">
                    

                      @if($state_count_val->role_name == 'Student')
                      <span class="btn btn-group-sm btn-label-primary mt-0 me-3">
                        <span>
                          <i class="fa fa-user-graduate mt-1 mb-1 fa-5 me-lg-n1 ms-lg-n1"></i>
                        </span>
                      </span>
                      @elseif($state_count_val->role_name == 'Teacher')
                      <span class="btn btn-group-sm btn-label-info mt-0 me-3">
                        <span>
                          <i class="fa fa-chalkboard-user mt-1 mb-1 fa-5 me-lg-n1 ms-lg-n2"></i>
                        </span>
                      </span>
                      @elseif($state_count_val->role_name == 'Admin')
                      <span class="btn btn-group-sm btn-label-danger mt-0 me-3">
                        <span>
                          <i class="fa fa-user-gear mt-1 mb-1 fa-5 me-lg-n2 ms-lg-n1"></i>
                        </span>
                      </span>
                      @elseif($state_count_val->role_name == 'Program Manager')
                      <span class="btn btn-group-sm btn-label-success mt-0 me-3">
                        <span>
                          <i class="fa fa-users-rays mt-1 mb-1 fa-5 me-lg-n2 ms-lg-n1"></i>
                        </span>
                      </span>
                      @else
                      <span class="btn btn-icon btn-label-danger mt-2 me-2">
                        <span>
                          <i class="fa-solid fa-user-gear mt-2 ti-xs m-2"></i>
                        </span>
                      </span>
                      @endif
                  <div>
                    <p class="mb-0 fw-medium text-body">{{ $state_count_val->role_name }}</p>
                    <h4 class="mb-2">{{ $state_count_val->number_role_user }}</h4>
                  </div>
                </div>
              </div>
              @endforeach
             
            </div>

          </div>
          <hr />

       
          <div class="d-inline m-4 mt-2 data-table-block-anchor">
            
              @foreach($states_data['city_list'] as $city_data_key => $city_data)
                <a href="{{route('reports.user_count_report',['city_id'=>$city_data->academic_struct_id])}}" 
                class="btn rounded-pill waves-effect waves-light city_button me-2 {{ 
                $city_id_param==$city_data->academic_struct_id ? 'btn-primary first-active-button' 
                : 'btn-outline-primary' 
                }}" data-city-name="{{$city_data->name}}">

                <small>{{$city_data->name}}</small>
                </a>
                @endforeach
         
          </div>

        
        </div>
      </div>
      @endforeach
  
    </div>
  
    <div class="city-table-block"></div>
     
    <div class="row">
      <div class="col-12 mt-3">
        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
          <h2 class="card-header institute-table-city-name"></h5>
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
                <th>P.M</th>
                <th>Admins</th>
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
                <td>
                    <a href="{{ route('reports.user_structure_count_report', $institute_value->academic_struct_id) }}" class="btn btn-label-primary">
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
  var columns = [0,1,2,3,4];
</script>
<script src='{{asset(theme."assets/page/report_user_account.js")}}'></script>
@endsection