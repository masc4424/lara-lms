@extends(view_admin.'/layouts.master')


@section('parent_title', __('adminstaticword.Examinations'))
@section('parent_url', __('#'))


@section('title', __('adminstaticword.Examination').' '.__('adminstaticword.Centre'))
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

			<i class="ti ti-check ti-sm"></i>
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

						@if(permissionCheck(['exam_setup.exam.create']))
						

						<a href="{{route('schedule_exam_setup.edit', [$exam_data->examination_id,'exam'])}}" class="btn btn-primary waves-effect waves-light" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Page') }}">
							<i class="ti ti-pencil me-1"></i> {{ __("adminstaticword.Schedule") }} {{ __("adminstaticword.Examination") }} Configuration
						</a>
						@endif
						
					</div>
				</div>
			</div>

			<div class="card">
				<div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{route('schedule_exam_setup.schedule_details_wise_paper',[$examination_schedule_details_id])}}" data-exam-type="e" data-page="{{ __('adminstaticword.Exam') }}">
					<table class="datatables-ajax-e table">
						<thead>
							<tr>
								<th></th>
								<th>{{ __('adminstaticword.Exam') }}</th>
								<th>Set</th>
								<th>{{ __('adminstaticword.Duration') }} </th>
								
							{{--	<th>{{ __('adminstaticword.Schedule') }}</th> 
								<th>{{ __('adminstaticword.User') }}</th>
								
								<th>{{ __('adminstaticword.Selective_exam_paper') }}</th>
								<th>{{ __('adminstaticword.Approver_status') }}</th>
								<th>{{ __('adminstaticword.offLinePaperTruck') }}</th> !--}}
								<th>{{ __('adminstaticword.generate') }} {{ __('adminstaticword.paper') }}</th>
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
<script src='{{asset(theme."assets/page/schedule_wise_paper_exam.js?v=".time())}}'></script>
@endsection  



  

