@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);">Routine Management</a>
</li>
<li class="breadcrumb-item">
  <a href={{$route_list}}>{{$parent_title}}</a>
</li>
@endsection
{{-- @section('parent_url', $route_list)
@section('parent_title', $parent_title) --}}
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
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Terms') }} <span class="text-danger">*</span></label>

                

                <select id="term_id" name="term_id" class="form-select filter_multi select2" data-allow-clear="true" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-placeholder="Select {{ __('adminstaticword.Terms') }}">
                  <option value="">{{ __('adminstaticword.Terms') }}</option>
                  @foreach($term_list as $value)
                  <option @if(old('term_id') == $value->term_id) {{ 'selected' }} @else @if($value->term_id == $lest_term_id) selected @endif @endif value="{{$value->term_id}}">{{$value->term_name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
          
          </div>



          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} <span class="text-danger">*</span></label>
                <select id="program_id" name="program_id" class="form-select filter_multi select2" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Semester') }}">
                  <option value="">{{ __('adminstaticword.Semester') }}</option>                  
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} <span class="text-danger">*</span></label>
                <select id="course_id" name="course_id" class="form-select filter_multi select2"  data-next-id="section_id" data-next-url="{{route('ajax.getSectionListByCourse')}}" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Course') }}">
                  <option value="">{{ __('adminstaticword.Course') }}</option>
                 
                </select>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Section') }} <span class="text-danger">*</span></label>
                <select id="section_id" name="section_id" class="form-select filter_multi select2" data-next-id="instructor_id" data-next-url="{{route('ajax.get_teacher_bysection')}}" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Section') }}">
                  <option value="">{{ __('adminstaticword.Section') }}</option>
                  
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Teacher') }} <span class="text-danger">*</span></label>
                <select id="instructor_id" name="instructor_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Teacher') }}">
                  <option value="">{{ __('adminstaticword.Teacher') }}</option>
                  
                </select>
              </div>
            </div>
          </div>

        </div>
      </div>
      <div class="card mt-2">
        <div class="card-body">
          <div class="col-12">
            <h6 class="mt-2 mb-4">Plan the Routine</h6>
            <hr class="mt-2" />
          </div>
         
          <div class="row">
            <div class="col-md-3">
              <div class="form-group  form-control mb-2">
                <div class="form-check form-check-inline mt-1">
                  <input class="form-check-input" type="radio" name="class_mode" id="offline" value="off" {{ (old('class_mode') == 'off' || old('class_mode') === null) ? 'checked' : '' }}>
                  <label class="form-check-label" for="offline">Offline</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="class_mode" id="online" value="on" {{(old('class_mode') == 'on') ? 'checked' : ''}} >
                  <label class="form-check-label" for="online">Online</label>
                </div>
              </div>
            </div>
            <div class="col-md-4 online-fields {{(old('class_mode') == 'on') ? '' : 'd-none'}}">
              <div class="form-group form-control">
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="online_platform" id="inlineRadio1" value="1" {{(old('online_platform') == '1' || old('online_platform') === null) ? 'checked' : ''}}>
                  <label class="form-check-label" for="inlineRadio1">Zoom</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="online_platform" id="inlineRadio2" value="3"  {{(old('online_platform') == '1') ? 'checked' : ''}}>
                  <label class="form-check-label" for="inlineRadio2">Custom</label>
                </div>
              </div>
            </div>
            <div class="col-md-2">
              <label class="align-items-md-center switch">
                <input type="checkbox" class="switch-input" name="isRepetition" id="isRepetition" value="1" {{(old('isRepetition') == '1') ? 'checked' : ''}}>
                <span class="switch-label px-0">Repetitions</span>
                <span class="switch-toggle-slider mx-1">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
              </label>
            </div>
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
            <div class="col-md-6 mb-2 repetition-fields {{(old('isRepetition') === null) || (old('isRepetition') != '1') ? 'd-none' : ''}}">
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
            <div class="col-md mb-md-0">
              <label for="begin_at" class="form-label">Start Time <span class="text-danger">*</span></label>
              <div class="form-group mb-2">
                <input type="text" id="begin_at" name="begin_at" class="form-control timepicker" placeholder="HH:MM AM" value="{{ old('begin_at') }}">
              </div>
            </div>
            <div class="col-md mb-md-0">
              <label for="duration" class="form-label">Duration (in minutes) <span class="text-danger">*</span></label>
              <div class="form-group mb-2">
                <input type="number" id="duration" name="duration" class="form-control" placeholder="60" value="60" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)">
              </div>
            </div>
          </div>

          <div class="row custom-platform {{(old('online_platform') != '3') ? 'd-none' : ''}}">
            <div class="col-md mb-md-0 mb-2">
              <label for="duration" class="form-label">{{ __('adminstaticword.class_joining_link') }} <span class="text-danger">*</span></label>
              <div class="form-group">
                <input type="text" id="class_joining_link" name="class_joining_link" class="form-control" value="{{ old('class_joining_link') }}">
              </div>
            </div>
          </div>

          

          <div class="row">
            <div class="col-md mb-md-0 mt-2 mb-3 offline-fields {{(old('class_mode') == 'on') ? 'd-none' : ''}}">
              {{--<label class="form-label" for="location">{{ __('adminstaticword.Location') }}</label>
              <textarea rows="3" class="form-control" placeholder="Please provide a location" id="location" name="location">{{ old('location') }}</textarea>--}}

              
                <label class="form-label" for="location">{{ __('adminstaticword.Location') }}</label>
                <select id="location" name="location" class="form-select select2"  data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Location') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @foreach ($venues as $val)
                  <option value="{{ $val->venue_id }}">{{ $val->name }}</option>
                  @endforeach
                </select>


            </div>
            <div class="col-md mb-md-0 mt-2 mb-3">
              <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
              <textarea rows="3" class="form-control" placeholder="Please provide a description (if any)"  name="detail">{{ old('detail') }}</textarea>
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

    $('#term_id').change();

// $('#term_id').on('change',function(){
// $('#program_id').val("").change();
// $('#course_id').val("").change();
// });

// $('#program_id').on('change',function(){
// $('#course_id').val("").change();
// var program_id = $('#program_id').val();
// var term_id = $('#term_id').val();
// if(program_id && term_id)
// {
//   $('#course_id').empty();
//   $('#course_id').append('<option value=""> Course</option>');
//   var urlLike = "{{route('ajax.program_term_course')}}";
   

//     $.ajax({
//       headers: {
//       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//       },
//       type:"GET",

//       url: urlLike,
//       data: {program_id : program_id,term_id:term_id},
//       success:function(data){   
     
//         $.each(data, function(id, title) {
//           $('#course_id').append('<option value="'+id+'">'+title+'</option>');
//         });
//       },
//       error: function(XMLHttpRequest, textStatus, errorThrown) {
//         console.log(XMLHttpRequest);
//       }
//     });

    

// }
// });

// $('#course_id').on('change',function(){
// var course_id = $('#course_id').val();
// if(course_id)
// {
//   $('#section_id').empty();


//   $('#section_id').append('<option value=""> Section</option>');
//   var urlLike = "{{route('ajax.courseSection')}}";
   

//     $.ajax({
//       headers: {
//       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//       },
//       type:"GET",

//       url: urlLike,
//       data: {course_id : course_id},
//       success:function(data){   
     
//         $.each(data, function(id, title) {
//           $('#section_id').append('<option value="'+title.section_id+'">'+title.name+'</option>');
//         });
//       },
//       error: function(XMLHttpRequest, textStatus, errorThrown) {
//         console.log(XMLHttpRequest);
//       }
//     });


// }

// });





// $('#section_id').on('change',function(){
// var section_id = $('#section_id').val();
// var course_id = $('#course_id').val();
// if(course_id)
// {
//   $('#instructor_id').empty();


//   $('#instructor_id').append('<option value=""> Section</option>');
//   var urlLike = "{{route('ajax.sectionTeacher')}}";

//    //var urlLike = "{{route('ajax.courseSection')}}";
   

//     $.ajax({
//       headers: {
//       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//       },
//       type:"GET",

//       url: urlLike,
//       data: {course_id : course_id,section_id:section_id},
//       success:function(data){   
     
//         $.each(data, function(id, title) {
//           $('#instructor_id').append('<option value="'+title.id+'">'+title.full_name+'</option>');
//         });
//       },
//       error: function(XMLHttpRequest, textStatus, errorThrown) {
//         console.log(XMLHttpRequest);
//       }
//     });


// }
// });
</script>
<script src='{{asset(theme."assets/page/routine.js")}}'></script>
@endsection