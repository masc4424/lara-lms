@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('development_mode.api_configuration') }}">Api Configuration</a> 
</li>
<li class="breadcrumb-item">
  <a href="{{ route('development_mode.viewLogdata',[$breadcrumbs->module_name,$breadcrumbs->api_import_header_id]) }}">{{$parent_title}}</a>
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
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Routine Category </label>
                <select id="category_id" name="category_id" class="form-select filter_multi select2" data-allow-clear="true" data-next-id="" data-next-url="" data-next-value="{{old('category_id')}}" data-placeholder="Select Routine Categories">
                  <option value="" selected>{{ __('adminstaticword.Select') }} Category</option>
                  @foreach($categories as $value)
                  <option @if(old('category_id') == $value->erp_id || $row->c8 == $value->erp_id) {{ 'selected' }} @endif value="{{$value->erp_id}}">{{$value->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Terms') }} <span class="text-danger">*</span></label>
                <select id="term_id" name="term_id" class="form-select filter_multi select2" data-allow-clear="true" data-next-id="program_id" data-next-url="{{route('ajax.getErpProgramListByTerm')}}" data-next-value="{{$row->c9}}" data-success-next-id="course_id" data-success-next-url="{{route('ajax.getErpCourseListByTermProgram')}}" data-success-next-value="{{$row->c2}}" data-placeholder="Select {{ __('adminstaticword.Terms') }}">
                  <option value="" selected>{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Terms') }}</option>
                  @foreach($term_list as $value)
                  <option @if(old('term_id') == $value->erp_id || $term_erp_id == $value->erp_id) {{ 'selected' }} @endif value="{{$value->erp_id}}">{{$value->term_name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} </label>
                <select id="program_id" name="program_id" class="form-select filter_multi select2" data-next-id="course_id" data-next-url="{{route('ajax.getErpCourseListByTermProgram')}}" data-next-value="{{$row->c2}}" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Semester') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}</option>
                  @if($row->semester_name)
                  <option value="{{$row->c9}}">{{ $row->semester_name }}</option>
                  @endif                  
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} <span class="text-danger">*</span></label>
                <select id="course_id" name="course_id" class="form-select filter_multi select2"  data-next-id="section_id" data-next-url="{{route('ajax.getErpSectionListByCourse')}}" data-next-value="{{$sections}}" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Course') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}</option>
                  @if($row->course_name)
                  <option value="{{$row->c2}}">{{ $row->course_name }}</option>
                  @endif
                </select>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-8">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Section') }} <span class="text-danger">*</span></label>
                <select id="section_id" name="section_id[]" class="form-select filter_multi select2" data-next-id="instructor_id" data-next-url="{{route('ajax.getErpTeacherBySections')}}" data-next-value="{{$row->c3}}" data-allow-clear="false" data-placeholder="Select {{ __('adminstaticword.Section') }}" multiple>                
                  <option value="">{{ __('adminstaticword.Section') }}</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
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
                  <input class="form-check-input" type="radio" name="class_mode" id="offline" value="off" {{ ($row->c10 == 'off') ? 'checked' : '' }}>
                  <label class="form-check-label" for="offline">Offline</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="class_mode" id="online" value="on" {{($row->c10 == 'on') ? 'checked' : ''}} >
                  <label class="form-check-label" for="online">Online</label>
                </div>
              </div>
            </div>


            <div class="col-md-4 online-fields {{($row->c10 == 'on') ? '' : 'd-none'}}">
              <div class="form-group form-control">
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="online_platform" id="inlineRadio1" value="1" {{($row->c11 == '1' || $row->c11 === null) ? 'checked' : ''}}>
                  <label class="form-check-label" for="inlineRadio1">Zoom</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="online_platform" id="inlineRadio2" value="3"  {{($row->c11 == '3') ? 'checked' : ''}}>
                  <label class="form-check-label" for="inlineRadio2">Custom</label>
                </div>
              </div>
            </div>
          </div>

          <div class="row repetition-fields mt-2">
            @foreach($weekdays as $key => $weekday)
            <div class="col-md mb-md-0">
              <div class="form-check custom-option custom-option-icon mb-2">
                <label class="form-check-label custom-option-content" for="customCheckboxIcon{{$key}}">
                  <span class="custom-option-body">
                    <span class="custom-option-title"> {{ucfirst($key)}} </span>
                  </span>
                  <input class="form-check-input repetition_week" type="checkbox" name="{{$key}}" value="y" id="customCheckboxIcon{{$key}}" @if($key == $weekday) checked="checked" @endif>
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
                  <input type="text" id="start_date" name="start_date" class="form-control" placeholder="DD-MM-YYYY" value="{{$row->c4}}" autocomplete="off" data-input>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
            <div class="col-md-6 mb-2 repetition-fields">
              <label for="end_date" class="form-label">End Date</label>
              <div class="form-group">
                <div class="input-group datepicker-disable-past end-datepicker" id="datepickerEnd">
                  <input type="text" id="end_date" name="end_date" class="form-control datepicker" placeholder="DD-MM-YYYY" value="{{$row->c5}}" autocomplete="off" data-input>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md mb-md-0">
              <label for="begin_at" class="form-label">Start Time <span class="text-danger">*</span></label>
              <div class="form-group mb-2">
                <input type="text" id="begin_at" name="begin_at" class="form-control timepicker" placeholder="HH:MM AM" value="{{$row->c6}}">
              </div>
            </div>
            <div class="col-md mb-md-0">
              <label for="duration" class="form-label">Duration (in minutes) <span class="text-danger">*</span></label>
              <div class="form-group mb-2">
                <input type="number" id="duration" name="duration" class="form-control" placeholder="60" value="{{$row->c7}}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)">
              </div>
            </div>
          </div>

          <div class="row custom-platform {{($row->c11 != '3' || $row->c10 == 'off') ? 'd-none' : ''}}">
            <div class="col-md mb-md-0 mb-2">
              <label for="duration" class="form-label">{{ __('adminstaticword.class_joining_link') }} <span class="text-danger">*</span></label>
              <div class="form-group">
                <input type="text" id="class_joining_link" name="class_joining_link" class="form-control" value="{{ old('class_joining_link') }}">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-md-0 mt-2 mb-3 offline-fields {{($row->c10 == 'on') ? 'd-none' : ''}}">
              <label class="form-label" for="location">{{ __('adminstaticword.Location') }}</label>
              <select id="location" name="location" class="form-select select2"  data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Location') }}">
                <option value="">{{ __('adminstaticword.Select') }}</option>
                @foreach ($venues as $val)
                <option value="{{ $val->venue_id }}" {{($val->erp_id == $row->c13) ? "selected" : "" }}>{{ $val->name }}</option>
                @endforeach
              </select>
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
<script src='{{asset(theme."assets/page/routine.js?v=".time())}}'></script>
@endsection