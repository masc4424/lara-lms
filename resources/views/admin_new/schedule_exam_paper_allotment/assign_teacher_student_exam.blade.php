@extends(view_admin.'/layouts.master')
@section('parent_url', route('schedule_exam_setup.exampaperallotment'))
@section('parent_title', __('adminstaticword.Assigned').' '. __('adminstaticword.Evaluator'))
@section('title',$per_info->name)
@section('body')

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-2">
      <h5 class="card-header">{{__('adminstaticword.Assign')}} {{__('adminstaticword.Evaluator')}}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="nav-align-top mb-4">

            <div class="tab-pane fade show active" id="navs-justified-profile" role="tabpanel">
              <form id="exam_configuration_form" method="post" action="{{route('schedule_exam_setup.paper_allotment.reAllocateStudent',$per_info->examination_id)}}">
                {{csrf_field()}}
                <input type="hidden" value="{{$teacher_info->assign_exam_teacher_id}}" name="from_assign_exam_teacher_id">
                <div class="row">
                  <div class="col-12">
                    <div class="d-flex gap-2 mb-3">

                      <div class="col-md-3">
                        <select class="form-select select2" data-allow-clear="true" data-placeholder="Select from" style="width:100%" disabled="disabled">
                          @if($teacher_info)
                            <option value="{{$teacher_info->assign_exam_teacher_id}}" selected>{{$teacher_info->full_name}}</option>
                          @endif
                         
                        </select>
                      </div>

                      <div class="col-md-3">
                        <select id="assign_exam_teacher_id" name="assign_exam_teacher_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Teacher To Assign" style="width:100%" required>
                          <option value="">Move to Another Teacher</option>
                          @if($teacher_list)
                            @foreach($teacher_list as $teacher)
                            <option value="{{$teacher->assign_exam_teacher_id}}">{{$teacher->fname}} {{$teacher->lname}}</option>
                            @endforeach
                          @endif
                         
                        </select>
                      </div>

                      {{--<div class="col-md-2 mt-lg-n1">
                        <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
                      </div>--}}

                    </div>
                  </div>
                </div>

                <div class="card-datatable table-responsive border">
                  <table class="datatables-ajax-1 table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Registration') }} {{ __('adminstaticword.No') }}</th>
                        {{--<th>{{ __('adminstaticword.EmailId') }} </th>
                        <th>{{ __('adminstaticword.Action') }}</th>--}}
                      </tr>
                    </thead>
                  </table>
                </div>

                <div class="row mt-3">

                  <div class="col-md-4">
                    {{--<select id="role_id" name="role_id" class="form-select select2 mt-2" data-allow-clear="true" data-placeholder="Select Role" style="width:100%" required>
                      <option value="">Select Role To Assign</option>
                      @if($role_list)
                        @foreach($role_list as $role)
                        <option value="{{$role->id}}">{{$role->role_name}}</option>
                        @endforeach
                      @endif
                    </select>--}}
                  </div> 
                


                  <div class="col-md-8 text-end">
                    <a href=""  class="btn btn-outline-primary waves-effect">
                      Clear All
                    </a>
                    <button type="submit" name="submit" value="submit" class="btn btn-secondary waves-effect roleAssign">Re-allocate</button>
                  </div>

                </div>
              </form>

            </div>

        </div>
      </div>
    </div>
  </div>
</div>



<div class="modal fade" id="backDropModal" data-id="academicStructureModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" id="validation-form" method="post" action="">
      {{ csrf_field() }}
      <div class="modal-header justify-content-center">
        <h5 class="modal-title text-center" id="backDropModalTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      
      </div>
      <div class="modal-footer justify-content-center">

        <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('adminstaticword.Submit') }}</button>
        <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">
          {{ __('adminstaticword.cancel') }}
        </button>
      </div>
    </form>
  </div>
</div>

 
@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Teacher')}}",
    ajaxUrl = "{!! $dt_ajax_url_new !!}",
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/paper_reallotment_user.js")}}'></script>
@endsection  



  

