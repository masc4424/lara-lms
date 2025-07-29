@extends(view_student.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Exam Enrollment</a>
</li>
@endsection
@section('title', 'Exam Schedule Information')
@section('stylesheets')
<style>
.btn-check:checked + .btn-outline-primary, .btn-check:active + .btn-outline-primary, .btn-outline-primary:active, .btn-outline-primary.active, .btn-outline-primary.dropdown-toggle.show {
  color: #ffffff !important;
  background-color: #7367f0 !important;
  border-color: #7367f0 !important;
}
</style>
@endsection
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
    {{-- <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }} --}}
      <div class="card mt-2">
        <div class="card-body">
          <div class="col-12">
            <h6>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Information') }}</h6>
            <hr class="mt-0" />
          </div>
          <div class="row">
            <div class="col-md-4">
              <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Examination') }} <span class="text-danger">*</span></label>
              <div class="form-group mb-3">
                <select id="examination_name_id" name="examination_name_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Examination') }}" disabled>
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Title') }}</option>
                  @foreach($schedule_names as $value)
                  <option value="{{$value->examination_name_id}}" {{(isset($row) && $row->examination_name_id == $value->examination_name_id) ? 'selected' : ''}}>{{$value->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
                <input type="text" id="schedule_title" class="form-control" maxlength="150" required placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Title') }}" name="schedule_title" value="{{isset($row) ? $row->schedule_title : ''}}" disabled/>
              </div>
            </div>
            <div class="col-md-4">
              <label for="start_date" class="form-label">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.StartsOn') }} <span class="text-danger">*</span></label>
              <div class="form-group mb-3">
                <div class="input-group datepicker datepicker-disable-past has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
                  <input type="text" id="start_date" name="start_date" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->start_date)) : ''}}" autocomplete="off" data-input disabled>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <label for="end_date" class="form-label">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.EndsOn') }} <span class="text-danger">*</span></label>
              <div class="form-group mb-3">
                <div class="input-group datepicker end-datepicker" id="datepickerEnd">
                  <input type="text" id="end_date" name="end_date" class="form-control datepicker" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->end_date)) : ''}}" autocomplete="off" data-input disabled>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <label for="application_end_date" class="form-label">Application End Date <span class="text-danger">*</span></label>
              <div class="form-group mb-3">
                <div class="input-group datepicker end-datepicker" id="datepickerEnd">
                  <input type="text" id="application_end_date" name="application_end_date" class="form-control datepicker" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->application_end_date)) : ''}}" autocomplete="off" disabled data-input>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Term') }} <span class="text-danger">*</span></label>
              <div class="form-group mb-3">
                <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-success-next-id="university_program_id" data-success-next-url="{{route('ajax.getUniversityProgramByTermOrDepartment')}}" required disabled>
                  @foreach($terms as $key => $value)
                  <option value="{{ $value->term_id }}" {{(isset($row) && $row->term_id == $value->term_id) ? 'selected' : ''}}>{{ $value->term_name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
      
            <div class="col-md-4">
              <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Semester') }}</label>
              <div class="form-group mb-3">
                <select id="program_id" name="program_ids[]" class="form-select filter_data select2" data-next-id="academic_struct_id" data-next-url="{{route('ajax.getAcademicStructureByProgram')}}" data-next-value="" data-allow-clear="true" data-placeholder="" multiple disabled>
                  @if(isset($programs))
                    @foreach($programs as $program)
                    <option value="{{$program->program_id}}" {{(isset($selected_programs) && in_array($program->program_id, $selected_programs)) ? 'selected' : ''}}>{{$program->name}}</option>
                    @endforeach
                  @endif
                </select>
              </div>
            </div>
      
            <div class="col-md-4">
              <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Award') }} </label>
              <div class="form-group mb-3">
                <select id="award_id" name="award_ids[]" class="form-select select2" data-allow-clear="true" data-placeholder="" multiple disabled>
                  @foreach($award_list as $award)
                  <option value="{{$award->award_id}}" {{(isset($selected_awards) && in_array($award->award_id, $selected_awards)) ? 'selected' : ''}}>{{$award->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
      
            <div class="col-md-4">
              <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Degree_Type') }} </label>
              <div class="form-group mb-3">
                <select id="degree_type_id" name="degree_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="" disabled >
                  @foreach($degree_types as $value)
                  <option value="{{$value->degree_type_id}}" {{(isset($row) && $row->degree_type_id == $value->degree_type_id) ? 'selected' : ''}}>{{$value->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
      
            <div class="col-md-4">
              <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Program') }} </label>
              <div class="form-group mb-3">
                <select id="university_program_id" name="university_program_ids[]" class="form-select select2" data-allow-clear="true" data-placeholder="" disabled multiple>
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}</option>
                  @if(isset($university_program_list))
                    @foreach($university_program_list as $value)
                    <option value="{{$value->university_program_id}}" {{(isset($selected_university_programs) && in_array($value->university_program_id, $selected_university_programs)) ? 'selected' : ''}}>{{$value->name}}</option>
                    @endforeach
                  @endif
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <label class="form-label" for="detail">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Detail') }}</label>
              <div class="form-group mb-3">
                <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" id="detail" name="schedule_dec" disabled>{{isset($row) ? $row->schedule_dec : ''}}</textarea>
              </div>
            </div>
            <div class="col-md-4 col-sm-12 mb-3">
              <div class="form-group">
                <label for="schedule_pdf" class="form-label">Uploaded {{ __('adminstaticword.Schedule') }} File @if(!isset($row))<span class="text-danger">*</span>@endif</label>
                @if(isset($row) && $row->schedule_pdf)
                  <small class="text-muted">Current file: {{$row->schedule_pdf}}</small>
                @endif
              </div>
            </div>
            <div class="col-md-4">
              <label for="publish_date" class="form-label">{{ __('adminstaticword.Publish') }} {{ __('adminstaticword.Date') }}</label>
              <div class="form-group mb-3">
                <div class="input-group datepicker-disable-past datepicker" id="datepickerStart">
                  <input type="text" id="publish_date" name="publish_date" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) && $row->publish_date ? date('d-m-Y', strtotime($row->publish_date)) : ''}}" disabled autocomplete="off" data-input>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      {{-- <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          Next <i class="ti ti-arrow-right"></i>
        </button>
        <a href="{{route('exam_schedule')}}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
      </div> --}}
    {{-- </form> --}}
  </div>
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/student/exam_enrollment.js?v=".RELEASE_VERSION)}}'></script>
@endsection