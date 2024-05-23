@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.Courses'))
@section('body')

@if(Session::has('success') || Session::has('error'))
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
	@else
    <div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
    <span class="alert-icon alert-icon-lg text-danger me-2">

    <i class="fa-solid fa-xmark"></i>
    </span>
    <div class="d-flex flex-column ps-1">
        <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
        @if(Session::has('error_details'))
        <p class="mb-0 text-black-50">
        {{Session::get('error_details')}}
        </p>
        @php Session::forget('error_details'); @endphp
        @endif
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
</div>
@php Session::forget('success');  Session::forget('error'); @endphp
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">
        {{__('adminstaticword.Course')}}
      </h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">

         
              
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
           <!-- collapsed -->
            {{__('adminstaticword.Course')}} {{__('adminstaticword.list')}}
          </button>
        </h2>
         
        <div id="accordionStyle1-1" class="accordion-collapse collapse show" data-bs-parent="#accordionStyle1" style="">
        <div class="form-check form-check-primary">
            <input class="form-check-input m-lg-2 all_check"  type="checkbox">
        </div>
        <form method="post" name="Frm" action="{{route('universityprogram.assignCourseToProgram')}}" onsubmit="validateDropdownsBeforeSubmit(event)">
          <div class="accordion-body">
       
            <input type="hidden" name="_token" value="{{ csrf_token() }}" />
            <input type="hidden" name="university_program_id" id="university_program_id" value="{{$program_id}}">
          @foreach($course_list as $course)
            <div class="demo-inline-spacing mt-3">
              <div class="list-group">
                <a href="javascript:void(0);" class="list-group-item list-group-item-action d-flex justify-content-between">
                  <div class="li-wrapper d-flex justify-content-start align-items-center">
                    <div class="avatar avatar-sm me-3">
                      <!-- <span class="avatar-initial rounded-circle bg-label-success"> -->
                        <div class="form-check form-check-primary mt-1">
                          <input class="form-check-input checkbox"  type="checkbox" value="{{$course->mst_courses_id}}" name="mst_courses_id[]" id="customCheckPrimary{{$course->mst_courses_id}}" data-coursetitle="{{$course->course_name}}">
                        </div>
                      <!-- </span> -->
                    </div>
                    <div class="list-content course-name">
                      <h6 class="mb-1">{{$course->course_name}}</h6>
                      <!-- <small class="text-muted">Donec id elit non mi porta.</small> -->
                    </div>

                   

                  </div>

                  <div class="list-content">
  
                        
                   
                     
                      <select id="program_id_{{$course->mst_courses_id}}" name="program_id[{{$course->mst_courses_id}}]" class="form-select select2" data-allow-clear="true" data-placeholder="Select a level">
                      <option value="">Select Semester</option>
                      @foreach($programList as $key=>$value)

                        <option value="{{$value->program_id}}">{{$value->name}}</option>
                      @endforeach
                      
                      
                      </select>
                       
                      


                  </div>

                  <!-- <small>3 days ago</small> -->
                </a>
              </div>
            </div>
            <?php $j++ ?>
          @endforeach
              

          </div>
          <button type="submit" id="submitbutton" class="btn btn-primary m-lg-4">Assign</button>
        </form>
        </div>
      </div>


    </div>
    @endif

  </div>



@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/assign_course_program.js?v=".time())}}'></script>
<script type="text/javascript">
  // Function to validate dropdowns before form submission
  function validateDropdownsBeforeSubmit(event) {

    // alert("123");
    // Prevent default form submission
    event.preventDefault();

    // Get all checkboxes
    var checkboxes = document.querySelectorAll('.form-check-input.checkbox');

    // Flag to track validation status
    var isValidCheckbox = false;

    // Flag to track validation status for dropdowns
    var isValidDropdown = true;

    // String to store error messages
    var errorMessage = "";

    // Counter for numbering error messages
    var errorCounter = 1;


    // Iterate through each checkbox
    checkboxes.forEach(function(checkbox) {
      // Find the parent row of the checkbox
      var row = checkbox.closest('.list-group-item');

      var courseTitle = checkbox.getAttribute('data-coursetitle');

      // Find the dropdown within the row
      var dropdown = row.querySelector('.form-select');

      // Check if the checkbox is checked
      if (checkbox.checked) {

        isValidCheckbox = true; // At least one checkbox is checked

        // Validate the dropdown value
        if (dropdown.value === '') {

            isValidDropdown = false; // Mark dropdown validation as failed

            errorMessage += '<li class="text-start h6">' + errorCounter + ". Please select a semester for the course " + courseTitle + "</li>";

            errorCounter++;
        }
      }
    });

    // Check if at least one checkbox is checked
    if (!isValidCheckbox) {


       Swal.fire({
              title: 'Warning',
              html:  'Please select at least one course.',
              icon: 'warning',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });

      return;
    }

    // If dropdown validation failed, stop form submission
    if (!isValidDropdown) {

       Swal.fire({
              title: 'Warning',
              html:  '<ul class="list-unstyled">' + errorMessage + '</ul>',
              icon: 'warning',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
     
      return;
    }

    // Allow form submission
    event.target.submit();
    
  }
$('#submitbutton').click(function(){
    setTimeout(function() {
      $("#submitbutton").prop("disabled", false);
    }, 3000);
});
</script>
@endsection