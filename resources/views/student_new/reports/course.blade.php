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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.My')}} {{__('adminstaticword.CoursePerformance')}}</h5>
    </div>
  </div>
</div>
<form class="row g-2" id="validation-form" method="get" action="{{route('student.reports.course')}}" enctype="multipart/form-data">
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-next-value="{{$program_id}}" data-success-next-id="course_id" data-success-next-url="{{route('ajax.course_by_programterm_user')}}" data-success-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Select {{__('adminstaticword.Term')}}">
        <option value="">{{__('adminstaticword.Term')}}</option>
        @foreach($terms as $key => $term)
          <option value="{{$term->term_id}}"
            @if($term->term_id == $term_id || (!isset($term_id) && $key == 0)) selected @endif>
            {{$term->term_name}}
          </option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <div class="form-group">
     <select id="program_id" name="program_id" class="form-select select2 filter_multi"  data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Select {{__('adminstaticword.Semester')}}">
        <option value="">{{__('adminstaticword.Programme')}}</option>
        @foreach($programs as $program)
        <option value="{{$program->program_id}}" {{($program->program_id==$program_id) ? 'selected' : ''}}>{{$program->name}}</option>
        @endforeach
      </select>
    </div>
  </div>
 
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="course_id" name="course_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{__('adminstaticword.Course')}}">
        <option value="">{{__('adminstaticword.Course')}}</option>
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>{{__('adminstaticword.ShowReport')}}
    </button>
  </div>
  @if($course_id)
  <div class="col-md-3 offset-md-1 mb-3">
    <div class="form-group float-end">
      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open"  data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.AcademicStructure') }}" id="button_course_performance">
        <i class="ti ti-download me-1"></i>{{__('adminstaticword.DownloadReport')}}
      </a>
    </div>
  </div>
  @endif
</form>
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
<script src='{{asset(theme."assets/page/student/report_course.js?v=".time())}}'></script>
@endsection

