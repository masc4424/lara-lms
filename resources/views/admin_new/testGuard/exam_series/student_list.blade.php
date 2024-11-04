@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', $schedule_details_info->s_name)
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
      <a href="" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div>
        <h5 class="mb-1">Students</h5>
        <h6>{{$schedule_details_info->s_name}} - {{$schedule_details_info->sd_name}}</h6>
      </div>
      <button class="btn btn-label-primary waves-effect waves-light ms-auto">{{$schedule_details_info->num_student}} Students</button>
     
      <a href="javascript:void(0);" data-action="{{ route('rapa.onlineexam.bulk_upload_by_section') }}" class="btn btn-primary waves-effect waves-light form-open">
        <i class="ti ti-upload ti-sm"></i> {{ __("adminstaticword.bulk_upload") }} {{ __("adminstaticword.Students") }}
      </a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="mt-2 mb-4">
          <h4></h4>  
        </div>


        <div class="nav-align-top mb-4">
          <ul class="nav nav-tabs nav-fill me-0 ms-0" role="tablist">
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$is_new == 'assing' ? 'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#nav-assigned-student"
                data-table="1"
                aria-controls="nav-assigned-student"
                aria-selected="true">
                {{ __('adminstaticword.Assigned')}} {{ __('adminstaticword.Students')}}
              </button>
            </li>
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$is_new != 'assing' ? 'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#nav-new-assign"
                data-table="2"
                aria-controls="nav-new-assign"
                aria-selected="false">
                {{ __('adminstaticword.Add') }} {{ __('adminstaticword.Students') }}
              </button>
            </li>
          </ul>
          <div class="tab-content px-0">
            <div class="tab-pane fade {{$is_new == 'assing' ? 'show active' : ''}}" id="nav-assigned-student" role="tabpanel">


              <form id="exam_configuration_form" method="post" action="">

                {{csrf_field()}}

                <input type="hidden" name="is_submit" value="delete">
                <div class="d-flex justify-content-end mb-2">
                  <button type="submit" name="submit" value="delete" class="btn btn-label-danger waves-effect waves-light float-end remove-student" disabled>
                    {{ __("adminstaticword.remove") }} {{ __("adminstaticword.Students") }}
                  </button>
                </div>
                <div class="card-datatable table-responsive border">
                  <table class="datatables-ajax-2 table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }}</th>
                        <th>{{ __('adminstaticword.Center') }} </th>
                        <th>{{ __('adminstaticword.slot') }}</th>
                        <th>{{ __('adminstaticword.Room') }} {{ __('adminstaticword.No') }}.</th>
                        <th>{{ __('adminstaticword.Action') }}</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              </form>
            </div>
            <div class="tab-pane fade {{$is_new != 'assing' ? 'show active' : ''}}" id="nav-new-assign" role="tabpanel">
              <div class="row g-2 mb-2">
                <div class="col-md-2">
                  <select id="assign_student_course_id" name="assign_student_course_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}" data-next-id="assign_student_section_id" data-next-url="" data-next-value="assign_student_section_id">
                    <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}</option>
                    @foreach($course_list as $key=>$value)


                    <option value="{{$value->id}}">{{$value->course_name}}</option>


                    @endforeach
                  
                  </select>
                </div>
                @if(permissionCheck(['assign_student_school_type','All Permission']))
                  <div class="col-md-2">
                    <select id="assign_student_section_id" name="assign_student_section_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} School {{__('adminstaticword.Type')}}">
                    <option value="">Select Section</option>
                        @foreach($sections as $section)
                        <option value="{{$section->section_id}}" >{{$section->name}}</option>
                        @endforeach
                    </select>
                  </div>
                @endif

                <div class="col-md-3">
                  <select id="assign_student_section_id2" name="assign_student_section_id2" class="form-select select2 " data-allow-clear="true" data-placeholder="All Section" style="width:100%">
                    <option value="">Select Section</option>
                      @foreach($sections as $section)
                      <option value="{{$section->section_id}}" >{{$section->name}}</option>
                      @endforeach
                  </select>
                </div>

                <div class="col-md-3">
                  <select id="assign_student_section_id3" name="assign_student_section_id3" class="form-select select2 " data-allow-clear="true" data-placeholder="All Stream" style="width:100%">
                    <option value="">Select Stream</option>
                      @foreach($sections as $section)
                      <option value="{{$section->section_id}}" >{{$section->name}}</option>
                      @endforeach
                  </select>
                </div>

                <div class="col-md-2 mt-1">
                  <label  name="assign_student_search" id="assign_student_search" class="btn btn-primary waves-effect waves-light m-1">Search</label>
                </div> 
              </div>
              
              <form id="assignStudentsForm" method="post" action="{{ route('testGuard.exam_series.assignStudentlist', ['id' => $ra_pa_schedule_details_id]) }}">
                {{csrf_field()}}

                <div class="card-datatable table-responsive border">
                  <table class="datatables-ajax-2 table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }}</th>
                        <th>{{ __('adminstaticword.EmailId') }} </th>
                        <th>{{ __('adminstaticword.Unique') }} {{ __('adminstaticword.ID') }}</th>
                      </tr>
                    </thead>
                  </table>
                </div>

                <div class="mt-2 mb-3 float-end">
                  <a href=""  class="btn btn-outline-primary waves-effect">
                    Clear All
                  </a>
                  <button type="submit" id="assignStudent" name="submit" value="submit" class="btn btn-secondary waves-effect" disabled>Assign</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

 
@endsection

@section('scripts')
<script>
  var page = "{{__('adminstaticword.Student')}}",
  ajaxUrl = '{{ route("testGuard.exam_series.assignStudentlist", ["id" => $ra_pa_schedule_details_id]) }}',
  ajaxUrl2 = '{{ route("testGuard.exam_series.addStudentlist", ["id" => $ra_pa_schedule_details_id]) }}',
  is_new = "{!! $is_new !!}"
</script>
<script src='{{asset(theme."assets/page/online_exam_assign_student_exam.js")}}'></script>
@endsection  



  

