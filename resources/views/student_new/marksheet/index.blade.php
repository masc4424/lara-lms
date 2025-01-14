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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <div class="col-md-2">
        <select id="semester_nature_id" name="semester_nature_id" class="form-select" data-allow-clear="true" style="width:100%">
          @foreach($semester as $val)
            <option value="{{$val->semester_nature_id}}">{{$val->name}}</option>
          @endforeach
        </select>
      </div>
      <a href="#" class="btn btn-secondary waves-effect waves-light" data-title="New {{__('adminstaticword.Print')}}"> 
        <i class="ti ti-printer me-1"></i> {{__('adminstaticword.Print')}} 
      </a>
    </div>
  </div>
</div>
<div  class="tab-pane" id="navs-top-home" role="tabpanel">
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
</div>

<div class="row mt-2 d-flex justify-content-between">
  <div class="col-md-4">
    <div class="card mb-4">
      <div class="card-body">
        <div class="customer-avatar-section">
          <div class="d-flex align-items-center flex-column">
            <img src="{{ asset('images/default/user.png') }}" alt="Leslie Alexander" class="d-block w-px-100 h-px-100 rounded">
            <div class="customer-info text-center">
              <h4 class="mb-1">Kabir Sahani</h4>
              <small>AU102938</small> &bull;
              <a class="text-primary cursor-pointer" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">O</a>
              <small class="btn btn-label-success btn-sm">Pass</small>
            </div>
          </div>
        </div>
        <div class="flex-wrap my-4">
          <div class="d-flex align-items-center gap-2 mb-3">
            <div class="gap-0 d-flex flex-column">
              <p class="mb-0"><i class="ti ti-school text-primary fs-3"></i> B.Tech in Civil Engineering 2025-2029</p>
              <p class="mb-0"><i class="ti ti-calendar-event text-primary fs-3"></i> Semester I</p>
            </div>
          </div>
        </div>
        <div class="d-flex gap-3 mx-4 px-5 mt-xxl-n4">
          <img src="{{ asset('images/default/Rectangleleft.png') }}" alt="img" class="img-fluid w-20 mb-4 h-100" style="margin-top: 15px;">
          <small class="my-2">PERFORMANCE</small>
          <img src="{{ asset('images/default/Rectangleright.png') }}" alt="img" class="img-fluid w-20 mb-4 h-100" style="margin-top: 15px;">
        </div>
        <ul class="d-flex gap-2 mx-4 px-3">
          <small class="mt-1">SGPA</small>
          <small class="btn btn-sm btn-label-primary">9.8</small>
          <small class="mt-1">CGPA</small>
          <small class="btn btn-sm btn-label-primary">9.8</small>
          <small class="mt-1">Score</small>
          <small class="btn btn-sm btn-label-primary">97%</small>
        </ul>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card mb-4">
      <div class="card-datatable table-responsive">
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
          <tbody>
            <tr>
              <td>
                <div>
                  <div>Media & Communication 2025-2029</div>
                  <small class="text-muted">AU92393</small>
                </div>   
              </td>
              <td>Core</td>
              <td>6</td>
              <td>92</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>Physics</td>
              <td>Mid-Term Examination</td>
              <td>3</td>
              <td>30</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>Chemistry</td>
              <td>Mid-Term Examination</td>
              <td>3</td>
              <td>30</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>English</td>
              <td>Mid-Term Examination</td>
              <td>3</td>
              <td>30</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>Mathematics</td>
              <td>Quizzes</td>
              <td>3</td>
              <td>15</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>Physics</td>
              <td>Quizzes</td>
              <td>3</td>
              <td>15</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>Chemistry</td>
              <td>Quizzes</td>
              <td>3</td>
              <td>15</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>English</td>
              <td>Quizzes</td>
              <td>3</td>
              <td>15</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>Mathematics</td>
              <td>Assignments</td>
              <td>3</td>
              <td>30</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>Physics</td>
              <td>Assignments</td>
              <td>3</td>
              <td>30</td>
              <td>A+</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel" aria-modal="true" role="dialog">
  <div class="offcanvas-header">
    <h4 id="offcanvasEndLabel" class="offcanvas-title">Grade Details</h4>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body mx-0 flex-grow-0">       
    <div class="card-datatable table-responsive" data-ajax-url="">
      <table class="datatables-ajax border table display nowrap">
        <thead>
          <tr>
            <th>scale</th>
            <th>grade</th>
            <th>point</th>
            <th>description</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>95-100</td>
            <td>O</td>
            <td>10</td>
            <td>Outstanding</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>







@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/student/student_marksheet.js")}}'></script>
@endsection