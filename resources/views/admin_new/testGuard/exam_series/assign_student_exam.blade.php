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
      <a href="{{route('testGuard.exam_series.invigilator', 1)}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div>
        <h5 class="mb-1">Assign Students (Slot 2)</h5>
        <h6>Aptitue - From Centre, Centre Proctored</h6>
      </div>
      <a href="" class="btn btn-primary waves-effect waves-light ms-auto form-open" data-title="Auto-Assign Students" data-action="{{route('testGuard.exam_series.auto_assign_students')}}" data-bs-toggle="modal"></i> Auto-Assign Students </a>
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

              <form id="exam_configuration_form" method="post" action="{{route('testGuard.exam_series.assign_students')}}">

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
              <div class="row justify-content-center1 mb-2">
                <div class="col-md-12">
                  <input type="text" name="student_name" id="student_name" value="" placeholder="Search students here" class="form-control" maxlength="15">
                </div>
              </div>
                      
              <form id="exam_configuration_form" method="post" action="{{route('testGuard.exam_series.assign_students')}}">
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
                  <a href="{{route('testGuard.exam_series.assign_students')}}"  class="btn btn-outline-primary waves-effect">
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
    is_new = "{!! $is_new !!}"
    ajaxUpdateStatusUrl = "";
    
</script>
<script src='{{asset(theme."assets/page/exam_series_assign_student_exam.js")}}'></script>
@endsection
