@extends(view_teacher.'/layouts.master')
{{-- @section('title', $title) --}}
@section('parent_url', route('teacher.course.index'))
@section('parent_title', __('adminstaticword.Course'))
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

<div class="mb-3">
    <span class="text-body d-flex justify-content-between">
        <span class="d-flex gap-3">
            <a href="{{ route('teacher.course.index') }}">
                <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow" class="me-1">
            </a>
            <h4 class="mb-0">Exit survey</h4>
        </span>
        <span class="mt-3">
            <a href="{{ route('teacher.course.exit_survey_hide_response') }}" class="bg-label-danger p-2 rounded-2 me-3">
                <i class="ti ti-eye-off me-1"></i><small>Hide Responses</small>
            </a>
            <a href="" class="bg-label-primary p-2 rounded-2 me-3">
                <i class="ti ti-download me-1"></i><small>Download</small>
            </a>
            <a href="" class="bg-label-primary p-2 rounded-2">
                <i class="ti ti-pencil me-1"></i><small>Edit</small>
            </a>
        </span>
        
       
    </span>  
    <p class="px-3 ms-4">Media & Communication  &bull;  <small>Expiring in 3 days</small> </p>
</div>
<!-- Doughnut Chart -->

<div class="row">
    <div class="col-lg-4 col-12 mb-4">
        <div class="card">
        <h5 class="card-header">Q1</h5>
        <div class="card-body pt-0">
            <h6>Did you enjoy the course?</h6>
            <div class="position-relative" style="height: 300px;">
                <canvas id="doughnutChart" class="chartjs mb-4" data-height="300"></canvas>
                <div class="position-absolute top-50 start-50 translate-middle text-center">
                    <div>Yes</div>
                    <div style="font-size: 2rem; font-weight: bold;">72%</div>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-3 justify-content-start">
            <div class="d-flex align-items-center">
                    <span class="badge badge-dot me-2 cursor-pointer rounded-pill" 
                        style="background-color: #ffed00; width: 12px; height: 12px"></span>
                    <span class="text-muted">Unsure</span>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge badge-dot me-2 cursor-pointer rounded-pill" 
                        style="background-color: #38e3d4; width: 12px; height: 12px"></span>
                    <span class="text-muted">Very Weak</span>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge badge-dot me-2 cursor-pointer rounded-pill" 
                        style="background-color: #9875fa; width: 12px; height: 12px"></span>
                    <span class="text-muted">Weak</span>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge badge-dot me-2 cursor-pointer rounded-pill" 
                        style="background-color: #eeeeee; width: 12px; height: 12px"></span>
                    <span class="text-muted">Strong</span>
                </div>
            </div>
        </div>
        </div>
    </div>
    <div class="col-lg-4 col-12 mb-4">
        <div class="card">
        <h5 class="card-header">Q2</h5>
        <div class="card-body pt-0">
            <h6>Did this course impact your understanding of the subject overall ?</h6>
            <div class="position-relative" style="height: 300px;">
                <canvas id="doughnutChart_2" class="chartjs mb-4" data-height="300"></canvas>
                <div class="position-absolute top-50 start-50 translate-middle text-center">
                    <div>Yes</div>
                    <div style="font-size: 2rem; font-weight: bold;">72%</div>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-3 justify-content-start">
                <div class="d-flex align-items-center">
                    <span class="badge badge-dot me-2 cursor-pointer rounded-pill" 
                        style="background-color: #ffed00; width: 12px; height: 12px"></span>
                    <span class="text-muted">Unsure</span>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge badge-dot me-2 cursor-pointer rounded-pill" 
                        style="background-color: #38e3d4; width: 12px; height: 12px"></span>
                    <span class="text-muted">Very Weak</span>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge badge-dot me-2 cursor-pointer rounded-pill" 
                        style="background-color: #9875fa; width: 12px; height: 12px"></span>
                    <span class="text-muted">Weak</span>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge badge-dot me-2 cursor-pointer rounded-pill" 
                        style="background-color: #eeeeee; width: 12px; height: 12px"></span>
                    <span class="text-muted">Strong</span>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>

<!--
<div class="col-lg-4 col-12 mb-4">
    <div class="card">
    <h5 class="card-header">Q3</h5>
    <div class="card-body pt-0">
        <h6>Did the course content connect with your goals, interests, or prior knowledge?</h6>
        <div class="position-relative" style="height: 300px;">
            <canvas id="doughnutChart" class="chartjs mb-4" data-height="300"></canvas>
            <div class="position-absolute top-50 start-50 translate-middle text-center">
                <div>Yes</div>
                <div style="font-size: 2rem; font-weight: bold;">72%</div>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-3 justify-content-start">
            <div class="d-flex align-items-center">
                <span class="badge badge-dot me-2 cursor-pointer rounded-pill" 
                     style="background-color: #ffed00; width: 12px; height: 12px"></span>
                <span class="text-muted">Unsure</span>
            </div>
            <div class="d-flex align-items-center">
                <span class="badge badge-dot me-2 cursor-pointer rounded-pill" 
                     style="background-color: #38e3d4; width: 12px; height: 12px"></span>
                <span class="text-muted">Very Weak</span>
            </div>
            <div class="d-flex align-items-center">
                <span class="badge badge-dot me-2 cursor-pointer rounded-pill" 
                     style="background-color: #9875fa; width: 12px; height: 12px"></span>
                <span class="text-muted">Weak</span>
            </div>
            <div class="d-flex align-items-center">
                <span class="badge badge-dot me-2 cursor-pointer rounded-pill" 
                     style="background-color: #eeeeee; width: 12px; height: 12px"></span>
                <span class="text-muted">Strong</span>
            </div>
        </div>
    </div>
    </div>
</div>

<div class="col-lg-4 col-12 mb-4">
    <div class="card">
    <h5 class="card-header">Q1</h5>
    <div class="card-body pt-0">
        <h6>Did you enjoy the course?</h6>
        <div class="position-relative" style="height: 300px;">
            <canvas id="doughnutChart" class="chartjs mb-4" data-height="300"></canvas>
            <div class="position-absolute top-50 start-50 translate-middle text-center">
                <div>Yes</div>
                <div style="font-size: 2rem; font-weight: bold;">72%</div>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-3 justify-content-start">
            <div class="d-flex align-items-center">
                <span class="badge badge-dot me-2 cursor-pointer rounded-pill" 
                     style="background-color: #ffed00; width: 12px; height: 12px"></span>
                <span class="text-muted">Unsure</span>
            </div>
            <div class="d-flex align-items-center">
                <span class="badge badge-dot me-2 cursor-pointer rounded-pill" 
                     style="background-color: #38e3d4; width: 12px; height: 12px"></span>
                <span class="text-muted">Very Weak</span>
            </div>
            <div class="d-flex align-items-center">
                <span class="badge badge-dot me-2 cursor-pointer rounded-pill" 
                     style="background-color: #9875fa; width: 12px; height: 12px"></span>
                <span class="text-muted">Weak</span>
            </div>
            <div class="d-flex align-items-center">
                <span class="badge badge-dot me-2 cursor-pointer rounded-pill" 
                     style="background-color: #eeeeee; width: 12px; height: 12px"></span>
                <span class="text-muted">Strong</span>
            </div>
        </div>
    </div>
    </div>
</div> -->

@endsection

@section('scripts')
<script src='{{asset(theme."assets/vendor/libs/chartjs/chartjs.js?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/teacher/exit_survey_view_response.js")}}'></script>
@endsection