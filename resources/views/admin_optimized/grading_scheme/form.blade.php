@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Result')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('grading-certificate.grading-scheme.index')}}" class="text-black">{{__('adminstaticword.Grading_Scheme')}}</a>
</li>
@endsection
@section('title', $grading_scheme->name)
<!-- Page CSS -->
@section('stylesheets')
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/nouislider/nouislider.css")}}' />
<style>
  .slider-labels {
      display: flex;
      justify-content: space-between;
      margin-top: 10px;
  }
  .slider-label {
      text-align: center;
      font-size: 11px;
      font-weight: bold;
  }
  .noUi-primary .noUi-base .noUi-origin .noUi-handle-lower {
    background: #dc3545 !important;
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

<div class="card">
  <div class="card-header d-flex justify-content-between pb-0">
    <div class="card-title">
      Edit 10 point grading scale
    </div>
    <div class="submit-reset-button">
      <button class="btn btn-label-primary btn-sm">Reset to Default</button>
      <button class="btn btn-primary btn-sm">Save</button>
    </div>
  </div>
  <div class="card-body">
    <label for="select2Primary" class="form-label">Program</label>
    <div class="select2-primary">
      <select id="select2Primary" class="select2 form-select" multiple data-placeholder="All">
        <option value="1" selected>All</option>
        <option value="2">M.Sc (Microbiology)</option>
        <option value="3">M.Tech (Biotechnology)</option>
        <option value="4">MCA</option>
      </select>
    </div>
    <!-- Scale -->
    <div class="col-12">
      <h5 class="mt-2 mb-0">Scale</h5>
      <div class="card">
        <div class="card-body pb-4">
          <!-- Labels for the ranges -->
          <div class="slider-labels">
            @foreach($marks_divisions as $key => $marks_division)
            <div class="slider-label" id="label{{$key+1}}"></div>
            <div class="slider-label-original d-none" id="label{{$key+1}}">{{$marks_division->name}}</div>
            @endforeach
          </div>
          <div class="noUi-primary mt-5 mb-5" id="slider-primary"></div>
          <div class="row">
            @foreach($marks_divisions as $key => $marks_division)
            @if($key>0)
            <div class="col">
              <label>Input {{$key}}: <input type="number" id="input{{$key}}" class="form-control slider-input" value="{{$marks_division->marks_from}}" /></label>
            </div>
            @endif
            @endforeach
          </div>
        </div>
      </div>
    </div>
    <!-- /Colors -->
  </div>
</div>

@endsection
@section('scriptsLib')
<script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/nouislider/nouislider.js")}}'></script>
@endsection
@section('scripts')
  <script>
    loadSelect2();
    // colors
  // --------------------------------------------------------------------
  document.addEventListener('DOMContentLoaded', () => {
    // Select all input elements with the class 'slider-input'
    const inputs = Array.from(document.querySelectorAll('.slider-input'));

    // Select all Orginal Label elements with the class 'slider-label'
    const OrginalLabels = Array.from(document.querySelectorAll('.slider-label-original'));

    // Select all Label elements with the class 'slider-label'
    const labels = Array.from(document.querySelectorAll('.slider-label'));

    // Extract values from the inputs and convert them to numbers
    const startValues = inputs.map(input => Number(input.value));

    // Create the connect array dynamically
    const connect = Array(startValues.length + 1).fill(true);

    const sliderPrimary = document.getElementById('slider-primary'),
          label = document.querySelectorAll('.slider-label'),
          sliderOptions = {
            start: startValues, // Initial positions of handles
            connect: connect, // Sections between handles
            behaviour: 'tap-drag',
            step: 5,
            tooltips: true,
            range: {
              min: 0,
              max: 100
            },
            format: {
              to: function (value) {
                  return value.toFixed(0); // Round to integer
              },
              from: function (value) {
                  return Number(value);
              }
            },
            pips: {
              mode: 'steps',
              stepped: true,
              density: 5
            },
            direction: isRtl ? 'rtl' : 'ltr'
        };
    // Define label positions (corresponding to the slider's range values)
    var labelPositions = [];
    if (sliderPrimary) {
      noUiSlider.create(sliderPrimary, sliderOptions);
      sliderPrimary.noUiSlider.on('update', function (values, handle) {
        inputs[handle].value = values[handle];
        for(index=0; index<labels.length; index++)
        {
          console.log(index);
          if(index==0) {
            labels[index].textContent = `${OrginalLabels[0].textContent} (${0} - ${Math.round(values[index])-1})`;
            labelPositions[index] = Math.round(Math.round(values[index])/2);
          }
          else if(index == labels.length-1) {
            labels[index].textContent = `${OrginalLabels[index].textContent} (${Math.round(values[index-1])} - ${100})`;
            labelPositions[index] = Math.round((Math.round(values[index-1]) + 100)/2)-3;
          }
          else {
            labels[index].textContent = `${OrginalLabels[index].textContent} (${Math.round(values[index-1])} - ${Math.round(values[index])-1})`;
            labelPositions[index] = Math.round((Math.round(values[index-1]) + Math.round(values[index]))/2);
          }
        }
        positionLabels();
      });
    }
    
    // Position labels above the slider dynamically
    function positionLabels() 
    {
      const sliderRect = sliderPrimary.getBoundingClientRect();
      const handleWidth = sliderPrimary.querySelector('.noUi-handle').offsetWidth;
      label.forEach((lbl, index) => {
          var position = ((labelPositions[index] - sliderPrimary.noUiSlider.options.range.min) /
          (sliderPrimary.noUiSlider.options.range.max -
            sliderPrimary.noUiSlider.options.range.min)) * 100;
            lbl.style.position = 'absolute';
            lbl.style.left = `calc(${position}% - ${handleWidth / 2}px)`;
            lbl.style.transform = 'translateX(-50%)';
      });
    }
  });

  
  </script>
@endsection