@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Result')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Grading_Scheme'))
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Grading_Scheme')}}</h5>
    </div>
  </div>
</div>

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
            <div class="slider-label" id="label1">F</div>
            <div class="slider-label" id="label2">P</div>
            <div class="slider-label" id="label3">C</div>
            <div class="slider-label" id="label4">B</div>
            <div class="slider-label" id="label5">B+</div>
            <div class="slider-label" id="label6">A</div>
            <div class="slider-label" id="label7">A+</div>
            <div class="slider-label" id="label8">O</div>
          </div>
          <div class="noUi-primary mt-5 mb-5" id="slider-primary"></div>
          <div class="row d-none">
            <div class="col">
                <label>Input 1: <input type="number" id="input1" class="form-control" /></label>
            </div>
            <div class="col">
                <label>Input 2: <input type="number" id="input2" class="form-control" /></label>
            </div>
            <div class="col">
                <label>Input 3: <input type="number" id="input3" class="form-control" /></label>
            </div>
            <div class="col">
                <label>Input 4: <input type="number" id="input4" class="form-control" /></label>
            </div>
            <div class="col">
                <label>Input 5: <input type="number" id="input5" class="form-control" /></label>
            </div>
            <div class="col">
                <label>Input 6: <input type="number" id="input6" class="form-control" /></label>
            </div>
            <div class="col">
                <label>Input 7: <input type="number" id="input7" class="form-control" /></label>
            </div>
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
  const sliderPrimary = document.getElementById('slider-primary'),
        label = document.querySelectorAll('.slider-label'),
        colorOptions = {
            start: [20, 40, 50, 60, 70, 80, 95], // Initial positions of handles
            connect: [true, true, true, true, true, true, true, true], // Sections between handles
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
  var labelPositions = [15, 36, 46, 56, 65, 76, 86, 95, 100];

  if (sliderPrimary) {
    noUiSlider.create(sliderPrimary, colorOptions);
    // Link inputs to slider handles
    var inputs = [
        document.getElementById('input1'),
        document.getElementById('input2'),
        document.getElementById('input3'),
        document.getElementById('input4'),
        document.getElementById('input5'),
        document.getElementById('input6'),
        document.getElementById('input7')
    ];

    // Labels for the ranges
    var labels = [
        document.getElementById('label1'),
        document.getElementById('label2'),
        document.getElementById('label3'),
        document.getElementById('label4'),
        document.getElementById('label5'),
        document.getElementById('label6'),
        document.getElementById('label7'),
        document.getElementById('label8')
    ];

    sliderPrimary.noUiSlider.on('update', function (values, handle) {
        inputs[handle].value = values[handle];
        labels[0].textContent = `F (${0} - ${Math.round(values[0])-1})`;
        labelPositions[0] = Math.round(Math.round(values[0])/2);

        labels[1].textContent = `P (${Math.round(values[0])} - ${Math.round(values[1])-1})`;
        labelPositions[1] = Math.round((Math.round(values[0]) + Math.round(values[1]))/2);

        labels[2].textContent = `C (${Math.round(values[1])} - ${Math.round(values[2])-1})`;
        labelPositions[2] = Math.round((Math.round(values[1]) + Math.round(values[2]))/2);

        labels[3].textContent = `B (${Math.round(values[2])} - ${Math.round(values[3])-1})`;
        labelPositions[3] = Math.round((Math.round(values[2]) + Math.round(values[3]))/2);

        labels[4].textContent = `B+ (${Math.round(values[3])} - ${Math.round(values[4])-1})`;
        labelPositions[4] = Math.round((Math.round(values[3]) + Math.round(values[4]))/2);

        labels[5].textContent = `A (${Math.round(values[4])} - ${Math.round(values[5])-1})`;
        labelPositions[5] = Math.round((Math.round(values[4]) + Math.round(values[5]))/2);

        labels[6].textContent = `A+ (${Math.round(values[5])} - ${Math.round(values[6])-1})`;
        labelPositions[6] = Math.round((Math.round(values[5]) + Math.round(values[6]))/2);

        labels[7].textContent = `O (${Math.round(values[6])} - ${100})`;
        labelPositions[7] = Math.round((Math.round(values[6]) + 100)/2)-3;

        console.log(labelPositions);
        positionLabels();
    });

    // Update slider when inputs change
    inputs.forEach(function (input, handle) {
        input.addEventListener('change', function () {
            var values = slider.noUiSlider.get();
            values[handle] = this.value;
            slider.noUiSlider.set(values);
        });
    });
  }

  // Position labels above the slider dynamically
  function positionLabels() {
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
  </script>
@endsection