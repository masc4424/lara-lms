@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __("adminstaticword.MentorshipDiary") }}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('teacher.mentorship_session.index')}}">{{ __('adminstaticword.Mentorship') . ' ' . __('adminstaticword.Session') }}</a>
</li>
@endsection
@section('title', __('adminstaticword.New') . ' ' . __('adminstaticword.Session'))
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <div class="d-flex mb-2">
        @if(permissionCheck(['teacher_mentorship_session_list','All Permission']))
          <a href="{{route('teacher.mentorship_session.index')}}" class="mt-1 me-1"><i class="fas fa-arrow-left"></i></a>
        @endif
        <h4 class="card-header">{{__('adminstaticword.New')}} {{__('adminstaticword.Session')}}</h4>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <form id="validation-form" class="g-3" method="post" data-action="{{route('teacher.mentors.addSession')}}">
      {{ csrf_field() }}
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Terms') }} <span class="text-danger">*</span></label>
                <select id="term_id" name="term_id" class="form-select filter_multi select2" data-allow-clear="true" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-next-value="{{old('program_id')}}" data-placeholder="Select {{ __('adminstaticword.Terms') }}">
                  <option value="" selected>{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Terms') }}</option>
                  @foreach($term_list as $value)
                  <option @if(old('term_id') == $value->term_id) {{ 'selected' }} @endif value="{{$value->term_id}}">{{$value->term_name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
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
                <span class="switch-label px-0">Repetitions</span>
                <span class="switch-toggle-slider mx-1">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
              </label>
            </div>
          </div>
          {{-- <div class="row repetition-fields {{(old('isRepetition') === null) || (old('isRepetition') != '1') ? 'd-none' : ''}}">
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
          </div> --}}
          <div class="row">
            <div class="col-md-6 mb-2">
              <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
              <div class="form-group">
                <div class="input-group {{($back_log_routine_enabled_data->back_log_routine_enabled == 'n') ? 'datepicker-disable-past' : 'datepicker'}}  has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
                  <input type="text" id="start_date" name="start_date" class="form-control" placeholder="DD-MM-YYYY" value="{{ old('start_date') }}" autocomplete="off" data-input>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
            <div class="col-md-6 mb-2 repetition-fields {{(old('isRepetition') === null) || (old('isRepetition') != '1') ? 'd-none' : ''}}">
              <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
              <div class="form-group">
                <div class="input-group {{($back_log_routine_enabled_data->back_log_routine_enabled == 'n') ? 'datepicker-disable-past' : 'datepicker'}} end-datepicker" id="datepickerEnd">
                  <input type="text" id="end_date" name="end_date" class="form-control datepicker" placeholder="DD-MM-YYYY" value="{{ old('end_date') }}" autocomplete="off" data-input required>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md mb-md-0 non-repetition-fields {{(old('isRepetition') == '1') ? 'd-none' : ''}} form-group">
              <label for="begin_at" class="form-label">Start Time (24 Hour Format)<span class="text-danger">*</span></label>
              {{-- <div class="form-group mb-2"> --}}
                <input type="text" id="begin_at" name="begin_at" class="form-control timepicker-24" placeholder="00:00 hrs" value="{{ old('begin_at') }}">
              {{-- </div> --}}
            </div>
            <div class="col-md mb-md-0">
              <label for="duration" class="form-label">Duration (in minutes) <span class="text-danger">*</span></label>
              <div class="form-group mb-2">
                <input type="number" id="duration" name="duration" class="form-control" placeholder="60" value="60" min="1" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)">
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
                <label class="form-label" for="location">{{ __('adminstaticword.Location') }}<span class="text-danger">*</span></label>
                <select id="location" name="location" class="form-select select2"  data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Location') }}" required>
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @foreach ($venues as $val)
                  <option value="{{ $val->venue_id }}">{{ $val->name }}</option>
                  @endforeach
                </select>
            </div>
            <div class="col-md mb-md-0 mt-2 mb-3">
              <label class="form-label" for="description">{{ __('adminstaticword.Description') }}</label>
              <textarea rows="3" class="form-control" placeholder="Please provide a description (if any)"  name="description">{{ old('description') }}</textarea>
            </div>  
          </div>
        </div>
      </div>

      <div class="row ms-0 repetition-fields {{(old('isRepetition') === null) || (old('isRepetition') != '1') ? 'd-none' : ''}}" id="repetition-container">
        <div class="row repetition-item mb-3" data-key="0">
          <div class="card mt-2">
            <div class="card-body">
              <div class="row mb-2">
                <div class="col-md-12">
                  <label for="" class="form-label">Start Time (24 Hour Format)<span class="text-danger">*</span></label>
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
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit" name="create_routine" value="save">
          Save
        </button>
        @if(permissionCheck(['teacher_mentorship_session_list','All Permission']))
          <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
        @endif
      </div>
    </form>
  </div>
</div>

@endsection
@section('scripts')
<script>
  var incidentRow = "{{ route('teacher.mentors.addRepetitionRow') }}";
</script>
<script src='{{asset(theme."assets/page/teacher/mentorship_session_list.js?v=".RELEASE_VERSION)}}'></script>
@endsection