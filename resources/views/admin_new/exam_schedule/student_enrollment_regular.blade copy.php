@extends(view_admin.'/layouts.master')

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
@endsection

@section('title','Allow Student for Exam Enrollment')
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
      <h5 class="card-header">Allow for Regular Exam Enrollment</h5>
    </div>
  </div>
</div>

<!-- New implement -->
<div class="col-xl-12">
  <div class="nav-align-top nav-tabs-shadow">
    <ul class="nav nav-tabs nav-fill" role="tablist">
      
      <li class="nav-item">
        <a href="{{route('exam_schedule.student_enrollment_regular')}}" class="nav-link active" role="tab">
          Regular
        </a>
      </li>
      </li>
      <li class="nav-item">
        <a href="{{route('exam_schedule.student_enrollment_backlog')}}" class="nav-link" role="tab">
          Backlog
        </a>
      </li>

      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">       
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">       
      </li>
      

      
    </ul>
  </div>
</div>



<div class="row g-2 mb-2">
  <div class="col">
    <div class="accordion" id="accordionExample">
      <div class="card accordion-item">
        <h6 class="accordion-header" id="headingTwo">
          <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
          </button>
        </h6>
        <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
            <div class="accordion-body">
                <div class="row justify-content-center1">
                  <div class="col-md-4 mb-2">
                      <label for="term_id">Term <span class="text-danger">*</span></label>
                      <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Term" data-next-id="examination_schedule_id" data-next-url="{{route('ajax.getScheduleByTerm')}}" data-next-value="{{$examination_schedule_id}}" required>
                          @foreach($terms as $term)
                          <option value="{{$term->term_id}}" @if($term->term_id == $term_id) selected  @endif >{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                          @endforeach
                      </select>
                  </div>
                  <div class="col-md-4 mb-2">
                    <label for="examination_schedule_id">Schedule <span class="text-danger">*</span></label>
                    <select id="examination_schedule_id" name="examination_schedule_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Schedule" data-next-id="university_program_id" data-next-url="{{route('ajax.getUniversityProgramBySchedule')}}" data-next-value="{{$university_program_id}}" required>
                        
                    </select>
                  </div>
                  <div class="col-md-4 mb-2">
                      <label for="university_program_id">Program <span class="text-danger">*</span></label>
                      <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Program" data-next-id="program_id" data-next-url="{{route('ajax.getTermCategoryByProgram')}}" required data-next-value="{{$program_id}}" required>
                      </select>
                  </div>
                  <div class="col-md-4 mb-2">
                      <label for="program_id">Term Category <span class="text-danger">*</span></label>
                      <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select" required>
                      </select>
                  </div>
                  <div class="col-md-4 mb-2">
                    <label for="status">Status <span class="text-danger">*</span></label>
                    <select id="status" name="status" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select Status">
                      <option value="">Select Status</option>
                      <option value="Not Applied" {{ request('status', 'Not Applied') == 'Not Applied' ? 'selected' : '' }}>Not Applied</option>
                      <option value="Already Applied" {{ request('status') == 'Already Applied' ? 'selected' : '' }}>Already Applied</option>
                    </select>
                  </div>
                  
                  <div class="col-md-4 mb-2">
                    <label for="student_id">Identification No. </label>
                    <input type="text" name="student_id" id="student_id" value="" placeholder="Identification No" class="form-control">
                  </div>
                </div>
                {{-- <div class="justify-content-center mt-3 text-center">
                    <a href="{{route('exam_schedule.student_enrollment_regular')}}" class="btn btn-label-primary waves-effect">Reset</a>
                    <button type="submit" id="get_students" class="btn btn-primary waves-effect waves-light text-white m-1">Search</button>
                </div> !--}}

                <div class="justify-content-center mt-3 text-center">
                  <a href="" class="btn btn-label-primary waves-effect">
                    Reset
                  </a>
                  <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
                </div>
            </div>
        </div>
      </div>
    </div>
 
    {{-- @if(isset($program_id))
    <form id="student-enrollment-form" method="POST" action="{{ route('exam_schedule.enrollment_submit') }}">
      <input type="hidden" name="examination_schedule_id" value="{{$examination_schedule_id}}">
      @csrf
      <div id="dataTableCard" class="card mt-3">
          <div class="d-flex justify-content-between">
            <div>
                <h5></h5>
            </div>
          </div>
          <div class="card-datatable table-responsive">
              <table id="Table" class="datatables-basic table">
                  <thead>
                      <tr>
                          <th></th>
                          <th>Name</th>
                          <th>Student ID</th>
                          <th>Email</th>
                          <th>Phone Number</th>
                          <th>Courses</th>
                      </tr>
                  </thead>
              </table>
          </div>
      </div> 
      
      <div class="card">
        <div class="card-datatable table-responsive" data-ajax-url="{{route('exam_schedule.enrollment_submit')}}" data-page="{{__('adminstaticword.Schedule')}}">
          <table class="datatables-ajax table">
            <thead>
              <tr>
                <th></th>
                <th>Name</th>
                <th>Student ID</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Courses</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>

  
      <div class="row g-2 mt-2 float-end">
        <button type="submit" id="submit-btn"
          class="btn btn-primary waves-effect waves-light text-white m-1 submit-form"
          style="display: none;"
          data-action="submit">
          Submit
        </button>
      
        <button type="submit" id="remove-btn"
          class="btn btn-danger waves-effect waves-light text-white m-1 submit-form"
          style="display: none;"
          data-action="remove">
          Remove from Applications
        </button>
      </div>  
    </form>
    @endif !--}}

    <div class="card mt-3">
      <div class="card-datatable table-responsive" data-ajax-url="{{route('exam_schedule.enrollment_submit')}}" data-page="{{__('adminstaticword.Schedule')}}">
        <table class="datatables-ajax table">
          <thead>
            <tr>
              <th></th>
              <th>Name</th>
              <th>Student ID</th>
              <th>Email</th>
              <th>Phone Number</th>
              <th>Courses</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/student_enrollment_regular.js?v=".RELEASE_VERSION)}}'></script>
@endsection