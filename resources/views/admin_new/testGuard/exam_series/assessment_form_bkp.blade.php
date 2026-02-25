@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', 'IBPS PO - Instit...')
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
      <a href="" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div>
        <h5 class="mb-1">Aptitude</h5>
        <h6>Type - Exam, RPA</h6>
      </div>
    </div>
  </div>
</div>

<form id="validation-form" method="post" action="{{ route('testGuard.create') }}">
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
				<a href="{{ route('testGuard.exam_series.assignQuestionSelection') }}">
					<button type="button" class="step-trigger" aria-selected="false">
						<span class="bs-stepper-circle">2</span>
						<span class="bs-stepper-label">
							<span class="bs-stepper-title">{{ __('adminstaticword.add_questions') }} (0/40)</span>
						</span>
					</button>
				</a>
			</div>
		</div>
		<div class="bs-stepper-content">
			<div class="row">
				<div class="col-md-6 col-xs-12">
          <p>Proctoring Type</p>
					<div class="card border mb-3">
						<div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="form-label" for="type">Type</label>
                    <select id="type" name="type" class="form-select select2" data-allow-clear="true" data-placeholder="Type">
                      <option value="">Choose</option>
                      <option value="exam">Exam</option>
                      <option value="pi">PI (Personal Interview)</option>
                      <option value="gd">GD (Group Discussion)</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="form-label" for="name">No. of students per invigilator</label>
                    <input type="number" name="total_marks" value="" class="form-control" placeholder="" step="=2" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" required>
                  </div>
                </div>
              </div>	
						</div>
					</div>
          <p>How do you want to create your exam ?</p>
					<div class="card border mb-3">
						<div class="card-body">
							<div class="col-md-12">
								<div class="form-group mb-3" id="exam_config_type_container">
									<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="exam_config_type" id="inlineRadio1" value="M" checked>
										<label class="form-check-label" for="inlineRadio1">{{ __('adminstaticword.manual') }}</label>
									</div>
									<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="exam_config_type" id="inlineRadio2" value="FT">
										<label class="form-check-label" for="inlineRadio2">{{ __('adminstaticword.from_template') }}</label>
									</div>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group mb-2 d-none" id="from_template">
									<label class="form-label" for="template_name">Select Template</label>
									<select id="select_template" name="template_name" class="form-select select2" data-allow-clear="true" data-placeholder="Select Template">
										<option value="">Select Template</option>
										@foreach($template_list as $key=>$value)
										<option value="{{$value->id}}">{{$value->name}}</option>
										@endforeach
									</select>
								</div>
							</div>

							<div class="col-md-12">
								<div class="form-group mb-3">
									<label class="form-label" for="name">{{ __('adminstaticword.Title') }} </label>
									<input type="text" name="name" value="" class="form-control" placeholder="{{ __('adminstaticword.exam_title_placeholder')}} exam">
								</div>
							</div>

							<div class="row d-none" >
								<div class="col-md-6">
									<div class="form-group mb-3">
										<label for="defaultFormControlInput" class="form-label">{{__('adminstaticword.number_of_set')}}</label>
										<input type="text" name="number_of_set" value="1" maxlength="150" class="form-control" placeholder="{{ __('adminstaticword.number_of_set')}}" required >
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group mb-3">
										<label for="defaultFormControlInput" class="form-label">{{__('adminstaticword.suffle_set')}}</label>
										<input type="text" name="number_of_suffle_set" value="1" maxlength="150" class="form-control" placeholder="{{ __('adminstaticword.suffle_set')}}" required >
									</div>
								</div>
							</div>

							<div class="col-md-6">
								<div class="form-group mb-3">
									<label class="form-label" for="name">Full Marks</label>
									<input type="number" name="total_marks" value="" class="form-control" placeholder="Enter full marks" step="=2" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" required>
								</div>
							</div>
							
							<div class="row d-none" >
								<div class="col-md-6">
									<div class="form-group mb-2">
										<label class="form-label" for="examination_schedule_id">{{ __('adminstaticword.schedule') }}  <span class="text-danger"></span></label>
										<select id="examination_schedule_id" name="examination_schedule_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.schedule') }}">
											<option value="">Select {{ __('adminstaticword.schedule') }}</option>
											
										</select>
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group mb-2">
										<label class="form-label" for="examination_schedule_details_id">{{ __('adminstaticword.schedule') }} Details  <span class="text-danger"></span></label>
										<select id="examination_schedule_details_id" name="examination_schedule_details_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.schedule') }}">
											<option value="">Select {{ __('adminstaticword.schedule') }} Details</option>
											
										</select>
									</div>
								</div>

							</div>

							<div class="row">
								<div class="col-md-6">
									<div class="form-group mb-2" id="exam_template_type_container">
										<label class="form-label" for="exam_template_type">{{ __('adminstaticword.Configuration') }} {{ __('adminstaticword.Type') }} </label>
										<select id="exam_template_type" name="exam_template_type" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Configuration') }} {{ __('adminstaticword.Type') }}">
											<option value="">Select {{ __('adminstaticword.Configuration') }} {{ __('adminstaticword.Type') }}</option>
											<option value="ns">{{ __('adminstaticword.no_sectional') }}  {{$exam_type_text}}</option>
											<option value="st">{{ __('adminstaticword.sectional_timed') }}  {{$exam_type_text}}</option>
											<option value="snt">{{ __('adminstaticword.sectional_nontimed') }}  {{$exam_type_text}}</option>
										</select>
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group mb-2 d-none" id="number_of_section_container">
										<label class="form-label" for="number_of_section">Number of Section </label>
										<select id="number_of_section" name="number_of_section" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Configuration') }} {{ __('adminstaticword.Type') }}">
											@for ($i = 2; $i <= 9; $i++)
											<option value="{{$i}}">{{$i}}</option>
											@endfor
										</select>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-6" id="exam_schedule_type_container">
									<div class="form-group mb-2">
										<label class="form-label" for="schedule_type">{{ __('adminstaticword.schedule_type') }} </label>
										<select id="schedule_type" name="schedule_type" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.schedule_type') }}">
											<option value="">Select {{ __('adminstaticword.schedule_type') }}</option>
											<option value="npt" >{{ __('adminstaticword.timer_doesnot_pause') }}</option>
											<option value="pt" >{{ __('adminstaticword.timer_pauses') }}</option>
											<option value="nt" >{{ __('adminstaticword.no_timer') }}</option>
										</select>
									</div>
								</div>

                <div class="col-md-12">
                  <div class="form-group mb-3">
                    <label class="form-label" for="name">Subject </label>
                    <input type="text" name="name" value="" class="form-control" placeholder="">
                  </div>
                </div>

								<div class="col-md-6">
									<div class="form-group mb-2">
										<label class="form-label" for="result_publish_type">{{ __('Result') }} {{ __('Type') }} </label>
										<select id="result_publish_type" name="result_publish_type" id="result_publish_type" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('Result') }} {{ __('Type') }}">
										<option value="">Select {{ __('Result') }} {{ __('Type') }}</option>
										<option value="i" selected>{{ __('adminstaticword.Instance') }}</option>
										<option value="ba" >{{ __('adminstaticword.By') }} {{ __('adminstaticword.Admin') }}</option>
										{{-- <option value="pd" >{{ __('adminstaticword.Fixed') }} {{ __('adminstaticword.Date') }}</option> !--}}
										</select>
									</div>
								</div>

                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="form-label" for="select_date_time">Select Date & Time </label>
                    <input type="text" name="select_date_time" id="select_date_time" class="form-control datetimepickerDesablePreviousDay" placeholder="DD/MM/YYYY">
                  </div>
                </div>
							</div>

							
							
						</div>
					</div>
				</div>
				<div class="col-md-6 col-xs-12">
					<h6>{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Instruction') }}</h6>
					<div class="form-group mb-3">
						<textarea id="instruction" rows="8" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="instruction"></textarea>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<div id="exam_configuration"></div>
</form>

<div class="modal fade" id="templateModal" tabindex="-1" aria-labelledby="templateModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
			<div class="modal-header justify-content-center">
				<div class="text-center">
						<h4>Template Name here</h4>
						<h5 class="modal-title text-danger" id="templateModalLabel">Important</h5>
				</div>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>

      <div class="modal-body">
        <div class="row">
          <div class="col-md-12 text-center">
            <p>All the information provided in the manual option will be discarded.<br>Are you sure you want to create exam with a template ?	</p>
          </div>
        </div>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="submit" class="btn btn-primary waves-effect waves-light" data-bs-dismiss="modal">Yes</button>
        <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

@endsection
@section('scripts')
<script type="text/javascript">
var route_template = "{{route('testGuard.exam_series.template')}}?";
var route_exam_config = '{!! $exam_config_ajax_url !!}';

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
<script src='{{asset(theme."assets/page/examseries_exam_configuration.js?v=".time())}}'></script>
@endsection  
