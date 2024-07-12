@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.Courses'))

@section('breadcrumbs')

<li class="breadcrumb-item">
  <a href="{{route('terms.index')}}">{{__('adminstaticword.Terms')}}</a> 
</li>
<li class="breadcrumb-item">
  <a href="#">{{__('adminstaticword.university_program')}}</a> 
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
              <h6>{{ __('adminstaticword.course') }} {{ __('adminstaticword.list') }}
              </h6>
              <hr class="mt-0">
          </div>



            <input type="hidden" name="university_program_id" id="university_program_id" value="{{$program_id}}">

            

              <table class="table table-bordered mb-2" border="0" cellpadding="0" cellspacing="0">
                <tbody>
                  <tr>
                    <td width="10%" class="text-center"><b>SI No</b></td>
                    <td width="15%" class="text-center"><b>Course Name</b></td>
                    <!-- <td width="15%" class="text-center"><b>Semester</b></td>
                    <td width="15%" class="text-center"><b>Course Type</b></td> -->
                    <td width="20%" class="text-center"><b>Allocated Student</b></td>
                    <td width="20%" class="text-center"><b>Unallocated Student</b></td>
                   
                    <td width="5%" class="text-center"><b>Action</b></td>
                  </tr>
                  @foreach($course_list as $course)

                  <tr>
                    <td>{{$j}}</td>
                    <td>{{$course->title}}</td>
                    <td>{{$course->course_n_student}}</td>
                    <td>{{$course->unallocated_student}}</td>
                    
                    <td class="text-center">

                      @if(permissionCheck(['student_enroll','All Permission']))
                      <div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                          <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="{{route('course.autoStudentCourseAssign', ['program_term_course', $course->university_program_id, $course->course_id, $course->term_id]) }}" class="dropdown-item change-status">Re Allocate</a>
                          </div>
                        </div>
                      @endif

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
    <div class="accordion mt-3 accordion-bordered">      
    {{__('adminstaticword.Courses')}} are not added yet !
    </div>

    @endif

  </div>



@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/department_program.js?v=".time())}}'></script>
@endsection