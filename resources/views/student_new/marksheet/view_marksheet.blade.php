@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.Marksheet'))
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
    <div class="d-flex gap-2 justify-content-between mb-3">
      <h4 class="card-header">
        <a href="{{route('student.marksheet')}}">
          <i class="ti ti-arrow-left text-muted"></i>
        </a>
        View Marksheet
      </h4>
      <div class="d-flex gap-2 justify-content-end">
        <div>
          <select id="semester_nature_id" name="semester_nature_id" class="form-select" data-allow-clear="true" style="width:100%">
            @foreach($semester as $val)
              <option value="{{$val->semester_nature_id}}">{{$val->name}}</option>
            @endforeach
          </select>
        </div>
        <a href="#" class="btn btn-primary waves-effect waves-light" data-title="New {{__('adminstaticword.Print')}}"> 
          <i class="ti ti-printer me-1"></i> {{__('adminstaticword.Print')}} 
        </a>
      </div>
    </div>
  </div>
</div>

<!-- <div  class="tab-pane" id="navs-top-home" role="tabpanel">
  <div id="" class="card">
    <div class="text-center mb-3">
      <div class="card-body">
        <div class="d-flex flex-column align-items-center justify-content-center vh-50">
          <h5 class="card-text">Marksheet not generated yet !</h5>
          <img src="{{ asset('images/default/no_slot.png') }}" alt="No exam series assigned" class="img-fluid w-20 mb-4">
        </div>     
        <p class="fs-6">It will be generated at the end of this semester.</p>
      </div>
    </div>
  </div>
</div> -->

<div class="card mt-2 text-center">
  <div class="card-body py-5">
    <div class="text-center">
      <h5>Marksheet not generated yet!</h5>
      <img class="w-auto" src="{{ url('images/default/Marksheet_1.png') }}" alt="No Marksheet">
    </div>
  </div>
</div>

<div class="row">                
  <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0 mt-4">
    <div class="card mb-4">
      <div class="card-body">
        <div class="customer-avatar-section">
          <div class="d-flex align-items-center flex-column">
            <img class="img-fluid rounded my-3" src="../../images/logo/Login_screen_background_image_1.png" height="110" width="110" alt="User avatar">
            <div class="customer-info text-center">
              <h4 class="mb-1">Kabir Sahani</h4>
              <small>AU102938</small> &bull;
              <a aria-controls="offcanvasEnd" class="side_modal_open text-primary cursor-pointer" data-action="{{route('student.grading-certificate.marksheet.grade_details')}}">O</a>
              <button type="button" class="btn btn-label-success waves-effect btn-sm">Pass</button>
            </div>
          </div>
        </div>
        <div class="flex-wrap my-4">
          <div class="d-flex align-items-center gap-2 mb-">
            <div class="">
              <div class="avatar-initial rounded">
                <i class="ti ti-stack-2 ti-md fs-4 p-1 text-primary"></i>
              </div>
            </div>
            <div class="gap-0 d-flex flex-column user-profile-details">
              <small>B.Tech in Civil Engineering 2025-2029</small>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2 mb-3">
            <div class="">
              <div class="avatar-initial rounded">
              <i class="ti ti-briefcase ti-md fs-4 p-1 text-primary"></i>
              </div>
            </div>
            <div class="gap-0 d-flex flex-column user-profile-details">
              <small>Semester I</small>
            </div>
          </div>
        </div>
        <div class="d-flex gap-3 mx-4 px-5 mt-xxl-n4">
          <img src="{{ asset('images/default/Rectangleleft.png') }}" alt="img" class="img-fluid w-20 mb-4 h-100" style="margin-top: 15px;">
          <small class="my-2">PERFORMANCE</small>
          <img src="{{ asset('images/default/Rectangleright.png') }}" alt="img" class="img-fluid w-20 mb-4 h-100" style="margin-top: 15px;">
        </div>
        <div class="d-flex justify-content-around flex-wrap">
          <div class="d-flex align-items-center gap-2">
            <div class="avatar1">
              SGPA
            </div>
            <div class="gap-0 d-flex flex-column">
              <span class="badge bg-label-primary">9.8</span>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <div class="avatar1">
              CGPA
            </div>
            <div class="gap-0 d-flex flex-column">
              <span class="badge bg-label-primary">9.8</span>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <div class="avatar1">
              Score
            </div>
            <div class="gap-0 d-flex flex-column">
              <span class="badge bg-label-primary">97%</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1 mt-4">
    <div class="card">
      <div class="card-datatable table-responsive" data-page="{{__('adminstaticword.Marksheet')}}">
        <table class="datatables-ajax table">
          <thead>
            <tr>
              <th>Course</th>
              <th>type</th>
              <th>credit</th>
              <th>marks</th>
              <th>grade</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/student/student_marksheet_view.js")}}'></script>
@endsection