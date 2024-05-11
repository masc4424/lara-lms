@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.Courses'))

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('universityprogram.index')}}">{{__('adminstaticword.university_program')}}</a> 
</li>

@endsection
@section('body')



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
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Courses')}}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">

         <a href="{{route('universityprogram.AssignNewCourse', $program_id)}}" class="btn btn-primary waves-effect waves-light" 
           
          data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.course') }} {{ __('adminstaticword.Assign') }}"> 
            <i class="ti ti-plus me-1"></i>  {{ __("adminstaticword.Assign") }} {{ __("adminstaticword.New") }} {{ __('adminstaticword.course') }}
          </a>
              
      </div>
    </div>
  </div>
</div>


  <div class="col-md">
    <!-- <small class="text-light fw-medium">Accordion With Border</small> -->

    @if(!empty($course_list))

     @php $j = 1; @endphp
    <div class="accordion mt-3 accordion-bordered" id="accordionStyle1">      
      <div class="accordion-item card active">
        <h2 class="accordion-header">
          <button type="button" class="accordion-button " data-bs-toggle="collapse" data-bs-target="#accordionStyle1-1" aria-expanded="false">
            {{ __("adminstaticword.Assigned") }}  {{ __('adminstaticword.course') }} {{ __('adminstaticword.list') }}<!-- collapsed -->
          </button>
        </h2>

        <div id="accordionStyle1-1" class="accordion-collapse collapse show" data-bs-parent="#accordionStyle1" style="">
          <div class="accordion-body">

            <input type="hidden" name="university_program_id" id="university_program_id" value="{{$program_id}}">

            
            @foreach($course_list as $course)
              <div class="demo-inline-spacing mt-3">
                <div class="list-group">
                  <a href="javascript:void(0);" class="list-group-item list-group-item-action d-flex justify-content-between">
                    <div class="li-wrapper d-flex justify-content-start align-items-center">
                      <div class="avatar avatar-sm me-3">
                        <span class="avatar-initial rounded-circle bg-label-success">{{$j}}</span>
                      </div>
                      <div class="list-content">
                        <h6 class="mb-1">{{$course->course_name}}</h6>
                        <!-- <small class="text-muted">Donec id elit non mi porta.</small> -->
                      </div>
                      
                    </div>

                    <div class="list-content d-flex">
                      <select id="alt_course_{{$course->mst_courses_id}}" name="alt_course[{{$course->mst_courses_id}}]" class="form-select select2 m-1 alternatie_course" data-allow-clear="true" data-placeholder="Select a level" data-university_program_course_id="{{$course->university_program_course_id}}" data-ajax="{{route('universityprogram.addAltCourse', $program_id)}}">
                        <option value="">Select Alternate Course</option>
                        @foreach($course_list as $value)

                        @if($course->mst_courses_id != $value->mst_courses_id)
                        <option value="{{$value->mst_courses_id}}" {{$course->alternative_course_id == $value->mst_courses_id ? 'selected':''}}>{{$value->course_name}}</option>
                        @endif

                        @endforeach
                    
                        
                        
                      </select>


                      <small><button class="btn btn-danger m-1"><i class="ti ti-trash me-1"></i></button></small>

                  </div>
                  </a>
                  
                </div>
              </div>
              <?php $j++ ?>
            @endforeach
              

          </div>
        </div>
      </div>
    </div>
    @else
    <div class="accordion mt-3 accordion-bordered">      
      Curses are not added yet!
    </div>

    @endif

  </div>



@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/department_program.js?v=".time())}}'></script>
@endsection