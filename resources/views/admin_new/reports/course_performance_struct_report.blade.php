@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.My').' '.__('adminstaticword.CoursePerformance'))
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <div class="d-flex align-items-center">
        <a href="javascript:history.back()" class="me-2 text-decoration-none">
          <i class="ti ti-arrow-left"></i>
        </a>
        <h5 class="card-header mb-0">{{__('adminstaticword.My')}} {{__('adminstaticword.CoursePerformance')}}</h5>
      </div>
      <form class="m-0" id="validation-form" method="get" action="{{route('student.reports.course')}}" enctype="multipart/form-data">
        @if($course_id)
        <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.AcademicStructure') }}" id="button_course_performance">
          <i class="ti ti-download me-1"></i>{{__('adminstaticword.DownloadReport')}}
        </a>
        @endif
      </form>
    </div>
  </div>
</div>
@if($course_id)
<div class="card text-center">
  <div class="card-body" id="course-performance">
    <div class="card mb-3" id="canvas-line-area-chart">
      <div class="card-body pt-2">
        <canvas id="lineAreaChart" class="chartjs" data-height="450"></canvas>
      </div>
    </div>
    <div class="row g-3">
      <div class="col-md-6 col-sm-12">
        <div class="card">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div>
              <h5 class="card-title mb-0">{{__('adminstaticword.My')}} {{ __('frontstaticword.Response') }} {{ __('adminstaticword.Analysis') }}</h5>
            </div>
          </div>
          <div class="card-body">
            <div id="analysisChart"></div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-sm-12">
        <div class="card">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div>
              <h5 class="card-title mb-0">{{ __('adminstaticword.Accuracy') }}</h5>
            </div>
          </div>
          <div class="card-body">
            <div id="accuracyChart"></div>
          </div>
        </div>

        <div class="card mt-3">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div>
              <h5 class="card-title mb-0">{{ __('adminstaticword.percentile') }}</h5>
            </div>
          </div>
          <div class="card-body">
            <div id="percentileChart"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Course2') }}</th>
          <th>{{ __('adminstaticword.Score') }}</th>  
        </tr>
      </thead>
      <tbody>
        @foreach($result as $key=>$value)
        <tr>
          <td>{{$value->name}}</td>
          <td>{{round($value->marks_percentage)}}</td>
        </tr> 
        @endforeach
       
      </tbody>
    </table>
  </div>
</div>
@else
<div class="card mt-2 text-center">
  <div class="card-body py-5">
    <h5 class="card-title">{{ __('adminstaticword.Nocoursereportlinedup') }}</h5>
    <p class="card-text">{{ __('adminstaticword.coursereports') }}</p>
  </div>
</div>
@endif
@endsection
@section('scripts')
<script>
  var chartData = JSON.parse('{!!$chartData!!}');
  var columns = [0,1];
</script>
<script type="text/JavaScript" src="https://cdnjs.cloudflare.com/ajax/libs/jQuery.print/1.6.0/jQuery.print.js"></script>
<script src='{{asset(theme."assets/page/report_course_struct_performance.js?v=".time())}}'></script>
@endsection

