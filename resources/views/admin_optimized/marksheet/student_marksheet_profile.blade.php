@extends(theme_admin.'/layouts.master')
@section('title', 'Marksheet')
@section('body')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4"><div>
    <h4 class="card-header">
      <a href="{{route('grading-certificate.marksheet.index')}}">
        <i class="ti ti-arrow-left text-muted"></i>
      </a>
      View Marksheet
    </h4>
    <div class="mx-4 text-black">
      <span class="fs-tiny">{{$term->term_name}}</span> &bull;
      <span class="ms-1 fs-tiny">{{$university_program->name}}</span> &bull;
      <span class="ms-1 fs-tiny">{{$program->name}}</span>
    </div>
  </div>
  <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
    <div>
      <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url=""  data-allow-clear="true">
      <option value="">{{$student->student_name}}</option>        
      </select>
    </div>
    <a href="#" class="btn btn-primary"><i class="ti ti-printer me-1"></i>Print</a>        
  </div>
</div>
<div class="row">                
  <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0 mt-4">
    <div class="card mb-4">
      <div class="card-body">
        <div class="customer-avatar-section">
          <div class="d-flex align-items-center flex-column">
            <!-- @if(!empty($user->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$user->user_img))
              <img src="{{AWS_PATH_SHOW}}/profile_img/{{$user->user_img}}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar">
            @else
              {!! default_user_profile_image($user['short_name'] ?? 'NA', 'w-px-100 h-px-100', 'uploadedAvatar') !!}
            @endif -->
            @if(!empty($student) && !empty($student->user_img))
              <img src="{{ AWS_PATH_SHOW }}/profile_img/{{$student->user_img}}" alt="Avatar" class="d-block w-px-100 h-px-100 rounded-circle" height="110" width="110">
            @else
              <div class="d-flex align-items-center justify-content-center rounded bg-label-primary text-white w-px-100 h-px-100" style="font-size: 2.5rem;">
              {{ strtoupper($student->student_short_name) }}
              </div>
            @endif
            <div class="customer-info text-center">
              <h4 class="mb-1">{{$student->student_name}}</h4>
              <small>{{$student->identification_number}}</small> &bull;
              <a aria-controls="offcanvasEnd" class="side_modal_open text-primary cursor-pointer" data-action="{{route('grading-certificate.marksheet.grade_details')}}">O</a>
              <div class="badge bg-label-success my-xxl-n2">Pass</div>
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
              <small>{{$university_program->name}}</small>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2 mb-3">
            <div class="">
              <div class="avatar-initial rounded">
              <i class="ti ti-briefcase ti-md fs-4 p-1 text-primary"></i>
              </div>
            </div>
            <div class="gap-0 d-flex flex-column user-profile-details">
              <small>{{$program->name}}</small>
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
      <div class="card-datatable table-responsive" data-ajax-url="{{route('grading-certificate.marksheet.student_marksheet_profile', $programStudentId)}}" data-page="{{__('adminstaticword.Marksheet')}}">
        <table class="datatables-ajax table">
          <thead>
            <tr>
              <th>Course</th>
              <th>Type</th>
              <th>Credit</th>
              <th>Marks</th>
              <th>Grade</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
  <script src='{{asset(theme."assets/page/student_marksheet_profile.js?v=".time())}}'></script>
@endsection