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

<form id="validation-form" method="post"  action="{{ route('testGuard.exam_series.assessment.create',['rapa_sc_id' => $rapa_sc_id, 'rapa_scdetails_id' => $rapa_scdetails_id, 'type' => $type]) }}">
	{{csrf_field()}} 

	<input type="hidden" name="rapa_schedule_id" value="{{$rapa_sc_id}}">
	<input type="hidden" name="rapa_schedule_details_id" value="{{$rapa_scdetails_id}}">
	<input type="hidden" name="type" value="{{$type}}">

	<input type="hidden" id="examination_configuration_id" name="examination_configuration_id" value="{{$per_info->examination_configuration_id}}"> 


	<div id="wizard-validation" class="bs-stepper linear">
		<div class="bs-stepper-header">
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
		</div>
		<div class="bs-stepper-content">
			<div class="row">
			<div class="col-md-6 col-xs-12">
				<input type="hidden" name="exam_type" value="{{$exam_type_arr[$exam_type]}}">
				<div class="card card-hover-border-gray mb-3">
					<div class="card-body">

					<p>Proctoring Type</p>
					<div class="card border mb-3">
						<div class="card-body">
              <div class="row">
                <div class="col-md-6">
										<div class="form-group mb-3">
											<label class="form-label" for="type">Type</label>
											<select id="proctoring_type" name="proctoring_type" class="form-select select2" data-allow-clear="true" data-placeholder="Type">
												<option value="">Choose</option>
												<option value="auo">Automatic</option>
												<option value="cen">Center</option>
											</select>
										</div>
									</div>

                <div class="col-md-6">
									<div class="form-group mb-3">
										<label class="form-label" for="name">No. of students per invigilator</label>
										<input type="number" id="no_student_per_invigilator" name="no_student_per_invigilator" value="" class="form-control" placeholder="" step="=2" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" required>
									</div>
								</div>
              </div>	
						</div>
					</div>

						<h5><i class="ti ti-arrow-left"></i> Template Name Here</h5>

							<div class="row">
								<div class="col-md-6">
									<div class="form-group mb-2" id="exam_template_type_container">
										<label class="form-label" for="exam_template_type">{{ __('adminstaticword.Configuration') }} {{ __('adminstaticword.Type') }} </label>
										<p class="text-muted">Non-Sectional Exam</p>
									</div>
								</div>

								<div class="col-md-6" id="exam_schedule_type_container">
									<div class="form-group mb-2">
										<label class="form-label" for="schedule_type">{{ __('adminstaticword.schedule_type') }} </label>
										<p class="text-muted">Timer cannot be paused</p>
									</div>
								</div>
							</div>
						
						<div class="col-md-12 d-none">
							<div class="form-group mb-3" id="exam_config_type_container">
								<div class="form-check form-check-inline">
									<input class="form-check-input" type="radio" name="exam_config_type_back" id="inlineRadio1" value="M" disabled>

									<input class="form-check-input" type="hidden" name="exam_config_type"  value="M" >
									<label class="form-check-label" for="inlineRadio1">{{ __('adminstaticword.manual') }}</label>
								</div>
								<div class="form-check form-check-inline">
									<input class="form-check-input" type="radio" name="exam_config_type_back" id="inlineRadio2" value="m" checked disabled>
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
								<label class="form-label" for="name">{{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
								<input type="text" name="name" value="" class="form-control" placeholder="{{ __('adminstaticword.exam_title_placeholder')}} {{$exam_type_text}}">
							</div>
						</div>

						<div class="row d-none">
							<div class="col-md-6">
								<div class="form-group mb-3">
									<label for="defaultFormControlInput" class="form-label">{{__('adminstaticword.number_of_set')}}<span class="text-danger">*</span></label>
									<input type="text" name="number_of_set" value="{{$per_info->number_of_set}}" maxlength="150" class="form-control" placeholder="{{ __('adminstaticword.number_of_set')}}" required >
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group mb-3">
									<label for="defaultFormControlInput" class="form-label">{{__('adminstaticword.suffle_set')}}<span class="text-danger">*</span></label>
									<input type="text" name="number_of_suffle_set" value="{{$per_info->number_of_suffle_set}}" maxlength="150" class="form-control" placeholder="{{ __('adminstaticword.suffle_set')}}" required >
								</div>
							</div>
						</div>




						<div class="col-md-12">
							<div class="form-group mb-3">
								<label class="form-label" for="name">Full Marks<span class="text-danger">*</span></label>
								<input type="text" name="total_marks" value="" class="form-control" placeholder="">
							</div>
						</div>

						<div class="col-md-12 d-none">
							<div class="form-group mb-3">
								<div class="form-check form-check-inline">
									<input class="form-check-input online_off_line_exam" type="radio" name="exam_method" id="online_exam" value="on" checked>
									<label class="form-check-label" for="online_exam">{{ __('adminstaticword.Online') }} {{ __('adminstaticword.Exam') }}</label>
								</div>
								<div class="form-check form-check-inline">
									<input class="form-check-input online_off_line_exam" type="radio" name="exam_method" id="offline_exam" value="off">
									<label class="form-check-label" for="offline_exam">{{ __('adminstaticword.Offline') }} {{ __('adminstaticword.Exam') }}</label>
								</div>
							</div>
						</div>
						
						<div class="row d-none">
							<div class="col-md-6">
								<div class="form-group mb-2">
									<label class="form-label" for="examination_schedule_id">{{ __('adminstaticword.schedule') }}  <span class="text-danger"></span></label>
									<select id="examination_schedule_id" name="examination_schedule_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.schedule') }}">
										<option value="">Select {{ __('adminstaticword.schedule') }}</option>
										@foreach($schedule_list as $name)
										<option value="{{$name->examination_schedule_id }}">{{$name->schedule_title}}</option>
										@endforeach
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

						<div class="col-md-12">
							<div class="form-group mb-2">
								<label class="form-label" for="examination_name_id">{{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }} <span class="text-danger">*</span></label>
								<select id="examination_name_id" name="examination_name_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }}">
									<option value="">Select {{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }}</option>
									@foreach($exam_name as $name)
									<option value="{{$name->examination_name_id }}">{{$name->name}}</option>
									@endforeach
								</select>
							</div>
						</div>
						

						<div class="row">
							<div class="col-md-6">

								<input type="hidden" name="exam_template_type" value="{{$per_info->exam_template_type}}">

								<div class="form-group mb-2" id="exam_template_type_container">
									<label class="form-label" for="exam_template_type">{{ __('adminstaticword.Configuration') }} {{ __('adminstaticword.Type') }} <span class="text-danger">*</span></label>
									<select disabled id="exam_template_type" name="" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Configuration') }} {{ __('adminstaticword.Type') }}">


										<option value="">Select {{ __('adminstaticword.Configuration') }} {{ __('adminstaticword.Type') }}</option>
										<option value="ns" {{$per_info->exam_template_type == 'ns' ? 'selected' : ''}} >{{ __('adminstaticword.no_sectional') }}  {{$exam_type_text}}</option>
										<option value="st" {{$per_info->exam_template_type == 'st' ? 'selected' : ''}}>{{ __('adminstaticword.sectional_timed') }}  {{$exam_type_text}}</option>
										<option value="snt" {{$per_info->exam_template_type == 'snt' ? 'selected' : ''}}>{{ __('adminstaticword.sectional_nontimed') }}  {{$exam_type_text}}</option>
									</select>
								</div>
							</div>

							<div class="col-md-6">
								<div class="form-group mb-2 {{$per_info->exam_template_type == 'ns' ? 'd-none' : ''}}" id="number_of_section_container">
									<label class="form-label" for="number_of_section">Number of Section <span class="text-danger">*</span></label>

									<input type="hidden" name="number_of_section" value=" {{$number_of_section}}">

									<select disabled id="number_of_section" name="" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Configuration') }} {{ __('adminstaticword.Type') }}">
										@for ($i = 2; $i <= 9; $i++)
										<option value="{{$i}}" {{$number_of_section == $i ? 'selected' :''}}>{{$i}}</option>
										@endfor
									</select>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md col-xs-12" id="exam_schedule_type_container">
								<div class="form-group mb-2">
									<label class="form-label" for="schedule_type">{{ __('adminstaticword.schedule_type') }} <span class="text-danger">*</span></label>


									<input type="hidden" name="schedule_type" value=" {{$per_info->schedule_type}}">


									<select disabled id="schedule_type" name="schedule_type" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.schedule_type') }}">
										<option value="">Select {{ __('adminstaticword.schedule_type') }}</option>
										<option value="npt" {{$per_info->schedule_type == 'npt' ? 'selected' : ''}} >{{ __('adminstaticword.timer_doesnot_pause') }}</option>
										<option value="pt"  {{$per_info->schedule_type == 'pt' ? 'selected' : ''}}>{{ __('adminstaticword.timer_pauses') }}</option>
										<option value="nt" {{$per_info->schedule_type == 'nt' ? 'selected' : ''}} >{{ __('adminstaticword.no_timer') }}</option>
									</select>
								</div>
							</div>

							<div class="col-md col-xs-12">
								<div class="form-group mb-2">
									<label class="form-label" for="result_publish_type">{{ __('Result') }} {{ __('Type') }} <span class="text-danger">*</span></label>
									<select id="result_publish_type" name="result_publish_type" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('Result') }} {{ __('Type') }}">
									<option value="">Select {{ __('Result') }} {{ __('Type') }}</option>
									<option value="i" selected>{{ __('adminstaticword.Instance') }}</option>
									<option value="ba" >{{ __('adminstaticword.By') }} {{ __('adminstaticword.Admin') }}</option>
									<option value="pd" >{{ __('adminstaticword.Fixed') }} {{ __('adminstaticword.Date') }}</option>
									</select>
								</div>
							</div>
						</div>

						<div class="col-md-12">
							<div class="form-group mb-3 d-none" id="publish_time">
								<label class="form-label" for="publish_time">{{__('adminstaticword.Publish')}} Date & Time <span class="text-danger">*</span></label>
								<input type="text" name="publish_time" id="publish_time_val" class="form-control datetimepicker" placeholder="">
							</div>
						</div>
						
					</div>
				</div>
			</div>
			<div class="col-md-6 col-xs-12">
				<h6>{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Instruction') }}</h6>
				<div class="form-group mb-3">
					<textarea id="instruction" rows="8" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="instruction">{{$per_info->description}}</textarea>
				</div>
			</div>
			</div>
		</div>
	</div>

	
	<div id="exam_configuration"></div>
</form>
@endsection

@section('scripts')
<script type="text/javascript">
var route_template = "{{route('testGuard.exam_series.template', ['rapa_sc_id' => $rapa_sc_id, 'rapa_scdetails_id' => $rapa_scdetails_id,'type' => $type])}}?";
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

