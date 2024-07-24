@extends(view_student.'/layouts.master')
@section('parent_url', route('examenrolment.show'))
@section('parent_title', __('adminstaticword.Examination_Enrollment'))
@section('title', __('adminstaticword.New').' '. __('adminstaticword.Examination_Enrollment'))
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{__('adminstaticword.New')}} {{__('adminstaticword.Examination_Enrollment')}}</h5>
    </div>
  </div>
</div>
<form id="validation-form" method="post" action="">
	{{csrf_field()}} 	
	<div id="wizard-validation" class="bs-stepper linear">
		<!-- <div class="bs-stepper-header">
			<div class="step active" data-target="#account-details-validation">
				<button type="button" class="step-trigger" aria-selected="true">
					<span class="bs-stepper-circle">1</span>
					<span class="bs-stepper-label mt-1">
						<span class="bs-stepper-title">{{ __('adminstaticword.exam_configuration') }}</span>
						<span class="bs-stepper-subtitle">Setup Exam Settings</span>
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
						<span class="bs-stepper-title">{{ __('adminstaticword.add_questions') }}</span>
						<span class="bs-stepper-subtitle">Add Questions to exam paper</span>
					</span>
				</button>
			</div>
		</div> -->
		<div class="bs-stepper-content">
			<div class="row">

				<div class="col-md-12 col-xs-12">
					<div class="row row-bordered g-0">
                      	<div class="col-md p-4">
                        	<small class="text-light fw-medium d-block">{{ __('adminstaticword.Compulsory') }} {{ __('adminstaticword.Subject') }}</small>

							<div class="form-check form-check-primary mt-3">
							<input class="form-check-input" type="checkbox" value="" id="customCheckPrimary" checked>
							<label class="form-check-label" for="customCheckPrimary">{{ __('adminstaticword.Compulsory') }} {{ __('adminstaticword.Subject') }} - 1</label>
							</div>
							<div class="form-check form-check-primary mt-3">
							<input class="form-check-input" type="checkbox" value="" id="customCheckPrimary2" >
							<label class="form-check-label" for="customCheckPrimary2">{{ __('adminstaticword.Compulsory') }} {{ __('adminstaticword.Subject') }} - 2</label>
							</div>
							<div class="form-check form-check-primary mt-3">
							<input class="form-check-input" type="checkbox" value="" id="customCheckPrimary3" checked>
							<label class="form-check-label" for="customCheckPrimary3">{{ __('adminstaticword.Compulsory') }} {{ __('adminstaticword.Subject') }} - 3</label>
							</div>
							<div class="form-check form-check-primary mt-3">
							<input class="form-check-input" type="checkbox" value="" id="customCheckPrimary4" checked>
							<label class="form-check-label" for="customCheckPrimary4">{{ __('adminstaticword.Compulsory') }} {{ __('adminstaticword.Subject') }} - 4</label>
							</div>
							<div class="form-check form-check-primary mt-3">
							<input class="form-check-input" type="checkbox" value="" id="customCheckPrimary5" >
							<label class="form-check-label" for="customCheckPrimary5">{{ __('adminstaticword.Compulsory') }} {{ __('adminstaticword.Subject') }} - 5</label>
							</div>
							<div class="form-check form-check-primary mt-3">
							<input class="form-check-input" type="checkbox" value="" id="customCheckPrimary6" checked>
							<label class="form-check-label" for="customCheckPrimary6">{{ __('adminstaticword.Compulsory') }} {{ __('adminstaticword.Subject') }} - 6</label>
							</div>
							<div class="form-check form-check-primary mt-3">
							<input class="form-check-input" type="checkbox" value="" id="customCheckPrimary7" checked>
							<label class="form-check-label" for="customCheckPrimary7">{{ __('adminstaticword.Compulsory') }} {{ __('adminstaticword.Subject') }} - 7</label>
							</div>

                      	</div>
                      	<div class="col-md p-4">
							<small class="text-light fw-medium d-block">{{ __('adminstaticword.Optional') }} {{ __('adminstaticword.Subject') }}</small>
							<div class="form-check form-check-warning mt-3">
							<input class="form-check-input" type="checkbox" value="" id="customCheckSecondary" checked>
							<label class="form-check-label" for="customCheckSecondary">{{ __('adminstaticword.Optional') }} {{ __('adminstaticword.Subject') }} - 1</label>
							</div>

							<div class="form-check form-check-warning mt-3">
							<input class="form-check-input" type="checkbox" value="" id="customCheckSecondary2" >
							<label class="form-check-label" for="customCheckSecondary2">{{ __('adminstaticword.Optional') }} {{ __('adminstaticword.Subject') }} - 2</label>
							</div>
							<div class="form-check form-check-warning mt-3">
							<input class="form-check-input" type="checkbox" value="" id="customCheckSecondary3" >
							<label class="form-check-label" for="customCheckSecondary3">{{ __('adminstaticword.Optional') }} {{ __('adminstaticword.Subject') }} - 3</label>
							</div>
							<div class="form-check form-check-warning mt-3">
							<input class="form-check-input" type="checkbox" value="" id="customCheckSecondary4" checked>
							<label class="form-check-label" for="customCheckSecondary4">{{ __('adminstaticword.Optional') }} {{ __('adminstaticword.Subject') }} - 4</label>
							</div>
							<div class="form-check form-check-warning mt-3">
							<input class="form-check-input" type="checkbox" value="" id="customCheckSecondary5" >
							<label class="form-check-label" for="customCheckSecondary5">{{ __('adminstaticword.Optional') }} {{ __('adminstaticword.Subject') }} - 5</label>
							</div>
							<div class="form-check form-check-warning mt-3">
							<input class="form-check-input" type="checkbox" value="" id="customCheckSecondary7" >
							<label class="form-check-label" for="customCheckSecondary7">{{ __('adminstaticword.Optional') }} {{ __('adminstaticword.Subject') }} - 6</label>
							</div>
                      	</div>
                    </div>
				</div>

				<!-- <div class="col-md-6 col-xs-12">
					<input type="hidden" name="exam_type" value="">
					<div class="card card-hover-border-gray mb-3">
						<div class="card-body">
							

							<div class="col-md-12">
								<div class="form-group mb-3">
									<label class="form-label" for="name"> Course<span class="text-danger">*</span></label>
									<input type="text" name="name" value="" class="form-control" placeholder="Course">
								</div>
							</div>


							<div class="col-md-12">
								<div class="form-group mb-3">
									<label class="form-label" for="name">Examination<span class="text-danger">*</span></label>
									<input type="number" name="total_marks" value="" class="form-control" placeholder="Examination">
								</div>
							</div>

							<div class="col-md-12">
								<div class="form-group mb-3">
									<label class="form-label" for="name">Reg.No.<span class="text-danger">*</span></label>
									<input type="number" name="total_marks" value="" class="form-control" placeholder="Reg.No." >
								</div>
							</div>

							<div class="col-md-12">
								<div class="form-group mb-3">
									<label class="form-label" for="name">Schedule<span class="text-danger">*</span></label>
									<input type="number" name="total_marks" value="" class="form-control" placeholder="Schedule">
								</div>
							</div>


							
							
							
						</div>
					</div>
				</div> -->
				
			</div>
		</div>
	</div>
	<div class="col-12">
		<button type="submit" class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
		{{ __('adminstaticword.Submit') }}
		</button>
		<button class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">{{ __('adminstaticword.Clear') }} {{ __('adminstaticword.All') }}</button>
	</div>
	
</form>
@endsection
@section('scripts')
<script type="text/javascript">
var route_template = "{{route('exam_setup.template')}}?";
var route_exam_config = '';

$('.online_off_line_exam').on('change',function(){

	var online_off_line_exam = $(this).val();

	if(online_off_line_exam == 'off')
	{
		$('.online_off_line').hide();
	}
	else
	{
		$('.online_off_line').show();
	}

	getConfigurationData();
	
});


function offlinehideShow()
{

	var online_off_line_exam = $('input[name="exam_method"]:checked').val();

	console.log(online_off_line_exam);


	if(online_off_line_exam == 'off')
	{
		$('.online_off_line').hide();
	}
	else
	{
		$('.online_off_line').show();
	}
	
}
</script>
<script src='{{asset(theme."assets/page/exam_configuration.js?v=".time())}}'></script>
@endsection  
