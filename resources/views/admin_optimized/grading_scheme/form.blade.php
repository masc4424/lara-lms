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
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Edit')}} {{$grading_scheme->name}} {{__('adminstaticword.Grading_Scheme')}}</h5>
    </div>
  </div>
</div>
<form id="form-validation" method="post">
  {{ csrf_field() }}
  <div class="card">
    <div class="card-body">
      <!-- Scale -->
      <div class="col-12">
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
          <div class="col">
            <input type="hidden" name="result_formate_marks[{{$key}}][result_formate_marks_divition_id]" class="form-control" value="{{$marks_division->result_formate_marks_divition_id}}" />
            <input type="hidden" name="result_formate_marks[{{$key}}][marks_from]" id="@if($key>0) input{{$key}} @else input_mf{{$key}} @endif" class="form-control @if($key>0) slider-input @endif" value="{{ rtrim(rtrim($marks_division->marks_from, '0'), '.') }}" />
            <input type="hidden" name="result_formate_marks[{{$key}}][marks_to]" id="input_mt{{$key}}" class="form-control" value="{{ rtrim(rtrim($marks_division->marks_to, '0'), '.') }}" />
          </div>
          @endforeach
        </div>
        <h6 class="mt-3 text-uppercase">Last Updated</h6>
        <div class="table-responsive text-nowrap">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>{{ __('adminstaticword.Grade') }}</th>
                <th>{{ __('adminstaticword.Scale') }}</th>
                <th>{{ __('adminstaticword.Point') }}</th>
                <th>{{ __('adminstaticword.Description') }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach($marks_divisions_desc as $marks_division)
              <tr>
                <td>{{$marks_division->name}}</td>
                <td>
                  @if((int)$marks_division->marks_from == 0)
                  < {{ rtrim(rtrim($marks_division->marks_to, '0'), '.')+1 }}
                  @else
                  {{ rtrim(rtrim($marks_division->marks_from, '0'), '.') }}-{{ rtrim(rtrim($marks_division->marks_to, '0'), '.') }}
                  @endif
                </td>
                <td>
                  @if((int)$marks_division->marks_from == 0)
                  {{ rtrim(rtrim($marks_division->credit, '0'), '.') }} - 0
                  @else
                  {{ rtrim(rtrim($marks_division->credit, '0'), '.') }}
                  @endif
                </td>
                <td>{{$marks_division->description}}</td>
              </tr>
              @endforeach
              <tr>
                <td>Ab</td>
                <td>Absent</td>
                <td>Absent</td>
                <td>Absent</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <!-- /Colors -->
    </div>
  </div>
  <div class="float-end mt-2 submit-reset-button">
    <a class="btn btn-label-danger" href="{{route('grading-certificate.grading-scheme.edit',$grading_scheme->result_formate_header_id)}}">Cancel</a>
    <button class="btn btn-primary" type="submit">Save</button>
  </div>
</form>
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
          if(index==0) {
            labels[index].textContent = `${OrginalLabels[0].textContent} (${0} - ${Math.round(values[index])-1})`;
            labelPositions[index] = Math.round(Math.round(values[index])/2);
            document.getElementById('input_mt'+index).value = Math.round(values[index])-1;
          }
          else if(index == labels.length-1) {
            labels[index].textContent = `${OrginalLabels[index].textContent} (${Math.round(values[index-1])} - ${100})`;
            labelPositions[index] = Math.round((Math.round(values[index-1]) + 100)/2)-3;
          }
          else {
            labels[index].textContent = `${OrginalLabels[index].textContent} (${Math.round(values[index-1])} - ${Math.round(values[index])-1})`;
            labelPositions[index] = Math.round((Math.round(values[index-1]) + Math.round(values[index]))/2);
            document.getElementById('input_mt'+index).value = Math.round(values[index])-1;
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