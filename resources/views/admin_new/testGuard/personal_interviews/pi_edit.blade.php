@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection
@section('title', $schedule_detaisl->schedule_name)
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
			<a href="{{route('testGuard.exam_series.assessment', $rapa_sc_id)}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
			<div>
      	<h5 class="card-header">{{__('adminstaticword.Edit')}} {{__('adminstaticword.Examination')}}</h5>
			</div>
    </div>
  </div>
</div>

<form id="validation-form" method="post" action="{{ route('testGuard.personal_interview.pi_edit',['rapa_sc_id' => $rapa_sc_id, 'rapa_scdetails_id' => $rapa_scdetails_id, 'exam_config_id' => $exam_config_id, 'type' => $type]) }}">
	{{csrf_field()}}
  {{-- <input type="hidden" id="examination_configuration_id" name="examination_configuration_id" value="{{$per_info->examination_configuration_id}}">  --}}
	<input type="hidden" name="exam_type" value="e">
  <div id="wizard-validation" class="bs-stepper linear">
		<div class="bs-stepper-header">
			<div class="step active" data-target="#account-details-validation">
				<button type="button" class="step-trigger" aria-selected="true">
					<span class="bs-stepper-circle">1</span>
					<span class="bs-stepper-label mt-1">
						<span class="bs-stepper-title">Exam Settings</span>
					</span>
				</button>
			</div>
			<div class="line">
				<i class="ti ti-chevron-right"></i>
			</div>
			<div class="step" data-target="#personal-info-validation">
				<button type="button" class="step-trigger" aria-selected="false" disabled="disabled">
					<span class="bs-stepper-circle">2</span>
					<span class="bs-stepper-label">
						<span class="bs-stepper-title">Add Rubrics</span>
					</span>
				</button>
			</div>
		</div>
		<div class="bs-stepper-content">
			<div class="row">
				<div class="col-md-6 col-xs-12">
          <h6>Please select the type of this exam</h6>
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

							<div class="col-md-12">
                <div class="form-group mb-3">
                  <label class="form-label" for="name">{{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
                  <input type="text" name="name" value="{{$per_info->configuration_name}}" class="form-control" placeholder="{{ __('adminstaticword.exam_title_placeholder')}} {{$exam_type_text}}">
                </div>
              </div>


              <div class="row">
                <div class="col-md-12">
                  <div class="form-group mb-3">
                    <label class="form-label" for="name">Full Marks<span class="text-danger">*</span></label>
                    <input type="text" name="total_marks" value="{{$per_info->total_marks}}" class="form-control" placeholder="" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" required>
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="form-label" for="duration">Duration (mins)<span class="text-danger">*</span></label>
                    <input type="number" name="duration" value="{{$per_info->duration}}" class="form-control" placeholder="00:00" step="=2" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" required>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="form-label" for="break_between_pls_gd">Break between PIs (mins)<span class="text-danger">*</span></label>
                    <input type="number" name="break_between_pls_gd" value="{{$per_info->break_between_pls_gd}}" class="form-control" placeholder="00:00" step="=2" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" required>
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
<script src='{{asset(theme."assets/page/pi_form.js?v=".time())}}'></script>
@endsection