@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <span class="text-black">{{ __("adminstaticword.Post") }} {{ __("adminstaticword.Examination") }}</span>
</li>
<li class="breadcrumb-item">
  <a href="{{route('top_sheet')}}">{{ __("adminstaticword.TopSheet") }}</a>
</li>
@endsection
@section('title', __('adminstaticword.TopSheet') . ' ' . __('adminstaticword.Details'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
@endsection
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Success!</strong> {{ Session::get('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    @php Session::forget('success'); @endphp
</div>
@endif

@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Error!</strong> {{ Session::get('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    @php Session::forget('error'); @endphp
</div>
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-sm-start align-items-center flex-md-row flex-column gap-1 mb-3">
      <a href="{{route('top_sheet')}}">
        <i class="ti ti-arrow-left text-muted"></i>
      </a>

      <div class="d-flex flex-column">
        <h4 class="card-header mb-0">
          {{ __("adminstaticword.TopSheet") }} {{ __("adminstaticword.Details") }} {{ __("adminstaticword.Of") }}
          {{ $top_sheet->course_name }} ({{ $top_sheet->course_code }})
        </h4>
        <small class="text-muted fs-6 mt-1">{{ $top_sheet->schedule_title }}</small>
      </div>
    </div>
  </div>
</div>
<div class="row g-2 mb-3">
  <div class="accordion" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          {{ __("adminstaticword.TopSheet") }} {{ __("adminstaticword.Details") }}
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center">
            <div class="card-body">
              <div class="text-center">
                <span class="badge bg-label-primary me-2">{{ __("adminstaticword.No") }} {{ __("adminstaticword.Of") }} {{ __("adminstaticword.Present") }} {{ __("adminstaticword.Student") }}: {{ $present_count }}</span>
                <span class="badge bg-label-warning me-2">{{ __("adminstaticword.No") }} {{ __("adminstaticword.Of") }} {{ __("adminstaticword.Absent") }} {{ __("adminstaticword.Student") }}: {{ $absent_count }}</span>
                <span class="badge bg-label-success me-2">{{ __("adminstaticword.TopSheet") }} {{ __("adminstaticword.Track") }} {{ __("adminstaticword.Status") }}: Completed</span>
                <span class="badge bg-label-info">{{ __("adminstaticword.Last") }} {{ __("adminstaticword.Modification") }} {{ __('adminstaticword.Date') }}: {{ $top_sheet->updated_at ? $top_sheet->updated_at->format('d/m/Y') : 'N/A' }}</span>
              </div>
              <hr>

              <!-- Evaluation Details -->
              <div class="update-section card p-3 mb-4 shadow-sm">
                <input type="hidden" name="top_sheet_details_id" value="{{ $top_sheet->top_sheet_details_id }}">
                <input type="hidden" name="section_type" value="evaluation">


                <h5 class="mb-3">{{ __("adminstaticword.Evaluation") }} {{ __("adminstaticword.Details") }}</h5>
                <p><strong>{{ __('adminstaticword.Evaluator') }}:</strong> {{ $top_sheet->evaluator_name }}{{ $top_sheet->evaluator_email ? ' (' . $top_sheet->evaluator_email . ')' : '' }}</p>           
                <div class="row g-3 mb-4">
                  <div class="col-md-3">
                    <label class="form-label">{{ __('adminstaticword.Evaluation') }} {{ __('adminstaticword.receipt') }} {{ __('adminstaticword.Date') }}</label>
                    <div class="form-group"> 
                      <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd"> 
                        <input type="text" id="evaluator_recept_date" name="evaluator_recept_date" class="form-control" value="{{ (isset($top_sheet) && !is_null($top_sheet->evaluator_recept_date)) ? \Carbon\Carbon::parse($top_sheet->evaluator_recept_date)->format('d-m-Y H:i') : '' }}" placeholder="DD-MM-YYYY HH:MM" autocomplete="off" data-input> 
                        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">{{ __('adminstaticword.Evaluation') }} {{ __('adminstaticword.Submit') }} {{ __('adminstaticword.Date') }}</label>
                    <div class="form-group"> 
                      <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd"> 
                        <input type="text" id="evaluator_submition_date" name="evaluator_submition_date" class="form-control" value="{{ (isset($top_sheet) && !is_null($top_sheet->evaluator_submition_date)) ? \Carbon\Carbon::parse($top_sheet->evaluator_submition_date)->format('d-m-Y H:i') : '' }}" placeholder="DD-MM-YYYY HH:MM" autocomplete="off" data-input> 
                        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                      </div> 
                    </div>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">{{ __('adminstaticword.Evaluation') }} {{ __('adminstaticword.return') }} {{ __('adminstaticword.Date') }}</label>
                    <div class="form-group"> 
                      <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd"> 
                        <input type="text" id="evaluator_reback_date" name="evaluator_reback_date" class="form-control" value="{{ (isset($top_sheet) && !is_null($top_sheet->evaluator_reback_date)) ? \Carbon\Carbon::parse($top_sheet->evaluator_reback_date)->format('d-m-Y H:i') : '' }}" placeholder="DD-MM-YYYY HH:MM" autocomplete="off" data-input> 
                        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">{{ __('adminstaticword.Evaluation') }} {{ __('adminstaticword.Status') }}</label>
                    <select id="evaluation_status" class="form-select select2 filter_data" name="evaluation_status" data-placeholder="{{__('adminstaticword.Select')}} {{ __('adminstaticword.Evaluation') }} {{ __('adminstaticword.Status') }}">
                      <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Evaluation') }} {{ __('adminstaticword.Status') }}</option>
                      {{-- <option value="a" {{ (isset($top_sheet) && $top_sheet->evaluation_status == 'a') ? 'selected' : '' }}>{{ __('adminstaticword.Received') }}</option> --}}
                      <option value="r" {{ (isset($top_sheet) && $top_sheet->evaluation_status == 'r') ? 'selected' : '' }}>{{ __('adminstaticword.Received') }} / {{ __('adminstaticword.Accepted') }}</option>
                      <option value="s" {{ (isset($top_sheet) && $top_sheet->evaluation_status == 's') ? 'selected' : '' }}>{{ __('adminstaticword.Submitted') }}</option>
                      <option value="rb" {{ (isset($top_sheet) && $top_sheet->evaluation_status == 'rb') ? 'selected' : '' }}>{{ __('adminstaticword.returned') }}</option>
                    </select>
                  </div>

                  <div class="text-center mt-3">
                    <button type="submit" class="btn btn-primary update-detail-btn" data-id="{{ $top_sheet->top_sheet_details_id }}">{{ __('adminstaticword.Update') }}</button>
                  </div>
                </div>
              </div>
              <hr>

              <!-- Scrutiny Details -->
              <div class="update-section card p-3 mb-4 shadow-sm">
                <input type="hidden" name="top_sheet_details_id" value="{{ $top_sheet->top_sheet_details_id }}">
                <input type="hidden" name="section_type" value="scrutiny">

                <h5 class="mb-3">{{ __("adminstaticword.scrutiny") }} {{ __("adminstaticword.Details") }}</h5>
                <p><strong>{{ __('adminstaticword.scrutinizer') }}:</strong> {{ $top_sheet->scrutinizer_name }}{{ $top_sheet->scrutinizer_email ? ' (' . $top_sheet->scrutinizer_email . ')' : '' }}</p>
                <div class="row g-3 mb-4">
                  <div class="col-md-3">
                    <label class="form-label">{{ __('adminstaticword.scrutiny') }} {{ __('adminstaticword.receipt') }} {{ __('adminstaticword.Date') }}</label>
                    <div class="form-group"> 
                      <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd"> 
                        <input type="text" id="scrutinizer_recept_date" name="scrutinizer_recept_date" class="form-control" value="{{ (isset($top_sheet) && !is_null($top_sheet->scrutinizer_recept_date)) ? \Carbon\Carbon::parse($top_sheet->scrutinizer_recept_date)->format('d-m-Y H:i') : '' }}" placeholder="DD-MM-YYYY HH:MM" autocomplete="off" data-input> 
                        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">{{ __('adminstaticword.scrutiny') }} {{ __('adminstaticword.Submit') }} {{ __('adminstaticword.Date') }}</label>
                    <div class="form-group"> 
                      <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd"> 
                        <input type="text" id="scrutinizer_submition_date" name="scrutinizer_submition_date" class="form-control" value="{{ (isset($top_sheet) && !is_null($top_sheet->scrutinizer_submition_date)) ? \Carbon\Carbon::parse($top_sheet->scrutinizer_submition_date)->format('d-m-Y H:i') : '' }}" placeholder="DD-MM-YYYY HH:MM" autocomplete="off" data-input> 
                        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">{{ __('adminstaticword.scrutiny') }} {{ __('adminstaticword.return') }} {{ __('adminstaticword.Date') }}</label>
                    <div class="form-group"> 
                      <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd"> 
                        <input type="text" id="scrutinizer_reback_date" name="scrutinizer_reback_date" class="form-control" value="{{ (isset($top_sheet) && !is_null($top_sheet->scrutinizer_reback_date)) ? \Carbon\Carbon::parse($top_sheet->scrutinizer_reback_date)->format('d-m-Y H:i') : '' }}" placeholder="DD-MM-YYYY HH:MM" autocomplete="off" data-input> 
                        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">{{ __('adminstaticword.scrutiny') }} {{ __('adminstaticword.Status') }}</label>
                    <select id="scrutinizer_status" class="form-select select2 filter_data" name="scrutinizer_status" data-placeholder="{{__('adminstaticword.Select')}} {{ __('adminstaticword.scrutiny') }} {{ __('adminstaticword.Status') }}">
                      <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.scrutiny') }} {{ __('adminstaticword.Status') }}</option>
                      {{-- <option value="a" {{ (isset($top_sheet) && $top_sheet->evaluation_status == 'a') ? 'selected' : '' }}>{{ __('adminstaticword.Received') }}</option> --}}
                      <option value="r" {{ (isset($top_sheet) && $top_sheet->evaluation_status == 'r') ? 'selected' : '' }}>{{ __('adminstaticword.Received') }} / {{ __('adminstaticword.Accepted') }}</option>
                      <option value="s" {{ (isset($top_sheet) && $top_sheet->evaluation_status == 's') ? 'selected' : '' }}>{{ __('adminstaticword.Submitted') }}</option>
                      <option value="rb" {{ (isset($top_sheet) && $top_sheet->evaluation_status == 'rb') ? 'selected' : '' }}>{{ __('adminstaticword.returned') }}</option>
                    </select>
                  </div>

                  <div class="text-center mt-3">
                    <button type="submit" class="btn btn-primary update-detail-btn" data-id="{{ $top_sheet->top_sheet_details_id }}" 
                      @if(!$evaluation_details_completed) disabled data-bs-toggle="tooltip" title="Complete Evaluation Details first" @endif>
                      {{ __('adminstaticword.Update') }}
                    </button>
                  </div>
                </div>
              </div>
              <hr>

              <!-- Head Examiner Details -->
              <div class="update-section card p-3 mb-4 shadow-sm">
                <input type="hidden" name="top_sheet_details_id" value="{{ $top_sheet->top_sheet_details_id }}">
                <input type="hidden" name="section_type" value="hoe">

                <h5 class="mb-3">{{ __("adminstaticword.hoe") }} {{ __("adminstaticword.Details") }}</h5>
                <p><strong>{{ __('adminstaticword.hoe') }}:</strong> {{ $top_sheet->head_examiner_name }}{{ $top_sheet->head_examiner_email ? ' (' . $top_sheet->head_examiner_email . ')' : '' }}</p>
                <div class="row g-3 mb-4">
                  <div class="col-md-3">
                    <label class="form-label">{{ __('adminstaticword.hoe') }} {{ __('adminstaticword.receipt') }} {{ __('adminstaticword.Date') }}</label>
                    <div class="form-group"> 
                      <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd"> 
                        <input type="text" id="head_examiner_recept_date" name="head_examiner_recept_date" class="form-control" value="{{ (isset($top_sheet) && !is_null($top_sheet->head_examiner_recept_date)) ? \Carbon\Carbon::parse($top_sheet->head_examiner_recept_date)->format('d-m-Y H:i') : '' }}" placeholder="DD-MM-YYYY HH:MM" autocomplete="off" data-input> 
                        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">{{ __('adminstaticword.hoe') }} {{ __('adminstaticword.Submit') }} {{ __('adminstaticword.Date') }}</label>
                    <div class="form-group"> 
                      <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd"> 
                        <input type="text" id="head_examiner_submition_date" name="head_examiner_submition_date" class="form-control" value="{{ (isset($top_sheet) && !is_null($top_sheet->head_examiner_submition_date)) ? \Carbon\Carbon::parse($top_sheet->head_examiner_submition_date)->format('d-m-Y H:i') : '' }}" placeholder="DD-MM-YYYY HH:MM" autocomplete="off" data-input> 
                        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">{{ __('adminstaticword.hoe') }} {{ __('adminstaticword.return') }} {{ __('adminstaticword.Date') }}</label>
                    <div class="form-group"> 
                      <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd"> 
                        <input type="text" id="head_examiner_reback_date" name="head_examiner_reback_date" class="form-control" value="{{ (isset($top_sheet) && !is_null($top_sheet->head_examiner_reback_date)) ? \Carbon\Carbon::parse($top_sheet->head_examiner_reback_date)->format('d-m-Y H:i') : '' }}" placeholder="DD-MM-YYYY HH:MM" autocomplete="off" data-input> 
                        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">{{ __('adminstaticword.hoe') }} {{ __('adminstaticword.Status') }}</label>
                    <select id="head_examiner_status" class="form-select select2 filter_data" name="head_examiner_status" data-placeholder="{{__('adminstaticword.Select')}} {{ __('adminstaticword.hoe') }} {{ __('adminstaticword.Status') }}">
                      <option value="">{{__('adminstaticword.Select')}} {{ __('adminstaticword.hoe') }} {{ __('adminstaticword.Status') }}</option>
                      {{-- <option value="a" {{ (isset($top_sheet) && $top_sheet->evaluation_status == 'a') ? 'selected' : '' }}>{{ __('adminstaticword.Received') }}</option> --}}
                      <option value="r" {{ (isset($top_sheet) && $top_sheet->evaluation_status == 'r') ? 'selected' : '' }}>{{ __('adminstaticword.Received') }} / {{ __('adminstaticword.Accepted') }}</option>
                      <option value="s" {{ (isset($top_sheet) && $top_sheet->evaluation_status == 's') ? 'selected' : '' }}>{{ __('adminstaticword.Submitted') }}</option>
                      <option value="rb" {{ (isset($top_sheet) && $top_sheet->evaluation_status == 'rb') ? 'selected' : '' }}>{{ __('adminstaticword.returned') }}</option>
                    </select>
                  </div>

                  <div class="text-center mt-3">
                    <button type="submit" class="btn btn-primary update-detail-btn" data-id="{{ $top_sheet->top_sheet_details_id }}" 
                      @if(!$scrutiny_details_completed) disabled data-bs-toggle="tooltip" title="Complete Scrutiny Details first" @endif>
                      {{ __('adminstaticword.Update') }}
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{route('top_sheet.view',[$top_sheet_details_id])}}" data-page="{{__('adminstaticword.Student')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }} </th>
          <th>{{ __('adminstaticword.Attendance') }} {{ __('adminstaticword.Status') }}</th>
          <th >{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/pickr/pickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  var updateDetails = "{{ route('top_sheet.updateDetail') }}";
</script>
<script src='{{ asset(theme."assets/page/top_sheet_view.js?v=".RELEASE_VERSION) }}'></script>
@endsection
