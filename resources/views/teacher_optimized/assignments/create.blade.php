@extends(theme_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('teacher.assignments')}}" class="text-black">{{__('adminstaticword.Assignments')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Create'))
@section('stylesheets')
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.min.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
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

<form id="exam_configuration_form" method="post" action="{{ $route_create }}">
	{{csrf_field()}}
	<div id="wizard-validation" class="bs-stepper linear">
		<div class="bs-stepper-header">
			<div class="step active" data-target="#account-details-validation">
				<button type="button" class="step-trigger" aria-selected="true">
					<span class="bs-stepper-circle">1</span>
					<span class="bs-stepper-label mt-1">
						<span class="bs-stepper-title">{{ __('adminstaticword.Assignment_setting') }}</span>
						<!-- <span class="bs-stepper-subtitle">Setup Exam Settings</span> -->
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
						<!-- <span class="bs-stepper-subtitle">Add Questions to exam paper</span> -->
					</span>
				</button>
			</div>
		</div>
		<div class="bs-stepper-content">
			<div class="row">
			<div class="col-md-6 col-xs-12">
				<input type="hidden" name="exam_type" value="a">
				<div class="card card-hover-border-gray mb-3">
					<div class="card-body">
						<div class="col-md-12">
							<div class="form-group mb-3">
								<label class="form-label" for="name">{{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
								<input type="text" name="name" value="" class="form-control" placeholder="Enter {{$exam_type_text}} Title">
							</div>
						</div>
            <div class="col-md-12">
              <label class="form-label">{{__('adminstaticword.Course')}} <span class="text-danger">*</span></label>
              <div class="form-group mb-3">
                <select id="course_id" name="course_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a {{ __('adminstaticword.Course') }}">
                  <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}</option>
                  @foreach($course_list as $course)
                  <option value="{{$course->id}}">{{$course->title}}</option>
                  @endforeach
                </select>
              </div>
            </div>
						<div class="row">
							<div class="col-md-4">
								<div class="form-group mb-3">
									<label class="form-label" for="total_number_question">{{__('adminstaticword.Total')}} {{__('adminstaticword.question')}} <span class="text-danger">*</span></label>
									<input  required name="total_number_question" type="number" value="" data-index="0" class="form-control total-number-question clear_txt" placeholder="" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group mb-3">
									<label class="form-label" for="total_number_question">{{__('adminstaticword.Pass')}} {{__('adminstaticword.Marks')}} <span class="text-danger">*</span></label>
									<input value="" name="pass_marks" type="text" class="form-control" placeholder="" required oninput="this.value = this.value.match(/^\d*\.?\d{0,2}$/) ? this.value : this.value.slice(0, -1)" />
								</div>
							</div>
              <div class="col-md-4">
                <div class="form-group mb-3">
                  <label class="form-label" for="name">Total Marks <span class="text-danger">*</span></label>
                  <input type="text" name="total_marks" value="" class="form-control" placeholder="" required oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)">
                </div>
              </div>							
						</div>
						<div class="row">
							<div class="col-md col-xs-12">
								<div class="form-group mb-3">
									<label class="form-label" for="publish_date">Publish Date and Time <span class="text-danger">*</span></label>
									<div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimepickerStart" data-enddatepicker=".end-datetimepicker">
										<input type="text" id="start_date" name="start_date" class="form-control" autocomplete="off" data-input>
										<span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
									</div>
								</div>
							</div>
							<div class="col-md col-xs-12">
								<div class="form-group mb-3">
									<label class="form-label" for="name">Expiry Date and Time <span class="text-danger">*</span></label>
									<div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimepickerEnd">
										<input type="text" id="end_date" name="end_date" class="form-control" autocomplete="off" data-input>
										<span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
									</div>
								</div>
							</div>							
						</div>

						<div class="row">
							<div class="col-md col-xs-12">
								<div class="form-group mb-3">
									<label class="form-label" for="result_publish_type">{{ __('Result') }} {{ __('Type') }} <span class="text-danger">*</span></label>
									<select id="result_publish_type" name="result_publish_type" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('Result') }} {{ __('Type') }}">
									<option value="">Select {{ __('Result') }} {{ __('Type') }}</option>
									<option value="ba" >{{ __('adminstaticword.By') }} {{ __('adminstaticword.Admin') }}</option>
									<option value="pd" >{{ __('adminstaticword.Fixed') }} {{ __('adminstaticword.Date') }}</option>
									</select>
								</div>
							</div>
              <div class="col-md">
                <div class="form-group mb-3 d-none" id="publish_time">        
                  <label class="form-label" for="name">Select Date and Time <span class="text-danger">*</span></label>
									<div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimepickerPublish">
										<input type="text" id="publish_time" name="publish_time" class="form-control"  autocomplete="off" data-input>
										<span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
									</div>
                </div>
              </div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-xs-12">
				<h6>Assignment Instruction</h6>
				<div class="form-group mb-3">
					<textarea id="instruction" rows="8" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="instruction"></textarea>
				</div>
			</div>
			</div>
		</div>
	</div>
	
	<div class="col-12">
    <button class="btn btn-primary mt-3 waves-effect waves-light float-end">
      Proceed to add questions
    </button>
    <button type="reset" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Clear All</button>
  </div>
</form>

@endsection

@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script> 
@endsection

@section('scripts')
  <script src='{{asset(theme."assets/page/teacher/assignments_form.js?v=".RELEASE_VERSION)}}'></script>
@endsection