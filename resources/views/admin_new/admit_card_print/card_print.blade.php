@extends(view_admin.'/layouts.master_admit_card')
@section('title', __('adminstaticword.Admit') . ' ' . __('adminstaticword.Card'))
@section('body')

<!-- Filter Start -->
<div class="container-fluid bg-white mb-5">
  <div class="row g-2 mb-2">
    <div class="col-12">
      <div class="accordion" id="accordionExample">
        <div class="accordion-item"> <!-- removed .card -->
          <h6 class="accordion-header d-flex align-items-center" id="headingTwo">
            <a href="{{ route('admit_card_print.index') }}" 
               class="btn p-0" 
               title="Back">
              <i class="ti ti-arrow-left"></i>
            </a>
            <button type="button" class="accordion-button" data-bs-toggle="collapse"
              data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
              Advance Search
            </button>
          </h6>

          <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo"
            data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <div id="filterContainer">
                <div class="row align-items-end">
                  <div class="col-md-4 mb-2">
                    <label for="university_program_id">Program</label>
                    <select id="university_program_id" name="university_program_id"
                      class="form-select select2 filter_multi" data-allow-clear="true"
                      data-placeholder="Select a Program" data-next-id="program_id"
                      data-next-url="{{ route('ajax.getTermCategoryByProgram') }}" required>
                      <option value="">Select Program</option>
                      @foreach($programs as $program)
                        <option value="{{ $program->university_program_id }}"
                          {{ ($university_program_id ?? '') == $program->university_program_id ? 'selected' : '' }}>
                          {{ $program->name }}
                        </option>
                      @endforeach
                    </select>
                  </div>

          <!-- Center Text -->
          <div class="col-9 col-md-8 text-center">
            <h4 class="mb-1 text-uppercase fw-bold">{{ $client_details->name }}</h4>
            <h6 class="mb-0">(Autonomous w.e.f Academic Year: {{ $student_info->academic_year }})</h6>
            <h6 class="fw-light mb-0">Run by a Society of Higher Education Department, Govt. of West Bengal</h6>
            <h6 class="fw-light mb-0">All Courses Approved by AICTE and Affiliated to MAKAUT</h6>
            <h4 class="mt-2 mb-0">ADMIT CARD</h4>
            <h6 class="mb-0">(REGULAR EVEN Semester Examinations {{ $student_info->academic_year }})</h6>
            <h6 class="mb-0">(For Confidential and Individual Use Only)</h6>
          </div>

          <!-- Spacer Right -->
          <div class="d-none d-md-block col-md-2"></div>
        </div>
      </div>

      <hr class="mt-0 text-black">

      <!-- ===== Candidate Details ===== -->
      <div>
        <div class="row align-items-start">
          <!-- Candidate Info -->
          <div class="col-12 col-md-8">
            <h5 class="ms-2 mb-2 fw-bold">Candidate Details</h5>
            <div class="table-responsive">
              <table class="table table-borderless table-sm mb-0">
                <tr><td class="px-2 fw-bold">Srl. No.:</td><td>{{ $student_info->admit_card_no ?? 'N/A' }}</td></tr>
                <tr><td class="px-2 fw-bold">Name of the Candidate:</td><td>{{ $student_info->full_name ?? 'N/A' }}</td></tr>
                <tr><td class="px-2 fw-bold">Roll Number:</td><td class="fw-bold">{{ $student_info->admit_card_number  ?? 'N/A' }}</td></tr>
                <tr><td class="px-2 fw-bold">Registration No.:</td><td>{{ $student_info->registration_no ?? 'N/A' }} OF {{ $student_info->identification_number_of }}</td></tr>
                <tr><td class="px-2 fw-bold">To be Examination for:</td><td>{{ $student_info->program_name ?? 'N/A' }}</td></tr>
                <tr><td class="px-2 fw-bold">Semester:</td><td>{{ $student_info->semester_name ?? 'N/A' }}</td></tr>
              </table>
            </div>
          </div>

          <!-- Photo & Signature -->
          <div class="col-12 col-md-4 d-flex flex-column align-items-end justify-content-start">
            <!-- Photo -->
            <div class="border border-dark mb-3 d-flex justify-content-center align-items-center overflow-hidden" style="width: 3.5cm; height: 4.5cm;">
              @php
                $profileImg = $student_info->user_img ?? null;
                $instructorName = $student_info->full_name ?? 'User';
              @endphp

              @if($profileImg && App\Helpers\ImageHelper::file_exists_check('profile_img/' . $profileImg))
                <img src="{{ App\Helpers\ImageHelper::file_get_path('profile_img/' . $profileImg) }}" 
                     alt="Passport Photo" class="w-100 h-100 object-fit-cover">
              @else
                {!! default_user_profile_image($instructorName, 'w-100 h-100', '') !!}
              @endif
            </div>

            <!-- Signature -->
            <div class="border border-dark overflow-hidden mb-1" style="width: 3.5cm; height: 1.5cm;">
              @php
                $signature_img = $student_info->signature_img ?? null;
              @endphp
              @if($signature_img && App\Helpers\ImageHelper::file_exists_check('signature_img/' . $signature_img))
                @php
                  $imagePath = App\Helpers\ImageHelper::file_get_path('signature_img/' . $signature_img);
                @endphp
                <img src="{{ $imagePath }}" alt="Student Signature" class="img-fluid w-100 h-100 object-fit-contain">
              @endif
            </div>
          </div>
        </div>

        <!-- ===== Signatures Section ===== -->
        {{-- <div class="row mt-5 justify-content-center text-center">
          <div class="col-4 mx-4">
            <img src="{{ url('images/default/signature.png') }}" alt="Signature" class="img-fluid mb-1" style="max-height: 50px;">
            <p class="border-top border-dark w-100">Asst. Controller of Examinations</p>
          </div>
          <div class="col-4 mx-4">
            <img src="{{ url('images/default/signature.png') }}" alt="Signature" class="img-fluid mb-1" style="max-height: 50px;">
            <p class="border-top border-dark w-100">Controller of Examinations</p>
          </div>
        </div> --}}
        <div class="row mt-4 justify-content-center text-center">
          {{-- Assistant Controller --}}
          <div class="col-4 mx-4 mb-3">
            @php
              $sign_1 = $student_info->asst_controller_signature ?? null;
              $asstImage = ($sign_1 && App\Helpers\ImageHelper::file_exists_check('signature/' . $sign_1)) ? App\Helpers\ImageHelper::file_get_path('signature/' . $sign_1) : null;
            @endphp

            <div class="overflow-hidden" style="height: 50px;">
              @if($asstImage)
                <img src="{{ $asstImage }}" alt="Asst. Controller Signature" class="h-100 object-fit-contain">
              @endif
            </div>
            <p class="border-top border-dark w-100 mt-1">Asst. Controller of Examinations</p>
          </div>

          {{-- Controller --}}
          <div class="col-4 mx-4 mb-3">
            @php
              $sign_2 = $student_info->controller_examination_signature ?? null;
              $controllerImage = ($sign_2 && App\Helpers\ImageHelper::file_exists_check('signature/' . $sign_2)) ? App\Helpers\ImageHelper::file_get_path('signature/' . $sign_2) : null;
            @endphp

            <div class="overflow-hidden" style="height: 50px;">
              @if($controllerImage)
                <img src="{{ $controllerImage }}" alt="Controller Signature" class="h-100 object-fit-contain">
              @endif
            </div>
            <p class="border-top border-dark w-100 mt-1">Controller of Examinations</p>
          </div>
                  <div class="col-md-4 mb-2">
                    <label for="program_id">Term Category </label>
                    <select id="program_id" name="program_id" class="form-select select2 filter_multi"
                      data-allow-clear="true" data-placeholder="Select" required>
                      <option value="">Select Term Category</option>
                      @foreach($term_categories as $term_category)
                        <option value="{{ $term_category->program_id }}"
                          {{ ($program_id ?? '') == $term_category->program_id ? 'selected' : '' }}>
                          {{ $term_category->name }}
                        </option>
                      @endforeach
                    </select>
                  </div>

                  <div class="col-md-4 mb-2 d-flex justify-content-end gap-2">
                    <a href="{{ route('admit_card_print.all_card_print', $examination_schedule_id) }}"
                      class="btn btn-label-primary waves-effect align-self-end">
                      Reset
                    </a>
                    <a href="#" id="search" class="btn btn-primary waves-effect waves-light align-self-end">
                      Search
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
<!-- /Filter End -->

@if(count($schedule_array) > 0)
  @foreach($schedule_array as $registration_no => $student_courses)
    @php
      $student_info = $student_courses->first();
    @endphp

    <div class="container-fluid bg-white p-3 p-md-4 mb-5">
      <!-- ===== Header Section ===== -->
      <div class="border border-dark p-3 p-md-4">
        <div class="text-center pb-2">
          <div class="row align-items-center">
            <!-- Left Logo -->
            <div class="col-3 col-md-2 text-start text-md-center mb-3 mb-md-0">
              <img title="{{ $project_title }}" 
                src="@if($client_details->logomark && file_exists(AWS_PATH.'/client_logo/'.$client_details->logomark)) 
                  {{url('lms_media/client_logo/'.$client_details->logomark)}}?v={{RELEASE_VERSION}} 
                @else 
                  {{url('images/logo/'.$gsetting->logo)}}?v={{RELEASE_VERSION}} 
                @endif" 
                alt="{{ $project_title }}" 
                class="img-fluid">
            </div>

            <!-- Center Text -->
            <div class="col-9 col-md-8 text-center">
              <h4 class="mb-1 text-uppercase fw-bold">{{ $client_details->name }}</h4>
              <h6 class="mb-0">(Autonomous w.e.f Academic Year: {{ $student_info->term_name }})</h6>
              <h6 class="fw-light mb-0">Run by a Society of Higher Education Department, Govt. of West Bengal</h6>
              <h6 class="fw-light mb-0">All Courses Approved by AICTE and Affiliated to MAKAUT</h6>
              <h4 class="mt-2 mb-0">ADMIT CARD</h4>
              <h6 class="mb-0">(REGULAR EVEN Semester Examinations {{ $student_info->term_name }})</h6>
              <h6 class="mb-0">(For Confidential and Individual Use Only)</h6>
            </div>

            <!-- Spacer Right -->
            <div class="d-none d-md-block col-md-2"></div>
          </div>
        </div>

        <hr class="mt-0 text-black">

        <!-- ===== Candidate Details ===== -->
        <div>
          <div class="row align-items-start">
            <!-- Candidate Info -->
            <div class="col-12 col-md-8">
              <h5 class="ms-2 mb-2 fw-bold">Candidate Details</h5>
              <div class="table-responsive">
                <table class="table table-borderless table-sm mb-0">
                  <tr><td class="px-2 fw-bold">Srl. No.:</td><td>RCCT/S2/R/{{ $registration_no }}</td></tr>
                  <tr><td class="px-2 fw-bold">Name of the Candidate:</td><td>{{ $student_info->full_name ?? 'N/A' }}</td></tr>
                  <tr><td class="px-2 fw-bold">Roll Number:</td><td class="fw-bold">{{ $registration_no }}</td></tr>
                  <tr><td class="px-2 fw-bold">Registration No.:</td><td>{{ $registration_no }} ({{ $student_info->term_name }})</td></tr>
                  <tr><td class="px-2 fw-bold">To be Examination for:</td><td>{{ $student_info->program_name ?? 'N/A' }}</td></tr>
                  <tr><td class="px-2 fw-bold">Semester:</td><td>{{ $student_info->semester_name ?? 'N/A' }}</td></tr>
                </table>
              </div>
            </div>

            <!-- Photo & Signature -->
            <div class="col-12 col-md-4 d-flex flex-column align-items-end justify-content-start">
              <!-- Photo -->
              <div class="border border-dark mb-3 d-flex justify-content-center align-items-center overflow-hidden" style="width: 3.5cm; height: 4.5cm;">
                @php
                  $profileImg = $student_info->user_img ?? null;
                  $instructorName = $student_info->full_name ?? 'User';
                @endphp

                @if($profileImg && App\Helpers\ImageHelper::file_exists_check('profile_img/' . $profileImg))
                  <img src="{{ App\Helpers\ImageHelper::file_get_path('profile_img/' . $profileImg) }}" 
                      alt="Passport Photo" class="w-100 h-100 object-fit-cover">
                @else
                  {!! default_user_profile_image($instructorName, 'w-100 h-100', '') !!}
                @endif
              </div>

              <!-- Signature -->
              <div class="border border-dark overflow-hidden mb-1" style="width: 3.5cm; height: 1.5cm;">
                <img src="{{ url('images/default/signature.png') }}" alt="Signature" class="img-fluid w-100 h-100 object-fit-contain">
              </div>
            </div>
          </div>

          <!-- ===== Signatures Section ===== -->
          <div class="row mt-5 justify-content-center text-center">
            <div class="col-4 mx-4">
              <img src="{{ url('images/default/signature.png') }}" alt="Signature" class="img-fluid mb-1" style="max-height: 50px;">
              <p class="border-top border-dark w-100">Asst. Controller of Examinations</p>
            </div>
            <div class="col-4 mx-4">
              <img src="{{ url('images/default/signature.png') }}" alt="Signature" class="img-fluid mb-1" style="max-height: 50px;">
              <p class="border-top border-dark w-100">Controller of Examinations</p>
            </div>
          </div>
        </div>

        <hr class="mt-0 text-black">

        <!-- ===== Papers Table ===== -->
        <h5>Papers to be Appeared For:</h5>
        <div class="table-responsive">
          <table class="table table-bordered border-dark mb-4">
            <thead class="text-center">
              <tr>
                <th>Sl.No</th>
                <th>Paper Code</th>
                <th>Paper Name</th>
                <th>Signature of Invigilator</th>
              </tr>
            </thead>
            <tbody>
              @foreach($student_courses as $index => $course)
                <tr>
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td>{{ $course->course_code ?? '-' }}</td>
                  <td>{{ $course->course_name ?? '-' }}</td>
                  <td></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <!-- ===== Footer Note ===== -->
        <p class="small mt-5 mb-0 text-wrap">
          Invigilator Signature is mandatory during all the examinations.<br>
          For discrepancies contact the Examination Office immediately.<br>
          Please keep a copy of this Admit Card for future reference. After the Examination, Admit Cards will not be available on the Portal.
        </p>
      </div>
    </div>

  @endforeach

<!-- Print Button -->
<div class="layout-demo-info">
 <button class="btn btn-primary mt-3 waves-effect waves-light float-right" id="print_button">
    {{__('adminstaticword.Print')}} {{__('adminstaticword.Admit')}} {{__('adminstaticword.Card')}}
  </button>
</div>

@else

  <!-- Empty State -->
  <div class="container-fluid bg-white p-5 text-center">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="empty-state">
          <div class="empty-state-icon">
            <i class="ti ti-file-off" style="font-size: 4rem; color: #6c757d;"></i>
          </div>
          <h4 class="empty-state-title mt-3">No Admit Cards Found</h4>
          <p class="empty-state-subtitle text-muted">
            Admit Card not available for the selected filter criteria.
          </p>
          <div class="empty-state-action mt-4">
            <a href="{{ route('admit_card_print.all_card_print', $examination_schedule_id) }}" 
               class="btn btn-primary waves-effect waves-light">
              Clear Filters
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
@endif

@endsection

@section('scripts')
<script>
  examinationScheduleId= "{{ $examination_schedule_id }}";
  admitCardPrintAll = "{{ route('admit_card_print.all_card_print', ['id' => $examination_schedule_id]) }}";
</script>
<script src='{{asset(theme."assets/page/admit_card_print_all.js?v=".RELEASE_VERSION)}}'></script>
@endsection