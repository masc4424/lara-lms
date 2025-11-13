@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
@endsection

{{-- @section('parent_title', __('adminstaticword.Examinations'))
@section('parent_url', __('#')) --}}


@section('title', 'Schedule Examination Centre')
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

<div class="nav-align-top mb-2">
	<div class="tab-content px-0 bg-transparent shadow-none">
		<div class="tab-pane fade show active" id="examination_list" role="tabpanel">
			<div class="row">
				<div class="col-12">
					<div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
						<div class="col-md-6">
						
						</div>
						
					</div>
				</div>
			</div>


			<div class="row">
				<div class="col-12">
					<div class="d-flex align-items-end justify-content-between flex-row gap-3 mb-3">
						<h5 class="card-header m-0">Schedule Examination Centre</h5>

						<div class="d-flex gap-2">
							{{-- @if($latest_schedule)
							<a href="" class="btn btn-primary waves-effect waves-light auto-paper-generate" data-schedule-id="{{ $latest_schedule->examination_schedule_id }}">
								{{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Create') }} {{ __('adminstaticword.Automatically') }}
							</a>
							@endif --}}

							@if(permissionCheck(['schedule_exam_assign_hod','All Permission'])) 
							<a href="{{route('assign_hod')}}" class="btn btn-primary waves-effect waves-light">
								{{ __('adminstaticword.assigned') }} {{ __('adminstaticword.HOD') }}
							</a>
							@endif
						</div>

					</div>
				</div>
			</div>


			<div class="row g-2 mb-2">
				<!-- <div class="col-md-2 mb-2">
				<button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
					<i class="ti ti-eye me-1"></i>Show Report
				</button>
				</div> -->
				<div class="accordion mt-2" id="accordionExample">
					<div class="card accordion-item">
						<h2 class="accordion-header" id="headingTwo">
						<button
							type="button"
							class="accordion-button collapsed"
							data-bs-toggle="collapse"
							data-bs-target="#accordionTwo"
							aria-expanded="true"
							aria-controls="accordionTwo">
							Advance Search
						</button>
						</h2>
						<div
						id="accordionTwo"
						class="accordion-collapse collapse"
						aria-labelledby="headingTwo"
						data-bs-parent="#accordionExample">
						<div class="accordion-body">
							<div class="row justify-content-center1">

							
								<div class="col-md-4">
									<select id="sort_by" name="sort_by" class="form-select select2 announcement_search" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
										<option value="">Sort By</option>
										<option value="id_desc">Relevance</option>
										<option value="date_asc">Date (Old to Recent)</option>
										<option value="date_desc">Date (Recent to Old)</option>
									</select>
									</div>

									{{-- <div class="col-md-3">
									<select id="status" name="status" class="form-select select2 announcement_search" data-allow-clear="true" data-placeholder="All Statuses" style="width:100%">
									
										<option value="">All Status</option>
										<option value="on">Generate</option>
										<option value="off">In Progress</option>
									</select>
									</div> --}}

									<div class="col-4">
										<div>
												<select id="schedule_id" class="form-select select2 filter_data" name="schedule_id" data-next-id="examination_schedule_details" data-next-value="" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Schedule')}}">
												<option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Schedule')}}</option>
													@foreach($schedule_list as $schedule)
													<option value="{{$schedule->examination_schedule_id}}">{{$schedule->schedule_title}}</option>
													@endforeach
											</select>
										</div>
									</div>

									<div class="col-md-4">
										<div class="form-group mb-3">
											<select id="university_program_id" name="university_program_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}">
												<option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}</option>
												@foreach($programs as $program)
													<option value="{{ $program->university_program_id }}">{{ $program->name }}</option>
												@endforeach
											</select>
										</div>
									</div>

									<div class="col-md-4 mb-3">
										<input type="text" name="exam_name" id="exam_name" value="" placeholder="Course Name" class="form-control">
									</div>

									<div class="col-md-4 mb-3">
										<input type="text" name="course_code" id="course_code" value="" placeholder="Course Code" class="form-control">
									</div>
							</div>
							<div class="justify-content-center mt-3 text-center">
							<a href="" class="btn btn-label-primary waves-effect">
								Reset
							</a>
							<button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
							</div>
						</div>
						</div>
					</div>
				</div>
			</div>


			<div class="card">
				<div class="card-datatable table-responsive" data-ajax-url="{{route('schedule_exam_setup')}}" data-exam-type="e" data-page="{{ __('adminstaticword.Exam') }} Schedule">
					<table class="datatables-ajax-e table">
						<thead>
							<tr>
								<th></th>
								<th>{{ __('adminstaticword.schedule') }} Title</th>
								<th>{{ __('adminstaticword.Term') }} </th>
								<th>{{ __('adminstaticword.Course') }}</th>
								<th >{{ __('adminstaticword.Action') }}</th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>


@endsection
@section('scripts')
<script>
	var autopapergenerate = "{{ route('create.schedule.paper.automatically') }}";
</script>
<script src='{{asset(theme."assets/page/schedule_exam_center.js?v=".time())}}'></script>
@endsection  



  

