@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Results')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('curriculum-certificate.certificates.index')}}" class="text-primary">Certificates</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Program</a>
</li>
@endsection
@section('title',  'Generate')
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
@section('body') 
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4">
      <h4 class="card-header">
        <a href="{{ route('curriculum-certificate.certificates.program_certificate') }}">
          <i class="fas fa-arrow-left mt-2 text-muted"></i>
        </a>  
        {{__('adminstaticword.Transcripts')}}
      </h4>
      @if(permissionCheck(['under_development','All Permission']))
        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
          <select id="" name="selectedSection" class="form-select select2">
            @foreach($program_users as $student)
              <option value="{{ $student->program_student_id }}">
                {{ $student->full_name }}
              </option>   
            @endforeach 
          </select>
          <button class="btn btn-primary waves-effect waves-light w-100"><i class="ti ti-printer me-1"></i> {{ __("adminstaticword.Print") }}</button>
        </div>
      @endif
    </div>
    <div class="mx-4">
      <span>{{ $program_details->term_name }}</span> &bull;
      <span>{{ $program_details->university_program_name }}</span>
    </div>
  </div>
</div>
@if($transcript == 0)
  <div class="card d-flex align-items-center justify-content-center mt-3 mb-2">
    <h5 class="text-center mb-2 mt-4">No transcript available for {{$students->full_name}}</h5>
    <div class="text-center mb-1 mt-2">      
      <img class="w-75" src="{{ asset('images/default/no_slot.png') }}" alt="">
    </div>
  </div> 
@else
  <div class="d-flex align-items-center mb-3 mt-3">
    <div class="avatar-wrapper">
      <div class="avatar me-2">
        @if(!empty($students) && !empty($students->user_img))
          <img src="{{ App\Helpers\ImageHelper::file_get_path('profile_img/'.$students->user_img) }}" alt="Avatar" class="rounded-circle">
        @elseif(!empty($students) && !empty($students->student_short_name))
          <span class="avatar-initial rounded-circle bg-label-success">
            {{ strtoupper($students->student_short_name) }}
          </span>
        @endif
      </div>
    </div>
    <span>{{ $students->student_name }}</span>
  </div>

  @php
    $semesterTotals = [];
    $cumulativeTotal = 0;
    $semesterMarksTotals = [];
    $cumulativeMarksTotal = 0;

    foreach ($results as $result) {
        $semester = $result->semester ?? 'Unknown';
        
        if (!isset($semesterTotals[$semester])) {
            $semesterTotals[$semester] = 0;
            $semesterMarksTotals[$semester] = 0;
        }

        $semesterTotals[$semester] += $result->credit ?? 0;
        $semesterMarksTotals[$semester] += $result->actual_get_score ?? 0;

        $cumulativeTotal += $result->credit ?? 0;
        $cumulativeMarksTotal += $result->actual_get_score ?? 0;
    }
  @endphp

  @if($transcript == 0)
    <div class="card d-flex align-items-center justify-content-center mt-3 mb-2 p-4">
      <h5 class="text-center">No transcript data available</h5>
    </div>
  @elseif(count($programs) == 0 || empty($new_result))
    <div class="card d-flex align-items-center justify-content-center mt-3 mb-2">
      <h5 class="text-center mb-2 mt-4">No transcript available for {{$students->full_name}}</h5>
      <div class="text-center mb-1 mt-2">      
        <img class="w-75" src="{{ asset('images/default/no_slot.png') }}" alt="">
      </div>
    </div> 
  @else
    @foreach($programs as $program)
      @if(!empty($new_result[$program->program_id]))
        <div class="accordion" id="accordionExample1">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo1">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo1"
                aria-expanded="true"
                aria-controls="accordionTwo">
                {{ $program->name }} 
              </button>
            </h2>
            <div id="accordionTwo1" class="accordion-collapse collapse" aria-labelledby="headingTwo1" data-bs-parent="#accordionExample1">
              <div class="accordion-body">
                <div class="card-datatable table-responsive">
                  <table class="datatables-basic border table display nowrap">
                    <thead>
                      <tr>
                        <th>COURSE</th>
                        <th>TYPE</th>
                        <th>CREDIT</th>
                        <th>MARKS</th>
                        <th>GRADE</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($new_result[$program->program_id] as $result)
                        <tr>
                          <td class="d-flex flex-column">
                            <div>{{ $result->course_name }}</div>
                            <small class="text-muted">{{ $result->course_code }}</small>
                          </td>
                          <td>{{ $result->course_type }}</td>
                          <td>{{ $result->credit }}</td>
                          <td>{{ $result->actual_get_score }}</td>
                          <td>{{ $result->name }}</td>
                        </tr>
                      @endforeach
                      <tr>
                        <td><b>{{ __('adminstaticword.Semester') }} Total</b></td>
                        <td></td>
                        <td>{{ $semesterTotals[$semester] ?? 0 }}</td>
                        <td>{{ $semesterMarksTotals[$semester] ?? 0 }}</td>
                        <td></td>
                      </tr>
                      <tr>
                        <td><b>Cumulative Total</b></td>
                        <td></td>
                        <td>{{ $cumulativeTotal }}</td>
                        <td>{{ $cumulativeMarksTotal }}</td>
                        <td></td>
                      </tr>
                    </tbody>
                  </table>
                </div>  
              </div>
            </div>
          </div>
        </div>
      @endif
    @endforeach
  @endif
@endif
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
  <script src='{{asset(theme."assets/page/transcript.js?v=".RELEASE_VERSION)}}'></script>
@endsection