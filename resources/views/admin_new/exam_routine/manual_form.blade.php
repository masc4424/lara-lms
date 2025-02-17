@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('exam_routine.index')}}">Examination Routine</a>
</li>
@endsection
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{$title}}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <form action="{{ route('exam_routine.manual_create') }}" method="POST">
      {{ csrf_field() }}
      <div class="card">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          <div class="col-12">
            <h6 class="mt-2 mb-4">Basic Information</h6>
            <hr class="mt-2" />
          </div>


          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Schedule') }} <span class="text-danger">*</span></label>
                <select id="examination_schedule_details_id" name="examination_schedule_details_id" data-id="examination_schedule_details_id" class="form-select select2 filter_data" data-allow-clear="true" data-next-id="course_id" data-next-url="" data-next-value="course_id" data-placeholder="{{ __('adminstaticword.Schedule') }}">
                  <option value="">{{ __('adminstaticword.Schedule') }}</option>
                  @foreach($schedules as $value)
                  <option @if(old('examination_schedule_details_id') == $value->examination_schedule_details_id) {{ 'selected' }} @endif value="{{$value->examination_schedule_details_id}}">{{$value->schedule_title}}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }}</label>
                <select id="course_id" name="course_id" data-id="course_id" class="form-select select2 course_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Course') }}">
                  <option value="">{{ __('adminstaticword.Course') }}</option>
                  {{-- @foreach($courses as $value)
                  <option @if(old('course_id') == $value->id) {{ 'selected' }} @endif value="{{$value->id}}">{{$value->title}}</option>
                  @endforeach --}}
                </select>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="card mt-2">
        <div class="card-body">
          <div class="col-12">
            <h6 class="mt-2 mb-4">Plan the Schedule</h6>
            <hr class="mt-2" />
          </div>

          <div class="row">
            <div class="col-md-6 mb-2">
              <label for="date" class="form-label">Start Date <span class="text-danger">*</span></label>
              <div class="form-group">
                <div class="input-group datepicker-disable-past has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
                  <input type="text" id="date" name="date" class="form-control" placeholder="DD-MM-YYYY" value="{{ old('date') }}" autocomplete="off" data-input>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md mb-md-0 mb-2">
              <label for="start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
              <div class="form-group">
                <input type="text" id="start_time" name="start_time" class="form-control timepicker" placeholder="HH:MM AM" value="{{ old('begin_at') }}">
              </div>
            </div>
            
          </div>

          <div class="row">
            <div class="col-md mb-md-0 mb-2">
              <label for="duration" class="form-label">Max Exam Duration (in minutes) <span class="text-danger">*</span></label>
              <div class="form-group">
                <input type="number" id="duration" name="duration" class="form-control" placeholder="180" value="180">
              </div>
            </div>
          </div>






        </div>
      </div>

      <div class="col-12">

        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit" name="create_routine" value="save">
          Save
        </button>
        
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
      </div>
    </form>
  </div>
</div>

@endsection


@section('scripts')
<script>
var page = "{{ $parent_title }}",
    ajaxUrl = "{{ $route_list }}";

$('#term_id').on('change',function(){
$('#program_id').val("").change();
$('#course_id').val("").change();
});

$('#program_id').on('change',function(){
$('#course_id').val("").change();
var program_id = $('#program_id').val();
var term_id = $('#term_id').val();
if(program_id && term_id)
{
  $('#course_id').empty();
  $('#course_id').append('<option value=""> Course</option>');
  var urlLike = "{{route('ajax.program_term_course')}}";
   

    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",

      url: urlLike,
      data: {program_id : program_id,term_id:term_id},
      success:function(data){   
     
        $.each(data, function(id, title) {
          $('#course_id').append('<option value="'+id+'">'+title+'</option>');
        });
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });

    

}
});

$('#course_id').on('change',function(){
var course_id = $('#course_id').val();
if(course_id)
{
  $('#section_id').empty();


  $('#section_id').append('<option value=""> Section</option>');
  var urlLike = "{{route('ajax.courseSection')}}";
   

    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",

      url: urlLike,
      data: {course_id : course_id},
      success:function(data){   
     
        $.each(data, function(id, title) {
          $('#section_id').append('<option value="'+title.section_id+'">'+title.name+'</option>');
        });
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });


}

});





$('#section_id').on('change',function(){
var section_id = $('#section_id').val();
var course_id = $('#course_id').val();
if(course_id)
{
  $('#instructor_id').empty();


  $('#instructor_id').append('<option value=""> Section</option>');
  var urlLike = "{{route('ajax.sectionTeacher')}}";

   //var urlLike = "{{route('ajax.courseSection')}}";
   

    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",

      url: urlLike,
      data: {course_id : course_id,section_id:section_id},
      success:function(data){   
     
        $.each(data, function(id, title) {
          $('#instructor_id').append('<option value="'+title.id+'">'+title.name+'</option>');
        });
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });


}
});


 $('#examination_schedule_details_id').on('change', function() {
        var scheduleId = $(this).val();
        var courseDropdown = $('#course_id');
        
        // Clear course dropdown and show loading
        courseDropdown.empty().append('<option value="">Loading...</option>');
        
        if (scheduleId) {
            // Make AJAX call
            $.ajax({
                url: '/get-courses-by-schedule',
                type: 'GET',
                data: {
                    examination_schedule_details_id: scheduleId
                },
                success: function(response) {
                    // Clear dropdown
                    courseDropdown.empty();
                    
                    // Add default option
                    courseDropdown.append('<option value="">Select Course</option>');
                    
                    // Add courses from response
                    $.each(response, function(index, course) {
                        courseDropdown.append($('<option>', {
                            value: course.id,
                            text: course.title
                        }));
                    });
                    
                    // Refresh select2
                    courseDropdown.trigger('change');
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    courseDropdown.empty();
                    courseDropdown.append('<option value="">Error loading courses</option>');
                }
            });
        } else {
            // If no schedule selected, just show default option
            courseDropdown.empty();
            courseDropdown.append('<option value="">Select Course</option>');
            courseDropdown.trigger('change');
        }
    });
</script>
<script src='{{asset(theme."assets/page/routine.js")}}'></script>
@endsection