@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <span class="text-black">{{ __("adminstaticword.Post") }} {{ __("adminstaticword.Examination") }}</span>
</li>
<li class="breadcrumb-item">
  <a href="{{route('top_sheet')}}">{{ __("adminstaticword.TopSheet") }}</a>
</li>
@endsection
@section('title', __('adminstaticword.TopSheet') . ' ' . __('adminstaticword.details'))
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
@php
  $finalRole = (int) ($top_sheet->final_role_of_paper_checker ?? 1);

  $showEvaluation   = $finalRole >= 1;
  $showScrutiny     = $finalRole >= 2;
  $showHeadExaminer = $finalRole >= 3;
@endphp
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
                <span class="badge bg-label-primary me-2">{{ __("adminstaticword.No") }} {{ __("adminstaticword.Of") }} {{ __("adminstaticword.Present") }} {{ __("adminstaticword.Student") }}: {{ $top_sheet->top_sheet_type === 'rv' ? $top_sheet->number_of_student : $present_count }}</span>
                <span class="badge bg-label-warning me-2">{{ __("adminstaticword.No") }} {{ __("adminstaticword.Of") }} {{ __("adminstaticword.Absent") }} {{ __("adminstaticword.Student") }}: {{ $absent_count }}</span>
                <span class="badge bg-label-success me-2">{{ __("adminstaticword.TopSheet") }} {{ __("adminstaticword.Track") }} {{ __("adminstaticword.Status") }}: Completed</span>
                <span class="badge bg-label-info">{{ __("adminstaticword.Last") }} {{ __("adminstaticword.Modification") }} {{ __('adminstaticword.Date') }}: {{ $top_sheet->updated_at ? $top_sheet->updated_at->format('d/m/Y') : 'N/A' }}</span>
              </div>
              <hr>
              @if($showEvaluation && $top_sheet->top_sheet_type !== 'rv')
                <!-- Evaluation Details -->
                <div class="update-section card p-3 mb-4 shadow-sm">
                  <input type="hidden" name="top_sheet_details_id" value="{{ $top_sheet->top_sheet_details_id }}">
                  <input type="hidden" name="section_type" value="evaluation">

                  <h5 class="mb-3">{{ __("adminstaticword.Evaluation") }} {{ __("adminstaticword.Details") }}</h5>
                  @php
                    $showEvaluation = [];
                    $startShowing = false;

                    foreach($top_sheet_list as $sheet) {
                      if (!$startShowing && (is_null($sheet->evaluator) || !is_null($sheet->evaluator))) {
                        $startShowing = true;
                      }

                      if ($startShowing) {
                        $showEvaluation[] = $sheet;
                        if ($sheet->evaluation_status == 's' && !empty($sheet->evaluator_submition_date)) {
                          break;
                        }
                      }
                    }
                  @endphp

                  @foreach ($showEvaluation as $sheet)
                    @if (!$loop->first)
                      <hr class="my-4">
                    @endif
                    @php
                      $disabled = $sheet->is_active == 'n' ? 'disabled' : '';  
                      $evaluation_disabled = $sheet->evaluator ? '' : 'disabled';
                      $enable_received_and_expected = ($sheet->evaluation_status == 'r') ? '' : 'disabled';
                      $enable_submitted = ($sheet->evaluation_status == 's' && !empty($sheet->evaluator_recept_date)) ? '' : 'disabled';
                      $enable_return = ($sheet->evaluation_status == 'rb' && !empty($sheet->evaluator_recept_date) && empty($sheet->evaluator_submition_date)) ? '' : 'disabled';
                      $row_disabled = ($sheet->evaluation_status == 's' && !empty($sheet->evaluator_submition_date)) ? 'disabled' : '';
                    @endphp
                    <div class="evaluator">
                      <div class="row mb-3">
                        <div class="col-md-6 d-flex align-items-center">
                          <p class="mb-0"><strong>{{ __('adminstaticword.Evaluator') }}: </strong>{{ $sheet->evaluator_name }} {{ $sheet->evaluator_email ? ' (' . $sheet->evaluator_email . ')' : '' }}</p>
                          @if(!$sheet->evaluator && $sheet->evaluation_status == 'i')
                            <a href="javascript:void(0);" class="form-open ms-2" data-action="{{ route('top_sheet.add_evaluator', $sheet->top_sheet_details_id) }}" data-title="{{ __('adminstaticword.Add') }} {{ __('adminstaticword.Evaluator') }}">
                              <i class="ti ti-plus text-primary"></i>
                            </a>
                          @else
                            @if($sheet->evaluator && $sheet->evaluation_status == 'i')
                              <a href="javascript:void(0);" class="form-open ms-2" data-action="{{ route('top_sheet.add_evaluator', $sheet->top_sheet_details_id) }}" data-title="{{ __('adminstaticword.Edit') }} {{ __('adminstaticword.Evaluator') }}">
                                <i class="ti ti-edit text-primary"></i>
                              </a>
                            @endif
                          @endif
                        </div>

                        <div class="col-md-6">
                          <div class="d-flex align-items-center"> 
                            <p class="mb-0 w-50"><strong>{{ __('adminstaticword.Evaluation') }} {{ __('adminstaticword.Status') }}</strong></p>
                            <select id="evaluation_status_{{ $sheet->top_sheet_details_id }}" class="form-select select2 filter_data" name="evaluation_status" {{ $evaluation_disabled }} {{ $disabled }} {{ $row_disabled }} data-placeholder="{{__('adminstaticword.Select')}} {{ __('adminstaticword.Evaluation') }} {{ __('adminstaticword.Status') }}">  
                              <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Status') }}</option>
                              <option value="r" {{ (isset($sheet) && $sheet->evaluation_status == 'r') ? 'selected' : '' }}>{{ __('adminstaticword.Accepted') }}</option>
                              <option value="s" {{ (isset($sheet) && $sheet->evaluation_status == 's') ? 'selected' : '' }}>{{ __('adminstaticword.Submitted') }}</option>
                              <option value="rb" {{ (isset($sheet) && $sheet->evaluation_status == 'rb') ? 'selected' : '' }}>{{ __('adminstaticword.returned') }}</option>
                            </select>
                          </div>
                        </div>
                      </div>

                      <div class="row g-3 mb-4">
                        <div class="col-md-3">
                          <label class="form-label">{{ __('adminstaticword.Received') }} {{ __('adminstaticword.Date') }}</label>
                          <div class="form-group"> 
                            <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerRecept_{{ $sheet->top_sheet_details_id }}" data-enddatetimepicker="#dateTimePickerEnd"> 
                              <input type="text" id="evaluator_recept_date_{{ $sheet->top_sheet_details_id }}" name="evaluator_recept_date" class="form-control" {{ $enable_received_and_expected }} {{ $disabled }} {{ $row_disabled }} value="{{ (isset($sheet) && !is_null($sheet->evaluator_recept_date)) ? \Carbon\Carbon::parse($sheet->evaluator_recept_date)->format('d-m-Y H:i') : '' }}" placeholder="dd-mm-yyyy hh:mm" autocomplete="off" data-input> 
                              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                            </div>
                          </div>
                        </div>

                        <div class="col-md-3">
                          <label class="form-label">{{ __('adminstaticword.Expected') }} {{ __('adminstaticword.Submit') }} {{ __('adminstaticword.Date') }}</label>
                          <div class="form-group"> 
                            <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerExpected_{{ $sheet->top_sheet_details_id }}" data-enddatetimepicker="#dateTimePickerEnd"> 
                              <input type="text" id="evaluator_expected_submition_date_{{ $sheet->top_sheet_details_id }}" name="evaluator_expected_submition_date" class="form-control" {{ $enable_received_and_expected }} {{ $disabled }} {{ $row_disabled }} value="{{ (isset($sheet) && !is_null($sheet->evaluator_expected_submition_date)) ? \Carbon\Carbon::parse($sheet->evaluator_expected_submition_date)->format('d-m-Y H:i') : '' }}" placeholder="dd-mm-yyyy hh:mm" autocomplete="off" data-input> 
                              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                            </div>
                          </div>
                        </div>

                        <div class="col-md-3">
                          <label class="form-label">{{ __('adminstaticword.Submitted') }} {{ __('adminstaticword.Date') }}</label>
                          <div class="form-group"> 
                            <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerSubmitted_{{ $sheet->top_sheet_details_id }}" data-enddatetimepicker="#dateTimePickerEnd"> 
                              <input type="text" id="evaluator_submition_date_{{ $sheet->top_sheet_details_id }}" name="evaluator_submition_date" class="form-control" {{ $enable_submitted }} {{ $disabled }} {{ $row_disabled }} value="{{ (isset($sheet) && !is_null($sheet->evaluator_submition_date)) ? \Carbon\Carbon::parse($sheet->evaluator_submition_date)->format('d-m-Y H:i') : '' }}" placeholder="dd-mm-yyyy hh:mm" autocomplete="off" data-input> 
                              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                            </div> 
                          </div>
                        </div>

                        <div class="col-md-3">
                          <label class="form-label">{{ __('adminstaticword.returned') }} {{ __('adminstaticword.Date') }}</label>
                          <div class="form-group"> 
                            <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerReturned_{{ $sheet->top_sheet_details_id }}" data-enddatetimepicker="#dateTimePickerEnd"> 
                              <input type="text" id="evaluator_reback_date_{{ $sheet->top_sheet_details_id }}" name="evaluator_reback_date" class="form-control" {{ $enable_return }} {{ $disabled }} {{ $row_disabled }} value="{{ (isset($sheet) && !is_null($sheet->evaluator_reback_date)) ? \Carbon\Carbon::parse($sheet->evaluator_reback_date)->format('d-m-Y H:i') : '' }}" placeholder="dd-mm-yyyy hh:mm" autocomplete="off" data-input> 
                              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>  
                    @if ($loop->last)
                      <div class="text-center">
                        <button type="submit" class="btn btn-primary update-detail-btn" id="update-detail-btn_{{ $sheet->top_sheet_details_id }}" data-id="{{ $sheet->top_sheet_details_id }}" data-section="evaluation" {{ $evaluation_button_disabled ? 'disabled' : '' }}>
                          {{ __('adminstaticword.Update') }}
                        </button>
                      </div>
                    @endif
                  @endforeach
                  
                </div>
              @endif

              <!-- Scrutiny Details -->
              @if($showScrutiny)
                <hr>
                <div class="update-section card p-3 mb-4 shadow-sm">
                  <input type="hidden" name="top_sheet_details_id" value="{{ $top_sheet->top_sheet_details_id }}">
                  <input type="hidden" name="section_type" value="scrutiny">

                  <h5 class="mb-3">{{ __("adminstaticword.scrutiny") }} {{ __("adminstaticword.Details") }}</h5>
                  @php
                    $showScrutiny = [];
                    $startScrutiny = false;

                    foreach($top_sheet_list as $sheet) {
                      if (!$startScrutiny && (is_null($sheet->evaluator) || ($sheet->evaluation_status == 's' && !empty($sheet->evaluator_submition_date)) || $sheet->is_active == 'y')) {
                        $startScrutiny = true;
                      }

                      if ($startScrutiny) {
                        $showScrutiny[] = $sheet;
                        if ($sheet->scrutinizer_status == 's' && !empty($sheet->scrutinizer_submition_date)) {
                          break;
                        }
                      }
                    }
                  @endphp

                  @foreach ($showScrutiny as $sheet)
                    @if (!$loop->first)
                      <hr class="my-4">
                    @endif
                    @php
                      $disabled = $sheet->is_active == 'n' ? 'disabled' : '';  
                      $scrutiny_disabled = $sheet->scrutinizer ? '' : 'disabled';
                      $enable_received_and_expected = ($sheet->scrutinizer_status == 'r') ? '' : 'disabled';
                      $enable_submitted = ($sheet->scrutinizer_status == 's' && !empty($sheet->scrutinizer_recept_date)) ? '' : 'disabled';
                      $enable_return = ($sheet->scrutinizer_status == 'rb' && !empty($sheet->scrutinizer_recept_date) && empty($sheet->scrutinizer_submition_date)) ? '' : 'disabled';
                      $row_disabled = ($sheet->scrutinizer_status == 's' && !empty($sheet->scrutinizer_submition_date)) ? 'disabled' : '';
                    @endphp
                    <div class="scrutinizer">
                      <div class="row mb-3">
                        <div class="col-md-6 d-flex align-items-center">
                          <p class="mb-0"><strong>{{ __('adminstaticword.scrutiny') }}: </strong>{{ $sheet->scrutinizer_name }} {{ $sheet->scrutinizer_email ? ' (' . $sheet->scrutinizer_email . ')' : '' }}</p>
                          @php
                            if ($sheet->top_sheet_type === 'rv') {
                              $scrutinizerRoute = route('top_sheet.add_review_scrutinizer', $sheet->top_sheet_details_id);
                            } else {
                              $scrutinizerRoute = route('top_sheet.add_scrutinizer', $sheet->top_sheet_details_id);
                            }
                          @endphp
                          @if(!$sheet->scrutinizer && $sheet->scrutinizer_status == 'i')
                            <a href="javascript:void(0);" class="form-open ms-2" data-action="{{ $scrutinizerRoute }}" data-title="{{ __('adminstaticword.Add') }} {{ __('adminstaticword.scrutiny') }}">
                              <i class="ti ti-plus text-primary"></i>
                            </a>
                          @else
                            @if($sheet->scrutinizer && $sheet->scrutinizer_status == 'i')
                              <a href="javascript:void(0);" class="form-open ms-2" data-action="{{ $scrutinizerRoute }}" data-title="{{ __('adminstaticword.Edit') }} {{ __('adminstaticword.scrutiny') }}">
                                <i class="ti ti-edit text-primary"></i>
                              </a>
                            @endif
                          @endif
                        </div>

                        <div class="col-md-6">
                          <div class="d-flex align-items-center"> 
                            <p class="mb-0 w-50"><strong>{{ __('adminstaticword.scrutiny') }} {{ __('adminstaticword.Status') }}</strong></p>
                            <select id="scrutinizer_status_{{ $sheet->top_sheet_details_id }}" class="form-select select2 filter_data" name="scrutinizer_status" {{ $scrutiny_disabled }} {{ $disabled }} {{ $row_disabled }} data-placeholder="{{__('adminstaticword.Select')}} {{ __('adminstaticword.scrutiny') }} {{ __('adminstaticword.Status') }}">  
                              <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Status') }}</option>
                              <option value="r" {{ (isset($sheet) && $sheet->scrutinizer_status == 'r') ? 'selected' : '' }}>{{ __('adminstaticword.Accepted') }}</option>
                              <option value="s" {{ (isset($sheet) && $sheet->scrutinizer_status == 's') ? 'selected' : '' }}>{{ __('adminstaticword.Submitted') }}</option>
                              <option value="rb" {{ (isset($sheet) && $sheet->scrutinizer_status == 'rb') ? 'selected' : '' }}>{{ __('adminstaticword.returned') }}</option>
                            </select>
                          </div>
                        </div>
                      </div>

                      <div class="row g-3 mb-4">
                        <div class="col-md-3">
                          <label class="form-label">{{ __('adminstaticword.Received') }} {{ __('adminstaticword.Date') }}</label>
                          <div class="form-group"> 
                            <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerRecept_{{ $sheet->top_sheet_details_id }}" data-enddatetimepicker="#dateTimePickerEnd"> 
                              <input type="text" id="scrutinizer_recept_date_{{ $sheet->top_sheet_details_id }}" name="scrutinizer_recept_date" class="form-control" {{ $enable_received_and_expected }} {{ $disabled }} {{ $row_disabled }} value="{{ (isset($sheet) && !is_null($sheet->scrutinizer_recept_date)) ? \Carbon\Carbon::parse($sheet->scrutinizer_recept_date)->format('d-m-Y H:i') : '' }}" placeholder="dd-mm-yyyy hh:mm" autocomplete="off" data-input> 
                              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                            </div>
                          </div>
                        </div>

                        <div class="col-md-3">
                          <label class="form-label">{{ __('adminstaticword.Expected') }} {{ __('adminstaticword.Submit') }} {{ __('adminstaticword.Date') }}</label>
                          <div class="form-group"> 
                            <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerExpected_{{ $sheet->top_sheet_details_id }}" data-enddatetimepicker="#dateTimePickerEnd"> 
                              <input type="text" id="scrutinizer_expected_submition_date_{{ $sheet->top_sheet_details_id }}" name="scrutinizer_expected_submition_date" class="form-control" {{ $enable_received_and_expected }} {{ $disabled }} {{ $row_disabled }} value="{{ (isset($sheet) && !is_null($sheet->scrutinizer_expected_submition_date)) ? \Carbon\Carbon::parse($sheet->scrutinizer_expected_submition_date)->format('d-m-Y H:i') : '' }}" placeholder="dd-mm-yyyy hh:mm" autocomplete="off" data-input> 
                              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                            </div>
                          </div>
                        </div>

                        <div class="col-md-3">
                          <label class="form-label">{{ __('adminstaticword.Submitted') }} {{ __('adminstaticword.Date') }}</label>
                          <div class="form-group"> 
                            <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerSubmitted_{{ $sheet->top_sheet_details_id }}" data-enddatetimepicker="#dateTimePickerEnd"> 
                              <input type="text" id="scrutinizer_submition_date_{{ $sheet->top_sheet_details_id }}" name="scrutinizer_submition_date" class="form-control" {{ $enable_submitted }} {{ $disabled }} {{ $row_disabled }} value="{{ (isset($sheet) && !is_null($sheet->scrutinizer_submition_date)) ? \Carbon\Carbon::parse($sheet->scrutinizer_submition_date)->format('d-m-Y H:i') : '' }}" placeholder="dd-mm-yyyy hh:mm" autocomplete="off" data-input> 
                              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                            </div> 
                          </div>
                        </div>

                        <div class="col-md-3">
                          <label class="form-label">{{ __('adminstaticword.returned') }} {{ __('adminstaticword.Date') }}</label>
                          <div class="form-group"> 
                            <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerReturned_{{ $sheet->top_sheet_details_id }}" data-enddatetimepicker="#dateTimePickerEnd"> 
                              <input type="text" id="scrutinizer_reback_date_{{ $sheet->top_sheet_details_id }}" name="scrutinizer_reback_date" class="form-control" {{ $enable_return }} {{ $disabled }} {{ $row_disabled }} value="{{ (isset($sheet) && !is_null($sheet->scrutinizer_reback_date)) ? \Carbon\Carbon::parse($sheet->scrutinizer_reback_date)->format('d-m-Y H:i') : '' }}" placeholder="dd-mm-yyyy hh:mm" autocomplete="off" data-input> 
                              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>  
                    @if ($loop->last)
                      <div class="text-center">
                        @php
                          $scrutiny_btn_disabled = false;
                          if ($sheet->top_sheet_type === 'rg') {
                            if (!$evaluation_details_completed) {
                              $scrutiny_btn_disabled = true;
                            }
                          }
                        @endphp
                        <button type="submit" class="btn btn-primary update-detail-btn" id="update-detail-btn_{{ $sheet->top_sheet_details_id }}" data-id="{{ $sheet->top_sheet_details_id }}" data-section="scrutiny" {{ $scrutiny_btn_disabled ? 'disabled' : '' }}>
                          {{ __('adminstaticword.Update') }}
                        </button>
                      </div>
                    @endif
                  @endforeach
                </div>
              @endif

              <!-- Head Examiner Details -->
              @if($showHeadExaminer)
                <hr>
                <div class="update-section card p-3 mb-4 shadow-sm">
                  <input type="hidden" name="top_sheet_details_id" value="{{ $top_sheet->top_sheet_details_id }}">
                  <input type="hidden" name="section_type" value="hoe">

                  <h5 class="mb-3">{{ __("adminstaticword.hoe") }} {{ __("adminstaticword.Details") }}</h5>
                  @php
                    $showhoe = [];
                    $starthoe = false;

                    foreach ($top_sheet_list as $sheet) {
                      if ($sheet->head_examiner_status == 'i' && $sheet->is_active == 'n') {
                        continue;
                      }

                      if (!$starthoe && ((!is_null($sheet->head_examiner) && in_array($sheet->head_examiner_status, ['rb','s','i','r'])) || (is_null($sheet->head_examiner) && $sheet->evaluator_status == 'i' && $sheet->is_active == 'y') || (is_null($sheet->head_examiner) && $sheet->scrutinizer_status == 'i' && $sheet->is_active == 'y') || ($sheet->head_examiner_status == 'rb' && $sheet->is_active == 'n') || ($sheet->head_examiner_status == 'i' && $sheet->is_active == 'y'))) 
                      {
                        $starthoe = true;
                      }

                      if ($starthoe) {
                        $showhoe[] = $sheet;

                        if ($sheet->head_examiner_status == 's' && !empty($sheet->head_examiner_submition_date)) {
                          break;
                        }
                      }
                    }
                  @endphp

                  @foreach ($showhoe as $sheet)
                    @if (!$loop->first)
                      <hr class="my-4">
                    @endif
                    @php
                      $disabled = $sheet->is_active == 'n' ? 'disabled' : '';  
                      $hoe_disabled = $sheet->head_examiner ? '' : 'disabled';
                      $enable_received_and_expected = ($sheet->head_examiner_status == 'r') ? '' : 'disabled';
                      $enable_submitted = ($sheet->head_examiner_status == 's' && !empty($sheet->head_examiner_recept_date)) ? '' : 'disabled';
                      $enable_return = ($sheet->head_examiner_status == 'rb' && !empty($sheet->head_examiner_recept_date) && empty($sheet->head_examiner_submition_date)) ? '' : 'disabled';
                      $row_disabled = ($sheet->head_examiner_status == 's' && !empty($sheet->head_examiner_submition_date)) ? 'disabled' : '';
                    @endphp
                    <div class="head_examiner">
                      <div class="row mb-3">
                        <div class="col-md-6 d-flex align-items-center">
                          <p class="mb-0"><strong>{{ __('adminstaticword.hoe') }}: </strong>{{ $sheet->head_examiner_name }} {{ $sheet->head_examiner_email ? ' (' . $sheet->head_examiner_email . ')' : '' }}</p>
                          @php
                            if ($sheet->top_sheet_type === 'rv') {
                              $hoeRoute = route('top_sheet.add_review_head_examiner', $sheet->top_sheet_details_id);
                            } else {
                              $hoeRoute = route('top_sheet.add_head_examiner', $sheet->top_sheet_details_id);
                            }
                          @endphp
                          @if(!$sheet->head_examiner && $sheet->head_examiner_status == 'i')
                            <a href="javascript:void(0);" class="form-open ms-2" data-action="{{ $hoeRoute }}" data-title="{{ __('adminstaticword.Add') }} {{ __('adminstaticword.hoe') }}">
                              <i class="ti ti-plus text-primary"></i>
                            </a>
                          @else
                            @if($sheet->head_examiner && $sheet->head_examiner_status == 'i')
                              <a href="javascript:void(0);" class="form-open ms-2" data-action="{{ $hoeRoute }}" data-title="{{ __('adminstaticword.Edit') }} {{ __('adminstaticword.hoe') }}">
                                <i class="ti ti-edit text-primary"></i>
                              </a>
                            @endif
                          @endif
                        </div>

                        <div class="col-md-6">
                          <div class="d-flex align-items-center"> 
                            <p class="mb-0 w-50"><strong>{{ __('adminstaticword.hoe') }} {{ __('adminstaticword.Status') }}</strong></p>
                            <select id="head_examiner_status_{{ $sheet->top_sheet_details_id }}" class="form-select select2 filter_data" name="head_examiner_status" {{ $hoe_disabled }} {{ $disabled }} {{ $row_disabled }} data-placeholder="{{__('adminstaticword.Select')}} {{ __('adminstaticword.hoe') }} {{ __('adminstaticword.Status') }}">  
                              <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Status') }}</option>
                              <option value="r" {{ (isset($sheet) && $sheet->head_examiner_status == 'r') ? 'selected' : '' }}>{{ __('adminstaticword.Accepted') }}</option>
                              <option value="s" {{ (isset($sheet) && $sheet->head_examiner_status == 's') ? 'selected' : '' }}>{{ __('adminstaticword.Submitted') }}</option>
                              <option value="rb" {{ (isset($sheet) && $sheet->head_examiner_status == 'rb') ? 'selected' : '' }}>{{ __('adminstaticword.returned') }}</option>
                            </select>
                          </div>
                        </div>
                      </div>

                      <div class="row g-3 mb-4">
                        <div class="col-md-3">
                          <label class="form-label">{{ __('adminstaticword.Received') }} {{ __('adminstaticword.Date') }}</label>
                          <div class="form-group"> 
                            <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerRecept_{{ $sheet->top_sheet_details_id }}" data-enddatetimepicker="#dateTimePickerEnd"> 
                              <input type="text" id="head_examiner_recept_date_{{ $sheet->top_sheet_details_id }}" name="head_examiner_recept_date" class="form-control" {{ $enable_received_and_expected }} {{ $disabled }} {{ $row_disabled }} value="{{ (isset($sheet) && !is_null($sheet->head_examiner_recept_date)) ? \Carbon\Carbon::parse($sheet->head_examiner_recept_date)->format('d-m-Y H:i') : '' }}" placeholder="dd-mm-yyyy hh:mm" autocomplete="off" data-input> 
                              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                            </div>
                          </div>
                        </div>

                        <div class="col-md-3">
                          <label class="form-label">{{ __('adminstaticword.Expected') }} {{ __('adminstaticword.Submit') }} {{ __('adminstaticword.Date') }}</label>
                          <div class="form-group"> 
                            <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerExpected_{{ $sheet->top_sheet_details_id }}" data-enddatetimepicker="#dateTimePickerEnd"> 
                              <input type="text" id="head_examiner_expected_submition_date_{{ $sheet->top_sheet_details_id }}" name="head_examiner_expected_submition_date" class="form-control" {{ $enable_received_and_expected }} {{ $disabled }} {{ $row_disabled }} value="{{ (isset($sheet) && !is_null($sheet->head_examiner_expected_submition_date)) ? \Carbon\Carbon::parse($sheet->head_examiner_expected_submition_date)->format('d-m-Y H:i') : '' }}" placeholder="dd-mm-yyyy hh:mm" autocomplete="off" data-input> 
                              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                            </div>
                          </div>
                        </div>

                        <div class="col-md-3">
                          <label class="form-label">{{ __('adminstaticword.Submitted') }} {{ __('adminstaticword.Date') }}</label>
                          <div class="form-group"> 
                            <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerSubmitted_{{ $sheet->top_sheet_details_id }}" data-enddatetimepicker="#dateTimePickerEnd"> 
                              <input type="text" id="head_examiner_submition_date_{{ $sheet->top_sheet_details_id }}" name="head_examiner_submition_date" class="form-control" {{ $enable_submitted }} {{ $disabled }} {{ $row_disabled }} value="{{ (isset($sheet) && !is_null($sheet->head_examiner_submition_date)) ? \Carbon\Carbon::parse($sheet->head_examiner_submition_date)->format('d-m-Y H:i') : '' }}" placeholder="dd-mm-yyyy hh:mm" autocomplete="off" data-input> 
                              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                            </div> 
                          </div>
                        </div>

                        <div class="col-md-3">
                          <label class="form-label">{{ __('adminstaticword.returned') }} {{ __('adminstaticword.Date') }}</label>
                          <div class="form-group"> 
                            <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerReturned_{{ $sheet->top_sheet_details_id }}" data-enddatetimepicker="#dateTimePickerEnd"> 
                              <input type="text" id="head_examiner_reback_date_{{ $sheet->top_sheet_details_id }}" name="head_examiner_reback_date" class="form-control" {{ $enable_return }} {{ $disabled }} {{ $row_disabled }} value="{{ (isset($sheet) && !is_null($sheet->head_examiner_reback_date)) ? \Carbon\Carbon::parse($sheet->head_examiner_reback_date)->format('d-m-Y H:i') : '' }}" placeholder="dd-mm-yyyy hh:mm" autocomplete="off" data-input> 
                              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span> 
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>  
                    @if ($loop->last)
                      <div class="text-center">
                        <button type="submit" class="btn btn-primary update-detail-btn" id="update-detail-btn_{{ $sheet->top_sheet_details_id }}" data-id="{{ $sheet->top_sheet_details_id }}" data-section="head_examiner" {{ (!$scrutiny_details_completed) ? 'disabled' : '' }}>
                          {{ __('adminstaticword.Update') }}
                        </button>
                      </div>
                    @endif
                  @endforeach
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@if($top_sheet->top_sheet_type !== 'rv')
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
@else
  <div class="card">
    <div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{route('top_sheet.view',[$top_sheet_details_id])}}" data-page="{{__('adminstaticword.Student')}}">
      <table class="datatables-ajax-1 table">
        <thead>
          <tr>
            <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }} </th>
            <th>{{ __('adminstaticword.Attendance') }} {{ __('adminstaticword.Status') }}</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
@endif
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
  var evaluationDetailsCompleted = @json($evaluation_details_completed);
  var scrutinyDetailsCompleted = @json($scrutiny_details_completed);
  var getTopSheetDetail = "{{ route('top_sheet.get_detail') }}";
</script>
<script src='{{ asset(theme."assets/page/top_sheet_view.js?v=".RELEASE_VERSION) }}'></script>
@endsection