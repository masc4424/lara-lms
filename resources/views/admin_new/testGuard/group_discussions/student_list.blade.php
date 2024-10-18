@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', 'IBPS PO - Instit...')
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
      <a href="{{route('testGuard.exam_series.assessment')}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div>
        <h5 class="mb-1">Assign Students</h5>
        <h6>GD (Group Discussion) - RPA, Centre Proctored</h6>
      </div>
      <button class="btn btn-label-danger waves-effect waves-light ms-auto">0/300 Students Assigned</button>
      <a href="" class="btn btn-primary waves-effect waves-light form-open" data-title="Bulk Assign Students" data-action="{{route('testGuard.exam_series.auto_assign_students')}}" data-bs-toggle="modal"> <i class="ti ti-upload ti-sm"></i> Bulk Upload Students </a>
    </div>
  </div>
</div>

<div class="row g-2 mb-2">
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item">
      <div id="accordionTwo" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <div class="col-md-12">
              <input type="text" name="student_name" id="student_name" value="" placeholder="Search students here" class="form-control" maxlength="15">
            </div>
          </div>
        </div>
      </div>
      <div class="card-datatable table-responsive border m-3 mt-0" data-ajax-url="" data-page="student">
        <table class="datatables-ajax table">
          <thead>
            <tr>
              <th></th>
              <th>Student</th>
              <th>email</th>
              <th>unique id</th>
            </tr>
          </thead>
        </table>
      </div>
      <div class="mt-2 mb-3 d-flex justify-content-between gap-2 ms-auto">
        <button type="reset" class="btn btn-outline-primary waves-effect" disabled="">
          Clear All
        </button>
        <button type="submit" class="btn btn-outline-primary waves-effect" disabled="">
          Un-assign
        </button>
        <button type="submit" id="assignStudent" name="submit" value="submit" class="btn btn-primary waves-effect" style="margin-right: 16px;">Assign</button>
      </div>
    </div>
  </div>
  
</div>




@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/gd_student_list.js?v=".time())}}'></script>
@endsection
