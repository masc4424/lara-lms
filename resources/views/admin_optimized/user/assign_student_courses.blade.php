@extends(theme_admin.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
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
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{$route_profile}}" 
              aria-selected="true">
              <i class="tf-icons ti ti-users ti-xs me-1"></i>
              {{ __('adminstaticword.Account') }}
            </a>
          </li>
          @if ($is_student)
          <li class="nav-item me-2" role="presentation">
            <a class="nav-link" 
              href="{{$program_details}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti ti-circle ti-xs me-1"></i>
              {{ __('adminstaticword.Program') }} {{ __('adminstaticword.Detail') }}
            </a>
          </li>
          @endif
          @if($course_details)
          <li class="nav-item me-2" role="presentation">
            <a class="nav-link active" 
              href="{{route('student.course_details',$id)}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti ti-book ti-xs me-1"></i>
              {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Detail') }}
            </a>
          </li>
          @endif
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{$route_security}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti ti-lock ti-xs me-1"></i>
              {{ __('adminstaticword.Security') }}
            </a>
          </li>
          @if($is_student)
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{$route_basic_information}}" 
              aria-selected="true" 
              tabindex="-1">
              {{ __('adminstaticword.Basic') }} {{ __('adminstaticword.Information') }}
            </a>
          </li>          
          @endif
        </ul>
      </div>
      @if($is_student)
      <div class="col-12">
              <a class="btn btn-label-primary mt-3" 
                href="{{$route_change_academic_info}}"
                aria-selected="true" 
                tabindex="-1">
                <i class="tf-icons ti ti-certificate ti-xs me-1"></i>
                Change Academic Info.
              </a>
      </div>
      @endif
    </div>
    <div class="row">
      <div class="col-12">
          <div class="card mt-3">
            <div class="card-body">
              <div class="col-12">
                <div class="d-flex align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                  <h6 class="mt-2 mb-4"> {{ __('adminstaticword.Assign') }} {{ __('adminstaticword.New') }} {{ __('adminstaticword.Course') }}</h6>
                  <a href="{{route('student.course_details',$id)}}" class="btn btn-primary waves-effect waves-light">
                    {{ __('adminstaticword.Back') }}
                  </a>
                </div>
                <hr class="mt-2" />
              </div>
              <div class="row">
                <div class="col-12 mb-4">
                    @if(isset($course_list) && count($course_list) > 0)
                    <div class="demo-inline-spacing mt-3">
                      <form method="post" id="validation-form" name="Frm" action="{{$for_action_url}}" onsubmit="validateDropdownsBeforeSubmit(event)">
                        {{ csrf_field() }}
                        <div class="list-group" id="courseCheck">
                          @foreach($course_list as $course)
                          <input type="hidden" name="term_id" id="term_id" value="{{$course->term_id}}">
                          <div class="list-group-item list-group-item-action d-flex align-items-center cursor-pointer">
                            <div class="w-100">
                              <div class="d-flex justify-content-between">
                                <div class="form-check form-check-primary mt-1">
                                  <input class="form-check-input checkbox"  type="checkbox" value="{{$course->course_id}}" name="course_id[]" id="customCheckPrimary{{$course->course_id}}" data-coursetitle="{{$course->course_name}}">
                                  <label class="form-check-label" for="customCheckPrimary{{$course->course_id}}"> {{$course->course_name}} </label> - 
                                </div>
                                <div class="add-btn w-25">
                                    <div class="form-group mb-3">
                                      


                                      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Section') }}</label>
                                      <div class="form-group">
                                        <select id="section_id[{{$course->course_id}}][]" name="section_id[{{$course->course_id}}][]" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Section') }}" >
                                          <option value="">Select {{ __('adminstaticword.Section') }}</option>


                                          @if(isset($section_set[$course->course_id]))
                                            @foreach($section_set[$course->course_id] as $id => $name)
                                              <option value="{{$id}}">{{$name}}</option>
                                            @endforeach
                                          @endif

                                        </select>
                                      </div>
                                    </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          @endforeach
                        </div>
                        <button type="submit" id="submitbutton" class="btn btn-primary mt-2">Assign</button>
                      </form>
                    </div>
                    @else
                    <p class="card-text text-center">No new course found</p>
                    @endif
                </div>
              </div>
            </div>
          </div>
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
<script src='{{asset(theme."assets/page/assign_course_to_student.js?v=".RELEASE_VERSION)}}'></script>
@endsection