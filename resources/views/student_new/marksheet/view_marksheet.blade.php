@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.SemesterGradeCard'))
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
    <div class="d-flex gap-2 justify-content-between">
      <h4 class="card-header">
        <a href="{{route('student.marksheet')}}">
          <i class="ti ti-arrow-left text-muted"></i>
        </a>
        {{__('adminstaticword.View')}} {{__('adminstaticword.SemesterGradeCard')}}
      </h4>
      <div class="d-flex gap-2 justify-content-end">
        {{-- <div>
          <select id="program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Semester')}}">
            @foreach($semester as $sem)
              <option value="{{ $sem->program_id }}">{{ $sem->name }}</option>
            @endforeach
          </select>
        </div> --}}
        <a href="{{route('student.student_marksheet_print.marksheet_print', $student_id)}}" class="btn btn-primary waves-effect waves-light"> 
          <i class="ti ti-printer me-1"></i> {{__('adminstaticword.Print')}} 
        </a>
      </div>
    </div>
  </div>
</div>

@if ($marksheets->isEmpty())
  <div class="card mt-2 text-center">
    <div class="card-body py-5">
      <div class="text-center">
        <h5>Marksheet not generated yet!</h5>
        <img class="w-auto" src="{{ url('images/default/Marksheet_1.png') }}" alt="No Marksheet">
      </div>
    </div>
  </div>
@else
  <div class="row mt-3">                
    <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0 ">
      <div class="card mb-4">
        <div class="card-body">
          <div class="customer-avatar-section">
            <div class="d-flex align-items-center flex-column">
              @if(!empty($student) && !empty($student->user_img))
                <img src="{{ App\Helpers\ImageHelper::file_get_path('profile_img/'.$student->user_img) }}" alt="Avatar" class="d-block w-px-100 h-px-100 rounded-circle" height="110" width="110">
              @else
                <div class="d-flex align-items-center justify-content-center rounded bg-label-primary text-white w-px-100 h-px-100" style="font-size: 2.5rem;">
                {{ strtoupper($student->student_short_name) }}
                </div>
              @endif
              <!-- <img class="img-fluid rounded my-3" src="../../images/logo/Login_screen_background_image_1.png" height="110" width="110" alt="User avatar"> -->
              <div class="customer-info text-center">
                <h4 class="mb-1">{{$student->student_name}}</h4>
                <small>{{$student->identification_number}}</small> 
                {{-- &bull; <a aria-controls="offcanvasEnd" class="side_modal_open text-primary cursor-pointer" data-action="{{route('student.grading-certificate.marksheet.grade_details')}}">O</a>
                <div class="badge bg-label-success my-xxl-n2">Pass</div> --}}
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
                <span class="badge bg-label-primary">{{ $gradecardprint['cgpa'] }}</span>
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
    <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1 ">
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
@endif
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/student/student_marksheet_view.js")}}'></script>
@endsection