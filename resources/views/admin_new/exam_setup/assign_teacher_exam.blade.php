@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('exam_setup')}}"> {{ __('adminstaticword.Examination').' '. __('adminstaticword.Center')}}</a>
</li>
@endsection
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center  flex-md-row flex-column mb-2">
      <a class="btn" href="{{route('exam_setup')}}"><i class="ti ti-arrow-left"></i></a>
      <h5 class="card-header m-lg-2 mb-2">{{__('adminstaticword.Assign')}} {{__('adminstaticword.Evaluator')}}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="nav-align-top mb-4">
          <ul class="nav nav-tabs nav-fill me-0 ms-0" role="tablist">
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$is_new == 'assing' ? 'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#navs-justified-home"
                data-table="1"
                aria-controls="navs-justified-home"
                aria-selected="true">
                {{ __('adminstaticword.Assigned')}} {{ __('adminstaticword.Evaluator')}}
              </button>
            </li>

            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$is_new != 'assing' ? 'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#navs-justified-profile"
                data-table="2"
                aria-controls="navs-justified-profile"
                aria-selected="false">
                {{ __('adminstaticword.Add') }} {{ __('adminstaticword.Evaluator') }}
              </button>
            </li>
          </ul>
          <div class="tab-content px-0">
            <div class="tab-pane fade {{$is_new == 'assing' ? 'show active' : ''}}" id="navs-justified-home" role="tabpanel">
              <div class="row">
                <div class="col-md-12 col-xl-12">
                  <div class="card shadow-none bg-transparent border mb-3">
                    <div class="card-body">
                      
                      <h5 class="card-title">How do you prefer to assign student to the Evaluator ? </h5>
                      @if($is_schedule_finished)
                        <div class="form-group mb-3" id="exam_config_type_container">
                          <div class="form-check form-check-inline">
                            <input class="form-check-input calculate_process" type="radio" name="season" id="inlineRadio1" mata-student="{{$count_student}}" mata-teacher="{{count($teacher_info)}}"  value="Manually" checked>
                            <label class="form-check-label" for="inlineRadio1">Manually</label>
                          </div>
                          <div class="form-check form-check-inline">
                            <input class="form-check-input calculate_process" type="radio" name="season" id="inlineRadio2" mata-student="{{$count_student}}" mata-teacher="{{count($teacher_info)}}"  value="Automatic">
                            <label class="form-check-label" for="inlineRadio2">Automatic</label>
                          </div>
                        </div>
                      @endif


                      <form id="exam_configuration_form" method="post" action="{{route('exam_setup.assignExamTeacherStudent',$per_info->examination_id)}}">
                      {{csrf_field()}}
                        <div class="table-responsive">
                          <table class="table">
                            <thead>
                              <tr>
                                <th>User Name</th>
                                @if($is_schedule_finished)
                                  <th>No. OF STUDENT</th>
                                @endif
                                <th>Action</th>
                              </tr>
                            </thead>
                            <tbody>
                            @if(count($teacher_info) > 0)

                              @foreach($teacher_info as $key=>$value)
                              <tr>
                                <td>{{$value->fname}} {{$value->lname}} : [{{$value->id}}] <br>
                                  <strong>Email:</strong> <small>{{$value->email}}</small>  <br>
                                  <strong>Role:</strong> <small>{{$value->role_name}}</small>
                                </td>
                                @if($is_schedule_finished)
                                <td><input type="text" name="assigned_teacher_student[{{$value->assign_exam_teacher_id}}]"  value="{{$value->student_count}}" class="form-control assigned_student_amount w-75"></td>
                                @endif
                                <td>
                                  <div class="dropdown">
                                    <a href="javascript:void(0);" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                      <i class="ti ti-dots-vertical"></i>
                                    </a>
                                    <div class="dropdown-menu">
                                      @if(\DB::table('adm_tran_assign_exam_teacher_student')->where('assign_exam_teacher__id', $value->assign_exam_teacher_id)->exists())
                                      <a class="dropdown-item" href="{{route('exam_setup.assignTeacherExamDetails',$value->assign_exam_teacher_id)}}"
                                        ><i class="ti ti-pencil me-1"></i> Edit</a
                                      >
                                      @else
                                          <a class="dropdown-item disabled" href="javascript:void(0);">
                                              <i class="ti ti-pencil me-1"></i> Edit
                                          </a>
                                      @endif
                                      <a class="dropdown-item"  href="{{route('exam_setup.assignTeacherExamDelete',$value->assign_exam_teacher_id)}}"
                                        ><i class="ti ti-trash me-1"></i> Delete</a
                                      >
                                    </div>
                                  </div>
                                </td>
                              </tr>
                              @endforeach

                            @else

                              <tr>
                                <td class="text-center" colspan="3"> No data available in table. </td>
                              </tr>

                            @endif 
                            </tbody>
                          </table>
                        </div>
                        @if(count($teacher_info)>0)
                        <div class="float-end mt-3 mb-3">
                          <a href="{{route('exam_setup.assignTeacherExam',$per_info->examination_id)}}" class="btn btn-outline-primary waves-effect">Clear All</a>&nbsp;
                          <button  type="submit" name="submit" value="submit" class="btn btn-primary" title="">{{ __('adminstaticword.Save') }}</button>
                        </div>
                        @endif
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="tab-pane fade {{$is_new != 'assing' ? 'show active' : ''}}" id="navs-justified-profile" role="tabpanel">
              <form id="exam_configuration_form" method="post" action="{{route('exam_setup.assignTeacherExam',$per_info->examination_id)}}">
                {{csrf_field()}}
                <div class="row mb-3">
                  <div class="col-md-4">
                    <select id="account" name="account" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}" style="width:100%">
                      <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</option>
                      @foreach($accounts as $account)
                      <option value="{{$account->academic_struct_id}}">{{$account->struct_name}}</option>
                      @endforeach
                    </select>
                  </div>
                  {{--<div class="col-md-4">
                    <select id="role" name="role" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.All') }} {{ __('adminstaticword.Role') }}" style="width:100%">
                      <option value="">{{ __('adminstaticword.All') }} {{ __('adminstaticword.Role') }}</option>
                      @foreach($role_list as $role)
                      <option value="{{$role->id}}">{{$role->role_name}}</option>
                      @endforeach
                    </select>
                  </div>!--}}
                  <div class="col-md-4 mt-0">
                    <label  name="search" id="search" class="btn btn-primary waves-effect waves-light m-0">Search</label>
                  </div> 
                </div>

                <div class="card-datatable table-responsive border">
                  <table class="datatables-ajax-1 table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>{{ __('adminstaticword.Name') }}</th>
                        <th>{{ __('adminstaticword.EmailId') }} </th>
                        <th>{{ __('adminstaticword.Action') }}</th>
                      </tr>
                    </thead>
                  </table>
                </div>

                {{--<div class="row mt-3">
                  <div class="col-md-4">
                    <select id="role_id" name="role_id" class="form-select select2 mt-2" data-allow-clear="true" data-placeholder="Select Role" style="width:100%" required>
                      <option value="">Select Role</option>
                      @if($role_list)
                        @foreach($role_list as $role)
                        <option value="{{$role->id}}">{{$role->role_name}}</option>
                        @endforeach
                      @endif
                    </select>
                  </div> !--}}
                


                  <div class="col-md-12 text-end mt-2">
                    <a href="{{route('exam_setup.assignTeacherExam',$per_info->examination_id)}}"  class="btn btn-outline-primary waves-effect">
                      Clear All
                    </a>
                    <button type="submit" name="submit" value="submit" class="btn btn-secondary waves-effect">Assign</button>
                  </div>

                </div>
              </form>

            </div>
            {{-- End Next tab !--}}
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
        <button type="button" class="btn btn-label-primary waves-effect me-2 mt-3 float-end" data-bs-dismiss="modal">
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
    is_new = "{!! $is_new !!}",
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/assign_teacher_exam.js")}}'></script>
@endsection  



  

