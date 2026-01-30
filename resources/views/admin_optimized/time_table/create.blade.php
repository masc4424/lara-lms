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
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <style>
    .timetable-matrix {
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        overflow: hidden;
    }
    .timetable-matrix th {
        background-color: #f8f9fa;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
        padding: 0.75rem;
        border: 1px solid #dee2e6;
    }
    .timetable-matrix td {
        padding: 0.75rem;
        border: 1px solid #dee2e6;
        text-align: center;
        vertical-align: middle;
        min-width: 120px;
    }
    .timetable-matrix .period-time {
        font-size: 0.875rem;
        color: #6c757d;
        margin-top: 0.25rem;
    }
    .timetable-header {
        background-color: #e9ecef !important;
        font-weight: 700;
    }
    .day-header {
        background-color: #f1f3f4 !important;
        font-weight: 600;
    }
    .period-cell {
        background-color: #f8f9fa;
    }
    .checkbox-cell {
        background-color: #ffffff;
    }
    .empty-cell {
        background-color: #f8f9fa;
        color: #6c757d;
        font-style: italic;
    }
</style>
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
    <form id="validation-form" class="g-3" method="post" data-action="{{ route('timetable.create') }}">
      {{ csrf_field() }}
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-md-3">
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
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} <span class="text-danger">*</span></label>
                <select id="program_id" name="program_id" class="form-select filter_multi select2" data-next-id="university_program_id" data-next-url="{{route('ajax.getUniversityProgramBySemester')}}" data-next-value="{{old('university_program_id')}}" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Semester') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}</option>                  
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} <span class="text-danger">*</span></label>
                <select id="university_program_id" name="university_program_id" class="form-select filter_multi select2" data-next-id="course_id" data-next-url="{{route('ajax.getCourseByUnivProgramAndProgram')}}" data-next-value="{{old('course_id')}}" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Program') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}</option>                  
                </select>
              </div>
            </div>
            <div class="col-md-3">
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
              <label class="form-label mb-3" for="formValidationName">Allow class for all sections </label>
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
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Section') }} </label>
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
                <select id="group_id" name="group_id[]" class="form-select select2 group_id" data-allow-clear="false" data-placeholder="Select {{ __('adminstaticword.Group') }}" multiple >                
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
      <div class="row mb-2">
        <div class="col-12">
          <button id="next-btn" class="btn btn-primary mt-3 waves-effect waves-light float-end disabled" type="button" name="next_btn">
            Next
          </button>
        </div>
      </div>
      <div class="card mb-2 d-none" id="template-section">
        <div class="card-body">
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
          </div>
          <div class="row">
            @if($template_count == 1)
              <input type="hidden" id="routine_tamplate_header_id" name="routine_tamplate_header_id" value="{{ $templates->first()->routine_tamplate_header_id }}">
            @endif
      
            @if($template_count == 1)
              <div class="col-md-4 mb-3">
                <label for="template_display" class="form-label">TimeTable Template <span class="text-danger">*</span></label>
                <div class="form-control" style="background-color: #f8f9fa; padding: 0.375rem 0.75rem; min-height: 38px;">
                  {{ $templates->first()->name }}
                </div>
              </div>
            @elseif($template_count > 1)
              <div class="col-md-4 mb-3">
                <label for="routine_tamplate_header_id" class="form-label">TimeTable Template <span class="text-danger">*</span></label>
                <select id="routine_tamplate_header_id" name="routine_tamplate_header_id" class="form-select select2" data-placeholder="Select TimeTable Template">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Template') }}</option>
                  @foreach ($templates as $index => $template)
                    <option value="{{ $template->routine_tamplate_header_id }}">{{ $template->name }}</option>
                  @endforeach
                </select>
              </div>
            @endif
            <div class="col-md-4 mb-3">
              <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
              <div class="form-group">
                <div class="input-group {{($back_log_routine_enabled_data->back_log_routine_enabled == 'n') ? 'datepicker-disable-past' : 'datepicker'}} has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
                  <input type="text" id="start_date" name="start_date" class="form-control" placeholder="DD-MM-YYYY" value="{{ old('start_date') }}" autocomplete="off" data-input>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-2">
              <label for="end_date" class="form-label">End Date</label>
              <div class="form-group">
                <div class="input-group {{($back_log_routine_enabled_data->back_log_routine_enabled == 'n') ? 'datepicker-disable-past' : 'datepicker'}} end-datepicker" id="datepickerEnd">
                  <input type="text" id="end_date" name="end_date" class="form-control datepicker" placeholder="DD-MM-YYYY" value="{{ old('end_date') }}" autocomplete="off" data-input>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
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
                <label class="form-label" for="location">{{ __('adminstaticword.Location') }}</label>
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

      <input type="hidden" id="selected_periods_data" name="selected_periods_data" value="">

      <div id="timetable-matrix-container" class="mt-4 d-none">
        <div id="timetable-matrix-content"></div>
      </div>

      <div class="col-12 d-none" id="action-buttons">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          Save
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
      </div>
    </form>
  </div>
</div>
@php
    $selectedValues = old('section_id', []); 
@endphp
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
   <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script>
var page = "{{ $parent_title }}",
    ajaxUrl = "{{ $route_list }}",
    templateCount = {{ $template_count }},
    getTemplateDetailsUrl = "{{ route('timetable.getTemplateDetails') }}",
    checkExistingMappingUrl = "{{ route('ajax.checkExistingMapping') }}";
$( document ).ready(function() {
    if ($("#term_id").val()) {
        $("#term_id").trigger("change");
    }
});
</script>
<script src='{{asset(theme."assets/page/timetable_create.js?v=".RELEASE_VERSION)}}'></script>
@endsection