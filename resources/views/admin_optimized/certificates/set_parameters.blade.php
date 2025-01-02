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
    width: 100%; /* Or a specific width */
    background-image: url("{{url('images/certificates/1.png')}}");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
  }

  .draggable {
    cursor: move;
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
        @if(isset($preview))
        <div class="card">
          <div class="card-body mt-2">
            <div class="background-image" id="dropArea">
              {!! $preview !!}
            </div>
          </div>
        </div>
        @else
        <div class="card">
          <div class="card-header d-flex justify-content-between pb-0">
            <div class="card-title">
              Drag and place the components where you to see the below mentioned
            </div>
            <div class="submit-reset-button">
              <form method="post" id="form-validation">
                {{csrf_field()}}
                <textarea name="preview" id="preview" class="d-none"></textarea>
                <a class="btn btn-label-primary btn-md waves-effect" href="{{route('grading-certificate.certificates.set_parameters',2)}}">Undo</a>
                <button class="btn btn-primary btn-md waves-effect waves-light" id="preview_submit" type="submit">Preview</button>
              </form>
            </div>
          </div>
          <div class="card-body mt-2">
            <div class="row">
              <div class="col-md-3 col-12 mb-md-0 mb-4">
                <div class="draggable" draggable="true" id="variable1">STUDENT-NAME</div>
                <hr>
                <div class="draggable" draggable="true" id="variable2">PROGRAM-TITLE</div>
                <hr>
                <div class="draggable" draggable="true" id="variable3">PROGRAM-DURATION</div>
                <hr>
                <div class="draggable" draggable="true" id="variable4">ISSUE-DATE</div>
              </div>
              <div class="col-md-9 col-12 mb-md-0 mb-4">
                <div class="background-image" id="dropArea"></div>
              </div>
            </div>
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
@section('scripts')
<script>
  const dropArea = document.getElementById('dropArea');
  const originalImage = new Image();
  originalImage.src = '{{url("images/certificates/1.png")}}'; // Set your image URL
  // Function to adjust the container height
  function adjustBackgroundHeight() {
      // Wait for the image to load
      originalImage.onload = () => {
          const aspectRatio = originalImage.height / originalImage.width; // Calculate aspect ratio
          const containerWidth = dropArea.offsetWidth; // Get container width
          const containerHeight = containerWidth * aspectRatio; // Calculate appropriate height
          // Set the container height dynamically
          dropArea.style.height = `${containerHeight}px`;
          console.log(`Container adjusted to: ${containerWidth}px (W) x ${containerHeight}px (H)`);
      };
  }
  // Adjust the background image height on window resize
  window.addEventListener('resize', adjustBackgroundHeight);

  // Adjust on initial load
  adjustBackgroundHeight();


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

  var draggedElement;
  // Store the position of the element during the drag
  let positionX = 0;
  let positionY = 0;
  const step = 10; // Move by 10 pixels per key press

  // Handle drop
  dropArea.addEventListener('drop', event => {
    event.preventDefault();

    const variableId = event.dataTransfer.getData('text/plain');
    
    draggedElement = document.getElementById(variableId);
    draggedElement.style.color = '#ffffff';
    draggedElement.style.fontSize = '21px'

    // Get the rendered dimensions of the dropArea (container)
    const rect = dropArea.getBoundingClientRect();

    // Get the drop position relative to the container
    const x = event.clientX - rect.left;
    const y = event.clientY - rect.top;

    // Calculate the position as a percentage of the container
    const xPercent = (x / rect.width) * 100;
    const yPercent = (y / rect.height) * 100;

    // Map percentages to original image dimensions
    const xOnOriginal = (xPercent / 100) * originalImage.width;
    const yOnOriginal = (yPercent / 100) * originalImage.height;

    positionX = xOnOriginal;
    positionY = yOnOriginal;

    // Log the exact positions on the original image
    console.log(`Dropped ${variableId} at X: ${xOnOriginal}px, Y: ${yOnOriginal}px on the original image.`);

    //Allow to move via keyboard
    draggedElement.setAttribute('data-dropped','true');
    // Position the element within the drop area
    draggedElement.style.position = 'absolute';
    draggedElement.style.left = `${xPercent}%`;
    draggedElement.style.top = `${yPercent}%`;
    dropArea.appendChild(draggedElement);
  });

  // Allow the element to be dragged by the keyboard after being dropped
  document.addEventListener('keydown', (event) => {
    if (draggedElement.getAttribute('data-dropped') === 'true') {
      if (event.key === 'ArrowLeft') {
        positionX -= step; // Move left
        xPercent = (positionX / originalImage.width) * 100;
        draggedElement.style.left = `${xPercent}%`;
      }
      if (event.key === 'ArrowRight') {
        positionX += step; // Move right
        xPercent = (positionX / originalImage.width) * 100;
        draggedElement.style.left = `${xPercent}%`;
      }
      if (event.key === 'ArrowUp') {
        positionY -= step; // Move up (optional)
        yPercent = (positionY / originalImage.height) * 100;
        draggedElement.style.top = `${yPercent}%`;
      }
      if (event.key === 'ArrowDown') {
        positionY += step; // Move down (optional)
        yPercent = (positionY / originalImage.height) * 100;
        draggedElement.style.top = `${yPercent}%`;
      }
    }
  });

  $('#preview_submit').on('click', function(event) {
    event.preventDefault();
    const myTextarea = document.getElementById('preview');
    console.log(dropArea.innerHTML);
    myTextarea.value = dropArea.innerHTML;
    $('#form-validation').submit();
  })
</script>
@endsection
