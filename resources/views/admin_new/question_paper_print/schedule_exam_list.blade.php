@extends(view_admin.'/layouts.master')

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Print</a>
</li>
@endsection
@section('title', __('adminstaticword.Question').' '.__('adminstaticword.Paper').' '.__('adminstaticword.Print'))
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
						<h5 class="card-header">{{__('adminstaticword.Question').' '.__('adminstaticword.Paper').' '.__('adminstaticword.Print')}}</h5>
						<div class="col-md-6">
						
						</div>
						
					</div>
				</div>
			</div>

			<div class="row g-2 mb-2">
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
								{{__('adminstaticword.Advance')}} {{__('adminstaticword.Search')}}
							</button>
						</h2>
						<div
							id="accordionTwo"
							class="accordion-collapse collapse"
							aria-labelledby="headingTwo"
							data-bs-parent="#accordionExample">
							<div class="accordion-body">
								<div class="row justify-content-center1">
									<div class="col-md-4 mb-4">
										<input type="text" name="exam_name" id="exam_name" value="" placeholder="{{__('adminstaticword.Exam')}} {{__('adminstaticword.Name')}}" class="form-control">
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
				<div class="card-datatable table-responsive" data-ajax-url="{{route('question_paper_print.schedule_details_wise_paper_list')}}" data-exam-type="e" data-page="{{ __('adminstaticword.Exam') }}">
					<table class="datatables-ajax-e table">
						<thead>
							<tr>
								<th></th>
								<th>{{ __('adminstaticword.Exam') }}</th>
								<th>Set</th>								
								<th>{{ __('adminstaticword.offLinePaperTruck') }}</th>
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
<script src='{{asset(theme."assets/page/question_paper_print.js?v=".time())}}'></script>
@endsection  



  

