@extends(view_admin.'/layouts.master')
@section('parent_url', route('course_contain_exam_setup'))
@section('parent_title', __('adminstaticword.Examination').' '. __('adminstaticword.Center'))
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
              <form id="exam_configuration_form" method="post" action="{{route('course_contain_exam_setup.assignStudentExam',$per_info->examination_id)}}">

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
                        <th>{{ __('adminstaticword.Name') }}</th>
                        <th>{{ __('adminstaticword.EmailId') }} </th>
                        <th>{{ __('adminstaticword.Mobile') }}</th>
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
                      <select id="sort_by_e" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
                        <option value="">{{ __('adminstaticword.Semester') }}</option>
                      </select>
                    </div>
                    <div class="col-md-2">
                      <select id="sort_by_e" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
                        <option value="">Programme</option>
                      </select>
                    </div>
                    <div class="col-md-2">
                      <select id="sort_by_e" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
                        <option value="">Course</option>
                      </select>
                    </div>
                    <div class="col-md-2">
                      <select id="sort_by_e" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
                        <option value="">Section</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
              <form id="exam_configuration_form" method="post" action="{{route('course_contain_exam_setup.assignStudentExam',$per_info->examination_id)}}">
                {{csrf_field()}}

                <div class="card-datatable table-responsive border">
                  <table class="datatables-ajax-2 table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>{{ __('adminstaticword.Name') }}</th>
                        <th>{{ __('adminstaticword.EmailId') }} </th>
                        <th>{{ __('adminstaticword.Mobile') }}</th>
                      </tr>
                    </thead>
                  </table>
                </div>

                <div class="mt-2 mb-3 float-end">
                  <a href="{{route('course_contain_exam_setup.assignStudentExam',$per_info->examination_id)}}"  class="btn btn-outline-primary waves-effect">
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
    ajaxUrl = "{!! $dt_ajax_url !!}",
    ajaxUrl2 = "{!! $dt_ajax_url_new !!}",
    is_new = "{!! $is_new !!}"
    ajaxUpdateStatusUrl = "";
    
</script>
<script src='{{asset(theme."assets/page/course_contain_assign_student_exam.js")}}'></script>
@endsection  



  

