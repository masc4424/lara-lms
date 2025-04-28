@extends(view_student.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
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
  <!-- User-detail Sidebar -->
  <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
    {!! $profile_leftbar !!}
  </div>
  <!--/ User Sidebar -->

  <!-- User Content -->
  <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
    <div class="row">
      <div class="col-12">
        <ul class="nav nav-pills" role="tablist">
          <li class="nav-item me-2" role="presentation">
            <a class="nav-link" 
              href="{{route('user.my_profile')}}" 
              aria-selected="true">
              <i class="tf-icons ti ti-users ti-xs me-1"></i>
              {{ __('adminstaticword.Account') }}
            </a>
          </li>
          @if(isset($row->user_type) && $row->user_type=='s')
          <li class="nav-item me-2" role="presentation">
            <a class="nav-link" 
              href="{{route('user.student_program_details')}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti ti-stack-2 ti-xs me-1"></i>
              {{ __('adminstaticword.Program') }} {{ __('adminstaticword.Details') }}
            </a>
          </li>
           @endif
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{route('user.my_security')}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti ti-lock ti-xs me-1"></i>
              {{ __('adminstaticword.Security') }}
            </a>
          </li>
          @if(isset($row->user_type) && $row->user_type=='s')
          <li class="nav-item me-2" role="presentation">
            <a class="nav-link active" 
              href="{{route('user.student_academic_details')}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons me-1"></i>
              {{ __('adminstaticword.Academic') }} {{ __('adminstaticword.Details') }}
            </a>
          </li>
          @endif
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{route('user.switchRoleAccount')}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti-xs me-1 ti ti-exchange"></i>
              {{ __('adminstaticword.account_switch') }}
            </a>
          </li>
        </ul>
      </div>
    </div>
    @if(isset($profileData))
    <!-- Personal Information -->
    <div class="accordion mb-3" id="personalInfoAccordion">
      <div class="accordion" id="personalInfoAccordion">
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingPersonalInfo">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePersonalInfo" aria-expanded="true" aria-controls="collapsePersonalInfo">
              <h5>Personal Information</h5>
            </button>
          </h2>
          <div id="collapsePersonalInfo" class="accordion-collapse collapse show" aria-labelledby="headingPersonalInfo" data-bs-parent="  #personalInfoAccordion">
            <div class="accordion-body">
              <!-- Basic Identity -->
              <h5 class="ms-3 mb-3">Basic Identity</h5>
              <div class="row mb-3 ms-2">
                <div class="col-md-4">
                 <div class="text-secondary" style="font-size:9px;">NAME</div>
                  <div class="fs-tiny fw-bold">{{ $profileData->name ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                 <div class="text-secondary" style="font-size:9px;">DATE OF BIRTH</div>
                  <div class="fs-tiny fw-bold">
                    {{$profileData->dob ?? '-' }}
                  {{--!  {{ \Carbon\Carbon::parse($profileData->dob)->format('jS \of F, Y') ?? '-' }} !--}}</div>
                </div>
                <div class="col-md-4">
                 <div class="text-secondary" style="font-size:9px;">GENDER</div>
                  <div class="fs-tiny fw-bold">{{ $profileData->gender_name ?? '-' }}</div>
                </div>
              </div>

              <div class="row mb-3 ms-2">
                <div class="col-md-4">
                 <div class="text-secondary" style="font-size:9px;">NATIONALITY</div>
                  <div class="fs-tiny fw-bold">{{ $profileData->nationality_name ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                 <div class="text-secondary" style="font-size:9px;">RELIGION</div>
                  <div class="fs-tiny fw-bold">{{ $profileData->religion_name ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                 <div class="text-secondary" style="font-size:9px;">BLOOD GROUP</div>
                  <div class="fs-tiny fw-bold">{{ $profileData->blood_group ?? '-' }}</div>
                </div>
              </div>

              <div class="row mb-3 ms-2">
                <div class="col-md-4">
                 <div class="text-secondary" style="font-size:9px;">AADHAR CARD</div>
                  <div class="fs-tiny fw-bold">{{ $profileData->aadhar_card_no ?? '-' }}</div>
                </div>
              </div>

              <hr>

              <!-- Caste & Reservation -->
              <h5 class="ms-3 mb-3">Caste & Reservation</h5>
              <div class="row mb-3 ms-2">
                <div class="col-md-4">
                 <div class="text-secondary" style="font-size:9px;">CASTE</div>
                  <div class="fs-tiny fw-bold">{{ $profileData->caste_name ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                 <div class="text-secondary" style="font-size:9px;">PWD</div>
                  <div class="fs-tiny fw-bold">{{$profileData->pwd ?? '-' }} {{--! {{ $profileData->pwd_status == 'y' ? 'Yes ('.($profileData->disability_name ?? '').')' : 'No' }} --}}</div>
                </div>
                <div class="col-md-4">
                 <div class="text-secondary" style="font-size:9px;">LATERAL ENTRY</div>
                  <div class="fs-tiny fw-bold">{{ $profileData->lateral_entry ?? '-' }}{{--!{{ $profileData->lateral_entry == 'y' ? 'Yes' : 'No' }} --}}</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Contact & Personal Details -->
    <div class="accordion mb-3" id="contactDetailsAccordion">
      <div class="accordion-item">
        <h2 class="accordion-header" id="headingcontactDetails">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapsecontactDetails" aria-expanded="true" aria-controls="collapsecontactDetails">
            <h5>Contact & Personal Details</h5>
          </button>
        </h2>
        <div id="collapsecontactDetails" class="accordion-collapse collapse show" aria-labelledby="headingcontactDetails" data-bs-parent="#contactDetailsAccordion">
          <div class="accordion-body">

            <!-- Contact Info -->
            <h5 class="ms-3 mb-3">Contact</h5>
            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">MOBILE</div>
                <div class="fs-tiny fw-bold">{{ $profileData->mobile ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">EMAIL</div>
                <div class="fs-tiny fw-bold">{{ $profileData->email ?? '-' }}</div>
              </div>
            </div>

            <hr>
            <!-- Guardian Info -->
            <h5 class="ms-3 mb-3">Guardian Details</h5>
            <div class="row mb-3 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">FATHER'S NAME</div>
                <div class="fs-tiny fw-bold">{{ $profileData->fathers_name ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">FATHER'S OCCUPATION</div>
                <div class="fs-tiny fw-bold">{{ $profileData->fathers_occupation ?? '-' }}</div>
              </div>
            </div>

            <div class="row mb-3 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">MOTHER'S NAME</div>
                <div class="fs-tiny fw-bold">{{ $profileData->mothers_name ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">MOTHER'S OCCUPATION</div>
                <div class="fs-tiny fw-bold">{{ $profileData->mothers_occupation ?? '-' }}</div>
              </div>
            </div>

            <div class="row mb-3 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">PARENT'S NAME</div>
                <div class="fs-tiny fw-bold">{{ $profileData->parents_name ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">PARENT'S MOBILE</div>
                <div class="fs-tiny fw-bold">{{ $profileData->parents_mobile ?? '-' }}</div>
              </div>
              <div class="col-md-3">
               <div class="text-secondary" style="font-size:9px;">PARENT'S EMAIL</div>
                <div class="fs-tiny fw-bold">{{ $profileData->parents_email ?? '-' }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Address -->
    <div class="accordion mb-3" id="addressDetailsAccordion">
      <div class="accordion-item">
        <h2 class="accordion-header" id="headingaddressDetails">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseaddressDetails" aria-expanded="true" aria-controls="collapsecontactDetails">
            <h5>Address</h5>
          </button>
        </h2>
        <div id="collapseaddressDetails" class="accordion-collapse collapse show" aria-labelledby="headingaddressDetails" data-bs-parent="#addressDetailsAccordion">
          <div class="accordion-body">
            <!-- Permanent Address -->
            <h5 class="mb-3 ms-3">Permanent</h5>
            <div class="row mb-4 ms-2">
              <div class="col-md-12">
               <div class="text-secondary" style="font-size:9px;">FULL ADDRESS</div>
                <div class="fs-tiny fw-bold">{{ $profileData->perm_address ?? '-' }}</div>
              </div>
            </div>
            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">DISTRICT</div>
                <div class="fs-tiny fw-bold">{{ $profileData->perm_district ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">PO</div>
                <div class="fs-tiny fw-bold">{{ $profileData->perm_po ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">PS</div>
                <div class="fs-tiny fw-bold">{{ $profileData->perm_ps ?? '-' }}</div>
              </div>
            </div>
            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">PINCODE</div>
                <div class="fs-tiny fw-bold">{{ $profileData->perm_pincode ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">COUNTRY</div>
                <div class="fs-tiny fw-bold">{{ $profileData->perm_country_name ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">STATE</div>
                <div class="fs-tiny fw-bold">{{ $profileData->perm_state ?? '-' }}</div>
              </div>
            </div>

            <hr>
            <!-- Mailing Address -->
            <h5 class="mb-3 ms-3">Mailing</h5>
             <div class="row mb-4 ms-2">
              <div class="col-md-12">
               <div class="text-secondary" style="font-size:9px;">FULL ADDRESS</div>
                <div class="fs-tiny fw-bold">{{ $profileData->mail_address ?? '-' }}</div>
              </div>
            </div>
            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">DISTRICT</div>
                <div class="fs-tiny fw-bold">{{ $profileData->mail_district ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">PO</div>
                <div class="fs-tiny fw-bold">{{ $profileData->mail_po ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">PS</div>
                <div class="fs-tiny fw-bold">{{ $profileData->mail_ps ?? '-' }}</div>
              </div>
            </div>
            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">PINCODE</div>
                <div class="fs-tiny fw-bold">{{ $profileData->mail_pincode ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">COUNTRY</div>
                <div class="fs-tiny fw-bold">{{ $profileData->mail_country_name ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">STATE</div>
                <div class="fs-tiny fw-bold">{{ $profileData->mail_state ?? '-' }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Academic Information -->
    <div class="accordion mb-3" id="academicDetailsAccordion">
      <div class="accordion-item">
        <h2 class="accordion-header" id="headingaddressDetails">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseacademicDetails" aria-expanded="true" aria-controls="collapsecontactDetails">
            <h5>Academic Information</h5>
          </button>
        </h2>
        <div id="collapseacademicDetails" class="accordion-collapse collapse show" aria-labelledby="headingacademicDetails" data-bs-parent="#academicDetailsAccordion">
          <div class="accordion-body">
            <!-- Course & University Details -->
            <h5 class="mb-3 ms-3">Course & University Details</h5>
            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">COURSE NAME</div>
                <div class="fs-tiny fw-bold">{{ $profileData->course_name ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">CORE SUBJECT</div>
                <div class="fs-tiny fw-bold">{{ $profileData->core_subject_name ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">SEMESTER</div>
                <div class="fs-tiny fw-bold">{{ $profileData->semester ?? '-' }}</div>
              </div>
            </div>

            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">ALLOTTED BRANCH</div>
                <div class="fs-tiny fw-bold">{{ $profileData->allotted_branch ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">MAKAUT REGISTERED</div>
                <div class="fs-tiny fw-bold">{{ $profileData->makaut_registered ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">REGISTRATION NO</div>
                <div class="fs-tiny fw-bold">{{ $profileData->registratio_no ?? '-' }}</div>
              </div>
            </div>

            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">OTHER UNIVERSITY NAME</div>
                <div class="fs-tiny fw-bold">{{ $profileData->other_university_name ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">UNIVERSITY ROLL NO.</div>
                <div class="fs-tiny fw-bold">{{ $profileData->university_roll_no ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">CLASS ROLL NO.</div>
                <div class="fs-tiny fw-bold">{{ $profileData->class_roll_no ?? '-' }}</div>
              </div>
            </div>

            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">ENROLEMENT NO.</div>
                <div class="fs-tiny fw-bold">{{ $profileData->enrollment_no ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">CLASS ROLL YEAR</div>
                <div class="fs-tiny fw-bold">{{ $profileData->class_roll_year ?? '-' }}</div>
              </div>
            </div>

            <hr>

            <!-- Application Details -->
            <h5 class="mb-3 ms-3">Application Details</h5>
            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">APPLICATION ID</div>
                <div class="fs-tiny fw-bold">{{ $profileData->application_id ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">APPROVED ?</div>
                <div class="fs-tiny fw-bold">{{$profileData->is_approved ?? '-' }}{{--! {{ $profileData->is_approved == 'y' ? 'Yes' : 'No' }} !--}}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">FORM SUBMITTED</div>
                <div class="fs-tiny fw-bold">{{ $profileData->is_form_submitted?? '-' }}{{--!{{ $profileData->is_form_submitted == 'y' ? 'Yes' : 'No' }} !--}}</div>
              </div>
            </div>

            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">ENTRANCE EXAM</div>
                <div class="fs-tiny fw-bold">{{ $profileData->entrance_exam ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">RANK</div>
                <div class="fs-tiny fw-bold">{{ $profileData->rank ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">HS REGN NO.</div>
                <div class="fs-tiny fw-bold">{{ $profileData->hs_regn_no ?? '-' }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Academic Performance -->
    <div class="accordion mb-3" id="academicperDetailsAccordion">
      <div class="accordion-item">
        <h2 class="accordion-header" id="headingperDetails">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseacademicperDetails" aria-expanded="true" aria-controls="collapsecontactDetails">
            <h5>Academic Performance</h5>
          </button>
        </h2>
        <div id="collapseacademicperDetails" class="accordion-collapse collapse show" aria-labelledby="headingacademicperDetails" data-bs-parent="#academicDetailsAccordion">
          <div class="accordion-body">
            <!-- Academic Performance -->
            <h5 class="mb-3 ms-3">Class 10</h5>
            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">TOTAL MARKS</div>
                <div class="fs-tiny fw-bold">{{ $profileData->total_marks_class_10 ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">MARKS OBTAINED</div>
                <div class="fs-tiny fw-bold">{{ $profileData->marks_obtained_class_10 ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">PERCENTAGE</div>
                <div class="fs-tiny fw-bold">{{ $profileData->percentage_class_10 != '' ? $profileData->percentage_class_10.'%' : '--' }}</div>
              </div>
            </div>

            <hr>
            
            <h5 class="mb-3 ms-3">Class 10+2</h5>
            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">TOTAL MARKS</div>
                <div class="fs-tiny fw-bold">{{ $profileData->total_marks_class_12 ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">MARKS OBTAINED</div>
                <div class="fs-tiny fw-bold">{{ $profileData->marks_obtained_class_12 ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">PERCENTAGE</div>
                <div class="fs-tiny fw-bold">{{ $profileData->percentage_class_12 != '' ? $profileData->percentage_class_12.'%' : '--' }}</div>
              </div>
            </div>

            <hr>

            <h5 class="mb-3 ms-3">Diploma</h5>
            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">TOTAL MARKS</div>
                <div class="fs-tiny fw-bold">{{ $profileData->total_marks_diploma ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">MARKS OBTAINED</div>
                <div class="fs-tiny fw-bold">{{ $profileData->marks_obtained_diploma ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">PERCENTAGE</div>
                <div class="fs-tiny fw-bold">{{ $profileData->percentage_diploma != '' ? $profileData->percentage_diploma.'%' : '--' }}</div>
              </div>
            </div>

            <hr>

            <h5 class="mb-3 ms-3">Undergraduate</h5>
            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">TOTAL MARKS</div>
                <div class="fs-tiny fw-bold">{{ $profileData->total_marks_ug ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">MARKS OBTAINED</div>
                <div class="fs-tiny fw-bold">{{ $profileData->marks_obtained_ug ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">PERCENTAGE</div>
                <div class="fs-tiny fw-bold">{{ $profileData->percentage_ug != '' ? $profileData->percentage_ug.'%' : '--' }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Family Income -->
    <div class="accordion mb-3" id="familyincDetailsAccordion">
      <div class="accordion-item">
        <h2 class="accordion-header" id="headingfamilyincDetails">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefamilyincDetails" aria-expanded="true" aria-controls="collapsefamilyincDetails">
            <h5>Family Income</h5>
          </button>
        </h2>
        <div id="collapsefamilyincDetails" class="accordion-collapse collapse show" aria-labelledby="headingfamilyincDetails" data-bs-parent="#familyincDetailsAccordion">
          <div class="accordion-body">
            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">FAMILY INCOME</div>
                <div class="fs-tiny fw-bold">{{ $profileData->family_income ?? '-' }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Education Gaps -->
    <div class="accordion mb-3" id="edugapDetailsAccordion">
      <div class="accordion-item">
        <h2 class="accordion-header" id="headingedugapDetails">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseedugapDetails" aria-expanded="true" aria-controls="collapseedugapDetails">
            <h5 class="mb-0">Education Gaps</h5>
          </button>
        </h2>
        <div id="collapseedugapDetails" class="accordion-collapse collapse show" aria-labelledby="headingedugapDetails" data-bs-parent="#edugapDetailsAccordion">
          <div class="accordion-body">
            <div class="row mb-4 ms-2">
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">BREAK IN STUDIES</div>
                <div class="fs-tiny fw-bold">{{ $profileData->breakIn_studies ?? '-' }}</div>
              </div>
              <div class="col-md-4">
               <div class="text-secondary" style="font-size:9px;">REASON</div>
                <div class="fs-tiny fw-bold">{{ $profileData->breakIn_studies_reason ?? '-' }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    @else
    <div class="row">
      <div class="col-md-12 col-xs-12">
        <p class="text-center mt-5">
          No data available
        </p>
      </div>
    </div>
    @endif
  </div>
  <!--/ User Content -->
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/student/student_program_details.js?v=".time())}}'></script>
@endsection