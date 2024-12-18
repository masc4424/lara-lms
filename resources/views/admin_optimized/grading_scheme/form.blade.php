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
      font-size: 14px;
      font-weight: bold;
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
      <select id="select2Primary" class="select2 form-select" multiple>
        <option value="1" selected>All</option>
        <option value="2">M.Sc (Microbiology)</option>
        <option value="3">M.Tech (Biotechnology)</option>
        <option value="4">MCA</option>
      </select>
    </div>
    <!-- Colors -->
    <div class="col-12">
      <div class="card mb-4">
        <h5 class="card-header">Colors</h5>
        <div class="card-body pb-5">
          <!-- Labels for the ranges -->
          <div class="slider-labels">
            <div class="slider-label" id="label1">Group A</div>
            <div class="slider-label" id="label2">Group B</div>
            <div class="slider-label" id="label3">Group C</div>
            <div class="slider-label" id="label4">Group D</div>
            <div class="slider-label" id="label5">Group E</div>
          </div>
          <div class="noUi-primary mt-4 mb-5" id="slider-primary"></div>
          <div class="row">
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
    colorOptions = {
      start: [20, 40, 60, 80], // Initial positions of handles
      connect: [true, true, true, true, true], // Sections between handles
      behaviour: 'tap-drag',
      step: 10,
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

  if (sliderPrimary) {
    noUiSlider.create(sliderPrimary, colorOptions);
    // Link inputs to slider handles
    var inputs = [
        document.getElementById('input1'),
        document.getElementById('input2'),
        document.getElementById('input3'),
        document.getElementById('input4')
    ];

    // Labels for the ranges
    var labels = [
        document.getElementById('label1'),
        document.getElementById('label2'),
        document.getElementById('label3'),
        document.getElementById('label4'),
        document.getElementById('label5')
    ];

    sliderPrimary.noUiSlider.on('update', function (values, handle) {
        inputs[handle].value = values[handle];
        labels[0].textContent = `Group A (${0} - ${Math.round(values[0])})`;
        labels[1].textContent = `Group B (${Math.round(values[0])} - ${Math.round(values[1])})`;
        labels[2].textContent = `Group C (${Math.round(values[1])} - ${Math.round(values[2])})`;
        labels[3].textContent = `Group D (${Math.round(values[2])} - ${Math.round(values[3])})`;
        labels[4].textContent = `Group E (${Math.round(values[3])} - ${100})`;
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
  </script>
@endsection