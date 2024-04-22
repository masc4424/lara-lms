@extends(view_admin.'/layouts.master')


@section('parent_title', __('adminstaticword.Examinations'))
@section('parent_url', __('#'))


@section('title', __('adminstaticword.Present'). ' '.__('adminstaticword.student') )
@section('body')

@if(Session::has('success') || Session::has('error'))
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
	@else
		<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
		<span class="alert-icon alert-icon-lg text-danger me-2">

			<i class="fa-solid fa-xmark"></i>
			</span>
			<div class="d-flex flex-column ps-1">
				<h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
				@if(Session::has('error_details'))
				<p class="mb-0 text-black-50">
				{{Session::get('error_details')}}
				</p>
				@php Session::forget('error_details'); @endphp
				@endif
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
	@endif
	
    
</div>
@php Session::forget('success');  Session::forget('error'); @endphp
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
						<input type="hidden" name="exam_schedule_foil_id" value="{{$foil_id}}">

						<div class="card-datatable table-responsive" data-ajax-url="{{route('schedule_exam_setup.presentStudent',[$foil_id])}}" data-exam-type="e" data-page="{{ __('adminstaticword.Exam') }} Schedule">

						
							<table class="datatables-ajax-e table">
								<thead>
									<tr>
										<th></th>
										<th>{{ __('adminstaticword.schedule') }} </th>
										<th>{{ __('adminstaticword.Course') }}</th>
										<th>Reg.No</th>										
										<th>Exam Paper</th>
										<th >{{ __('adminstaticword.Action') }}</th>
									</tr>
								</thead>
							</table>


							{{--<div class="row mt-3">
								<div class="col-md-4">
									<select id="examination_id" name="examination_id" class="form-select select2 mt-2" data-allow-clear="true" data-placeholder="Select Select Exam Paper set" style="width:100%" required>
									<option value="">Select Exam Paper set</option>

									@if($exam_paper)
										@foreach($exam_paper as $value)
										<option value="{{$value->examination_id}}">{{$value->exam_name}} {{$value->set}}</option>
										@endforeach

									@endif
									
									</select>
								</div>

								<div class="col-md-2">
									<select id="attendence_status" name="attendence_status" class="form-select select2 mt-2" data-allow-clear="true" data-placeholder="Select Present or Absent" style="width:100%" required>
										<option value="">Select Present or Absent</option>
										<option value="p">Present</option>
										<option value="a">Absent</option>
									</select>
								</div>

								<div class="col-md-6 text-end">
									<a href=""  class="btn btn-outline-primary waves-effect">
									Clear All
									</a>
									<button type="submit" name="submit" value="submit" class="btn btn-secondary waves-effect attenanceBtn">Assign</button>
								</div>

							</div>--}}



						</div>
				</div>

			</div>


			
		</div>
	</div>
</div>


@endsection
@section('scripts')
<script>
var upload_ans_sheet_url = "{!! $upload_ans_sheet_url !!}"
</script>
<script src='{{asset(theme."assets/page/present_student.js?v=".time())}}'></script>
@endsection  



  

