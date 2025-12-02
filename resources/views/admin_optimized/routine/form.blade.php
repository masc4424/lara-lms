@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Routine Management</a>
</li>
<li class="breadcrumb-item">
  <a href={{$route_list}}>{{$parent_title}}</a>
</li>
@endsection
@section('title', $title)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
@endsection
@section('body')
@php
@endphp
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
    <form id="validation-form" class="g-3" method="post" data-action="{{ route('routine.create') }}">
      {{ csrf_field() }}
      <div class="card">
        <div class="card-body">
          <div class="col-12">
            <h6 class="mt-2 mb-4">Basic Information</h6>
            <hr class="mt-2" />
          </div>
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Routine Category </label>
                <select id="category_id" name="category_id" class="form-select filter_multi select2" data-allow-clear="true" data-next-value="{{old('category_id')}}" data-placeholder="Select Routine Categories">
                  <option value="" selected>{{ __('adminstaticword.Select') }} Category</option>
                  @foreach($categories as $value)
                  <option @if(old('category_id') == $value->category_id) {{ 'selected' }} @endif value="{{$value->category_id}}">{{$value->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Terms') }} <span class="text-danger">*</span></label>
                <select id="term_id" name="term_id" class="form-select filter_multi select2" data-allow-clear="true" data-next-id="program_id" data-next-url="{{route('ajax.getRoutineProgramListByTerm')}}" data-next-value="{{old('program_id')}}" data-placeholder="Select {{ __('adminstaticword.Terms') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Terms') }}</option>
                  @foreach($term_list as $value)
                  <option value="{{$value->term_id}}"

                    @if(old('term_id', $selected_term_id) == $value->term_id) selected @endif

                    >{{$value->term_name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} <span class="text-danger">*</span></label>
                <select id="program_id" name="program_id" class="form-select filter_multi select2" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="{{old('course_id')}}" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Semester') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}</option>                  
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} <span class="text-danger">*</span></label>
                <select id="course_id" name="course_id" class="form-select filter_multi select2"  data-next-id="section_id" data-next-url="{{route('ajax.getSectionListByCourse')}}" data-next-value="{{old('section_id[]')}}" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Course') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}</option>
                </select>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-2">
              <label class="form-label mb-3" for="formValidationName">Allow class for all sections <span class="text-danger">*</span></label>
              <div class="form-group">
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="allow_for_all_sections" id="inlineRadio11" value="y" 
                  @if(null !== (old('allow_for_all_sections')))
                    @if(old('allow_for_all_sections') == 'y')
                      checked
                    @endif
                  @endif                  
                  >
                  <label class="form-check-label" for="inlineRadio11">Yes</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="allow_for_all_sections" id="inlineRadio22" value="n" 
                  @if(null !== (old('allow_for_all_sections')))
                    @if(old('allow_for_all_sections') == 'n')
                      checked
                    @endif
                  @else
                  checked
                  @endif 
                  >
                  <label class="form-check-label" for="inlineRadio22">No</label>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Section') }} <span class="text-danger">*</span></label>
                <select id="section_id" name="section_id[]" class="form-select filter_multi select2" data-identifier="class" data-next-id="faculty" data-next-url="{{route('ajax.get_teacher_bysections')}}" data-next-value="{{old('instructor_id')}}" 
                
                data-success-next-id="group_id" data-success-next-url="{{route('ajax.get_group_bysections')}}" 
                
                data-allow-clear="false" data-placeholder="Select {{ __('adminstaticword.Section') }}" multiple 
                  @if(null !== (old('allow_for_all_sections')))
                    @if(old('allow_for_all_sections') == 'y')
                      disabled
                    @endif                 
                  @endif 
                >                
                  <option value="">{{ __('adminstaticword.Section') }}</option>
                </select>
              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Group') }} </label>
                <select id="group_id" name="group_id[]" class="form-select select2" data-allow-clear="false" data-placeholder="Select {{ __('adminstaticword.Group') }}" multiple >                
                  <option value="">{{ __('adminstaticword.Group') }}</option>
                </select>
              </div>
            </div>


            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Teacher') }} <span class="text-danger">*</span></label>
                <select id="instructor_id" name="instructor_id" class="form-select select2 faculty" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Teacher') }}">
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
                  <input class="form-check-input" type="radio" name="online_platform" id="inlineRadio2" value="3"  {{(old('online_platform') == '3') ? 'checked' : ''}}>
                  <label class="form-check-label" for="inlineRadio2">Custom</label>
                </div>
              </div>
            </div>
            <div class="col-md-2">
              <label class="align-items-md-center switch">
                <input type="checkbox" class="switch-input" name="isRepetition" id="isRepetition" value="1" {{(old('isRepetition') == '1') ? 'checked' : ''}}>
                <span class="switch-label px-0">Repetition</span>
                <span class="switch-toggle-slider mx-1">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
              </label>
            </div>
          </div>
          <div class="row mb-2">
            <div class="col-md-4 mb-2">
              <label for="start_date" class="form-label">Starts From <span class="text-danger">*</span></label>
              <div class="form-group">
                <div class="input-group {{($back_log_routine_enabled_data->back_log_routine_enabled == 'n') ? 'datepicker-disable-past' : 'datepicker'}}  has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
                  <input type="text" id="start_date" name="start_date" class="form-control" placeholder="DD-MM-YYYY" value="{{ old('start_date') }}" autocomplete="off" data-input>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-2 repetition-fields {{(old('isRepetition') === null) || (old('isRepetition') != '1') ? 'd-none' : ''}}">
              <label for="end_date" class="form-label">Ends On <span class="text-danger">*</span></label>
              <div class="form-group">
                <div class="input-group {{($back_log_routine_enabled_data->back_log_routine_enabled == 'n') ? 'datepicker-disable-past' : 'datepicker'}} end-datepicker" id="datepickerEnd">
                  <input type="text" id="end_date" name="end_date" class="form-control datepicker" placeholder="DD-MM-YYYY" value="{{ old('end_date') }}" autocomplete="off" data-input required>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-md-0 non-repetition-fields {{(old('isRepetition') == '1') ? 'd-none' : ''}} form-group">
              <label for="begin_at" class="form-label">Start Time <span class="text-danger">*</span></label>
              <input type="text" id="begin_at" name="begin_at" class="form-control timepicker-24" placeholder="00:00 hrs" value="{{ old('begin_at') }}">              
            </div>
            <div class="col-md-4 mb-md-0 form-group">
              <label for="duration" class="form-label">Duration (in minutes) <span class="text-danger">*</span></label>
              <input type="number" id="duration" name="duration" class="form-control" placeholder="60" value="" min="1" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)">
            </div>
          </div>
          <div class="row custom-platform {{(old('online_platform') != '3' || old('class_mode') == 'off') ? 'd-none' : ''}}">
            <div class="col-md mb-md-0 mb-2">
              <label for="duration" class="form-label">{{ __('adminstaticword.class_joining_link') }} <span class="text-danger">*</span></label>
              <div class="form-group">
                <input type="text" id="class_joining_link" name="class_joining_link" class="form-control" value="{{ old('class_joining_link') }}">
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md mb-md-0 mt-2 mb-3 offline-fields {{(old('class_mode') == 'on') ? 'd-none' : ''}}">
                <label class="form-label" for="location">{{ __('adminstaticword.Location') }}<span class="text-danger">*</span></label>
                <select id="location" name="location" class="form-select select2"  data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Location') }}" required>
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
      {{-- <div class="row repetition-fields {{(old('isRepetition') === null) || (old('isRepetition') != '1') ? 'd-none' : ''}}" id="repetition-container">
        <div class="card mt-2">
          <div class="card-body">
            <div class="row mb-2">
              <div class="col-md-12">
                <label for="" class="form-label">Start Time <span class="text-danger">*</span></label>
                <div class="form-group mb-2">
                  <input type="text" id="" name="" class="form-control timepicker-24" placeholder="00:00 hrs" value="">
                </div>
              </div>
            </div>
            <div class="row repetition-item">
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
          </div>
        </div>
      </div>
      <div class="mt-2 repetition-fields {{(old('isRepetition') === null) || (old('isRepetition') != '1') ? 'd-none' : ''}}">
        <button type="button" class="btn btn-sm text-primary" id="add-repetition-row"><i class="ti ti-plus"></i> {{ __('adminstaticword.Add') }} {{ __('adminstaticword.More') }}</button>
      </div> --}}
      <div class="row repetition-fields {{(old('isRepetition') === null) || (old('isRepetition') != '1') ? 'd-none' : ''}}" id="repetition-container">
        <div class="row repetition-item mb-3" data-key="0">
          <div class="card mt-2">
            <div class="card-body">
              <div class="row mb-2">
                <div class="col-md-12">
                  <label for="" class="form-label">Start Time <span class="text-danger">*</span></label>
                  <div class="form-group mb-2">
                    <input type="text" 
                          name="repetition_start_time[]" 
                          class="form-control timepicker-24" 
                          placeholder="00:00 hrs" 
                          value="{{old('repetition_start_time.0')}}">
                  </div>
                </div>
              </div>
              <div class="row">
                @foreach($weekdays as $key => $weekday)
                <div class="col-md mb-md-0">
                  <div class="form-check custom-option custom-option-icon mb-2">
                    <label class="form-check-label custom-option-content" for="customCheckboxIcon_0_{{$key}}">
                      <span class="custom-option-body">
                        <span class="custom-option-title"> {{ucfirst($weekday)}} </span>
                      </span>
                      <input class="form-check-input repetition_week" 
                            type="checkbox" 
                            name="repetition_0_{{$weekday}}" 
                            value="y" 
                            id="customCheckboxIcon_0_{{$key}}"
                            {{old('repetition_0_'.$weekday) == 'y' ? 'checked' : ''}}>
                    </label>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="mt-2 repetition-fields {{(old('isRepetition') === null) || (old('isRepetition') != '1') ? 'd-none' : ''}}">
        <button type="button" class="btn btn-sm text-primary" id="add-repetition-row">
          <i class="ti ti-plus"></i> {{ __('adminstaticword.Add') }} {{ __('adminstaticword.More') }}
        </button>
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
@php
    $selectedValues = old('section_id', []); // Default to an empty array if no old values
@endphp
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script>
var page = "{{ $parent_title }}",
    ajaxUrl = "{{ $route_list }}"
    redirectUrl = 
$( document ).ready(function() {
    if ($("#term_id").val()) {
        $("#term_id").trigger("change");
    }
});
  var incidentRow = "{{ route('routine.addRepetitionRow') }}";
</script>
<script src='{{asset(theme."assets/page/routine.js?v=".RELEASE_VERSION)}}'></script>
@endsection