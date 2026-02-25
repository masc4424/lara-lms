@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.Certificate') . ' ' . __('adminstaticword.Log'))
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
<!-- Page CSS -->
@section('stylesheets')
<style>
  .background-image {
    position: relative;
    width: 100%; /* Or a specific width */
    background-image: url("{{App\Helpers\ImageHelper::getBase64Image($template->image,'certificate_template')}}");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
  }
  .preview-screen .draggable {
    border:none !important;
  }
</style>
@endsection
<!-- Page CSS -->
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
@if ($errors->any())
<div class="alert alert-danger">
  <strong>Whoops!</strong> There were some problems.<br><br>
  <ul>
    @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
</div>
@endif
<div class="row">
  <div class="d-flex justify-content-between mb-3">
    @if(permissionCheck(['reports.certificate_logs','All Permission']))
    <a href="{{ route('reports.certificate_logs_index') }}">
      <i class="ti ti-arrow-left text-black"></i>
    </a>
    @endif
  </div>
</div>
<div class="card shadow-sm border-0 rounded-3 mb-3">
  <div class="card-body py-3">
    <div class="row align-items-center text-muted small mb-2">
      <div class="col-md-2">{{__('adminstaticword.Student')}} {{__('adminstaticword.Name')}}</div>
      <div class="col-md-2">{{__('adminstaticword.Course')}} {{__('adminstaticword.Name')}}</div>
      <div class="col-md-2">{{__('adminstaticword.Certificate')}} {{__('adminstaticword.number')}}</div>
      <div class="col-md-2">{{__('adminstaticword.Published')}} {{__('adminstaticword.On')}}</div>
      <div class="col-md-2">{{__('adminstaticword.Instructed')}} {{__('adminstaticword.By')}}</div>
      <div class="col-md-2"></div>
    </div>

    <div class="row align-items-center">
      <div class="col-md-2">
        <span class="text-dark">{{ $certificate->student_name }} ({{ $certificate->identification_number }})</span>
      </div>
      <div class="col-md-2">
        <span class="text-dark">{{ $certificate->course_name }}</span>
      </div>
      <div class="col-md-2">
        <span class="text-dark">{{ $certificate->certificate_no }}</span>
      </div>
      <div class="col-md-2">
        <span class="text-dark">{{ \Carbon\Carbon::parse($certificate->publish_date)->format('d M Y') }}</span>
      </div>
      <div class="col-md-2 d-flex align-items-center gap-2">
        <div class="avatar avatar-sm me-2">
          @php
            $profileImg = $certificate->user_img ?? null;
            $instructorName = $certificate->instructor_name ?? 'User';
          @endphp

          @if($profileImg && App\Helpers\ImageHelper::file_exists_check('profile_img/' . $profileImg))
            @php
              $imagePath = App\Helpers\ImageHelper::file_get_path('profile_img/' . $profileImg);
            @endphp
            <div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top">
              <img src="{{ $imagePath }}" alt="Avatar" class="rounded-circle pull-up">
            </div>
          @else
            @php
              $shortName = strtoupper(substr($instructorName, 0, 1));
              $imagePath = default_user_profile_image($shortName, "rounded-circle pull-up");
            @endphp
            <div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top">
              {!! $imagePath !!}
            </div>
          @endif
        </div>
        <span class="text-dark">{{ $instructorName }}</span>
      </div>
      <div class="col-md-2 text-end mt-xl-n3">
        <button type="button" id="downloadBtn" class="btn btn-label-primary btn-sm">
          <i class="ti ti-download me-1"></i>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Main content -->
<form method="post" id="form-validation">
  {{csrf_field()}}
  <div class="bs-stepper-content p-0">
    <div class="row">
      <div class="col-sm-12">
        @if(isset($preview))
        <div class="card">
          <div class="card-body mt-2">
            <div class="background-image preview-screen" id="dropArea">
              {!! $preview !!}
            </div>
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</form>
@endsection
@section('scripts')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src='{{asset(theme."assets/page/certificates_preview.js?v=1.0")}}'></script>
  <script>
    // Initialize the DragDropHandler class
  const dragDrop = new DragDropHandler(
    'dropArea',
    '{{App\Helpers\ImageHelper::file_get_path('certificate_template/'.$template->image)}}',
  );
  </script>
@endsection