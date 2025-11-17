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
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Schedule') }} <span class="text-danger">*</span></label>
                <select id="examinationScheduleId" name="examination_schedule_id" data-id="examination_schedule_id" class="form-select select2 filter_multi" data-allow-clear="true" data-next-id="university_program_id" data-next-url="{{route('ajax.getUniversityProgramBySchedule')}}" data-next-value="university_program_id" data-placeholder="{{ __('adminstaticword.Schedule') }}">
                  <option value="">{{ __('adminstaticword.Schedule') }}</option>
                  @foreach($schedules as $value)
                  <option @if(old('examination_schedule_id') == $value->examination_schedule_id) {{ 'selected' }} @endif value="{{$value->examination_schedule_id}}">{{$value->schedule_title}}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} </label>
                <select id="university_program_id" name="university_program_id" data-id="university_program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-next-id="program_id" data-next-url="{{route('ajax.getTermCategoryByProgram')}}" data-next-value="program_id" data-placeholder="{{ __('adminstaticword.Program') }}">
                  <option value="">{{ __('adminstaticword.Program') }}</option>
                </select>
              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} </label>
                <select id="program_id" name="program_id" data-id="program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-next-id="examination_schedule_details_id" data-next-url="{{route('ajax.getsc_detailsByScheduleWithoutSlot')}}" data-next-value="examination_schedule_details_id" data-placeholder="{{ __('adminstaticword.Semester') }}">
                  <option value="">{{ __('adminstaticword.Semester') }}</option>
                </select>
              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Paper') }} {{__('adminstaticword.Name')}}</label>
                <select id="examination_schedule_details_id" name="examination_schedule_details_id" data-id="examination_schedule_details_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Name') }}">
                  <option value="">{{ __('adminstaticword.Paper') }} {{__('adminstaticword.Name')}}</option>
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
            {{-- <div class="col-md-4 mb-2">
              <label for="date" class="form-label">Start Date <span class="text-danger">*</span></label>
              <div class="form-group">
                <div class="input-group datepicker-disable-past has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
                  <input type="text" id="date" name="date" class="form-control" placeholder="DD-MM-YYYY" value="{{ old('date') }}" autocomplete="off" data-input>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div> --}}

            <div class="col-md-6 mb-2">
              <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
              <div class="form-group">
                <div class="input-group datepicker-disable-past has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
                  <input type="text" id="date" name="date" class="form-control" placeholder="DD-MM-YYYY" value="{{ old('date') }}" autocomplete="off" data-input>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>

            <div class="col-md-4 mb-2">
              <label for="start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
              <div class="form-group">
                <div class="input-group">
                  <input type="text" id="start_time" name="start_time" class="form-control timepicker" placeholder="HH:MM AM" value="{{ old('begin_at') }}">
                  <span class="input-group-text cursor-pointer" id="clearTime" data-toggle><i class="ti ti-refresh ti-sm"></i></span>
                </div>
              </div>
            </div>

            <div class="col-md-4 mb-2">
              <label for="duration" class="form-label">Max Exam Duration (in minutes) <span class="text-danger">*</span></label>
              <div class="form-group">
                <input type="number" id="duration" name="duration" class="form-control" placeholder="180" value="180">
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12">

        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit" value="save">
          Save
        </button>
        
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
      </div>
    </form>
  </div>
</div>

@endsection


@section('scripts')
<script src='{{asset(theme."assets/page/exam_routine.js")}}'></script>
@endsection