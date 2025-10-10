@extends(theme_admin.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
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
    <div class="row">
      <div class="col-12">
        <ul class="nav nav-pills" role="tablist">
          @if(permissionCheck(['user_profile_account_tab','All Permission']))
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{$route_profile}}" 
              aria-selected="true">
              <i class="tf-icons ti ti-users ti-xs me-1"></i>
              {{ __('adminstaticword.Account') }}
            </a>
          </li>
          @endif
          @if ($is_student)
            @if(permissionCheck(['student_profile_program_details_tab','All Permission']))
            <li class="nav-item me-2" role="presentation">
              <a class="nav-link" 
                href="{{$program_details}}" 
                aria-selected="true" 
                tabindex="-1">
                <i class="tf-icons ti ti-school ti-xs me-1"></i>
                {{ __('adminstaticword.Program') }} {{ __('adminstaticword.Detail') }}
              </a>
            </li>
            @endif
          @endif
          @if($course_details)
            @if(permissionCheck(['student_profile_course_details_tab','All Permission']))
            <li class="nav-item me-2" role="presentation">
              <a class="nav-link active" 
                href="javascript:void(0);" 
                aria-selected="true" 
                tabindex="-1">
                <i class="tf-icons ti ti-book ti-xs me-1"></i>
                {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Detail') }}
              </a>
            </li>
            @endif
          @endif
          @if(permissionCheck(['user_profile_security_tab','All Permission']))
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{$route_security}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti ti-lock ti-xs me-1"></i>
              {{ __('adminstaticword.Security') }}
            </a>
          </li>
          @endif
          @if($is_student)
            @if(permissionCheck(['student_profile_basic_information_tab','All Permission']))
            <li class="nav-item" role="presentation">
              <a class="nav-link" 
                href="{{$route_basic_information}}" 
                aria-selected="true" 
                tabindex="-1">
                {{ __('adminstaticword.Basic') }} {{ __('adminstaticword.Information') }}
              </a>
            </li>
            @endif
          @endif
        </ul>
      </div>
      @if($is_student)
      <div class="col-12">
        @if(permissionCheck(['change_academic_info','All Permission']))

              <a class="btn btn-label-primary mt-3" 
               href="{{$route_change_academic_info}}"
                aria-selected="true" 
                tabindex="-1">
                <i class="tf-icons ti ti-certificate ti-xs me-1"></i>
                Change Academic Info.
              </a>
        @endif
      </div>
      @endif
    </div>
    <div class="row">
      <div class="col-12">
        <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
          {{ csrf_field() }}
          <div class="card mt-3">
            <div class="card-body">
                  <div class="accordion mt-3" id="accordionExample">
                    @php
                        $counter = 0;
                    @endphp
                    @foreach ($result as $key=>$row)
                      @php
                        $counter++;
                      @endphp
                    <div class="card accordion-item">
                      <h2 class="accordion-header" id="headingOne">
                        <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionOne_{{$key}}" aria-expanded="true" aria-controls="accordionOne">
                          {{$row[0]->program_name}}
                        </button>
                      </h2>
                      <div id="accordionOne_{{$key}}" class="accordion-collapse collapse @if ($counter == 1) show @else  @endif" data-bs-parent="#accordionExample" style="">
                        <div class="accordion-body  table-responsive">
                          <div class="col-12">
                            <div class="d-flex align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                              <h6 class="mt-2 mb-4"></h6>
                              @if(permissionCheck(['assign_student_courses','All Permission']))
                                <a href="{{route('student.assign_student_courses',[$id,$key])}}" class="btn btn-primary waves-effect waves-light" data-title="{{ __('adminstaticword.Add') }}  {{ __('adminstaticword.Courses') }}">
                                  <i class="ti ti-plus me-1"></i>{{ __('adminstaticword.Add') }}  {{ __('adminstaticword.Courses') }} 
                                </a>
                              @endif
                            </div>
                          </div>
                          <table class="table newtab">
                              <thead>
                                  <tr>
                                      <th class="text-truncate">{{ __('adminstaticword.Terms') }}</th>
                                      <th class="text-truncate">{{ __('adminstaticword.Courses') }}</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  @php $hasActiveCourses = false; @endphp
                                  @foreach($row as $key1=>$value)
                                      @if($value->course_is_active == 'y' && $value->title)
                                          @php $hasActiveCourses = true; @endphp
                                          <tr class="examsem_2">
                                              <td class="text-truncate" rowspan="">{{$value->term_name}}</td>
                                              <td class="text-truncate">{{$value->title}}</td>
                                          </tr>
                                      @endif
                                  @endforeach
                                  @if(!$hasActiveCourses)
                                      <tr>
                                          <td colspan="2" class="text-center text-muted">
                                              <em>No active courses available</em>
                                          </td>
                                      </tr>
                                  @endif
                              </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                    @endforeach
                  </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!--/ User Content -->
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script>
var page = "{{ $title }}",
    ajaxUrl = "{{ $route_list }}",
    isStudent = "{{ $is_student }}",
    requiredRole = "{{ $required_role }}";
</script>
<script src='{{asset(theme."assets/page/user.js?v=".RELEASE_VERSION)}}'></script>
@endsection