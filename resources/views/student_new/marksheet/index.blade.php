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
<div class="row g-2">
  <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4">
    <h4 class="card-header">{{__('adminstaticword.Marksheet')}}</h4>   
  </div>
</div>
<div class="row">
  <div class="col-md mb-4 mb-md-2">
    <form>
      <div class="accordion mt-3" id="accordionExample">
        <div class="card accordion-item">
          <h2 class="accordion-header" id="headingTwo">
            <button
              type="button"
              class="accordion-button"
              data-bs-toggle="collapse"
              data-bs-target="#accordionTwo"
              aria-expanded="true"
              aria-controls="accordionTwo">
              <span id="accordionHeaderText">
                Program Name Here
              </span>
            </button>
          </h2>

          <div id="accordionTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <div class="card-datatable table-responsive">
                <table class="datatables-basic border table display nowrap">
                  <thead>
                    <tr>
                      <th>{{ __('adminstaticword.title') }}</th>
                      <th>{{ __('adminstaticword.Status') }}</th>          
                      <th>{{ __('adminstaticword.Action') }}</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Semester I</td>
                      <td><div class="badge bg-label-success mt-1">Generated</div></td>
                      <td><a href="{{route('student.marksheet.view', 2348)}}" class="btn btn-primary">View</a></td>
                    </tr>
                    <tr>
                      <td>Semester II</td>
                      <td><div class="badge bg-label-success mt-1">Generated</div></td>
                      <td><a href="{{route('student.marksheet.view', 2348)}}" class="btn btn-primary">View</a></td>
                    </tr>
                    <tr>
                      <td>Semester III</td>
                      <td><div class="badge bg-label-danger mt-1">Not Generated</div></td>
                      <td><a href="" class="btn btn-secondary">View</a></td>
                    </tr>
                  </tbody>
                </table>
              </div> 
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>       
</div>
<!-- <div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('student.marksheet')}}" data-page="{{__('adminstaticword.course')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.title') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>          
          <th>{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div> -->

@endsection

@section('scripts')
<!-- <script src='{{asset(theme."assets/page/student/student_marksheet_list.js")}}'></script> -->
@endsection