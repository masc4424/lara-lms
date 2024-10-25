@extends(view_admin.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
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
              href="javascript:void(0);" 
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
        </ul>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
          {{ csrf_field() }}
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


                    @if(!empty($course_list))
                    <div class="demo-inline-spacing mt-3">
                    {{--  <div class="form-check form-check-primary mt-1">
                        <input class="form-check-input all_check"  type="checkbox" id="all_check">
                        <label class="form-check-label" for="all_check"> Check All </label>
                      </div> !--}}
                      <form method="post" id="validation-form" name="Frm" action="" onsubmit="validateDropdownsBeforeSubmit(event)">
                        {{ csrf_field() }}
                        <input type="hidden" name="university_program_id" id="university_program_id" value="{{$university_program_id}}">
                        <div class="list-group" id="courseCheck">
                          @foreach($course_list as $course)
                          <div class="list-group-item list-group-item-action d-flex align-items-center cursor-pointer">
                            <div class="w-100">
                              <div class="d-flex justify-content-between">
                                <div class="form-check form-check-primary mt-1">
                                  <input class="form-check-input checkbox"  type="checkbox" value="{{$course->mst_courses_id}}" name="mst_courses_id[]" id="customCheckPrimary{{$course->mst_courses_id}}" data-coursetitle="{{$course->course_name}}">
                                  <label class="form-check-label" for="customCheckPrimary{{$course->mst_courses_id}}"> {{$course->course_name}} </label> - 
                                  
                                  

                                </div>
                                <div class="add-btn w-25">
                                  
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
        </form>
      </div>
    </div>
  </div>
  <!--/ User Content -->
</div>
@endsection

@section('scripts')
<script>
var page = "{{ $title }}",
    ajaxUrl = "{{ $route_list }}",
    isStudent = "{{ $is_student }}",
    requiredRole = "{{ $required_role }}";
</script>

<script src='{{asset(theme."assets/page/user.js?v=".time())}}'></script>

@endsection