@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Post-Examination</a>
</li>
@endsection

{{-- @section('parent_title', __('adminstaticword.Examinations'), __('adminstaticword.Attandance'))
@section('parent_url', __('#')) --}}


@section('title', 'Attendance Sheet Entry')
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


									<div class="col-md-3 mb-3">
										

										<select id="examination_name_id" name="examination_name_id" class="form-select select2" data-next-id="examination_name_id" data-allow-clear="true" data-placeholder="All Examinations" style="width:100%">


											<option value="">Select Examination Name</option>

											@foreach($exam_name_list as $value)
												<option value="{{$value->examination_name_id}}">{{$value->name}}</option>
											@endforeach

										
										</select>
									</div>

								

									<div class="col-md-3 mb-3">
										

										<select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-allow-clear="true" data-placeholder="All Terms" style="width:100%" data-next-url="{{route('ajax.getProgramListByTerm')}}">


											<option value="">Term</option>

											@foreach($term_list as $value)
												<option value="{{$value->term_id}}">{{$value->term_name}}</option>
											@endforeach

										
										</select>
									</div>



									<div class="col-md-3 mb-3">
										<select id="program_id" name="program_id" class="form-select select2 filter_multi" data-next-id="course_id" data-allow-clear="true" data-placeholder="All {{ __('adminstaticword.Semesters') }}" style="width:100%" data-next-url="{{route('ajax.program_term_mst_course')}}">
											<option value="">Programme</option>

											@foreach($programs as $value)
												<option value="{{$value->program_id}}">{{$value->name}}</option>
											@endforeach


										
										</select>
									</div>

									<div class="col-md-3 mb-3">
										<select id="course_id" name="course_id" class="form-select hierarch_tagging select2" data-allow-clear="true" data-placeholder="All Courses" data-row="1"  next-url="{{route('ajax.getCourseTagging')}}" style="width:100%">
											<option value="">Course</option>

											@foreach($courses as $value)
												<option value="{{$value->mst_courses_id}}">{{$value->title}}</option>
											@endforeach
										</select>
									</div>


									<div id="dynamic_course_Structure">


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
				<div class="card-datatable table-responsive" data-ajax-url="{{route('schedule_exam_setup.attendance', $schedule_id)}}" data-exam-type="e" data-page="{{ __('adminstaticword.Exam') }} Schedule">
					<table class="datatables-ajax-e table">
						<thead>
							<tr>
								<th></th>
								<th>{{ __('adminstaticword.schedule') }} </th>
								<th>{{ __('adminstaticword.Course') }}</th>
								<th>{{ __('adminstaticword.Venue') }}</th>
								<th>{{ __('adminstaticword.Foil') }} No.</th>
								<th>{{ __('adminstaticword.student') }}</th>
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
<script src='{{asset(theme."assets/page/schedule_exam_attendance.js?v=".time())}}'></script>
@endsection  



  

