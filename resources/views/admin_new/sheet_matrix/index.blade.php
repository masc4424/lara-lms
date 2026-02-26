@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>

@endsection
@section('title', __('adminstaticword.Sheet').' '.__('adminstaticword.Matrix'))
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


			<div class="card">
				<div class="card-datatable table-responsive" data-ajax-url="{{route('sheet_matrix.index')}}" data-exam-type="e" data-page="{{ __('adminstaticword.Sheet') }} {{ __('adminstaticword.Matrix') }}">
					<table class="datatables-ajax-e table">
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
		</div>
	</div>
</div>


@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/sheet_matrix.js?v=".time())}}'></script>
@endsection  



  

