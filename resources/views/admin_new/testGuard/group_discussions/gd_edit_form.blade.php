@extends(view_admin.'/layouts.master')

@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', $schedule_detaisl->schedule_name)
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
    <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
      <a href="{{ route('testGuard.exam_series.assessment', ['rapa_sc_id' => $ra_schedule_id]) }}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div>
        <h5 class="mb-1">{{$schedule_detaisl->schedule_name}}</h5>
        <h6>Type - {{$schedule_detaisl->type_name}}, {{strtoupper($schedule_detaisl->rpa_ra_type)}}</h6>
      </div>
    </div>
  </div>
</div>

<form id="validation-form" method="post" action="{{ route('testGuard.gd.edit', ['rapa_sc_id' => $ra_schedule_id, 'rapa_scdetails_id' => $ra_scdtls_id, 'exam_config_id' => $exam_config_id, 'type' => $type]) }}">
	{{csrf_field()}} 	
	<div id="wizard-validation" class="bs-stepper linear">
		<div class="bs-stepper-header">
			<div class="step active" data-target="#account-details-validation">
				<button type="button" class="step-trigger" aria-selected="true">
					<span class="bs-stepper-circle">1</span>
					<span class="bs-stepper-label mt-1">
						<span class="bs-stepper-title">{{ __('adminstaticword.exam_configuration') }}</span>
					</span>
				</button>
			</div>
			<div class="line">
				<i class="ti ti-chevron-right"></i>
			</div>
			<div class="step" data-target="#personal-info-validation">
				<a href="javascript:void(0);">
						<button type="button" class="step-trigger" aria-selected="false" disabled>
							<span class="bs-stepper-circle">2</span>
							<span class="bs-stepper-label">
								<span class="bs-stepper-title">Add Rubrics</span>
							</span>
						</button>
				</a>
			</div>
		</div>
		<div class="bs-stepper-content">
			<div class="row">
				<div class="col-md-6 col-xs-12">
          <p>Please select the type of this exam</p>
					<div class="card border mb-3">
						<div class="card-body">
							<div class="col-md-12">
								<div class="form-group mb-3" id="exam_config_type_container">
									<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="exam_config_type" id="inlineRadio1" value="on" {{ $exam_config_id->exam_method == 'on' ? 'checked' : '' }}>
										<label class="form-check-label" for="inlineRadio1">Online <i class="ti ti-info-circle"></i></label>
									</div>
									<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="exam_config_type" id="inlineRadio2" value="off" {{ $exam_config_id->exam_method == 'off' ? 'checked' : '' }}>
										<label class="form-check-label" for="inlineRadio2">Offline <i class="ti ti-info-circle"></i></label>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12">
									<div class="form-group mb-3">
										<label class="form-label" for="name">{{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
										<input type="text" name="name" class="form-control" placeholder="{{ __('adminstaticword.exam_title_placeholder')}} exam" value="{{ old('name', $exam_config_id->configuration_name ?? '') }}" required>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group mb-3">
										<label class="form-label" for="total_marks">Full Marks <span class="text-danger">*</span></label>
										<input type="number" name="total_marks" class="form-control" placeholder="Enter full marks" value="{{ old('total_marks', $exam_config_id->total_marks ?? '') }}" required>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group mb-3">
										<label class="form-label" for="duration">Duration (mins) <span class="text-danger">*</span></label>
										<input type="number" name="duration" class="form-control" placeholder="00:00" value="{{ old('duration', $exam_config_id->duration ?? '') }}" required>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group mb-3">
										<label class="form-label" for="break_between_pls_gd">Break between Gds (mins) <span class="text-danger">*</span></label>
										<input type="number" name="break_between_pls_gd" class="form-control" placeholder="00:00" value="{{ old('break_between_pls_gd', $exam_config_id->break_between_pls_gd ?? '') }}" required>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group mb-3">
										<label class="form-label" for="no_student_in_gd">No. of students in each GD <span class="text-danger">*</span></label>
										<input type="number" name="no_student_in_gd" class="form-control" placeholder="Enter here" value="{{ old('no_student_in_gd', $exam_config_id->no_student_in_gd ?? '') }}" required>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-12">
		<button type="submit" class="btn btn-primary mt-3 waves-effect waves-light float-end">Proceed to add rubrics</button>
		<button type="reset" class="btn btn-label-primary border-primary bg-transparent cancel-subscription me-2 mt-3 waves-effect float-end">Clear All</button>
	</div>
</form>
@endsection


@section('scripts')
<script src='{{asset(theme."assets/page/gd_form.js?v=".time())}}'></script>
@endsection
