@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Result')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.certificates'))
<!-- Page CSS -->
@section('stylesheets')
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.min.css")}}' />
<style>
        .background-image {
            position: relative;
            width: 100%;
            height:775px;
            background-image: url("{{url('images/certificates/1.png')}}");
            background-size: cover;
            border: 1px solid #ddd;
        }

        .draggable {
            cursor: grab;
            background-color: #007bff;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            display: inline-block;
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
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.certificates')}}</h5>
    </div>
  </div>
</div>

<!-- Main content -->
<div id="wizard-validation" class="bs-stepper mt-2 linear">
  <div class="bs-stepper-header">
    <div class="step" data-target="#account-details-validation">
      <button type="button" class="step-trigger" aria-selected="false" disabled="disabled">
        <span class="bs-stepper-circle">1</span>
        <span class="bs-stepper-label mt-1">
          <span class="bs-stepper-title">Settings</span>
          <span class="bs-stepper-subtitle">Done</span>
        </span>
      </button>
    </div>
    <div class="line">
      <i class="ti ti-chevron-right"></i>
    </div>
    <div class="step active" data-target="#personal-info-validation">
      <button type="button" class="step-trigger" aria-selected="true">
        <span class="bs-stepper-circle">2</span>
        <span class="bs-stepper-label">
          <span class="bs-stepper-title">Drag & Drop Parameters</span>
          <span class="bs-stepper-subtitle">Provide Details</span>
        </span>
      </button>
    </div>
  </div>
  <div class="bs-stepper-content">
    <div class="row">
      <div class="col-sm-12">
        <div class="card">
          <div class="card-header d-flex justify-content-between pb-0">
            <div class="card-title">
              Drag and place the components where you to see the below mentioned
            </div>
            <div class="submit-reset-button">
              <button class="btn btn-label-primary btn-md waves-effect">Undo</button>
              <button class="btn btn-primary btn-md waves-effect waves-light">Preview</button>
            </div>
          </div>
          <div class="card-body mt-2">
            <div class="row">
              <div class="col-md-12 col-12 mb-md-0 mb-4">
                <div class="draggable" draggable="true" id="variable1">Variable 1</div>
                <div class="draggable" draggable="true" id="variable2">Variable 2</div>
              </div>
              <div class="col-md-12 col-12 mb-md-0 mb-4">
                <div class="background-image" id="dropArea">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@section('scripts')
<script>
    const dropArea = document.getElementById('dropArea');
    const draggables = document.querySelectorAll('.draggable');

    // Handle drag start
    draggables.forEach(draggable => {
        draggable.addEventListener('dragstart', event => {
            event.dataTransfer.setData('text/plain', event.target.id);
        });
    });

    // Handle drag over
    dropArea.addEventListener('dragover', event => {
        event.preventDefault(); // Allow drop
    });

    // Handle drop
    dropArea.addEventListener('drop', event => {
        event.preventDefault();
        const variableId = event.dataTransfer.getData('text/plain');
        const draggedElement = document.getElementById(variableId);

        // Calculate the drop position relative to the background image
        const rect = dropArea.getBoundingClientRect();
        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;

        // Place the element at the dropped position
        draggedElement.style.position = 'absolute';
        draggedElement.style.left = `${x}px`;
        draggedElement.style.top = `${y}px`;

        // Append the element to the drop area
        dropArea.appendChild(draggedElement);

        // Log the position (optional)
        console.log(`Dropped ${variableId} at X: ${x}, Y: ${y}`);
    });
</script>
@endsection
