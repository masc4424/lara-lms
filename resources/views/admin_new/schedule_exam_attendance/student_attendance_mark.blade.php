@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Post-Examination</a>
</li>
@endsection
@section('title', __('adminstaticword.Attendance Sheet').' '.__('adminstaticword.Entry'))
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
							<a href="{{route('schedule_exam_setup.attendance', $schedule_details->examination_schedule_id)}}">
								<i class="ti ti-arrow-left text-muted"></i>
							</a>
						</div>
					</div>
				</div>
			</div>

			<div class="card shadow-sm border-0 rounded-3 mb-3">
				<div class="card-body py-3">
					<div class="row align-items-center">
						<div class="col-md-3">{{ __('adminstaticword.schedule') }} {{ __('adminstaticword.Name') }} : {{ $schedule_details->schedule_title}}</div>
						<div class="col-md-6">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }} : {{ $schedule_details->course_name}}</div>
					</div>
				</div>
			</div>


			{{--<div class="row g-2 mb-2">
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

						
							<div class="col-md-3">
								<select id="sort_by" name="sort_by" class="form-select select2 announcement_search" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
									<option value="">Sort By</option>
									<option value="id_desc">Relevance</option>
									<option value="date_asc">Date (Old to Recent)</option>
									<option value="date_desc">Date (Recent to Old)</option>
								</select>
								</div>

								<div class="col-md-3">
								<select id="status" name="status" class="form-select select2 announcement_search" data-allow-clear="true" data-placeholder="Status" style="width:100%">
								
									<option value="">All Status</option>
									<option value="on">Generate</option>
									<option value="off">In Progress</option>
								</select>
								</div>

					

						<div class="col-md-3 mb-3">
							<input type="text" name="exam_name" id="exam_name" value="" placeholder="Examination Name" class="form-control">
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
			</div> --}}


			<div class="card">
				<div class="card-body" id="navs-justified-profile">
					<form id="validation-form" method="post" action="{{route('schedule_exam_setup.markAllStudentAttendance')}}">
						{{csrf_field()}}
						<input type="hidden" name="exam_schedule_foil_id" value="{{$foil_id}}">
						<input type="hidden" id="examination_id" name="examination_id" value="{{isset($exam_paper) && !is_null($exam_paper) ? $exam_paper->examination_id : '' }}">

						<div class="card-datatable table-responsive" data-ajax-url="{{route('schedule_exam_setup.studentAttendance',[$foil_id])}}" data-exam-type="e" data-page="{{ __('adminstaticword.Exam') }} Schedule">

						
							<table class="datatables-ajax-e table">
								<thead>
									<tr>
										<th></th>
										<th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }}</th>
										<th>Reg.No</th>
										{{-- <th>{{ __('adminstaticword.Course') }}</th> --}}
										<th>{{ __('adminstaticword.Venue') }}</th>
										<th>{{ __('adminstaticword.Foil') }} No.</th>
										
										
										<!-- <th>Exam Paper</th> -->
										<th >{{ __('adminstaticword.Action') }}</th>
									</tr>
								</thead>
							</table>


							


						</div>

							{{-- <div class="divider divider-primary">
								<div class="divider-text">{{__('adminstaticword.Mark')}} {{__('adminstaticword.All')}} {{__('adminstaticword.Attandance')}}</div>
							</div> --}}
							<div class="row">
								{{--<div class="col-md-4">
									<select id="examination_id" name="examination_id" class="form-select select2 mt-2" data-allow-clear="true" data-placeholder="Select Select Exam Paper set" style="width:100%" required>
									<option value="">Select Exam Paper set</option>

									@if($exam_paper)
										@foreach($exam_paper as $value)
										<option value="{{$value->examination_id}}">{{$value->exam_name}} {{$value->set}}</option>
										@endforeach

									@endif
									
									</select>
								</div>

								<div class="col-md-3">
									<select id="attendence_status" name="attendence_status" class="form-select select2 mt-2" data-allow-clear="true" data-placeholder="Select Present or Absent" style="width:100%" required>
										<option value="">Select Present or Absent</option>
										<option value="p">Present</option>
										<option value="a">Absent</option>
									</select>
								</div>--}}

								

							</div>



						<div class="col-md-2 float-end">									
							<button type="submit" name="submit" value="submit" class="btn btn-primary waves-effect attenanceBtn">{{__('adminstaticword.Save')}} {{__('adminstaticword.Attandance')}}</button>
						</div>

					</form>
				</div>

			</div>


			
		</div>
	</div>
</div>


@endsection
@section('scripts')
<script>
var attendanceMarkUrl = "{!! $attendanceMarkUrl !!}"
</script>
<script src='{{asset(theme."assets/page/student_attendance_mark.js?v=".time())}}'></script>
@endsection  



  

