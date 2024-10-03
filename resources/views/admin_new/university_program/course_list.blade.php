@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Account Management</a>
</li>
{{-- <li class="breadcrumb-item">
  <a href={{route('department.index')}}>Department</a>
</li> --}}
<li class="breadcrumb-item">
  <a href="{{route('universityprogram.index')}}">{{__('adminstaticword.university_program')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('universityprogram.index')}}">{{$university_program_name}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Courses'))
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
      @if(!empty($course_list))
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">

         <a href="{{route('universityprogram.AssignNewCourse', $program_id)}}" class="btn btn-primary waves-effect waves-light" 
           
          data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.course') }} {{ __('adminstaticword.Assign') }}"> 
            <i class="ti ti-plus me-1"></i>  {{ __("adminstaticword.Assign") }} {{ __("adminstaticword.New") }} {{ __('adminstaticword.course') }}
          </a>
              
      </div>
      @endif
    </div>
  </div>
</div>


  <div class="col-md">
    <!-- <small class="text-light fw-medium">Accordion With Border</small> -->

    @if(!empty($course_list))

     @php $j = 1; @endphp
    <div class="accordion mt-3 accordion-bordered" id="accordionStyle1">      
      <div class="accordion-item active">
       {{-- <h2 class="accordion-header">

          <button type="button" class="accordion-button " data-bs-toggle="collapse" data-bs-target="#accordionStyle1-1" aria-expanded="false">
            {{ __("adminstaticword.Assigned") }}  {{ __('adminstaticword.course') }} {{ __('adminstaticword.list') }}<!-- collapsed -->
      </button>
        </h2> !--}}



        <div class="card pb-4" >
      {{--  <div id="accordionStyle1-1" class="accordion-collapse collapse show" data-bs-parent="#accordionStyle1" style=""> !--}}
          <div class="card-body pb-0">
            <div class="col-12">
              <h6>{{ __("adminstaticword.Assigned") }}  {{ __('adminstaticword.course') }} {{ __('adminstaticword.list') }}
              </h6>
              <hr class="mt-0">
          </div>



            <input type="hidden" name="university_program_id" id="university_program_id" value="{{$program_id}}">

            

              <table class="table table-bordered mb-2" border="0" cellpadding="0" cellspacing="0">
                <tbody>
                  <tr>
                    <td width="10%" class="text-center"><b>SI No</b></td>
                    <td width="15%" class="text-center"><b>Course Name</b></td>
                    <td width="15%" class="text-center"><b>Semester</b></td>
                    {{--<td width="30%" class="text-center"><b>Alternative Course</b></td> --}}
                   
                    <td width="10%" class="text-center"><b>Action</b></td>
                  </tr>

                  @foreach($course_list as $course)

                  <tr>
                    <td>{{$j}}</td>
                    <td>{{$course->course_name}}</td>
                    <td>{{$course->p_name}}</td>
                    {{--<td>
                      

                      <select id="alt_course_{{$course->mst_courses_id}}" name="alt_course[{{$course->mst_courses_id}}]" class="form-select select2 m-1 alternatie_course" data-allow-clear="true" data-placeholder="Select a level" data-university_program_course_id="{{$course->university_program_course_id}}" data-ajax="{{route('universityprogram.addAltCourse', $program_id)}}">
                        <option value="">Select Alternate Course</option>
                        @foreach($course_list as $value)

                        @if($course->mst_courses_id != $value->mst_courses_id)
                        <option value="{{$value->mst_courses_id}}" {{$course->alternative_course_id == $value->mst_courses_id ? 'selected':''}}>{{$value->course_name}}</option>
                        @endif

                        
                       @endforeach
                        
                        
                      </select>



                    </td>--}}
                    <td class="text-center">
                       <form class="form-delete-assign-course" id="form_delete_{{$course->university_program_course_id}}" data-title="{{$course->course_name}}" action="{{route('universityprogram.AssignCourseDelete', $course->university_program_course_id)}}" method="post">
                            {!! csrf_field() !!}
                          <small>
                            <button type="submit" class="btn btn-label-danger m-1 delete-button"><i class="ti ti-trash me-1"></i></button>
                          </small>
                        </form>
                    </td>
                  </tr>
                  
                
              
              <?php $j++ ?>
            @endforeach

            </tbody>
          </table>
              

          </div>
        </div>
      </div>
    </div>
    @else
    <div class="card text-center mb-3">
      <div class="card-body">
        <div class="d-flex flex-column align-items-center justify-content-center vh-50">
          <img src="{{ asset('images/default/no_course.png') }}" alt="No Courses Assigned" class="img-fluid w-20 mb-4">
      </div>
        <h5 class="card-title">No courses assigned in {{$university_program_name}}.</h5>
        <p class="card-text">Click on the button below to assign courses.</p>
        <a href="{{route('universityprogram.AssignNewCourse', $program_id)}}" class="btn btn-primary waves-effect waves-light" 
           
          data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.course') }} {{ __('adminstaticword.Assign') }}"> 
            <i class="ti ti-plus me-1"></i> {{ __('adminstaticword.assigned') }} {{ __('adminstaticword.New') }} {{ __('adminstaticword.course') }} 
          </a>
      </div>
    </div>

    @endif

  </div>



@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/department_program.js?v=".time())}}'></script>
@endsection