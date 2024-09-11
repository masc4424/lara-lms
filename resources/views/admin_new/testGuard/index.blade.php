@extends(view_admin.'/layouts.master')


@section('parent_title', __('adminstaticword.Examinations'))
@section('parent_url', __('#'))


@section('title', 'TestGUARD Exam')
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
			<div class="row">
				<div class="col-12">
					<div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
						<div class="col-md-6">
						
						</div>

						{{-- @if(permissionCheck(['exam_setup.exam.create'])) --}}
						<a href="{{route('testGuard.create')}}" class="btn btn-primary waves-effect waves-light" data-action="{{route('testGuard.create')}}" data-title="">
							<i class="ti ti-plus me-1"></i>TestGUARD Exam
						</a>
						{{-- @endif --}}
						
						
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

                
                	<div class="col-md-3">
			              <select id="sort_by" name="sort_by" class="form-select select2 announcement_search" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
			                <option value="">Sort By</option>
			                <option value="id_desc">Relevance</option>
			                <option value="date_asc">Date (Old to Recent)</option>
			                <option value="date_desc">Date (Recent to Old)</option>
			              </select>
			            </div>

			            <div class="col-md-3">
			              <select id="status" name="status" class="form-select select2 announcement_search" data-allow-clear="true" data-placeholder="All Statuses" style="width:100%">
			              
			                <option value="">All Statuses</option>
			                <option value="on">Generated</option>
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
      </div>
			<div class="card">
				<div class="card-datatable table-responsive" data-ajax-url="{{route('testGuard')}}" data-page="">
					<table class="datatables-ajax-e table display nowrap">
						<thead>
							<tr>
								<th></th>
								<th>Exam Name</th>
								<th>Slots</th>
								<th>Center</th>
								<th>Students</th>
								<th>Paper</th>
								<th>{{ __('adminstaticword.Status') }}</th>
								<th >{{ __('adminstaticword.Action') }}</th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
		<div class="tab-pane fade" id="quiz_list" role="tabpanel">
			<div class="row">
				<div class="col-12">
					<div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
						<div class="col-md-6">
						
						</div>

						@if(permissionCheck(['exam_setup.quiz.create']))
						<a href="{{route('exam_setup.create', 'quiz')}}" class="btn btn-primary waves-effect waves-light" data-action="{{route('exam_setup.create', 'exam')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Page') }}">
							<i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Quiz") }}
						</a>
						@endif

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


                	<div class="col-md-3">
			              <select id="sort_by" name="sort_by" class="form-select select2 announcement_search" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
			                <option value="">Sort By</option>
			                <option value="id_desc">Relevance</option>
			                <option value="date_asc">Date (Old to Recent)</option>
			                <option value="date_desc">Date (Recent to Old)</option>
			              </select>
			            </div>

			            <div class="col-md-3">
			              <select id="status" name="status" class="form-select select2 announcement_search" data-allow-clear="true" data-placeholder="All Statuses" style="width:100%">
			              
			                <option value="">All Statuses</option>
			                <option value="on">Generate</option>
			                <option value="off">In Progress</option>
			              </select>
			            </div>




                  <div class="col-md-3 mb-3">
                    <input type="text" name="exam_name" id="exam_name" value="" placeholder="Quiz Name" class="form-control">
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
				<div class="card-datatable table-responsive" data-ajax-url="{{route('testGuard')}}" data-exam-type="" data-page="">
					<table class="datatables-ajax-q table">
						<thead>
							<tr>
								<th></th>
								<th>Exam Name</th>
								<th>Slots</th>
								<th>Students</th>
								<th>Paper</th>
								<th>{{ __('adminstaticword.Status') }}</th>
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
{{-- @section('scripts')
<script src='{{asset(theme."assets/page/exam_center.js?v=".time())}}'></script>
@endsection   --}}
