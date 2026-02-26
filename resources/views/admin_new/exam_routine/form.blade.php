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
    <form id="validation-form" class="g-3" method="post">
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

                

                <select id="term_id" name="term_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Schedule') }}">
                  <option value="">{{ __('adminstaticword.Schedule') }}</option>
                   @foreach($schedule_titles as $id => $title)
                      <option @if(old('examination_schedule_id') == $id) selected @endif value="{{ $id }}">{{ $title }}</option>
                   @endforeach
                </select>
              </div>
            </div>
          
          </div>



          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                  <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} <span class="text-danger">*</span></label>
                  <select id="university_program_id" data-id="university_program_id" name="university_program_id" class="form-select filter_data select2" data-next-url="{{ route('ajax.getTermCategoryByProgram') }}" data-next-id="program_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                    <option value="">{{ __('adminstaticword.Select') }}</option>
                    @foreach ($programs as $program)
                    <option value="{{ $program->university_program_id }}" {{ (!empty($program_students->university_program_id) && $program->university_program_id==$program_students->university_program_id) ? 'selected' : ''}}>{{ $program->name }}</option>
                    @endforeach
                  </select>
                </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} <span class="text-danger">*</span></label>
                <select id="program_id" name="program_id" class="form-select select2 filter_data"
                  data-next-url="{{ route('ajax.getCoursesByProgram') }}"
                  data-next-id="course_id"
                  data-allow-clear="true"
                  data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @php $selected_program_id = isset($user_semester_term['program_id']) ? $user_semester_term['program_id'] : old('program_id'); @endphp
                  @if($semester)
                  @foreach($semester as $value)
                  <option value="{{$value->program_id}}" {{($selected_program_id==$value->program_id) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                  @endforeach
                  @endif
                </select>
              </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="course_id">{{ __('adminstaticword.Course') }} <span class="text-danger">*</span></label>
                <select id="course_id" name="course_id"
                        class="form-select select2"
                        data-allow-clear="true"
                        data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}</option>
                 @if(old('course_id'))
                      @php
                          $selectedCourse = $courses->firstWhere('id', old('course_id'));
                      @endphp
                      @if($selectedCourse)
                          <option selected value="{{ old('course_id') }}">
                              {{ $selectedCourse->title }}
                          </option>
                      @endif
                  @endif
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Venue') }} </label>
                <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Section') }}">
                  <option value="">{{ __('adminstaticword.Venue') }}</option>
                  @foreach($sections as $value)
                  <option @if(old('section_id') == $value->section_id) {{ 'selected' }} @endif value="{{$value->section_id}}">{{$value->name}}</option>
                  @endforeach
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
            <div class="col-md-3">
              <div class="form-group mb-4">
                <div class="form-check form-check-inline mt-1">
                  <input class="form-check-input" type="radio" name="class_mode" id="offline" value="off" {{ (old('class_mode') == 'off' || old('class_mode') === null) ? 'checked' : '' }}>
                  <label class="form-check-label" for="offline">Offline</label>
                </div>
               
              </div>
            </div>
            <div class="col-md-2">
              <label class="switch">
                <input type="checkbox" class="switch-input" name="isRepetition" id="isRepetition" value="1" {{(old('isRepetition') == '1') ? 'checked' : ''}}>
                <span class="switch-label px-0">Repetitions</span>
                <span class="switch-toggle-slider mx-1">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
              </label>
            </div>
          </div>

          <div class="row online-fields {{(old('class_mode') == 'on') ? '' : 'd-none'}}">
            <div class="col-md-1 mb-md-0 mb-2">
              <div class="form-check custom-option custom-option-image custom-option-image-radio mb-3 checked">
                <label class="form-check-label custom-option-content" for="customRadioImg1">
                  <span class="custom-option-body">
                    <img class="h-px-50" src="{{ asset('images/videocall/zoom.svg') }}" alt="radioImg">
                  </span>
                </label>
                <input name="customRadioImage" class="form-check-input" type="radio" value="1" id="customRadioImg1" checked="">
              </div>
            </div>

            {{-- 
            <div class="col-md-1 mb-md-0 mb-2">
              <div class="form-check custom-option custom-option-image custom-option-image-radio">
                <label class="form-check-label custom-option-content" for="customRadioImg2">
                  <span class="custom-option-body">
                    <img class="h-px-50 p-3" src="{{ asset('images/videocall/teams.svg') }}" alt="radioImg">
                  </span>
                </label>
                <input name="customRadioImage" class="form-check-input" type="radio" value="customRadioImg2" id="customRadioImg2">
              </div>
            </div>
            <div class="col-md-1">
              <div class="form-check custom-option custom-option-image custom-option-image-radio">
                <label class="form-check-label custom-option-content" for="customRadioImg3">
                  <span class="custom-option-body h-px-100">
                    <img class="h-px-50 p-1" src="{{ asset('images/videocall/google-meet.svg') }}" alt="radioImg">
                  </span>
                </label>
                <input name="customRadioImage" class="form-check-input" type="radio" value="customRadioImg3" id="customRadioImg3">
              </div>
            </div>

            !--}}
          </div>

          <div class="row repetition-fields {{(old('isRepetition') === null) || (old('isRepetition') != '1') ? 'd-none' : ''}}">
            @foreach($weekdays as $key => $weekday)
            <div class="col-md mb-md-0">
              <div class="form-check custom-option custom-option-icon mb-2">
                <label class="form-check-label custom-option-content" for="customCheckboxIcon{{$key}}">
                  <span class="custom-option-body">
                    <span class="custom-option-title"> {{ucfirst($weekday)}} </span>
                  </span>
                 
                  <input class="form-check-input repetition_week" type="checkbox" name="{{$weekday}}" value="y" id="customCheckboxIcon{{$key}}"  
                  @if(empty(old($weekday)))
                    ""
                  @elseif(!empty(old($weekday)) && old($weekday) == 'y')
                    checked = "checked"
                  @endif
                  >
                </label>
              </div>
            </div>
            @endforeach
          </div>

          <div class="row">
            <div class="col-md-6 mb-2">
              <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
              <div class="form-group">
                <div class="input-group datepicker-disable-past has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
                  <input type="text" id="start_date" name="start_date" class="form-control" placeholder="DD-MM-YYYY" value="{{ old('start_date') }}" autocomplete="off" data-input>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>

            <div class="col-md-6 mb-2">
              <label for="end_date" class="form-label">End Date</label>
              <div class="form-group">
                <div class="input-group datepicker-disable-past end-datepicker" id="datepickerEnd">
                  <input type="text" id="end_date" name="end_date" class="form-control datepicker" placeholder="DD-MM-YYYY" value="{{ old('end_date') }}" autocomplete="off" data-input>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md mb-md-0 mb-2">
              <label for="begin_at" class="form-label">Start Time <span class="text-danger">*</span></label>
              <div class="form-group">
                <input type="text" id="begin_at" name="begin_at" class="form-control timepicker" placeholder="HH:MM AM" value="{{ old('begin_at') }}">
              </div>
            </div>

            <div class="col-md mb-md-0 mb-2">
              <label for="begin_at" class="form-label">End Time <span class="text-danger">*</span></label>
              <div class="form-group">
                <input type="text" id="begin_at" name="begin_at" class="form-control timepicker" placeholder="HH:MM AM" value="{{ old('begin_at') }}">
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
            <div class="col-md mb-md-0 mb-2">
              <label for="duration" class="form-label">Max Number of Slot  <span class="text-danger">*</span></label>
              <div class="form-group">
                <input type="number" id="duration" name="duration" class="form-control" placeholder="2" value="2">
              </div>
            </div>  
          </div>


          <div class="row">
            <div class="col-md mb-md-0 mb-2">
              <label for="duration" class="form-label">Consider Holiday Calender <span class="text-danger">*</span></label>
              <div class="form-group">
                <div class="form-check form-check-inline mt-1">
                  <input class="form-check-input" type="radio" name="holiday_cal" id="holiday_cal_no" value="yes" {{ (old('class_mode') == 'off' || old('class_mode') === null) ? 'checked' : '' }}>
                  <label class="form-check-label" for="offline">Yes</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="holiday_cal" id="holiday_cal_yes" value="no" {{(old('class_mode') == 'on') ? 'checked' : ''}} >
                  <label class="form-check-label" for="online">No</label>
                </div>
              </div>
            </div>
             
          </div>



        </div>
      </div>

      <div class="col-12">

        @if(permissionCheck(['route_schedule.form']))
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit" name="create_routine" value="save">
          Save
        </button>
        @endif
        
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
</script>
<script src='{{asset(theme."assets/page/routine.js")}}'></script>
@endsection