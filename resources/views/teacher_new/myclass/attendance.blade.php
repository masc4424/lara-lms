@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('teacher.myclass.completed.index') }}" class="text-black">{{ __('adminstaticword.myclass')}}</a>
</li>
@endsection

@section('title', __('adminstaticword.Mark') . ' ' . __('adminstaticword.Attendance'))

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

<div class="nav-align-top">
	<div class="tab-content px-0 bg-transparent shadow-none">
		<div class="tab-pane fade show active" id="examination_list" role="tabpanel">
            <div class="row">
				<div class="col-12">
					<div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4">
						<h5>Concrete & Raw Materials (12th of July, 2024)</h5>
                        <button class="btn btn-label-primary waves-effect waves-light ms-auto mb-2"> Total Students - 56</button>
					</div>
				</div>
			</div>
            <div class="card mt-2">
                <div class="card-body" id="navs-justified-profile">
                    <form id="exam_configuration_form" method="post" action="">
                        {{csrf_field()}}
                        <input type="hidden" name="" value="">

                        <!-- Radio buttons for All Present and All Absent -->
                        <div class="d-flex justify-content-center mb-3 gap-4">
                            <div class="form-check form-check-inline">
                                <label class="switch">
                                    <input type="checkbox" class="switch-input" name="present" value="" >
                                    <span class="switch-label px-0">{{ __('adminstaticword.All') }} Present</span>
                                    <span class="switch-toggle-slider mx-1">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                    </span>
                                </label>
                            </div>

                            <div class="form-check form-check-inline">
                                <label class="switch">
                                    <input type="checkbox" class="switch-input" name="absent" value="" >
                                    <span class="switch-label px-0">{{ __('adminstaticword.All') }} Absent</span>
                                    <span class="switch-toggle-slider mx-1">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                    </span>
                                </label>

                            </div>
                            
                        </div>

                        <hr>

                        <div class="card-datatable table-responsive" data-ajax-url="" data-page="students">    
                            <table class="datatables-ajax-e table">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>{{ __('adminstaticword.Action') }}</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
		</div>
	</div>
</div>

<div class="mt-2 mb-3 float-end">
    <a href=""  class="btn btn-outline-primary waves-effect">
    Clear All
    </a>
    <button type="submit" id="assignStudent" name="submit" value="submit" class="btn btn-secondary waves-effect" disabled>Submit</button>
</div>


@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/teacher/attendance.js")}}'></script>
@endsection