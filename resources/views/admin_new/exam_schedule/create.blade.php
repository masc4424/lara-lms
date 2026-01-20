@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('exam_schedule')}}">{{__('adminstaticword.Exam')}} {{__('adminstaticword.Schedule')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Create').' '.$title)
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
@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-2">
      <h5 class="card-header">{{__('adminstaticword.Create')}} {{$title}}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card mt-2">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          <div class="col-12">
            <h6>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Information') }}</h6>
            <hr class="mt-0" />
          </div>
          <div class="row">
            <div class="col-md-3">
              <label class="form-label" for="is_graded">Is Graded <span class="text-danger">*</span></label>
              <div class="form-group mt-1 mb-3">
                <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                  <input type="radio" class="btn-check" name="is_graded" id="is_graded_yes" value="y" {{ old('is_graded', 'y') == 'y' ? 'checked' : '' }}>
                  <label class="btn btn-outline-primary btn-sm waves-effect" for="is_graded_yes">{{ __('adminstaticword.Yes') }}</label>
                  <input type="radio" class="btn-check" name="is_graded" id="is_graded_no" value="n" {{ old('is_graded') == 'n' ? 'checked' : '' }}>
                  <label class="btn btn-outline-primary btn-sm waves-effect" for="is_graded_no">{{ __('adminstaticword.No') }}</label>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="result_nature">Result Process Applicable for <span class="text-danger">*</span></label>
              <div class="form-group mt-1 mb-3">
                <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                  <input type="radio" class="btn-check" name="result_nature" id="regular_result" value="r" {{ old('result_nature', 'r') == 'r' ? 'checked' : '' }}>
                  <label class="btn btn-outline-primary btn-sm waves-effect" for="regular_result">Regular</label>
                  <input type="radio" class="btn-check" name="result_nature" id="custom_marks_result" value="c" {{ old('result_nature') == 'c' ? 'checked' : '' }}>
                  <label class="btn btn-outline-primary btn-sm waves-effect" for="custom_marks_result">Custom Marks</label>
                </div>
              </div>
            </div>

            <div class="col-md-3">
              <label for="academic_struct_id" class="form-label">{{ __('adminstaticword.Account') }} </label>
              <div class="form-group">
                <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</option>
                  @if(isset($academic_structure) && !empty($academic_structure))
                    @foreach($academic_structure as $strc)
                    <option value="{{$strc->academic_struct_id}}">{{$strc->name}}</option>
                    @endforeach
                  @endif
                </select>
              </div>
            </div>
            {{-- <div class="form-group col-md-4">
              <label for="formValidationName" class="form-label">{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Formate') }} <span class="text-danger">*</span></label>
              <select id="exam_paper_format" name="exam_paper_format" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Formate') }}">
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Formate') }}</option>
                <option value="ff">{{ __('adminstaticword.Fixed') }} {{ __('adminstaticword.Formate') }}</option>
                <option value="mf">{{ __('adminstaticword.Manually') }} {{ __('adminstaticword.Formate') }}</option>
              </select>
            </div> !--}}
            <div class="col-md-3">
              <div class="form-group" id="from_template">
                <label class="form-label" for="template_name">Select Template </label>
                <select id="examination_configuration_id" name="examination_configuration_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Template">
                  <option value="">Select Template</option>
                  @foreach($template_list as $key=>$value)
                  <option value="{{$value->id}}" {{ old('examination_configuration_id') == $value->id ? 'selected' : '' }}>{{$value->name}}</option>
                  @endforeach
                </select>
              </div>
						</div>
            <div class="col-md-3 position-relative z-3">
              <label for="emailBackdrop" class="form-label">
                {{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Module') }} <span class="text-danger">*</span>
              </label>
              <div class="form-group mb-3">
                <select id="examination_name_id" name="examination_name_id"
                  class="form-select select2"
                  data-allow-clear="true"
                  data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Module') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Title') }}</option>
                  {{-- @foreach($schedule_names as $value)
                    <option value="{{$value->examination_name_id}}" {{ old('examination_name_id') == $value->examination_name_id ? 'selected' : '' }}>{{$value->name}}</option>
                  @endforeach --}}
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
                <input type="text" id="schedule_title" class="form-control" maxlength="150" required placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Title') }}" name="schedule_title" value="{{ old('schedule_title') }}" />
              </div>
            </div>
            <!-- 1. Start Date -->
            {{-- Start Date --}}
            <div class="col-md-3">
              <label for="application_end_date" class="form-label">
                Schedule Starts On <span class="text-danger">*</span>
              </label>
              <div class="form-group mb-3">
                <div class="input-group datepicker datepicker-disable-past has-end-datepicker"
                    id="datepickerApplication"
                    data-enddatepicker="#datepickerStart">
                  <input type="text"
                        id="start_date"
                        name="start_date"
                        class="form-control"
                        placeholder="DD-MM-YYYY"
                        value="{{ old('start_date') }}"
                        autocomplete="off"
                        data-input>
                  <span class="input-group-text cursor-pointer" data-toggle>
                    <i class="ti ti-calendar ti-sm"></i>
                  </span>
                </div>
              </div>
            </div>

            {{-- Application End Date --}}
            <div class="col-md-3">
              <label for="application_end_date" class="form-label">
                Student Application End Date <span class="text-danger">*</span>
              </label>
              <div class="form-group mb-3">
                <div class="input-group datepicker has-end-datepicker"
                    id="datepickerStart"
                    data-startafter="#start_date"
                    data-enddatepicker="#datepickerEnd">
                  <input type="text"
                        id="application_end_date"
                        name="application_end_date"
                        class="form-control"
                        placeholder="DD-MM-YYYY"
                        value="{{ old('application_end_date') }}"
                        autocomplete="off"
                        data-input>
                  <span class="input-group-text cursor-pointer" data-toggle>
                    <i class="ti ti-calendar ti-sm"></i>
                  </span>
                </div>
              </div>
            </div>

            {{-- End Date --}}
            <div class="col-md-3">
              <label for="end_date" class="form-label">
                Schedule Ends On <span class="text-danger">*</span>
              </label>
              <div class="form-group mb-3">
                <div class="input-group datepicker"
                    id="datepickerEnd"
                    data-startafter="#application_end_date">
                  <input type="text"
                        id="end_date"
                        name="end_date"
                        class="form-control"
                        placeholder="DD-MM-YYYY"
                        value="{{ old('end_date') }}"
                        autocomplete="off"
                        data-input>
                  <span class="input-group-text cursor-pointer" data-toggle>
                    <i class="ti ti-calendar ti-sm"></i>
                  </span>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Term') }} <span class="text-danger">*</span></label>
              <div class="form-group mb-3">
                <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Term') }}" required>
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Term') }}</option>
                  @foreach($terms as $key => $value)
                  <option value="{{ $value->term_id }}" {{ old('term_id') == $value->term_id ? 'selected' : '' }}>{{ $value->term_name }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-3">
              <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Semester') }}</label>
              <div class="form-group mb-3">
                <select id="program_id" name="program_ids[]" class="form-select filter_data select2" data-next-id="university_program_id" data-next-url="{{route('ajax.getUniversityProgramBySemester')}}" data-next-value="" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}" multiple>
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}</option>
                  @foreach($programs as $value)
                  <option value="{{$value->program_id}}" {{ (collect(old('program_ids'))->contains($value->program_id)) ? 'selected':'' }}>{{$value->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>


            <!-- <div class="col-md-4">
              <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Award') }} </label>
              <div class="form-group mb-3">
                <select id="award_id" name="award_ids[]" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Award') }}" multiple>                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Award') }}</option>
                  @foreach($award_list as $award)
                  <option value="{{$award->award_id}}">{{$award->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>

             <div class="col-md-4">
              <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Degree_Type') }} </label>
              <div class="form-group mb-3">
                <select id="degree_type_id" name="degree_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Degree_Type') }}" >
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Degree_Type') }}</option>
                  @foreach($degree_types as $value)
                  <option value="{{$value->degree_type_id}}">{{$value->name}}</option>
                  @endforeach
                </select>
              </div>
            </div> -->
        
            <div class="col-md-3">
              <label for="university_program_id" class="form-label">
                {{ __('adminstaticword.Program') }}
              </label>
              <div class="form-group mb-3">
                <select id="university_program_id" name="university_program_ids[]" class="form-select select2" multiple="multiple" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}" aria-label="{{ __('adminstaticword.Program') }}">
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}</option>
                  @foreach($university_program_list as $value)
                  <option value="{{$value->university_program_id}}" {{ (collect(old('university_program_ids'))->contains($value->university_program_id)) ? 'selected':'' }}>{{$value->name}} ({{$value->code}})</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-3">
              <label for="final_role_of_paper_checker" class="form-label">{{ __('adminstaticword.final_role_of_paper_checker') }} <span class="text-danger">*</span></label>
              <div class="form-group mb-3">
                <select id="final_role_of_paper_checker" name="final_role_of_paper_checker" class="form-select select2" data-placeholder="{{ __('adminstaticword.Select') }}" aria-label="{{ __('adminstaticword.final_role_of_paper_checker') }}" required>
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  <option value="1">{{ __('adminstaticword.Evaluator') }}</option>
                  <option value="2">{{ __('adminstaticword.scrutinizer') }}</option>
                  <option value="3">{{ __("adminstaticword.hoe") }}</option>   
                </select>
              </div>
            </div>

            <div class="col-md-12">
              <label class="form-label" for="detail">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Detail') }}</label>
              <div class="form-group mb-3">
                <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" id="detail" name="schedule_dec"></textarea>
              </div>
            </div>
            <div class="col-md-4 col-sm-12 mb-3">
              <div class="form-group">
                <label for="schedule_pdf" class="form-label">Upload {{ __('adminstaticword.Schedule') }} File </label>
                <div class="input-group">
                  <input type="file" class="form-control" id="schedule_pdf" name="schedule_pdf" accept="application/pdf, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document, application/vnd.ms-excel, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, .png, .jpg, .jpeg" aria-describedby="inputGroupFileAddon04" aria-label="Upload">
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <label for="publish_date" class="form-label">{{ __('adminstaticword.Publish') }} {{ __('adminstaticword.Date') }} </label>
              <div class="form-group mb-3">
                <div class="input-group datepicker-disable-past datepicker" id="datepickerStart">
                  <input type="text" id="publish_date" name="publish_date" class="form-control" placeholder="DD-MM-YYYY" value="{{ old('publish_date') }}" autocomplete="off" data-input>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      @if(permissionCheck(['exam_reschedule','All Permission']))
      <div class="card mt-2">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          <div class="col-12">
            <h6>{{ __('adminstaticword.Reschedule') }} {{ __('adminstaticword.Exam') }}</h6>
            <hr class="mt-0" />
          </div>
          <div class="row">
            <div class="col-md-6">
              <label class="form-label" for="detail">Do you want to reshedule an exam ?</label>
              <div class="form-group mt-1 mb-3">
                <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                  <input type="radio" class="btn-check" name="is_modified_schedule" id="is_modified_schedule0" value="y">
                  <label class="btn btn-outline-primary btn-sm waves-effect" for="is_modified_schedule0">{{ __('adminstaticword.Yes') }}</label>
                  <input type="radio" class="btn-check" name="is_modified_schedule" id="is_modified_schedule1" value="n" checked>
                  <label class="btn btn-outline-primary btn-sm waves-effect" for="is_modified_schedule1">{{ __('adminstaticword.No') }}</label>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="detail">{{ __('adminstaticword.Previous') }} {{ __('adminstaticword.Schedule') }}</label>
              <div class="form-group mb-3">
                <select id="modified_schedule_id" name="modified_schedule_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Schedule') }}" disabled>
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Schedule') }}</option>
                  @foreach($schedules as $value)
                  <option value="{{$value->examination_schedule_id}}">{{$value->schedule_title}}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <label class="form-label" for="detail">Is enrollment application completion allowed with rejected courses?</label>
              <div class="form-group mt-1 mb-3">
                <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                  <input type="radio" class="btn-check" name="is_rejected_application_completion_allow" id="is_rejected_application_completion_allow0" value="y">
                  <label class="btn btn-outline-primary btn-sm waves-effect" for="is_rejected_application_completion_allow0">{{ __('adminstaticword.Yes') }}</label>
                  <input type="radio" class="btn-check" name="is_rejected_application_completion_allow" id="is_rejected_application_completion_allow1" value="n" checked>
                  <label class="btn btn-outline-primary btn-sm waves-effect" for="is_rejected_application_completion_allow1">{{ __('adminstaticword.No') }}</label>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endif
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          Next <i class="ti ti-arrow-right"></i>
        </button>
        <a href="{{route('exam_schedule')}}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
@section('scripts')
<script>
  var exam_module = "{{ route('exam_schedule.get-exam-modules') }}";
</script>
<script src='{{asset(theme."assets/page/exam_schedule.js?v=".time())}}'></script>
@endsection