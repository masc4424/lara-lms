@extends(view_teacher.'/layouts.master')Add commentMore actions
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('teacher.course.index') }}" class="text-black">Course</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ route('teacher.course.evaluation_marking', ['id' => $course_id]) }}" class="text-black">
    {{ $row->title }}
  </a> 
</li>
@endsection
@section('title', $marking_scheme->custom_name)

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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-start flex-md-row align-items-lg-center flex-column mb-3">
      <a href="{{ route('course.marking_scheme', ['id' => $course_id]) }}"><i class="ti ti-arrow-left text-muted"></i></a>
      @if($existing_score_mapping)
        <h5 class="ms-2 card-header">
          Edit rubric
        </h5>
      @else
        <h5 class="ms-2 card-header">
          Create rubric
        </h5>
      @endif
    </div>
  </div>
</div>

<div class="bg-white rounded p-3 d-flex flex-wrap justify-content-between align-items-center mb-4">
  <div class="d-flex flex-wrap gap-4 align-items-center">
    <div>
        <span class="text-muted fw-normal">Course</span> 
        <span class="fw-semibold text-dark">{{ $row->title }}</span>
    </div>
    <div>
      <span class="text-muted fw-normal">Rubric For</span> 
      <span class="fw-semibold text-dark">{{ $marking_scheme->custom_name }}</span>
    </div>
    <div>
      <span class="text-muted fw-normal">Weightage</span> 
      <span class="fw-semibold text-dark">{{ $marking_scheme->weightage ?? 0 }}%</span>
    </div>
  </div>

  <div>
    @if($is_complete == 'y')
      <span class="badge bg-label-success">Completed</span>
    @else
      <span class="badge bg-label-danger">Not Completed</span>
    @endif
  </div>
</div>


<div class="d-flex flex-md-row flex-column gap-1">
  @include('teacher_new.course.tabs.sidebar')
  <form class="col" id="scoping-form" method="POST" action="{{ route('teacher.course.rubric_score_mapping', ['gc_marking_scheme_course_id' => $gc_marking_scheme_course_id, 'tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id]) }}">
    @csrf
    <input type="hidden" name="tran_gc_marking_scheme_id" value="{{ $tran_gc_marking_scheme_id }}">
    <div class="card p-5 shadow-none">
      <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
          <thead>
              <tr>
                  <th>Rubric</th>
            
                  @foreach($custom_marks_indicators as $indicator)
                  <th>{{ $indicator->name }}<br><small>({{ $indicator->description }})</small></th>
                  @endforeach
              </tr>
          </thead>
          <tbody>
              @foreach($rubric_criteria as $rubric)
              <tr>
                  <td class="text-start">
                      {{ $rubric->name }}
                      <i class="ti ti-info-circle text-muted" data-bs-toggle="tooltip" title="{{ $rubric->description }}"></i>
                  </td>
              
               
                  @foreach($custom_marks_indicators as $indicator)
                      <td>
                          <input type="number" min=0
                            name="rubric[{{ $rubric->rubric_id }}][{{ $indicator->gc_marking_scheme_custom_marks_indicators_id }}]" 
                            class="form-control form-control-sm text-center"
                            value="{{ isset($existing_score_mapping[$rubric->rubric_id][$indicator->gc_marking_scheme_custom_marks_indicators_id]) 
                                    ? formatNumber($existing_score_mapping[$rubric->rubric_id][$indicator->gc_marking_scheme_custom_marks_indicators_id]->points) 
                                    : '' }}" />

                      </td>
                  @endforeach
              </tr>
              @endforeach
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-between gap-3 mt-3">
          <a href="{{route('teacher.course.rubric_performance_indicators', ['gc_marking_scheme_course_id' => $gc_marking_scheme_course_id, 'tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id])}}" class="btn btn-label-primary text-left reset">
            <i class="fa fa-long-arrow-left" aria-hidden="true"></i> {{ __('adminstaticword.Previous') }}
          </a>

          <button type="submit" class="btn btn-md btn-primary d-none" id="save-score-button">
            {{ __('adminstaticword.Save') }} <i class="fa fa-save" aria-hidden="true"></i>
          </button>

          <a href="{{ route('teacher.course.rubric_review_save', ['gc_marking_scheme_course_id' => $gc_marking_scheme_course_id, 'tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id]) }}"
            id="next-score-button"
            class="btn btn-md btn-primary">
            {{ __('adminstaticword.Next') }} <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
          </a>
        </div>
    </div>
  </form>

</div>
@endsection

@section('scripts')

<script src='{{asset(theme."assets/page/teacher/".$custom_js."?v=".time())}}'></script>
@endsection