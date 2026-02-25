@extends(view_admin.'/layouts.master')


@section('parent_title', __('adminstaticword.Examinations'))
@section('parent_url', __('#'))


@section('title', __('adminstaticword.Assigned').' '.__('adminstaticword.Evaluator'))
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

			

			<div class="card">
				<div class="card-datatable table-responsive" data-ajax-url="{{route('schedule_exam_setup.paper_allotment.schedule_details_wise_paper',[$examination_schedule_details_id])}}" data-exam-type="e" data-page="{{ __('adminstaticword.Exam') }}">
					<table class="datatables-ajax-e table">
						<thead>
							<tr>
								<th></th>
								<th>{{ __('adminstaticword.Exam') }}</th>
								<th>Set</th>
								{{-- <th>No. of total student</th>
								<th>No. of allocated student</th>
								<th>Not allocate student</th> --}}
								<th>Assign Evaluator</th>






							{{--	<th>{{ __('adminstaticword.Duration') }} </th>
								<th>{{ __('adminstaticword.Students') }}</th>
								<th>{{ __('adminstaticword.Schedule') }}</th>
								
								<th>{{ __('adminstaticword.Selective_exam_paper') }}</th>
								<th>{{ __('adminstaticword.Approver_status') }}</th>
								<th>{{ __('adminstaticword.offLinePaperTruck') }}</th> !--}}
								{{-- <th >{{ __('adminstaticword.Action') }}</th> --}}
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
<script src='{{asset(theme."assets/page/schedule_wise_paper_exam_allotment.js?v=".time())}}'></script>
@endsection  



  

