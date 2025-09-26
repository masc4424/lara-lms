@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('course.index') }}" class="text-black">Course</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ route('course.marking_scheme', ['id' => $course_id]) }}" class="text-black">
    {{ $row->title }}
  </a> 
</li>
@endsection
@section('title', $marking_scheme->custom_name)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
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

@elseif(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp


@endif
@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-start flex-md-row align-items-lg-center flex-column mb-3">
      <a href="{{ route('course.marking_scheme', ['id' => $course_id]) }}"><i class="ti ti-arrow-left text-muted"></i></a>
     @if($existing_indicators->count() > 0)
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
  @include('admin_optimized.course.tabs.sidebar')
  <form class="col" id="indicator-form" method="POST" action="{{ route('course.marking_scheme.performance_indicators', ['gc_marking_scheme_course_id' => $gc_marking_scheme_mst_course_id, 'tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id]) }}">
    @csrf
    <input type="hidden" name="form_mode" id="form_mode" value="{{ $existing_record_has_course_id ? 'update' : 'clone' }}">
    <input type="hidden" name="tran_gc_marking_scheme_id" value="{{ $tran_gc_marking_scheme_id }}">
    <div class="card flex-fill p-4 shadow-none">
      <div id="indicator-container">
        @if($existing_indicators->count() > 0)
          @foreach($existing_indicators as $index => $indicator)
          <div class="border rounded indicator-block mb-3 p-3" >
            <div class="row">
               <div class="col-md-12 text-end mb-2">
                  @if($index > 0)
                  <a href="javascript:void(0);" class="btn-icon btn-label-primary rounded-pill w-auto h-auto remove-row">
                    <i class="ti ti-x m-1"></i>
                  </a>
                  @endif
                </div>
              <div class="col-md-12 mb-2">
                <label><small>{{ __('adminstaticword.Indicator') }} {{ __('adminstaticword.Name') }}</small></label>
                <input type="hidden" name="indicator_id[]" value="{{ $indicator->gc_marking_scheme_custom_marks_indicators_id ?? '' }}">

                <input type="text" class="form-control" name="indicator_title[]" 
                      value="{{ $indicator->name }}" 
                      placeholder="Eg: Poor, Unsatisfactory, Satisfactory..."/>
              </div>
              <div class="col-md-12 mb-2">
                <label><small>{{ __('adminstaticword.Description') }}</small></label>
                <textarea class="form-control" rows="3" name="indicator_description[]" 
                        placeholder="Eg: 0, <50%, 50–80%...">{{ $indicator->description }}</textarea>
              </div>
            </div>
          </div>
          @endforeach
        @else
          <div class="border rounded indicator-block mb-3 p-3" id="default-indicator">
            <div class="row">
               <div class="col-md-12 text-end mb-2">
                  {{-- @if($index > 0)
                  <a href="javascript:void(0);" class="btn-icon btn-label-primary rounded-pill w-auto h-auto remove-row">
                    <i class="ti ti-x m-1"></i>
                  </a>
                  @endif --}}
                </div>
              <div class="col-md-12 mb-2">
                <label><small>{{ __('adminstaticword.Indicator') }} {{ __('adminstaticword.Name') }}</small></label>
                <input type="hidden" name="indicator_id[]" value="">

                <input type="text" class="form-control" name="indicator_title[]" value="" placeholder="Eg: Poor, Unsatisfactory, Satisfactory, ..."/>              </div>
              <div class="col-md-12 mb-2">
                <label><small>{{ __('adminstaticword.Description') }}</small></label>
                <textarea class="form-control" rows="3" name="indicator_description[]" placeholder="Eg: 0, <50%, 50–80%, ..."></textarea>              </div>
            </div>
          </div>
        @endif
      </div>

      <button type="button" class="btn btn-sm btn-label-primary w-px-100" id="add-indicator-btn"><i class="ti ti-plus"></i> Add</button>

      <div class="d-flex justify-content-between gap-3 mt-3">
        <a href="{{ route('course.marking_scheme.create_rubric', ['gc_marking_scheme_course_id' => $gc_marking_scheme_mst_course_id, 'tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id]) }}" class="btn btn-label-primary text-left reset">
          <i class="fa fa-long-arrow-left" aria-hidden="true"></i> {{ __('adminstaticword.Previous') }}
        </a>

        <button type="submit" class="btn btn-md btn-primary d-none" id="save-indicator-btn">Save <i class="fa fa-save" aria-hidden="true"></i></button>

        <a href="{{ route('course.marking_scheme.score_mapping', ['gc_marking_scheme_course_id' => $gc_marking_scheme_mst_course_id, 'tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id]) }}"
          id="next-btn"
          class="btn btn-md btn-primary">
          {{ __('adminstaticword.Next') }} <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
        </a>
      </div>

    </div>
  </form>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  var indicatorRow = "{{ route('course.marking_scheme.add_indicator_row', ['gc_marking_scheme_course_id' => $gc_marking_scheme_mst_course_id, 'tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id]) }}";
</script>
<script src='{{asset(theme."assets/page/".$custom_js."?v=".time())}}'></script>
@endsection