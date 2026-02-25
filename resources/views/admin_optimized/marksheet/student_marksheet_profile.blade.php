@extends(theme_admin.'/layouts.master')
@section('title', __('adminstaticword.SemesterGradeCard'))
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
  <div class="d-flex justify-content-between">
    <h4 class="card-header">
      <a href="{{ $back_url }}">
        <i class="ti ti-arrow-left text-muted"></i>
      </a>
      {{ __('adminstaticword.View') }} {{ __('adminstaticword.SemesterGradeCard') }}
      <div class="mx-4 text-black mt-xxl-n2">
        <small>{{$term->term_name}}</small> 
        <small>&bull;</small>
        <small>{{$university_program->name}} ({{$university_program->code}})</small> 
        <small>&bull;</small>
        <small>{{$program->name}}</small>
      </div>
    </h4>
    <div class="align-items-md-end d-flex gap-2 justify-content-end">
      <div>
        <select id="student_id" name="student_id" class="form-select select2">
          @foreach ($course_students as $ps)
            <option value="{{ $ps->student_id }}" {{ $ps->student_id == $student_id ? 'selected' : '' }}>
              {{ $ps->student_name }}
            </option>
          @endforeach
        </select>
      </div>
      @if($marksheets->isNotEmpty() && $marksheets->first()->marksheet_type == 'f')
        <a href="{{ route('student_marksheet_print.marksheet_print', ['student_id' => $student_id, 'term_id' => $term_id, 'university_program_id' => $university_program_id, 'program_id' => $program_id]) }}" class="btn btn-primary"><i class="ti ti-printer me-1"></i>{{ __('adminstaticword.Print') }}</a>
      @endif
    </div>
  </div>
</div>
<div class="row mt-3">                
  <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
    <div class="card mb-4">
      <div class="card-body">
        <div class="customer-avatar-section">
          <div class="d-flex align-items-center flex-column">
            {{-- <!-- @if(!empty($user->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$user->user_img))
              <img src="{{AWS_PATH_SHOW}}/profile_img/{{$user->user_img}}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar">
            @else
              {!! default_user_profile_image($user['short_name'] ?? 'NA', 'w-px-100 h-px-100', 'uploadedAvatar') !!}
            @endif --> --}}
            @if(!empty($student) && !empty($student->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$student->user_img))
              <img src="{{App\Helpers\ImageHelper::file_get_path('profile_img/'.$student->user_img)}}" alt="Avatar" class="d-block w-px-100 h-px-100 rounded-circle" height="110" width="110">
            @else
              <div class="d-flex align-items-center justify-content-center rounded bg-label-primary text-white w-px-100 h-px-100" style="font-size: 2.5rem;">
              {{ strtoupper($student->student_short_name) }}
              </div>
            @endif
            <div class="customer-info text-center">
              <h4 class="mb-1">{{$student->student_name}}</h4>
              <small>{{$student->identification_number}}</small> 
              <!-- &bull;
              <a aria-controls="offcanvasEnd" class="side_modal_open text-primary cursor-pointer" data-action="{{route('grading-certificate.marksheet.grade_details')}}">O</a>
              <div class="badge bg-label-success my-xxl-n2">Pass</div> -->
            </div>
          </div>
        </div>
        <div class="flex-wrap my-2">
          <div class="d-flex align-items-center gap-2 mb-">
            <div class="">
              <div class="avatar-initial rounded">
                <i class="ti ti-stack-2 ti-md fs-4 p-1 text-primary"></i>
              </div>
            </div>
            <div class="gap-0 d-flex flex-column user-profile-details">
              <small>{{$university_program->name}} ({{$university_program->code}})</small>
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
              <span class="badge bg-label-primary">{{ $gradecardprint['sgpa'] }}</span>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <div class="avatar1">
              CGPA
            </div>
            <div class="gap-0 d-flex flex-column">
              <span class="badge bg-label-primary">N/A</span>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <div class="avatar1">
              Score
            </div>
            <div class="gap-0 d-flex flex-column">
              <span class="badge bg-label-primary">N/A</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
    <div class="card">
      <div class="card-datatable table-responsive" data-ajax-url="{{ route('grading-certificate.marksheet.student_marksheet_profile', ['student_id' => $student_id, 'term_id' => $term_id, 'university_program_id' => $university_program_id, 'program_id' => $program_id]) }}" data-page="{{__('adminstaticword.Marksheet')}}">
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
  <script>
    window.marksheetParams = {
      term_id: {{ $term_id }},
      university_program_id: {{ $university_program_id }},
      program_id: {{ $program_id }}
    };
  </script>
  <script src='{{asset(theme."assets/page/student_marksheet_profile.js?v=".time())}}'></script>
@endsection