@extends(view_admin.'/layouts.master')


@section('parent_title','Reports & Analytics')
@section('parent_url', __('#'))


@section('title', 'SMS Data Exchange ')
@section('body')


<style type="text/css">
@media (min-width: 1400px) {
    .container-xxl, .container-xl, .container-lg, .container-md, .container-sm, .container {
        max-width: 100%;
    }
}
</style>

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

@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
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

<div class="nav-align-top mb-2">
	<div class="tab-content px-0 bg-transparent shadow-none p-0">
		<div class="tab-pane fade show active" id="examination_list" role="tabpanel">
			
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
      </div>
			<div class="card">
				<div class="card-datatable table-responsive" data-ajax-url="{{route('reports.exam_export_list')}}" data-exam-type="e" data-page="{{ __('adminstaticword.Exam') }}">
					<table class="datatables-ajax-e table display nowrap">
						<thead>
							<tr>
								<!-- <th></th> -->
								<th>{{ __('adminstaticword.Exam') }}</th>
								<th>{{ __('adminstaticword.Students') }}</th>
								<th>{{ __('adminstaticword.Schedule') }}</th>
						{{--		<th>{{ __('adminstaticword.Status') }}</th>  !--}}
                <th>SMS Data Exchange Status</th>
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
<script src='{{asset(theme."assets/page/exam_export_list.js?v=".time())}}'></script>
@endsection  



  

