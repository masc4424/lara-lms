@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', 'IBPS PO - Instit...')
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
      <a href="{{route('testGuard.exam_series.assessment')}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div>
        <h5 class="mb-1">Students</h5>
        <h6>IBPS PO - Institute of Banking Personnel Selection Probationary Officer Exam</h6>
      </div>
      <button class="btn btn-label-primary waves-effect waves-light ms-auto">10296 Students</button>
      <a href="" class="btn btn-primary waves-effect waves-light form-open ms-auto" data-title="Bulk Assign Students" data-action="{{route('testGuard.exam_series.auto_assign_students')}}" data-bs-toggle="modal"> <i class="ti ti-upload ti-sm"></i> Bulk Upload Students </a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="mt-2 mb-4">
          <h4>{{$per_info->name}}</h4>  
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
{{--
              <div class="row">
                <div class="col-12">
                  <div class="d-flex  gap-2 mb-3">
                
                    <div class="col-md-2">
                      <select id="assign_student_course_id" name="assign_student_course_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}" data-next-id="assign_student_section_id" data-next-url="{{route('ajax.section_by_course_for_search_student')}}" data-next-value="assign_student_section_id">
                        <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}</option>
                        @foreach($course_list as $key=>$value)


                        <option value="{{$value->id}}">{{$value->course_name}}</option>


                        @endforeach
                      
                      </select>
                    </div>
                    @if(permissionCheck(['assign_student_school_type','All Permission']))
                      <div class="col-md-2">
                        <select id="assign_student_section_id" name="assign_student_section_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.School')}} {{__('adminstaticword.Type')}}">
                        <option value="">Select {{__('adminstaticword.School')}}</option>
                            @foreach($sections as $section)
                            <option value="{{$section->section_id}}" >{{$section->name}}</option>
                            @endforeach
                        </select>
                      </div>
                    @endif


                    <div class="col-md-3">
                      <select id="assign_student_section_id" name="assign_student_section_id" class="form-select select2 " data-allow-clear="true" data-placeholder="All Section" style="width:100%">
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


                    <div class="col-md-2">
                      <label  name="assign_student_search" id="assign_student_search" class="btn btn-primary waves-effect waves-light m-1">Search</label>
                    </div>
                   
                  </div>
                </div>
              </div>  !--}}


              <form id="exam_configuration_form" method="post" action="{{route('testGuard.assignStudentExam',$per_info->exam_configuration_id)}}">

                {{csrf_field()}}

                <input type="hidden" name="is_submit" value="delete">
                <div class="d-flex justify-content-end mb-2">
                  <button type="submit" name="submit" value="delete" class="btn btn-label-danger waves-effect waves-light float-end remove-student" disabled>
                    {{ __("adminstaticword.remove") }} {{ __("adminstaticword.Students") }}
                  </button>
                </div>
                <div class="card-datatable table-responsive border">
                  <table class="datatables-ajax-1 table">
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
              <div class="row">
                <div class="col-12">
                  <div class="d-flex  gap-2 mb-3">
                
                    <div class="col-md-2">
                      <select id="course_id" name="course_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}" data-next-id="section_id" data-next-url="{{route('teacher.section_by_course')}}" data-next-value="section_id">
                        <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}</option>
                        @foreach($course_list as $key=>$value)


                        <option value="{{$value->id}}">{{$value->course_name}}</option>


                        @endforeach
                      
                      </select>
                    </div>
                    <div class="col-md-2">
                      <select id="section_id" name="section_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.School')}} {{__('adminstaticword.Type')}}">
                        <option value="">Select {{__('adminstaticword.School')}}</option>
                          @foreach($sections as $section)
                          <option value="{{$section->section_id}}" >{{$section->name}}</option>
                          @endforeach
                      </select>
                    </div>


                    <div class="col-md-3">
                      <select id="section_id2" name="section_id2" class="form-select select2 " data-allow-clear="true" data-placeholder="All Section" style="width:100%">
                        <option value="">Select Section</option>
                          @foreach($sections as $section)
                          <option value="{{$section->section_id}}" >{{$section->name}}</option>
                          @endforeach
                      </select>
                    </div>

                    <div class="col-md-3">
                      <select id="section_id3" name="section_id3" class="form-select select2 " data-allow-clear="true" data-placeholder="All Stream" style="width:100%">
                        <option value="">Select Stream</option>
                          @foreach($sections as $section)
                          <option value="{{$section->section_id}}" >{{$section->name}}</option>
                          @endforeach
                      </select>
                    </div>


                    <div class="col-md-2">
                      <label  name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</label>
                    </div>
                   
                  </div>
                </div>
              </div>
              <form id="exam_configuration_form" method="post" action="{{route('testGuard.assignStudentExam',$per_info->exam_configuration_id)}}">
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
                  <a href="{{route('testGuard.assignStudentExam',$per_info->exam_configuration_id)}}"  class="btn btn-outline-primary waves-effect">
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
    //ajaxUrl = "{{route('courseprogram.index')}}",
    
    
</script>
<script src='{{asset(theme."assets/page/online_exam_assign_student_exam.js")}}'></script>
@endsection  



  

