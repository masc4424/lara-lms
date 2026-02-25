@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Print')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Attendance Sheet').' '.__('adminstaticword.Print'))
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
		<div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
			<h5 class="card-header">{{__('adminstaticword.Attendance Sheet')}} {{__('adminstaticword.Print')}}</h5>	
			<button type="button" id="printAll" class="btn btn-success waves-effect waves-light" disabled>
				<i class="ti ti-printer me-1"></i>Print All
			</button>					
		</div>
	</div>
</div>

<div class="accordion mb-4" id="accordionExample">
	<div class="card accordion-item">
		<h6 class="accordion-header" id="headingTwo">
			<button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">{{__('adminstaticword.Search')}}</button>
		</h6>
		<div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			<div class="accordion-body">
				<div class="row justify-content-center1">
					<div class="col-md-4 mb-2">
						<label for="examination_schedule_id">{{__('adminstaticword.Schedule')}} <span class="text-danger">*</span></label>
						<select id="examination_schedule_id" name="examination_schedule_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Schedule')}}" data-next-id="university_program_id" data-next-url="{{route('ajax.getUniversityProgramBySchedule')}}" data-next-value="{{$university_program_id}}" required>
							<option value=""></option>
							@foreach($examination_schedules as $examination_schedule)
								<option value="{{$examination_schedule->examination_schedule_id}}" @if($examination_schedule->examination_schedule_id == $examination_schedule_id) selected  @endif >{{$examination_schedule->schedule_title}}</option>
							@endforeach
						</select>
					</div>
					<div class="col-md-4 mb-2">
						<label for="university_program_id">{{__('adminstaticword.Program')}} </label>
						<select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Program')}}" data-next-id="program_id" data-next-url="{{route('ajax.getTermCategoryByProgram')}}" data-next-value="{{$program_id}}">
						</select>
					</div>
					<div class="col-md-4 mb-2">
						<label for="program_id">{{__('adminstaticword.semester')}}</label>
						<select id="program_id" name="program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.semester')}}" data-next-id="mst_courses_id" data-next-url="{{route('ajax.getCourseByUnivProgramAndProgram')}}">
						</select>
					</div>
					<div class="col-md-4 mb-3">
						<label for="mst_courses_id">{{__('adminstaticword.Course')}}</label>
						<select id="mst_courses_id" class="form-select select2" name="mst_courses_id" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Course')}}">
						</select>
					</div>

					<div class="col-md-4 mb-3 form-group">
            <label for="datetime">{{ __('adminstaticword.Date') }} </label>
            <div class="input-group datetimepicker datetimepicker-disable-past has-end-datetimepicker" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd">
							<input type="text" id="datetime" name="datetime" class="form-control" placeholder="DD-MM-YYYY" autocomplete="off" data-input>
							<span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
						</div>
          </div>
				</div>

				<div class="justify-content-center mt-3 text-center">
					<a href="" class="btn btn-label-primary waves-effect">Reset</a>
					<button type="submit" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="card">
	<div class="card-datatable table-responsive" data-ajax-url="{{route('attendance_sheet_print.index')}}" data-page="{{ __('adminstaticword.Exam') }} Schedule">
		<table class="datatables-ajax table">
			<thead>
				<tr>
					<th></th>
					<th>{{ __('adminstaticword.schedule') }} </th>
					<th>{{ __('adminstaticword.Course') }}</th>
					<th>{{ __('adminstaticword.Venue') }}</th>
					<th>{{ __('adminstaticword.Foil') }}</th>
					<th>{{ __('adminstaticword.student') }}</th>
					<th >{{ __('adminstaticword.Action') }}</th>
				</tr>
			</thead>
		</table>
	</div>
</div>

@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/attendance_sheet_print.js?v=".time())}}'></script>
@endsection