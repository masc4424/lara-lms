@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.Examination').' '.__('adminstaticword.Centre'))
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Examination')}} {{__('adminstaticword.Centre')}}</h5>
    </div>
  </div>
</div>

<div class="nav-align-top mb-2">
	<div class="card text-center">
		<div class="card-header py-2">
			<ul class="nav nav-pills nav-fill" role="tablist">
				<li class="nav-item" role="presentation">
					<button type="button" 
						class="nav-link active" 
						role="tab" 
						data-bs-toggle="tab" 
						data-bs-target="#examination_list" 
						data-exam-type="e" 
						aria-controls="examination_list" 
						aria-selected="true">
						{{ __('adminstaticword.Examinations') }}
						<!-- <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-danger ms-1">12</span> -->
					</button>
				</li>
				<li class="nav-item" role="presentation">
					<button type="button" 
						class="nav-link" 
						role="tab" 
						data-bs-toggle="tab" 
						data-bs-target="#quiz_list" 
						data-exam-type="q" 
						aria-controls="quiz_list" 
						aria-selected="false" 
						tabindex="-1">
						{{ __('adminstaticword.Quizzes') }}
						<!-- <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger ms-1">1</span> -->
					</button>
				</li>
				<li class="nav-item" role="presentation">
					<button type="button" 
						class="nav-link" 
						role="tab" 
						data-bs-toggle="tab" 
						data-bs-target="#assignment_list" 
						data-exam-type="a" 
						aria-controls="assignment_list" 
						aria-selected="false" 
						tabindex="-1">
						{{ __('adminstaticword.Assignments') }}
						<!-- <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger ms-1">1</span> -->
					</button>
				</li>
			</ul>
		</div>
	</div>
	<div class="tab-content px-0 bg-transparent shadow-none">
		<div class="tab-pane fade show active" id="examination_list" role="tabpanel">
			<div class="row">
				<div class="col-12">
					<div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
						<div class="col-md-6">
						
						</div>
						<a href="{{route('exam_setup.create', 'exam')}}" class="btn btn-primary waves-effect waves-light" data-action="{{route('exam_setup.create', 'exam')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Page') }}">
							<i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Examination") }}
						</a>
					</div>
				</div>
			</div>


			<form class="row g-2 mb-2" id="validation-form" method="get" action="{{route('reports.examinations')}}" enctype="multipart/form-data">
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
              <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="" data-allow-clear="true" data-placeholder="Term">
                <option value="">Term</option>
               
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="" data-allow-clear="true" data-placeholder="Programme">
                <option value="">Programme</option>
               
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="course_id" name="course_id" class="form-select select2" data-allow-clear="true" data-placeholder="Course" style="width:100%">
                <option value="">Course</option>
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="exam_type" name="exam_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="Exam Type">
                <option value="">Exam Type</option>
                
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="status" name="status" class="form-select select2" data-allow-clear="true" data-placeholder="Status">
                <option value="">Status</option>
                <option value="1">Running</option>
                <option value="2">Upcoming</option>
                <option value="3">Completed</option>
              </select>
            </div>
          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="javascript:void(0);" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Search</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>
			<div class="card">
				<div class="card-datatable table-responsive" data-ajax-url="{{route('exam_setup')}}" data-exam-type="e" data-page="{{ __('adminstaticword.Exam') }}">
					<table class="datatables-ajax-e table">
						<thead>
							<tr>
								<th>{{ __('adminstaticword.Exam') }}</th>
								<th>{{ __('adminstaticword.Duration') }} </th>
								<th>{{ __('adminstaticword.Students') }}</th>
								<th>{{ __('adminstaticword.Schedule') }}</th>
								<th>{{ __('adminstaticword.Teachers') }}</th>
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
						<a href="{{route('exam_setup.create', 'quiz')}}" class="btn btn-primary waves-effect waves-light" data-action="{{route('exam_setup.create', 'exam')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Page') }}">
							<i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Quiz") }}
						</a>
					</div>
				</div>
			</div>

			<form class="row g-2 mb-2" id="validation-form" method="get" action="{{route('reports.examinations')}}" enctype="multipart/form-data">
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
              <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="" data-allow-clear="true" data-placeholder="Term">
                <option value="">Term</option>
               
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="" data-allow-clear="true" data-placeholder="Programme">
                <option value="">Programme</option>
               
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="course_id" name="course_id" class="form-select select2" data-allow-clear="true" data-placeholder="Course" style="width:100%">
                <option value="">Course</option>
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="exam_type" name="exam_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="Exam Type">
                <option value="">Exam Type</option>
                
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="status" name="status" class="form-select select2" data-allow-clear="true" data-placeholder="Status">
                <option value="">Status</option>
                <option value="1">Running</option>
                <option value="2">Upcoming</option>
                <option value="3">Completed</option>
              </select>
            </div>
          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="javascript:void(0);" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Search</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

			<div class="card">
				<div class="card-datatable table-responsive" data-ajax-url="{{route('exam_setup')}}" data-exam-type="q" data-page="{{ __('adminstaticword.Quiz') }}">
					<table class="datatables-ajax-q table">
						<thead>
							<tr>
								<th>{{ __('adminstaticword.Quiz') }}</th>
								<th>{{ __('adminstaticword.Duration') }} </th>
								<th>{{ __('adminstaticword.Students') }}</th>
								<th>{{ __('adminstaticword.Schedule') }}</th>
								<th>{{ __('adminstaticword.Teachers') }}</th>
								<th>{{ __('adminstaticword.Status') }}</th>
								<th >{{ __('adminstaticword.Action') }}</th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
		<div class="tab-pane fade" id="assignment_list" role="tabpanel">
			<div class="row">
				<div class="col-12">
					<div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
						<div class="col-md-6">
							
						</div>
						<a href="{{route('exam_setup.create', 'assignment')}}" class="btn btn-primary waves-effect waves-light " data-action="{{route('exam_setup.create', 'exam')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Page') }}">
							<i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Assignment") }}
						</a>
					</div>
				</div>
			</div>


			<form class="row g-2 mb-2" id="validation-form" method="get" action="{{route('reports.examinations')}}" enctype="multipart/form-data">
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
              <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="" data-allow-clear="true" data-placeholder="Term">
                <option value="">Term</option>
               
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="" data-allow-clear="true" data-placeholder="Programme">
                <option value="">Programme</option>
               
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="course_id" name="course_id" class="form-select select2" data-allow-clear="true" data-placeholder="Course" style="width:100%">
                <option value="">Course</option>
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="exam_type" name="exam_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="Exam Type">
                <option value="">Exam Type</option>
                
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="status" name="status" class="form-select select2" data-allow-clear="true" data-placeholder="Status">
                <option value="">Status</option>
                <option value="1">Running</option>
                <option value="2">Upcoming</option>
                <option value="3">Completed</option>
              </select>
            </div>
          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="javascript:void(0);" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Search</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>
			<div class="card">
				<div class="card-datatable table-responsive" data-ajax-url="{{route('exam_setup')}}" data-exam-type="a" data-page="{{ __('adminstaticword.Assignment') }}">
					<table class="datatables-ajax-a table">
						<thead>
							<tr>
								<th>{{ __('adminstaticword.Assignment') }}</th>	
								<th>{{ __('adminstaticword.Duration') }} </th>
								<th>{{ __('adminstaticword.Students') }}</th>
								<th>{{ __('adminstaticword.Schedule') }}</th>
								<th>{{ __('adminstaticword.Teachers') }}</th>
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
@section('scripts')
<script src='{{asset(theme."assets/page/exam_center.js")}}'></script>
@endsection  



  

