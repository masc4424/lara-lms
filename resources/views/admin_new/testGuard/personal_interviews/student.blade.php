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
      <a href="{{route('testGuard.gd.panel')}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div>
        <h5 class="mb-1">Students</h5>
        <h6>Panel 1</h6>
      </div>
      <button class="btn btn-label-primary waves-effect waves-light ms-auto">1000 Students</button>
    </div>
  </div>
</div>

<p class="mb-4"><b>24/03/2025</b></p>

<div class="col-md mb-5">
  <div class="accordion stick-top mt-xxl-n3" id="accordionStyle">      
    <div class="accordion-item card active">
      <div class="accordion-header d-flex align-items-center justify-content-between mt-3 px-3">
        <div class="d-flex align-items-center gap-1">
          <p><b>9:00AM - 9:45AM</b></p>
          <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
          <p><b>12 Students</b></p>
        </div>
        <button type="button" class="accordion-button w-px-14 mt-xxl-n4" data-bs-toggle="collapse" data-bs-target="#accordionStyle-inner-" aria-expanded="true" aria-expanded="false">
        </button>  
      </div>

      <div id="accordionStyle-inner-" class="accordion-collapse collapse accordion-inner-show" data-bs-parent="#accordionStyle" style="">
        <div class="accordion-body">
          <div class="row g-2 mb-2">
            <div id="accordionExample">
              <div class="accordion-item">
                <div id="accordionTwo" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                  <div class="row justify-content-center1">
                    <div class="col-md-12">
                      <input type="text" name="student_name" id="student_name" value="" placeholder="Search students here" class="form-control" maxlength="15">
                    </div>
                  </div>
                </div>
                <div class="card-datatable table-responsive border mt-2" data-ajax-url="" data-page="student">
                  <table class="datatables-ajax table">
                    <thead>
                      <tr>
                        <th>Student</th>
                        <th>Email</th>
                        <th>Time</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="col-md mb-5">
  <div class="accordion stick-top mt-xxl-n3" id="accordionStyle">      
    <div class="accordion-item card active">
      <div class="accordion-header d-flex align-items-center justify-content-between mt-3 px-3">
        <div class="d-flex align-items-center gap-1">
          <p><b>10:00AM - 10:45AM</b></p>
          <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
          <p><b>7 Students</b></p>
        </div>
        <button type="button" class="accordion-button w-px-14 mt-xxl-n4" data-bs-toggle="collapse" data-bs-target="#accordionStyle-inner-" aria-expanded="true" aria-expanded="false">
        </button>  
      </div>
    </div>
  </div>
</div>

<div class="col-md mb-5">
  <div class="accordion stick-top mt-xxl-n3" id="accordionStyle">      
    <div class="accordion-item card active">
      <div class="accordion-header d-flex align-items-center justify-content-between mt-3 px-3">
        <div class="d-flex align-items-center gap-1">
          <p><b>11:00AM - 11:45AM</b></p>
          <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
          <p><b>7 Students</b></p>
        </div>
        <button type="button" class="accordion-button w-px-14 mt-xxl-n4" data-bs-toggle="collapse" data-bs-target="#accordionStyle-inner-" aria-expanded="true" aria-expanded="false">
        </button>  
      </div>
    </div>
  </div>
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/student_list.js?v=".time())}}'></script>
@endsection
